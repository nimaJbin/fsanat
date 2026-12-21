# Launch Readiness Checklist

Document ID: EXEC-LAUNCH-READINESS
Status: Draft
Version: 0.1
Source of Truth: execution-docs
Related Wiki Sources: project-wiki/roadmap/ROADMAP.md
Dependencies: MVP_COMPLETION_PLAN.md, ../development/INTEGRATION_CATALOG.md
Next Documents: ../qa/ACCEPTANCE_CRITERIA.md

Purpose: define the minimum operational checks before the MVP is called launch-ready.

| Check | Owner | Status | Evidence |
|---|---|---|---|
| Full verification suite green | Observer | Pending | Tests/Pint/lint/build/audit result |
| Real payment driver or documented manual interim accepted | Owner/Observer | Accepted interim | ADR-0001 |
| Docker stack boots and migrations run | Owner | Pending | docker compose up + migrate/status |
| `php artisan storage:link` executed in deployment | Owner | Pending | deploy step in README |
| Environment configuration reviewed (no secrets in Git) | Observer | Pending | .env.example diff |
| Admin staff accounts seeded from environment | Owner | Pending | seeder run |
| Critical flows manually walked: login, catalog, cart, checkout, admin order | Observer | Pending | QA notes |
| Backup/restore procedure documented | Owner | Future | Ops note |
| Error monitoring and log location known | Owner | Future | Ops note |

Rule: launch-ready requires every Pending row above to be verified; Future rows may remain open with an explicit note.
