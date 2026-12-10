# CRM Business Rules
Status: Training decisions below are approved; other client-stated rules and proposed safeguards remain draft unless explicitly covered by those decisions. This change does not implement business functionality.

## Approved training project decisions

- A-01: Currency is SAR. Monetary precision is two decimal places with consistent rounding. Exact rounding mode and calculation order remain pending.
- A-02: Tax settings are configurable. Rates, tax inclusivity, effective dates and invoice/legal compliance remain pending.
- A-03: Allocate installments FIFO by oldest outstanding due date. Equal-date tie-breaking and other allocation details remain pending.
- A-04: Payments require approval by an authorized manager or company owner. Exact permission mapping and the remaining state machine are pending.
- A-05: Payment corrections use reversal with mandatory reason and audit history. Refunds, credit notes and replacement mechanics remain pending.
- A-06: Reject payment approval if its amount exceeds the outstanding invoice balance. Treatment of unapproved receipt evidence remains pending; do not invent customer-credit behavior.
- A-07: Notifications are in-app. Recipients, retry/read behavior and timing boundaries remain pending.
- A-08: Timezone is Asia/Riyadh. Supported languages are Arabic and English. No runtime timezone or frontend implementation is included in this scaffold change.
- A-09: WhatsApp integration, online payments and execution team management are outside V1. WhatsApp scaffold is preserved disabled.

These decisions settle the corresponding portions of P-02, P-03, P-05, P-06 and P-07 only. Remaining safeguards below remain proposals.

## Client-stated rules (other details still draft)
- BR-01: Sales staff access only assigned customer/lead records and cannot view company-wide revenue. Managers oversee sales staff; owner has full access; accountant manages finance.
- BR-02: Roles and permissions are configurable. Lead assignment and history remain company-owned.
- BR-03: Initial pipeline: New (created), Contacted (first contact recorded), Qualified (needs/services identified), Proposal Sent (quotation sent), Negotiation (negotiation started), Won (offer accepted), Lost (loss reason recorded). Stages can be added and reordered.
- BR-04: Won leads convert to customers without duplicate data entry; accepted quotation can generate an invoice.
- BR-05: Quotations support multiple services, editable prices, expiry, PDF and previous versions. Discounts require manager or owner approval.
- BR-06: Support full payments, unequal installment schedules and partial payments. Send reminders three days before installment due date.
- BR-07: Monthly subscriptions generate renewal invoices automatically and can be stopped or cancelled.
- BR-08: Accountants record payments manually; no online gateway in V1.

## Proposed financial and workflow safeguards - approval pending
- P-01: Invoice establishes receivable; installment schedule defines due amounts; payment records actual receipt. Receipt is not a new invoice.
- P-02: Payment approval workflow: Pending / Approved / Rejected / Reversed. Pending or rejected payments do not reduce balances; rejection requires reason. Approval and authority are settled by A-04; state transitions and rejection policy still require approval.
- P-03: Approved payments cannot be directly edited/deleted. Correct by linked reversal and, if needed, replacement with reason and audit history. Refunds and credit notes are distinct; confirm their scope and accounting treatment.
- P-04: Approval/reversal, allocation and balance updates are atomic and concurrency-safe. Prevent duplicate approval, allocation and renewal invoice generation.
- P-05: Installment totals equal the invoice amount; use fixed-precision money. Derive paid, partial and overdue status from approved allocations and due date. Asia/Riyadh and two-decimal consistent rounding are approved; exact rounding mode, calculation order and due-date boundaries remain pending.
- P-06: Approval above outstanding invoice balance is rejected under A-06; manual resolution and receipt-evidence handling remain pending. Customer credit balances and rescheduling are proposed exclusions.
- P-07: FIFO by oldest outstanding due date is approved under A-03; equal-date tie-breaking remains pending. Do not add manual allocation as an approved alternative.
- P-08: Preserve historical quotation line prices and approved versions. Define whether edits invalidate approval, when offers expire, and who can accept them.
- P-09: Prevent deletion of stages in use without approved migration policy; define allowed backward transitions, reopening lost leads and duplicate conversion behavior.
- P-10: Subscription renewal must be idempotent; define billing date, month-end handling, pause/cancel effects, and failed-job recovery.

## Acceptance scenarios (draft)
- Sales employee cannot access another employee's lead by URL or API, including report/export paths.
- A lost lead requires a reason; a won lead cannot create duplicate customer records on repeated conversion.
- A discounted quotation cannot bypass required approval; prior versions retain historical prices.
- Unequal installments sum to invoice total; partial payment leaves correct outstanding balance.
- Approval authority and reasoned/audited reversals are approved; proposed acceptance behavior is that pending/rejected payments leave balances unchanged and reversal restores allocations exactly once. Detailed transitions remain pending.
- Approval must reject amounts exceeding outstanding invoice balance; receipt handling remains pending.
- Repeated renewal job execution cannot create duplicate invoices for the same billing period.

## Open decisions before implementation
Exact rounding mode/calculation order; tax rates, inclusivity, effective dates and invoice compliance; equal-date FIFO tie-breaking; payment state transitions and permission mapping; receipt evidence/manual resolution; credit notes/refunds and replacement scope; customer credit balances/rescheduling exclusions; subscription dates, month-end handling, cancellation and recovery; in-app reminder recipients/retries and due-date boundaries; customer deduplication; exact record permissions/report visibility; quotation approval/acceptance/expiry transitions; stage transitions/deletion and reopening; concrete contracts, schemas and transaction boundaries. Obtain approval before implementing affected details. Deployment, backups, recovery, performance targets, UI prototype and acceptance criteria also remain pending.
