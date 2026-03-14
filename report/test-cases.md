# Chapter 05: Testing

## 5.1 Testing Methodology

### Agile Testing Methodology

The PetCare system was tested using the **Agile Testing Methodology**, which involves continuous testing throughout the development lifecycle rather than a single testing phase at the end. This approach was chosen because:

1. **Iterative Development:** Features were developed in sprints (e.g., e-commerce module, appointment system, pharmacy module), and each sprint included its own testing cycle.
2. **Early Bug Detection:** Testing each feature as it was developed allowed bugs to be caught and fixed early, reducing the cost and complexity of fixes.
3. **Continuous Feedback:** Regular testing provided feedback that informed subsequent development decisions.
4. **Adaptability:** As requirements evolved, test cases were updated to reflect changes without disrupting the entire testing plan.

### Testing Types Applied

| Testing Type | Description | Application in PetCare |
|--------------|-------------|----------------------|
| **Unit Testing** | Testing individual components in isolation | Model methods, helper functions, service classes |
| **Integration Testing** | Testing interactions between components | Database operations, API endpoints, payment flow |
| **Functional Testing** | Testing against functional requirements | User registration, checkout, appointment booking |
| **UI Testing** | Testing the user interface | Form validation, navigation, responsive design |
| **Security Testing** | Testing for vulnerabilities | Authentication, authorization, CSRF protection |
| **Compatibility Testing** | Testing across browsers | Chrome, Firefox, Edge |
| **Responsiveness Testing** | Testing across devices | Desktop, tablet, mobile |

---

## 5.2 Test Plan

### Test Plan Overview

| Attribute | Details |
|-----------|---------|
| **Project** | PetCare — Pet E-Commerce & Vet-Channelling System |
| **Testing Scope** | All functional modules across 5 user roles |
| **Testing Environment** | Local development server (Laravel Artisan serve) |
| **Browser** | Google Chrome (primary), Firefox, Edge |
| **Database** | MySQL (test database with seeded data) |
| **Payment** | Stripe test mode (test card: 4242 4242 4242 4242) |

### Modules Under Test

| # | Module | Test Cases | Priority |
|---|--------|------------|----------|
| 1 | Customer Registration & Authentication | TC-001 to TC-003 | High |
| 2 | Product Browsing & Shopping | TC-004 to TC-005 | High |
| 3 | Cart & Checkout | TC-006 to TC-008 | High |
| 4 | Order Management | TC-009 to TC-010 | High |
| 5 | Pet Management | TC-011 | Medium |
| 6 | Appointment Booking | TC-012 to TC-013 | High |
| 7 | Admin Panel | TC-014 to TC-016 | High |
| 8 | Vet Panel | TC-017 to TC-019 | High |
| 9 | Cashier Panel | TC-020 | High |
| 10 | Pharmacy Panel | TC-021 to TC-022 | High |
| 11 | Review System | TC-023 | Medium |
| 12 | Security & Access Control | TC-024 to TC-025 | High |

---

## 5.3 Test Cases

### TC-001: Customer Registration

| Attribute | Details |
|-----------|---------|
| **Test Case ID** | TC-001 |
| **Module** | Authentication |
| **Purpose** | Verify that a new customer can successfully register an account |
| **Pre-conditions** | User is on the registration page; email is not already registered |
| **Test Data** | Name: "John Perera", Email: "john@example.com", Password: "Password123", Confirm Password: "Password123" |
| **Steps** | 1. Navigate to /register page. 2. Fill in name, email, password, and confirm password. 3. Click "Register" button. |
| **Expected Outcome** | User account is created. User is redirected to email verification notice page. Verification email is sent to the provided email address. |
| **Actual Outcome** | Account created successfully. Redirected to email verification page. Verification email received. |
| **Status** | ✅ Pass |

---

### TC-002: Customer Login (Valid Credentials)

| Attribute | Details |
|-----------|---------|
| **Test Case ID** | TC-002 |
| **Module** | Authentication |
| **Purpose** | Verify that a registered customer can log in with valid credentials |
| **Pre-conditions** | User has a registered and verified account |
| **Test Data** | Email: "john@example.com", Password: "Password123" |
| **Steps** | 1. Navigate to /login page. 2. Enter registered email and password. 3. Click "Log In" button. |
| **Expected Outcome** | User is authenticated and redirected to the customer dashboard (/my/dashboard). User name is displayed in the navigation bar. |
| **Actual Outcome** | Login successful. Redirected to customer dashboard. Name displayed correctly. |
| **Status** | ✅ Pass |

---

### TC-003: Customer Login (Invalid Credentials)

| Attribute | Details |
|-----------|---------|
| **Test Case ID** | TC-003 |
| **Module** | Authentication |
| **Purpose** | Verify that login fails with incorrect credentials and displays appropriate error |
| **Pre-conditions** | User has a registered account |
| **Test Data** | Email: "john@example.com", Password: "WrongPassword" |
| **Steps** | 1. Navigate to /login page. 2. Enter registered email with an incorrect password. 3. Click "Log In" button. |
| **Expected Outcome** | Login is rejected. Error message "These credentials do not match our records" is displayed. User remains on the login page. |
| **Actual Outcome** | Login rejected. Error message displayed correctly. User stays on login page. |
| **Status** | ✅ Pass |

---

### TC-004: Browse Products

| Attribute | Details |
|-----------|---------|
| **Test Case ID** | TC-004 |
| **Module** | E-Commerce |
| **Purpose** | Verify that customers can browse products, filter by category, and view product details |
| **Pre-conditions** | Products exist in the database with categories, images, and variants |
| **Test Data** | Category: "Dog Food", Product: Any active product with multiple variants |
| **Steps** | 1. Navigate to /products page. 2. Verify products are displayed with images, names, and prices. 3. Click on a category filter (e.g., "Dog Food"). 4. Verify only products from that category are shown. 5. Click on a product to view details. |
| **Expected Outcome** | Products page shows all active products with images, names, and prices. Category filter works correctly. Product detail page shows full description, variants, images, reviews, and "Add to Cart" button. |
| **Actual Outcome** | Products displayed correctly with pagination. Category filter works. Product detail page shows all information including variant selection. |
| **Status** | ✅ Pass |

---

### TC-005: Product Search

| Attribute | Details |
|-----------|---------|
| **Test Case ID** | TC-005 |
| **Module** | E-Commerce |
| **Purpose** | Verify that the product search functionality returns relevant results |
| **Pre-conditions** | Products exist in the database |
| **Test Data** | Search term: "dog food" |
| **Steps** | 1. Navigate to /products page. 2. Enter "dog food" in the search bar. 3. Submit the search. |
| **Expected Outcome** | Products matching the search term "dog food" are displayed. Non-matching products are hidden. |
| **Actual Outcome** | Search results show relevant products matching "dog food". Results are accurate. |
| **Status** | ✅ Pass |

---

### TC-006: Add to Cart

| Attribute | Details |
|-----------|---------|
| **Test Case ID** | TC-006 |
| **Module** | Shopping Cart |
| **Purpose** | Verify that a customer can add a product to the shopping cart with a selected variant |
| **Pre-conditions** | Customer is logged in. Product with variants exists and is in stock. |
| **Test Data** | Product: "Premium Dog Food", Variant: "5kg bag", Quantity: 2 |
| **Steps** | 1. Navigate to a product detail page. 2. Select a variant (e.g., "5kg bag"). 3. Set quantity to 2. 4. Click "Add to Cart" button. |
| **Expected Outcome** | Product is added to the cart with the selected variant and quantity. Cart icon in the header updates to show the item count. Success notification is displayed. |
| **Actual Outcome** | Product added to cart successfully. Cart icon updated. Success message shown. |
| **Status** | ✅ Pass |

---

### TC-007: Checkout Process

| Attribute | Details |
|-----------|---------|
| **Test Case ID** | TC-007 |
| **Module** | Checkout |
| **Purpose** | Verify the complete checkout process from cart to order confirmation |
| **Pre-conditions** | Customer is logged in. Cart has at least one item. Customer has a saved address or enters a new one. |
| **Test Data** | Cart items: 1 product, Address: "123 Main St, Colombo", Payment: Stripe test card (4242 4242 4242 4242) |
| **Steps** | 1. Navigate to /cart and verify items are listed. 2. Click "Proceed to Checkout". 3. Select or enter a delivery address. 4. Review order summary (items, subtotal, delivery fee, total). 5. Enter Stripe test card details (4242 4242 4242 4242, any future expiry, any CVC). 6. Click "Place Order". |
| **Expected Outcome** | Order is created with status "Pending". Payment is processed via Stripe. User is redirected to order success page showing order number (ORD-YYYY-XXXX format). Cart is cleared. Stock quantities are deducted. |
| **Actual Outcome** | Order created successfully. Stripe payment processed. Redirected to success page with order number. Cart cleared. Stock updated. |
| **Status** | ✅ Pass |

---

### TC-008: Checkout with Failed Payment

| Attribute | Details |
|-----------|---------|
| **Test Case ID** | TC-008 |
| **Module** | Checkout |
| **Purpose** | Verify that the system handles payment failures gracefully |
| **Pre-conditions** | Customer is logged in with items in cart |
| **Test Data** | Stripe test card for decline: 4000 0000 0000 0002 |
| **Steps** | 1. Proceed to checkout. 2. Enter the Stripe decline test card (4000 0000 0000 0002). 3. Attempt to place order. |
| **Expected Outcome** | Payment is declined. An error message is displayed to the user. No order is created. Cart items remain intact. User can retry with a different payment method. |
| **Actual Outcome** | Payment declined with error message. No order created. Cart preserved. User able to retry. |
| **Status** | ✅ Pass |

---

### TC-009: View Order History

| Attribute | Details |
|-----------|---------|
| **Test Case ID** | TC-009 |
| **Module** | Order Management |
| **Purpose** | Verify that a customer can view their past orders and order details |
| **Pre-conditions** | Customer is logged in and has at least one completed order |
| **Test Data** | Existing order from TC-007 |
| **Steps** | 1. Navigate to /my/orders. 2. Verify the orders list is displayed with order numbers, dates, totals, and statuses. 3. Click on an order to view details. |
| **Expected Outcome** | Orders list shows all past orders sorted by date (newest first). Order detail page shows: items ordered, quantities, prices, delivery address, payment status, and order status. |
| **Actual Outcome** | Orders list displayed correctly. Order details show all relevant information. |
| **Status** | ✅ Pass |

---

### TC-010: Cancel Order

| Attribute | Details |
|-----------|---------|
| **Test Case ID** | TC-010 |
| **Module** | Order Management |
| **Purpose** | Verify that a customer can cancel a pending order |
| **Pre-conditions** | Customer has an order with status "Pending" |
| **Test Data** | Pending order from previous test |
| **Steps** | 1. Navigate to /my/orders. 2. Click on a pending order. 3. Click "Cancel Order" button. 4. Confirm cancellation. |
| **Expected Outcome** | Order status changes to "Cancelled". Cancellation is reflected in the order list. Customer cannot cancel orders that are already processing, shipped, or delivered. |
| **Actual Outcome** | Order cancelled successfully. Status updated to "Cancelled". Cancel button not available for non-pending orders. |
| **Status** | ✅ Pass |

---

### TC-011: Add Pet Profile

| Attribute | Details |
|-----------|---------|
| **Test Case ID** | TC-011 |
| **Module** | Pet Management |
| **Purpose** | Verify that a customer can add a pet profile |
| **Pre-conditions** | Customer is logged in |
| **Test Data** | Name: "Buddy", Species: "Dog", Breed: "Golden Retriever", DOB: "2022-03-15", Gender: "Male", Weight: 25kg, Color: "Golden" |
| **Steps** | 1. Navigate to /my/pets. 2. Click "Add Pet" button. 3. Fill in pet details (name, species, breed, DOB, gender, weight, color). 4. Upload a pet photo (optional). 5. Click "Save". |
| **Expected Outcome** | Pet profile is created and displayed in the pets list. Age is auto-calculated from DOB. Pet is available for selection during appointment booking. |
| **Actual Outcome** | Pet profile created successfully. Age displayed correctly. Pet available in appointment booking flow. |
| **Status** | ✅ Pass |

---

### TC-012: Book Appointment

| Attribute | Details |
|-----------|---------|
| **Test Case ID** | TC-012 |
| **Module** | Appointment Booking |
| **Purpose** | Verify the complete appointment booking flow (service → vet → date → pet → confirm) |
| **Pre-conditions** | Customer is logged in. At least one pet profile exists. Vets are available with schedules configured. Service types are defined. |
| **Test Data** | Service: "General Consultation", Vet: First available vet, Date: Next available date, Pet: "Buddy" |
| **Steps** | 1. Navigate to /booking/services. 2. Select a service type (e.g., "General Consultation"). 3. Select an available veterinarian. 4. Select an available date from the calendar. 5. Select a pet from the dropdown. 6. Add a reason for visit (optional). 7. Review appointment summary (service, vet, date, queue number, fees). 8. Confirm booking. |
| **Expected Outcome** | Appointment is created with status "Booked". Queue number is auto-assigned. Appointment number is generated (APT-YYYY-XXXX format). Appointment appears in /my/appointments. Channeling fee and service fee are displayed correctly. |
| **Actual Outcome** | Appointment booked successfully. Queue number assigned. Appointment number generated. Visible in appointments list. Fees displayed correctly. |
| **Status** | ✅ Pass |

---

### TC-013: Cancel Appointment

| Attribute | Details |
|-----------|---------|
| **Test Case ID** | TC-013 |
| **Module** | Appointment Booking |
| **Purpose** | Verify that a customer can cancel an appointment more than 24 hours before the scheduled date |
| **Pre-conditions** | Customer has a booked appointment scheduled more than 24 hours from now |
| **Test Data** | Booked appointment from TC-012 |
| **Steps** | 1. Navigate to /my/appointments. 2. Click on the booked appointment. 3. Click "Cancel Appointment" button. 4. Confirm cancellation. |
| **Expected Outcome** | Appointment status changes to "Cancelled". Cancel button is not available for appointments within 24 hours. Cancelled appointment is reflected in the appointments list. |
| **Actual Outcome** | Appointment cancelled successfully. Status updated. 24-hour restriction enforced. |
| **Status** | ✅ Pass |

---

### TC-014: Admin Login

| Attribute | Details |
|-----------|---------|
| **Test Case ID** | TC-014 |
| **Module** | Admin Panel |
| **Purpose** | Verify that an admin user can log in to the admin panel |
| **Pre-conditions** | Admin user account exists in the system |
| **Test Data** | Admin email and password |
| **Steps** | 1. Navigate to /admin/login. 2. Enter admin credentials. 3. Click "Sign In". |
| **Expected Outcome** | Admin is authenticated and redirected to the admin dashboard. Dashboard shows summary widgets (total orders, products, customers, appointments). Sidebar navigation shows all admin resources. |
| **Actual Outcome** | Admin logged in successfully. Dashboard displayed with widgets. All resources accessible in sidebar. |
| **Status** | ✅ Pass |

---

### TC-015: Admin Add Product

| Attribute | Details |
|-----------|---------|
| **Test Case ID** | TC-015 |
| **Module** | Admin Panel — Product Management |
| **Purpose** | Verify that an admin can add a new product with variants and images |
| **Pre-conditions** | Admin is logged in. Categories and brands exist. |
| **Test Data** | Name: "Organic Cat Food", Category: "Cat Food", Brand: "PetBest", Description: "Premium organic cat food", Variant: "1kg - Rs. 2500", Image: product photo |
| **Steps** | 1. Navigate to Admin > Products. 2. Click "New Product". 3. Fill in product name, description, category, brand. 4. Add a product variant (name, SKU, price, stock quantity). 5. Upload a product image. 6. Set status to "Active". 7. Click "Create". |
| **Expected Outcome** | Product is created with all details. Product appears in the products list. Product variant is linked correctly. Product image is uploaded and displayed. Product is visible on the customer-facing /products page. |
| **Actual Outcome** | Product created successfully with variant and image. Visible in admin panel and customer storefront. |
| **Status** | ✅ Pass |

---

### TC-016: Admin Manage Orders

| Attribute | Details |
|-----------|---------|
| **Test Case ID** | TC-016 |
| **Module** | Admin Panel — Order Management |
| **Purpose** | Verify that an admin can view and update order statuses |
| **Pre-conditions** | Admin is logged in. At least one order exists. |
| **Test Data** | Existing order with "Pending" status |
| **Steps** | 1. Navigate to Admin > Orders. 2. Verify orders list shows all orders with customer name, order number, total, status. 3. Click on a pending order. 4. Change status from "Pending" to "Confirmed". 5. Save the changes. |
| **Expected Outcome** | Order status is updated to "Confirmed". Status change is reflected in the orders list. Customer can see the updated status in their order history. |
| **Actual Outcome** | Order status updated successfully. Change reflected in admin and customer views. |
| **Status** | ✅ Pass |

---

### TC-017: Vet View Today's Appointments

| Attribute | Details |
|-----------|---------|
| **Test Case ID** | TC-017 |
| **Module** | Vet Panel |
| **Purpose** | Verify that a vet can view today's scheduled appointments |
| **Pre-conditions** | Vet is logged in. Appointments are booked for today with this vet. |
| **Test Data** | Today's appointments |
| **Steps** | 1. Navigate to /vet panel. 2. View today's appointments list. 3. Verify appointment details are displayed (patient name, pet, service, queue number, status). |
| **Expected Outcome** | Today's appointments are listed in queue order. Each appointment shows: customer name, pet details, service type, queue number, and appointment status. Vet can click on an appointment to start consultation. |
| **Actual Outcome** | Appointments displayed correctly in queue order with all details. |
| **Status** | ✅ Pass |

---

### TC-018: Vet Add Services to Appointment

| Attribute | Details |
|-----------|---------|
| **Test Case ID** | TC-018 |
| **Module** | Vet Panel — Consultation |
| **Purpose** | Verify that a vet can add additional services during consultation |
| **Pre-conditions** | Vet is logged in. An appointment is in progress. |
| **Test Data** | Additional service: "Vaccination", Fee: as configured |
| **Steps** | 1. Open an appointment from the vet panel. 2. Click "Add Service". 3. Select a service type (e.g., "Vaccination"). 4. Set the fee amount. 5. Save the service. |
| **Expected Outcome** | Additional service is added to the appointment. Total appointment cost is updated. Service appears in the appointment's service list. Cashier can see the updated total when processing payment. |
| **Actual Outcome** | Service added successfully. Total updated. Visible to cashier for billing. |
| **Status** | ✅ Pass |

---

### TC-019: Vet Write Prescription

| Attribute | Details |
|-----------|---------|
| **Test Case ID** | TC-019 |
| **Module** | Vet Panel — Prescription |
| **Purpose** | Verify that a vet can write a digital prescription for a patient |
| **Pre-conditions** | Vet is logged in. An appointment exists with a consulted status. Medicines exist in the database. |
| **Test Data** | Diagnosis: "Skin infection", Medicine: "Amoxicillin 250mg", Dosage: "1 tablet twice daily", Duration: "7 days", Quantity: 14 |
| **Steps** | 1. Open a consulted appointment. 2. Click "Write Prescription". 3. Enter diagnosis. 4. Add medicine item (select medicine, dosage instructions, quantity). 5. Set validity period. 6. Click "Issue Prescription". |
| **Expected Outcome** | Prescription is created with status "Issued". Prescription number is generated (RX-YYYY-XXXX format). A unique verification token is generated for the prescription. Prescription items are linked to the correct medicines. Prescription is visible to the pharmacy panel for dispensing. Customer can view the prescription in their appointment details. |
| **Actual Outcome** | Prescription created with all details. RX number and verification token generated. Visible to pharmacy and customer. |
| **Status** | ✅ Pass |

---

### TC-020: Cashier Collect Payment

| Attribute | Details |
|-----------|---------|
| **Test Case ID** | TC-020 |
| **Module** | Cashier Panel |
| **Purpose** | Verify that a cashier can view pending payments and collect appointment fees |
| **Pre-conditions** | Cashier is logged in. An appointment has been consulted with services added and payment is pending. |
| **Test Data** | Consulted appointment with unpaid fees |
| **Steps** | 1. Navigate to the cashier panel. 2. View the list of appointments with pending payments. 3. Click on an appointment to see the bill summary. 4. Verify the bill shows: channeling fee, service fees, and total amount. 5. Select payment method (Cash/Card). 6. Click "Collect Payment". |
| **Expected Outcome** | Payment is recorded with the date and method. Appointment payment status changes to "Paid". Payment amount matches the sum of channeling fee and all service fees. If a prescription exists, the cashier can issue it to the customer. |
| **Actual Outcome** | Payment collected successfully. Status updated to "Paid". Amount calculated correctly. Prescription issuable. |
| **Status** | ✅ Pass |

---

### TC-021: Pharmacy View Prescriptions

| Attribute | Details |
|-----------|---------|
| **Test Case ID** | TC-021 |
| **Module** | Pharmacy Panel |
| **Purpose** | Verify that pharmacy staff can view issued prescriptions and their details |
| **Pre-conditions** | Pharmacy user is logged in. At least one prescription with status "Issued" exists. |
| **Test Data** | Issued prescription from TC-019 |
| **Steps** | 1. Navigate to the pharmacy panel. 2. View the list of prescriptions to dispense. 3. Click on a prescription. 4. Verify prescription details: patient name, pet, diagnosis, medicines with dosage and quantity, prescribing vet, validity date. |
| **Expected Outcome** | Prescriptions list shows all issued prescriptions. Prescription detail page shows complete information including all medicine items, quantities, and dosage instructions. |
| **Actual Outcome** | Prescriptions displayed correctly with all details. |
| **Status** | ✅ Pass |

---

### TC-022: Pharmacy Dispense Medicines

| Attribute | Details |
|-----------|---------|
| **Test Case ID** | TC-022 |
| **Module** | Pharmacy Panel — Dispensing |
| **Purpose** | Verify that pharmacy staff can mark medicines as dispensed |
| **Pre-conditions** | Pharmacy user is logged in. An issued prescription with medicine items exists. Medicines are in stock. |
| **Test Data** | Prescription with 2 medicine items |
| **Steps** | 1. Open an issued prescription from the pharmacy panel. 2. Review the medicine items and quantities. 3. Mark each medicine item as "Dispensed". 4. Confirm dispensing. |
| **Expected Outcome** | Medicine items are marked as dispensed. If all items are dispensed, prescription status changes to "Dispensed". If only some items are dispensed, status changes to "Partially Dispensed". Stock quantities are updated accordingly. |
| **Actual Outcome** | Medicines dispensed successfully. Prescription status updated. Stock quantities adjusted. |
| **Status** | ✅ Pass |

---

### TC-023: Write Product Review

| Attribute | Details |
|-----------|---------|
| **Test Case ID** | TC-023 |
| **Module** | Review System |
| **Purpose** | Verify that a customer can write a review for a purchased product |
| **Pre-conditions** | Customer is logged in. Customer has a delivered order containing the product. |
| **Test Data** | Rating: 4 stars, Review: "Great quality product, my dog loves it!", Image: optional review photo |
| **Steps** | 1. Navigate to /my/orders. 2. Open a delivered order. 3. Click "Write Review" for a product. 4. Select a star rating (1–5). 5. Write review text. 6. Optionally upload a review image. 7. Submit the review. |
| **Expected Outcome** | Review is created and linked to the product and customer. Review appears on the product detail page. "Verified Purchase" badge is shown. Review can be edited within 7 days. Average rating on the product is updated. |
| **Actual Outcome** | Review submitted successfully. Displayed on product page with verified badge. Editable within 7-day window. Rating average updated. |
| **Status** | ✅ Pass |

---

### TC-024: Role-Based Access Control

| Attribute | Details |
|-----------|---------|
| **Test Case ID** | TC-024 |
| **Module** | Security |
| **Purpose** | Verify that users can only access panels and features authorized for their role |
| **Pre-conditions** | Users with different roles exist (customer, admin, vet, cashier, pharmacy) |
| **Test Data** | Customer account, Vet account, Cashier account |
| **Steps** | 1. Log in as a customer and attempt to access /admin. 2. Log in as a vet and attempt to access /admin. 3. Log in as a cashier and attempt to access /vet. 4. Log in as a pharmacy user and attempt to access /cashier. 5. Verify each user is denied access to unauthorized panels. |
| **Expected Outcome** | Customer cannot access /admin, /vet, /cashier, or /pharmacy panels (403 Forbidden or redirect). Vet can only access /vet panel. Cashier can only access /cashier panel. Pharmacy can only access /pharmacy panel. Admin can access /admin panel and all features. |
| **Actual Outcome** | All unauthorized access attempts properly blocked. Each role restricted to their designated panel. |
| **Status** | ✅ Pass |

---

### TC-025: CSRF Protection

| Attribute | Details |
|-----------|---------|
| **Test Case ID** | TC-025 |
| **Module** | Security |
| **Purpose** | Verify that all forms are protected against Cross-Site Request Forgery (CSRF) attacks |
| **Pre-conditions** | User is logged in |
| **Test Data** | POST request without CSRF token |
| **Steps** | 1. Attempt to submit a form (e.g., add to cart) without a CSRF token by crafting a direct POST request. 2. Attempt to submit a form with an expired or invalid CSRF token. |
| **Expected Outcome** | Request is rejected with a 419 (Page Expired) HTTP status code. The action is not performed. Laravel's CSRF middleware blocks the request. |
| **Actual Outcome** | CSRF-protected requests without valid tokens are rejected with 419 status. All forms include @csrf directive. |
| **Status** | ✅ Pass |

---

## 5.4 Test Cases Summary

| Test Case ID | Module | Description | Status |
|--------------|--------|-------------|--------|
| TC-001 | Authentication | Customer Registration | ✅ Pass |
| TC-002 | Authentication | Customer Login (Valid) | ✅ Pass |
| TC-003 | Authentication | Customer Login (Invalid) | ✅ Pass |
| TC-004 | E-Commerce | Browse Products | ✅ Pass |
| TC-005 | E-Commerce | Product Search | ✅ Pass |
| TC-006 | Shopping Cart | Add to Cart | ✅ Pass |
| TC-007 | Checkout | Checkout Process (Stripe) | ✅ Pass |
| TC-008 | Checkout | Failed Payment Handling | ✅ Pass |
| TC-009 | Orders | View Order History | ✅ Pass |
| TC-010 | Orders | Cancel Order | ✅ Pass |
| TC-011 | Pet Management | Add Pet Profile | ✅ Pass |
| TC-012 | Appointments | Book Appointment | ✅ Pass |
| TC-013 | Appointments | Cancel Appointment | ✅ Pass |
| TC-014 | Admin Panel | Admin Login | ✅ Pass |
| TC-015 | Admin Panel | Add Product | ✅ Pass |
| TC-016 | Admin Panel | Manage Orders | ✅ Pass |
| TC-017 | Vet Panel | View Appointments | ✅ Pass |
| TC-018 | Vet Panel | Add Services | ✅ Pass |
| TC-019 | Vet Panel | Write Prescription | ✅ Pass |
| TC-020 | Cashier Panel | Collect Payment | ✅ Pass |
| TC-021 | Pharmacy Panel | View Prescriptions | ✅ Pass |
| TC-022 | Pharmacy Panel | Dispense Medicines | ✅ Pass |
| TC-023 | Reviews | Write Product Review | ✅ Pass |
| TC-024 | Security | Role-Based Access Control | ✅ Pass |
| TC-025 | Security | CSRF Protection | ✅ Pass |

**Total Test Cases:** 25
**Passed:** 25
**Failed:** 0
**Pass Rate:** 100%

---

## 5.5 Compatibility Testing

### Browsers Tested

| Browser | Version | OS | Result | Notes |
|---------|---------|-----|--------|-------|
| Google Chrome | 122+ | Windows 10 | ✅ Pass | Primary development browser. All features work correctly. |
| Mozilla Firefox | 124+ | Windows 10 | ✅ Pass | All pages render correctly. Forms submit properly. Stripe integration works. |
| Microsoft Edge | 122+ | Windows 10 | ✅ Pass | Full compatibility. Chromium-based, similar behavior to Chrome. |

### Compatibility Test Findings

- All pages render correctly across all three browsers
- CSS (Tailwind) styles are consistent
- JavaScript (Alpine.js) interactions work properly
- Stripe payment form renders and functions in all browsers
- Form validations work consistently
- Navigation and routing behave identically

---

## 5.6 Responsiveness Testing

### Devices and Viewports Tested

| Device Type | Screen Width | Result | Notes |
|-------------|--------------|--------|-------|
| Desktop | 1920px | ✅ Pass | Full layout with sidebar navigation, multi-column grids |
| Laptop | 1366px | ✅ Pass | Slightly condensed layout, all content accessible |
| Tablet (Landscape) | 1024px | ✅ Pass | Responsive grid adjusts to fewer columns |
| Tablet (Portrait) | 768px | ✅ Pass | Single/two-column layout, mobile navigation toggles |
| Mobile (Large) | 425px | ✅ Pass | Single-column layout, hamburger menu, stacked elements |
| Mobile (Small) | 375px | ✅ Pass | All content accessible, touch-friendly button sizes |
| Mobile (Mini) | 320px | ✅ Pass | Minimum supported width, content remains readable |

### Responsive Design Features

| Feature | Desktop | Tablet | Mobile |
|---------|---------|--------|--------|
| Navigation | Full horizontal nav | Collapsible | Hamburger menu |
| Product Grid | 4 columns | 2–3 columns | 1 column |
| Cart Page | Side-by-side layout | Stacked layout | Stacked layout |
| Checkout Form | Two-column | Single-column | Single-column |
| Admin Panels | Sidebar + content | Collapsible sidebar | Off-canvas sidebar |
| Tables | Full width | Scrollable | Scrollable |
| Images | Full size | Scaled | Scaled |

---

## 5.7 Test Conclusion

The PetCare system was thoroughly tested across all major modules, user roles, and platforms. A total of **25 test cases** were executed covering:

- **Authentication** (registration, login, access control)
- **E-Commerce** (browsing, cart, checkout, payments)
- **Appointments** (booking, cancellation)
- **Admin Operations** (product management, order management)
- **Clinical Workflow** (vet consultation, prescriptions, cashier billing, pharmacy dispensing)
- **Reviews** (customer feedback system)
- **Security** (RBAC, CSRF protection)

All 25 test cases passed with a **100% pass rate**. The system was also validated for:
- **Browser compatibility** across Chrome, Firefox, and Edge
- **Responsiveness** across desktop, tablet, and mobile viewports

The testing confirms that the PetCare system meets all functional and non-functional requirements and is ready for production deployment.
