# Design rules

These rules say how pages in `shodes` should look and behave. They apply to the light theme with English text, which is the only one the project has.

**The only source of design values is [`resources/css/app.css`](../resources/css/app.css).** This document explains that file. If the two differ, the file is right and this document must be corrected. To change a value, change it in that file, measure the contrast again and update this document in the same change. Do not write colour codes or sizes of your own into pages.

Some words used here:

- **Token**: a named value, such as the colour `primary`.
- **Class**: a short word on a page element that applies a style, such as `bg-primary` (primary colour as background). The classes come from Tailwind, the styling tool of the project.
- **px**: pixel. **rem**: a unit that follows the text size set in the browser. With the usual browser setting, 1rem is 16px.
- **Contrast**: how strongly a colour stands out from the colour behind it, from 1:1 (invisible) to 21:1 (black on white).

## Colours

| Token | Value | Use |
| --- | --- | --- |
| `background` | `#fafbfb` | Page surface |
| `foreground` | `#1c2625` | Normal text |
| `card` | `#ffffff` | Raised surface, with a border around it |
| `card-foreground` | `#1c2625` | Text on a card |
| `primary` | `#4a605d` | Main action and links (darker logo teal) |
| `primary-foreground` | `#ffffff` | Text on `primary` |
| `secondary` | `#e8eeed` | Surface of a quiet button. Never a text colour |
| `secondary-foreground` | `#263533` | Text on `secondary` |
| `muted` | `#f1f4f4` | Quiet surface. Never a text colour |
| `muted-foreground` | `#54615f` | Less important text |
| `accent` | `#fdedea` | Hover and selected surface (light logo coral). Never a text colour |
| `accent-foreground` | `#a3341f` | Text on `accent` |
| `destructive` | `#b3142f` | Errors and actions that delete or cannot be undone |
| `destructive-foreground` | `#ffffff` | Text on `destructive` |
| `border` | `#d5dedd` | Decorative dividers only |
| `input` | `#788f8c` | Edge of a form field or other control (logo teal) |
| `ring` | `#4a605d` | Focus ring |

Use a token in a class, for example `bg-card`, `text-primary` or `border-input`. Tailwind's own colours, such as `bg-gray-100`, are switched off.

### Allowed colour pairs for text

Use text only in these pairs. The accessibility standard WCAG 2.2 (level AA) asks for at least 4.5:1 for normal text, and every pair below meets it. The numbers are rounded down.

| Text | Surface | Contrast |
| --- | --- | --- |
| `foreground` | `background` | 14.96:1 |
| `foreground` | `muted` | 14.02:1 |
| `card-foreground` | `card` | 15.51:1 |
| `muted-foreground` | `background` | 6.22:1 |
| `muted-foreground` | `card` | 6.45:1 |
| `muted-foreground` | `muted` | 5.83:1 |
| `primary` | `background` | 6.48:1 |
| `primary` | `card` | 6.72:1 |
| `primary` | `muted` | 6.08:1 |
| `primary-foreground` | `primary` | 6.72:1 |
| `secondary-foreground` | `secondary` | 10.90:1 |
| `accent-foreground` | `accent` | 6.02:1 |
| `destructive` | `background` | 6.62:1 |
| `destructive` | `card` | 6.86:1 |
| `destructive` | `muted` | 6.20:1 |
| `destructive-foreground` | `destructive` | 6.86:1 |

### Logo colours

The original logo colours are **not used for body text**, or for any other text, links or button surfaces:

| Logo colour | Value | Contrast on white |
| --- | --- | --- |
| Teal | `#788f8c` | 3.43:1 |
| Coral | `#ee644c` | 3.19:1 |

Both are too light for text. The darker `primary` and `accent-foreground` replace them. The original teal appears as the `input` edge colour. The original coral has no token.

## Font

The font is **Rubik**. It is stored in the project in `resources/fonts/rubik/`, together with its licence (SIL Open Font License), so no other server is contacted. In the styles it is called `Rubik Variable`, and it covers the weights 300 to 900. Every page uses it by default. If it cannot load, the device's own font is shown.

The two stored font files cover Latin and extended Latin characters.

## Text sizes

There are six sizes. Each has its own line height (the height of one line of text). Tailwind's own sizes, such as `text-lg`, are switched off.

| Class | Size | Line height |
| --- | --- | --- |
| `text-caption` | 0.75rem (12px) | 1rem (16px) |
| `text-small` | 0.875rem (14px) | 1.25rem (20px) |
| `text-body` | 1rem (16px) | 1.5rem (24px) |
| `text-subtitle` | 1.125rem (18px) | 1.75rem (28px) |
| `text-title` | 1.5rem (24px) | 2rem (32px) |
| `text-display` | `clamp(1.75rem, 1.25rem + 2.5vw, 2.75rem)` | 1.1 times the size |

`text-display` grows with the width of the window, from 28px to 44px. Normal text is `text-body`, which pages use without any class.

## Spacing

One spacing step is 0.25rem (4px). Use only these steps for gaps, inner space and outer space:

| Step | 1 | 2 | 3 | 4 | 6 | 8 | 12 | 16 | 24 |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| Size in px | 4 | 8 | 12 | 16 | 24 | 32 | 48 | 64 | 96 |

For example, `p-4` is 16px of inner space and `gap-6` is a 24px gap. Other steps still work technically, so check this when you review a page.

## Corner radius

All radii are calculated from one base value, `--radius`, which is 0.5rem (8px).

| Class | Calculation | Size |
| --- | --- | --- |
| `rounded-sm` | `--radius` minus 0.25rem | 4px |
| `rounded-md` | `--radius` minus 0.125rem | 6px |
| `rounded-lg` | `--radius` | 8px |
| `rounded-xl` | `--radius` plus 0.25rem | 12px |

## Buttons

This is a rule for buttons that will be built. The project has no finished button yet.

- **Size:** at least 44 by 44 pixels. Use at least `min-h-12 min-w-12` (48px), because 48px is the first allowed spacing step above 44px.
- **Colours:**

  | Kind | Surface | Text |
  | --- | --- | --- |
  | Main action | `bg-primary` | `text-primary-foreground` |
  | Quiet action | `bg-secondary` | `text-secondary-foreground` |
  | Deleting or irreversible action | `bg-destructive` | `text-destructive-foreground` |

- **Radius:** `rounded-md`.
- **Focus:** keep the focus ring described below. Do not remove it.
- **Disabled** (the button cannot be used at the moment): set the HTML `disabled` attribute, and use `bg-muted`, `text-muted-foreground` and `cursor-not-allowed`. Where possible, say in text near the button why it is disabled.

## Focus marking

The focus ring shows which element will react to the keyboard. `app.css` draws it for every element reached by keyboard: a 2px solid line in the `ring` colour, 2px away from the element.

- Never hide the ring without an equally visible replacement.
- If the ring would be cut off, for example around an element that fills the window, it may be drawn inside the element with `focus-visible:-outline-offset-2`.
- The ring has enough contrast (at least 3:1) on `background` (6.48:1), `card` (6.72:1), `secondary` (5.72:1) and `accent` (5.91:1).

## Accessibility

Accessibility means that everyone can use a page, including people who see poorly or do not use a mouse. Check each page for these points:

- Text uses one of the allowed colour pairs.
- The edge of a field or control uses `input`, not `border`. `input` reaches the needed 3:1 on `background` (3.31:1), `card` (3.43:1) and `muted` (3.10:1). Do not place it on `secondary`, where it is below 3:1.
- Colour is never the only sign. An error also has a text that explains it.
- Everything can be reached and used with the keyboard alone, and the focus ring is visible.
- Buttons are at least 44 by 44 pixels.
- A page has a "Skip to main content" link and one main area, as the start page does in `resources/js/pages/Home.vue`.
- A page has one main heading, and images that carry meaning have a text description (`alt`).
- Movement is reduced for people who ask their device for less motion. `app.css` does this automatically for CSS animations and transitions. Movement made with program code must respect the same setting.
