# Customer System

Document ID: SYS-CUSTOMER
Status: MVP Implemented
Version: 1.0
Source of Truth: execution-docs
Related Wiki Sources: project-wiki/systems, project-wiki/core/PRODUCT_SCOPE.md
Dependencies: AUTH_SYSTEM.md, ORDER_SYSTEM.md
Next Documents: ../business/USER_JOURNEY_MAP.md, ../ui/PAGE_CATALOG.md

## 1. Purpose
Manage customer-facing account and order context.
## 2. Business Goal
Support repeat commerce and customer service.
## 3. Actors
Customer, admin.
## 4. User Stories
Customer manages identity and views order history.
## 5. Business Rules
Customers register with name, username, email and optional phone; role and active state control customer-area access. Profile editing remains deferred.
## 6. Data Model
Customer profile linked to user and orders.
## 7. Workflow
Register, update profile, place and review orders.
## 8. UI Requirements
Customer account pages and order history.
## 9. API Requirements
Profile and order lookup APIs to define.
## 10. Events
Customer registered, profile updated.
## 11. Permissions
Customer reads own data; admin support access to define.
## 12. Edge Cases
Duplicate identity, missing contact data.
## 13. Future Considerations
Customer groups and support workflows.
