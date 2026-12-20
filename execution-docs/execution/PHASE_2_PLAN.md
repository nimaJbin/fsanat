# Phase 2 — Storefront Catalog Pages

Document ID: EXEC-PHASE-2-PLAN
Status: Accepted
Version: 1.0
Source of Truth: execution-docs
Related Wiki Sources: project-wiki/systems/PRODUCT_SYSTEM.md, project-wiki/systems/CATEGORY_AND_TAXONOMY_SYSTEM.md
Dependencies: PHASE_1_PLAN.md, ../systems/PRODUCT_SYSTEM.md, ../systems/CATEGORY_SYSTEM.md, ../ui/DESIGN_SYSTEM.md
Next Documents: PHASE_2_STATUS.md, ../qa/ACCEPTANCE_CRITERIA.md

## Purpose

Deliver lean live storefront catalog browsing on top of the Phase 1 foundation and existing admin catalog CRUD. No cart, checkout, order, payment or customer account work is included.

## Objectives

| ID | Objective | Acceptance contract |
|---|---|---|
| P2.1 | Product listing | `/products` shows only active products with search, category, brand and sort filters, pagination and honest empty state |
| P2.2 | Product detail | `/products/{id}/{slug}` shows active product data, image/fallback, price, stock, category links and approval notice; hidden or mismatched products return 404 |
| P2.3 | Category page | `/categories/{id}/{slug}` shows active category hierarchy links, breadcrumbs and active descendant products; inactive categories return 404 |
| P2.4 | Homepage integration | Homepage category/product cards link to live catalog pages, category counts include descendants, and real data is not labelled as demo |
| P2.5 | Shared storefront shell | Header search submits to the listing, cross-page links work outside the homepage, footer is independent of homepage-only data, and pages use accepted tokens and shared components |
| P2.6 | Catalog robustness | Invalid filters are safe, category lookup is active-only and cycle-safe, LIKE wildcards are literal, public queries exclude base cost, route ids are numeric, and admin UI uses documented button variants |
| P2.7 | Verification | Feature tests cover public catalog behavior; full test suite, Pint, PHP lint, Vite build and documentation sync pass |

## Out of Scope

Cart, checkout, orders, payments, customer accounts, media upload/admin gallery, advanced product attributes and SPA behavior.

## Rules

- Only `ProductStatus::Active` products and active categories are public.
- Do not present future ordering as available; detail pages state that online ordering arrives in the order phase.
- Public query logic stays in `app/Queries/Storefront`; Blade pages contain presentation only.
- New UI uses accepted semantic tokens and shared components from Phase 1.
