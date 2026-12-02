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
    'home' => '#top', 'shop' => '#new', 'products.show' => '#top', 'categories.index' => '#categories', 'categories.show' => '#categories',
    'edits.index' => '#edits', 'edits.show' => '#edits', 'one-of-one' => '#one', 'gift' => '#gift',
    'story' => '#story', 'help.condition' => '#trust', 'help.size' => '#trust', 'help.shipping' => '#trust',
    'help.exchanges' => '#trust', 'contact' => '#top', 'locale' => '#top', 'search' => '#top',
    'wishlist' => '#top', 'bag' => '#top', 'bag.add' => '#top', 'newsletter.store' => '#newsletter',
];
// Pages below the site root (products/<slug>.html) set this to '../' so every link and asset stays relative
$GLOBALS['PL_BASE'] = '';
function route($name, $parameters = [], $absolute = true)
{
    $base = $GLOBALS['PL_BASE'];
    if ($name === 'products.show') return $base . 'products/' . (is_array($parameters) ? reset($parameters) : $parameters) . '.html';
    if (!isset(PL_ROUTES[$name])) throw new RuntimeException("Unknown route [$name]");
    return ($base === '' ? '' : $base . 'index.html') . PL_ROUTES[$name];
}
// asset(): relative path plus a content hash, so a changed file is never served stale from cache
function asset($path, $secure = null)
{
    $file = dirname(__DIR__) . '/public/' . $path;
    if (!is_file($file)) throw new RuntimeException("Missing asset [$path]");
    return $GLOBALS['PL_BASE'] . $path . '?v=' . substr(md5_file($file), 0, 8);
}
function base_path($path = '') { return dirname(__DIR__) . ($path ? '/' . $path : ''); }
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

// ── HomeController ──────────────────────────────────────────────────────
$data = json_decode(file_get_contents($ROOT . '/resources/data/catalogue.json'));
// grade_name stands in for a Product accessor: the condition shown is the house grade, not the seller's words
$gradeNames = ['NWT' => 'New with tags', 'NWOT' => 'New, no tags', 'LN' => 'Like new', 'PL' => 'Pre-loved'];
// the same wording as the grade list on the homepage (home/story.blade.php)
$gradeNotes = [
    'NWT' => 'Never worn. The original tags are still attached.', 'NWOT' => 'Never worn. Tags removed or missing.',
    'LN' => 'Gently worn. No visible signs of wear.', 'PL' => 'Worn. Any sign of wear is photographed and described.',
];
$products = collect($data->products)->map(function ($p) use ($gradeNames, $gradeNotes) {
    $p->grade_name = $gradeNames[$p->grade] ?? null;
    $p->grade_note = $gradeNotes[$p->grade] ?? null;
    return $p;
});
$categories = collect($data->categories)->map(function ($c) use ($products) {
    $c->count = $products->where('category', $c->slug)->where('stock', '>', 0)->count();
    return $c;
});
$edits = collect($data->edits)->map(function ($e) { $e->count = count($e->product_ids); return $e; });
$featured = $products->firstWhere('featured', true);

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
        'name' => $featured->name . ', ' . strtolower($featured->colour),
        'fabric' => $featured->fabric . (($featured->fabric_source ?? null) === 'listing' ? " (seller's listing)" : ''),
        'size' => $featured->size . ($featured->size_note ? ' (' . $featured->size_note . ')' : ''),
        'condition' => $featured->grade_name ?? $featured->condition,
        'stock' => $featured->stock === 1 ? '1 of 1' : $featured->stock . ' available',
        'href' => route('products.show', $featured->slug),
    ],
    'copy' => [
        'eyebrow' => 'The Discovery Room',
        'lines' => ['Not everything beautiful', 'is made to be', 'found twice.'],
        'sub' => "Discover exceptional pieces from the world's most loved fashion labels.",
        'cta' => ['label' => 'ENTER THE COLLECTION', 'href' => route('shop')],
    ],
];

$shared = compact('products', 'categories', 'edits', 'hero') + [
    'title' => 'Pliette: one-of-one lingerie, sleepwear and homewear',
    'description' => 'Single pieces from well-known labels, chosen by hand, checked seam by seam and described exactly as they are. Lingerie, sleepwear, swimwear, homewear and robes.',
];

// ── Write the site ──────────────────────────────────────────────────────
$files->ensureDirectoryExists($DIST);
// files are overwritten in place, not deleted first: on Windows a running dev server keeps them open
foreach (['css', 'js', 'img', 'brand'] as $dir) $files->copyDirectory("$PUBLIC/$dir", "$DIST/$dir");
$files->copy("$PUBLIC/favicon.ico", "$DIST/favicon.ico");   // browsers ask for it at the root even with the SVG icon linked

$pages = ['index.html' => ['artifact' => false], 'preview.html' => ['artifact' => true]];
foreach ($pages as $name => $extra) {
    $html = $view->make('home', $shared + $extra)->render();
    file_put_contents("$DIST/$name", $html);
    echo "ok dist/$name " . strlen($html) . " bytes\n";
}

// ── ProductController@show: one page per listed piece ──────────────────
$files->ensureDirectoryExists("$DIST/products");
$GLOBALS['PL_BASE'] = '../';
foreach ($products as $product) {
    $category = $categories->firstWhere('slug', $product->category);
    $more = $products->where('slug', '!=', $product->slug)->where('stock', '>', 0)->values();
    $name = $product->name . ', ' . strtolower($product->colour);
    $html = $view->make('products.show', [
        'product' => $product, 'category' => $category, 'more' => $more, 'static' => true,
        'title' => $name . ' · ' . $product->brand . ' | Pliette',
        'description' => $product->brand . ' ' . $name . '. Size ' . $product->size . ($product->size_note ? ' (' . $product->size_note . ')' : '')
            . '. ' . ($product->grade_name ? $product->grade_name . '. ' : '') . 'One of one at Pliette.',
    ])->render();
    file_put_contents("$DIST/products/{$product->slug}.html", $html);
    echo "ok dist/products/{$product->slug}.html " . strlen($html) . " bytes\n";
}
$GLOBALS['PL_BASE'] = '';
