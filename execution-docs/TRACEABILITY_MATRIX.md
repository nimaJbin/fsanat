# Traceability Matrix

Document ID: EXEC-TRACE
Status: Accepted
Version: 0.2
Source of Truth: execution-docs
Related Wiki Sources: project-wiki/core, project-wiki/systems
Dependencies: DOCUMENT_GRAPH.md, core/BUSINESS_RULES.md
Next Documents: business/BUSINESS_PROCESS_MAP.md, development/API_CATALOG.md

Traceability flow: Business Goal > System Module > Entity > API/Query > UI > Task > Acceptance.

| Business Goal | System | Entity | Query/Action | UI | Task | Acceptance |
|---|---|---|---|---|---|---|
| Secure staff boundary | Auth | User | LoginAdmin, EnsureActiveStaff | Admin login/shell | Phase 1.2 | Admin access tests |
| Publish catalog | Product, Category | Product, Category | GetProducts, GetHomePageCatalog | Listing/detail/category | Phase 2 | Catalog page tests |
| Manage catalog | Catalog, Inventory | Product, Inventory | SaveProduct, SaveCategory | Admin forms/gallery | Catalog MVP | Management tests |
| Buy with stock safety | Order, Inventory | Order, OrderItem | PlaceOrder, UpdateOrder | Checkout/orders | Phase 3 | Checkout tests |
| Track payment state | Payment | Payment | PaymentGatewayManager | Admin order review | Phase 3 + ADR-0001 | Payment test, pending state |
| Finish MVP operations | Approval, Wallet, Ticket, Shipping, Notification, Report, Import, Audit | Related entities | MVP work packages B1-B3 | MVP views F1 | MVP plan | MVP checklist 20/20 |

Rule: every future feature task occupies a row before implementation begins.
