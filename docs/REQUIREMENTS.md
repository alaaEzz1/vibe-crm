# CRM Requirements
Status: Draft for client validation; not authorization to implement.

Training approval: the decisions below and the module responsibilities in [MODULES.md](MODULES.md) are approved for this training project. Other client-stated requirements remain draft. This change authorizes documentation and scaffolding, not business feature implementation.

## Approved training decisions

- Currency SAR; monetary precision two decimal places with consistent rounding. Exact rounding mode and calculation order remain pending.
- Configurable tax settings; rates, inclusivity, effective dates and legal invoice compliance remain pending.
- FIFO allocation by oldest outstanding installment due date; equal-date tie-breaking remains pending.
- Payment approval by an authorized manager or company owner; corrections by reversal with mandatory reason and audit history. Reject approval above the outstanding invoice balance.
- In-app notifications, Asia/Riyadh timezone, Arabic and English languages. Detailed recipients, retry behavior and localization acceptance criteria remain pending.
- Roles and permissions belong to Users. Dashboard presents summaries; Reports owns reporting logic.
- WhatsApp integration, online payments and execution team management are excluded from V1. Manual source tracking and conversation links do not authorize integration.

## Context
Digital marketing agency providing advertising, social media, branding, SEO and content services. Five sales employees, targeting fifteen within twelve months. Replace fragmented Excel and WhatsApp tracking.

## Functional requirements
| ID | Requirement |
|---|---|
| FR-01 | Manage users, configurable roles and permissions; enforce record-level access. |
| FR-02 | Capture leads from manually recorded website, WhatsApp, campaigns and referrals; assign and reassign leads; retain history. |
| FR-03 | Manage configurable sales stages and ordering; enforce approved transition rules. |
| FR-04 | Record contacts, notes, follow-ups and reminders. Provide a WhatsApp conversation link. |
| FR-05 | Convert won leads into customers without re-entering their information. |
| FR-06 | Manage services and editable base prices. |
| FR-07 | Create multi-service quotations with adjustable prices, discount approval, expiry, PDF export and retained previous versions. |
| FR-08 | Issue invoices from accepted quotations. |
| FR-09 | Support full payment, unequal installment schedules and partial payments; remind users three days before installment due dates. |
| FR-10 | Allow accountants to record payments manually and track outstanding amounts. |
| FR-11 | Manage monthly subscriptions, automatically issue renewal invoices, and support stopping or cancelling subscriptions. |
| FR-12 | Provide sales performance, collections, outstanding balances and follow-up reports with role-appropriate access. |
| FR-13 | Provide dashboard summaries and configurable system settings. |

## Access requirements
- Owner: full access, revenue reports and permission management.
- Sales manager: all sales staff and leads, assignment, quotation and discount approval.
- Sales employee: assigned records only, follow-ups and quotation creation; no company-wide revenue.
- Accountant: invoices, payments, installments, collections and financial reports.
- Exact access to customer financial details and subscription administration requires approval.

## Non-functional requirements (proposed)
- Server-side validation, authorization and record-level query restrictions; never rely on hidden UI controls alone.
- Transactional financial writes, audit history and duplicate-operation prevention.
- Responsive, accessible Blade/Bootstrap UI with consistent states and working interactions. Approve a visual prototype and update FRONTEND.md before UI implementation.
- Automated tests for critical workflows, authorization and financial invariants.
- Arabic and English are approved; deployment, backups, recovery and performance targets require agreement.
