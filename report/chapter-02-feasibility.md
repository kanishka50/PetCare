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
