<?php

declare(strict_types=1);

use DistortedFusion\BladeComponents\AssetManager;
use DistortedFusion\BladeComponents\BladeComponents;
use DistortedFusion\BladeComponents\Tests\Fixtures\FixtureAssetManager;
use DistortedFusion\BladeComponents\ThemeManager;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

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

it('serves the scripts', function (string $file) {
    FixtureAssetManager::boot($this->app->make('blade.compiler'), $this->app->make('router'));

    $response = $this->get('/ddfsn/'.$file)->assertOk();

    expect($response->headers->get('Content-Type'))->toStartWith('text/javascript')
        ->and($response->baseResponse->getFile()->getContent())
        ->toBe(file_get_contents(__DIR__.'/Fixtures/assets/'.$file));
})->with(['blade-components.js', 'blade-components.min.js']);

it('responds with not found when the scripts are not built', function (string $file) {
    FixtureAssetManager::$directory = 'missing';
    FixtureAssetManager::boot($this->app->make('blade.compiler'), $this->app->make('router'));

    $this->get('/ddfsn/'.$file)->assertNotFound();
})->with(['blade-components.js', 'blade-components.min.js']);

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

it('links the versioned script', function (string $environment, string $path) {
    $this->app['env'] = $environment;

    // Livewire is installed as a dev dependency, which adds the navigate attribute...
    $script = '<script src="http://localhost/ddfsn/'.$path.'" data-navigate-once';

    expect(FixtureAssetManager::ddfsnScripts())->toBe($script.'></script>')
        ->and(FixtureAssetManager::ddfsnScripts(['nonce' => 'abc']))->toBe($script.' nonce="abc"></script>');
})->with([
    ['local', 'blade-components.js?id=devhash'],
    ['production', 'blade-components.min.js?id=minhash'],
]);

it('does not link the script when the assets are not built', function () {
    FixtureAssetManager::$directory = 'missing';

    expect(FixtureAssetManager::ddfsnScripts())->toBeNull();
});

it('renders the script using the directive', function () {
    // The output depends on the assets being built...
    expect(render('@ddfsnScripts'))->toBe((string) AssetManager::ddfsnScripts());
});

it('renders the appearance script', function () {
    expect(render('@ddfsnAppearance'))
        ->toStartWith('<script>')
        ->toContain('window.DDFSN.applyAppearance(')
        ->and(BladeComponents::ddfsnAppearance(['nonce' => 'abc']))->toStartWith('<script nonce="abc">');
});
