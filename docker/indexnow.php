<?php

// Tâche planifiée uniquement. Aucune requête pendant une visite ou une publication.
if (PHP_SAPI !== 'cli') {
    exit;
}

const ORIGIN = 'https://libertyparis-rp.fr';
const STATE = '/var/www/azuriom/storage/app/indexnow.json';

function publicPath(string $url): bool
{
    if (!str_starts_with($url, ORIGIN.'/')) {
        return false;
    }
    $path = substr($url, strlen(ORIGIN));

    return !preg_match('~(?:^|/)(?:admin|users?|profiles?|login|logout|register|password|tickets?|support|notifications|search|edit|create)(?:/|$)|[?#%\\\\]|\.\.~i', $path);
}

function readPublic(string $url): string
{
    $context = stream_context_create(['http' => [
        'follow_location' => 0, 'timeout' => 10, 'user_agent' => 'LibertyParis-Sitemap/1',
    ]]);
    $body = @file_get_contents($url, false, $context, 0, 8388609);
    if (!$body || strlen($body) > 8388608 || !str_contains($http_response_header[0] ?? '', ' 200 ')) {
        throw new RuntimeException('Contenu public indisponible');
    }

    return $body;
}

function snapshot(string $xml, callable $get, array $old = []): array
{
    $map = @simplexml_load_string($xml, SimpleXMLElement::class, LIBXML_NONET);
    if (!$map || $map->getName() !== 'urlset') {
        throw new RuntimeException('Sitemap illisible');
    }
    $current = [];
    $remaining = 100;
    foreach ($map->url as $entry) {
        $url = (string) $entry->loc;
        if ($url !== ORIGIN && !publicPath($url)) {
            continue;
        }
        if ($url === ORIGIN) {
            $url .= '/';
        }
        $stamp = (string) $entry->lastmod;
        if ($stamp !== '' && ($old[$url] ?? null) === $stamp) {
            $current[$url] = $stamp;
            continue;
        }
        // Limiter la première collecte des discussions et des articles.
        if ($stamp !== '' && --$remaining < 0) {
            if (isset($old[$url])) {
                $current[$url] = $old[$url];
            }
            continue;
        }
        $doc = new DOMDocument();
        @$doc->loadHTML('<?xml encoding="UTF-8">'.$get($url), LIBXML_NONET);
        $xpath = new DOMXPath($doc);
        $robots = $xpath->evaluate('string(//meta[@name="robots"]/@content)');
        if (stripos($robots, 'noindex') !== false
            || rtrim($xpath->evaluate('string(//link[@rel="canonical"]/@href)'), '/') !== rtrim($url, '/')) {
            continue;
        }
        $text = $xpath->evaluate('string(//title)').$xpath->evaluate('string(//meta[@name="description"]/@content)');
        foreach ($xpath->query('//h1 | //main/article | //main/section[@aria-labelledby="guides-title"]') as $node) {
            $text .= $node->textContent;
        }
        $current[$url] = $stamp !== '' ? $stamp : hash('sha256', $text);
    }
    if (!isset($current[ORIGIN.'/'])) {
        throw new RuntimeException('Accueil absent ou non canonique');
    }

    return $current;
}

function deliver(array $old, array $now, string $key, callable $send): array
{
    $changes = array_diff_assoc($now, $old) + array_diff_key($old, $now);
    $batch = array_slice(array_filter(array_keys($changes), 'publicPath'), 0, 1000);
    if ($batch) {
        $status = $send([
            'host' => parse_url(ORIGIN, PHP_URL_HOST), 'key' => $key,
            'keyLocation' => ORIGIN.'/indexnow-key.txt', 'urlList' => $batch,
        ]);
        if (!in_array($status, [200, 202], true)) {
            throw new RuntimeException('Envoi refusé, nouvelle tentative au prochain passage');
        }
        foreach ($batch as $url) {
            unset($old[$url]);
            if (isset($now[$url])) {
                $old[$url] = $now[$url];
            }
        }
    }

    return $old;
}

if (realpath($_SERVER['SCRIPT_FILENAME']) !== __FILE__) {
    return;
}

$key = getenv('INDEXNOW_KEY') ?: '';
if ($key === '') {
    exit("IndexNow désactivé\n");
}
if (!preg_match('/\A[a-f0-9]{32}\z/', $key)) {
    throw new RuntimeException('Clé IndexNow invalide');
}
$lock = fopen(STATE.'.lock', 'c');
if (!$lock || !flock($lock, LOCK_EX | LOCK_NB)) {
    throw new RuntimeException('État IndexNow indisponible');
}
if (trim(readPublic(ORIGIN.'/indexnow-key.txt')) !== $key) {
    throw new RuntimeException('Clé publique incorrecte');
}
$old = is_file(STATE) ? json_decode(file_get_contents(STATE), true, 512, JSON_THROW_ON_ERROR) : [];
$now = snapshot(readPublic(ORIGIN.'/sitemap.xml'), 'readPublic', $old);
$next = deliver($old, $now, $key, static function (array $body): int {
    $context = stream_context_create(['http' => [
        'method' => 'POST', 'header' => 'Content-Type: application/json; charset=utf-8',
        'content' => json_encode($body, JSON_THROW_ON_ERROR), 'timeout' => 15,
        'follow_location' => 0, 'ignore_errors' => true,
    ]]);
    @file_get_contents('https://api.indexnow.org/indexnow', false, $context);

    return (int) (explode(' ', $http_response_header[0] ?? '')[1] ?? 0);
});
$data = json_encode($next, JSON_THROW_ON_ERROR);
if (file_put_contents(STATE.'.tmp', $data) !== strlen($data) || !rename(STATE.'.tmp', STATE)) {
    throw new RuntimeException('Échec de sauvegarde IndexNow');
}
echo "IndexNow OK\n";
