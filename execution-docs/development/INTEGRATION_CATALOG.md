# Integration Catalog

Document ID: DEV-INTEGRATION-CATALOG
Status: Draft
Version: 0.2
Source of Truth: execution-docs
Related Wiki Sources: project-wiki/architecture/ARCHITECTURE.md, project-wiki/systems
Dependencies: API_CATALOG.md, AUTOMATION_CATALOG.md
Next Documents: ../adr/README.md, ../execution/ROADMAP.md

Purpose: list external systems and integration needs.

| Integration | Related system | Status |
|---|---|---|
| Payment gateway | Payment | **Open — owner will supply provider, credentials and callback details later** |
| Shipping provider | Shipping | Future review |
| Accounting system | Future accounting | Future review |
| SMS/email provider | Notification | Future review |

Current payment integration point:

- `app/Contracts/PaymentGateway.php` and `App\Data\PaymentInitiation` define the driver contract.
- `config/payment.php` maps driver keys to classes and reads `PAYMENT_GATEWAY` (default `manual`).
- `app/Services/Payments/ManualPaymentGateway.php` records a pending payment without external calls or credentials.
- `CheckoutController` follows `PaymentInitiation::redirectUrl` when a future driver returns one.

Rule: provider-specific decisions and credentials must be captured in an ADR and environment configuration before implementation; no credentials belong in Git.
