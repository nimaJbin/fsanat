# ADR-0001 — Interim Manual Payment Gateway

Document ID: ADR-0001
Status: Accepted
Version: 1.0
Source of Truth: execution-docs
Related Wiki Sources: project-wiki/systems/WALLET_SYSTEM.md
Dependencies: ../core/DECISION_LOG.md, ../execution/PHASE_3_PLAN.md
Next Documents: ../development/INTEGRATION_CATALOG.md

## Context

The project owner does not yet have payment gateway provider details or credentials. Checkout must still be testable and orders must not be marked paid without a trustworthy confirmation.

## Decision

Use a driver-based payment contract (`App\Contracts\PaymentGateway`, `App\Data\PaymentInitiation`, `config/payment.php`) with a default `manual` driver. The manual driver creates a pending `Payment` record and performs no external calls. Staff confirms payment in the admin order screen. The owner will supply the real provider, credentials and callback rules later; no secret is committed.

## Alternatives

- Hard-code a provider now: rejected, no credentials and wrong provider risk.
- Skip payment tracking: rejected, breaks order correctness and finance traceability.
- Mark paid automatically at checkout: rejected, dishonest financial state.

## Consequences

Orders launch in a pending-payment state. A future real driver plugs into the same contract and may return a redirect URL. A provider-specific ADR and environment configuration are required before that driver is implemented.
