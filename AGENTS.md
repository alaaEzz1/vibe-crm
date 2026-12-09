# AGENTS.md

## 1. Project Stack

- Laravel 12.
- PHP 8.2 or compatible.
- MySQL.
- Blade Templates.
- Bootstrap.
- Modular Architecture.
- Repository and Service Pattern.
- Spatie Laravel Permission.
- PHPUnit.
- Laravel Pint.
- Larastan.

## 2. General Engineering Principles

- Follow SOLID principles.
- Follow DRY, KISS, and YAGNI.
- Prefer readable and maintainable code.
- Avoid unnecessary abstractions.
- Follow Laravel conventions.
- Inspect existing code before implementation.
- Never invent requirements or business rules.
- Never assume a package is installed.
- Do not introduce architectural changes without approval.

## 3. Modular Architecture

- Organize features into domain-specific modules.
- Each module must have clearly defined responsibilities.
- Maintain explicit module boundaries.
- Avoid circular dependencies between modules.
- Avoid direct access to another module's internal implementation.
- Do not create unnecessary modules.
- Follow the approved module directory structure.

## 4. Controllers

- Keep controllers thin.
- Do not implement business logic inside controllers.
- Do not execute database queries directly inside controllers.
- Use dependency injection.
- Delegate business operations to services.
- Use Form Requests for validation.
- Enforce authorization before protected operations.

## 5. Services

- Services contain application and business logic.
- Services coordinate repositories and business operations.
- Define clear method responsibilities.
- Manage transaction boundaries when required.
- Do not return HTTP responses from services.
- Do not depend on controllers.
- Avoid unnecessary service-to-service dependencies.

## 6. Repositories

- Repositories handle data access.
- Use Eloquent ORM.
- Do not implement business logic inside repositories.
- Use dependency injection.
- Follow approved repository contracts.
- Avoid unnecessary generic base repositories.
- Prevent N+1 query problems.
- Use pagination for large datasets.
- Do not expose unrestricted queries to users.

## 7. Database

- Use MySQL as the primary database.
- Define foreign keys and appropriate indexes.
- Use database constraints to enforce data integrity.
- Use transactions for atomic operations.
- Never modify previously deployed migrations.
- Never execute destructive database commands without approval.
- Never run migrate:fresh, migrate:reset, or db:wipe
  without explicit approval.
- Obtain approval before creating or modifying the database schema.

## 8. Frontend

- Use Blade and Bootstrap.
- Do not introduce React, Vue, or Livewire without approval.
- Use reusable Blade components.
- Avoid duplicated markup.
- Support responsive layouts.
- Support accessibility.
- Escape untrusted output.
- Do not place business logic inside Blade templates.

## 9. Authentication and Authorization

- Use Laravel authentication mechanisms.
- Use Spatie Laravel Permission.
- Enforce permissions on the server side.
- Use policies and gates where appropriate.
- Never rely exclusively on frontend authorization.
- Prevent privilege escalation.
- Verify resource ownership where applicable.
- Obtain approval before changing authorization rules.

## 10. Security

- Validate all external input.
- Protect against SQL injection, XSS, CSRF, and IDOR.
- Never hardcode credentials or API keys.
- Never expose secrets in logs or responses.
- Prevent mass assignment vulnerabilities.
- Apply rate limiting where appropriate.
- Do not weaken existing security controls.
- Treat external integrations as untrusted.

## 11. Dependency Management

- Prefer native Laravel functionality.
- Reuse existing dependencies where appropriate.
- Never install, update, or remove packages without approval.
- Justify every proposed dependency.
- Verify Laravel and PHP compatibility.
- Provide the exact installation command.
- Never execute an unrestricted composer update.
- Commit dependency lockfiles when dependencies change.

## 12. Testing

- Use PHPUnit.
- Write meaningful tests for new functionality.
- Test successful and unsuccessful scenarios.
- Test validation and authorization.
- Test business rules and edge cases.
- Test database constraints where relevant.
- Never use production databases for testing.
- Never modify tests merely to hide implementation failures.
- Report failed tests honestly.
- Never claim a test passed unless it was executed successfully.

## 13. Code Quality

- Follow PSR-12 and Laravel Pint conventions.
- Use meaningful class, method, and variable names.
- Use appropriate PHP type declarations.
- Avoid duplicated logic.
- Remove unused imports.
- Avoid unnecessary comments.
- Use Larastan for static analysis when configured.
- Do not suppress analysis errors without justification.

## 14. Task Execution

Before implementation:

1. Inspect relevant existing files.
2. Understand the requested task.
3. Identify affected components.
4. Identify risks and dependencies.
5. Ask for clarification when requirements are ambiguous.

During implementation:

1. Modify only relevant files.
2. Preserve existing functionality.
3. Follow established architecture.
4. Avoid unrelated refactoring.
5. Stop when an unapproved architectural or security
   decision is required.

After implementation:

1. Execute relevant available tests.
2. Run applicable quality checks.
3. Review the changes.
4. Report modified files.
5. Report test results.
6. Report remaining risks and limitations.

## 15. Restricted Operations

Never perform the following without explicit approval:

- Install or remove dependencies.
- Modify database schemas.
- Change authentication or authorization architecture.
- Change financial or sensitive business rules.
- Modify environment secrets.
- Execute destructive commands.
- Delete unrelated files.
- Commit or push changes.
- Deploy to production.
- Modify unrelated modules.

## 16. Definition of Done

A task is complete only when:

- All approved requirements are implemented.
- Relevant tests pass.
- Applicable quality checks pass.
- No unrelated changes are introduced.
- Security implications are considered.
- Known limitations are documented.
- Actual verification results are reported.
