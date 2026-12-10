# Project Scope
Status: Proposed scope; client sign-off pending.

The module inventory and explicitly listed training decisions in [REQUIREMENTS.md](REQUIREMENTS.md) and [BUSINESS_RULES.md](BUSINESS_RULES.md) are approved for this training project. Commercial/client commitments and other draft requirements are not approved by that decision.

## V1 baseline
FR-01 through FR-13 in REQUIREMENTS.md, including manual WhatsApp follow-ups, quotations, invoices, installments, manual collections, monthly subscriptions and reporting. No automatic WhatsApp message ingestion.

## Optional separately priced extension
Official WhatsApp integration: conversation ingestion, assignment and history, subject to provider capabilities, account eligibility, consent, operating costs and technical feasibility. Do not promise historical import or unrestricted access to existing employee accounts.

## Exclusions

- WhatsApp integration is excluded from training V1; preserve its scaffold disabled. Any future integration requires separate approval.
- Execution-team project/task management.
- Online payment gateways.
- Customer credit balances and installment rescheduling (proposed V1 exclusions; confirm with client).
- Full accounting/general ledger, payroll and commissions unless separately agreed.
- Additional integrations and automation not explicitly listed.

## Commercial context

Approved training baseline: SAR, two-decimal precision with consistent rounding, configurable taxes, FIFO installment allocation by oldest outstanding due date, manager/owner payment approval, reasoned and audited reversal corrections, rejection of approvals exceeding invoice outstanding balance, in-app notifications, Asia/Riyadh timezone, and Arabic/English. Calculation, compliance, access and workflow details not settled by these decisions remain pending in BUSINESS_RULES.md.
Client scenario: SAR 15,000–20,000 baseline budget; up to SAR 25,000 if WhatsApp automation provides demonstrable value. Target delivery two to three months. These are client expectations, not a validated estimate or commitment. Source-code ownership requested; no developer usage subscription; milestone payments. Hosting, external fees, support, warranty, tax compliance and third-party license terms must be agreed separately.

## Acceptance and change control
- Approve scope, business rules, UI prototype, milestones and acceptance criteria before implementation.
- Each feature must satisfy its approved workflow, authorization and tests; UI must be functional, not placeholder-only.
- Defects and missing agreed functionality are corrected within agreed terms.
- New functionality or changes to approved rules require impact analysis, price/time estimate and written approval before implementation.
- Do not infer that a configurable role or setting implies an unlisted feature.
