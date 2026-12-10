# Module Boundaries

Status: Responsibilities and inventory approved for this training project. Concrete contracts, schema and transaction boundaries remain pending approval. Scaffold generation does not authorize business implementation.

## Approved inventory and responsibilities

| Module | Status | Owns | Business collaborators / consumers (not code dependency directions) |
| --- | --- | --- | --- |
| Users | Enabled | Users, roles and permissions | Authorization across domains; each domain enforces record access |
| Customers | Enabled | Actual customer profiles | Leads conversion; financial modules reference customers |
| Leads | Enabled | Prospects, assignment, pipeline and conversion orchestration | Users, Customers, Activities, Quotations |
| Activities | Enabled | Follow-ups, notes and in-app reminders | Leads, Customers, Users |
| Services | Enabled | Service catalog and base prices | Quotations, Subscriptions |
| Quotations | Enabled | Offers, line snapshots, versions and approvals | Services, Leads/Customers; accepted offers consumed by Invoices |
| Invoices | Enabled | Receivables and invoice lifecycle; credit notes only if approved | Customers, Quotations, Subscriptions |
| Installments | Enabled; generated in this change | Schedules, due dates and outstanding installment amounts | Invoices; consumes approved allocations |
| Payments | Enabled | Manual payment recording, authorized approval, reasoned/audited reversal and FIFO allocations | Invoices, Installments |
| Subscriptions | Enabled | Monthly agreements and renewal scheduling | Customers, Services; requests invoice issuance |
| Reports | Enabled; generated in this change | Authorized read-only reporting logic and aggregation | Sales and financial domains; consumed by Dashboard |
| Dashboard | Enabled | Presentation of summary indicators | Reports; reporting logic belongs in Reports |
| Settings | Enabled | Shared settings, including configurable taxes | Relevant domains; no domain logic dumping ground |
| WhatsApp | Disabled; scaffold preserved | Reserved optional integration scaffold, outside V1 | No active V1 integration dependencies |

There are 14 preserved scaffolds, 13 enabled. No separate Roles or Permissions modules are required; both belong to Users. Services, Quotations and Subscriptions are existing modules, not proposed additions.

## Boundaries and cycle prevention

- Modular monolith following ARCHITECTURE.md and repository/service conventions. Each module owns its writes and invariants; consumers use approved public contracts, never arbitrary writes or another module's internals.
- The collaboration column identifies business relationships, not permission for reciprocal service calls or imports. Do not translate Leads/Activities/Quotations, Invoices/Subscriptions or Payments/Installments collaboration into circular code dependencies.
- Dashboard consumes Reports; Reports must not depend on Dashboard or mutate domain/financial records. Users owns roles/permission configuration; domains enforce authorization. Settings must not absorb domain logic.
- For other cross-module workflows, concrete public contracts, dependency directions, orchestration ownership and transaction boundaries remain pending design/approval. Record an acyclic dependency design before implementation; do not invent contracts or use events merely to hide cycles.
- Financial approval/allocation must be atomic across affected records; the mechanism and boundaries remain pending. Reports stays read-only.
- WhatsApp integration, online payments and execution team management are outside V1. Disabled WhatsApp code remains subject to linting, static analysis and test discovery.
