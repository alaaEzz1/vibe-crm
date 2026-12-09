# Testing and code quality

Apply alongside [global instructions](../AGENTS.md).

## Tests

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

Execute relevant available tests and applicable quality checks after implementation, review changes, and report actual results and unexecuted checks. Apply the complete definition of done in AGENTS.md.

## Decisions pending approval

Coverage thresholds, Larastan level, and CI policy are undefined. Do not report them as established requirements or approved settings. Module test discovery and coverage paths are approved and documented in [Architecture](ARCHITECTURE.md).
