# Security

Apply alongside [global instructions](../AGENTS.md).

## Authentication and authorization

- Use Laravel authentication mechanisms and Spatie Laravel Permission.
- Enforce authorization before protected operations and permissions on the server; frontend authorization alone is insufficient.
- Use policies and gates where appropriate, verify resource ownership where applicable, and prevent privilege escalation.
- Changes to authorization rules or authentication/authorization architecture require approval under AGENTS.md.

## Input, output, and integrations

- Validate all external input; controllers use Form Requests.
- Protect against SQL injection, XSS, CSRF, IDOR, and mass assignment vulnerabilities.
- Escape untrusted output, including in Blade templates.
- Apply rate limiting where appropriate and treat external integrations as untrusted.
- Follow AGENTS.md restrictions on credentials, secret exposure, environment secrets, and weakening security controls.

## Decisions pending approval

Roles, permissions, ownership rules, protected workflows, authentication flows, and operation-specific rate limits are undefined. Do not infer them from package defaults or scaffolding.
