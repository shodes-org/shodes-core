<?php

use Inertia\Testing\AssertableInertia;

it('shows the Inertia home page on the start page', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('<title data-inertia>shodes</title>', false)
        ->assertInertia(fn (AssertableInertia $page) => $page->component('Home'));
});

it('names the page shodes in lowercase, exactly once in the title', function () {
    $html = (string) $this->get('/')->getContent();

    expect(substr_count($html, '<title'))->toBe(1)
        ->and($html)->not->toContain('Shodes');
});

it('uses the logo as the icon of the page', function () {
    $this->get('/')->assertSee(
        '<link rel="icon" type="image/svg+xml" href="'.asset('logo.svg').'">',
        false,
    );
});

it('links the browser tab icon and the phone icon, and both files exist', function () {
    $this->get('/')
        ->assertSee(
            '<link rel="icon" href="'.asset('favicon.ico').'" sizes="16x16 32x32 48x48">',
            false,
        )
        ->assertSee(
            '<link rel="apple-touch-icon" href="'.asset('apple-touch-icon.png').'" sizes="180x180">',
            false,
        );

    expect(public_path('favicon.ico'))->toBeFile()
        ->and(public_path('apple-touch-icon.png'))->toBeFile();
});

it('has the Vue file for the home page, with the logo, a skip link and one main heading', function () {
    $page = (string) file_get_contents(resource_path('js/pages/Home.vue'));

    expect($page)->toContain('src="/logo.svg"')
        ->toContain('alt="shodes"')
        ->toContain('href="#main-content"')
        ->toContain('id="main-content"')
        ->and(substr_count($page, '<h1'))->toBe(1);
});
