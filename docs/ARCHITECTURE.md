# Architecture

Apply alongside [global instructions](../AGENTS.md).

## Modules

- Organize features into domain-specific modules with clear responsibilities and explicit boundaries.
- Avoid circular dependencies and direct access to another module's internal implementation.
- Do not create unnecessary modules. Follow the approved module directory structure.

### Approved module structure

Paths below are relative to `Modules/<ModuleName>/`:

```text
app/
  Http/Controllers/
  Http/Requests/
  Models/
  Repositories/Contracts/
  Services/
  Providers/
  Policies/
database/
  migrations/
  factories/
  seeders/
resources/views/
routes/
tests/
  Feature/
  Unit/
```

Repository implementations live in `app/Repositories/`; contracts live in its `Contracts/` subdirectory. Retain package scaffold files including `module.json`, `composer.json`, `config/`, and asset configuration.

`config/modules.php` retains installed package defaults except for approved generator settings. Initial directory generation is enabled for Models, Requests, Repositories, Services, Policies, and contracts through the `interfaces` generator. Its path is `app/Repositories/Contracts` and namespace is `Repositories\Contracts`. These settings affect future generation; they do not retrofit existing modules or create implementations.

### Autoloading and providers

- Preserve Composer merge-plugin inclusion of `Modules/*/composer.json` and module PSR-4 mappings: `Modules\<ModuleName>\` maps to `app/`, with separate database and test mappings.
- Preserve Laravel package discovery, module discovery through `module.json`, and activation in `modules_statuses.json`.
- Register the main module provider through `module.json`; it extends the package's `ModuleServiceProvider`. Keep Event/Route providers in its `$providers` property rather than duplicating registration in `bootstrap/providers.php`.
- Repository interface-to-implementation bindings belong in the module provider's `register(): void`. Explicitly bind approved contracts to concrete repositories using the container; the package does not bind them automatically. Preserve `parent::register()` when overriding `register()` so Event/Route providers remain registered. Inject contracts into services; avoid unnecessary generic base repositories.

### Module tests

Root `phpunit.xml` discovers `Modules/*/tests/Unit` and `Modules/*/tests/Feature` alongside root tests. Coverage sources include `Modules/*/app` alongside root `app/`. Module test namespaces remain defined by module Composer autoload configuration.

## Controllers

- Keep controllers thin; delegate business operations to services.
- Do not put business logic or direct database queries in controllers.
- Use dependency injection, Form Requests for validation, and authorization before protected operations. See [Security](SECURITY.md).

## Services

- Services contain application/business logic and coordinate repositories and business operations.
- Define clear method responsibilities; manage transaction boundaries when required. See [Database](DATABASE.md).
- Do not return HTTP responses or depend on controllers. Avoid unnecessary service-to-service dependencies.

## Repositories

- Repositories handle data access through Eloquent ORM, without business logic.
- Use dependency injection and approved repository contracts.
- Avoid unnecessary generic base repositories. Follow query requirements in [Database](DATABASE.md).

## Dependencies

- Prefer native Laravel functionality and reuse existing dependencies where appropriate.
- Inspect installation rather than assuming a package is installed.
- Justify every proposed dependency, verify Laravel/PHP compatibility, and provide the exact installation command before seeking installation approval.
- Commit dependency lockfiles when dependencies change; committing itself requires approval under AGENTS.md.

## Decisions pending approval

The structure, binding location and responsibilities in [MODULES.md](MODULES.md) are approved for this training project. All 14 scaffolds are preserved: 13 enabled, WhatsApp disabled. Roles and permissions belong to Users; Dashboard owns presentation and Reports owns read-only reporting logic.

Cross-module collaboration must use approved public contracts and remain acyclic. MODULES.md lists business collaborators, not code dependency directions. Do not introduce reciprocal imports or access another module's internals. Concrete contracts, dependency directions for coupled workflows, orchestration and transaction boundaries remain pending design/approval. Scaffold generation authorizes no business schemas or behavior.
