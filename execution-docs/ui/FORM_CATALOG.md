# Form Catalog

Document ID: UI-FORM-CATALOG
Status: Phase 3 Order Verified
Version: 1.2
Source of Truth: execution-docs
Related Wiki Sources: project-wiki/ui-ux/README.md, project-wiki/systems
Dependencies: PAGE_CATALOG.md, DESIGN_SYSTEM.md, DESIGN_TOKENS.md, COMPONENT_STANDARDS.md, ../domain/FIELD_MATRIX.md
Next Documents: ../development/API_CATALOG.md, ../qa/ACCEPTANCE_CRITERIA.md

Purpose: track forms, fields, validation and system ownership.

| Form | Actor | Entity | Status |
|---|---|---|---|
| Brand editor | Owner, Admin | Brand | MVP implemented |
| Category editor | Owner, Admin | Category | MVP implemented |
| Product editor + image gallery | Staff | Product, Inventory, ProductImage | MVP implemented |
| Customer login / register | Visitor | User, CustomerProfile | Phase 3 verified |
| Checkout | Customer | Order | Phase 3 verified |
| Order status / payment confirmation | Staff | Order, Payment | Phase 3 verified |
| Inventory adjustment | Admin | Inventory Item | Draft |

Rule: form fields must trace to FIELD_MATRIX.md and validation must appear in acceptance criteria.
