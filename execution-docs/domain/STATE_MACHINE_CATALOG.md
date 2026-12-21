# State Machine Catalog

Document ID: DOM-STATE-MACHINE-CATALOG
Status: Accepted
Version: 0.2
Source of Truth: execution-docs
Related Wiki Sources: project-wiki/systems/ORDER_WORKFLOW.md, project-wiki/systems
Dependencies: ENUM_CATALOG.md
Next Documents: ../systems/ORDER_SYSTEM.md, ../qa/ACCEPTANCE_CRITERIA.md

Purpose: track workflows that require controlled state transitions.

| State machine | Allowed MVP transitions | Status |
|---|---|---|
| Order | pending > processing or canceled; processing > completed or canceled; completed/canceled/expired are terminal | Implemented |
| Payment | pending > paid by staff confirmation; failed/canceled/refunded remain terminal until gateway integration | Interim |
| Shipment | pending > prepared/dispatched/delivered to be defined after order phase review | Deferred |
| Inventory | on-hand changes append movements; sale decreases and cancel-return increases stock | Implemented |

Rule: transitions execute in one transaction with their inventory/payment effects; illegal transitions are rejected in Persian.
