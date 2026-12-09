# Database

Apply alongside [global instructions](../AGENTS.md) and [Architecture](ARCHITECTURE.md).

- Use MySQL as the primary database and Eloquent ORM for repository data access.
- Define foreign keys, appropriate indexes, and database constraints to enforce data integrity.
- Use transactions for atomic operations; services manage transaction boundaries when required.
- Prevent N+1 queries, paginate large datasets, and do not expose unrestricted queries to users.
- Schema creation/modification requires approval. Previously deployed migrations must remain unchanged; destructive database commands require explicit approval under AGENTS.md.
- Test relevant database constraints using isolated test databases. See [Testing](TESTING.md).

## Decisions pending approval

Domain schemas, relationships, constraints, and operation-specific transaction boundaries are undefined. Obtain relevant requirements and schema approval before implementation.
