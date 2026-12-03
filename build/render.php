<?php
/*
 | Renders the homepage with Laravel's own Blade engine (illuminate/view) into a static site in dist/.
 | The views in resources/views are ordinary Laravel views: in a Laravel app they render unchanged.
 |
 | This file plays two roles that Laravel will take over later:
 |  1. HomeController: it loads the catalogue (today a JSON file, later Eloquent) and shapes the data.
 |  2. Helpers: asset(), route() and base_path() are stubbed so the views run outside Laravel.
 |     In Laravel the real helpers apply; the route names below must exist in routes/web.php.
 |
 | usage: php build/render.php
 */

require __DIR__ . '/php/vendor/autoload.php';

use Illuminate\Container\Container;
use Illuminate\Events\Dispatcher;
use Illuminate\Filesystem\Filesystem;
use Illuminate\View\Compilers\BladeCompiler;
use Illuminate\View\Engines\CompilerEngine;
use Illuminate\View\Engines\EngineResolver;
use Illuminate\View\Engines\PhpEngine;
use Illuminate\View\Factory;
use Illuminate\View\FileViewFinder;

$ROOT = dirname(__DIR__);
$PUBLIC = $ROOT . '/public';
$DIST = $ROOT . '/dist';

// ── Laravel helper stand-ins ─────────────────────────────────────────────
// Route names the views use. In the static build each points at its section of the homepage.
const PL_ROUTES = [
    'home' => '#top', 'shop' => 'shop.html', 'products.show' => '#top', 'categories.index' => '#categories', 'categories.show' => '#categories',
    'edits.index' => '#edits', 'edits.show' => '#edits', 'one-of-one' => '#one', 'gift' => '#gift',
    'story' => 'story.html', 'help.condition' => 'help.html#condition', 'help.size' => 'help.html#sizing', 'help.shipping' => '#trust',
    'help.exchanges' => 'help.html#exchanges', 'contact' => 'contact.html', 'search' => 'search.html',
    'wishlist' => 'wishlist.html', 'bag' => 'bag.html', 'bag.add' => 'bag.html', 'bag.remove' => 'bag.html', 'newsletter.store' => '#newsletter',
];
// Relative paths: PL_BASE reaches the language's root (links stay in the language), PL_ASSET the site root
// (assets are shared). PL_FILE is the page's own path inside its language, for the language switch.
$GLOBALS['PL_BASE'] = ''; $GLOBALS['PL_ASSET'] = ''; $GLOBALS['PL_FILE'] = 'index.html';
// where the built site is served from (GitHub Pages: /pliette/; a local server at the root: PL_SITE_BASE=/)
define('PL_SITE_BASE', rtrim(getenv('PL_SITE_BASE') ?: '/pliette', '/') . '/');
// the public address, for links that leave the site: canonical, language alternates, share images, sitemap
define('PL_SITE_URL', rtrim(getenv('PL_SITE_ORIGIN') ?: 'https://imsemoo.github.io', '/') . PL_SITE_BASE);
const PL_LOCALES = ['en' => '', 'ar' => 'ar/'];
$GLOBALS['PL_SITEMAP'] = [];
function route($name, $parameters = [], $absolute = true)
{
    $base = $GLOBALS['PL_BASE'];
    $param = is_array($parameters) ? reset($parameters) : $parameters;
    // the same page in the other language (Laravel: a locale prefix or a session switch)
    // preview.html exists in English only: its switch goes to the Arabic home
    if ($name === 'locale') return $GLOBALS['PL_ASSET'] . ($param === 'en' ? '' : $param . '/') . ($GLOBALS['PL_FILE'] === 'preview.html' ? 'index.html' : $GLOBALS['PL_FILE']);
    if ($name === 'products.show') return $base . 'products/' . $param . '.html';
    if ($name === 'categories.show') return $base . 'shop.html?kind=' . rawurlencode($param);
    if (!isset(PL_ROUTES[$name])) throw new RuntimeException("Unknown route [$name]");
    $to = PL_ROUTES[$name];
    // homepage sections: a bare #anchor on the homepage, index.html#anchor from any other page
    return $to[0] === '#' ? (($GLOBALS['PL_PAGE'] ?? 'home') === 'home' ? $to : $base . 'index.html' . $to) : $base . $to;
}
// asset(): relative path plus a content hash, so a changed file is never served stale from cache
function asset($path, $secure = null)
{
    $file = dirname(__DIR__) . '/public/' . $path;
    if (!is_file($file)) throw new RuntimeException("Missing asset [$path]");
    return $GLOBALS['PL_ASSET'] . $path . '?v=' . substr(md5_file($file), 0, 8);
}

// Translations, as Laravel does them: __() looks the English text up in lang/<locale>.json, trans_choice()
// picks a plural form ("{0} none|{1} one|[2,10] few|[11,*] many"; the Arabic forms follow Arabic counting).
function pl_locale($locale)
{
    $GLOBALS['PL_LOCALE'] = $locale;
    $f = dirname(__DIR__) . "/lang/$locale.json";
    $GLOBALS['PL_LANG'] = $locale !== 'en' && is_file($f) ? json_decode(file_get_contents($f), true, 512, JSON_THROW_ON_ERROR) : [];
}
function __($key = null, $replace = [], $locale = null)
{
    $line = $GLOBALS['PL_LANG'][$key] ?? $key;
    foreach ($replace as $k => $v) $line = str_replace(':' . $k, $v, $line);
    return $line;
}
function trans_choice($key, $number, array $replace = [], $locale = null)
{
    $line = $GLOBALS['PL_LANG'][$key] ?? $key;
    $chosen = null;
    foreach (explode('|', $line) as $part) {
        if (preg_match('/^\s*\{(\d+)\}\s*(.*)$/s', $part, $m) && (int) $m[1] === (int) $number) { $chosen = $m[2]; break; }
        if (preg_match('/^\s*\[(\d+),\s*(\d+|\*)\]\s*(.*)$/s', $part, $m) && $number >= $m[1] && ($m[2] === '*' || $number <= $m[2])) { $chosen = $m[3]; break; }
    }
    // plain "singular|plural" form
    $chosen ??= trim(explode('|', $line)[$number == 1 ? 0 : min(1, substr_count($line, '|'))]);
    foreach (['count' => $number] + $replace as $k => $v) $chosen = str_replace(':' . $k, $v, $chosen);
    return trim($chosen);
}
// app()->getLocale(), for the views
function app() { return new class { public function getLocale() { return $GLOBALS['PL_LOCALE'] ?? 'en'; } }; }
function base_path($path = '') { return dirname(__DIR__) . ($path ? '/' . $path : ''); }
function lang_path($path = '') { return dirname(__DIR__) . '/lang' . ($path ? '/' . $path : ''); }
function csrf_field() { return ''; }   // Laravel prints the hidden _token field here

// ── Blade, standalone ───────────────────────────────────────────────────
$app = new Container;
Container::setInstance($app);
$files = new Filesystem;
$cache = __DIR__ . '/php/cache';
$files->deleteDirectory($cache);
$files->ensureDirectoryExists($cache);
$blade = new BladeCompiler($files, $cache);
$resolver = new EngineResolver;
$resolver->register('blade', fn () => new CompilerEngine($blade, $files));
$resolver->register('php', fn () => new PhpEngine($files));
$view = new Factory($resolver, new FileViewFinder($files, [$ROOT . '/resources/views']), new Dispatcher($app));
$view->setContainer($app);
$app->instance('view', $view);
$app->instance(Illuminate\Contracts\View\Factory::class, $view);
$app->instance('blade.compiler', $blade);
// Blade asks the application for its namespace while it looks for class-based components
$app->instance(Illuminate\Contracts\Foundation\Application::class, new class { public function getNamespace() { return 'App\\'; } });

// ── Controllers, once per language ──────────────────────────────────────
// English is the source; every other language renders the same pages under dist/<locale>/ with its own
// lang/<locale>.json (Laravel's JSON translations: the English text is the key).
$catalogue = file_get_contents($ROOT . '/resources/data/catalogue.json');

$files->ensureDirectoryExists($DIST);
// files are overwritten in place, not deleted first: on Windows a running dev server keeps them open
foreach (['css', 'js', 'img', 'brand'] as $dir) $files->copyDirectory("$PUBLIC/$dir", "$DIST/$dir");
$files->copy("$PUBLIC/favicon.ico", "$DIST/favicon.ico");   // browsers ask for it at the root even with the SVG icon linked

foreach (PL_LOCALES as $locale => $dir) {
    pl_locale($locale);
    $out = $DIST . '/' . rtrim($dir, '/');
    $files->ensureDirectoryExists("$out/products");
    $up = $dir === '' ? '' : '../';            // from a locale's root to the site root

    // a page: where it sits inside the locale, so links stay inside the language and assets reach the site root
    $render = function ($file, $view_name, $data) use ($view, $out, $up, $dir, $locale) {
        $depth = substr_count($file, '/');
        // the page's public address and its other languages (Laravel: url()->current() and a locale-aware route)
        $listed = !isset($data['siteRoot']) && empty($data['artifact']);
        if ($listed) {
            $at = fn ($d) => PL_SITE_URL . $d . ($file === 'index.html' ? '' : $file);
            $data += ['canonical' => $at($dir), 'alternates' => array_map($at, PL_LOCALES)];
            // pages that only show this browser's own state are not worth a search engine's visit
            if (!in_array($file, ['bag.html', 'wishlist.html', 'search.html'])) $GLOBALS['PL_SITEMAP'][$file] = $data['alternates'];
        }
        $data += ['ogImage' => PL_SITE_URL . "img/og/site-$locale.jpg"];
        $GLOBALS['PL_BASE'] = isset($data['siteRoot']) ? $data['siteRoot'] . $dir : str_repeat('../', $depth);
        $GLOBALS['PL_ASSET'] = isset($data['siteRoot']) ? $data['siteRoot'] : str_repeat('../', $depth) . $up;
        $GLOBALS['PL_FILE'] = $file;
        $GLOBALS['PL_PAGE'] = $file === 'index.html' || $file === 'preview.html' ? 'home' : $file;
        $html = $view->make($view_name, $data)->render();
        file_put_contents("$out/$file", $html);
        echo "ok dist/$dir$file " . strlen($html) . " bytes\n";
    };

    // ── HomeController: data, shaped and translated ──
    $data = json_decode($catalogue);
    // grade_name stands in for a Product accessor: the condition shown is the house grade, not the seller's words
    $gradeNames = ['NWT' => __('New with tags'), 'NWOT' => __('New, no tags'), 'LN' => __('Like new'), 'PL' => __('Pre-loved')];
    $gradeNotes = [
        'NWT' => __('Never worn. The original tags are still attached.'), 'NWOT' => __('Never worn. Tags removed or missing.'),
        'LN' => __('Gently worn. No visible signs of wear.'), 'PL' => __('Worn. Any sign of wear is photographed and described.'),
    ];
    // price bands (EGP, upper limits inclusive): the finders, the shop filter and each piece's band share them
    $bandLimits = ['low' => 5000, 'mid' => 15000];
    $bands = ['low' => __('Up to EGP 5,000'), 'mid' => __('EGP 5,000 to 15,000'), 'high' => __('Over EGP 15,000')];
    $products = collect($data->products)->map(function ($p) use ($gradeNames, $gradeNotes, $bandLimits, $locale) {
        // a piece's own words in this language (colour, fabric, details, measurements, image descriptions)
        foreach ((array) ($p->{$locale} ?? []) as $field => $value) if ($field !== 'alt') $p->$field = $value;
        $alts = (array) ($p->{$locale}->alt ?? []);
        $walk = function ($img) use (&$walk, $alts) { if (is_object($img) && isset($img->src) && isset($alts[$img->src])) $img->alt = $alts[$img->src]; };
        foreach (['front', 'back'] as $k) $walk($p->images->$k ?? null);
        foreach (['front', 'back', 'reflection'] as $k) $walk($p->images->real->$k ?? null);
        foreach ($p->images->extra ?? [] as $img) $walk($img);
        $p->band = is_null($p->price) ? null : ($p->price <= $bandLimits['low'] ? 'low' : ($p->price <= $bandLimits['mid'] ? 'mid' : 'high'));
        $p->grade_name = $gradeNames[$p->grade] ?? null;
        $p->grade_note = $gradeNotes[$p->grade] ?? null;
        return $p;
    });
    $categories = collect($data->categories)->map(function ($c) use ($products) {
        $c->count = $products->where('category', $c->slug)->where('stock', '>', 0)->count();
        $c->name = __($c->name);
        $c->description = __($c->description);
        return $c;
    });
    $edits = collect($data->edits)->map(function ($e) { $e->count = count($e->product_ids); $e->word = __($e->word); $e->title = __($e->title); return $e; });
    $featured = $products->firstWhere('featured', true);
    $sizes = ['xs' => 'XS', 's' => 'S', 'm' => 'M', 'l' => 'L', 'xl' => 'XL'];

    // the hero's props: built with the homepage's paths
    $GLOBALS['PL_BASE'] = ''; $GLOBALS['PL_ASSET'] = $up; $GLOBALS['PL_PAGE'] = 'home'; $GLOBALS['PL_FILE'] = 'index.html';
    $i = $featured->images->real ?? $featured->images;   // the glass case shows the real cut-out photographs, never the styled room image
    $hero = [
        'room' => [
            'src' => asset('img/room-1920.webp'),
            'srcSet' => asset('img/room-800.webp') . ' 800w, ' . asset('img/room-1280.webp') . ' 1280w, ' . asset('img/room-1920.webp') . ' 1920w',
            'sizes' => '100vw', 'width' => 1920, 'height' => 1072,
        ],
        'piece' => [
            'image' => asset($i->front->src),
            'srcSet' => preg_replace_callback('/(\S+\.webp)/', fn ($m) => asset($m[1]), $i->front->srcset),
            'sizes' => '(max-width: 899px) 220px, (min-width: 1364px) 300px, 22vw',
            'width' => $i->front->width, 'height' => $i->front->height, 'alt' => $i->front->alt,
            'reflection' => asset($i->reflection->src),
            'back' => [
                'image' => asset($i->back->src),
                'srcSet' => preg_replace_callback('/(\S+\.webp)/', fn ($m) => asset($m[1]), $i->back->srcset),
                'alt' => $i->back->alt,
            ],
            'brand' => $featured->brand,
            'name' => $featured->name . __(', ') . mb_strtolower($featured->colour),
            'fabric' => $featured->fabric . (($featured->fabric_source ?? null) === 'listing' ? ' ' . __("(seller's listing)") : ''),
            'size' => $featured->size . ($featured->size_note ? ' (' . $featured->size_note . ')' : ''),
            'condition' => $featured->grade_name ?? $featured->condition,
            'stock' => $featured->stock === 1 ? __('1 of 1') : __(':n available', ['n' => $featured->stock]),
            'href' => route('products.show', $featured->slug),
        ],
        'copy' => [
            'eyebrow' => __('The Discovery Room'),
            'lines' => [__('Not everything beautiful'), __('is made to be'), __('found twice.')],
            'sub' => __("Discover exceptional pieces from the world's most loved fashion labels."),
            'cta' => ['label' => __('ENTER THE COLLECTION'), 'href' => route('shop')],
        ],
    ];

    $shared = compact('products', 'categories', 'edits', 'hero', 'bands') + [
        'title' => __('Pliette: one-of-one lingerie, sleepwear and homewear'),
        'description' => __('Single pieces from well-known labels, chosen by hand, checked seam by seam and described exactly as they are. Lingerie, sleepwear, swimwear, homewear and robes.'),
    ];
    $render('index.html', 'home', $shared + ['artifact' => false]);
    if ($locale === 'en') $render('preview.html', 'home', $shared + ['artifact' => true]);

    // ── ProductController@show: one page per listed piece ──
    foreach ($products as $product) {
        $category = $categories->firstWhere('slug', $product->category);
        $more = $products->where('slug', '!=', $product->slug)->where('stock', '>', 0)->values();
        $name = $product->name . __(', ') . mb_strtolower($product->colour);
        $render("products/{$product->slug}.html", 'products.show', [
            'product' => $product, 'category' => $category, 'more' => $more, 'static' => true,
            'ogImage' => PL_SITE_URL . "img/og/{$product->slug}-$locale.jpg",
            'title' => __(':name · :brand | Pliette', ['name' => $name, 'brand' => $product->brand]),
            'description' => __(':brand :name. Size :size.', ['brand' => $product->brand, 'name' => $name, 'size' => $product->size . ($product->size_note ? ' (' . $product->size_note . ')' : '')])
                . ' ' . ($product->grade_name ? $product->grade_name . '. ' : '') . __('One of one at Pliette.'),
        ]);
    }

    // ── ShopController@index: every piece, filtered in the page (static build) or by the controller (Laravel) ──
    $render('shop.html', 'shop.index', compact('categories', 'bands', 'sizes') + [
        'products' => $products->sortByDesc('id')->values(),   // newest first; the static build filters in the page
        'static' => true,
        'title' => __('Shop every piece | Pliette'),
        'description' => __('Every piece listed at Pliette: lingerie, sleepwear, swimwear, homewear and robes from well-known labels, filtered by kind, size and price.'),
    ]);

    // ── Wishlist, search and help: static pages; Laravel controllers pass the saved pieces / search results ──
    $grades = collect($gradeNames)->map(fn ($name, $code) => ['name' => $name, 'note' => $gradeNotes[$code]])->all();
    $pages = [
        'wishlist.html' => ['wishlist.index', ['title' => __('Saved pieces | Pliette'), 'description' => __('The pieces you have saved at Pliette, kept in this browser.')]],
        'search.html' => ['search.index', ['title' => __('Search | Pliette'), 'description' => __('Search every piece at Pliette by brand, piece, colour or fabric.')]],
        'help.html' => ['help.index', ['grades' => $grades, 'title' => __('Condition, sizing and exchanges | Pliette'), 'description' => __('How Pliette grades condition, gives sizes and handles exchanges.')]],
    ];
    $pages += [
        'story.html' => ['story.index', ['grades' => $grades, 'title' => __('How we choose | Pliette'), 'description' => __('How a piece reaches Pliette: found, checked seam by seam, graded, photographed as it is and listed once.')]],
        'contact.html' => ['contact.index', ['title' => __('Contact | Pliette'), 'description' => __('Ask Pliette about a piece, a size or an order.')]],
        'bag.html' => ['bag.index', ['title' => __('Your bag | Pliette'), 'description' => __('The pieces in your bag at Pliette, kept in this browser.')]],
    ];
    foreach ($pages as $file => [$name, $data]) {
        $render($file, $name, $data + ['products' => $products->sortByDesc('id')->values(), 'static' => true]);
    }
    // the not-found page. A static host serves it at whatever address was asked for, so its links start
    // from the site root, not from the missing address. Laravel renders errors/404 itself.
    $render('404.html', 'errors.404', ['siteRoot' => PL_SITE_BASE, 'title' => __('Page not found | Pliette'), 'description' => __('This page does not exist at Pliette.')]);
}
// sitemap.xml: every listed page with its language versions; robots.txt points to it.
// (robots.txt is read only at a domain's root, so under /pliette/ it waits for the shop's own domain.)
$xml = '<?xml version="1.0" encoding="UTF-8"?>' . "
" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "
";
foreach ($GLOBALS['PL_SITEMAP'] as $alternates) {
    foreach ($alternates as $href) {
        $xml .= "  <url>
    <loc>" . htmlspecialchars($href, ENT_XML1) . "</loc>
";
        foreach ($alternates as $lang => $alt) $xml .= '    <xhtml:link rel="alternate" hreflang="' . $lang . '" href="' . htmlspecialchars($alt, ENT_XML1) . "\" />
";
        $xml .= "  </url>
";
    }
}
file_put_contents("$DIST/sitemap.xml", $xml . "</urlset>
");
file_put_contents("$DIST/robots.txt", "User-agent: *
Allow: /

Sitemap: " . PL_SITE_URL . "sitemap.xml
");
echo "ok dist/sitemap.xml " . count($GLOBALS['PL_SITEMAP']) * count(PL_LOCALES) . " addresses
";

pl_locale('en');
