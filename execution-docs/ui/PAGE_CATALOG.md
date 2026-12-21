# Page Catalog

Document ID: UI-PAGE-CATALOG
Status: Phase 3 Order Verified
Version: 1.3
Source of Truth: execution-docs
Related Wiki Sources: project-wiki/ui-ux/README.md
Dependencies: ../business/USER_JOURNEY_MAP.md, DESIGN_SYSTEM.md, DESIGN_TOKENS.md, COMPONENT_STANDARDS.md
Next Documents: FORM_CATALOG.md, DASHBOARD_CATALOG.md

Purpose: list UI pages before design or implementation tasks.

| Page | Actor | System | Status |
|---|---|---|---|
| Public homepage | Visitor | Storefront, Catalog | Phase 2 verified |
| Admin login / dashboard / password | Staff | Auth, Admin | Phase 1 verified |
| Brand / category management | Owner, Admin | Catalog | MVP implemented |
| Product management + image gallery | Staff | Product, Inventory | MVP implemented |
| 403 / 404 | Any | Error handling | Phase 1 verified |
| Product listing / detail / category browsing | Visitor | Catalog | Phase 2 verified |
| Customer login / register | Visitor | Auth, Customer | Phase 3 verified |
| Cart | Guest, Customer | Order | Phase 3 verified |
| Checkout | Customer | Order, Payment | Phase 3 verified |
| Customer orders | Customer | Order | Phase 3 verified |
| Admin orders | Staff | Order, Payment | Phase 3 verified |

Rule: each page must link to a user journey, system module, API needs and acceptance criteria before completion.

Design rule: pages comply with accepted tokens, RTL, responsive behavior and shared components. Admin pages use Blade/Tabler Bootstrap 5; SPA frameworks are rejected.

Payment provider and credentials remain pending owner input; checkout currently records a pending manual payment.
