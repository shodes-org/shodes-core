<?php

use Illuminate\Support\Facades\File;

/**
 * @return list<string> the full paths of all files below the given folders or files
 */
function projectFiles(string ...$paths): array
{
    $files = [];

    foreach ($paths as $path) {
        $full = base_path($path);

        if (is_file($full)) {
            $files[] = $full;

            continue;
        }

        expect(is_dir($full))->toBeTrue("$path does not exist");

        foreach (File::allFiles($full) as $file) {
            $files[] = $file->getPathname();
        }
    }

    return $files;
}

it('keeps the logo unchanged', function () {
    // The checksum of the original logo in the `modulari` folder, so that the test does not need that folder.
    expect(hash_file('sha256', public_path('logo.svg')))
        ->toBe('418375d3a2a309c4cd7c7b9a284da61c488e813ad51101893f26a0af73b8976d');
});

it('loads every font from the project', function () {
    $css = (string) file_get_contents(resource_path('css/app.css'));

    preg_match_all('/@font-face\s*\{[^}]*\}/', $css, $faces);
    expect($faces[0])->not->toBeEmpty();

    foreach ($faces[0] as $face) {
        preg_match_all('/url\(\s*[\'"]?([^\'")]+)/', $face, $sources);
        expect($sources[1])->not->toBeEmpty();

        foreach ($sources[1] as $source) {
            expect($source)->toStartWith('../fonts/')
                ->and(resource_path('css/'.$source))->toBeFile();
        }
    }
});

it('asks no other server for a style or a font', function () {
    foreach (projectFiles('resources', 'vite.config.ts') as $file) {
        if (! preg_match('/\.(css|vue|ts|php)$/', $file)) {
            continue;
        }

        $content = (string) file_get_contents($file);

        expect($content)
            ->not->toMatch('~(url\(|@import\s)\s*[\'"]?(https?:)?//~i', $file)
            ->not->toMatch('~<(link|script)\b[^>]*(href|src)\s*=\s*[\'"](https?:)?//~i', $file)
            ->not->toMatch('~fonts\.(googleapis|gstatic|bunny)|use\.typekit|@fontsource~i', $file)
            ->not->toMatch('~\b(bunny|google)\s*\(~', $file);
    }
});

it('has every file that is linked in a document', function (string $document) {
    preg_match_all('/\]\(([^)]+)\)/', (string) file_get_contents(base_path($document)), $links);

    $targets = array_filter(
        $links[1],
        fn (string $link) => ! str_starts_with($link, '#') && ! preg_match('~^[a-z]+:~i', $link),
    );

    expect($targets)->not->toBeEmpty();

    foreach ($targets as $target) {
        $path = base_path(dirname($document).'/'.explode('#', $target)[0]);

        expect(file_exists($path))->toBeTrue("$document links to $target, which does not exist");

        // A link that leaves this folder would break once the core is its own repository.
        expect(str_starts_with((string) realpath($path), realpath(base_path()).DIRECTORY_SEPARATOR))
            ->toBeTrue("$document links to $target, which is outside the project");
    }
})->with([
    'README.md',
    'AGENTS.md',
    'env.example.md',
    'docs/coding-rules.md',
    'docs/design-rules.md',
    'docs/working-rules.md',
]);

it('tells AI tools how the project works and to change both versions of a document', function () {
    $rules = (string) file_get_contents(base_path('AGENTS.md'));

    // The section runs from its heading to the next heading of the same level.
    expect(preg_match('/^## How this project works$(.*?)(?=^## |\z)/ms', $rules, $section))->toBe(1);

    expect($section[1])
        ->toContain('### What is built')
        ->toContain('### What is only planned')
        ->toContain('### Documents that exist twice')
        ->toContain('**A change to one of these documents must be made in both versions, in the same task.**');

    // The rule has to name every document that exists twice.
    foreach ([
        'AGENTS.md',
        'CLAUDE.md',
        'README.md',
        'env.example.md',
        'TODO.md',
        'docs/coding-rules.md',
        'docs/design-rules.md',
        'docs/working-rules.md',
    ] as $document) {
        expect($section[1])->toContain("- `$document`");
    }
});

it('writes the name shodes in lowercase', function () {
    // `.env.example` is left out: some work environments block access to it.
    $files = projectFiles(
        'app',
        'routes',
        'resources/css',
        'resources/js',
        'resources/views',
        'config',
        'docs',
        'README.md',
        'AGENTS.md',
        'CLAUDE.md',
        'env.example.md',
    );

    $offending = array_values(array_filter(
        $files,
        fn (string $file) => str_contains((string) file_get_contents($file), 'Shodes'),
    ));

    expect($offending)->toBe([]);
});

it('has a real icon file with the sizes 16, 32 and 48', function () {
    $ico = (string) file_get_contents(public_path('favicon.ico'));

    // An icon file starts with 0, then the type 1 (icon), then the number of pictures.
    expect(strlen($ico))->toBeGreaterThan(6);
    $header = unpack('vreserved/vtype/vcount', $ico);

    expect($header['reserved'])->toBe(0)
        ->and($header['type'])->toBe(1)
        ->and($header['count'])->toBeGreaterThanOrEqual(3)
        ->and(strlen($ico))->toBeGreaterThanOrEqual(6 + 16 * $header['count']);

    $sizes = [];

    for ($i = 0; $i < $header['count']; $i++) {
        $entry = unpack('Cwidth/Cheight/Ccolors/Creserved/vplanes/vbits/Vlength/Voffset', $ico, 6 + 16 * $i);
        // 0 stands for 256 pixels.
        $width = $entry['width'] ?: 256;

        expect($entry['height'] ?: 256)->toBe($width)
            ->and($entry['length'])->toBeGreaterThan(0)
            ->and($entry['offset'] + $entry['length'])->toBeLessThanOrEqual(strlen($ico));

        $sizes[] = $width;
    }

    expect($sizes)->toContain(16, 32, 48);
});

it('has a phone icon that is a PNG of 180 by 180 pixels', function () {
    $size = getimagesize(public_path('apple-touch-icon.png'));

    expect($size)->not->toBeFalse()
        ->and($size[0])->toBe(180)
        ->and($size[1])->toBe(180)
        ->and($size[2])->toBe(IMAGETYPE_PNG);
});

it('has every picture that the README shows', function () {
    $readme = (string) file_get_contents(base_path('README.md'));

    preg_match_all('/<img\b[^>]*>/i', $readme, $tags);
    expect($tags[0])->not->toBeEmpty();

    $sources = [];

    foreach ($tags[0] as $tag) {
        expect(preg_match('/\ssrc\s*=\s*["\']([^"\']+)["\']/i', $tag, $source))->toBe(1, "$tag has no src");
        $sources[] = $source[1];
    }

    preg_match_all('/!\[[^\]]*\]\(\s*([^)\s]+)/', $readme, $markdownImages);

    foreach ([...$sources, ...$markdownImages[1]] as $source) {
        expect(is_file(base_path($source)))->toBeTrue("README.md shows $source, which does not exist");
    }
});

it('explains the planned future of shodes in the README', function () {
    $readme = (string) file_get_contents(base_path('README.md'));

    // The section runs from its heading to the next heading of the same level.
    expect(preg_match('/^## The future of shodes$(.*?)(?=^## |\z)/ms', $readme, $section))->toBe(1);

    expect($section[1])
        ->toContain('nothing of it is built yet')
        ->toContain('English is the **fallback language**');

    expect(strtolower($readme))
        ->not->toContain('modulari')
        ->not->toContain('installer');
});

it('draws the whole logo centred and not stretched in every icon picture', function () {
    $ico = (string) file_get_contents(public_path('favicon.ico'));
    $pictures = ['apple-touch-icon.png' => (string) file_get_contents(public_path('apple-touch-icon.png'))];

    // The pictures inside this icon file are stored as PNG.
    for ($i = 0; $i < unpack('vcount', $ico, 4)['count']; $i++) {
        $entry = unpack('Vlength/Voffset', $ico, 6 + 16 * $i + 8);
        $pictures["favicon.ico picture $i"] = substr($ico, $entry['offset'], $entry['length']);
    }

    foreach ($pictures as $name => $bytes) {
        $image = imagecreatefromstring($bytes);
        expect($image)->not->toBeFalse("$name cannot be read");

        $width = imagesx($image);
        $height = imagesy($image);
        $background = imagecolorsforindex($image, imagecolorat($image, 0, 0));
        // The browser icon is transparent around the logo, the phone icon is white.
        $transparent = $name !== 'apple-touch-icon.png';

        expect($width)->toBe($height, "$name is not square")
            ->and($background['alpha'])->toBe($transparent ? 127 : 0, "$name has the wrong background");

        $columns = [];
        $rows = [];

        for ($y = 0; $y < $height; $y++) {
            for ($x = 0; $x < $width; $x++) {
                $color = imagecolorsforindex($image, imagecolorat($image, $x, $y));
                $drawn = $transparent
                    ? $color['alpha'] < 115
                    : $color['red'] + $color['green'] + $color['blue'] < 735;

                if ($drawn) {
                    $columns[] = $x;
                    $rows[] = $y;
                }
            }
        }

        expect($columns)->not->toBeEmpty("$name is blank");

        // Equal margins on opposite sides, one pixel of rounding allowed.
        expect(abs(min($columns) - ($width - 1 - max($columns))))->toBeLessThanOrEqual(1, "$name is off centre")
            ->and(abs(min($rows) - ($height - 1 - max($rows))))->toBeLessThanOrEqual(1, "$name is off centre");

        // The logo is 1235 by 801. A stretched or cropped drawing has another shape.
        $shape = (max($columns) - min($columns) + 1) / (max($rows) - min($rows) + 1);

        expect($shape)->toBeGreaterThan(1235 / 801 - 0.1, "$name is too narrow")
            ->toBeLessThan(1235 / 801 + 0.1, "$name is too wide");
    }
})->skip(! extension_loaded('gd'), 'Needs the PHP extension gd to read the pictures.');
