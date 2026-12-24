# Rules for AI tools

These rules are for AI tools that work on `shodes`, such as coding assistants.

## How this project works

`shodes` is planned as a platform for online shops. This folder, `shodes-core/`, holds its **core**: the basic part that every shop needs. The core has no shop features of its own.

Shop features are to come as **modules**, which are add-ons. Each module will get its own repository (its own project in Git). Later, a separate project will connect the core and the modules. **How the modules will be connected technically is not decided yet.** Do not invent a way, and do not build one unless the task asks for it.

### What is built

- A Laravel and Vue project with one page, the start page
- Its tests
- The check command `composer check`
- The separate repository for the core: <https://github.com/shodes-org/shodes-core>

### What is only planned

None of this exists yet:

- the shop features
- the modules
- the repositories of the modules
- the project that connects the core and the modules

The section [The future of shodes](README.md#the-future-of-shodes) in the README describes the plan. Do not treat anything in it as existing.

### Where to work

Work in `shodes-core/`, the folder that holds this file. Do not create modules, module folders or the connecting project unless the task asks for it.

### Where to run commands

| Command | Folder to run it in |
| --- | --- |
| `composer check` | `shodes-core/` |
| All install and start commands, such as `composer install`, `npm ci` and `composer dev` | `shodes-core/` |
| `git worktree add` | The folder that contains `.git`, for the core `shodes-core/` |

### Documents that exist twice

While `shodes-core/` is inside `shodes`, these eight documents exist twice: at the top of `shodes` and in `shodes-core/`.

- `AGENTS.md`
- `CLAUDE.md`
- `README.md`
- `env.example.md`
- `TODO.md`
- `docs/coding-rules.md`
- `docs/design-rules.md`
- `docs/working-rules.md`

**A change to one of these documents must be made in both versions, in the same task.**

- Only links, paths, commands and the explanation of the folders may differ between the two versions.
- For work inside `shodes-core/`, the version in `shodes-core/` counts. An AI session started there may load both versions.
- This rule ends when `shodes-core/` is no longer a folder inside `shodes`.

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
