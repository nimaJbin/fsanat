# Acceptance Criteria

Document ID: QA-ACCEPTANCE-CRITERIA
Status: Phase 2 Catalog Verified
Version: 1.2
Source of Truth: execution-docs
Related Wiki Sources: project-wiki/core/BUSINESS_RULES.md, project-wiki/systems
Dependencies: ../core/BUSINESS_RULES.md, TEST_SCENARIOS.md
Next Documents: ../execution/TASK_BREAKDOWN.md

Purpose: verified acceptance baseline for the foundation, catalog, storefront and product media work.

| Feature | Given / When | Then | Source |
|---|---|---|---|
| Admin access | Guest, customer or inactive user requests admin | Denied without redirect loop | P1.2 |
| Staff login | Active owner/admin/operator submits valid credentials | Session regenerates; dashboard opens | P1.2 |
| Login abuse | Sixth invalid identity/IP attempt occurs | Generic Persian throttled response returns | P1.2 |
| Admin UI | Staff opens shell, components or preview dashboard | RTL shell, labelled states and honest preview wording render | P1.3-1.5 |
| Storefront shell | Visitor opens homepage on desktop/mobile | Semantic RTL page, metadata and visible empty states render | P1.6 |
| Quality gate | Change set is verified | Tests, formatting, syntax, build and audit pass | P1.7 |
| Catalog management | Authorized staff submits brand/category/product form | Valid records persist; invalid input is rejected | Catalog MVP |
| Catalog permissions | Operator requests brand/category management | Access denied; product management remains available | Catalog MVP |
| Live homepage | Visitor opens homepage | Only active DB-backed catalog data and real stock appear | Catalog MVP |
| Listing/filters | Visitor requests `/products` with filters | Active products match sort/pagination; invalid filters leak nothing; empty state is honest | P2.1/P2.6 |
| Detail route | Visitor opens active product route | Price, stock, categories and images render; hidden/mismatched is 404; base cost absent | P2.2 |
| Category route | Visitor opens active category route | Active breadcrumbs/children and descendant products render; inactive/mismatched is 404 | P2.3 |
| Homepage links | Visitor opens homepage with nested data | Cards link to catalog pages; root counts include descendants | P2.4 |
| Product images | Staff uploads/relabels/removes/sets default | Valid files only; one default; removed files deleted; storefront uses images/fallback | Media MVP |

Rules: each task needs an acceptance row; permission-sensitive and edge cases must be testable.
