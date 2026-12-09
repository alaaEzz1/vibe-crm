# Engineering instructions

## Global requirements

- Required stack: Laravel 12, PHP 8.2 or compatible, MySQL, Blade, Bootstrap, modular architecture, Repository and Service Pattern, Spatie Laravel Permission, PHPUnit, Laravel Pint, and Larastan. Verify actual installation and configuration.
- Follow Laravel conventions, SOLID, DRY, KISS, and YAGNI. Prefer readable, maintainable code; avoid unnecessary abstractions.
- Never invent requirements or business rules. Undefined decisions are pending approval; proposals and scaffolding do not establish approval.

## Read by task category

Read all documents relevant to the task before implementation:

| Task | Documentation |
| --- | --- |
| Modules, controllers, services, repositories, dependencies | [Architecture](docs/ARCHITECTURE.md) |
| Models, queries, schemas, migrations, transactions | [Database](docs/DATABASE.md) and [Architecture](docs/ARCHITECTURE.md) |
| Input handling, authentication, authorization, integrations | [Security](docs/SECURITY.md) |
| Templates, styling, layouts, frontend frameworks | [Frontend](docs/FRONTEND.md) and [Security](docs/SECURITY.md) |
| Tests, formatting, static analysis, verification | [Testing](docs/TESTING.md) |
| Domain workflows, financial or sensitive behavior | [Business rules](docs/BUSINESS_RULES.md) |

## Critical restrictions

- Obtain explicit approval before installing, updating, or removing dependencies; architectural changes; creating or modifying database schemas; changing authentication/authorization architecture or authorization rules; changing financial or sensitive business rules; modifying environment secrets; destructive commands; deleting unrelated files; modifying unrelated modules; committing or pushing; or production deployment.
- Never execute an unrestricted `composer update`. Never run `migrate:fresh`, `migrate:reset`, or `db:wipe` without explicit approval. Never modify previously deployed migrations.
- Never hardcode credentials/API keys or expose secrets in logs or responses. Do not weaken existing security controls.
- Never use production databases for testing, change tests merely to hide failures, or claim tests passed unless executed successfully. Report failures honestly.
- Stop when an unapproved architectural or security decision is required. Do not introduce React, Vue, or Livewire without approval.

## Workflow and definition of done

1. Inspect relevant files and installed dependencies; understand the request, affected components, risks, and dependencies. Clarify ambiguous requirements before dependent implementation.
2. Modify only relevant files, preserve existing functionality and established architecture, and avoid unrelated refactoring.
3. Execute relevant available tests and applicable quality checks, review changes, and consider security implications.
4. Report modified files, actual verification results, remaining risks, and limitations. Document known limitations.

A task is complete only when all approved requirements are implemented, relevant tests and applicable quality checks pass, no unrelated changes are introduced, security implications are considered, and known limitations and actual verification results are documented. Explicitly report unexecuted or unavailable checks.
