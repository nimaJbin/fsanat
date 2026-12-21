# MVP Completion Plan

Document ID: EXEC-MVP-COMPLETION-PLAN
Status: Accepted
Version: 1.0
Source of Truth: execution-docs
Related Wiki Sources: project-wiki/roadmap/ROADMAP.md, project-wiki/systems
Dependencies: PHASE_1_PLAN.md, PHASE_2_PLAN.md, PHASE_3_PLAN.md
Next Documents: MVP_COMPLETION_STATUS.md

Length Exception: durable live tracking requested by the user on 2026-12-21.

## Goal

Reach 100% of the launch-ready MVP. Real payment credentials are intentionally excluded: the owner will supply them later. Until then the manual pending gateway and admin confirmation remain the documented integration point.

## Work Packages

| ID | Owner | Scope | File ownership |
|---|---|---|---|
| F1 | Frontend agent | All new admin/customer Blade views, storefront/admin CSS, header/profile links | `resources/views/**`, `resources/css/**`, `resources/js/**` |
| B1 | Backend agent A | Approval queue, product freeze, audit log, DB notifications, events/listeners/queue jobs | new `app/Actions/{Approval,Freeze,Audit,Notifications}/**`, `app/Events/**`, `app/Listeners/**`, `app/Jobs/**`, related models/queries/controllers/requests/policies/migrations/tests |
| B2 | Backend agent B | Wallet ledger, reporting/profit, shipping workflow | new `app/Actions/{Finance,Shipping}/**`, related models/queries/controllers/requests/policies/migrations/tests |
| B3 | Backend agent C | Ticketing, JSON import pipeline, customer profile completion, admin user management | new `app/Actions/{Support,Import}/**`, `app/Actions/Auth/UpdateCustomerProfile.php`, related controllers/models/queries/requests/policies/migrations/tests |
| O | Observer (main agent) | Routes, admin navigation, docs, integration verification, commits/push | `routes/web.php`, `config/admin-navigation.php`, `execution-docs/**`, `README.md`, `.env.example`, `bootstrap/app.php`, `app/Providers/AppServiceProvider.php` |

## Rules

- Agents must not edit files outside their ownership and must not commit.
- Agents report exact route snippets and view data contracts to the observer.
- Frontend reuses Phase 1 semantic tokens and shared components; RTL, responsive, focus and Persian labels are mandatory.
- Backend keeps controllers thin; validation in Requests, authorization in Policies, business rules in Actions, complex reads in Queries.
- Financial/wallet records are append-only; no agent may invent gateway credentials or auto-change money.
- Observer runs the full verification suite, fixes integration gaps, updates the status percentage, then commits/pushes.
