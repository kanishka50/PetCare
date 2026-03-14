# Chapter 05 (Continued): User Manual

## 5.7 User Manual

This user manual provides step-by-step instructions for all five user roles in the PetCare system. Each section includes the steps required to perform key tasks within the system.

---

## Section A: Customer Guide

### A.1 Registration

1. Navigate to the PetCare website homepage.
2. Click the **"Register"** button in the top navigation bar.
3. Fill in the registration form:
   - **Name** — Your full name
   - **Email** — A valid email address
   - **Password** — Minimum 8 characters
   - **Confirm Password** — Re-enter the same password
4. Click **"Register"**.
5. A verification email will be sent to your email address.
6. Open the email and click the **"Verify Email Address"** link.
7. You will be redirected to the PetCare website and your account is now verified.

> **Note:** You must verify your email before you can access all features (checkout, booking, etc.).

---

### A.2 Login

1. Click **"Log In"** in the top navigation bar.
2. Enter your **email** and **password**.
3. Click **"Log In"**.
4. You will be redirected to your **Customer Dashboard** (`/my/dashboard`).

> **Forgot Password?** Click the "Forgot your password?" link on the login page. Enter your email and a password reset link will be sent to you.

---

### A.3 Browse Products

1. Click **"Products"** in the navigation bar, or browse from the homepage.
2. The products page displays all available products with images, names, and prices.
3. **Filter by Category:** Click on a category name in the sidebar or use category links to filter products.
4. **Search:** Use the search bar at the top to search for products by name.
5. **View Product Details:** Click on any product card to see full details including:
   - Product description
   - Available variants (sizes, weights) with prices
   - Product images (click to enlarge)
   - Customer reviews and ratings
   - Stock availability

---

### A.4 Add to Cart

1. Navigate to a product detail page.
2. Select a **variant** (e.g., "5kg bag", "Large") if the product has multiple options.
3. Set the desired **quantity** using the quantity selector.
4. Click the **"Add to Cart"** button.
5. A success notification will appear confirming the item was added.
6. The cart icon in the navigation bar will update to show the number of items.

> **Note:** You must be logged in to add items to the cart.

---

### A.5 Shopping Cart

1. Click the **cart icon** in the navigation bar to view your cart.
2. The cart page displays:
   - Product name and variant
   - Unit price
   - Quantity (adjustable using +/- buttons)
   - Line total
   - Cart subtotal
3. **Update Quantity:** Use the +/- buttons or enter a number directly.
4. **Remove Item:** Click the **remove/delete** button next to the item.
5. **Clear Cart:** Click "Clear Cart" to remove all items.
6. Click **"Proceed to Checkout"** when ready to purchase.

---

### A.6 Checkout & Payment

1. On the checkout page, select or enter a **delivery address**:
   - Choose a saved address from the dropdown, or
   - Click **"Add New Address"** to enter a new one
2. Review the **order summary**:
   - Items and quantities
   - Subtotal
   - Delivery fee (if applicable)
   - Total amount
3. Add any **order notes** (optional).
4. Enter **payment details** in the Stripe payment form:
   - Card number
   - Expiry date
   - CVC
5. Click **"Place Order"**.
6. Wait for payment processing — do not close the page.
7. On success, you will be redirected to the **order confirmation page** showing:
   - Order number (e.g., ORD-2026-0015)
   - Order summary
   - Estimated delivery information
8. You can view your order details anytime from the **Orders** page.

---

### A.7 View Orders

1. Navigate to **My Account > Orders** (`/my/orders`).
2. The orders list shows all your past orders with:
   - Order number
   - Date placed
   - Total amount
   - Order status (Pending, Confirmed, Processing, Shipped, Delivered, Cancelled)
3. Click on an order to view full details:
   - Items ordered with quantities and prices
   - Delivery address
   - Payment status
   - Order status timeline

**Cancel an Order:**
- You can cancel an order only while the status is **"Pending"**.
- Click the **"Cancel Order"** button on the order detail page.
- Confirm the cancellation when prompted.

**Confirm Delivery:**
- When your order is delivered, click **"Confirm Delivery"** to mark it as received.

---

### A.8 Manage Pets

1. Navigate to **My Account > My Pets** (`/my/pets`).
2. Click **"Add Pet"** to register a new pet.
3. Fill in the pet profile form:
   - **Name** — Pet's name
   - **Species** — Dog, Cat, Bird, etc.
   - **Breed** — Specific breed
   - **Date of Birth** — For age calculation
   - **Gender** — Male or Female
   - **Weight** — In kilograms
   - **Color/Markings** — Physical description
   - **Microchip Number** — (Optional)
   - **Photo** — Upload a pet photo (optional)
   - **Special Notes** — Allergies, medical conditions, etc.
4. Click **"Save"**.
5. Your pet will appear in the pets list and will be available for appointment booking.

**Edit a Pet:** Click the edit icon on a pet card to update its information.

**Delete a Pet:** Click the delete icon to remove a pet profile.

---

### A.9 Book an Appointment

The appointment booking follows a step-by-step flow:

**Step 1 — Select Service:**
1. Navigate to **"Book Appointment"** from the navigation bar or homepage.
2. Browse available service types (e.g., General Consultation, Vaccination, Dental Check, etc.).
3. Each service shows: name, description, duration, and fee.
4. Click **"Select"** on the desired service.

**Step 2 — Select Veterinarian:**
1. Available vets for the selected service are displayed.
2. Each vet card shows: name, qualifications, and available services.
3. Click **"Select"** on your preferred vet.

**Step 3 — Select Date:**
1. A calendar view shows available dates based on the vet's schedule.
2. Dates with availability are clickable; unavailable dates are grayed out.
3. Click on an available date.

**Step 4 — Select Pet:**
1. Choose the pet for this appointment from your registered pets.
2. If you haven't added a pet yet, you'll need to add one first.

**Step 5 — Add Details:**
1. Enter a **reason for visit** (optional but recommended).
2. Review all appointment details.

**Step 6 — Confirm & Book:**
1. Review the summary:
   - Service type and fee
   - Veterinarian
   - Date
   - Pet
   - Queue number (auto-assigned)
   - Total fees (channeling fee + service fee)
2. Click **"Confirm Booking"**.
3. You will be redirected to the appointment confirmation page.
4. Your queue number and appointment number (APT-YYYY-XXXX) will be displayed.

---

### A.10 View Appointments

1. Navigate to **My Account > Appointments** (`/my/appointments`).
2. The list shows all your appointments with:
   - Appointment number
   - Date
   - Service type
   - Veterinarian
   - Status (Booked, Consulted, Completed, Cancelled)
3. Click on an appointment for full details including:
   - Queue number
   - Pet information
   - Services provided
   - Fees breakdown
   - Prescription (if issued)

**Cancel an Appointment:**
- You can cancel appointments that are more than **24 hours** away.
- Click **"Cancel Appointment"** on the appointment detail page.

---

### A.11 Manage Addresses

1. Navigate to **My Account > Addresses** (`/my/addresses`).
2. Click **"Add Address"** to add a new delivery address.
3. Fill in: Address Line 1, Address Line 2 (optional), City, Province, Postal Code.
4. Click **"Save"**.
5. You can set a default address for faster checkout.

**Edit/Delete Address:** Use the edit or delete icons on each address card.

---

### A.12 Write Reviews

**Product Review:**
1. Navigate to **My Account > Reviews** (`/my/reviews`).
2. Or navigate to a product page for an item you've purchased.
3. Click **"Write a Review"**.
4. Select a **star rating** (1 to 5 stars).
5. Write your **review text**.
6. Upload a **photo** (optional).
7. Click **"Submit Review"**.

> **Note:** You can only review products from delivered orders. Reviews can be edited within 7 days of submission.

**Vet Review:**
1. Navigate to **My Account > Vet Reviews** (`/my/vet-reviews`).
2. Click **"Write Review"** for a completed appointment.
3. Select a star rating and write your feedback.
4. Submit the review.

---

## Section B: Admin Guide

### B.1 Admin Login

1. Navigate to `/admin/login` in your browser.
2. Enter your admin **email** and **password**.
3. Click **"Sign In"**.
4. You will be taken to the **Admin Dashboard** showing overview widgets:
   - Total products, orders, customers, appointments
   - Recent orders and activities

---

### B.2 Manage Products

**View Products:**
1. In the admin sidebar, click **"Products"**.
2. The products list shows: name, category, brand, status, and variants count.
3. Use the search bar and filters to find specific products.

**Add New Product:**
1. Click **"New Product"** button.
2. Fill in the product form:
   - **Name** — Product name
   - **Category** — Select from existing categories
   - **Brand** — Select from existing brands
   - **Description** — Detailed product description
   - **Status** — Active or Inactive
3. **Add Variants** (in the variants section):
   - Variant name (e.g., "1kg", "5kg", "Small", "Large")
   - SKU (Stock Keeping Unit)
   - Price
   - Cost price (for profit calculation)
   - Stock quantity
   - Reorder level
4. **Upload Images:**
   - Add primary and secondary product images
5. **Add Discount** (optional):
   - Discount percentage
   - Start date and end date
6. Click **"Create"** to save the product.

**Edit/Delete Product:**
- Click the edit icon to modify a product.
- Click the delete icon to remove a product.

---

### B.3 Manage Categories

1. In the admin sidebar, click **"Categories"**.
2. Click **"New Category"** to create a category.
3. Enter:
   - **Name** — Category name
   - **Parent Category** — (Optional) Select a parent for sub-categories
   - **Image** — Category image
4. Click **"Create"**.

> Categories support nesting (parent-child hierarchy) for organized product browsing.

---

### B.4 Manage Brands

1. In the admin sidebar, click **"Brands"**.
2. Click **"New Brand"** to add a brand.
3. Enter the brand name and optional logo.
4. Click **"Create"**.

---

### B.5 Manage Orders

1. In the admin sidebar, click **"Orders"**.
2. The orders list displays: order number, customer, date, total, status.
3. **Filter orders** by status: Pending, Confirmed, Processing, Shipped, Delivered, Cancelled.
4. Click on an order to view full details.
5. **Update Order Status:**
   - Click the status field or edit button.
   - Change the status (e.g., Pending → Confirmed → Processing → Shipped → Delivered).
   - Save the changes.

---

### B.6 Manage Customers

1. In the admin sidebar, click **"Customers"**.
2. View all registered customers with their details.
3. Click on a customer to see: profile, orders, pets, appointments.

---

### B.7 Manage Appointments

1. In the admin sidebar, click **"Appointments"**.
2. View all appointments with: number, customer, vet, date, status.
3. Filter by status, vet, or date.
4. Click on an appointment to see full details including services and prescriptions.

---

### B.8 Manage Service Types

1. In the admin sidebar, click **"Service Types"**.
2. Click **"New Service Type"** to add a service.
3. Enter:
   - **Name** — Service name (e.g., "General Consultation", "Vaccination")
   - **Description** — Service details
   - **Duration** — In minutes (15, 30, 45, 60)
   - **Fee** — Service fee amount
   - **Image/Icon** — Service icon
4. **Assign Vets:** Link vets who provide this service.
5. Click **"Create"**.

---

### B.9 Manage Users

1. In the admin sidebar, click **"Users"**.
2. View all system users across all roles.
3. Click **"New User"** to create a staff user.
4. Enter: Name, Email, Password, and select **Role** (admin, vet, cashier, pharmacy).
5. Click **"Create"**.

> **Important:** Only admin users can create other admin, vet, cashier, or pharmacy accounts.

---

### B.10 Manage Medicines

1. In the admin sidebar, click **"Medicines"**.
2. Click **"New Medicine"** to add a medicine to the system.
3. Enter:
   - **Name** — Medicine name
   - **Generic Name** — Generic/chemical name
   - **Category** — Medicine category
   - **Dosage Form** — Tablet, Capsule, Syrup, etc.
   - **Strength** — e.g., "250mg", "500mg"
   - **Manufacturer** — Manufacturer name
   - **Requires Prescription** — Yes/No
   - **Storage Conditions** — Storage instructions
4. **Add Variants:**
   - Pack size (e.g., "10 tablets", "100ml bottle")
   - Pack price
   - Unit price
   - Stock quantity
5. Click **"Create"**.

---

### B.11 Stock Management

**Record Stock Entry:**
1. In the admin sidebar, click **"Stock Entries"**.
2. Click **"New Stock Entry"** to record a new medicine purchase.
3. Enter:
   - Supplier information
   - Date received
   - Add items: select medicine variant, quantity, unit cost
4. Click **"Create"** — stock quantities are automatically updated.

**View Stock Movements:**
1. Click **"Stock Movements"** in the sidebar.
2. View all stock transactions (purchases, dispensing) with timestamps.

---

### B.12 Manage Product Discounts

Product discounts are managed at the **variant level** when creating or editing products:

1. Navigate to a product and edit a variant.
2. Set **Discount Percentage** (e.g., 10%).
3. Optionally set **Discount Start Date** and **Discount End Date** for time-limited offers.
4. The discounted price is automatically calculated and displayed to customers.

---

### B.13 View Prescriptions

1. Click **"Prescriptions"** in the sidebar.
2. View all prescriptions across the system.
3. Filter by status: Draft, Issued, Partially Dispensed, Dispensed.
4. Click on a prescription to see full details.

---

### B.14 View Contact Messages

1. Click **"Contact Messages"** in the sidebar.
2. View messages submitted via the contact form.
3. Click on a message to read the full content and reply if needed.

---

## Section C: Veterinarian (Vet) Guide

### C.1 Vet Login

1. Navigate to `/vet/login` in your browser.
2. Enter your vet account **email** and **password**.
3. Click **"Sign In"**.
4. You will be taken to the **Vet Panel** showing today's appointments.

---

### C.2 View Today's Appointments

1. The vet dashboard displays today's scheduled appointments.
2. Each appointment card shows:
   - Queue number
   - Customer name
   - Pet name and species
   - Service type
   - Appointment status
3. Appointments are listed in **queue order** (first to last).

---

### C.3 Conduct Consultation

1. Click on an appointment to open the consultation view.
2. Review the patient information:
   - Pet details (name, species, breed, age, weight)
   - Owner details
   - Reason for visit
   - Previous visit history (if any)
3. After examining the patient, update the appointment status to **"Consulted"**.

---

### C.4 Add Services

During or after a consultation, you may add additional services:

1. In the appointment detail view, click **"Add Service"**.
2. Select the service type from the dropdown (e.g., Vaccination, Dental Cleaning).
3. Enter the fee amount.
4. Add any notes about the service.
5. Click **"Save"**.
6. The service will be added to the appointment's bill (visible to the cashier).

> You can add multiple services to a single appointment.

---

### C.5 Write Prescription

1. In the appointment detail view, click **"Write Prescription"** or navigate to create a new prescription.
2. Fill in the prescription form:
   - **Diagnosis** — Description of the condition
   - **Notes/Instructions** — General instructions for the pet owner
   - **Validity Period** — Set the prescription expiry date
3. **Add Medicine Items:**
   - Search and select a medicine from the database
   - Enter **dosage instructions** (e.g., "1 tablet twice daily after meals")
   - Enter **quantity** to dispense
   - Enter **duration** (e.g., "7 days")
   - Click "Add" — you can add multiple medicines
4. Click **"Issue Prescription"**.
5. The prescription will be:
   - Assigned a prescription number (RX-YYYY-XXXX)
   - Given a unique verification token
   - Made available to the pharmacy panel for dispensing
   - Visible to the customer in their appointment details

---

### C.6 Record Vaccination

1. During a consultation, if a vaccination is administered:
2. Navigate to the pet's vaccination records.
3. Enter:
   - Vaccine name
   - Date administered
   - Next due date
   - Batch/lot number (optional)
   - Notes
4. Save the vaccination record.
5. The vaccination will appear in the pet's health history.

---

## Section D: Cashier Guide

### D.1 Cashier Login

1. Navigate to `/cashier/login` in your browser.
2. Enter your cashier account **email** and **password**.
3. Click **"Sign In"**.
4. You will be taken to the **Cashier Panel**.

---

### D.2 View Pending Payments

1. The cashier dashboard displays appointments with **pending payments**.
2. Each entry shows:
   - Appointment number
   - Customer name
   - Pet name
   - Vet name
   - Total fees
   - Payment status (Paid / Unpaid)

---

### D.3 Collect Payment

1. Click on an appointment with pending payment.
2. Review the **Bill Summary**:
   - Channeling fee (standard fee for all appointments)
   - Service fees (each service added by the vet with its fee)
   - Total amount due
3. Select the **payment method**:
   - Cash
   - Card
4. Click **"Collect Payment"**.
5. The payment is recorded with:
   - Payment date and time
   - Payment method
   - Amount collected
6. The appointment payment status changes to **"Paid"**.

---

### D.4 Issue Prescription to Customer

After payment is collected, if the appointment has a prescription:

1. The prescription details will be visible on the payment confirmation screen.
2. Click **"Issue Prescription"** to mark it as issued to the customer.
3. The customer can then take the prescription to the pharmacy for dispensing.

---

## Section E: Pharmacy Guide

### E.1 Pharmacy Login

1. Navigate to `/pharmacy/login` in your browser.
2. Enter your pharmacy account **email** and **password**.
3. Click **"Sign In"**.
4. You will be taken to the **Pharmacy Panel**.

---

### E.2 View Prescriptions to Dispense

1. The pharmacy dashboard displays prescriptions with status **"Issued"**.
2. Each prescription entry shows:
   - Prescription number (RX-YYYY-XXXX)
   - Customer name
   - Pet name
   - Prescribing vet
   - Number of medicine items
   - Status (Issued, Partially Dispensed, Dispensed)

---

### E.3 View Prescription Details

1. Click on a prescription to see full details:
   - **Diagnosis** — What condition the medicine is for
   - **Medicine List** — Each medicine with:
     - Medicine name
     - Dosage instructions
     - Quantity to dispense
     - Dispensing status (Pending / Dispensed)
   - **Validity** — Prescription expiry date
   - **Prescribing Vet** — Who wrote the prescription

---

### E.4 Dispense Medicines

1. Open a prescription from the list.
2. For each medicine item:
   - Verify the medicine and quantity
   - Check stock availability
   - Click **"Dispense"** or mark as dispensed
3. As items are dispensed:
   - If **some items** are dispensed: Status changes to **"Partially Dispensed"**
   - If **all items** are dispensed: Status changes to **"Dispensed"**
4. Stock quantities are automatically deducted from inventory.

> **Important:** Verify the prescription is valid (not expired) before dispensing.

---

### E.5 Check Medicine Stock

1. Navigate to the **Medicines** section in the pharmacy panel.
2. View current stock levels for all medicines.
3. Medicines with low stock (at or below reorder level) are highlighted.
4. Report low stock items to the admin for reordering.

---

### E.6 View Dispensing History

1. Navigate to the dispensing history section.
2. View past dispensing records with:
   - Date dispensed
   - Prescription number
   - Customer name
   - Medicines dispensed
   - Quantities

---

## Section F: Common Features (All Users)

### F.1 Profile Management

All logged-in users can manage their profile:

1. Navigate to **Profile** settings.
2. Update your **name** and **email**.
3. Change your **password**:
   - Enter current password
   - Enter new password
   - Confirm new password
   - Click "Update Password"

---

### F.2 Contact Us

1. Navigate to the **Contact** page from the footer or navigation.
2. Fill in:
   - Your name
   - Email address
   - Subject
   - Message
3. Click **"Send Message"**.
4. The message will be received by the admin team.

---

### F.3 Logout

1. Click your **name/avatar** in the top-right corner.
2. Click **"Log Out"**.
3. You will be redirected to the homepage.

> **Tip:** Always log out when using a shared or public computer.

---

## Appendix: Quick Reference

### URL Reference

| Role | Login URL | Panel URL |
|------|-----------|-----------|
| Customer | `/login` | `/my/dashboard` |
| Admin | `/admin/login` | `/admin` |
| Vet | `/vet/login` | `/vet` |
| Cashier | `/cashier/login` | `/cashier` |
| Pharmacy | `/pharmacy/login` | `/pharmacy` |

### Status Flow Reference

**Order Status Flow:**
```
Pending → Confirmed → Processing → Shipped → Delivered
    └──→ Cancelled (only from Pending)
```

**Appointment Status Flow:**
```
Booked → Consulted → Completed
   └──→ Cancelled (if >24 hours before date)
```

**Prescription Status Flow:**
```
Draft → Issued → Partially Dispensed → Dispensed
```

### Payment Methods

| Context | Methods Available |
|---------|-------------------|
| Online Product Orders | Stripe (Credit/Debit Card) |
| Appointment Fees (at clinic) | Cash, Card |
