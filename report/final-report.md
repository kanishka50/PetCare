# PetCare — Pet E-Commerce & Vet-Channelling System

## Final Project Report

---

| Field | Details |
|-------|---------|
| **Project Name** | PetCare — Pet E-Commerce & Vet-Channelling System |
| **Student Name** | Tharushi Navodya Fernando |
| **Student ID** | KD/BSCSD/20/62 |
| **Module** | *(To be filled)* |
| **Assessor** | *(To be filled)* |
| **Submission Date** | *(To be filled)* |

---

## Table of Contents

- **Chapter 01: Introduction**
  - 1.1 Introduction
  - 1.2 Problem Statement
  - 1.3 Literature Review
  - 1.4 Proposed Solution
  - 1.5 Project Aim
  - 1.6 Project Objectives
  - 1.7 Functional and Non-Functional Requirements
  - 1.8 Software Development Methodology

- **Chapter 02: Feasibility & Planning**
  - 2.1 Feasibility Study Report (Technical, Economic, Operational, Legal, Scheduling)
  - 2.2 Resource Identification
  - 2.3 Risk Analysis

- **Chapter 03: System Design**
  - 3.1 Architecture Diagram
  - 3.2 Database Design (ER Diagram)
  - 3.3 UML Diagrams (Use Case, Class, Sequence, Activity, DFD)
  - 3.4 Wireframes / UI Design

- **Chapter 04: Implementation**
  - 4.1 Color Scheme & Theme
  - 4.2 Key Features Implementation
  - 4.3 Database Implementation
  - 4.4 Security Implementation
  - 4.5 Notification System

- **Chapter 05: Testing & User Manual**
  - 5.1 Testing Methodology
  - 5.2 Test Plan
  - 5.3 Test Cases (25 cases)
  - 5.4 Test Cases Summary
  - 5.5 Compatibility Testing
  - 5.6 Responsiveness Testing
  - 5.7 User Manual (All 5 Roles)

- **Chapter 06: Conclusion**
  - 6.1 Limitations
  - 6.2 Lessons Learned
  - 6.3 Future Recommendations
  - 6.4 Conclusion
  - References
  - Appendix

---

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


---


# Chapter 02: Feasibility Study & Risk Analysis

## 2.1 Feasibility Study Report

The feasibility study evaluates whether the PetCare system is viable from technical, economic, operational, legal, and scheduling perspectives. Each dimension is analyzed to ensure the project can be successfully developed, deployed, and maintained.

---

### 2.1.1 Technical Feasibility

**Objective:** Determine whether the required technology, tools, and infrastructure are available and capable of supporting the PetCare system.

| Factor | Assessment | Details |
|--------|------------|---------|
| **Programming Language** | ✅ Feasible | PHP 8.2+ is a mature, widely-supported server-side language with extensive community resources. |
| **Framework** | ✅ Feasible | Laravel 12.x provides built-in support for authentication, routing, ORM (Eloquent), queues, notifications, and API development — all required by PetCare. |
| **Admin Panel** | ✅ Feasible | Filament PHP v3.3 offers rapid admin panel development with CRUD resources, custom pages, widgets, and role-based panel access — reducing development time significantly. |
| **Database** | ✅ Feasible | MySQL is a reliable relational database capable of handling the 24+ tables and relationships required by the system (products, orders, appointments, prescriptions, etc.). |
| **Frontend** | ✅ Feasible | Blade templates with Tailwind CSS and Alpine.js provide server-rendered pages with modern styling and lightweight interactivity without the complexity of a full SPA framework. |
| **Authentication** | ✅ Feasible | Laravel Breeze provides pre-built authentication scaffolding including registration, login, email verification, and password reset — all required features. |
| **Payment Gateway** | ✅ Feasible | Stripe provides a well-documented API with PHP SDK, webhook support, and test mode for development. Handles secure card payments without storing sensitive card data on our server. |
| **Hosting** | ✅ Feasible | Shared hosting (e.g., Hostinger) supports PHP 8.2+, MySQL, SSL certificates, and cron jobs — sufficient for the initial deployment. |
| **Developer Skills** | ✅ Feasible | The developer has hands-on experience with Laravel, Filament, React Native, and full-stack web development from prior internship projects. |

**Conclusion:** The project is technically feasible. All required technologies are mature, well-documented, and within the developer's skill set. No proprietary or experimental technologies are needed.

---

### 2.1.2 Economic Feasibility

**Objective:** Assess the financial viability of developing and maintaining the PetCare system.

#### Development Costs

| Item | Cost (Estimated) | Notes |
|------|-------------------|-------|
| Developer (1 person) | Academic project | No salary cost — university project |
| Development Tools | Free | VS Code, Git, Composer, NPM — all open-source |
| Laravel Framework | Free | Open-source (MIT License) |
| Filament PHP | Free | Open-source (MIT License) |
| Tailwind CSS | Free | Open-source |
| MySQL Database | Free | Open-source |
| Stripe (Test Mode) | Free | No charges in test/development mode |
| Total Development Cost | **$0** | All tools are open-source or free-tier |

#### Operational Costs (Post-Deployment)

| Item | Monthly Cost (Estimated) | Notes |
|------|--------------------------|-------|
| Shared Hosting | $5–$15/month | Hostinger or similar provider |
| Domain Name | $10–$15/year | .com or .lk domain |
| SSL Certificate | Free | Let's Encrypt (auto-renewed) |
| Stripe Transaction Fees | 2.9% + $0.30 per transaction | Only charged on actual sales |
| Email Service | Free–$10/month | Laravel supports SMTP (Gmail, Mailtrap) |
| Total Monthly Cost | **~$10–$25/month** | Very affordable for a small business |

#### Revenue Potential

| Revenue Source | Description |
|----------------|-------------|
| Product Sales | Online pet product orders with delivery |
| Appointment Fees | Channeling fees + service fees per vet visit |
| Prescription Dispensing | Pharmacy medicine sales |

**Conclusion:** The project is economically feasible. Development costs are minimal (academic project with free tools), and operational costs are low enough for a small pet shop business to sustain. The system can generate revenue through product sales, appointment fees, and pharmacy dispensing.

---

### 2.1.3 Operational Feasibility

**Objective:** Determine whether the system can be effectively used in a real pet shop and veterinary clinic environment.

#### User Acceptance Analysis

| User Role | Current Process | With PetCare | Improvement |
|-----------|----------------|--------------|-------------|
| **Customer** | Visit shop physically, call to book appointments | Browse products online, book appointments digitally, track orders | Convenience, 24/7 access, no phone calls needed |
| **Admin** | Manual inventory tracking, paper-based records | Digital product management, automated order processing, dashboard analytics | Reduced errors, faster operations, centralized data |
| **Vet** | Paper prescriptions, manual patient records | Digital prescriptions with unique verification tokens, consultation history, vaccination tracking | Better record-keeping, prescription accuracy |
| **Cashier** | Manual billing, cash-only transactions | Digital billing, multiple payment methods, automatic calculations | Faster checkout, fewer calculation errors |
| **Pharmacy** | Paper prescriptions, manual stock counting | Digital dispensing, automatic stock updates, low-stock alerts | Inventory accuracy, faster dispensing |

#### Training Requirements

| Role | Training Time | Complexity |
|------|---------------|------------|
| Customer | Minimal (self-explanatory UI) | Low — standard e-commerce experience |
| Admin | 2–3 hours | Medium — Filament admin panel is intuitive |
| Vet | 1–2 hours | Low — focused interface with clear workflow |
| Cashier | 30–60 minutes | Low — simple payment collection interface |
| Pharmacy | 1–2 hours | Low — straightforward dispensing workflow |

#### Integration with Existing Workflows

- The system replaces manual paper-based processes with digital equivalents
- No complex integration with external systems required (except Stripe for payments)
- Can operate alongside existing manual processes during transition period
- Mobile-responsive design allows staff to use tablets or phones

**Conclusion:** The project is operationally feasible. The system simplifies existing workflows, requires minimal training, and provides clear improvements over manual processes for all user roles.

---

### 2.1.4 Legal Feasibility

**Objective:** Ensure the system complies with relevant laws, regulations, and industry standards.

| Legal Area | Requirement | PetCare Compliance |
|------------|-------------|-------------------|
| **Data Protection** | Protect personal data of customers and patients | Passwords hashed using bcrypt; sensitive data stored securely in MySQL; HTTPS enforced |
| **Payment Security (PCI DSS)** | Secure handling of card payment data | Stripe handles all card data — PetCare never stores card numbers; PCI compliance delegated to Stripe |
| **Email Communications** | Compliance with anti-spam regulations | Only transactional emails sent (email verification, contact form); no marketing emails |
| **Medical Records** | Proper handling of pet health records | Prescriptions stored digitally with audit trails; only authorized vets can create prescriptions |
| **Terms of Service** | Clear terms for users | Terms of service page included in the application |
| **Privacy Policy** | Transparency about data usage | Privacy policy page included in the application |
| **Consumer Protection** | Fair business practices | Order cancellation allowed for pending orders; clear pricing displayed; refund tracking available |

**Conclusion:** The project is legally feasible. By using Stripe for payment processing (PCI DSS compliant), hashing passwords, enforcing HTTPS, and including terms of service and privacy policy pages, the system meets standard legal requirements for an e-commerce and healthcare-adjacent application.

---

### 2.1.5 Scheduling Feasibility

**Objective:** Determine whether the project can be completed within the available timeframe.

#### Project Timeline

| Phase | Duration | Activities |
|-------|----------|------------|
| **Phase 1: Planning & Design** | Week 1–2 | Requirements gathering, database design, UI wireframes, system architecture |
| **Phase 2: Core Development** | Week 3–6 | Authentication, product management, shopping cart, checkout, payment integration |
| **Phase 3: Appointment System** | Week 7–8 | Service types, vet management, booking flow, queue system |
| **Phase 4: Prescription & Pharmacy** | Week 9–10 | Prescription creation, verification tokens, pharmacy dispensing, stock management |
| **Phase 5: Admin Panels** | Week 11–12 | Filament admin, vet panel, cashier panel, pharmacy panel |
| **Phase 6: Testing & Refinement** | Week 13–14 | Testing, bug fixes, UI polish, documentation |
| **Phase 7: Deployment & Handover** | Week 15–16 | Deployment, user manual, final documentation |

#### Milestones

| Milestone | Target | Status |
|-----------|--------|--------|
| Database design complete | Week 2 | ✅ Completed |
| E-commerce module functional | Week 6 | ✅ Completed |
| Appointment booking functional | Week 8 | ✅ Completed |
| Prescription system functional | Week 10 | ✅ Completed |
| All admin panels complete | Week 12 | ✅ Completed |
| Testing complete | Week 14 | ✅ Completed |
| Final deployment | Week 16 | ✅ Completed |

**Conclusion:** The project has been completed within the planned schedule. All milestones were achieved, and the system is fully functional with all features implemented.

---

### 2.1.6 Feasibility Study Summary

| Dimension | Feasibility | Justification |
|-----------|-------------|---------------|
| Technical | ✅ Feasible | Mature tech stack (Laravel, Filament, MySQL, Stripe), developer has required skills |
| Economic | ✅ Feasible | Zero development cost (open-source tools), low operational cost ($10–25/month) |
| Operational | ✅ Feasible | Improves all existing workflows, minimal training needed, mobile-responsive |
| Legal | ✅ Feasible | PCI compliance via Stripe, data protection measures, terms & privacy pages included |
| Scheduling | ✅ Feasible | Completed within 16-week timeline, all milestones achieved |

**Overall Conclusion:** The PetCare system is fully feasible across all dimensions. The project successfully leverages free, open-source technologies to deliver a comprehensive pet shop and veterinary clinic management system at minimal cost.

---

## 2.2 Resource Identification

### 2.2.1 Hardware Resources

| Resource | Specification | Purpose |
|----------|---------------|---------|
| Development Laptop/PC | Intel i5+, 8GB+ RAM, 256GB+ SSD | Development and testing |
| Web Server | Shared hosting (2GB RAM, 50GB storage) | Production deployment |
| Mobile Device | Android/iOS smartphone | Responsive testing |

### 2.2.2 Software Resources

| Software | Version | Purpose |
|----------|---------|---------|
| PHP | 8.2+ | Server-side programming |
| Laravel | 12.x | Web application framework |
| Filament PHP | 3.3 | Admin panel framework |
| MySQL | 8.0+ | Relational database |
| Composer | 2.x | PHP dependency manager |
| Node.js & NPM | 18+ | Frontend build tools |
| Tailwind CSS | 3.x | Utility-first CSS framework |
| Alpine.js | 3.x | Lightweight JavaScript framework |
| Git | 2.x | Version control |
| VS Code | Latest | Code editor |
| Stripe SDK | Latest | Payment processing |
| Laravel Breeze | Latest | Authentication scaffolding |

### 2.2.3 Human Resources

| Role | Count | Responsibility |
|------|-------|----------------|
| Full-Stack Developer | 1 | Design, development, testing, deployment |
| Project Supervisor | 1 | Guidance and review |

---

## 2.3 Risk Analysis

### 2.3.1 Risk Identification and Mitigation

#### Risk 1: Payment Gateway Integration Failure

| Attribute | Details |
|-----------|---------|
| **Risk ID** | R-001 |
| **Category** | Technical |
| **Probability** | Medium |
| **Impact** | High |
| **Description** | Stripe API may experience downtime, webhook failures, or integration issues that prevent customers from completing payments. |
| **Mitigation** | Implement proper error handling for payment failures. Use Stripe's webhook retry mechanism. Display clear error messages to users. Maintain payment status tracking to handle edge cases. Test thoroughly using Stripe's test mode before going live. |
| **Contingency** | If Stripe is permanently unavailable, the system architecture supports adding alternative payment gateways. The modular payment processing design allows integration of other providers with minimal code changes. |

#### Risk 2: Data Loss or Database Corruption

| Attribute | Details |
|-----------|---------|
| **Risk ID** | R-002 |
| **Category** | Technical |
| **Probability** | Low |
| **Impact** | Critical |
| **Description** | Database corruption, accidental deletion, or server failure could result in loss of customer data, orders, prescriptions, and appointment records. |
| **Mitigation** | Implement regular automated database backups (daily). Use MySQL transactions for critical operations (order placement, payment processing). Store backups in a separate location from the production server. Use Laravel's migration system for version-controlled schema changes. |
| **Contingency** | Restore from the most recent backup. Hosting providers typically offer their own backup solutions as additional protection. |

#### Risk 3: Unauthorized Access to Sensitive Data

| Attribute | Details |
|-----------|---------|
| **Risk ID** | R-003 |
| **Category** | Security |
| **Probability** | Medium |
| **Impact** | High |
| **Description** | Unauthorized users may attempt to access admin panels, patient records, prescriptions, or other protected resources. |
| **Mitigation** | Role-based access control (RBAC) enforced at middleware level. Each admin panel (admin, vet, cashier, pharmacy) has separate authentication checks. Passwords hashed with bcrypt. CSRF protection on all forms. HTTPS enforced for all pages. Session-based authentication with automatic timeout. Email verification required for customers. |
| **Contingency** | Revoke compromised accounts immediately. Audit access logs to identify breach scope. Force password resets for affected users. |

#### Risk 4: Shared Hosting Performance Limitations

| Attribute | Details |
|-----------|---------|
| **Risk ID** | R-004 |
| **Category** | Operational |
| **Probability** | Medium |
| **Impact** | Medium |
| **Description** | Shared hosting may experience slow response times during peak usage (e.g., many simultaneous appointment bookings or product browsing), affecting user experience. |
| **Mitigation** | Optimize database queries with proper indexing and eager loading. Use Laravel's built-in caching (config, route, view caching). Minimize asset sizes with Tailwind CSS purging and asset bundling. Implement pagination for large data sets. |
| **Contingency** | Upgrade to VPS or cloud hosting (e.g., DigitalOcean, AWS) if shared hosting becomes insufficient. The Laravel application is hosting-agnostic and can be migrated easily. |

#### Risk 5: Scope Creep During Development

| Attribute | Details |
|-----------|---------|
| **Risk ID** | R-005 |
| **Category** | Project Management |
| **Probability** | High |
| **Impact** | Medium |
| **Description** | Additional features or changes requested during development may delay the project timeline and increase complexity beyond the original plan. |
| **Mitigation** | Define clear project scope in the requirements document. Prioritize features using MoSCoW method (Must have, Should have, Could have, Won't have). Follow Agile methodology with sprint-based delivery. Document all change requests and assess their impact before implementation. |
| **Contingency** | Defer non-essential features to future releases. Focus on delivering core functionality first (e-commerce, appointments, prescriptions). |

#### Risk 6: Single Developer Dependency

| Attribute | Details |
|-----------|---------|
| **Risk ID** | R-006 |
| **Category** | Resource |
| **Probability** | Medium |
| **Impact** | High |
| **Description** | The entire project depends on a single developer. If the developer is unavailable (illness, other commitments), development halts completely. |
| **Mitigation** | Maintain comprehensive documentation (code comments, CLAUDE.md, database schema docs). Follow Laravel conventions and best practices for code readability. Use Git for version control with regular commits. Keep the codebase clean and well-structured so another developer could take over if needed. |
| **Contingency** | Adjust project timeline if developer availability is reduced. Prioritize critical features to ensure a minimum viable product (MVP) is delivered on time. |

#### Risk 7: Third-Party Service Dependency

| Attribute | Details |
|-----------|---------|
| **Risk ID** | R-007 |
| **Category** | External |
| **Probability** | Low |
| **Impact** | Medium |
| **Description** | The system depends on external services (Stripe for payments, email SMTP provider). Changes to their APIs, pricing, or availability could impact system functionality. |
| **Mitigation** | Use service abstraction layers (Laravel's payment and mail interfaces) to make switching providers easier. Pin specific API versions to avoid breaking changes. Monitor service status pages and announcements. Keep API credentials and configurations in environment variables for easy updates. |
| **Contingency** | Switch to alternative providers if needed (e.g., different payment gateway, different SMTP provider). The modular architecture supports provider changes with minimal code modifications. |

---

### 2.3.2 Risk Assessment Matrix

| Risk ID | Risk | Probability | Impact | Risk Level | Priority |
|---------|------|-------------|--------|------------|----------|
| R-001 | Payment Gateway Failure | Medium | High | **High** | 1 |
| R-002 | Data Loss | Low | Critical | **High** | 2 |
| R-003 | Unauthorized Access | Medium | High | **High** | 3 |
| R-004 | Hosting Performance | Medium | Medium | **Medium** | 4 |
| R-005 | Scope Creep | High | Medium | **Medium** | 5 |
| R-006 | Single Developer | Medium | High | **Medium** | 6 |
| R-007 | Third-Party Dependency | Low | Medium | **Low** | 7 |

### Risk Level Classification

| Probability \ Impact | Low | Medium | High | Critical |
|----------------------|-----|--------|------|----------|
| **High** | Medium | Medium | High | Critical |
| **Medium** | Low | Medium | High | High |
| **Low** | Low | Low | Medium | High |

---

### 2.3.3 Risk Analysis Summary

A total of **7 risks** were identified across technical, security, operational, project management, resource, and external categories. The three highest-priority risks relate to payment gateway reliability, data protection, and unauthorized access — all of which have been mitigated through robust error handling, database backup strategies, and comprehensive role-based access control.

No risks were assessed as **Critical** level, indicating that the project can proceed with manageable risk exposure. All identified risks have practical mitigation and contingency strategies in place.

---

## 2.4 Requirement Gathering

As part of the requirement gathering process, a Google Forms survey was conducted to capture data from potential users of the PetCare system. The survey aimed to understand pet ownership patterns, product purchasing behavior, veterinary appointment booking habits, and feature expectations.

### 2.4.1 Google Forms Survey

**Survey Title:** Pet E-Commerce and Veterinary Channeling System Requirement Gathering Form
**Platform:** Google Forms
**Language:** Sinhala / English
**Target Audience:** Pet owners and potential users of the PetCare system

#### Survey Questions

| Q# | Question | Type | Options |
|----|----------|------|---------|
| 1 | Do you currently have a own pet? | Single choice | Yes, No |
| 2 | What type of pet do you have? | Multiple choice (checkbox) | Dog, Cat, Birds, Fish, Other |
| 3 | How often do you buy pet products? | Single choice | Weekly, Monthly, Occasionally, Rarely |
| 4 | Where do you usually buy pet products? | Multiple choice (checkbox) | Physical pet shop, Online stores, Veterinary clinics, Supermarkets |
| 5 | Have you ever purchased pet products online? | Single choice | Yes, No |
| 6 | What type of pet products do you usually buy? | Multiple choice (checkbox) | Pet food, Pet toys, Medicines, Accessories (collars, cages, etc.) |
| 7 | How do you currently book veterinary appointments? | Multiple choice (checkbox) | Phone call, Walk-in visit, Social media, Online booking system |
| 8 | What problems do you face when booking vet appointments? | Multiple choice (checkbox) | Long waiting time, Difficult to contact the clinic, No online booking system, Limited available time slots |
| 9 | Would you like to book vet appointments online? | Single choice | Yes, No |
| 10 | What features would you like in a pet e-commerce system? | Multiple choice (checkbox) | Online pet product shopping, Vet appointment booking, Pet health records, Online payment options |
| 11 | Which payment method do you prefer for online purchases? | Single choice | Credit/Debit Card, Mobile payment |
| 12 | Would you use a website that combines pet product shopping and vet booking? | Single choice | Yes, No |

### 2.4.2 Survey Responses

**Total Responses:** 48

**Q1: Do you currently have a own pet?** *(48 responses)*

| Option | Count | Percentage |
|--------|-------|------------|
| Yes | 44 | 91.7% |
| No | 4 | 8.3% |

**Q2: What type of pet do you have?** *(48 responses — multiple choice)*

| Option | Count | Percentage |
|--------|-------|------------|
| Dog | 35 | 72.9% |
| Cat | 13 | 27.1% |
| Birds | 5 | 10.4% |
| Fish | 6 | 12.5% |
| Other | 5 | 10.4% |

**Q3: How often do you buy pet products?** *(48 responses)*

| Option | Count | Percentage |
|--------|-------|------------|
| Weekly | 20 | 41.7% |
| Monthly | 20 | 41.7% |
| Occasionally | 5 | 10.4% |
| Rarely | 3 | 6.3% |

**Q4: Where do you usually buy pet products?** *(47 responses — multiple choice)*

| Option | Count | Percentage |
|--------|-------|------------|
| Physical pet shop | 29 | 61.7% |
| Online stores | 8 | 17% |
| Veterinary clinics | 9 | 19.1% |
| Supermarkets | 10 | 21.3% |

**Q5: Have you ever purchased pet products online?** *(48 responses)*

| Option | Count | Percentage |
|--------|-------|------------|
| Yes | 30 | 62.5% |
| No | 18 | 37.5% |

**Q6: What type of pet products do you usually buy?** *(49 responses — multiple choice)*

| Option | Count | Percentage |
|--------|-------|------------|
| Pet food | 30 | 61.2% |
| Pet toys | 8 | 16.3% |
| Medicines | 23 | 46.9% |
| Accessories (collars, cages, etc.) | 13 | 26.5% |

**Q7: How do you currently book veterinary appointments?** *(47 responses — multiple choice)*

| Option | Count | Percentage |
|--------|-------|------------|
| Phone call | 35 | 74.5% |
| Walk-in visit | 23 | 48.9% |
| Social media | 3 | 6.4% |
| Online booking system | 11 | 23.4% |

**Q8: What problems do you face when booking vet appointments?** *(49 responses — multiple choice)*

| Option | Count | Percentage |
|--------|-------|------------|
| Long waiting time | 31 | 63.3% |
| Difficult to contact the clinic | 19 | 38.8% |
| No online booking system | 19 | 38.8% |
| Limited available time slots | 17 | 34.7% |

**Q9: Would you like to book vet appointments online?** *(53 responses)*

| Option | Count | Percentage |
|--------|-------|------------|
| Yes | 46 | 86.8% |
| No | 7 | 13.2% |

**Q10: What features would you like in a pet e-commerce system?** *(49 responses — multiple choice)*

| Option | Count | Percentage |
|--------|-------|------------|
| Online pet product shopping | 34 | 69.4% |
| Vet appointment booking | 19 | 38.8% |
| Pet health records | 12 | 24.5% |
| Online payment options | 22 | 44.9% |

**Q11: Which payment method do you prefer for online purchases?** *(49 responses)*

| Option | Count | Percentage |
|--------|-------|------------|
| Credit/Debit Card | 37 | 75.5% |
| Mobile payment | 12 | 24.5% |

**Q12: Would you use a website that combines pet product shopping and vet booking?** *(53 responses)*

| Option | Count | Percentage |
|--------|-------|------------|
| Yes | 40 | 75.5% |
| No | 13 | 24.5% |

### 2.4.3 Survey Insights

**Pet Ownership & Product Purchasing Insights:**

An overwhelming majority of respondents (91.7%) currently own a pet, confirming the strong demand for pet-related products and services within the target audience. Dogs are the most popular pet type at 72.9%, followed by cats at 27.1%, with fish (12.5%), birds (10.4%), and other pets (10.4%) also represented. This diversity in pet ownership highlights the need for a comprehensive product catalog that caters to multiple pet types.

Regarding purchasing frequency, 83.4% of pet owners buy pet products either weekly (41.7%) or monthly (41.7%), indicating a consistent and recurring demand for pet supplies. Pet food is the most purchased product category (61.2%), followed by medicines (46.9%), accessories such as collars and cages (26.5%), and pet toys (16.3%). The high demand for medicines (46.9%) suggests that integrating a pharmacy module within the system would be highly valuable.

Currently, 61.7% of respondents purchase pet products from physical pet shops, while only 17% use online stores. However, 62.5% have previously purchased pet products online, indicating familiarity with e-commerce and a willingness to adopt online shopping platforms. This gap between current behavior and past experience presents a clear opportunity for PetCare to capture the market by offering a convenient online shopping experience.

**Veterinary Appointment Booking Insights:**

The survey reveals significant inefficiencies in the current veterinary appointment booking process. The majority of respondents book appointments through phone calls (74.5%) or walk-in visits (48.9%), with only 23.4% using an online booking system and a mere 6.4% using social media. This heavy reliance on traditional methods highlights the urgent need for a modern digital booking solution.

The problems faced by respondents further reinforce this need. Long waiting time is the most common issue (63.3%), followed by difficulty contacting the clinic (38.8%) and the absence of an online booking system (38.8%). Limited available time slots also affected 34.7% of respondents. These pain points directly align with the problems PetCare aims to solve through its queue-based appointment booking system.

When asked directly, an overwhelming 86.8% of respondents expressed interest in booking vet appointments online, confirming strong user demand for this feature.

**Platform Feature & Payment Preferences:**

When asked about desired features in a pet e-commerce system, online pet product shopping was the most requested (69.4%), followed by online payment options (44.9%), vet appointment booking (38.8%), and pet health records (24.5%). This validates PetCare's integrated approach of combining e-commerce with veterinary services in a single platform.

For payment preferences, 75.5% of respondents prefer Credit/Debit Card payments, while 24.5% prefer mobile payments. This strongly supports the decision to integrate Stripe as the primary payment gateway, which provides secure card-based payment processing.

Most importantly, 75.5% of respondents confirmed they would use a website that combines pet product shopping and vet booking — directly validating PetCare's core value proposition of an integrated pet care platform.

### 2.4.4 Gathered Information Summary

**Key Findings:**

Based on the survey data collected from 48-53 respondents, the following key findings were identified:

1. **Strong Pet Ownership Base:** 91.7% of respondents own pets, with dogs (72.9%) and cats (27.1%) being the most common, confirming a large target market for pet products and veterinary services.

2. **High Product Demand:** 83.4% of pet owners purchase products weekly or monthly. Pet food (61.2%) and medicines (46.9%) are the top product categories, indicating consistent recurring demand.

3. **Underserved Online Market:** While 62.5% have purchased pet products online before, only 17% currently use online stores regularly — presenting a significant growth opportunity for an e-commerce platform.

4. **Inefficient Booking Methods:** 74.5% rely on phone calls and 48.9% on walk-in visits for vet appointments, leading to long waiting times (63.3%) and difficulty reaching clinics (38.8%).

5. **Strong Demand for Online Booking:** 86.8% want to book vet appointments online, and 38.8% identified the lack of an online booking system as a current problem.

6. **Preference for Integrated Platform:** 75.5% would use a website combining pet product shopping and vet booking, validating the integrated approach.

7. **Card Payment Preference:** 75.5% prefer Credit/Debit Card payments for online purchases, supporting Stripe integration.

**PetCare Solutions to Address Identified Issues:**

| Survey Finding | PetCare Solution |
|----------------|-----------------|
| Only 17% currently shop online for pet products | User-friendly e-commerce platform with product browsing, filtering, and variant-based pricing |
| Pet food (61.2%) and medicines (46.9%) are top products | Comprehensive product catalog with categories for food, medicines, accessories, and more |
| 74.5% book via phone, 48.9% walk-in | Online appointment booking system with queue-based scheduling |
| 63.3% face long waiting times | Sequential queue system with automatic position assignment to reduce wait times |
| 38.8% find it difficult to contact the clinic | Online booking eliminates the need for phone calls; contact form for inquiries |
| 86.8% want online vet booking | Full appointment booking module with service selection, vet selection, and date picking |
| 75.5% prefer Credit/Debit Card | Stripe payment gateway integration for secure card payments |
| 24.5% want pet health records | Pet profile management with vaccination tracking and medical history |
| 46.9% regularly buy medicines | Integrated pharmacy module with prescription management and medicine dispensing |
| 75.5% want combined shopping + vet platform | Single integrated platform combining e-commerce, appointments, prescriptions, and pharmacy |


---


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

Wireframes were created using draw.io to plan the layout and user flow for key pages across all user roles before implementation. These low-fidelity wireframes guided the development of the final user interfaces.

> **Wireframe Files Location:** `digrams-draw.io/wireframes/`

### Wireframe Inventory

The following wireframes were designed covering all five user roles:

#### Customer-Facing Pages

| # | Wireframe | Description |
|---|-----------|-------------|
| WF01 | Homepage | Hero section, product categories, featured products, vet services, veterinarian profiles, brand logos, and footer |
| WF02 | Product Listing | Search bar, filter sidebar (category, brand, price, pet type), product grid layout, sort dropdown, and pagination |
| WF03 | Product Detail | Image gallery with thumbnails, product info (name, brand, rating, price), variant selection, quantity control, add to cart/wishlist, description, reviews, and related products |
| WF04 | Shopping Cart | Cart items table with image/name/variant/price/quantity/subtotal, remove button, order summary sidebar with coupon field, and checkout button |
| WF05 | Checkout | Multi-step progress indicator (Cart → Checkout → Payment → Confirmation), saved addresses, shipping form, order summary, Stripe payment form, and place order button |
| WF06 | Appointment Booking | Four-step flow: service selection cards, veterinarian selection with ratings, pet selection with add new option, and calendar date picker with queue number display |
| WF07 | Customer Dashboard | Sidebar navigation (Dashboard, Orders, Appointments, Pets, Addresses, Wishlist, Settings), stats cards, recent orders table, upcoming appointments, and pet cards |

#### Admin & Staff Panels (Filament)

| # | Wireframe | Description |
|---|-----------|-------------|
| WF08 | Admin Dashboard | Filament dark sidebar with navigation items, stats widgets (Revenue, Orders, Appointments, Customers), revenue bar chart, orders pie chart, and latest orders table |
| WF09 | Admin Product Management | Filament table view with create button, search/filter bar, product data table (image, name, category, brand, price, stock, status, actions), and pagination |
| WF10 | Vet Consultation | Patient info card, services performed table (add/remove services), prescription form (diagnosis + medicine items with variant/dosage/frequency/duration/quantity), record vaccination section, and save/complete buttons |
| WF11 | Cashier Billing | Payment stats widgets (pending, collected, cash, card), billing table showing consulted appointments with fee breakdown (channeling + services + medicines = total), view bill detail with collect payment and print receipt buttons |
| WF12 | Pharmacy Dispensing | Pharmacy stats (pending prescriptions, dispensed today, items dispensed, low stock, out of stock), prescriptions table with dispensing progress, and dispensing detail view with per-item dispense action buttons |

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


---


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

---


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


---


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


---


# Chapter 06: Conclusion

## 6.1 Limitations

While the PetCare system successfully implements all planned features, several limitations were identified during development:

### 6.1.1 Time Constraints
The project was developed within a limited academic timeframe, which restricted the depth of testing and the number of advanced features that could be implemented. More extensive user acceptance testing (UAT) with actual pet shop staff and customers would have been beneficial.

### 6.1.2 Single Developer
The entire system — including backend, frontend, admin panels, database design, and testing — was developed by a single developer. This limited the pace of development and the ability to perform parallel workstreams such as simultaneous frontend and backend development.

### 6.1.3 Web-Only Platform
PetCare is currently a web-based application only. There is no dedicated mobile application for iOS or Android. While the website is fully responsive and works on mobile browsers, a native mobile app would provide a better user experience with features like push notifications and offline access.

### 6.1.4 Payment Gateway Testing Limitations
The Stripe payment integration was tested exclusively in **test mode** using Stripe's test card numbers. Real payment processing with actual bank transactions and edge cases (disputed payments, international cards, network timeouts) was not tested.

### 6.1.5 No SMS Notifications
The current system uses email verification and contact form emails only. Additional email notifications for order confirmations, appointment booking confirmations, and order status updates were not implemented. SMS notifications — which would be valuable for appointment reminders and prescription availability — were also not implemented due to the need for a local SMS gateway provider and associated costs.

### 6.1.6 Single Shop Architecture
The system is designed for a **single pet shop** with one integrated veterinary clinic. It does not support multi-branch operations or franchise management. Each deployment serves one business entity.

### 6.1.7 No Real-Time Features
The appointment queue system does not provide real-time queue position updates to waiting customers. Implementing WebSocket-based real-time notifications would improve the customer waiting experience.

### 6.1.8 Limited Reporting
While the admin panel provides basic data views and export capabilities through Filament's built-in features, advanced analytics dashboards with charts, graphs, and trend analysis are not implemented.

---

## 6.2 Lessons Learned

### 6.2.1 Importance of Thorough Planning
Spending adequate time on database design and system architecture before writing code proved essential. The initial database schema required minimal changes throughout development because relationships and data flows were carefully planned using ER diagrams and DFDs before implementation began.

### 6.2.2 Framework Selection Matters
Choosing **Laravel** as the backend framework and **Filament PHP** for admin panels significantly accelerated development. Laravel's built-in features (authentication, ORM, migrations, notifications) and Filament's rapid CRUD generation allowed focusing on business logic rather than boilerplate code. The combination of these frameworks reduced development time by an estimated 40-50%.

### 6.2.3 Database Design Complexity
Designing a system that serves multiple user roles with interconnected workflows (customer orders, vet appointments, prescriptions, pharmacy dispensing) required careful consideration of relationships and data integrity. The use of **foreign key constraints** and **database views** proved valuable for maintaining data consistency and optimizing queries.

### 6.2.4 Role-Based Access Is Critical
Implementing proper role-based access control from the beginning — rather than adding it later — prevented security vulnerabilities and simplified the development of role-specific interfaces. Filament's panel-based architecture made it natural to create separate interfaces for each role.

### 6.2.5 Payment Integration Requires Care
Integrating Stripe taught valuable lessons about handling asynchronous payment flows, webhook processing, and idempotency. The importance of handling edge cases (failed payments, duplicate webhooks, network errors) became apparent during testing.

### 6.2.6 UI/UX Impacts Adoption
A clean, intuitive user interface is as important as robust backend functionality. Using Tailwind CSS's utility-first approach enabled rapid UI development with consistent styling, while Alpine.js provided lightweight interactivity without the complexity of a full JavaScript framework.

### 6.2.7 Version Control Is Essential
Using Git for version control throughout the project provided safety nets for experimentation, clear history of changes, and the ability to revert problematic changes. Regular commits with descriptive messages proved invaluable for tracking progress and debugging issues.

---

## 6.3 Future Recommendations

### 6.3.1 Mobile Application
Develop a dedicated mobile application using React Native or Flutter that provides:
- Push notifications for order updates, appointment reminders, and prescription availability
- Barcode/QR scanning for faster prescription lookup
- Offline product browsing and cart management
- Location-based services for finding nearby clinics

### 6.3.2 SMS Notifications
Integrate an SMS gateway (such as Notify.lk for the Sri Lankan market) to send:
- Appointment reminders (1 day before and 1 hour before)
- Order dispatch and delivery notifications
- Prescription ready for pickup notifications
- Promotional offers and discount notifications

### 6.3.3 Multi-Branch Support
Extend the system architecture to support:
- Multiple pet shop branches with shared product catalog
- Branch-specific inventory management
- Branch-specific vet schedules and appointment booking
- Centralized reporting across all branches

### 6.3.4 Advanced Inventory Management
Enhance inventory features with:
- Automatic reorder notifications when stock reaches reorder level
- Supplier management with purchase order generation
- Batch/expiry date tracking for medicines and perishable products
- Barcode scanning for faster stock intake

### 6.3.5 Customer Loyalty Program
Implement a points-based loyalty system:
- Earn points on product purchases and appointment bookings
- Redeem points for discounts on future purchases
- Tiered membership levels with increasing benefits
- Birthday rewards for pets and owners

### 6.3.6 Telehealth Consultations
Add video consultation capabilities:
- Online vet consultations for minor health concerns
- Follow-up consultations after initial in-person visits
- Reduced cost option for non-emergency queries
- Integration with prescription system for remote prescriptions

### 6.3.7 Advanced Analytics Dashboard
Build comprehensive analytics including:
- Revenue trends and sales forecasting
- Product performance analysis (best sellers, slow movers)
- Customer retention and repeat purchase metrics
- Appointment utilization rates per vet
- Inventory turnover rates

### 6.3.8 Pet Insurance Integration
Partner with pet insurance providers to:
- Allow customers to submit insurance claims directly through the platform
- Automatically generate invoices compatible with insurance requirements
- Track claim status and reimbursements

---

## 6.4 Conclusion

The **PetCare** system has been successfully designed, developed, and implemented as a comprehensive web-based platform that integrates pet product e-commerce with veterinary clinic management. The system fulfills all defined project objectives:

1. **E-Commerce Platform** — A fully functional online store was developed with product browsing, variant-based pricing, shopping cart, secure Stripe payment processing, and complete order management — enabling pet owners to conveniently purchase products from anywhere.

2. **Appointment Booking System** — A unique sequential queue-based booking system was implemented, allowing customers to select services, choose veterinarians, pick available dates, and receive auto-assigned queue positions — eliminating the inefficiency of phone-based booking.

3. **Digital Prescription Management** — A complete prescription workflow was built from creation to dispensing, with digital prescriptions featuring unique verification tokens and prescription numbers, supporting the full lifecycle (Draft → Issued → Partially Dispensed → Dispensed) — replacing error-prone paper prescriptions.

4. **Pharmacy Dispensing Module** — Pharmacy staff can view prescriptions, dispense medicines, and manage stock with automatic inventory updates — ensuring accurate medicine tracking and reducing dispensing errors.

5. **Pet Health Profiles** — Customers can register their pets with comprehensive profiles including species, breed, weight, and photos, with vaccination tracking and medical history linked from appointments — creating a centralized health record system.

6. **Role-Based Admin Panels** — Five distinct user interfaces were created using Filament PHP (Admin, Vet, Cashier, Pharmacy) and Blade templates (Customer), each with appropriate access controls — ensuring workflow efficiency and data security.

7. **Review and Rating System** — Customers can rate and review both products and veterinarians based on verified purchases and completed appointments — building trust and helping other customers make informed decisions.

8. **AI-Powered Pet Health Chatbot** — An intelligent chatbot powered by OpenAI was integrated as a floating chat widget, providing customers with instant answers to pet health questions, care tips, nutrition guidance, and symptom assessment — while always recommending professional veterinary consultation for serious concerns.

9. **Responsive and Secure Design** — The system is fully responsive across desktop, tablet, and mobile devices, with security measures including bcrypt password hashing, CSRF protection, PCI-compliant payment processing through Stripe, and role-based access control.

The system was built using a robust technology stack — **Laravel 12.x**, **Filament PHP v3.3**, **MySQL**, **Blade/Tailwind CSS/Alpine.js**, and **Stripe** — all mature, well-documented, and open-source technologies that ensure long-term maintainability and cost-effectiveness.

By bridging the gap between pet product retail and veterinary clinic management in a single integrated platform, PetCare demonstrates that modern web technologies can effectively digitize and improve traditional business operations in the pet care industry. The system is ready for deployment and real-world use, with a clear roadmap for future enhancements including mobile applications, SMS notifications, and advanced analytics.

---

## References

1. Laravel Documentation. (2025). *Laravel - The PHP Framework For Web Artisans*. Retrieved from https://laravel.com/docs

2. Filament PHP Documentation. (2025). *Filament - The Elegant TALL Stack Admin Panel for Laravel*. Retrieved from https://filamentphp.com/docs

3. Stripe API Documentation. (2025). *Stripe API Reference*. Retrieved from https://stripe.com/docs/api

4. Tailwind CSS Documentation. (2025). *Tailwind CSS - A Utility-First CSS Framework*. Retrieved from https://tailwindcss.com/docs

5. Alpine.js Documentation. (2025). *Alpine.js - Your New, Lightweight, JavaScript Framework*. Retrieved from https://alpinejs.dev

6. Laravel Breeze Documentation. (2025). *Laravel Breeze - Minimal Authentication Scaffolding*. Retrieved from https://laravel.com/docs/starter-kits

7. MySQL Documentation. (2025). *MySQL 8.0 Reference Manual*. Retrieved from https://dev.mysql.com/doc/refman/8.0/en/

8. Sommerville, I. (2015). *Software Engineering* (10th ed.). Pearson Education.

9. Pressman, R. S., & Maxim, B. R. (2019). *Software Engineering: A Practitioner's Approach* (9th ed.). McGraw-Hill Education.

10. PetSmart. (2025). *PetSmart - Pet Food, Products, Supplies, & Services*. Retrieved from https://www.petsmart.com

11. Chewy. (2025). *Chewy - Pet Food, Products, Supplies at Low Prices*. Retrieved from https://www.chewy.com

12. eVetPractice. (2025). *Cloud Veterinary Practice Management Software*. Retrieved from https://evetpractice.com

13. OWASP Foundation. (2025). *OWASP Top Ten Web Application Security Risks*. Retrieved from https://owasp.org/www-project-top-ten/

14. PCI Security Standards Council. (2025). *Payment Card Industry Data Security Standard (PCI DSS)*. Retrieved from https://www.pcisecuritystandards.org

---

## Appendix

### Appendix A: Technology Stack Summary

| Component | Technology | Version | License |
|-----------|------------|---------|---------|
| Backend Framework | Laravel | 12.x | MIT |
| Admin Panel | Filament PHP | 3.3 | MIT |
| Programming Language | PHP | 8.2+ | PHP License |
| Database | MySQL | 8.0+ | GPL |
| CSS Framework | Tailwind CSS | 3.x | MIT |
| JavaScript | Alpine.js | 3.x | MIT |
| Authentication | Laravel Breeze | Latest | MIT |
| Payment Gateway | Stripe | Latest | Proprietary (API) |
| Package Manager (PHP) | Composer | 2.x | MIT |
| Package Manager (JS) | NPM | 18+ | Artistic License |
| Version Control | Git | 2.x | GPL |
| Code Editor | VS Code | Latest | MIT |

### Appendix B: Project File Structure

```
pet-shop/
├── app/
│   ├── Filament/           # Admin panel resources (16 resources)
│   │   ├── Admin/          # Admin panel resources
│   │   ├── Vet/            # Vet panel resources
│   │   ├── Cashier/        # Cashier panel resources
│   │   └── Pharmacy/       # Pharmacy panel resources
│   ├── Http/
│   │   ├── Controllers/    # 23 controllers
│   │   └── Middleware/     # Custom middleware
│   ├── Models/             # 32 Eloquent models
│   ├── Notifications/      # 7 notification classes
│   ├── Mail/               # Email classes
│   ├── Services/           # Business logic services
│   └── Providers/          # Service providers
├── database/
│   ├── migrations/         # 34 migration files
│   └── seeders/            # Database seeders
├── resources/
│   ├── views/              # Blade templates
│   ├── css/                # Tailwind CSS
│   └── js/                 # Alpine.js & app JS
├── routes/
│   ├── web.php             # Public routes
│   ├── customer.php        # Customer routes
│   └── auth.php            # Authentication routes
├── public/                 # Public assets
├── storage/                # File uploads
├── doc/                    # Project documentation
├── report/                 # Report chapters
├── digrams-draw.io/        # 24 diagram files
└── CLAUDE.md               # Project tracking
```

### Appendix C: Database Table Count Summary

| Category | Tables | Names |
|----------|--------|-------|
| Authentication | 3 | users, password_reset_tokens, sessions |
| Vet Profiles | 3 | veterinarian_profiles, vet_services, vet_schedules |
| Customer | 1 | customer_addresses |
| Products | 5 | categories, brands, products, product_variants, product_images |
| Medicines | 3 | medicines, medicine_categories, medicine_variants |
| Cart & Orders | 3 | cart_items, orders, order_items |
| Pets | 2 | pets, pet_vaccinations |
| Appointments | 3 | service_types, appointments, appointment_services |
| Prescriptions | 2 | prescriptions, prescription_items |
| Reviews | 3 | product_reviews, product_review_images, vet_reviews |
| Inventory | 4 | stock_entries, product_stock_entry_items, medicine_stock_entry_items, stock_movements |
| System | 3 | system_settings, email_logs, cache/jobs |
| **Total** | **30** | |
