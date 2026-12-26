@php
    $site = site_name();
    $path = request()->path();
    $banner = url('/assets/libertyparis/media/'.($path === '/' ? 'partage-v3.jpg' : 'partage-v2.jpg'));
    $alt = $path === '/' ? 'Logo Liberty Paris sur fond bleu nuit' : 'Liberty Paris, la tour Eiffel illuminée entre deux réverbères';
    $descriptions = [
        '/' => 'Rejoins Liberty Paris sur Garry’s Mod. Découvre le serveur Semi-Serious RP, ses métiers et les histoires de la communauté.',
        'reglement' => 'Consulte le règlement officiel de Liberty Paris et prépare ta première scène RP.',
        'faq' => 'Retrouve les réponses aux questions des joueurs de Liberty Paris.',
        'forum' => 'Suis les discussions de la communauté et partage tes idées pour Liberty Paris.',
        'gallery' => 'Découvre les scènes et les souvenirs des joueurs de Liberty Paris en images.',
        'wiki' => 'Explore les guides et les métiers de Liberty Paris pour faire tes premiers pas en ville.',
        'staff' => 'Découvre les membres de l’équipe qui accompagnent les joueurs de Liberty Paris.',
        'news' => 'Retrouve les dernières actualités et les annonces du serveur Liberty Paris.',
    ];
    $descriptions += array_map(fn ($guide) => $guide['description'], config('liberty-guides'));
    $public = isset($descriptions[$path]) || request()->is('news/*', 'wiki/*', 'forum/*', 'gallery/*');
    if (request()->routeIs('pages.show') && isset($page) && $page instanceof \Azuriom\Models\Page) {
        $public = ! $page->isRestricted();
    }
    if (request()->is('forum/profile/*', 'forum/users/*', '*/edit', '*/create')
        || (request()->routeIs('posts.show') && isset($post) && $post instanceof \Azuriom\Models\Post && ! $post->isPublished())) {
        $public = false;
    }
    if (request()->routeIs('wiki.pages.show') && isset($page) && $page instanceof \Azuriom\Plugin\Wiki\Models\Page) {
        $public = $page->category->is_enabled && $page->category->roles === null;
    }
    if (request()->routeIs('forum.discussions.show') && isset($discussion) && $discussion instanceof \Azuriom\Plugin\Forum\Models\Discussion) {
        $public = $public && ! $discussion->forum->is_private && $discussion->forum->roles === null;
    }
    if (request()->routeIs('forum.show') && isset($forum) && $forum instanceof \Azuriom\Plugin\Forum\Models\Forum) {
        $public = $public && ! $forum->is_private && $forum->roles === null;
    }
    $clean = static fn ($value) => \Illuminate\Support\Str::squish(strip_tags(html_entity_decode(
        (string) $value, ENT_QUOTES | ENT_HTML5, 'UTF-8'
    )));
    $title = $public && $path !== '/' ? $clean($__env->yieldContent('title')) : '';
    $title = $title !== '' ? $title.' | '.$site : $site.' — Serveur Garry’s Mod RP français';
    $description = $public ? $clean($__env->yieldContent('description')) : '';
    $section = $public ? (request()->segment(1) ?? '/') : '/';
    $description = $description ?: ($descriptions[$section] ?? ($clean(setting('description')) ?: $descriptions['/']));
    $description = \Illuminate\Support\Str::limit($description, 200);
    $url = $public ? url()->current() : url('/');
    $indexable = $public && ! request()->is('wiki/search', 'forum/search')
        && ! request()->hasAny(['q', 'search', 'token', 'signature', 'code']);
    $number = filter_var(request()->query('page'), FILTER_VALIDATE_INT);
    if (($path === 'news' && isset($posts) && $posts->isEmpty())
        || (request()->routeIs('wiki.pages.show') && isset($page) && $page instanceof \Azuriom\Plugin\Wiki\Models\Page && ! \Azuriom\Support\PublicContent::hasText($page->content))
        || (request()->routeIs('forum.show') && isset($forum) && $forum instanceof \Azuriom\Plugin\Forum\Models\Forum && $forum->discussions->isEmpty() && $forum->forums->isEmpty())) {
        $indexable = false;
    }
    if ($indexable && $number > 1 && request()->is('forum', 'forum/*', 'gallery')) {
        $url .= '?page='.$number;
    }
@endphp
@if($public)
    <title>{{ $title }}</title>
@elseif(request()->hasAny(['signature', 'token', 'code']))
    <title>{{ $site }}</title>
@else
    <title>@yield('title') | {{ $site }}</title>
@endif
@if($indexable)
    <link rel="canonical" href="{{ $url }}">
    <meta name="robots" content="max-image-preview:large">
    @if($path === '/')
        @php
            $website = ['@context' => 'https://schema.org', '@type' => 'WebSite', 'name' => $site, 'url' => $url];
        @endphp
        <script type="application/ld+json">@json($website)</script>
        @php
            $organization = ['@context' => 'https://schema.org', '@type' => 'Organization',
                'name' => $site, 'url' => $url, 'logo' => url('/assets/libertyparis/media/organisation-v1.png'),
                'sameAs' => ['https://discord.libertyparis-rp.fr/', 'https://tiktok.libertyparis-rp.fr/']];
        @endphp
        <script type="application/ld+json">@json($organization)</script>
    @else
        @php
            $breadcrumb = ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => $site, 'item' => url('/')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $clean($__env->yieldContent('title')), 'item' => $url],
            ]];
        @endphp
        <script type="application/ld+json">@json($breadcrumb)</script>
    @endif
@else
    <meta name="robots" content="noindex">
@endif
<meta name="description" content="{{ $description }}">
<meta property="og:site_name" content="{{ $site }}">
<meta property="og:locale" content="fr_FR">
<meta property="og:type" content="{{ $public && $__env->yieldContent('type') === 'article' ? 'article' : 'website' }}">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:url" content="{{ $url }}">
<meta property="og:image" content="{{ $banner }}">
<meta property="og:image:type" content="image/jpeg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="{{ $alt }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $title }}">
<meta name="twitter:description" content="{{ $description }}">
<meta name="twitter:image" content="{{ $banner }}">
<meta name="twitter:image:alt" content="{{ $alt }}">
