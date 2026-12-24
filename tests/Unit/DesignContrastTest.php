<?php

/**
 * @return array<string, string> the colours of `app.css`, by token name
 */
function designColours(): array
{
    $css = (string) file_get_contents(dirname(__DIR__, 2).'/resources/css/app.css');

    preg_match('/:root\s*\{([^}]*)\}/', $css, $root);
    preg_match_all('/--([a-z-]+):\s*(#[0-9a-f]{6})\s*;/i', $root[1] ?? '', $matches);

    return array_combine($matches[1], $matches[2]);
}

/** Contrast of two colours as WCAG 2.2 defines it. */
function contrast(string $first, string $second): float
{
    $luminance = function (string $hex): float {
        [$red, $green, $blue] = array_map(function (string $part): float {
            $value = hexdec($part) / 255;

            return $value <= 0.04045 ? $value / 12.92 : (($value + 0.055) / 1.055) ** 2.4;
        }, str_split(ltrim($hex, '#'), 2));

        return 0.2126 * $red + 0.7152 * $green + 0.0722 * $blue;
    };

    $values = [$luminance($first), $luminance($second)];

    return (max($values) + 0.05) / (min($values) + 0.05);
}

it('measures contrast correctly', function () {
    expect(contrast('#000000', '#ffffff'))->toEqualWithDelta(21.0, 0.001)
        ->and(contrast('#ffffff', '#ffffff'))->toEqualWithDelta(1.0, 0.001)
        ->and(contrast('#777777', '#ffffff'))->toBeLessThan(4.5);
});

it('gives text a contrast of at least 4.5 to 1', function (string $text, string $surface) {
    $colours = designColours();

    expect($colours)->toHaveKeys([$text, $surface])
        ->and(contrast($colours[$text], $colours[$surface]))->toBeGreaterThanOrEqual(4.5);
})->with([
    ['foreground', 'background'],
    ['foreground', 'muted'],
    ['card-foreground', 'card'],
    ['muted-foreground', 'background'],
    ['muted-foreground', 'card'],
    ['muted-foreground', 'muted'],
    ['primary', 'background'],
    ['primary', 'card'],
    ['primary', 'muted'],
    ['primary-foreground', 'primary'],
    ['secondary-foreground', 'secondary'],
    ['accent-foreground', 'accent'],
    ['destructive', 'background'],
    ['destructive', 'card'],
    ['destructive', 'muted'],
    ['destructive-foreground', 'destructive'],
]);

it('checks every text colour of the design values', function () {
    $textColours = array_filter(
        array_keys(designColours()),
        fn (string $name) => str_ends_with($name, 'foreground'),
    );

    // A new text colour needs its own pair in the list above.
    expect(array_values($textColours))->toEqualCanonicalizing([
        'foreground',
        'card-foreground',
        'muted-foreground',
        'primary-foreground',
        'secondary-foreground',
        'accent-foreground',
        'destructive-foreground',
    ]);
});

it('gives field edges and the focus ring a contrast of at least 3 to 1', function (string $line, string $surface) {
    $colours = designColours();

    expect(contrast($colours[$line], $colours[$surface]))->toBeGreaterThanOrEqual(3.0);
})->with([
    ['input', 'background'],
    ['input', 'card'],
    ['input', 'muted'],
    ['ring', 'background'],
    ['ring', 'card'],
    ['ring', 'secondary'],
    ['ring', 'accent'],
]);
