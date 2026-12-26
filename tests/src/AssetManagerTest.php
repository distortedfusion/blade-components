<?php

declare(strict_types=1);

use DistortedFusion\BladeComponents\AssetManager;
use DistortedFusion\BladeComponents\BladeComponents;
use DistortedFusion\BladeComponents\ThemeManager;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

// The dist directory is a build artifact and not available in every environment.
$distIsMissing = ! file_exists(__DIR__.'/../../dist/manifest.json');

it('serves the stylesheet', function () {
    $response = $this->get('/ddfsn/blade-components.css')
        ->assertOk()
        ->assertHeader('Etag', '"'.ThemeManager::hashStyles().'"');

    expect($response->getContent())->toBe(ThemeManager::renderStyles())
        ->and($response->headers->get('Content-Type'))->toStartWith('text/css')
        ->and($response->headers->get('Cache-Control'))->toContain('public')->toContain('max-age=31536000');
});

it('serves the minified stylesheet', function () {
    BladeComponents::disableDefaultTheme();
    ThemeManager::register(['primary' => 'red', 'ring' => 'color-mix(in oklab, red 30%, blue)'], '.custom');

    $response = $this->get('/ddfsn/blade-components.min.css')->assertOk();

    expect($response->getContent())->toBe(
        ':root.dark{color-scheme:dark}.custom{--primary:red;--ring:color-mix(in oklab,red 30%,blue)}'
    );
});

it('responds with not modified when the stylesheet etag matches', function (string $uri) {
    $etag = $this->get($uri)->headers->get('Etag');

    $this->get($uri, ['If-None-Match' => $etag])->assertStatus(304);
    $this->get($uri, ['If-None-Match' => '"outdated"'])->assertOk();
})->with(['/ddfsn/blade-components.css', '/ddfsn/blade-components.min.css']);

it('serves the scripts', function (string $uri) {
    $response = $this->get($uri)->assertOk();

    expect($response->headers->get('Content-Type'))->toStartWith('text/javascript');
})->with(['/ddfsn/blade-components.js', '/ddfsn/blade-components.min.js'])
    ->skip($distIsMissing, 'Requires the built assets.');

it('creates cacheable file responses', function () {
    $manager = new AssetManager();
    $response = $manager->fileResponse(new Request(), __FILE__, 'text/javascript');

    expect($response->getStatusCode())->toBe(200)
        ->and($response->getEtag())->toBe('"'.hash_file('xxh128', __FILE__).'"')
        ->and($response->getLastModified()->getTimestamp())->toBe(filemtime(__FILE__));

    $request = new Request();
    $request->headers->set('If-None-Match', $response->getEtag());

    expect($manager->fileResponse($request, __FILE__, 'text/javascript')->getStatusCode())->toBe(304);
});

it('throws a not found exception when a file does not exist', function () {
    (new AssetManager())->fileResponse(new Request(), __DIR__.'/missing.js', 'text/javascript');
})->throws(NotFoundHttpException::class);

it('links the versioned stylesheet', function (string $environment, string $file) {
    $this->app['env'] = $environment;

    expect(render('@ddfsnStyles'))->toBe(
        '<link href="http://localhost/ddfsn/'.$file.'?id='.ThemeManager::hashStyles().'" rel="stylesheet" />'
    );
})->with([
    ['local', 'blade-components.css'],
    ['production', 'blade-components.min.css'],
]);

it('links the versioned script', function (string $environment, string $file) {
    $this->app['env'] = $environment;

    $manifest = json_decode(file_get_contents(__DIR__.'/../../dist/manifest.json'), true);

    expect(render('@ddfsnScripts'))
        ->toContain('src="http://localhost/ddfsn/'.$file.'?id='.$manifest['/'.$file].'"')
        ->and(BladeComponents::ddfsnScripts(['nonce' => 'abc']))->toContain(' nonce="abc"');
})->with([
    ['local', 'blade-components.js'],
    ['production', 'blade-components.min.js'],
])->skip($distIsMissing, 'Requires the built assets.');

it('renders the appearance script', function () {
    expect(render('@ddfsnAppearance'))
        ->toStartWith('<script>')
        ->toContain('window.DDFSN.applyAppearance(')
        ->and(BladeComponents::ddfsnAppearance(['nonce' => 'abc']))->toStartWith('<script nonce="abc">');
});
