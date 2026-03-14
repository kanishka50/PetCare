# Chapter 03: System Design

## 3.1 Architecture Diagram

> **Diagram File:** `digrams-draw.io/Architecture Diagram - PetCare System.drawio`

The PetCare system follows a **layered architecture** consisting of four main layers:

### Layer 1: Presentation Layer

The user-facing interfaces through which different actors interact with the system.

| Interface | Technology | Users |
|-----------|------------|-------|
| Customer Website | Blade + Tailwind CSS + Alpine.js | Customers (pet owners) |
| Admin Panel | Filament PHP v3.3 | Admin |
| Vet Panel | Filament PHP v3.3 | Veterinarians |
| Cashier Panel | Filament PHP v3.3 | Cashiers |
| Pharmacy Panel | Filament PHP v3.3 | Pharmacy Staff |

### Layer 2: Application Layer

The business logic layer built with Laravel 12.x, responsible for processing requests, enforcing rules, and coordinating between the presentation and data layers.

| Component | Responsibility |
|-----------|----------------|
| Authentication & Authorization | User login, registration, email verification, role-based access control |
| E-Commerce Engine | Product browsing, cart management, checkout, order processing |
| Appointment Engine | Service selection, vet matching, queue assignment, booking management |
| Prescription Engine | Prescription creation, unique token generation, dispensing workflow |
| Payment Engine | Stripe integration, payment intent creation, webhook processing |
| Notification Engine | Email verification, contact form emails, and in-app Filament notifications |

### Layer 3: Data Layer

| Component | Technology | Purpose |
|-----------|------------|---------|
| Primary Database | MySQL 8.0+ | All application data storage |
| File Storage | Laravel Storage (local) | Product images, pet photos, review images |
| Session Storage | Database driver | User session management |
| Cache | File/Database | Application caching |

### Layer 4: External Services

| Service | Purpose |
|---------|---------|
| Stripe API | Online payment processing |
| SMTP Server | Email delivery |

### Architecture Flow

```
┌──────────────────────────────────────────────────────────────────────────┐
│                         PRESENTATION LAYER                               │
│  ┌─────────────┐ ┌──────────┐ ┌──────────┐ ┌──────────┐ ┌──────────┐   │
│  │  Customer    │ │  Admin   │ │   Vet    │ │ Cashier  │ │ Pharmacy │   │
│  │  Website     │ │  Panel   │ │  Panel   │ │  Panel   │ │  Panel   │   │
│  │ (Blade/TW)   │ │(Filament)│ │(Filament)│ │(Filament)│ │(Filament)│   │
│  └──────┬───────┘ └────┬─────┘ └────┬─────┘ └────┬─────┘ └────┬─────┘   │
├─────────┴──────────────┴────────────┴────────────┴────────────┴─────────┤
│                         APPLICATION LAYER                                │
│                      Laravel 12.x (PHP 8.2+)                             │
│  ┌─────────────┐ ┌─────────────┐ ┌─────────────┐ ┌──────────────────┐   │
│  │   Auth &     │ │ E-Commerce  │ │ Appointment │ │  Prescription &  │   │
│  │   RBAC       │ │   Engine    │ │   Engine    │ │  Pharmacy Engine │   │
│  └─────────────┘ └─────────────┘ └─────────────┘ └──────────────────┘   │
│  ┌─────────────┐ ┌─────────────┐                                         │
│  │  Payment     │ │Notification │                                         │
│  │  Engine      │ │  Engine     │                                         │
│  └──────┬───────┘ └──────┬──────┘                                         │
├─────────┴────────────────┴──────────────────────────────────────────────┤
│                           DATA LAYER                                     │
│  ┌─────────────┐ ┌─────────────┐ ┌─────────────┐                        │
│  │   MySQL      │ │    File     │ │   Session   │                        │
│  │  Database    │ │  Storage    │ │   & Cache   │                        │
│  └─────────────┘ └─────────────┘ └─────────────┘                        │
├──────────────────────────────────────────────────────────────────────────┤
│                       EXTERNAL SERVICES                                  │
│  ┌─────────────┐ ┌─────────────┐                                         │
│  │  Stripe API  │ │ SMTP Server │                                         │
│  └─────────────┘ └─────────────┘                                         │
└──────────────────────────────────────────────────────────────────────────┘
```

---

## 3.2 Database Design

### 3.2.1 ER Diagram

> **Diagram File:** `digrams-draw.io/ER Diagram - Pet Shop & Vet Clinic System.drawio`

The database consists of **30 tables** and **3 database views**, organized into the following domains:

| Domain | Tables | Description |
|--------|--------|-------------|
| Authentication & Users | 3 | User accounts, sessions, password resets |
| Veterinarian Profiles | 3 | Vet profiles, services, weekly schedules |
| Customer Management | 1 | Customer delivery addresses |
| Products & Shop | 5 | Categories, brands, products, variants, images |
| Medicines | 3 | Medicines, categories, variants |
| Shopping Cart & Orders | 3 | Cart items, orders, order items |
| Pets | 2 | Pet profiles, vaccination records |
| Appointments & Services | 3 | Service types, appointments, appointment services |
| Prescriptions | 2 | Prescriptions, prescription items |
| Reviews | 3 | Product reviews, review images, vet reviews |
| Inventory & Stock | 4 | Stock entries, product stock items, medicine stock items, stock movements |
| System | 7 | Settings, email logs, cache, jobs |

### 3.2.2 Key Tables and Relationships

#### Users Table

The central table in the system. All user roles (customer, admin, vet, cashier, pharmacy) share a single `users` table with a `role` enum field for differentiation.

| Column | Type | Description |
|--------|------|-------------|
| id | BIGINT (PK) | Auto-increment primary key |
| name | VARCHAR | Full name |
| email | VARCHAR (Unique) | Login email |
| password | VARCHAR | Bcrypt-hashed password |
| phone | VARCHAR (Nullable) | Phone number |
| role | ENUM | customer, admin, vet, pharmacy, cashier |
| email_verified_at | TIMESTAMP | Email verification date |
| is_active | BOOLEAN | Account status |

**Relationships:**
- Has Many: orders, pets, appointments (as customer)
- Has Many: appointments (as vet)
- Has One: veterinarian_profile (for vet role)
- Has Many: product_reviews, vet_reviews

#### Products & Variants

Products use a **variant-based pricing model** where each product can have multiple variants (e.g., different sizes or weights), each with its own price and stock quantity.

```
products (1) ──── (M) product_variants
    │                      │
    │                      └── price, stock_quantity, discount
    │
    ├── (M) product_images
    │
    └── (1) category
    └── (1) brand
```

#### Orders & Order Items

```
orders (1) ──── (M) order_items
  │                     │
  │                     ├── product_id (FK)
  │                     ├── variant_id (FK)
  │                     └── unit_price, quantity, subtotal
  │
  ├── customer_id (FK → users)
  ├── stripe_payment_intent_id
  └── status: pending → confirmed → processing → shipped → delivered
```

#### Appointments, Prescriptions & Dispensing

```
appointments (1) ──── (M) appointment_services
      │                          │
      │                          └── service_type_id, unit_price
      │
      ├── customer_id (FK → users)
      ├── vet_id (FK → users)
      ├── pet_id (FK → pets)
      │
      └── (1) prescriptions (1) ──── (M) prescription_items
                    │                          │
                    │                          ├── medicine_id (FK)
                    │                          ├── dosage, frequency, duration
                    │                          └── is_dispensed, dispensed_at
                    │
                    ├── verification_token (Unique)
                    └── status: draft → issued → partially_dispensed → dispensed
```

#### Inventory & Stock Movements

```
stock_entries (1) ──── (M) product_stock_entry_items
      │                          │
      │                          └── product_id, variant_id, quantity, unit_cost
      │
      └── (M) medicine_stock_entry_items
                   │
                   └── medicine_id, variant_id, packs_received

stock_movements
      │
      ├── variant_id (FK → product_variants) OR medicine_variant_id (FK → medicine_variants)
      ├── movement_type: stock_in | sale | adjustment | dispensing | ...
      ├── quantity, quantity_before, quantity_after
      └── reference_type, reference_id (polymorphic)
```

### 3.2.3 Database Views

Three database views are created for optimized read operations:

| View | Purpose | Joins |
|------|---------|-------|
| `v_products_listing` | Product catalog with category, primary image, average rating, and review count | products, categories, product_images, product_reviews |
| `v_vets_listing` | Vet directory with profile info, average rating, and review count | users, veterinarian_profiles, vet_reviews |
| `v_todays_appointments` | Today's appointment queue with vet, customer, pet, and service details | appointments, users (×2), pets, service_types |

---

## 3.3 UML Diagrams

### 3.3.1 Use Case Diagram

> **Diagram File:** `digrams-draw.io/petshop-usecase.drawio`

The use case diagram identifies the key interactions between actors and the system, organized across **5 actors** and **7 subsystems**.

#### Actors

| Actor | Description |
|-------|-------------|
| Customer | Pet owner who purchases products and books appointments |
| Admin | System administrator with full access |
| Veterinarian | Licensed vet who conducts consultations |
| Cashier | Staff who handles appointment billing |
| Pharmacy Staff | Staff who dispenses medicines |

#### Subsystems and Use Cases

**1. Authentication Subsystem (4 use cases)**

| UC ID | Use Case | Actor(s) |
|-------|----------|----------|
| UC-01 | Register Account | Customer |
| UC-02 | Login | All |
| UC-03 | Reset Password | All |
| UC-04 | Verify Email | Customer |

**2. E-Commerce Subsystem (10 use cases)**

| UC ID | Use Case | Actor(s) |
|-------|----------|----------|
| UC-05 | Browse Products | Customer |
| UC-06 | Search Products | Customer |
| UC-07 | View Product Details | Customer |
| UC-08 | Add to Cart | Customer |
| UC-09 | Update Cart | Customer |
| UC-10 | Remove from Cart | Customer |
| UC-11 | Checkout | Customer |
| UC-12 | Make Payment (Stripe) | Customer |
| UC-13 | View Order History | Customer |
| UC-14 | Cancel Order | Customer |

**3. Appointment Subsystem (8 use cases)**

| UC ID | Use Case | Actor(s) |
|-------|----------|----------|
| UC-15 | Select Service | Customer |
| UC-16 | Select Veterinarian | Customer |
| UC-17 | Select Appointment Date | Customer |
| UC-18 | Select Pet | Customer |
| UC-19 | Confirm Booking | Customer |
| UC-20 | View Appointments | Customer |
| UC-21 | Cancel Appointment | Customer |
| UC-22 | View Queue Position | Customer |

**4. Clinic Management Subsystem (9 use cases)**

| UC ID | Use Case | Actor(s) |
|-------|----------|----------|
| UC-23 | View Today's Appointments | Veterinarian |
| UC-24 | Start Consultation | Veterinarian |
| UC-25 | Add Services | Veterinarian |
| UC-26 | Write Prescription | Veterinarian |
| UC-27 | Record Vaccination | Veterinarian |
| UC-28 | View Pending Payments | Cashier |
| UC-29 | Collect Payment | Cashier |
| UC-30 | Issue Prescription | Cashier |
| UC-31 | View Payment History | Cashier |

**5. Pharmacy Subsystem (4 use cases)**

| UC ID | Use Case | Actor(s) |
|-------|----------|----------|
| UC-32 | View Prescriptions | Pharmacy Staff |
| UC-33 | Dispense Medicines | Pharmacy Staff |
| UC-34 | Check Stock | Pharmacy Staff |
| UC-35 | View Dispensing History | Pharmacy Staff |

**6. Administration Subsystem (9 use cases)**

| UC ID | Use Case | Actor(s) |
|-------|----------|----------|
| UC-36 | Manage Products | Admin |
| UC-37 | Manage Categories & Brands | Admin |
| UC-38 | Manage Orders | Admin |
| UC-39 | Manage Users | Admin |
| UC-40 | Manage Service Types | Admin |
| UC-41 | Manage Medicines | Admin |
| UC-42 | Manage Stock Entries | Admin |
| UC-43 | View Reports | Admin |
| UC-44 | Manage System Settings | Admin |

**7. Shared Use Cases (5 use cases)**

| UC ID | Use Case | Actor(s) |
|-------|----------|----------|
| UC-45 | Manage Pet Profiles | Customer |
| UC-46 | Manage Addresses | Customer |
| UC-47 | Write Product Review | Customer |
| UC-48 | Write Vet Review | Customer |
| UC-49 | Update Profile | All |

---

### 3.3.2 Class Diagram

> **Diagram File:** `digrams-draw.io/PetCare_Class_Diagram.drawio`

The class diagram represents **32 model classes** in the system with their attributes, methods, and relationships. Key classes include:

| Class | Key Attributes | Key Methods | Relationships |
|-------|---------------|-------------|---------------|
| User | name, email, role, is_active | canAccessPanel(), isAdmin(), isVet() | HasMany: orders, pets, appointments |
| Product | name, description, is_active | variants(), images(), reviews() | BelongsTo: category, brand |
| ProductVariant | variant_name, price, stock_quantity | currentPrice(), isInStock() | BelongsTo: product |
| Order | order_number, total_amount, status | items(), customer(), isPending() | HasMany: orderItems |
| Appointment | appointment_number, queue_number, status | services(), prescription(), pet() | BelongsTo: customer, vet, pet |
| Prescription | prescription_number, verification_token, status | items(), isValid(), isDispensed() | BelongsTo: appointment, pet, vet |
| Medicine | name, dosage_form, requires_prescription | variants(), prescriptionItems() | HasMany: variants |
| Pet | name, species, breed, weight | vaccinations(), appointments() | BelongsTo: owner |

---

### 3.3.3 Sequence Diagrams

> **Diagram Files:** `digrams-draw.io/Sequence Diagram 1-10`

Ten sequence diagrams document the key interaction flows in the system:

| SD # | Title | File | Actors Involved |
|------|-------|------|-----------------|
| SD-1 | User Registration | Sequence Diagram 1_ User Registration.drawio | Customer, System, Database, Email Service |
| SD-2 | User Login | Sequence Diagram 2_ User Login.drawio | User, System, Database |
| SD-3 | Add to Cart | Sequence Diagram 3_ Add to Cart.drawio | Customer, System, Database |
| SD-4 | Checkout Process | Sequence Diagram 4_ Checkout Process.drawio | Customer, System, Database, Stripe |
| SD-5 | Stripe Payment | Sequence Diagram 5_ Stripe Payment.drawio | Customer, System, Stripe API |
| SD-6 | Book Appointment | Sequence Diagram 6_ Book Appointment.drawio | Customer, System, Database |
| SD-7 | Conduct Consultation | Sequence Diagram 7_ Conduct Consultation (Vet).drawio | Vet, System, Database |
| SD-8 | Write Prescription | Sequence Diagram 8_ Write Prescription (Vet).drawio | Vet, System, Database |
| SD-9 | Collect Payment | Sequence Diagram 9_ Collect Payment (Cashier).drawio | Cashier, System, Database |
| SD-10 | Dispense Medicines | Sequence Diagram 10_ Dispense Medicines (Pharmacy).drawio | Pharmacy, System, Database |

#### SD-4: Checkout Process (Summary)

```
Customer          System           Database         Stripe
   │                │                │                │
   │─ Click Checkout─>                │                │
   │                │─ Validate Cart ─>                │
   │                │<─ Cart Items ───│                │
   │                │─ Create PaymentIntent ──────────>│
   │                │<─ Client Secret ─────────────────│
   │<─ Show Payment Form              │                │
   │─ Submit Card Details ──────────────────────────── >│
   │                │<─ Payment Webhook ───────────────│
   │                │─ Create Order ──>│                │
   │                │─ Clear Cart ────>│                │
   │                │─ Update Stock ──>│                │
   │                │─ Send Email ────>│                │
   │<─ Order Confirmation              │                │
```

---

### 3.3.4 Activity Diagrams

> **Diagram Files:** `digrams-draw.io/Activity Diagram 1-6`

Six activity diagrams illustrate the main workflows in the system:

| AD # | Title | File | Description |
|------|-------|------|-------------|
| AD-1 | Customer Registration & Login | Activity Diagram 1_ Customer Registration & Login.drawio | Registration flow with email verification, login with role-based redirection |
| AD-2 | Online Shopping & Checkout | Activity Diagram 2_ Online Shopping & Checkout.drawio | Product browsing → cart → checkout → payment → order confirmation |
| AD-3 | Appointment Booking | Activity Diagram 3_ Appointment Booking.drawio | Service selection → vet selection → date selection → pet selection → confirmation |
| AD-4 | Veterinary Consultation | Activity Diagram 4_ Veterinary Consultation.drawio | View appointments → start consultation → add services → write prescription |
| AD-5 | Cashier Billing & Payment | Activity Diagram 5_ Cashier Billing & Payment.drawio | View pending payments → review bill → collect payment → issue prescription |
| AD-6 | Pharmacy Dispensing | Activity Diagram 6_ Pharmacy Dispensing.drawio | View prescriptions → verify prescription → dispense medicines → update stock |

---

### 3.3.5 Swimlane Diagrams

> **Diagram Files:** `digrams-draw.io/Swimlane Diagram 1-6`

Swimlane diagrams extend the activity diagrams by partitioning activities into lanes based on the **actor or system component** responsible for each action. This provides a clearer view of responsibilities and interactions between different roles in each workflow.

| SL # | Title | File | Actors/Lanes |
|------|-------|------|--------------|
| SL-1 | Customer Registration & Login | Swimlane Diagram 1_ Customer Registration & Login.drawio | Customer, System |
| SL-2 | Online Shopping & Checkout | Swimlane Diagram 2_ Online Shopping & Checkout.drawio | Customer, System, Stripe |
| SL-3 | Appointment Booking | Swimlane Diagram 3_ Appointment Booking.drawio | Customer, System |
| SL-4 | Veterinary Consultation | Swimlane Diagram 4_ Veterinary Consultation.drawio | Veterinarian, System |
| SL-5 | Cashier Billing & Payment | Swimlane Diagram 5_ Cashier Billing & Payment.drawio | Cashier, System, Customer |
| SL-6 | Pharmacy Dispensing | Swimlane Diagram 6_ Pharmacy Dispensing.drawio | Pharmacy Staff, System, Customer |

---

### 3.3.6 Data Flow Diagrams (DFD)

> **Diagram Files:** `digrams-draw.io/DFD Level 0-2`

Three levels of data flow diagrams document how data moves through the system:

#### DFD Level 0 — Context Diagram

> **File:** `DFD Level 0 - Context Diagram.drawio`

The context diagram shows the PetCare system as a single process interacting with **7 external entities**:

| External Entity | Data Flows (In) | Data Flows (Out) |
|----------------|------------------|-------------------|
| Customer | Registration data, product orders, appointment requests, pet data, reviews | Order confirmations, appointment details, prescriptions, notifications |
| Admin | Product data, user management, settings, stock entries | Reports, system status, order data |
| Veterinarian | Consultation notes, prescriptions, vaccination records | Appointment schedules, patient history |
| Cashier | Payment confirmations | Pending payments, bill summaries |
| Pharmacy Staff | Dispensing confirmations | Prescription details, stock levels |
| Stripe API | Payment confirmations, webhook events | Payment intents, card charges |
| Email Service | — | Verification emails, contact form emails |

#### DFD Level 1 — Detailed Data Flow

> **File:** `DFD Level 1 - Detailed Data Flow Diagram.drawio`

The Level 1 DFD breaks the system into **8 processes** and **7 data stores**:

**Processes:**

| Process | Description |
|---------|-------------|
| P1. User Management | Registration, authentication, profile management |
| P2. Product Management | Product CRUD, category/brand management |
| P3. Order Processing | Cart, checkout, payment, order tracking |
| P4. Appointment Management | Booking, scheduling, queue assignment |
| P5. Consultation Management | Vet consultations, service additions |
| P6. Prescription Management | Prescription creation, token generation |
| P7. Pharmacy Operations | Medicine dispensing, stock management |
| P8. Notification Management | Email verification, contact form emails |

**Data Stores:**

| Store | Description |
|-------|-------------|
| D1. Users | All user accounts and profiles |
| D2. Products | Products, variants, images, categories, brands |
| D3. Orders | Orders and order items |
| D4. Appointments | Appointments, services, schedules |
| D5. Prescriptions | Prescriptions and prescription items |
| D6. Medicines | Medicines, variants, stock |
| D7. Pets | Pet profiles and vaccination records |

#### DFD Level 2 — Detailed Processes

> **File:** `DFD Level 2 - Detailed Processes.drawio`

The Level 2 DFD further decomposes each Level 1 process into sub-processes. For example:

**P3. Order Processing — Sub-processes:**
- P3.1 Manage Cart — Add, update, remove cart items
- P3.2 Validate Checkout — Verify stock availability, validate address
- P3.3 Process Payment — Create Stripe payment intent, handle webhook
- P3.4 Create Order — Generate order number, create order records
- P3.5 Update Inventory — Deduct stock, create stock movements

---

### 3.3.7 Work Breakdown Structure (WBS)

> **Diagram File:** `digrams-draw.io/Work Breakdown Structure (WBS).drawio`

The WBS decomposes the project into manageable work packages across the following phases:

```
PetCare System
├── 1. Planning & Design
│   ├── 1.1 Requirements Gathering
│   ├── 1.2 Database Design
│   ├── 1.3 System Architecture
│   └── 1.4 UI/UX Design
├── 2. Authentication Module
│   ├── 2.1 Registration
│   ├── 2.2 Login/Logout
│   ├── 2.3 Email Verification
│   └── 2.4 Password Reset
├── 3. E-Commerce Module
│   ├── 3.1 Product Management
│   ├── 3.2 Category & Brand Management
│   ├── 3.3 Shopping Cart
│   ├── 3.4 Checkout & Payment
│   └── 3.5 Order Management
├── 4. Appointment Module
│   ├── 4.1 Service Type Management
│   ├── 4.2 Vet Schedule Management
│   ├── 4.3 Booking Flow
│   └── 4.4 Queue System
├── 5. Clinical Module
│   ├── 5.1 Vet Consultation
│   ├── 5.2 Prescription System
│   ├── 5.3 Cashier Billing
│   └── 5.4 Pharmacy Dispensing
├── 6. Supporting Features
│   ├── 6.1 Pet Profiles
│   ├── 6.2 Review System
│   ├── 6.3 Address Management
│   └── 6.4 Notifications
├── 7. Admin Panels
│   ├── 7.1 Admin Panel (Filament)
│   ├── 7.2 Vet Panel
│   ├── 7.3 Cashier Panel
│   └── 7.4 Pharmacy Panel
└── 8. Testing & Deployment
    ├── 8.1 Functional Testing
    ├── 8.2 Compatibility Testing
    ├── 8.3 Responsiveness Testing
    └── 8.4 Deployment
```

---

## 3.4 Wireframes / UI Design

> **Note:** Screenshots of the actual implemented system serve as visual documentation for the UI design. Refer to Chapter 04 (Implementation) for detailed screenshots organized by user role.

### Design Principles Applied

| Principle | Implementation |
|-----------|----------------|
| **Consistency** | Uniform color scheme, typography, and component styling across all pages |
| **Simplicity** | Clean layouts with clear call-to-action buttons and minimal clutter |
| **Responsiveness** | Tailwind CSS responsive utilities for mobile-first design |
| **Role-Based UI** | Each user role has a purpose-built interface showing only relevant features |
| **Accessibility** | Proper contrast ratios, form labels, and keyboard navigation support |

### Color Scheme

| Color | Hex Code | Usage |
|-------|----------|-------|
| Primary (Coral Red) | #EF4444 | Buttons, accents, active states |
| Secondary (Teal) | #14B8A6 | Links, secondary actions, badges |
| Background | #FFFFFF / #F9FAFB | Page backgrounds |
| Text | #111827 / #6B7280 | Headings / body text |
| Success | #10B981 | Success messages, "Paid" badges |
| Warning | #F59E0B | Warnings, "Pending" badges |
| Danger | #EF4444 | Errors, "Cancelled" badges |
