<?php

if (PHP_SAPI !== 'cli') {
    exit;
}
require __DIR__.'/indexnow.php';

function checkIndex(bool $ok): void
{
    if (!$ok) {
        throw new RuntimeException('Test de synchronisation échoué');
    }
}

$home = ORIGIN.'/';
$article = ORIGIN.'/reglement';
$hidden = ORIGIN.'/wiki/test';
$xml = '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
foreach ([$home, $article, $hidden, ORIGIN.'/profile', ORIGIN.'/admin', ORIGIN.'/payment.php?token=abc', 'https://other.invalid/'] as $url) {
    $xml .= '<url><loc>'.htmlspecialchars($url, ENT_XML1).'</loc></url>';
}
$xml .= '</urlset>';
$get = static function ($url) use ($home, $article, $hidden) {
    checkIndex(in_array($url, [$home, $article, $hidden], true));
    return '<link rel="canonical" href="'.htmlspecialchars($url).'">'
        .($url === $hidden ? '<meta name="robots" content="noindex">' : '')
        .'<main><article>VIP</article></main>';
};
$now = snapshot($xml, $get);
checkIndex(array_keys($now) === [$home, $article]);
$send = static function ($payload) use ($home, $article) {
    checkIndex($payload['urlList'] === [$home, $article]);
    checkIndex($payload['keyLocation'] === ORIGIN.'/indexnow-key.txt');

    return 202;
};
checkIndex(deliver([], $now, 'fake', $send) === $now);
checkIndex(deliver($now, $now, 'fake', fn () => throw new LogicException()) === $now);
$changed = snapshot($xml, fn ($url) => str_replace('VIP', 'VIP+', $get($url)));
checkIndex($now !== $changed);
try {
    deliver($now, $changed, 'fake', fn () => 429);
    throw new LogicException('Échec ignoré');
} catch (RuntimeException $e) {
    checkIndex(str_contains($e->getMessage(), 'Envoi refusé'));
}
unset($changed[$article]);
checkIndex(deliver($now, $changed, 'fake', $send) === $changed);
echo "IndexNow OK (HTTP simulé)\n";
