# Acceptance Criteria

Document ID: QA-ACCEPTANCE-CRITERIA
Status: Phase 3 Order Verified
Version: 1.3
Source of Truth: execution-docs
Related Wiki Sources: project-wiki/core/BUSINESS_RULES.md, project-wiki/systems
Dependencies: ../core/BUSINESS_RULES.md, TEST_SCENARIOS.md
Next Documents: ../execution/TASK_BREAKDOWN.md

Purpose: verified acceptance baseline for foundation, catalog, storefront, media, order work.

| Feature | Given / When | Then | Source |
|---|---|---|---|
| Admin access | Guest/customer/inactive user requests admin | Denied without redirect loop | P1.2 |
| Staff login | Active staff submits valid credentials | Session regenerates; dashboard opens | P1.2 |
| Login abuse | Sixth invalid identity/IP attempt | Generic Persian throttled response returns | P1.2 |
| Admin UI | Staff opens shell/components/dashboard | RTL shell, labelled states and honest preview wording render | P1.3-1.5 |
| Quality gate | Change set is verified | Tests, formatting, syntax, build and audit pass | P1.7 |
| Catalog management | Authorized staff submits a catalog form | Valid records persist; invalid input rejected | Catalog MVP |
| Catalog permissions | Operator requests brand/category management | Denied; product management remains available | Catalog MVP |
| Homepage | Visitor opens homepage with nested data | Only active data renders; cards link to catalog; counts include descendants | Catalog, P2.4 |
| Catalog browsing | Visitor opens listing/detail/category routes | Filters and active data render; hidden/mismatched is 404; cost absent | P2.1-2.3 |
| Product images | Staff uploads/relabels/removes/sets default | Valid files only; one default; storefront uses images/fallback | Media MVP |
| Customer auth | Customer registers/logs in/out | Session established; throttle protects; staff denied | P3.1 |
| Cart | Guest adds/removes active products | Session cart/count updates; stock clamps quantity | P3.2 |
| Checkout | Customer submits valid shipping data | Order, snapshots and pending manual payment created; cart clears | P3.3/P3.5 |
| Stock safety | Checkout or cancel occurs | Locked stock checked; sale/return movements and version updates recorded | P3.4/P3.7 |
| Order ownership | Customer opens own/other order | Own renders; other 404 | P3.6 |
| Admin orders | Staff reviews/updates an order | Allowed transitions and payment confirmation work; terminal states final | P3.7 |

Rule: every task needs an acceptance row; permissions and edge cases must be testable.
