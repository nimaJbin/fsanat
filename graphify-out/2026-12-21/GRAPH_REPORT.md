# Graph Report - fsanat  (2026-12-21)

## Corpus Check
- 198 files · ~88,689 words
- Verdict: corpus is large enough that graph structure adds value.

## Summary
- 1898 nodes · 2694 edges · 203 communities (108 shown, 95 thin omitted)
- Extraction: 96% EXTRACTED · 4% INFERRED · 0% AMBIGUOUS · INFERRED: 117 edges (avg confidence: 0.84)
- Token cost: 0 input · 0 output

## Community Hubs (Navigation)
- Database migrations
- Architecture documents
- Admin form requests
- Phase 1 plan
- Dynamic freeze system
- Customer data models
- Auth and policies
- Admin panel structure
- Frontend dependencies
- Product save action
- Customer flow tests
- Product rules
- Reporting system doc
- Customer auth actions
- Import pipeline doc
- Order business rules
- Ticketing system doc
- Payment integration contract
- Admin order controllers
- Database vision
- Project decisions
- Brand management
- Storefront catalog controllers
- Business rules
- Inventory system doc
- Order placement action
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
- Admin panel system doc
- Auth system doc
- Order update action
- Product status and detail
- Category system doc
- Customer system doc
- Inventory system detail
- Order system doc
- Payment system doc
- Product system doc
- Shipping system doc
- Project vision wiki
- Login and login requests
- Payment pending integration
- Design system tokens
- Phase 1 status
- Registration and roles
- Dashboard and routes
- Checkout controllers
- Enums and state machines
- Catalog status docs
- Wiki documentation indexes
- Architecture principles
- Authentication tests
- Payment gateway manager
- Password controller
- Composer metadata
- Composer scripts
- Sample seeder concepts
- Project rules decisions
- Phase plans and components
- Task traceability
- Wiki architecture
- Database vision concepts
- User journeys
- Implementation log entries
- Docker database service
- Phase 2 plan
- Core vision scope
- Automation event queues
- Field state contracts
- Phase 1 objective ledger
- Component render tests
- Wiki decision log
- Agent graphify rules
- Order management tests
- Inventory movement types
- Order statuses
- Composer dev packages
- Seeded catalog concepts
- Docker app build
- Payment integration doc
- Wiki project rules
- Frontend JS bundles
- Admin shell tests
- Engineering constraints
- Category policies
- Composer plugins
- User factory
- Docker compose stack
- Docker nginx service
- Inventory field contracts
- Product image tests
- Catalog page tests
- Shipment statuses
- Storefront product query
- Docker mysql service
- Permission matrix concepts
- Role matrix
- Phase implementation log
- Checkout flow tests
- Admin layouts
- Composer autoload
- Composer extras
- Mysql environment
- Phpmyadmin environment
- Healthcheck config
- Roadmap milestones
- Composer requirements
- Composer project scripts
- Storefront layout
- Unit example test
- Catalog management tests
- Composer autoload dev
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

## God Nodes (most connected - your core abstractions)
1. `User` - 54 edges
2. `Product` - 49 edges
3. `Category` - 37 edges
4. `Order` - 29 edges
5. `Controller` - 28 edges
6. `Brand` - 25 edges
7. `ProductStatus` - 24 edges
8. `UserRole` - 23 edges
9. `Cart` - 19 edges
10. `AuthenticationTest` - 14 edges

## Surprising Connections (you probably didn't know these)
- `Product delivery constraints` --semantically_similar_to--> `Pre-existing User-Owned Working Tree Changes`  [INFERRED] [semantically similar]
  AGENTS.md → execution-docs/execution/PHASE_1_STATUS.md
- `Application structure` --semantically_similar_to--> `Phase 1 Global Engineering Rules`  [INFERRED] [semantically similar]
  AGENTS.md → execution-docs/execution/PHASE_1_PLAN.md
- `MVP Database Stack: MySQL 8, bigint IDs, string states, integer Rial, explicit FKs, timestamps` --semantically_similar_to--> `Product delivery constraints`  [INFERRED] [semantically similar]
  execution-docs/architecture/DATABASE_VISION.md → AGENTS.md
- `ADR and Environment Configuration Rule for Credentials` --semantically_similar_to--> `Product delivery constraints`  [INFERRED] [semantically similar]
  execution-docs/development/INTEGRATION_CATALOG.md → AGENTS.md
- `Mandatory UI Enforcement Rules` --semantically_similar_to--> `Phase 1 Global Engineering Rules`  [INFERRED] [semantically similar]
  AGENTS.md → execution-docs/execution/PHASE_1_PLAN.md

## Import Cycles
- None detected.

## Hyperedges (group relationships)
- **UI Governance System** — execution_docs_ui_design_system_design_system, execution_docs_ui_design_tokens_design_tokens, execution_docs_ui_component_standards_component_standards [EXTRACTED 1.00]
- **Operational Safeguards** — project_wiki_systems_auth_and_permission_system_permission_aware_access_control, project_wiki_systems_dynamic_freeze_system_scoped_operational_freeze, project_wiki_systems_import_pipeline_system_reviewable_import_pipeline [INFERRED 0.75]
- **Core Commerce Workflow** — project_wiki_systems_product_system_extensible_product_model, project_wiki_systems_inventory_system_website_inventory_control, project_wiki_systems_order_workflow_auditable_order_lifecycle [INFERRED 0.85]
- **Event-Driven Background Operations** — execution_docs_development_event_catalog_commerce_domain_events, execution_docs_development_queue_catalog_background_work_contract, execution_docs_development_automation_catalog_workflow_automation_candidates [INFERRED 0.85]
- **Financial Traceability** — project_wiki_systems_order_workflow_auditable_order_lifecycle, project_wiki_systems_profit_calculation_system_website_profit_calculation, project_wiki_systems_wallet_system_ledger_based_wallet, project_wiki_systems_reporting_system_traceable_operational_reporting [INFERRED 0.85]
- **MVP Data Model Contract** — execution_docs_architecture_database_vision_mvp_domains, execution_docs_domain_entity_catalog_initial_entities, execution_docs_domain_relationship_matrix_relationship_matrix, execution_docs_domain_field_matrix_field_matrix, execution_docs_domain_enum_catalog_enum_catalog [INFERRED 0.85]
- **Phase Plan, Status and Implementation Log Delivery Chain** — execution_docs_execution_phase_1_plan_doc, execution_docs_execution_phase_1_status_doc, execution_docs_changelog_phase_implementation_log_phase_implementation_log, execution_docs_execution_phase_2_plan_doc, execution_docs_changelog_phase_implementation_log_live_catalog_phase [INFERRED 0.90]
- **Seeded Catalog Aligns With Domain Specification** — database_seeders_samplecatalogseeder_php_class, database_seeders_samplecatalogseeder_php_products, execution_docs_domain_entity_catalog_product, execution_docs_domain_relationship_matrix_product_inventory, execution_docs_domain_enum_catalog_product_status [INFERRED 0.75]
- **Pending owner-supplied payment gateway with interim manual driver** — execution_docs_execution_phase_3_plan_payment_provider_pending_owner_input, execution_docs_systems_payment_system_manual_driver_interim, execution_docs_ui_page_catalog_checkout_pending_manual_payment, execution_docs_execution_phase_3_status_payment_gateway_contract [INFERRED 0.85]
- **Atomic order state transitions with inventory side effects** — execution_docs_execution_phase_3_plan_atomic_state_transitions, execution_docs_systems_order_system_terminal_state_finality, execution_docs_systems_inventory_system_stock_movements_versioning, execution_docs_execution_phase_3_status [INFERRED 0.80]
- **Traceability chain across forms, acceptance criteria and test scenarios** — execution_docs_ui_form_catalog_field_matrix_traceability, execution_docs_qa_acceptance_criteria_traceability_rule, execution_docs_qa_test_scenarios_traceability_rule [INFERRED 0.75]

## Communities (203 total, 95 thin omitted)

### Community 0 - "Database migrations"
Cohesion: 0.06
Nodes (17): {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}() (+9 more)

### Community 1 - "Architecture documents"
Cohesion: 0.05
Nodes (39): ADR Index, Architecture, Module Map, System Architecture, Tech Stack Decisions, Task Breakdown, Business Process Map, Document Graph (+31 more)

### Community 2 - "Admin form requests"
Cohesion: 0.06
Nodes (8): BrandRequest, CategoryRequest, {closure#1}(), ProductRequest, UpdateOrderRequest, CheckoutRequest, CustomerLoginRequest, RegisterCustomerRequest

### Community 3 - "Phase 1 plan"
Cohesion: 0.04
Nodes (45): 10. Phase 1.6 — Public Storefront Homepage, 11. Phase 1.7 — Quality, Verification and Handoff, 12. Phase-Level Definition of Done, 13. Out of Scope, 14. Change Control, 15. Shared Component API Catalog, 16. Component Usage Rules, 1. Purpose (+37 more)

### Community 4 - "Dynamic freeze system"
Cohesion: 0.05
Nodes (40): 10. Inventory Relation, 11. Order Workflow Relation, 12. Admin Panel Relation, 13. Auditability, 14. Notification Relation, 15. Reporting Relation, 16. Future AI Relation, 17. Out of Scope (+32 more)

### Community 5 - "Customer data models"
Cohesion: 0.11
Nodes (7): {closure#5}(), Address, CustomerProfile, InventoryMovement, OrderItem, ProductImage, Shipment

### Community 6 - "Auth and policies"
Cohesion: 0.14
Nodes (5): UpdateAdminPassword, User, BrandPolicy, OrderPolicy, ProductPolicy

### Community 7 - "Admin panel structure"
Cohesion: 0.07
Nodes (27): 10. Order Management Structure, 11. Approval Workflow Structure, 12. Dynamic Freeze Structure, 13. Bulk Operation Structure, 14. Import Pipeline Structure, 15. Financial & Profit Structure, 16. Wallet Structure, 17. Ticketing Structure (+19 more)

### Community 8 - "Frontend dependencies"
Cohesion: 0.08
Nodes (23): axios, bootstrap, concurrently, laravel-vite-plugin, dependencies, bootstrap, @tabler/core, @tabler/icons-webfont (+15 more)

### Community 9 - "Product save action"
Cohesion: 0.13
Nodes (3): {closure#1}(), SaveProduct, Product

### Community 10 - "Customer flow tests"
Cohesion: 0.13
Nodes (6): CustomerAuthTest, CommerceSchemaTest, RealCatalogSeederTest, ExampleTest, HomepageTest, TestCase

### Community 11 - "Product rules"
Cohesion: 0.09
Nodes (23): 10. Base Cost Rules, 11. Inventory Relation, 12. Media & Image Rules, 13. SEO Rules, 14. Category & Taxonomy Relation, 15. Import Pipeline Compatibility, 16. Order Workflow Relation, 17. Dynamic Freeze Relation (+15 more)

### Community 12 - "Reporting system doc"
Cohesion: 0.09
Nodes (22): 10. Inventory Relation, 11. Order Relation, 12. Profit Relation, 13. Wallet Relation, 14. Import Pipeline Relation, 15. Dynamic Freeze Relation, 16. Notification Relation, 17. Future AI Relation (+14 more)

### Community 13 - "Customer auth actions"
Cohesion: 0.16
Nodes (6): LoginCustomer, LogoutAdmin, LogoutCustomer, RegisterCustomer, AdminAuthenticatedSessionController, AuthController

### Community 14 - "Import pipeline doc"
Cohesion: 0.09
Nodes (21): 10. Import Sessions, 11. Queue & Background Processing, 12. Taxonomy Relation, 13. Inventory Relation, 14. SEO Relation, 15. Admin Panel Relation, 16. Operational Logging, 17. Future AI Relation (+13 more)

### Community 15 - "Order business rules"
Cohesion: 0.09
Nodes (22): 10. Expiration & Cancellation Rules, 11. Dynamic Freeze Relation, 12. Operational Logging, 13. Customer Visibility, 14. Admin Operational Flow, 15. Future Wallet Relation, 16. Future Digital Product Relation, 17. Notification Relation (+14 more)

### Community 16 - "Ticketing system doc"
Cohesion: 0.09
Nodes (21): 10. Order Workflow Relation, 11. Wallet Relation, 12. Notification Relation, 13. Operational Logging, 14. Auditability, 15. Future Automation, 16. Future Subscription Relation, 17. Performance Philosophy (+13 more)

### Community 17 - "Payment integration contract"
Cohesion: 0.12
Nodes (9): PaymentInitiation, PaymentStatus, Canceled, Failed, Paid, Pending, Refunded, Payment (+1 more)

### Community 18 - "Admin order controllers"
Cohesion: 0.17
Nodes (5): OrderController, ProductController, HomeController, GetOrder, GetOrders

### Community 19 - "Database vision"
Cohesion: 0.10
Nodes (20): 10. Wallet Entities, 11. Ticketing Entities, 12. Import Pipeline Entities, 13. Reporting & Audit Entities, 14. Naming Conventions, 15. Relationship Philosophy, 16. Financial Consistency Rules, 17. Scalability Direction (+12 more)

### Community 20 - "Project decisions"
Cohesion: 0.10
Nodes (21): 4. Initial Project Decisions, DECISION-001 - Documentation-first architecture, DECISION-002 - English documentation policy, DECISION-003 - Modular architecture direction, DECISION-004 - Docker-first development, DECISION-005 - Laravel-first backend strategy, DECISION-006 - Node.js reserved for specialized future services, DECISION-007 - No realtime-first architecture (+13 more)

### Community 21 - "Brand management"
Cohesion: 0.17
Nodes (4): SaveBrand, BrandController, Brand, GetBrands

### Community 22 - "Storefront catalog controllers"
Cohesion: 0.15
Nodes (5): CategoryController, ProductController, GetProductDetail, GetProducts, GetStorefrontFilters

### Community 23 - "Business rules"
Cohesion: 0.10
Nodes (20): 10. Customer Rules, 11. Wallet & Credit Rules, 12. Ticketing & Support Rules, 13. Product Import Rules, 14. Digital Product Rules, 15. Scope Operation Rules, 16. Documentation Rules, 17. Future Business Expansion (+12 more)

### Community 24 - "Inventory system doc"
Cohesion: 0.10
Nodes (20): 10. Inventory Approval Workflow, 11. Order Workflow Relation, 12. Product System Relation, 13. Profit Calculation Relation, 14. Dynamic Freeze Relation, 15. Import Pipeline Relation, 16. Reporting Relation, 17. Out of Scope (+12 more)

### Community 25 - "Order placement action"
Cohesion: 0.11
Nodes (11): ApprovalStatus, Approved, NotRequired, Pending, Rejected, OrderPaymentStatus, Failed, Paid (+3 more)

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
Cohesion: 0.20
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

### Community 38 - "Session cart"
Cohesion: 0.23
Nodes (3): {closure#1}(), CartController, Cart

### Community 39 - "Notification system doc"
Cohesion: 0.12
Nodes (15): 10. Events, 11. Permissions, 12. Edge Cases, 13. Future Considerations, 1. Purpose, 2. Business Goal, 3. Actors, 4. User Stories (+7 more)

### Community 40 - "Auth permission wiki"
Cohesion: 0.12
Nodes (15): 10. Audit & Activity Logging, 11. Future Subscription Access, 12. Future Security Expansion, 13. Open Decisions, 14. Changelog, 1. Purpose, 2. Authentication Philosophy, 3. Authorization Philosophy (+7 more)

### Community 41 - "Database seeders"
Cohesion: 0.19
Nodes (4): AdminUserSeeder, DatabaseSeeder, {closure#1}(), RealCatalogSeeder

### Community 42 - "Order entity relationships"
Cohesion: 0.19
Nodes (14): Entity Catalog, MVP Business Entities, Order Entity, Order Item Entity, Shipment Entity, User / Customer Profile / Address Entities, Order Fields: number, three statuses, totals, customer/address snapshot, timestamps, Order Item Fields: product link plus name/SKU/price/cost snapshots, quantity, total (+6 more)

### Community 43 - "Admin panel system doc"
Cohesion: 0.13
Nodes (14): 10. Events, 11. Permissions, 12. Edge Cases, 13. Future Considerations, 1. Purpose, 2. Business Goal, 3. Actors, 4. User Stories (+6 more)

### Community 44 - "Auth system doc"
Cohesion: 0.13
Nodes (15): 10. Events, 11. Permissions, 12. Edge Cases, 13. Future Considerations, 1. Purpose, 2. Business Goal, 3. Actors, 4. User Stories (+7 more)

### Community 45 - "Order update action"
Cohesion: 0.22
Nodes (4): {closure#1}(), UpdateOrder, Order, GetCustomerOrder

### Community 46 - "Product status and detail"
Cohesion: 0.15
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

### Community 56 - "Payment pending integration"
Cohesion: 0.23
Nodes (5): Phase 3 Customer Checkout and Order Operations Plan (EXEC-PHASE-3-PLAN), Phase 3 Live Implementation Status (EXEC-PHASE-3-STATUS), Customer order queries scoped to user_id, PaymentGateway contract and PaymentInitiation DTO, Checkout records pending manual payment

### Community 57 - "Design system tokens"
Cohesion: 0.18
Nodes (9): Component Standards, Interaction State Coverage, Design System, Industrial Precision, Color, Design Tokens, Geometry, Semantic Visual Values (+1 more)

### Community 58 - "Phase 1 status"
Cohesion: 0.24
Nodes (12): Graphify Knowledge Graph Workflow, Phase 1.7 Quality, Verification and Handoff, Current Position, Current Risks and Blockers, Decision Record Applied to This Phase, Phase 1 Status - Live Implementation Status, Next Objective, Phase 1 — Live Implementation Status (+4 more)

### Community 59 - "Registration and roles"
Cohesion: 0.17
Nodes (6): {closure#1}(), UserRole, Admin, Customer, Operator, Owner

### Community 61 - "Checkout controllers"
Cohesion: 0.21
Nodes (3): CheckoutController, GetProducts, GetCustomerOrders

### Community 62 - "Enums and state machines"
Cohesion: 0.23
Nodes (12): approval_status Enum: not_required, pending, approved, rejected, Enum Catalog, inventory_movement_type Enum: receipt, adjustment, reservation, release, sale, return, order_payment_status Enum: unpaid, pending, paid, failed, refunded, order_status Enum: pending, processing, completed, canceled, expired, payment_status Enum: pending, paid, failed, canceled, refunded, shipment_status Enum: pending, shipped, delivered, canceled, Inventory State Machine (+4 more)

### Community 63 - "Catalog status docs"
Cohesion: 0.23
Nodes (7): Phase 2 Live Implementation Status (EXEC-PHASE-2-STATUS), Product media upload/admin management, Adjacency-list hierarchy with cycle guard, Product System (SYS-PRODUCT), Product image gallery and approved fallback, myData readme — Persian data-import note, Category data import note

### Community 64 - "Wiki documentation indexes"
Cohesion: 0.17
Nodes (8): معرفی پروژه, Architecture Documentation, Changelog Documentation, زبان مستندات, Core Documentation, Documentation Rules, Fsanat Documentation, Structure

### Community 65 - "Architecture principles"
Cohesion: 0.42
Nodes (11): Permission-Aware Access Control, Flexible Product Discovery, Scoped Operational Freeze, Reviewable Import Pipeline, Website Inventory Control, Auditable Order Lifecycle, Extensible Product Model, Website Profit Calculation (+3 more)

### Community 68 - "Password controller"
Cohesion: 0.25
Nodes (3): PasswordController, Controller, UpdatePasswordRequest

### Community 69 - "Composer metadata"
Cohesion: 0.18
Nodes (10): description, keywords, license, minimum-stability, name, prefer-stable, $schema, type (+2 more)

### Community 70 - "Composer scripts"
Cohesion: 0.18
Nodes (11): scripts, dev, post-autoload-dump, post-root-package-install, post-update-cmd, Composer\\Config::disableProcessTimeout, Illuminate\\Foundation\\ComposerScripts::postAutoloadDump, npx concurrently -c \"#93c5fd,#c4b5fd,#fb7185,#fdba74\" \"php artisan serve\" \"php artisan queue:listen --tries=1\" \"php artisan pail --timeout=0\" \"npm run dev\" --names=server,queue,logs,vite (+3 more)

### Community 71 - "Sample seeder concepts"
Cohesion: 0.18
Nodes (10): Seeded Brands (12), Seeded Categories (8), SampleCatalogSeeder, ProductStatus::Active Usage, Brand Entity, Category Entity, product_status Enum: draft, active, inactive, frozen, unavailable, Category Fields: parent_id, name, slug, sort_order, is_active (+2 more)

### Community 72 - "Project rules decisions"
Cohesion: 0.20
Nodes (4): Decision Log, Project Rules, Responsibility-Based Application Structure, Backlog

### Community 73 - "Phase plans and components"
Cohesion: 0.20
Nodes (9): Shared Blade Component API Catalog: button, input, select, checkbox, alert, badge, card, table, filter-bar, state, metric, modal, dropdown, drawer, Phase 1 Plan - Frontend Foundation, Admin Experience and Storefront Home, Phase 1.1 Frontend Infrastructure, Phase 1.3 Admin Shell, Phase 1.4 Shared Blade Components, Phase 1.5 Admin Dashboard, Phase 1.6 Public Storefront Homepage, P2.4 Homepage Integration with Live Catalog Links (+1 more)

### Community 74 - "Task traceability"
Cohesion: 0.25
Nodes (3): Task Breakdown, Acceptance Criteria, Test Scenarios

### Community 75 - "Wiki architecture"
Cohesion: 0.18
Nodes (10): Changelog, Nima, Peyman, اصول معماری, سیستم Targeting Engine, سیستم محاسبه سود, مالکیت‌ها, ماژول‌های اصلی (+2 more)

### Community 76 - "Database vision concepts"
Cohesion: 0.20
Nodes (5): Database Vision, Database Vision (ARCH-DATABASE-VISION), MVP Domains: Customers, Catalog, Inventory, Orders, Payments, Shipments, Product Media MVP, Integer Rial Money and Index Rule

### Community 77 - "User journeys"
Cohesion: 0.20
Nodes (5): Admin Catalog Management Journey, Admin Order Operations Journey, Customer Commerce Journey, User Journey Map, In-Scope Commerce Capabilities

### Community 78 - "Implementation log entries"
Cohesion: 0.20
Nodes (10): 2026-08-18 — Phase 1.1 verified, 2026-08-18 — Phase 1.2 implemented, runtime verification pending, 2026-08-18 — Phase 1.3 implemented, runtime and visual verification pending, 2026-08-18 — Phase 1.4 implemented, runtime and visual verification pending, 2026-08-18 — Phase 1.5 implemented, runtime and visual verification pending, 2026-08-18 — Phase 1.6 implemented and verified, 2026-08-18 — Phase 1.7 verification loop, 2026-08-18 — Phase 1 closed at 100% (+2 more)

### Community 79 - "Docker database service"
Cohesion: 0.22
Nodes (9): depends_on, mysql, condition, container_name, depends_on, image, networks, ports (+1 more)

### Community 80 - "Phase 2 plan"
Cohesion: 0.31
Nodes (7): Live Catalog Storefront Phase (Phase 2), P2.3 Category Page: /categories/{id}/{slug}, Phase 2 Plan - Storefront Catalog Pages, P2.2 Product Detail: /products/{id}/{slug}, P2.1 Product Listing: /products, P2.5 Shared Storefront Shell, P2.7 Verification: tests, Pint, lint, Vite build, docs sync

### Community 81 - "Core vision scope"
Cohesion: 0.25
Nodes (4): Business Rules, Deferred Capabilities, Product Scope, Project Vision

### Community 82 - "Automation event queues"
Cohesion: 0.28
Nodes (5): Automation Catalog, Workflow Automation Candidates, Commerce Domain Events, Event Catalog, Queue Catalog

### Community 84 - "Phase 1 objective ledger"
Cohesion: 0.22
Nodes (8): Objective Ledger, Phase 1.1, Phase 1.2, Phase 1.3, Phase 1.4, Phase 1.5, Phase 1.6, Phase 1.7

### Community 86 - "Wiki decision log"
Cohesion: 0.22
Nodes (8): 1. Purpose, 2. Decision Logging Rules, 3. Decision Status Types, 5. Future Decision Guidelines, 6. Open Decisions, 7. Deprecated Decisions, 8. Changelog, Decision Log

### Community 87 - "Agent graphify rules"
Cohesion: 0.25
Nodes (6): Agent Instructions, Enforcement, graphify, Product delivery constraints, Required reading, MVP Database Stack: MySQL 8, bigint IDs, string states, integer Rial, explicit FKs, timestamps

### Community 89 - "Inventory movement types"
Cohesion: 0.25
Nodes (7): InventoryMovementType, Adjustment, Receipt, Release, Reservation, Return, Sale

### Community 90 - "Order statuses"
Cohesion: 0.25
Nodes (6): OrderStatus, Canceled, Completed, Expired, Pending, Processing

### Community 91 - "Composer dev packages"
Cohesion: 0.25
Nodes (8): require-dev, fakerphp/faker, laravel/pail, laravel/pint, laravel/sail, mockery/mockery, nunomaduro/collision, phpunit/phpunit

### Community 92 - "Seeded catalog concepts"
Cohesion: 0.39
Nodes (8): Product-Category Sync with is_primary and sort_order, Product Inventory Seeding, Seeded Products (16), Inventory Entity, Product Entity, Product Fields: sku, name, slug, price_rial, status, Product belongs to / many-to-many Brand / Categories, Product has one Inventory

### Community 93 - "Docker app build"
Cohesion: 0.25
Nodes (8): build, container_name, networks, volumes, working_dir, context, dockerfile, app

### Community 94 - "Payment integration doc"
Cohesion: 0.29
Nodes (6): Phase 3 - Customer Checkout and Order Operations, Integration Catalog, External Integration Registry: Payment, Shipping, Accounting, Notification, Payment Entity, Payment Fields: provider, status, amount, authority/reference, response, timestamps, Order has many Payments

### Community 95 - "Wiki project rules"
Cohesion: 0.25
Nodes (7): Changelog, Owner Draft Rules, قوانین تغییر مستندات, قوانین مدیریت تغییر, قوانین معماری, قوانین منطق مالی, قوانین کدنویسی

### Community 98 - "Engineering constraints"
Cohesion: 0.29
Nodes (3): Application structure, Phase 2 - Application Skeleton & Admin Authentication, Phase 1.2 Admin Authentication and Access Security

### Community 100 - "Composer plugins"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 102 - "Docker compose stack"
Cohesion: 0.29
Nodes (6): driver, networks, fsanat, services, volumes, mysql_data

### Community 103 - "Docker nginx service"
Cohesion: 0.29
Nodes (7): container_name, depends_on, image, networks, ports, volumes, nginx

### Community 104 - "Inventory field contracts"
Cohesion: 0.29
Nodes (6): Inventory Movement Entity, Field Matrix, Inventory Fields: quantity_on_hand, quantity_reserved, reorder_point, base_cost_rial, version, Inventory Movement Fields: type, quantity_delta/after, reference, actor, reason, Inventory has many Inventory Movements, P2.6 Catalog Robustness: safe filters, cycle-safe categories, literal LIKE wildcards, no base cost

### Community 107 - "Shipment statuses"
Cohesion: 0.33
Nodes (5): ShipmentStatus, Canceled, Delivered, Pending, Shipped

### Community 108 - "Storefront product query"
Cohesion: 0.47
Nodes (3): {closure#2}(), {closure#3}(), {closure#4}()

### Community 109 - "Docker mysql service"
Cohesion: 0.33
Nodes (6): container_name, image, networks, ports, volumes, mysql

### Community 110 - "Permission matrix concepts"
Cohesion: 0.33
Nodes (5): Role-to-Action Permission Grid: catalog, cart, orders, products, brands/categories, Permission Matrix (BUS-PERMISSION-MATRIX), Permission Matrix, Role Vocabulary: Guest, Customer, Admin, Owner, Operator, Approved Product and Design Decisions: Industrial Precision, navy #16324F, amber #F59E0B, Vazirmatn, RTL, roles, light-only

### Community 111 - "Role matrix"
Cohesion: 0.33
Nodes (5): Admin, Customer, Guest, Owner, Role Matrix

### Community 112 - "Phase implementation log"
Cohesion: 0.33
Nodes (4): Frontend Phase 1 - Foundation, Admin and Storefront, Phase 1 - Laravel Docker Bootstrap, Phase Implementation Log, Docker Compose Development Workflow

### Community 114 - "Admin layouts"
Cohesion: 0.40
Nodes (4): admin.partials.flash, admin.partials.sidebar, admin.partials.topbar, layouts.admin

### Community 115 - "Composer autoload"
Cohesion: 0.40
Nodes (5): autoload, psr-4, App\\, Database\\Factories\\, Database\\Seeders\\

### Community 116 - "Composer extras"
Cohesion: 0.40
Nodes (5): dev-master, extra, branch-alias, laravel, dont-discover

### Community 118 - "Mysql environment"
Cohesion: 0.40
Nodes (5): MYSQL_DATABASE, MYSQL_PASSWORD, MYSQL_ROOT_PASSWORD, MYSQL_USER, environment

### Community 119 - "Phpmyadmin environment"
Cohesion: 0.40
Nodes (5): PMA_HOST, PMA_PASSWORD, PMA_PORT, PMA_USER, environment

### Community 120 - "Healthcheck config"
Cohesion: 0.40
Nodes (5): interval, retries, test, timeout, healthcheck

### Community 122 - "Composer requirements"
Cohesion: 0.50
Nodes (4): require, laravel/framework, laravel/tinker, php

### Community 123 - "Composer project scripts"
Cohesion: 0.50
Nodes (4): post-create-project-cmd, @php artisan key:generate --ansi, @php artisan migrate --graceful --ansi, @php -r \"file_exists('database/database.sqlite') || touch('database/database.sqlite');\

### Community 124 - "Storefront layout"
Cohesion: 0.50
Nodes (3): layouts.app, public.partials.footer, public.partials.header

### Community 127 - "Composer autoload dev"
Cohesion: 0.67
Nodes (3): autoload-dev, psr-4, Tests\\

## Knowledge Gaps
- **122 isolated node(s):** `framework`, `laravel`, `@php artisan key:generate --ansi`, `@php artisan migrate --graceful --ansi`, `@php -r \"file_exists('database/database.sqlite') || touch('database/database.sqlite');\` (+117 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 1107 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **95 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `معرفی پروژه` connect `Wiki documentation indexes` to `Admin panel structure`, `Database vision`, `System glossary`, `Tech stack decisions`, `Product scope`, `Project vision wiki`, `Wiki architecture`, `Wiki decision log`?**
  _High betweenness centrality (0.063) - this node is a cross-community bridge._
- **What connects `framework`, `laravel`, `@php artisan key:generate --ansi` to the rest of the system?**
  _122 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Database migrations` be split into smaller, more focused modules?**
  _Cohesion score 0.06103896103896104 - nodes in this community are weakly interconnected._
- **Why does `Product System (SYS-PRODUCT)` connect `Catalog status docs` to `Architecture documents`, `API and UI catalogs`, `Order entity relationships`, `Product system doc`, `Field state contracts`?**
  _High betweenness centrality (0.048) - this node is a cross-community bridge._
- **Should `Architecture documents` be split into smaller, more focused modules?**
  _Cohesion score 0.05380852550663871 - nodes in this community are weakly interconnected._
- **Why does `Phase Implementation Log` connect `Phase implementation log` to `Database vision concepts`, `Phase 2 plan`, `Payment integration doc`, `Engineering constraints`?**
  _High betweenness centrality (0.033) - this node is a cross-community bridge._
- **Should `Admin form requests` be split into smaller, more focused modules?**
  _Cohesion score 0.05507246376811594 - nodes in this community are weakly interconnected._