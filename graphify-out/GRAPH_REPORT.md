# Graph Report - fsanat  (2026-12-21)

## Corpus Check
- 396 files · ~102,338 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 13 file(s) not represented in the graph (top: (none) 9, .example 1, .conf 1)

## Summary
- 2329 nodes · 3751 edges · 259 communities (106 shown, 153 thin omitted)
- Extraction: 97% EXTRACTED · 3% INFERRED · 0% AMBIGUOUS · INFERRED: 121 edges (avg confidence: 0.84)
- Token cost: 30,520 input · 22,760 output

## Graph Freshness
- Built from commit: `92d732a0`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- Illuminate\Database\Schema\Blueprint
- Architecture documents
- CategoryRequest
- Phase 1 plan
- Dynamic Freeze System
- Customer data models
- Auth and policies
- Admin panel structure
- Frontend dependencies
- Product
- Customer flow tests
- Product rules
- Reporting system doc
- Illuminate\Http\RedirectResponse
- Import pipeline doc
- Order business rules
- Ticketing system doc
- PaymentStatus
- Illuminate\Contracts\View\View
- Database vision
- Project decisions
- Brand management
- Storefront catalog controllers
- Business rules
- Inventory system doc
- OrderStatus
- Access middleware
- Homepage catalog query
- System glossary
- Wallet system doc
- Category management
- Catalog inventory models
- Tech stack decisions
- Project roadmap
- App wiring navigation
- API and UI catalogs
- Product scope
- Wiki taxonomy system
- Session cart
- Notification system doc
- Auth permission wiki
- Database seeders
- Order entity relationships
- Admin Panel System
- Ticket
- Order
- Product status and detail
- Category system doc
- Customer system doc
- Inventory system detail
- Order system doc
- Payment system doc
- Product system doc
- Shipping system doc
- Project vision wiki
- Profit Calculation System
- Payment pending integration
- Design system tokens
- Phase 1 status
- UserRole
- Dashboard and routes
- Checkout controllers
- Enums and state machines
- Catalog status docs
- Wiki documentation indexes
- Architecture principles
- Authentication tests
- Payment gateway manager
- AdminAuthenticatedSessionController.php
- composer.json
- ApprovalFreezeAuditNotificationTest.php
- Sample seeder concepts
- Project rules decisions
- Phase plans and components
- Task traceability
- Wiki architecture
- Database vision concepts
- Implementation log entries
- Docker database service
- Phase 2 plan
- Core vision scope
- Automation event queues
- Customer/TicketController.php
- Phase 1 objective ledger
- Component render tests
- Wiki decision log
- Agent graphify rules
- Order management tests
- Inventory movement types
- ApprovalStatus
- Illuminate\Contracts\Pagination\LengthAwarePaginator
- Seeded catalog concepts
- Docker app build
- Payment integration doc
- Wiki project rules
- Admin/WalletController.php
- Admin shell tests
- Engineering constraints
- SaveProduct.php
- Shipment
- ShippingController.php
- Docker compose stack
- Docker nginx service
- Inventory field contracts
- Product image tests
- Catalog page tests
- ShipmentStatus
- WalletTransaction
- Docker mysql service
- Permission matrix concepts
- Role matrix
- Illuminate\Database\Migrations\Migration
- Checkout flow tests
- Admin layouts
- Illuminate\Foundation\Http\FormRequest
- AuditLog
- Mysql environment
- Phpmyadmin environment
- Healthcheck config
- Roadmap milestones
- AppServiceProvider.php
- Illuminate\Support\Facades\Schema
- Storefront layout
- Unit example test
- Payment
- Illuminate\Validation\Rule
- Shared glossary
- Project rules
- Systems documentation
- Docker entrypoint
- Technology decisions
- Database docs
- Deployment docs
- Prompts docs
- Roadmap docs
- Placeholder product image
- Robots policy
- brands/form admin view
- brands/index admin view
- categories/form admin view
- categories/index admin view
- dashboard admin view
- admin/login admin view
- admin/orders/index admin view
- admin/orders/show admin view
- products/form admin view
- admin/products/index admin view
- password admin view
- auth/login admin view
- register admin view
- cart/index admin view
- checkout/index admin view
- customer/orders/index admin view
- customer/orders/show admin view
- 403 admin view
- 404 admin view
- guest admin view
- categories/show storefront view
- home storefront view
- public/products/index storefront view
- products/show storefront view
- Docker Compose Stack config
- CustomerLoginRequest
- PaymentGateway
- UpdateUserRequest
- ManualPaymentGateway.php
- 0001_01_01_000002_create_jobs_table.php
- ApprovalDecisionRequest
- CreateShipmentRequest
- ImportRequest
- TicketReplyRequest
- TicketStatusRequest
- UpdateOrderRequest
- UpdateShipmentRequest
- RegisterCustomerRequest
- StoreTicketRequest
- TicketReplyRequest
- UpdateProfileRequest
- 0001_01_01_000001_create_cache_table.php
- 2026_06_18_000001_add_username_to_users_table.php
- 2026_08_18_000001_add_staff_access_fields_to_users_table.php
- 2026_09_05_000001_create_customer_data_tables.php
- 2026_09_05_000003_create_inventory_tables.php
- 2026_09_05_000004_create_order_tables.php
- 2026_09_05_000005_create_payment_and_shipment_tables.php
- 2026_12_04_000001_adapt_catalog_tables_for_real_data.php
- ADR-0001 — Interim Manual Payment Gateway
- MVP Completion Plan
- MVP Completion Status
- Q: Why does معرفی پروژه connect Wiki documentation indexes to Admin panel structure, Database vision, System glossary, Tech stack decisions, Product scope, Project vision wiki, Wiki architecture and Wiki decision log?
- TicketImportProfileUserTest
- UpdateUser
- 2026_12_22_000002_create_app_notifications_table.php
- 2026_12_22_000003_create_wallet_transactions_table.php
- 2026_12_22_000004_create_tickets_table.php
- 2026_12_22_000005_create_ticket_messages_table.php
- LAUNCH_READINESS.md
- approvals/index.blade.php
- approvals/show.blade.php
- audit-logs/index.blade.php
- imports/create.blade.php
- imports/index.blade.php
- admin/notifications/index.blade.php
- reports/index.blade.php
- shipments/index.blade.php
- shipments/show.blade.php
- admin/tickets/index.blade.php
- admin/tickets/show.blade.php
- users/index.blade.php
- wallets/index.blade.php
- wallets/show.blade.php
- customer/notifications/index.blade.php
- edit.blade.php
- tickets/create.blade.php
- customer/tickets/index.blade.php
- customer/tickets/show.blade.php
- wallet/index.blade.php

## God Nodes (most connected - your core abstractions)
1. `User` - 121 edges
2. `Product` - 63 edges
3. `Controller` - 56 edges
4. `Order` - 55 edges
5. `Category` - 40 edges
6. `TestCase` - 34 edges
7. `ProductStatus` - 28 edges
8. `UserRole` - 28 edges
9. `ApprovalStatus` - 25 edges
10. `Brand` - 25 edges

## Surprising Connections (you probably didn't know these)
- `Decision` --references--> `PaymentGateway`  [INFERRED]
  execution-docs/adr/ADR-0001-manual-payment-interim.md → app/Contracts/PaymentGateway.php
- `ADR and Environment Configuration Rule for Credentials` --semantically_similar_to--> `Product delivery constraints`  [INFERRED] [semantically similar]
  execution-docs/development/INTEGRATION_CATALOG.md → AGENTS.md
- `Decision` --references--> `PaymentInitiation`  [INFERRED]
  execution-docs/adr/ADR-0001-manual-payment-interim.md → app/Data/PaymentInitiation.php
- `Decision` --references--> `Payment`  [INFERRED]
  execution-docs/adr/ADR-0001-manual-payment-interim.md → app/Models/Payment.php
- `Product delivery constraints` --semantically_similar_to--> `Pre-existing User-Owned Working Tree Changes`  [INFERRED] [semantically similar]
  AGENTS.md → execution-docs/execution/PHASE_1_STATUS.md

## Import Cycles
- None detected.

## Hyperedges (group relationships)
- **UI Governance System** — execution_docs_ui_design_system_design_system, execution_docs_ui_design_tokens_design_tokens, execution_docs_ui_component_standards_component_standards [EXTRACTED 1.00]
- **Traceability chain across forms, acceptance criteria and test scenarios** — execution_docs_ui_form_catalog_field_matrix_traceability, execution_docs_qa_acceptance_criteria_traceability_rule, execution_docs_qa_test_scenarios_traceability_rule [INFERRED 0.75]
- **Seeded Catalog Aligns With Domain Specification** — database_seeders_samplecatalogseeder_php_class, database_seeders_samplecatalogseeder_php_products, execution_docs_domain_entity_catalog_product, execution_docs_domain_relationship_matrix_product_inventory, execution_docs_domain_enum_catalog_product_status [INFERRED 0.75]
- **Operational Safeguards** — project_wiki_systems_auth_and_permission_system_permission_aware_access_control, project_wiki_systems_dynamic_freeze_system_scoped_operational_freeze, project_wiki_systems_import_pipeline_system_reviewable_import_pipeline [INFERRED 0.75]
- **Atomic order state transitions with inventory side effects** — execution_docs_execution_phase_3_plan_atomic_state_transitions, execution_docs_systems_order_system_terminal_state_finality, execution_docs_systems_inventory_system_stock_movements_versioning, execution_docs_execution_phase_3_status [INFERRED 0.80]
- **Pending owner-supplied payment gateway with interim manual driver** — execution_docs_execution_phase_3_plan_payment_provider_pending_owner_input, execution_docs_systems_payment_system_manual_driver_interim, execution_docs_ui_page_catalog_checkout_pending_manual_payment, execution_docs_execution_phase_3_status_payment_gateway_contract [INFERRED 0.85]
- **Core Commerce Workflow** — project_wiki_systems_product_system_extensible_product_model, project_wiki_systems_inventory_system_website_inventory_control, project_wiki_systems_order_workflow_auditable_order_lifecycle [INFERRED 0.85]
- **Event-Driven Background Operations** — execution_docs_development_event_catalog_commerce_domain_events, execution_docs_development_queue_catalog_background_work_contract, execution_docs_development_automation_catalog_workflow_automation_candidates [INFERRED 0.85]
- **Financial Traceability** — project_wiki_systems_order_workflow_auditable_order_lifecycle, project_wiki_systems_profit_calculation_system_website_profit_calculation, project_wiki_systems_wallet_system_ledger_based_wallet, project_wiki_systems_reporting_system_traceable_operational_reporting [INFERRED 0.85]
- **MVP Data Model Contract** — execution_docs_architecture_database_vision_mvp_domains, execution_docs_domain_entity_catalog_initial_entities, execution_docs_domain_relationship_matrix_relationship_matrix, execution_docs_domain_field_matrix_field_matrix, execution_docs_domain_enum_catalog_enum_catalog [INFERRED 0.85]
- **Phase Plan, Status and Implementation Log Delivery Chain** — execution_docs_execution_phase_1_plan_doc, execution_docs_execution_phase_1_status_doc, execution_docs_changelog_phase_implementation_log_phase_implementation_log, execution_docs_execution_phase_2_plan_doc, execution_docs_changelog_phase_implementation_log_live_catalog_phase [INFERRED 0.90]

## Communities (259 total, 153 thin omitted)

### Community 0 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.22
Nodes (7): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}()

### Community 1 - "Architecture documents"
Cohesion: 0.05
Nodes (39): ADR Index, Architecture, Module Map, System Architecture, Tech Stack Decisions, Task Breakdown, Business Process Map, Document Graph (+31 more)

### Community 3 - "Phase 1 plan"
Cohesion: 0.04
Nodes (45): 10. Phase 1.6 — Public Storefront Homepage, 11. Phase 1.7 — Quality, Verification and Handoff, 12. Phase-Level Definition of Done, 13. Out of Scope, 14. Change Control, 15. Shared Component API Catalog, 16. Component Usage Rules, 1. Purpose (+37 more)

### Community 4 - "Dynamic Freeze System"
Cohesion: 0.10
Nodes (20): 10. Inventory Relation, 11. Order Workflow Relation, 12. Admin Panel Relation, 13. Auditability, 14. Notification Relation, 15. Reporting Relation, 16. Future AI Relation, 17. Out of Scope (+12 more)

### Community 5 - "Customer data models"
Cohesion: 0.09
Nodes (6): Address, AppNotification, CustomerProfile, InventoryMovement, OrderItem, TicketMessage

### Community 6 - "Auth and policies"
Cohesion: 0.09
Nodes (9): UpdateAdminPassword, {closure#1}(), UpdateCustomerProfile, User, BrandPolicy, CategoryPolicy, OrderPolicy, ProductPolicy (+1 more)

### Community 7 - "Admin panel structure"
Cohesion: 0.07
Nodes (27): 10. Order Management Structure, 11. Approval Workflow Structure, 12. Dynamic Freeze Structure, 13. Bulk Operation Structure, 14. Import Pipeline Structure, 15. Financial & Profit Structure, 16. Wallet Structure, 17. Ticketing Structure (+19 more)

### Community 8 - "Frontend dependencies"
Cohesion: 0.09
Nodes (25): dependencies, bootstrap@^5.3.8, @tabler/core@^1.4.0, @tabler/icons-webfont@^3.46.0, vazirmatn@^33.0.3, devDependencies, axios@^1.7.4, concurrently@^9.0.1 (+17 more)

### Community 9 - "Product"
Cohesion: 0.11
Nodes (7): {closure#1}(), SaveProduct, {closure#1}(), ProductController, ProductRequest, Product, GetProducts

### Community 10 - "Customer flow tests"
Cohesion: 0.12
Nodes (6): CatalogManagementTest, CustomerAuthTest, RealCatalogSeederTest, ExampleTest, HomepageTest, TestCase

### Community 11 - "Product rules"
Cohesion: 0.09
Nodes (23): 10. Base Cost Rules, 11. Inventory Relation, 12. Media & Image Rules, 13. SEO Rules, 14. Category & Taxonomy Relation, 15. Import Pipeline Compatibility, 16. Order Workflow Relation, 17. Dynamic Freeze Relation (+15 more)

### Community 12 - "Reporting system doc"
Cohesion: 0.09
Nodes (22): 10. Inventory Relation, 11. Order Relation, 12. Profit Relation, 13. Wallet Relation, 14. Import Pipeline Relation, 15. Dynamic Freeze Relation, 16. Notification Relation, 17. Future AI Relation (+14 more)

### Community 13 - "Illuminate\Http\RedirectResponse"
Cohesion: 0.09
Nodes (11): LoginCustomer, LogoutAdmin, LogoutCustomer, RegisterCustomer, NotificationController, ProductFreezeController, AuthController, CartController (+3 more)

### Community 14 - "Import pipeline doc"
Cohesion: 0.09
Nodes (21): 10. Import Sessions, 11. Queue & Background Processing, 12. Taxonomy Relation, 13. Inventory Relation, 14. SEO Relation, 15. Admin Panel Relation, 16. Operational Logging, 17. Future AI Relation (+13 more)

### Community 15 - "Order business rules"
Cohesion: 0.09
Nodes (22): 10. Expiration & Cancellation Rules, 11. Dynamic Freeze Relation, 12. Operational Logging, 13. Customer Visibility, 14. Admin Operational Flow, 15. Future Wallet Relation, 16. Future Digital Product Relation, 17. Notification Relation (+14 more)

### Community 16 - "Ticketing system doc"
Cohesion: 0.09
Nodes (21): 10. Order Workflow Relation, 11. Wallet Relation, 12. Notification Relation, 13. Operational Logging, 14. Auditability, 15. Future Automation, 16. Future Subscription Relation, 17. Performance Philosophy (+13 more)

### Community 17 - "PaymentStatus"
Cohesion: 0.25
Nodes (6): PaymentStatus, Canceled, Failed, Paid, Pending, Refunded

### Community 18 - "Illuminate\Contracts\View\View"
Cohesion: 0.11
Nodes (10): ApprovalController, ImportController, OrderController, ReportController, Controller, WalletController, HomeController, GetOrder (+2 more)

### Community 19 - "Database vision"
Cohesion: 0.10
Nodes (20): 10. Wallet Entities, 11. Ticketing Entities, 12. Import Pipeline Entities, 13. Reporting & Audit Entities, 14. Naming Conventions, 15. Relationship Philosophy, 16. Financial Consistency Rules, 17. Scalability Direction (+12 more)

### Community 20 - "Project decisions"
Cohesion: 0.10
Nodes (21): 4. Initial Project Decisions, DECISION-001 - Documentation-first architecture, DECISION-002 - English documentation policy, DECISION-003 - Modular architecture direction, DECISION-004 - Docker-first development, DECISION-005 - Laravel-first backend strategy, DECISION-006 - Node.js reserved for specialized future services, DECISION-007 - No realtime-first architecture (+13 more)

### Community 21 - "Brand management"
Cohesion: 0.15
Nodes (5): SaveBrand, BrandController, BrandRequest, Brand, GetBrands

### Community 22 - "Storefront catalog controllers"
Cohesion: 0.15
Nodes (5): CategoryController, ProductController, GetProductDetail, GetProducts, GetStorefrontFilters

### Community 23 - "Business rules"
Cohesion: 0.10
Nodes (20): 10. Customer Rules, 11. Wallet & Credit Rules, 12. Ticketing & Support Rules, 13. Product Import Rules, 14. Digital Product Rules, 15. Scope Operation Rules, 16. Documentation Rules, 17. Future Business Expansion (+12 more)

### Community 24 - "Inventory system doc"
Cohesion: 0.10
Nodes (20): 10. Inventory Approval Workflow, 11. Order Workflow Relation, 12. Product System Relation, 13. Profit Calculation Relation, 14. Dynamic Freeze Relation, 15. Import Pipeline Relation, 16. Reporting Relation, 17. Out of Scope (+12 more)

### Community 25 - "OrderStatus"
Cohesion: 0.09
Nodes (14): CreateShipment, OrderPaymentStatus, Failed, Paid, Pending, Refunded, Unpaid, OrderStatus (+6 more)

### Community 26 - "Access middleware"
Cohesion: 0.15
Nodes (6): EnsureActiveStaff, EnsureCustomer, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}()

### Community 27 - "Homepage catalog query"
Cohesion: 0.13
Nodes (4): {closure#1}(), {closure#5}(), GetHomePageCatalog, ProductCardPresenter

### Community 28 - "System glossary"
Cohesion: 0.11
Nodes (18): 10. Documentation Terms, 11. Architecture Terms, 12. AI & Development Terms, 13. Naming Conventions, 14. Reserved Terms, 15. Deprecated / Avoided Terms, 16. Future Terminology, 17. Changelog (+10 more)

### Community 29 - "Wallet system doc"
Cohesion: 0.11
Nodes (19): 10. Permission & Security Relation, 11. Auditability, 12. Reporting Relation, 13. Future Subscription Relation, 14. Future AI Relation, 15. Performance Philosophy, 16. Out of Scope, 17. Open Decisions (+11 more)

### Community 30 - "Category management"
Cohesion: 0.17
Nodes (4): SaveCategory, CategoryController, Category, GetCategories

### Community 32 - "Tech stack decisions"
Cohesion: 0.11
Nodes (17): 10. Docker & Deployment Direction, 11. Realtime Strategy, 12. External Integrations, 13. Security & Operations, 14. Future Technical Options, 15. Decisions Not Final Yet, 16. Changelog, 1. Purpose (+9 more)

### Community 33 - "Project roadmap"
Cohesion: 0.11
Nodes (17): 10. Technical Roadmap, 11. Documentation Roadmap, 12. Operational Roadmap, 13. Open Research Areas, 14. Out of Scope, 15. Open Decisions, 16. Changelog, 1. Purpose (+9 more)

### Community 35 - "API and UI catalogs"
Cohesion: 0.15
Nodes (6): API Catalog, Dashboard Catalog, Form Catalog, Page Catalog, Experience and Structure, UI/UX Documentation

### Community 36 - "Product scope"
Cohesion: 0.12
Nodes (17): 10. Commerce & Financial Scope, 11. Inventory & Operational Scope, 12. User Experience Scope, 13. Technical Scope, 14. Documentation Scope, 15. Future Research Areas, 16. Changelog, 1. Scope Overview (+9 more)

### Community 37 - "Wiki taxonomy system"
Cohesion: 0.12
Nodes (17): 10. Import Pipeline Compatibility, 11. Reporting Relation, 12. Dynamic Freeze Relation, 13. Future AI Relation, 14. Out of Scope, 15. Open Decisions, 16. Changelog, 1. Purpose (+9 more)

### Community 39 - "Notification system doc"
Cohesion: 0.12
Nodes (15): 10. Events, 11. Permissions, 12. Edge Cases, 13. Future Considerations, 1. Purpose, 2. Business Goal, 3. Actors, 4. User Stories (+7 more)

### Community 40 - "Auth permission wiki"
Cohesion: 0.12
Nodes (15): 10. Audit & Activity Logging, 11. Future Subscription Access, 12. Future Security Expansion, 13. Open Decisions, 14. Changelog, 1. Purpose, 2. Authentication Philosophy, 3. Authorization Philosophy (+7 more)

### Community 41 - "Database seeders"
Cohesion: 0.20
Nodes (4): AdminUserSeeder, DatabaseSeeder, {closure#1}(), RealCatalogSeeder

### Community 42 - "Order entity relationships"
Cohesion: 0.21
Nodes (12): Order Entity, Order Item Entity, Shipment Entity, User / Customer Profile / Address Entities, Order Fields: number, three statuses, totals, customer/address snapshot, timestamps, Order Item Fields: product link plus name/SKU/price/cost snapshots, quantity, total, Shipment Fields: status, carrier, tracking number, lifecycle timestamps, Order has many Order Items (+4 more)

### Community 43 - "Admin Panel System"
Cohesion: 0.07
Nodes (29): 10. Events, 11. Permissions, 12. Edge Cases, 13. Future Considerations, 1. Purpose, 2. Business Goal, 3. Actors, 4. User Stories (+21 more)

### Community 44 - "Ticket"
Cohesion: 0.08
Nodes (10): {closure#1}(), ImportCatalog, {closure#1}(), CreateTicket, {closure#1}(), UpdateTicketStatus, ImportBatch, Ticket (+2 more)

### Community 45 - "Order"
Cohesion: 0.13
Nodes (8): {closure#1}(), UpdateOrder, OrderApprovalChanged, PaymentConfirmed, ShipmentChanged, RecordAppNotification, Order, GetCustomerOrder

### Community 46 - "Product status and detail"
Cohesion: 0.22
Nodes (7): ProductStatus, Active, Draft, Frozen, Inactive, Unavailable, {closure#2}()

### Community 47 - "Category system doc"
Cohesion: 0.14
Nodes (14): 10. Events, 11. Permissions, 12. Edge Cases, 13. Future Considerations, 1. Purpose, 2. Business Goal, 3. Actors, 4. User Stories (+6 more)

### Community 48 - "Customer system doc"
Cohesion: 0.14
Nodes (14): 10. Events, 11. Permissions, 12. Edge Cases, 13. Future Considerations, 1. Purpose, 2. Business Goal, 3. Actors, 4. User Stories (+6 more)

### Community 49 - "Inventory system detail"
Cohesion: 0.14
Nodes (14): 10. Events, 11. Permissions, 12. Edge Cases, 13. Future Considerations, 1. Purpose, 2. Business Goal, 3. Actors, 4. User Stories (+6 more)

### Community 50 - "Order system doc"
Cohesion: 0.14
Nodes (14): 10. Events, 11. Permissions, 12. Edge Cases, 13. Future Considerations, 1. Purpose, 2. Business Goal, 3. Actors, 4. User Stories (+6 more)

### Community 51 - "Payment system doc"
Cohesion: 0.14
Nodes (14): 10. Events, 11. Permissions, 12. Edge Cases, 13. Future Considerations, 1. Purpose, 2. Business Goal, 3. Actors, 4. User Stories (+6 more)

### Community 52 - "Product system doc"
Cohesion: 0.14
Nodes (14): 10. Events, 11. Permissions, 12. Edge Cases, 13. Future Considerations, 1. Purpose, 2. Business Goal, 3. Actors, 4. User Stories (+6 more)

### Community 53 - "Shipping system doc"
Cohesion: 0.14
Nodes (14): 10. Events, 11. Permissions, 12. Edge Cases, 13. Future Considerations, 1. Purpose, 2. Business Goal, 3. Actors, 4. User Stories (+6 more)

### Community 54 - "Project vision wiki"
Cohesion: 0.14
Nodes (13): 10. Out of Scope, 11. Documentation Policy, 12. Changelog, 1. Overview, 2. Product Mission, 3. Long-Term Vision, 4. Business Direction, 5. Partnership Context (+5 more)

### Community 55 - "Profit Calculation System"
Cohesion: 0.10
Nodes (20): 10. Manual Cost Registration, 11. Wallet Relation, 12. Reporting Philosophy, 13. Profit Settlement Tracking, 14. Auditability, 15. Hesabfa Relation, 16. Future AI Relation, 17. Out of Scope (+12 more)

### Community 56 - "Payment pending integration"
Cohesion: 0.16
Nodes (7): Phase 3 Customer Checkout and Order Operations Plan (EXEC-PHASE-3-PLAN), Phase 3 Live Implementation Status (EXEC-PHASE-3-STATUS), Customer order queries scoped to user_id, PaymentGateway contract and PaymentInitiation DTO, Inventory System (SYS-INVENTORY), Stock movements and optimistic versioning, Checkout records pending manual payment

### Community 57 - "Design system tokens"
Cohesion: 0.18
Nodes (9): Component Standards, Interaction State Coverage, Design System, Industrial Precision, Color, Design Tokens, Geometry, Semantic Visual Values (+1 more)

### Community 58 - "Phase 1 status"
Cohesion: 0.17
Nodes (15): Graphify Knowledge Graph Workflow, Frontend Phase 1 - Foundation, Admin and Storefront, Phase 1 - Laravel Docker Bootstrap, Phase Implementation Log, Phase 1.7 Quality, Verification and Handoff, Current Position, Current Risks and Blockers, Decision Record Applied to This Phase (+7 more)

### Community 59 - "UserRole"
Cohesion: 0.10
Nodes (7): {closure#1}(), UserRole, Admin, Customer, Operator, Owner, UserFactory

### Community 61 - "Checkout controllers"
Cohesion: 0.26
Nodes (3): CheckoutController, GetCustomerOrders, ProfileCompletion

### Community 62 - "Enums and state machines"
Cohesion: 0.23
Nodes (12): approval_status Enum: not_required, pending, approved, rejected, Enum Catalog, inventory_movement_type Enum: receipt, adjustment, reservation, release, sale, return, order_payment_status Enum: unpaid, pending, paid, failed, refunded, order_status Enum: pending, processing, completed, canceled, expired, payment_status Enum: pending, paid, failed, canceled, refunded, shipment_status Enum: pending, shipped, delivered, canceled, Inventory State Machine (+4 more)

### Community 63 - "Catalog status docs"
Cohesion: 0.21
Nodes (7): Phase 2 Live Implementation Status (EXEC-PHASE-2-STATUS), Product media upload/admin management, Adjacency-list hierarchy with cycle guard, Product System (SYS-PRODUCT), Product image gallery and approved fallback, myData readme — Persian data-import note, Category data import note

### Community 64 - "Wiki documentation indexes"
Cohesion: 0.18
Nodes (7): معرفی پروژه, Architecture Documentation, Changelog Documentation, Core Documentation, Documentation Rules, Fsanat Documentation, Structure

### Community 65 - "Architecture principles"
Cohesion: 0.42
Nodes (11): Permission-Aware Access Control, Flexible Product Discovery, Scoped Operational Freeze, Reviewable Import Pipeline, Website Inventory Control, Auditable Order Lifecycle, Extensible Product Model, Website Profit Calculation (+3 more)

### Community 68 - "AdminAuthenticatedSessionController.php"
Cohesion: 0.17
Nodes (5): LoginAdmin, AdminAuthenticatedSessionController, PasswordController, AdminLoginRequest, UpdatePasswordRequest

### Community 69 - "composer.json"
Cohesion: 0.04
Nodes (46): pestphp/pest-plugin, php-http/discovery, autoload, autoload-dev, psr-4, psr-4, dev-master, config (+38 more)

### Community 70 - "ApprovalFreezeAuditNotificationTest.php"
Cohesion: 0.16
Nodes (5): {closure#1}(), DecideApproval, RecordAudit, ToggleProductFreeze, MarkNotificationRead

### Community 71 - "Sample seeder concepts"
Cohesion: 0.18
Nodes (10): Seeded Brands (12), Seeded Categories (8), SampleCatalogSeeder, ProductStatus::Active Usage, Brand Entity, Category Entity, product_status Enum: draft, active, inactive, frozen, unavailable, Category Fields: parent_id, name, slug, sort_order, is_active (+2 more)

### Community 72 - "Project rules decisions"
Cohesion: 0.20
Nodes (4): Decision Log, Project Rules, Responsibility-Based Application Structure, Backlog

### Community 73 - "Phase plans and components"
Cohesion: 0.20
Nodes (7): Shared Blade Component API Catalog: button, input, select, checkbox, alert, badge, card, table, filter-bar, state, metric, modal, dropdown, drawer, Phase 1 Plan - Frontend Foundation, Admin Experience and Storefront Home, Phase 1.1 Frontend Infrastructure, Phase 1.3 Admin Shell, Phase 1.4 Shared Blade Components, Phase 1.5 Admin Dashboard, frontend-build Service Automation

### Community 74 - "Task traceability"
Cohesion: 0.25
Nodes (3): Task Breakdown, Acceptance Criteria, Test Scenarios

### Community 75 - "Wiki architecture"
Cohesion: 0.18
Nodes (10): Changelog, Nima, Peyman, اصول معماری, سیستم Targeting Engine, سیستم محاسبه سود, مالکیت‌ها, ماژول‌های اصلی (+2 more)

### Community 76 - "Database vision concepts"
Cohesion: 0.25
Nodes (6): Database Vision, Database Vision (ARCH-DATABASE-VISION), MVP Domains: Customers, Catalog, Inventory, Orders, Payments, Shipments, Product Media MVP, Entity Catalog, MVP Business Entities

### Community 78 - "Implementation log entries"
Cohesion: 0.20
Nodes (10): 2026-08-18 — Phase 1.1 verified, 2026-08-18 — Phase 1.2 implemented, runtime verification pending, 2026-08-18 — Phase 1.3 implemented, runtime and visual verification pending, 2026-08-18 — Phase 1.4 implemented, runtime and visual verification pending, 2026-08-18 — Phase 1.5 implemented, runtime and visual verification pending, 2026-08-18 — Phase 1.6 implemented and verified, 2026-08-18 — Phase 1.7 verification loop, 2026-08-18 — Phase 1 closed at 100% (+2 more)

### Community 79 - "Docker database service"
Cohesion: 0.22
Nodes (9): depends_on, mysql, condition, container_name, depends_on, image, networks, ports (+1 more)

### Community 80 - "Phase 2 plan"
Cohesion: 0.31
Nodes (9): Live Catalog Storefront Phase (Phase 2), Phase 1.6 Public Storefront Homepage, P2.3 Category Page: /categories/{id}/{slug}, Phase 2 Plan - Storefront Catalog Pages, P2.4 Homepage Integration with Live Catalog Links, P2.2 Product Detail: /products/{id}/{slug}, P2.1 Product Listing: /products, P2.5 Shared Storefront Shell (+1 more)

### Community 81 - "Core vision scope"
Cohesion: 0.14
Nodes (9): Admin Catalog Management Journey, Admin Order Operations Journey, Customer Commerce Journey, User Journey Map, Business Rules, Deferred Capabilities, In-Scope Commerce Capabilities, Product Scope (+1 more)

### Community 82 - "Automation event queues"
Cohesion: 0.28
Nodes (5): Automation Catalog, Workflow Automation Candidates, Commerce Domain Events, Event Catalog, Queue Catalog

### Community 83 - "Customer/TicketController.php"
Cohesion: 0.19
Nodes (5): ReplyToTicket, TicketController, TicketController, GetTickets, GetCustomerTickets

### Community 84 - "Phase 1 objective ledger"
Cohesion: 0.22
Nodes (8): Objective Ledger, Phase 1.1, Phase 1.2, Phase 1.3, Phase 1.4, Phase 1.5, Phase 1.6, Phase 1.7

### Community 86 - "Wiki decision log"
Cohesion: 0.22
Nodes (8): 1. Purpose, 2. Decision Logging Rules, 3. Decision Status Types, 5. Future Decision Guidelines, 6. Open Decisions, 7. Deprecated Decisions, 8. Changelog, Decision Log

### Community 87 - "Agent graphify rules"
Cohesion: 0.25
Nodes (7): Agent Instructions, Enforcement, graphify, Product delivery constraints, Required reading, MVP Database Stack: MySQL 8, bigint IDs, string states, integer Rial, explicit FKs, timestamps, Pre-existing User-Owned Working Tree Changes

### Community 89 - "Inventory movement types"
Cohesion: 0.25
Nodes (7): InventoryMovementType, Adjustment, Receipt, Release, Reservation, Return, Sale

### Community 90 - "ApprovalStatus"
Cohesion: 0.25
Nodes (6): ApprovalStatus, Approved, NotRequired, Pending, Rejected, ApprovalFreezeAuditNotificationTest

### Community 91 - "Illuminate\Contracts\Pagination\LengthAwarePaginator"
Cohesion: 0.14
Nodes (5): AuditLogController, UserController, GetAdminUsers, GetApprovals, GetAuditLogs

### Community 92 - "Seeded catalog concepts"
Cohesion: 0.39
Nodes (8): Product-Category Sync with is_primary and sort_order, Product Inventory Seeding, Seeded Products (16), Inventory Entity, Product Entity, Product Fields: sku, name, slug, price_rial, status, Product belongs to / many-to-many Brand / Categories, Product has one Inventory

### Community 93 - "Docker app build"
Cohesion: 0.25
Nodes (8): build, container_name, networks, volumes, working_dir, context, dockerfile, app

### Community 94 - "Payment integration doc"
Cohesion: 0.25
Nodes (6): Phase 3 - Customer Checkout and Order Operations, Integration Catalog, External Integration Registry: Payment, Shipping, Accounting, Notification, Payment Entity, Payment Fields: provider, status, amount, authority/reference, response, timestamps, Order has many Payments

### Community 95 - "Wiki project rules"
Cohesion: 0.22
Nodes (8): Changelog, Owner Draft Rules, زبان مستندات, قوانین تغییر مستندات, قوانین مدیریت تغییر, قوانین معماری, قوانین منطق مالی, قوانین کدنویسی

### Community 98 - "Engineering constraints"
Cohesion: 0.29
Nodes (3): Application structure, Phase 2 - Application Skeleton & Admin Authentication, Phase 1.2 Admin Authentication and Access Security

### Community 102 - "Docker compose stack"
Cohesion: 0.29
Nodes (6): driver, networks, fsanat, services, volumes, mysql_data

### Community 103 - "Docker nginx service"
Cohesion: 0.29
Nodes (7): container_name, depends_on, image, networks, ports, volumes, nginx

### Community 104 - "Inventory field contracts"
Cohesion: 0.18
Nodes (7): Inventory Movement Entity, Field Matrix, Inventory Fields: quantity_on_hand, quantity_reserved, reorder_point, base_cost_rial, version, Inventory Movement Fields: type, quantity_delta/after, reference, actor, reason, Integer Rial Money and Index Rule, Inventory has many Inventory Movements, P2.6 Catalog Robustness: safe filters, cycle-safe categories, literal LIKE wildcards, no base cost

### Community 107 - "ShipmentStatus"
Cohesion: 0.10
Nodes (9): AdjustWallet, RecordWalletAudit, DispatchShipmentChanged, UpdateShipment, ShipmentStatus, Canceled, Delivered, Pending (+1 more)

### Community 108 - "WalletTransaction"
Cohesion: 0.14
Nodes (6): {closure#1}(), WalletTransaction, GetCustomerWallet, {closure#2}(), {closure#3}(), {closure#4}()

### Community 109 - "Docker mysql service"
Cohesion: 0.33
Nodes (6): container_name, image, networks, ports, volumes, mysql

### Community 110 - "Permission matrix concepts"
Cohesion: 0.33
Nodes (5): Role-to-Action Permission Grid: catalog, cart, orders, products, brands/categories, Permission Matrix (BUS-PERMISSION-MATRIX), Permission Matrix, Role Vocabulary: Guest, Customer, Admin, Owner, Operator, Approved Product and Design Decisions: Industrial Precision, navy #16324F, amber #F59E0B, Vazirmatn, RTL, roles, light-only

### Community 111 - "Role matrix"
Cohesion: 0.33
Nodes (5): Admin, Customer, Guest, Owner, Role Matrix

### Community 114 - "Admin layouts"
Cohesion: 0.40
Nodes (4): admin.partials.flash, admin.partials.sidebar, admin.partials.topbar, layouts.admin

### Community 118 - "Mysql environment"
Cohesion: 0.40
Nodes (5): MYSQL_DATABASE, MYSQL_PASSWORD, MYSQL_ROOT_PASSWORD, MYSQL_USER, environment

### Community 119 - "Phpmyadmin environment"
Cohesion: 0.40
Nodes (5): PMA_HOST, PMA_PASSWORD, PMA_PORT, PMA_USER, environment

### Community 120 - "Healthcheck config"
Cohesion: 0.40
Nodes (5): interval, retries, test, timeout, healthcheck

### Community 124 - "Storefront layout"
Cohesion: 0.50
Nodes (3): layouts.app, public.partials.footer, public.partials.header

### Community 126 - "Payment"
Cohesion: 0.43
Nodes (3): PaymentInitiation, Payment, Decision

### Community 206 - "0001_01_01_000002_create_jobs_table.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 227 - "ADR-0001 — Interim Manual Payment Gateway"
Cohesion: 0.40
Nodes (4): ADR-0001 — Interim Manual Payment Gateway, Alternatives, Consequences, Context

### Community 228 - "MVP Completion Plan"
Cohesion: 0.40
Nodes (4): Goal, MVP Completion Plan, Rules, Work Packages

### Community 229 - "MVP Completion Status"
Cohesion: 0.40
Nodes (4): Checklist, Current Position, Excluded From This MVP, MVP Completion Status

### Community 230 - "Q: Why does معرفی پروژه connect Wiki documentation indexes to Admin panel structure, Database vision, System glossary, Tech stack decisions, Product scope, Project vision wiki, Wiki architecture and Wiki decision log?"
Cohesion: 0.40
Nodes (4): Answer, Outcome, Q: Why does معرفی پروژه connect Wiki documentation indexes to Admin panel structure, Database vision, System glossary, Tech stack decisions, Product scope, Project vision wiki, Wiki architecture and Wiki decision log?, Source Nodes

## Knowledge Gaps
- **123 isolated node(s):** `NotRequired`, `Pending`, `Approved`, `Rejected`, `Receipt` (+118 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 1223 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **153 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `User` connect `Auth and policies` to `Customer data models`, `Product`, `Customer flow tests`, `Illuminate\Http\RedirectResponse`, `OrderStatus`, `Catalog inventory models`, `App wiring navigation`, `Ticket`, `Order`, `UserRole`, `Checkout controllers`, `Payment gateway manager`, `ApprovalFreezeAuditNotificationTest.php`, `Customer/TicketController.php`, `ApprovalStatus`, `Illuminate\Contracts\Pagination\LengthAwarePaginator`, `Admin/WalletController.php`, `Admin shell tests`, `SaveProduct.php`, `Shipment`, `Product image tests`, `ShipmentStatus`, `WalletTransaction`, `UpdateUser`?**
  _High betweenness centrality (0.052) - this node is a cross-community bridge._
- **What connects `NotRequired`, `Pending`, `Approved` to the rest of the system?**
  _123 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Architecture documents` be split into smaller, more focused modules?**
  _Cohesion score 0.05380852550663871 - nodes in this community are weakly interconnected._
- **Why does `معرفی پروژه` connect `Wiki documentation indexes` to `Admin panel structure`, `Database vision`, `System glossary`, `Tech stack decisions`, `Product scope`, `Project vision wiki`, `Wiki architecture`, `Wiki decision log`, `Wiki project rules`?**
  _High betweenness centrality (0.038) - this node is a cross-community bridge._
- **Should `Phase 1 plan` be split into smaller, more focused modules?**
  _Cohesion score 0.044444444444444446 - nodes in this community are weakly interconnected._
- **Why does `Product` connect `Product` to `Customer data models`, `Auth and policies`, `Customer flow tests`, `Illuminate\Http\RedirectResponse`, `OrderStatus`, `Homepage catalog query`, `Category management`, `Catalog inventory models`, `Session cart`, `Database seeders`, `Ticket`, `Product status and detail`, `UserRole`, `ApprovalFreezeAuditNotificationTest.php`, `ApprovalStatus`, `SaveProduct.php`, `Product image tests`, `Catalog page tests`, `WalletTransaction`, `Checkout flow tests`, `Illuminate\Validation\Rule`, `GetProductDetail.php`?**
  _High betweenness centrality (0.033) - this node is a cross-community bridge._
- **Should `Dynamic Freeze System` be split into smaller, more focused modules?**
  _Cohesion score 0.09523809523809523 - nodes in this community are weakly interconnected._