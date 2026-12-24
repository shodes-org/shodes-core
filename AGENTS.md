# Rules for AI tools

These rules are for AI tools that work on `shodes`, such as coding assistants.

## Read first

Read these files before you change anything:

1. [`README.md`](README.md): what the project is and how to install, start and test it
2. [`docs/coding-rules.md`](docs/coding-rules.md): how code is written, tested and kept secure
3. [`docs/working-rules.md`](docs/working-rules.md): how a change gets into the project
4. [`docs/design-rules.md`](docs/design-rules.md): how pages look and behave

The three files in `docs/` apply to you in full. This file does not repeat them.

## Run the check

Run this before you hand over any change:

```bash
composer check
```

What it needs and what it does is described in [the working rules](docs/working-rules.md#the-required-check). If the check fails or cannot run, say so and show the message. Never report a check as passed when it did not run completely.

## Never do this

- **Never merge without the user's approval.** A passing check or a finished review is not an approval.
- **Never store secrets in Git.** A secret is a password, a key or a token. See [Secrets](docs/coding-rules.md#secrets).
- **Never change the logo,** `public/logo.svg`.
- **Never change other projects.** Work only inside `shodes`. You may read another project only when the task asks for it.
- **Never switch off a check to make it pass.** Do not delete, skip or weaken a test or a check.

## Ask the user first

Stop and ask, and wait for the answer:

- before you add a package
- before you delete data
- before you go beyond the task
- when a requirement is unclear

Do not fill a gap with your own guess.
