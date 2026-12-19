# Roadmap

ContractFlow is heading toward a contract lifecycle platform for small and mid-sized companies: from the first draft, through approval and signature, to renewal or termination.

Principles for every item below:

- **Tenant isolation is tested, not assumed.** Each feature ships with tests that prove one tenant cannot read or change another tenant's data.
- **API first.** Features land in the JWT REST API with OpenAPI docs, then in the UI.
- **ContractFlow prepares data; it does not send messages.** Reminders and alerts are exposed as exports and calendar feeds that other tools consume.

## 1. Foundation

- [x] Fail-closed tenant scoping in the API, with isolation tests
- [ ] Green test suite: give `UserFactory` a tenant, and either load the tenant web routes again (`routes/tenant.php` is not registered while `TenancyServiceProvider::boot()` is empty) or remove the starter's unused routes and their tests
- [ ] `.env.example` and a setup guide (`composer setup`, `php artisan jwt:secret`)
- [ ] CI on GitHub Actions: Pest, Vitest and Pint on every push
- [ ] Roles per tenant (admin, editor, viewer) enforced with policies, replacing `authorize(): true`
- [ ] Registration hardening: unique tenant slugs and no exception messages in API responses

## 2. Contract lifecycle

- [ ] Explicit status workflow (draft → in review → active → expired, renewed or terminated) enforced by a state machine with tests for every transition
- [ ] Renewal terms: auto-renewal flag, notice period and a computed "decide by" date
- [ ] Approval steps for contracts above a value threshold set by each tenant
- [ ] Audit trail: who changed what and when, per tenant

## 3. Documents

- [ ] Upload signed PDFs to tenant-scoped storage
- [ ] Version history per contract, with a side-by-side diff of the extracted text
- [ ] Key-field extraction from PDFs (parties, dates, value, renewal terms) behind a pluggable extractor, rule-based first, with a review screen before anything is saved

## 4. Insights

- [ ] Reports: value by client, type and month, and the renewal pipeline for the next 90 days, with CSV export
- [ ] Per-tenant calendar feed (ICS) of renewal and expiry dates, so deadlines show up in any calendar app
- [ ] Full-text search across contracts and documents

## Out of scope

- Sending email, SMS or chat messages. Delivery is left to the tools that read ContractFlow's exports and feeds.
