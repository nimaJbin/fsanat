# Test Scenarios

Document ID: QA-TEST-SCENARIOS
Status: Phase 3 Order Verified
Version: 1.1
Source of Truth: execution-docs
Related Wiki Sources: project-wiki/systems, project-wiki/core/BUSINESS_RULES.md
Dependencies: ../systems, ACCEPTANCE_CRITERIA.md
Next Documents: ../execution/TASK_BREAKDOWN.md

Purpose: collect scenario-level tests for business behavior.

| Scenario Group | Systems | Status |
|---|---|---|
| Guest/customer/inactive staff denied admin access | Auth, Admin Panel | Automated: pass |
| Staff roles reach protected dashboard | Auth, Admin Panel | Automated: pass |
| Invalid login and five-attempt throttle | Auth, Session | Automated: pass |
| Password change and secure logout | Auth, Session | Automated: pass |
| Owner/operator navigation permissions | Auth, Admin Panel | Automated: pass |
| Shared component render/state contracts | UI Components | Automated: pass |
| Dashboard preview honesty and regions | Admin Dashboard | Automated + browser: pass |
| Homepage RTL, SEO, structure and honesty | Storefront | Automated + browser: pass |
| Desktop/mobile navigation and overflow | Admin, Storefront | Browser: pass |
| Product listing filters, inactive exclusion, wildcard search | Storefront Catalog | Automated: pass |
| Product detail rendering, hidden/mismatched 404, cost privacy | Storefront Catalog | Automated: pass |
| Category hierarchy, descendant products, inactive 404 | Storefront Catalog | Automated: pass |
| Homepage catalog links and nested product counts | Storefront Catalog | Automated: pass |
| Product image upload/default/removal/storefront rendering | Product Media | Automated: pass |
| Customer register/login/logout, throttle, staff denial | Auth, Customer | Automated: pass |
| Guest cart, checkout, pending payment, stock deduction | Order, Payment, Inventory | Automated: pass |
| Empty cart, stale stock and invalid shipping input | Order, Inventory | Automated: pass |
| Staff review, payment confirmation, completion and cancel-return | Order, Payment | Automated: pass |

Deferred: real gateway callbacks, shipping provider, invoices, refunds and notifications.

Rule: scenarios must reference acceptance criteria and traceability rows before development tasks are closed.
