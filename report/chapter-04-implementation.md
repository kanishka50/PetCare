# Chapter 04: Implementation

## 4.1 Color Scheme & Theme

The PetCare system uses a carefully selected color palette that reflects the warmth and care associated with pet ownership while maintaining professional aesthetics.

### Primary Color Palette

| Color | Hex Code | Usage | Preview |
|-------|----------|-------|---------|
| Coral Red | `#EF4444` | Primary buttons, CTA elements, brand accents | Primary action color |
| Teal | `#14B8A6` | Secondary actions, links, status badges | Supporting color |
| White | `#FFFFFF` | Page backgrounds, card backgrounds | Clean base |
| Light Gray | `#F9FAFB` | Section backgrounds, alternate rows | Subtle contrast |
| Dark Gray | `#111827` | Headings, primary text | Text clarity |
| Medium Gray | `#6B7280` | Body text, descriptions | Readable secondary text |

### Status Colors

| Status | Color | Hex | Used For |
|--------|-------|-----|----------|
| Success/Active | Green | `#10B981` | Paid, Delivered, Active, Dispensed |
| Warning/Pending | Amber | `#F59E0B` | Pending, Processing, Partially Dispensed |
| Danger/Error | Red | `#EF4444` | Cancelled, Failed, Out of Stock |
| Info | Blue | `#3B82F6` | Booked, Confirmed, Information |

### Typography

| Element | Font | Weight | Size |
|---------|------|--------|------|
| Headings | System Sans-Serif (Inter) | Bold (700) | 24px–36px |
| Subheadings | System Sans-Serif | Semibold (600) | 18px–20px |
| Body Text | System Sans-Serif | Regular (400) | 14px–16px |
| Labels & Captions | System Sans-Serif | Medium (500) | 12px–14px |

### Theme Justification

- **Coral Red** was chosen as the primary color to convey warmth, energy, and care — emotions associated with pet companionship
- **Teal** provides a calming contrast, representing the trust and reliability of veterinary care
- The **white and gray** backgrounds ensure readability and a clean, modern appearance
- The color scheme maintains **WCAG AA contrast ratios** for accessibility compliance

---

## 4.2 Key Features Implementation

> **Note:** This section describes the key features with implementation details. Screenshots should be added from the running application to accompany each feature.

---

### 4.2.1 E-Commerce Module

#### Homepage

The landing page serves as the main entry point for customers, featuring:
- **Hero section** with promotional banner and call-to-action
- **Featured products** carousel displaying popular items
- **Product categories** grid for quick navigation
- **Service highlights** section promoting vet appointment booking
- **Footer** with contact information, quick links, and social media

**Technical Implementation:**
- Route: `GET /` → `HomeController@index`
- View: `resources/views/home.blade.php`
- Data: Featured products queried with eager loading (category, primary image, reviews)

#### Product Listing

A comprehensive product catalog with filtering and search capabilities:
- **Grid layout** displaying product cards with image, name, price, and rating
- **Category sidebar** for filtering by product category
- **Search bar** for keyword-based product search
- **Pagination** for handling large product catalogs
- **Sort options** for organizing results

**Technical Implementation:**
- Route: `GET /products` → `ProductController@index`
- View: `resources/views/products/index.blade.php`
- Features: Full-text search on product name and description, category filtering via slug, pagination (12 per page)

#### Product Detail Page

Detailed product view with complete information:
- **Image gallery** with primary and secondary images
- **Variant selector** for choosing size/weight with dynamic price update
- **Add to Cart** button with quantity selector
- **Product description** with full details
- **Customer reviews** section with star ratings and comments
- **Stock availability** indicator

**Technical Implementation:**
- Route: `GET /products/{product}` → `ProductController@show`
- View: `resources/views/products/show.blade.php`
- Features: Alpine.js for variant selection and price update, stock validation

#### Shopping Cart

A persistent shopping cart for managing selected items:
- **Item list** with product image, name, variant, price, and quantity
- **Quantity adjustment** with +/- buttons
- **Remove item** capability
- **Cart summary** with subtotal calculation
- **Proceed to Checkout** button

**Technical Implementation:**
- Route: `GET /cart` → `CartController@index`
- Routes: `POST /cart/add`, `PUT /cart/{item}`, `DELETE /cart/{item}`
- Database: `cart_items` table linked to user and product variant
- Validation: Stock quantity checked before adding to cart

#### Checkout & Payment

Secure checkout process with Stripe integration:
- **Address selection** from saved addresses or new address entry
- **Order summary** with itemized costs
- **Stripe payment form** with card input (Elements)
- **Order notes** field (optional)
- **Place Order** button triggering payment

**Technical Implementation:**
- Route: `GET /checkout` → `CheckoutController@index`
- Route: `POST /checkout/create-payment-intent` → Creates Stripe PaymentIntent
- Route: `POST /stripe/webhook` → Handles payment confirmation webhook
- Service: `StripePaymentService` manages all Stripe API interactions
- Order number format: `ORD-YYYY-XXXX` (auto-generated)

#### Order Confirmation & Tracking

Post-purchase order management:
- **Order success page** showing order number and summary
- **Order history** with list of all past orders
- **Order detail** page with items, address, payment status
- **Order cancellation** for pending orders only
- **Delivery confirmation** by customer

**Technical Implementation:**
- Routes: Customer order routes under `/my/orders`
- Controller: `OrderController` with index, show, cancel, confirmDelivery methods
- Status flow: Pending → Confirmed → Processing → Shipped → Delivered

---

### 4.2.2 Customer Portal

#### Customer Dashboard

A personalized dashboard providing an overview:
- **Welcome message** with user's name
- **Quick stats** (total orders, active appointments, registered pets)
- **Recent orders** with status
- **Upcoming appointments** with date and vet
- **Quick action buttons** (Shop, Book Appointment, Add Pet)

**Technical Implementation:**
- Route: `GET /my/dashboard` → `DashboardController@index`
- Middleware: `auth`, `verified`, role check for `customer`

#### Pet Management

Complete pet profile CRUD with health tracking:
- **Pet list** displaying all registered pets with photos
- **Add pet form** with species, breed, DOB, gender, weight, color, photo, microchip number
- **Edit pet** capability
- **Delete pet** with confirmation
- **Age auto-calculation** from date of birth
- **Vaccination history** linked from appointments

**Technical Implementation:**
- Route: `/my/pets` → `PetController` (index, create, store, edit, update, destroy)
- Model: `Pet` with owner relationship and age accessor
- File upload: Pet photos stored in `storage/app/public/pets`

#### Address Management

Delivery address management:
- **Address list** with labels (Home, Office, etc.)
- **Add new address** with full form (recipient, phone, address, city, district, postal code)
- **Set default address** for faster checkout
- **Edit/Delete** existing addresses

**Technical Implementation:**
- Route: `/my/addresses` → `AddressController`
- Model: `CustomerAddress` with customer relationship and `is_default` flag

---

### 4.2.3 Appointment Booking System

#### Service Selection (Step 1)

Public-facing service catalog:
- **Service cards** showing name, description, duration, fee, and image
- **Click to select** a service and proceed

**Technical Implementation:**
- Route: `GET /booking/services` → `BookingController@services`
- No authentication required for browsing

#### Veterinarian Selection (Step 2)

Available vets for the selected service:
- **Vet cards** with name, qualifications, specialization, and photo
- **Rating display** from customer reviews
- **Services offered** by each vet

**Technical Implementation:**
- Route: `GET /booking/vets?service={id}` → `BookingController@vets`
- Service: `AppointmentBookingService@getAvailableVetsForService`

#### Date Selection & Confirmation (Steps 3-6)

Interactive booking completion:
- **Calendar view** with available dates highlighted
- **Pet selection** dropdown from customer's registered pets
- **Reason for visit** text field (optional)
- **Booking summary** showing: service, vet, date, pet, queue number, fees
- **Confirm booking** button

**Technical Implementation:**
- Route: `GET /booking/schedule` → `BookingController@schedule` (authenticated)
- Route: `POST /booking/confirm` → `BookingController@confirm`
- AJAX: `/booking/available-dates` for dynamic calendar updates
- Service: `AppointmentBookingService` handles queue number assignment
- Appointment number format: `APT-YYYY-XXXX` (auto-generated)

---

### 4.2.4 Admin Panel (Filament)

#### Admin Dashboard

Overview dashboard with key metrics:
- **Stats widgets** — Total products, orders, customers, appointments
- **Recent orders** table
- **Low stock alerts** for products and medicines
- **Today's appointments** summary

**Technical Implementation:**
- Panel: `AdminPanelProvider` at `/admin`
- Access: `canAccessPanel()` checks for `admin` role
- Widgets: Custom Filament widgets for stats and alerts

#### Product Management

Full CRUD for products with variants and images:
- **Product list** with search, filters, and bulk actions
- **Create/Edit form** with tabs for basic info, variants, images, discounts
- **Variant management** — add/edit/delete variants inline
- **Image upload** with drag-and-drop and primary image selection
- **Stock level badges** (In Stock, Low Stock, Out of Stock)

**Technical Implementation:**
- Resource: `ProductResource` with Filament form builder
- Relation managers: Variants, Images as inline repeaters
- Filters: Category, Brand, Stock status, Active status

#### Order Management

Order processing and status updates:
- **Order list** with customer, amount, status, payment status
- **Order detail** with items, address, payment info
- **Status update** dropdown with validation
- **Filters** by status, payment status, date range

**Technical Implementation:**
- Resource: `OrderResource`
- Custom actions: Update status, mark as shipped

#### User Management

Manage all system users across roles:
- **User list** with role badges and active status
- **Create user** form with role selection
- **Vet-specific fields** (SLVC number, specialization, qualifications) shown conditionally
- **Activate/Deactivate** user accounts

**Technical Implementation:**
- Resource: `UserResource`
- Conditional form fields based on role selection

#### Medicine & Stock Management

Comprehensive medicine and inventory management:
- **Medicine list** with category, dosage form, stock levels
- **Medicine variants** with pack size, pricing, stock quantity
- **Stock entries** — Record new stock purchases with supplier details
- **Stock movements** — View all inventory transactions

**Technical Implementation:**
- Resources: `MedicineResource`, `StockEntryResource`, `StockMovementResource` (view-only)
- Automatic stock updates on order completion and prescription dispensing

---

### 4.2.5 Vet Panel

#### Today's Appointments

Vet-specific appointment view:
- **Appointment list** sorted by queue number
- **Patient info** — customer name, pet details, service type
- **Status badges** — Booked (blue), Consulted (amber), Completed (green)
- **Quick actions** — Start consultation, view details

**Technical Implementation:**
- Panel: `VetPanelProvider` at `/vet`
- Uses `v_todays_appointments` database view for optimized queries

#### Consultation View

During-appointment interface:
- **Patient details** — Pet info, owner, reason for visit
- **Previous history** — Past appointments and prescriptions
- **Add Service** button — Add additional services with fees
- **Write Prescription** button — Create digital prescription
- **Record Vaccination** — Log vaccination with next due date
- **Mark as Consulted** — Update appointment status

**Technical Implementation:**
- Resource: `AppointmentResource` (vet-scoped)
- Custom actions for adding services and creating prescriptions

#### Prescription Writing

Digital prescription creation:
- **Diagnosis** text field
- **Medicine selection** — Search and add medicines from database
- **Dosage instructions** — Per medicine (dosage, frequency, duration, quantity)
- **Special instructions** text area
- **Validity period** — Set expiry date
- **Issue button** — Generates prescription number (RX-YYYY-XXXX) and unique verification token

**Technical Implementation:**
- Resource: `PrescriptionResource`
- Verification token generated using random string for uniqueness
- Prescription number format: `RX-YYYY-XXXX`

---

### 4.2.6 Cashier Panel

#### Pending Payments

Payment collection interface:
- **Appointment list** filtered to show unpaid consultations
- **Patient info** with appointment details
- **Fee breakdown** — Channeling fee + service fees = total

**Technical Implementation:**
- Panel: `CashierPanelProvider` at `/cashier`
- Filtered to show appointments where `payment_status = pending`

#### Payment Collection

Bill summary and payment recording:
- **Itemized bill** showing all fees
- **Total amount** prominently displayed
- **Payment method** selection (Cash / Card POS)
- **Collect Payment** button
- **Prescription issuance** — Mark as issued to customer after payment

**Technical Implementation:**
- Custom Filament action for payment collection
- Updates: `payment_status`, `payment_method`, `paid_at`, `paid_by` fields

---

### 4.2.7 Pharmacy Panel

#### Prescriptions to Dispense

Pharmacy workflow interface:
- **Prescription list** showing issued prescriptions
- **Patient info** — Customer, pet, prescribing vet
- **Medicine items** — List of medicines to dispense
- **Status tracking** — Issued, Partially Dispensed, Dispensed

**Technical Implementation:**
- Panel: `PharmacyPanelProvider` at `/pharmacy`
- Filtered to show prescriptions with status: `issued` or `partially_dispensed`

#### Medicine Dispensing

Individual medicine dispensing:
- **Prescription detail** with diagnosis and all medicine items
- **Dispense button** per medicine item
- **Quantity tracking** — How many dispensed vs. prescribed
- **Auto-status update** — Changes to "Partially Dispensed" or "Dispensed"
- **Stock deduction** — Automatic inventory update

**Technical Implementation:**
- Custom Filament action for dispensing
- Stock movements created with `movement_type = 'dispensing'`
- Prescription status auto-calculated based on dispensed items

---

### 4.2.8 Review System

#### Product Reviews

Customer feedback for purchased products:
- **Star rating** selector (1-5 stars)
- **Review text** input
- **Image upload** for review photos
- **Verified Purchase** badge for reviews from actual orders
- **Edit within 7 days** — Customers can modify recent reviews
- **Average rating display** on product cards and detail pages

**Technical Implementation:**
- Routes: `/my/reviews` → `ReviewController`
- Validation: Customer must have a delivered order containing the product
- Unique constraint: One review per customer per product per order

#### Vet Reviews

Customer feedback for veterinary appointments:
- **Star rating** (1-5 stars)
- **Comment** text
- **Verified Appointment** badge
- **Edit within 7 days**

**Technical Implementation:**
- Routes: `/my/vet-reviews` → `VetReviewController`
- Validation: Customer must have a completed appointment with the vet

---

## 4.3 Database Implementation

### 4.3.1 Migration Strategy

The database was built using Laravel's migration system, allowing version-controlled schema evolution. A total of **34 migration files** were created, implementing:

- **30 database tables** for all application data
- **3 database views** for optimized read operations
- **Indexes** on frequently queried columns for performance
- **Foreign key constraints** ensuring referential integrity
- **Unique constraints** preventing duplicate records

### 4.3.2 Key Design Decisions

| Decision | Rationale |
|----------|-----------|
| **Single users table for all roles** | Simplifies authentication; role differentiation via `role` enum field |
| **Variant-based product pricing** | Supports products with multiple sizes/weights, each with independent pricing |
| **Polymorphic stock movements** | Single table tracks inventory changes for both products and medicines |
| **Unique verification tokens on prescriptions** | Random tokens enable prescription verification without exposing internal IDs |
| **Soft deletes not used** | Referential integrity maintained through `restrict` and `nullOnDelete` foreign keys |
| **Database views for listings** | Pre-joined views optimize common read queries (product listings, vet listings, today's appointments) |

### 4.3.3 Seeding

Database seeders were created to populate the system with initial data:
- Admin user account
- Sample categories and brands
- Service types with default fees
- Medicine categories
- System settings (channeling fee, etc.)

---

## 4.4 Security Implementation

| Security Measure | Implementation |
|------------------|----------------|
| **Password Hashing** | Bcrypt via Laravel's `Hash` facade |
| **CSRF Protection** | `@csrf` directive on all forms; `VerifyCsrfToken` middleware |
| **XSS Prevention** | Blade's `{{ }}` auto-escaping for all output |
| **SQL Injection Prevention** | Eloquent ORM with parameterized queries |
| **Authentication** | Laravel Breeze session-based authentication |
| **Authorization** | Role-based `canAccessPanel()` method on User model |
| **Email Verification** | Required before accessing authenticated features |
| **HTTPS** | Required for production deployment |
| **File Upload Validation** | MIME type and file size validation on all uploads |
| **Payment Security** | Stripe handles all card data (PCI DSS compliance) |

---

## 4.5 Notification System

The system uses two types of notifications:

**Email Notifications:**

| Notification | Trigger | Recipient |
|--------------|---------|-----------|
| Email Verification | After registration | Customer |
| Password Reset | Password reset request | User |
| Contact Form | Customer submits contact form | Admin |

**In-App Notifications (Filament Toast Notifications):**

| Notification | Trigger | Panel |
|--------------|---------|-------|
| Order Status Update | Admin changes order status | Admin Panel |
| Appointment Actions | Vet starts/completes consultation | Vet Panel |
| Payment Collected | Cashier collects payment | Cashier Panel |
| Medicine Dispensed | Pharmacy dispenses prescription | Pharmacy Panel |

**Technical Implementation:**
- Laravel Breeze handles email verification and password reset
- `ContactFormMail` Mailable class in `app/Mail/` for contact form submissions
- Filament `Notification::make()` for in-app toast notifications across all admin panels

---

## 4.6 AI-Powered Pet Health Chatbot

An AI-powered chatbot was integrated into the customer-facing website as a floating chat widget, providing instant pet health assistance.

**Features:**
- Answers common pet health, nutrition, and care questions
- Helps customers identify symptoms and suggests appropriate services
- Recommends professional veterinary consultation for serious concerns
- Stays strictly on topic — only responds to pet-related queries
- Conversation history maintained within session for context-aware responses
- Rate limiting to prevent abuse (per IP address)

**Technical Implementation:**
- `ChatbotService` class in `app/Services/` handles OpenAI API communication
- `ChatbotController` in `app/Http/Controllers/Api/` manages API requests with rate limiting
- `chat-widget` Blade component provides a floating chat button with Alpine.js interactivity
- OpenAI-compatible API with configurable model, API key, and URL via environment variables
- Custom system prompt ensures the chatbot only discusses pet-related topics
