# Phase 3 — Customer Checkout and Order Operations

Document ID: EXEC-PHASE-3-PLAN
Status: Accepted
Version: 1.0
Source of Truth: execution-docs
Related Wiki Sources: project-wiki/systems/ORDER_WORKFLOW.md, project-wiki/systems/INVENTORY_SYSTEM.md
Dependencies: PHASE_2_PLAN.md, ../systems/ORDER_SYSTEM.md, ../systems/PAYMENT_SYSTEM.md, ../ui/DESIGN_SYSTEM.md
Next Documents: PHASE_3_STATUS.md, ../development/INTEGRATION_CATALOG.md

## Purpose

Add a lean customer purchase flow and staff order operations while keeping the payment provider open until the owner supplies the gateway and credentials.

## Objectives

| ID | Objective | Acceptance |
|---|---|---|
| P3.1 | Customer account | Register/login/logout for role customer; generic errors, throttle, session regeneration; staff cannot use customer areas |
| P3.2 | Session cart | Guests can add/remove active products with stock-aware quantities; cart page and header count reflect session state |
| P3.3 | Checkout | Authenticated customer submits shipping data; active cart becomes an order with snapshots, totals and pending payment state |
| P3.4 | Stock safety | Checkout locks inventory, rejects stale stock/null prices, deducts on-hand, records sale movement and version bump |
| P3.5 | Payment integration point | Driver interface, config default and manual pending driver work without credentials; provider/credentials are documented as pending owner input |
| P3.6 | Customer order history | Customer sees own orders and details only; hidden orders return 404 |
| P3.7 | Admin operations | Staff reviews orders, confirms payment and moves pending>processing>completed or canceled; cancel restores stock; terminal states are final |
| P3.8 | Verification | Feature tests for auth, cart, checkout, stock and admin transitions; suite/Pint/lint/build/audit pass |

## Out of Scope

Real gateway callbacks, shipping provider integration, customer profile editing, invoices, refunds, reports and notifications.

## Rules

- Guests may use the cart but must be customers to place an order.
- No provider credentials are committed; `PAYMENT_GATEWAY` defaults to `manual` and the owner will supply the real driver later.
- Order transitions follow the documented MVP state machine; each transition is atomic with inventory effects.
