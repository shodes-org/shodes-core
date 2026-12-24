<?php

use Dotenv\Dotenv;

/**
 * The settings that a reader copies from `env.example.md` into `.env`.
 *
 * @return array<string, string|null>
 */
function exampleSettings(): array
{
    $document = (string) file_get_contents(base_path('env.example.md'));

    preg_match_all('/^```ini\R(.*?)^```/ms', $document, $blocks);

    // The README tells the reader to copy "the block", so there must be exactly one.
    expect($blocks[1])->toHaveCount(1);

    return Dotenv::parse($blocks[1][0]);
}

it('gives the settings for work on your own computer', function () {
    expect(exampleSettings())->toMatchArray([
        'APP_NAME' => 'shodes',
        'APP_ENV' => 'local',
        'APP_URL' => 'http://127.0.0.1:8000',
        'APP_LOCALE' => 'en',
        'APP_FALLBACK_LOCALE' => 'en',
        'DB_CONNECTION' => 'mysql',
        'DB_DATABASE' => 'shodes',
        'SESSION_DRIVER' => 'file',
        'CACHE_STORE' => 'file',
        'QUEUE_CONNECTION' => 'sync',
        'VITE_APP_NAME' => 'shodes',
    ]);
});

it('holds no key and no password', function () {
    $settings = exampleSettings();

    // `php artisan key:generate` needs the empty line `APP_KEY=` to write into.
    expect($settings)->toHaveKeys(['APP_KEY', 'DB_PASSWORD']);

    foreach ($settings as $name => $value) {
        if (preg_match('/KEY|PASSWORD|SECRET|TOKEN/', $name)) {
            expect((string) $value)->toBe('', "$name must be empty");
        }
    }
});
