<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the application returns a successful response', function () {
    $response = $this->get('/');

    $response->assertOk()
        ->assertViewIs('frontend.landingpage')
        ->assertSee('href="'.route('home').'#beranda" data-spy="beranda"', false)
        ->assertSee('href="'.route('service').'" data-spy="layanan"', false)
        ->assertSee('href="'.route('article').'" data-spy="artikel"', false)
        ->assertSee('href="'.route('aboutus').'" data-spy="tentang"', false)
        ->assertSee('rel="icon" type="image/png" href="'.asset('assets/img/image.png').'"', false)
        ->assertSee('<main>', false)
        ->assertSee('SETUP AI.')
        ->assertSee('<footer', false)
        ->assertSee('© 2026 SIAP.AI')
        ->assertSee('const viewport', false);
});

test('frontend pages are reachable through their named routes', function (string $routeName, string $viewName) {
    $this->get(route($routeName))
        ->assertOk()
        ->assertViewIs($viewName);
})->with([
    ['service', 'frontend.service'],
    ['article', 'frontend.article'],
    ['aboutus', 'frontend.aboutus'],
]);
