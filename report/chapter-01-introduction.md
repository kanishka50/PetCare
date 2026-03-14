# Chapter 01: Introduction

## 1.1 Introduction

**PetCare** is a comprehensive web-based platform designed to digitize and streamline the operations of a pet shop with an integrated veterinary clinic. The system combines an online e-commerce storefront for pet products with a veterinary appointment booking system, digital prescription management, and pharmacy dispensing workflow — all within a single unified platform.

Pet ownership in Sri Lanka has experienced significant growth in recent years, driven by increased awareness of pet companionship benefits and rising disposable incomes. However, pet owners continue to face challenges such as fragmented online platforms for purchasing pet products, lack of centralized veterinary appointment systems, and the absence of digital health records for their pets.

PetCare addresses these challenges by providing a one-stop solution where pet owners can purchase products online, book veterinary appointments, manage their pets' health profiles, and receive digital prescriptions — all from a single platform.

The system serves five distinct user roles:

| Role | Description |
|------|-------------|
| **Customer** | Pet owners who purchase products and book veterinary appointments |
| **Admin** | Shop owner/manager with full system access and control |
| **Veterinarian** | Licensed vets who conduct consultations and write prescriptions |
| **Cashier** | Staff responsible for appointment billing and payment collection |
| **Pharmacy** | Staff responsible for dispensing medicines from prescriptions |

The platform is built using modern web technologies — **Laravel 12.x** for the backend, **Filament PHP v3.3** for role-based admin panels, and **Blade templates with Tailwind CSS** for the customer-facing frontend — ensuring a robust, scalable, and maintainable system.

---

## 1.2 Problem Statement

Despite the growing pet care industry in Sri Lanka, most pet shops and veterinary clinics continue to rely on manual, paper-based processes that are inefficient and error-prone. The key problems identified are:

### 1.2.1 Fragmented Product Purchasing

Pet owners must physically visit pet shops to browse and purchase products. There is limited availability of dedicated online pet product platforms in Sri Lanka, forcing customers to visit multiple stores to find specific items such as specialized food, medicines, or accessories.

### 1.2.2 Inefficient Appointment Booking

Veterinary appointment booking is typically done via phone calls or walk-ins, leading to:
- Long waiting times without knowing queue position
- No visibility of vet availability or schedules
- Difficulty in tracking appointment history
- Missed appointments with no automated reminders

### 1.2.3 Paper-Based Prescription Management

Prescriptions are handwritten on paper, which creates several problems:
- Illegible handwriting leading to dispensing errors
- Lost or damaged prescriptions requiring re-visits to the vet
- No centralized record of medications prescribed to a pet
- Difficulty in tracking prescription status (issued, dispensed, partially dispensed)

### 1.2.4 Lack of Pet Health Records

Pet owners have no centralized system to maintain their pets' health records, including:
- Vaccination history and upcoming vaccination schedules
- Past medical consultations and diagnoses
- Medication history

### 1.2.5 Manual Billing and Inventory

Pet shop and clinic operations suffer from:
- Manual stock counting leading to inventory inaccuracies
- No automated low-stock alerts
- Manual billing calculations prone to human error
- No centralized financial reporting

---

## 1.3 Literature Review

### 1.3.1 Existing Pet E-Commerce Platforms

Several international platforms have established successful models for online pet product sales:

**PetSmart (petsmart.com):** One of the largest pet retail chains in North America, PetSmart offers a comprehensive online store with product categories including food, toys, health supplies, and grooming products. Their platform features product reviews, subscription-based delivery, and in-store pickup options. However, PetSmart does not integrate veterinary services directly into their e-commerce platform.

**Chewy (chewy.com):** A leading online-only pet product retailer, Chewy provides an extensive product catalog with features such as auto-ship subscriptions, personalized pet profiles, and 24/7 customer support. Chewy also offers telehealth veterinary consultations through "Connect with a Vet," though this is a separate service from their e-commerce platform.

**Pet Circle (petcircle.com.au):** An Australian online pet retailer offering a wide range of products with subscription delivery, vet diet products, and a content hub with pet care advice. Like others, veterinary services are not integrated into the platform.

### 1.3.2 Existing Veterinary Management Systems

**eVetPractice:** A cloud-based veterinary practice management system that handles appointments, medical records, billing, and inventory. However, it does not include an e-commerce component for product sales.

**VetPort:** A comprehensive veterinary hospital management software offering appointment scheduling, electronic medical records, billing, and inventory management. It focuses purely on clinic operations without retail integration.

**Pawsquad:** A UK-based platform offering video-call veterinary consultations, providing convenience for pet owners. However, it lacks product sales, physical appointment booking, and prescription management features.

### 1.3.3 Technologies Used in Similar Systems

| Technology | Usage | Examples |
|------------|-------|---------|
| Laravel (PHP) | Backend web framework | Many e-commerce and management systems |
| React / Vue.js | Frontend SPA frameworks | Chewy, modern web apps |
| MySQL / PostgreSQL | Relational databases | Most CRUD-based applications |
| Stripe / PayPal | Payment processing | E-commerce platforms globally |
| Filament PHP | Admin panel builder | Modern Laravel admin systems |

### 1.3.4 Gap Analysis

| Feature | PetSmart | Chewy | eVetPractice | VetPort | **PetCare** |
|---------|----------|-------|--------------|---------|-------------|
| Online Product Sales | ✅ | ✅ | ❌ | ❌ | ✅ |
| Product Reviews | ✅ | ✅ | ❌ | ❌ | ✅ |
| Vet Appointment Booking | ❌ | ❌ | ✅ | ✅ | ✅ |
| Queue-Based Scheduling | ❌ | ❌ | ❌ | ❌ | ✅ |
| Digital Prescriptions | ❌ | ❌ | ✅ | ✅ | ✅ |
| Unique Prescription Verification Tokens | ❌ | ❌ | ❌ | ❌ | ✅ |
| Pharmacy Dispensing Workflow | ❌ | ❌ | Partial | ✅ | ✅ |
| Pet Health Profiles | ❌ | ✅ | ✅ | ✅ | ✅ |
| Vaccination Tracking | ❌ | ❌ | ✅ | ✅ | ✅ |
| Role-Based Admin Panels | ❌ | ❌ | ✅ | ✅ | ✅ |
| Integrated E-Commerce + Clinic | ❌ | ❌ | ❌ | ❌ | ✅ |
| Sri Lankan Market Focus | ❌ | ❌ | ❌ | ❌ | ✅ |

**Key Gap Identified:** No existing system provides a fully integrated platform combining online pet product sales, veterinary appointment booking with a queue system, digital prescription management with unique verification tokens, and pharmacy dispensing — all within a single application. PetCare fills this gap by providing an all-in-one solution tailored for the Sri Lankan market.

---

## 1.4 Proposed Solution

PetCare is proposed as an integrated web-based platform that bridges the gap between pet product e-commerce and veterinary clinic management. The solution addresses all identified problems through the following approach:

### 1.4.1 Integrated E-Commerce Platform

A full-featured online store where customers can browse pet products by category, view product details with multiple images and variants, add items to a shopping cart, and complete purchases through secure Stripe payment processing. The platform includes product reviews, wishlists, and order tracking.

### 1.4.2 Sequential Queue Appointment System

A unique appointment booking system that uses a sequential queue approach rather than traditional time-slot booking. Customers select a service, choose a vet, pick an available date, and receive an auto-assigned queue number. This eliminates scheduling conflicts and simplifies the booking process for both customers and clinic staff.

### 1.4.3 Digital Prescription & Pharmacy Workflow

Veterinarians create digital prescriptions during consultations, which are assigned unique verification tokens and prescription numbers for secure identification. The prescription flows through a defined workflow: **Draft → Issued → Partially Dispensed → Dispensed**. Pharmacy staff can view, verify, and dispense medicines from prescriptions, with automatic stock deductions.

### 1.4.4 Pet Health Profile Management

Customers maintain digital profiles for each of their pets, including species, breed, weight, photos, and medical history. Vaccination records are tracked with upcoming due dates, and all appointment/consultation history is linked to the pet's profile.

### 1.4.5 Role-Based Access Control

Five distinct user roles (Customer, Admin, Vet, Cashier, Pharmacy) each have dedicated interfaces and permissions, ensuring data security and workflow efficiency. Each role accesses only the features relevant to their responsibilities.

---

## 1.5 Project Aim

To design and develop a comprehensive, integrated web-based platform that combines pet product e-commerce functionality with veterinary clinic management — including appointment booking, digital prescription handling, and pharmacy dispensing — to provide a seamless experience for pet owners, veterinarians, and clinic staff.

---

## 1.6 Project Objectives

1. Develop a user-friendly e-commerce platform for browsing, purchasing, and reviewing pet products with secure online payment processing via Stripe.

2. Implement a sequential queue-based veterinary appointment booking system that allows customers to select services, choose veterinarians, and receive auto-assigned queue positions.

3. Create a digital prescription management system enabling veterinarians to write prescriptions with unique verification tokens, supporting the full lifecycle from creation to dispensing.

4. Build a pharmacy dispensing module that allows pharmacy staff to view prescriptions, track medicine stock, and manage the dispensing workflow with automatic inventory updates.

5. Develop a pet health profile system where customers can register their pets, track vaccination schedules, and maintain comprehensive medical history records.

6. Implement role-based admin panels using Filament PHP for Admin, Vet, Cashier, and Pharmacy roles, each with appropriate access controls and purpose-built interfaces.

7. Create a review and rating system for both products and veterinarians, enabling customers to provide feedback based on verified purchases and completed appointments.

8. Ensure the system is responsive, secure, and deployable on standard shared hosting infrastructure suitable for small to medium businesses.

---

## 1.7 Functional and Non-Functional Requirements

### 1.7.1 Functional Requirements

| ID | Requirement | Module |
|----|-------------|--------|
| FR-01 | Users shall be able to register as customers with email verification | Authentication |
| FR-02 | Users shall be able to log in with email and password | Authentication |
| FR-03 | Users shall be able to reset their password via email | Authentication |
| FR-04 | Customers shall be able to browse products by category and search | E-Commerce |
| FR-05 | Customers shall be able to view product details with variants, images, and reviews | E-Commerce |
| FR-06 | Customers shall be able to add products to a shopping cart | E-Commerce |
| FR-07 | Customers shall be able to complete checkout with Stripe payment | E-Commerce |
| FR-08 | Customers shall be able to view order history and track orders | E-Commerce |
| FR-09 | Customers shall be able to cancel pending orders | E-Commerce |
| FR-10 | Customers shall be able to register pet profiles with health information | Pet Management |
| FR-11 | Customers shall be able to book veterinary appointments with service and vet selection | Appointments |
| FR-12 | The system shall auto-assign queue numbers for appointments | Appointments |
| FR-13 | Customers shall be able to cancel appointments more than 24 hours before the scheduled date | Appointments |
| FR-14 | Veterinarians shall be able to view and manage their scheduled appointments | Vet Panel |
| FR-15 | Veterinarians shall be able to add services during consultations | Vet Panel |
| FR-16 | Veterinarians shall be able to write digital prescriptions with medicine items | Vet Panel |
| FR-17 | Veterinarians shall be able to record pet vaccinations | Vet Panel |
| FR-18 | Cashiers shall be able to view pending appointment payments | Cashier Panel |
| FR-19 | Cashiers shall be able to collect payments and mark appointments as paid | Cashier Panel |
| FR-20 | Pharmacy staff shall be able to view issued prescriptions and dispense medicines | Pharmacy Panel |
| FR-21 | The system shall automatically update stock quantities when medicines are dispensed | Pharmacy Panel |
| FR-22 | Admin shall be able to manage products, categories, brands, and inventory | Admin Panel |
| FR-23 | Admin shall be able to manage orders and update order statuses | Admin Panel |
| FR-24 | Admin shall be able to manage users, service types, and system settings | Admin Panel |
| FR-25 | Admin shall be able to manage medicines, stock entries, and view stock movements | Admin Panel |
| FR-26 | Customers shall be able to write reviews for products and veterinarians | Reviews |
| FR-27 | Customers shall be able to manage delivery addresses | Customer Portal |
| FR-28 | The system shall support email verification for customer registration and contact form submissions | Notifications |

### 1.7.2 Non-Functional Requirements

| ID | Requirement | Category |
|----|-------------|----------|
| NFR-01 | Pages shall load within 3 seconds on standard broadband connections | Performance |
| NFR-02 | The system shall support at least 100 concurrent users without degradation | Performance |
| NFR-03 | All passwords shall be hashed using bcrypt encryption | Security |
| NFR-04 | All payment data shall be handled by Stripe (PCI DSS compliant) | Security |
| NFR-05 | CSRF protection shall be enabled on all forms | Security |
| NFR-06 | HTTPS shall be enforced for all pages | Security |
| NFR-07 | Role-based access control shall prevent unauthorized panel access | Security |
| NFR-08 | The UI shall be intuitive and require minimal training for all user roles | Usability |
| NFR-09 | The system shall be fully responsive across desktop, tablet, and mobile devices | Usability |
| NFR-10 | The system shall support modern browsers (Chrome, Firefox, Edge) | Compatibility |
| NFR-11 | The system architecture shall allow for future feature additions without major refactoring | Scalability |
| NFR-12 | The system shall be deployable on standard shared hosting (PHP 8.2+, MySQL) | Deployability |
| NFR-13 | The system shall maintain 99% uptime during normal operation | Reliability |
| NFR-14 | All data shall be backed up regularly to prevent loss | Reliability |

---

## 1.8 Software Development Methodology

### Agile Methodology

The PetCare system was developed using the **Agile Software Development Methodology**, which emphasizes iterative development, continuous feedback, and adaptability to change.

### Why Agile?

| Reason | Explanation |
|--------|-------------|
| **Iterative Delivery** | The system's modules (e-commerce, appointments, prescriptions) could be developed and tested independently in sprints |
| **Flexibility** | Requirements evolved during development (e.g., adding vaccination tracking, review system), and Agile accommodated these changes without disrupting the project |
| **Continuous Testing** | Each module was tested as it was developed, catching bugs early and reducing overall development risk |
| **Working Software** | At the end of each sprint, a functional increment of the system was available for review and feedback |
| **Single Developer** | Agile's lightweight process is well-suited for small teams or individual developers, without the overhead of heavy documentation-driven methodologies |

### Sprint Structure

The project was divided into the following sprints:

| Sprint | Duration | Focus |
|--------|----------|-------|
| Sprint 1 | 2 weeks | Project setup, authentication, database design |
| Sprint 2 | 2 weeks | Product management, categories, brands |
| Sprint 3 | 2 weeks | Shopping cart, checkout, Stripe integration |
| Sprint 4 | 2 weeks | Appointment booking, vet schedules, queue system |
| Sprint 5 | 2 weeks | Prescription system, pharmacy module |
| Sprint 6 | 2 weeks | Admin panels (Filament), role-based access |
| Sprint 7 | 2 weeks | Pet profiles, reviews, customer portal |
| Sprint 8 | 2 weeks | Testing, bug fixes, UI polish, deployment |

### Agile Process Flow

```
Requirements → Sprint Planning → Development → Testing → Review → Deployment
      ↑                                                          │
      └──────────────────── Feedback Loop ───────────────────────┘
```

Each sprint followed this cycle, with lessons learned from one sprint informing the next. This iterative approach ensured continuous improvement throughout the project lifecycle.
