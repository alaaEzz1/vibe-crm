# Business rules

Apply alongside [global instructions](../AGENTS.md), [Architecture](ARCHITECTURE.md), and [Security](SECURITY.md).

- Never invent requirements or business rules; clarify ambiguous behavior before dependent implementation.
- Put application/business logic in services, not controllers, repositories, or Blade templates.
- Changes to financial or sensitive business rules require explicit approval under AGENTS.md.
- Test approved business rules, unsuccessful outcomes, and edge cases. See [Testing](TESTING.md).

## Decisions pending approval

The original instructions define no domain-specific business rules. Workflows, calculations, state transitions, financial rules, and sensitive behavior remain undefined and pending approval. Module names and generated code are not evidence of approved business behavior.
