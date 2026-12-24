# Working rules

These rules say how a change gets into `shodes`. They apply to everyone who changes the project, people and AI tools alike. How code is written is in the [coding rules](coding-rules.md). How pages look and behave is in the [design rules](design-rules.md). AI tools also follow [`AGENTS.md`](../AGENTS.md).

## Words used here

| Word | Meaning |
| --- | --- |
| Task | One piece of work with a clear goal |
| Branch | A separate line of changes in Git. Work on it does not affect the main version |
| `main` | The branch that holds the main version of the project |
| Commit | One saved step in Git, with a short message |
| Merge | Bringing the changes of one branch into another |
| Worktree | An extra folder for the same project, with its own branch checked out |

In this document, the **core folder** is the folder above `docs/`, which holds `composer.json`. Run the commands in the core folder, unless the text names another folder.

## The steps of one task

1. **Agree on the task.** Write down what is to be built, what is left out, and when it counts as done. If something is unclear, ask the user before you start.
2. **Create a branch** for the task.
3. **Build it** in small commits. Add the tests together with the code.
4. **Run the check** with `composer check`.
5. **Show the result.** Say what changed, how to try it, and what is not done or not checked.
6. **Review.** The changes are checked against the checklist below.
7. **Correct.** Fix what the review found, in further commits, and run `composer check` again.
8. **Merge**, but only after the user has approved it.

If the work shows that the agreed task is wrong, tell the user and agree on the change before you go on.

## Branches

- One task is one branch. Do not put two tasks on one branch.
- Name the branch after the task. For example, the work for ticket 22 goes on the branch `ticket-00022`.
- Give each branch its own worktree. The main folder then stays on a version that runs.
- Each commit message says in a few words what changed, for example `Add the contact page`.

To create the branch and its folder, run this in the folder that contains `.git` (the hidden folder in which Git stores the history). For now, this is the folder above `core/`. Once `core/` is its own repository, it is `core/` itself. Do not run it inside `core/` before that, because the new folder would then be created inside `shodes`.

```bash
git worktree add ../shodes-ticket-00022 -b ticket-00022 main
```

If a tool has already created the branch and the folder for you, work there and do not create new ones.

A new folder does not contain the installed packages or your local settings file `.env`. [Install the project](../README.md#install) before you start it or run the check. Do this in the `core/` folder of the new worktree, and run `composer check` there too. Once `core/` is its own repository, the new worktree folder is itself the core folder.

To see everything a branch changes compared with `main`:

```bash
git diff main...ticket-00022
```

## Tests

- Every change in behaviour comes with a test.
- Test what should happen, and also what happens when something goes wrong.
- A fixed bug gets a test that fails without the fix.
- A change that no test can cover, such as a change to a text document, needs no new test. Say so, and say how you checked it instead.
- Never delete, skip or weaken a test or a check only to make it pass.

## The required check

This command must pass before a change is reviewed and before it is merged:

```bash
composer check
```

It runs these steps in this order and stops at the first one that fails:

| Step | What it checks |
| --- | --- |
| `npm run build` | The browser files can be built |
| `npm run types:check` | The types in the TypeScript and Vue files fit together |
| `npm run lint:check` | ESLint finds no problems in the JavaScript, TypeScript and Vue files |
| `npm run format:check` | These files are formatted the same way (Prettier) |
| `php vendor/bin/pint --test` | The PHP files are formatted the same way (Pint) |
| `php vendor/bin/phpstan analyse` | PHPStan finds no mistakes in the PHP code |
| `php vendor/bin/pest` | All tests pass (Pest) |

Before you run it:

- The packages must be installed: the PHP packages (`composer install`) and the JavaScript packages (`npm ci`). The check needs no `.env` file.
- If you have ever run `php artisan config:cache`, run `php artisan config:clear` first. Otherwise the tests would use the stored settings, including your real database.

`composer check` does not look for known security problems in packages. When you add or update a package, also run `composer audit` and `npm audit`.

## Review checklist

| Check | Question |
| --- | --- |
| Scope | Does the change do what the task says, and nothing more? |
| Tests | Are there tests for the change, including the failure cases? |
| Check | Does `composer check` pass? |
| Failure | What happens when this stops halfway? |
| Security | Is all input checked? Are passwords and keys kept out of Git and out of log files? Does opening a page or link (a `GET` request) leave the stored data unchanged? |
| Data | Can a change to the database lose data? |
| Design | If something visible changed: does it follow the [design rules](design-rules.md), and can it be used with the keyboard alone? |
| Documents | Do the documents still match the code? |
| Try-out | Can you follow the steps and see it work? |
| Open points | Is everything that is not done or not checked stated plainly? |

## Definition of done

A task is done when all of these are true:

- It does what was agreed.
- It has tests, or the reason why it needs none is stated.
- `composer check` passes.
- The documents it affects are updated.
- The review checklist has been gone through and the findings are fixed or accepted by the user.
- The steps to try it out and the open points are written down.
- The user has approved it.

## No merge without approval

Nothing is merged without the user's approval. A passing check or a finished review is not an approval. If you are not sure whether you have approval, ask.
