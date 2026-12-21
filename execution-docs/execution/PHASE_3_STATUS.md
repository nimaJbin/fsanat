# Phase 3 — Live Implementation Status

Document ID: EXEC-PHASE-3-STATUS
Status: Complete
Version: 1.0
Source of Truth: execution-docs
Related Wiki Sources: project-wiki/systems/ORDER_WORKFLOW.md, project-wiki/systems/INVENTORY_SYSTEM.md
Dependencies: PHASE_3_PLAN.md
Next Documents: ../development/INTEGRATION_CATALOG.md, ../qa/ACCEPTANCE_CRITERIA.md

## Current Position

- Current phase: **Phase 3 complete** with payment provider pending
- Objectives: **8 of 8 verified**
- Last updated: **2026-12-21**
- Next action: add the real payment driver/credentials when the owner supplies them.

## Objective Ledger

| ID | Status | Evidence |
|---|---|---|
| P3.1 | Verified | Customer auth routes/actions/requests with throttle, generic failure, session regeneration and customer middleware; tests cover register/login/logout and staff denial |
| P3.2 | Verified | Session cart service, guest add/remove, stock-aware clamp and live header count; cart rendering test coverage |
| P3.3 | Verified | Checkout request/action creates order, item snapshots, totals and pending payment; tests cover happy path and invalid shipping input |
| P3.4 | Verified | Locked inventory check, null-price guard, sale movement, version bump and cancel-return movement; tests cover stale stock and restoration |
| P3.5 | Verified | `PaymentGateway` contract, `PaymentInitiation` DTO, config default `manual` and manager; no credentials stored; owner will supply provider later |
| P3.6 | Verified | Customer order queries scoped to `user_id`; index/show views and tests for own orders and 404 behavior |
| P3.7 | Verified | Admin order index/show/update, policy, state machine action, payment confirmation and terminal-state guard; tests cover staff flow and customer denial |
| P3.8 | Verified | PHPUnit 49 tests/302 assertions; Pint; PHP syntax lint; Vite build; `npm audit` 0 vulnerabilities |

## Pending Owner Input

The gateway provider name, driver credentials and callback details are intentionally absent. Until supplied, orders use the manual review driver and admin confirms payment. See `../development/INTEGRATION_CATALOG.md`.
