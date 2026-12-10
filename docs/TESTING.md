# Testing and code quality

Apply alongside [global instructions](../AGENTS.md).

## Tests

- Existing PHPUnit globs discover `Modules/*/tests/Unit` and `Modules/*/tests/Feature` across all 14 scaffolds, including disabled modules. Coverage sources include `Modules/*/app`; no XML change is needed.
- Scaffold tests verify all 13 enabled modules' index view registration and HTTP 501 create/show/edit placeholders, and disabled WhatsApp's preserved files and absent provider, view namespace and routes. Its inactive controller index is also an HTTP 501 placeholder because its namespace is intentionally unregistered.
- Larastan explicitly includes root application code and every module application directory, including disabled WhatsApp. New approved modules must be added to analysis paths.

- Use PHPUnit and meaningful tests for new functionality.
- Cover successful and unsuccessful scenarios, validation, authorization, business rules, and edge cases.
- Test database constraints where relevant; never use production databases for testing.
- Never change tests merely to hide failures. Report failed tests honestly and claim success only for tests actually executed successfully.

## Code quality

- Follow PSR-12 and Laravel Pint conventions.
- Use meaningful class, method, and variable names and appropriate PHP type declarations.
- Avoid duplicated logic, remove unused imports, and avoid unnecessary comments.
- Use Larastan for static analysis when configured. Do not suppress analysis errors without justification.

## Verification

Approved local quality commands:

| Command | Check |
| --- | --- |
| `composer quality:lint` | Pint Laravel preset, check only; does not reformat files |
| `composer quality:analyse` | Larastan level 5 for root `app/` and all current module `app/` directories |
| `composer quality:test` | PHPUnit using root `phpunit.xml`, without writing a result cache |
| `composer quality:check` | Runs lint, analysis, then tests; stops on the first failing check |

`pint.json` selects the Laravel preset. `phpstan.neon` loads the installed Larastan extension and lists application paths explicitly; add each new module's `app/` path when a module is approved and created. No PHPStan baseline or error suppressions are configured. Run individual commands to collect all results when the aggregate command stops early. These commands do not install dependencies or configure CI.

Execute relevant available tests and applicable quality checks after implementation, review changes, and report actual results and unexecuted checks. Apply the complete definition of done in AGENTS.md.

## Decisions pending approval

Coverage thresholds remain undefined and pending approval. Larastan level 5 and the local quality commands above are approved. Module test discovery and coverage paths are approved and documented in [Architecture](ARCHITECTURE.md).

## Continuous integration

`.github/workflows/quality.yml` runs on pushes to `main` and pull requests targeting `main`, using Ubuntu, PHP 8.2, and Node.js 22. It installs locked Composer dependencies and frontend dependencies with `npm ci`, builds assets, runs `composer quality:check`, and audits locked Composer dependencies. Composer downloads and npm downloads are cached; installations still run on cache hits.

CI creates its own minimal `.env` and ephemeral application key, uses in-memory SQLite and array-backed cache/session/mail, and does not use production credentials or databases. No migrations are needed for the existing tests. Each check fails the job on error; the audit also runs after earlier failures unless the run is cancelled. Action resolution, clean Ubuntu installation/build behavior, cache integration, and live advisory results require a GitHub run.
