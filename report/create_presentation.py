from pptx import Presentation
from pptx.util import Inches, Pt, Emu
from pptx.dml.color import RGBColor
from pptx.enum.text import PP_ALIGN, MSO_ANCHOR
from pptx.enum.shapes import MSO_SHAPE

# Colors
PRIMARY = RGBColor(0xEF, 0x44, 0x44)  # Coral Red
SECONDARY = RGBColor(0x14, 0xB8, 0xA6)  # Teal
DARK = RGBColor(0x1F, 0x29, 0x37)  # Dark blue-gray
WHITE = RGBColor(0xFF, 0xFF, 0xFF)
LIGHT_GRAY = RGBColor(0xF3, 0xF4, 0xF6)
GRAY = RGBColor(0x6B, 0x72, 0x80)
BLACK = RGBColor(0x11, 0x18, 0x27)

prs = Presentation()
prs.slide_width = Inches(13.333)
prs.slide_height = Inches(7.5)

SLIDE_W = Inches(13.333)
SLIDE_H = Inches(7.5)


def add_bg(slide, color=WHITE):
    bg = slide.background
    fill = bg.fill
    fill.solid()
    fill.fore_color.rgb = color


def add_shape(slide, left, top, width, height, color, corner_radius=None):
    if corner_radius:
        shape = slide.shapes.add_shape(MSO_SHAPE.ROUNDED_RECTANGLE, left, top, width, height)
        shape.adjustments[0] = corner_radius
    else:
        shape = slide.shapes.add_shape(MSO_SHAPE.RECTANGLE, left, top, width, height)
    shape.fill.solid()
    shape.fill.fore_color.rgb = color
    shape.line.fill.background()
    return shape


def add_text_box(slide, left, top, width, height, text, font_size=18, color=BLACK, bold=False, alignment=PP_ALIGN.LEFT, font_name="Segoe UI"):
    txBox = slide.shapes.add_textbox(left, top, width, height)
    tf = txBox.text_frame
    tf.word_wrap = True
    p = tf.paragraphs[0]
    p.text = text
    p.font.size = Pt(font_size)
    p.font.color.rgb = color
    p.font.bold = bold
    p.font.name = font_name
    p.alignment = alignment
    return txBox


def add_bullet_list(slide, left, top, width, height, items, font_size=16, color=BLACK, spacing=Pt(8)):
    txBox = slide.shapes.add_textbox(left, top, width, height)
    tf = txBox.text_frame
    tf.word_wrap = True
    for i, item in enumerate(items):
        if i == 0:
            p = tf.paragraphs[0]
        else:
            p = tf.add_paragraph()
        p.text = item
        p.font.size = Pt(font_size)
        p.font.color.rgb = color
        p.font.name = "Segoe UI"
        p.space_after = spacing
        p.level = 0
    return txBox


def add_accent_bar(slide, left, top, width=Inches(0.08), height=Inches(0.6), color=PRIMARY):
    return add_shape(slide, left, top, width, height, color)


def add_slide_number(slide, num, total=22):
    add_text_box(slide, Inches(12.2), Inches(7.0), Inches(1), Inches(0.4),
                 f"{num}/{total}", font_size=11, color=GRAY, alignment=PP_ALIGN.RIGHT)


def add_bottom_bar(slide):
    add_shape(slide, Inches(0), Inches(7.3), SLIDE_W, Inches(0.2), PRIMARY)


def add_section_header(slide, title, subtitle=None, slide_num=1):
    add_bg(slide, WHITE)
    # Top accent line
    add_shape(slide, Inches(0), Inches(0), SLIDE_W, Inches(0.06), PRIMARY)
    # Title
    add_accent_bar(slide, Inches(0.8), Inches(1.0), Inches(0.08), Inches(0.5), PRIMARY)
    add_text_box(slide, Inches(1.1), Inches(0.85), Inches(10), Inches(0.7),
                 title, font_size=32, color=DARK, bold=True)
    if subtitle:
        add_text_box(slide, Inches(1.1), Inches(1.55), Inches(10), Inches(0.5),
                     subtitle, font_size=16, color=GRAY)
    add_bottom_bar(slide)
    add_slide_number(slide, slide_num)


# =============================================
# SLIDE 1: Title Slide
# =============================================
slide = prs.slides.add_slide(prs.slide_layouts[6])  # Blank
add_bg(slide, DARK)

# Decorative shapes
add_shape(slide, Inches(0), Inches(0), Inches(0.15), SLIDE_H, PRIMARY)
add_shape(slide, Inches(0), Inches(0), SLIDE_W, Inches(0.06), SECONDARY)
add_shape(slide, Inches(0), Inches(7.44), SLIDE_W, Inches(0.06), SECONDARY)

# Paw icon placeholder
paw_shape = add_shape(slide, Inches(5.9), Inches(1.2), Inches(1.5), Inches(1.5), PRIMARY, corner_radius=0.15)
add_text_box(slide, Inches(5.9), Inches(1.45), Inches(1.5), Inches(1.2),
             "🐾", font_size=48, color=WHITE, alignment=PP_ALIGN.CENTER)

# Title
add_text_box(slide, Inches(2), Inches(3.0), Inches(9.3), Inches(1.0),
             "PetCare", font_size=54, color=WHITE, bold=True, alignment=PP_ALIGN.CENTER)
add_text_box(slide, Inches(2), Inches(3.9), Inches(9.3), Inches(0.6),
             "A Smart Pet Shop & Veterinary Clinic Management System",
             font_size=20, color=SECONDARY, alignment=PP_ALIGN.CENTER)

# Divider line
add_shape(slide, Inches(5.2), Inches(4.7), Inches(3), Inches(0.03), SECONDARY)

# Student details
details = [
    "[Your Name]",
    "Student No: [Your Student No]",
    "[Module Name]",
    "[Submission Date]"
]
for i, detail in enumerate(details):
    add_text_box(slide, Inches(2), Inches(5.0 + i * 0.4), Inches(9.3), Inches(0.4),
                 detail, font_size=15, color=RGBColor(0xBB, 0xBB, 0xBB), alignment=PP_ALIGN.CENTER)


# =============================================
# SLIDE 2: Introduction
# =============================================
slide = prs.slides.add_slide(prs.slide_layouts[6])
add_section_header(slide, "Introduction", "What is PetCare?", 2)

items = [
    "PetCare is a web-based platform that combines pet shop e-commerce with veterinary clinic management",
    "Built using Laravel framework with Filament PHP admin panel",
    "Designed for pet shops that also operate veterinary clinics",
    "Provides a seamless experience for pet owners to shop online and book vet appointments",
    "Supports 5 user roles: Customer, Admin, Vet, Cashier, Pharmacy"
]
add_bullet_list(slide, Inches(1.1), Inches(2.2), Inches(11), Inches(4.5), items, font_size=18)


# =============================================
# SLIDE 3: Problem Statement
# =============================================
slide = prs.slides.add_slide(prs.slide_layouts[6])
add_section_header(slide, "Problem Statement", "Why PetCare is needed", 3)

problems = [
    "Pet shops still rely on manual processes for managing sales, appointments, and prescriptions",
    "No integration between product sales and clinic operations",
    "Appointment booking is phone-based, leading to scheduling conflicts and long wait times",
    "Prescription tracking is paper-based, causing errors and delays in medicine dispensing",
    "No centralized system for pet owners to manage their pets' health records and purchases"
]
add_bullet_list(slide, Inches(1.1), Inches(2.2), Inches(11), Inches(4.5), problems, font_size=18)


# =============================================
# SLIDE 4: Proposed Solution
# =============================================
slide = prs.slides.add_slide(prs.slide_layouts[6])
add_section_header(slide, "Proposed Solution", "How PetCare solves these problems", 4)

solutions = [
    "Integrated Platform — Single system for e-commerce + veterinary clinic management",
    "Online Appointment Booking — Customers book appointments with real-time availability and queue management",
    "Digital Prescriptions — Vets write prescriptions digitally, directly linked to pharmacy for dispensing",
    "Role-Based Access — Dedicated panels for Admin, Vet, Cashier, and Pharmacy staff",
    "Secure Payments — Stripe integration for online product purchases"
]
add_bullet_list(slide, Inches(1.1), Inches(2.2), Inches(11), Inches(4.5), solutions, font_size=18)


# =============================================
# SLIDE 5: Project Objectives
# =============================================
slide = prs.slides.add_slide(prs.slide_layouts[6])
add_section_header(slide, "Project Objectives", None, 5)

objectives = [
    "Develop a user-friendly e-commerce platform for pet products",
    "Implement a veterinary appointment booking system with queue management",
    "Create a digital prescription management module for veterinarians",
    "Build a pharmacy dispensing system with stock tracking",
    "Integrate Stripe payment gateway for secure online transactions",
    "Develop role-based admin panels for staff management"
]
add_bullet_list(slide, Inches(1.1), Inches(2.0), Inches(11), Inches(4.5), objectives, font_size=18)


# =============================================
# SLIDE 6: Technology Stack
# =============================================
slide = prs.slides.add_slide(prs.slide_layouts[6])
add_section_header(slide, "Technology Stack", None, 6)

# Tech cards - 2 rows of 3
tech_items = [
    ("Backend", "Laravel 12.x\nPHP 8.2+"),
    ("Admin Panel", "Filament PHP v3.3"),
    ("Database", "MySQL"),
    ("Frontend", "Blade Templates\nTailwind CSS, Alpine.js"),
    ("Authentication", "Laravel Breeze\nEmail Verification"),
    ("Payment", "Stripe\nPayment Gateway"),
]

for i, (label, tech) in enumerate(tech_items):
    col = i % 3
    row = i // 3
    left = Inches(1.1 + col * 3.8)
    top = Inches(2.2 + row * 2.2)

    card = add_shape(slide, left, top, Inches(3.4), Inches(1.8), LIGHT_GRAY, corner_radius=0.05)
    add_accent_bar(slide, left, top + Inches(0.3), Inches(0.06), Inches(0.4), PRIMARY if row == 0 else SECONDARY)
    add_text_box(slide, left + Inches(0.3), top + Inches(0.2), Inches(3), Inches(0.4),
                 label, font_size=14, color=GRAY, bold=True)
    add_text_box(slide, left + Inches(0.3), top + Inches(0.7), Inches(3), Inches(1.0),
                 tech, font_size=16, color=DARK)


# =============================================
# SLIDE 7: System Architecture
# =============================================
slide = prs.slides.add_slide(prs.slide_layouts[6])
add_section_header(slide, "System Architecture", None, 7)

# Placeholder for diagram
placeholder = add_shape(slide, Inches(1.5), Inches(2.2), Inches(10.3), Inches(4.6), LIGHT_GRAY, corner_radius=0.03)
add_text_box(slide, Inches(1.5), Inches(4.0), Inches(10.3), Inches(1.0),
             "[Insert Architecture Diagram Here]",
             font_size=20, color=GRAY, alignment=PP_ALIGN.CENTER)

layers = ["Presentation Layer — Blade (Customer) + Filament (Staff)",
          "Application Layer — Laravel Controllers, Services, Middleware",
          "Data Layer — MySQL with Eloquent ORM",
          "External — Stripe API, Email (SMTP)"]
for i, layer in enumerate(layers):
    add_text_box(slide, Inches(2.5), Inches(2.5 + i * 0.6), Inches(8), Inches(0.5),
                 layer, font_size=14, color=GRAY, alignment=PP_ALIGN.CENTER)


# =============================================
# SLIDE 8: User Roles
# =============================================
slide = prs.slides.add_slide(prs.slide_layouts[6])
add_section_header(slide, "User Roles", "5 distinct roles with dedicated panels", 8)

roles = [
    ("Customer", "Browse shop, purchase products, book appointments, manage pets", PRIMARY),
    ("Admin", "Full system control — products, orders, users, appointments, medicines", SECONDARY),
    ("Vet", "View appointments, conduct consultations, write prescriptions", RGBColor(0x8B, 0x5C, 0xF6)),
    ("Cashier", "View pending bills, collect appointment payments", RGBColor(0xF5, 0x9E, 0x0B)),
    ("Pharmacy", "Dispense prescribed medicines, manage medicine stock", RGBColor(0x10, 0xB9, 0x81)),
]

for i, (role, desc, color) in enumerate(roles):
    top = Inches(2.1 + i * 0.95)
    add_shape(slide, Inches(1.1), top, Inches(11), Inches(0.8), LIGHT_GRAY, corner_radius=0.03)
    add_accent_bar(slide, Inches(1.1), top + Inches(0.15), Inches(0.06), Inches(0.5), color)
    add_text_box(slide, Inches(1.4), top + Inches(0.1), Inches(2), Inches(0.6),
                 role, font_size=18, color=DARK, bold=True)
    add_text_box(slide, Inches(3.5), top + Inches(0.15), Inches(8.3), Inches(0.6),
                 desc, font_size=15, color=GRAY)


# =============================================
# SLIDE 9: Database Design
# =============================================
slide = prs.slides.add_slide(prs.slide_layouts[6])
add_section_header(slide, "Database Design", None, 9)

placeholder = add_shape(slide, Inches(1.5), Inches(2.2), Inches(10.3), Inches(4.0), LIGHT_GRAY, corner_radius=0.03)
add_text_box(slide, Inches(1.5), Inches(3.5), Inches(10.3), Inches(1.0),
             "[Insert ER Diagram Here]",
             font_size=20, color=GRAY, alignment=PP_ALIGN.CENTER)

db_info = [
    "24+ database tables designed with proper relationships",
    "Key entities: Users, Products, Orders, Appointments, Prescriptions, Medicines, Pets"
]
add_bullet_list(slide, Inches(1.5), Inches(6.3), Inches(10), Inches(0.8), db_info, font_size=14, color=GRAY)


# =============================================
# SLIDE 10: Use Case Overview
# =============================================
slide = prs.slides.add_slide(prs.slide_layouts[6])
add_section_header(slide, "Use Case Overview", None, 10)

placeholder = add_shape(slide, Inches(1.5), Inches(2.2), Inches(10.3), Inches(3.5), LIGHT_GRAY, corner_radius=0.03)
add_text_box(slide, Inches(1.5), Inches(3.3), Inches(10.3), Inches(1.0),
             "[Insert Use Case Diagram Here]",
             font_size=20, color=GRAY, alignment=PP_ALIGN.CENTER)

uc_info = [
    "5 actors: Customer, Admin, Vet, Cashier, Pharmacy",
    "7 subsystems: Authentication, E-Commerce, Appointment, Clinic, Pharmacy, Administration, Shared",
    "Covers complete workflows from shopping to prescription dispensing"
]
add_bullet_list(slide, Inches(1.5), Inches(5.8), Inches(10), Inches(1.5), uc_info, font_size=14, color=GRAY)


# =============================================
# SLIDES 11-16: Demo Screenshots
# =============================================
demo_slides = [
    (11, "Demo — Customer: Shopping", "E-Commerce Module", [
        "Homepage with featured products and categories",
        "Product browsing with filters and search",
        "Detailed product view with customer reviews",
        "Shopping cart with quantity management",
        "Secure checkout with Stripe payment",
        "Order confirmation with tracking"
    ]),
    (12, "Demo — Customer: Appointments", "Appointment Booking Flow", [
        "Step-by-step appointment booking process",
        "Select services needed for the pet",
        "Choose preferred veterinarian",
        "Pick available date and time slot",
        "Booking confirmation with queue number"
    ]),
    (13, "Demo — Admin Panel", "System Administration", [
        "Dashboard with key statistics and widgets",
        "Product management (CRUD operations)",
        "Order management with status tracking",
        "User and role management",
        "Medicine and stock management"
    ]),
    (14, "Demo — Vet Panel", "Veterinary Consultation", [
        "Today's appointments with patient queue",
        "Consultation view with pet and owner details",
        "Add services performed during consultation",
        "Write digital prescriptions with medicine selection",
        "Record vaccinations"
    ]),
    (15, "Demo — Cashier Panel", "Billing & Payment Collection", [
        "Dashboard showing pending payments and daily collection stats",
        "Detailed bill view (channeling fee + services + medicines)",
        "One-click payment collection (Cash / Card POS / Bank Transfer)",
        "Auto-triggers prescription to pharmacy after payment"
    ]),
    (16, "Demo — Pharmacy Panel", "Medicine Dispensing", [
        "Pending prescriptions with item count and progress",
        "Per-item medicine dispensing with batch and expiry tracking",
        "Automatic stock deduction on dispensing",
        "Low stock and out of stock alerts"
    ]),
]

for num, title, subtitle, items in demo_slides:
    slide = prs.slides.add_slide(prs.slide_layouts[6])
    add_section_header(slide, title, subtitle, num)

    # Screenshot placeholder
    placeholder = add_shape(slide, Inches(6.5), Inches(2.0), Inches(5.8), Inches(4.5), LIGHT_GRAY, corner_radius=0.03)
    add_text_box(slide, Inches(6.5), Inches(3.8), Inches(5.8), Inches(1.0),
                 "[Insert Screenshot]",
                 font_size=18, color=GRAY, alignment=PP_ALIGN.CENTER)

    # Bullet points on left
    add_bullet_list(slide, Inches(1.1), Inches(2.2), Inches(5.0), Inches(5.0), items, font_size=16)


# =============================================
# SLIDE 17: Key Features
# =============================================
slide = prs.slides.add_slide(prs.slide_layouts[6])
add_section_header(slide, "Key Features", None, 17)

features = [
    ("Stripe Payments", "Secure online payments for product orders"),
    ("Role-Based Access", "5 distinct user roles with dedicated panels"),
    ("Queue Management", "Automated appointment queue numbering"),
    ("Email Verification", "Secure customer registration"),
    ("Digital Prescriptions", "End-to-end flow: Vet → Cashier → Pharmacy"),
    ("Stock Management", "Real-time medicine stock tracking with alerts"),
    ("Review System", "Product and vet reviews by customers"),
]

for i, (feat, desc) in enumerate(features):
    col = i % 2
    row = i // 2
    left = Inches(1.1 + col * 5.8)
    top = Inches(2.1 + row * 1.2)
    card = add_shape(slide, left, top, Inches(5.4), Inches(1.0), LIGHT_GRAY, corner_radius=0.03)
    add_text_box(slide, left + Inches(0.3), top + Inches(0.1), Inches(4.8), Inches(0.4),
                 feat, font_size=16, color=DARK, bold=True)
    add_text_box(slide, left + Inches(0.3), top + Inches(0.5), Inches(4.8), Inches(0.4),
                 desc, font_size=13, color=GRAY)


# =============================================
# SLIDE 18: Testing Summary
# =============================================
slide = prs.slides.add_slide(prs.slide_layouts[6])
add_section_header(slide, "Testing Summary", None, 18)

# Stats cards
stats = [
    ("25", "Test Cases", PRIMARY),
    ("100%", "Pass Rate", SECONDARY),
    ("3", "Browsers Tested", RGBColor(0x8B, 0x5C, 0xF6)),
    ("7", "Viewports Tested", RGBColor(0xF5, 0x9E, 0x0B)),
]

for i, (value, label, color) in enumerate(stats):
    left = Inches(1.1 + i * 3.0)
    card = add_shape(slide, left, Inches(2.3), Inches(2.6), Inches(1.8), LIGHT_GRAY, corner_radius=0.05)
    add_shape(slide, left, Inches(2.3), Inches(2.6), Inches(0.06), color)
    add_text_box(slide, left, Inches(2.6), Inches(2.6), Inches(0.8),
                 value, font_size=40, color=color, bold=True, alignment=PP_ALIGN.CENTER)
    add_text_box(slide, left, Inches(3.4), Inches(2.6), Inches(0.5),
                 label, font_size=14, color=GRAY, alignment=PP_ALIGN.CENTER)

testing_details = [
    "Agile Testing Methodology applied throughout development",
    "Functional testing across 12 modules (E-Commerce, Appointments, Vet, Cashier, Pharmacy, etc.)",
    "Compatibility testing: Chrome, Firefox, Edge — all passed",
    "Responsiveness testing: 1920px to 320px — all viewports working correctly"
]
add_bullet_list(slide, Inches(1.1), Inches(4.5), Inches(11), Inches(2.5), testing_details, font_size=16)


# =============================================
# SLIDE 19: Challenges & Lessons Learned
# =============================================
slide = prs.slides.add_slide(prs.slide_layouts[6])
add_section_header(slide, "Challenges & Lessons Learned", None, 19)

# Two columns
add_text_box(slide, Inches(1.1), Inches(2.1), Inches(5), Inches(0.5),
             "Challenges", font_size=20, color=PRIMARY, bold=True)
challenges = [
    "Designing complex role-based workflows (Vet → Cashier → Pharmacy)",
    "Integrating Stripe payment gateway with proper error handling",
    "Managing appointment queue system with real-time updates",
    "Building 5 separate Filament panels with different permissions"
]
add_bullet_list(slide, Inches(1.1), Inches(2.7), Inches(5.2), Inches(4.0), challenges, font_size=15)

add_text_box(slide, Inches(7), Inches(2.1), Inches(5), Inches(0.5),
             "Lessons Learned", font_size=20, color=SECONDARY, bold=True)
lessons = [
    "Importance of thorough database design before development",
    "Filament PHP significantly speeds up admin panel development",
    "Role-based access requires careful planning from the start",
    "Testing early and often prevents major issues later"
]
add_bullet_list(slide, Inches(7), Inches(2.7), Inches(5.5), Inches(4.0), lessons, font_size=15)


# =============================================
# SLIDE 20: Future Enhancements
# =============================================
slide = prs.slides.add_slide(prs.slide_layouts[6])
add_section_header(slide, "Future Enhancements", None, 20)

enhancements = [
    "Mobile Application — React Native app for customers",
    "SMS Notifications — Appointment reminders and order updates",
    "AI Chatbot — Pet health advice and product recommendations",
    "Multi-Branch Support — Manage multiple pet shop locations",
    "Inventory Alerts — Automated low stock notifications",
    "Customer Loyalty Program — Points and rewards system",
    "Online Vet Consultations — Video call feature for remote consultations"
]
add_bullet_list(slide, Inches(1.1), Inches(2.2), Inches(11), Inches(5.0), enhancements, font_size=18)


# =============================================
# SLIDE 21: Conclusion
# =============================================
slide = prs.slides.add_slide(prs.slide_layouts[6])
add_section_header(slide, "Conclusion", None, 21)

conclusions = [
    "Successfully built an integrated pet shop and veterinary clinic management system",
    "All project objectives were achieved within the development timeline",
    "The system streamlines operations from product sales to prescription dispensing",
    "Role-based panels ensure each staff member has the right tools for their job",
    "The platform is scalable and ready for future enhancements"
]
add_bullet_list(slide, Inches(1.1), Inches(2.2), Inches(11), Inches(4.5), conclusions, font_size=18)


# =============================================
# SLIDE 22: Thank You
# =============================================
slide = prs.slides.add_slide(prs.slide_layouts[6])
add_bg(slide, DARK)

add_shape(slide, Inches(0), Inches(0), Inches(0.15), SLIDE_H, PRIMARY)
add_shape(slide, Inches(0), Inches(0), SLIDE_W, Inches(0.06), SECONDARY)
add_shape(slide, Inches(0), Inches(7.44), SLIDE_W, Inches(0.06), SECONDARY)

add_text_box(slide, Inches(2), Inches(2.2), Inches(9.3), Inches(1.0),
             "Thank You!", font_size=54, color=WHITE, bold=True, alignment=PP_ALIGN.CENTER)

add_shape(slide, Inches(5.2), Inches(3.4), Inches(3), Inches(0.03), SECONDARY)

add_text_box(slide, Inches(2), Inches(3.8), Inches(9.3), Inches(0.8),
             "Questions?", font_size=28, color=SECONDARY, alignment=PP_ALIGN.CENTER)

add_text_box(slide, Inches(2), Inches(5.0), Inches(9.3), Inches(0.4),
             "GitHub: [Your GitHub Link]", font_size=16, color=RGBColor(0xBB, 0xBB, 0xBB), alignment=PP_ALIGN.CENTER)
add_text_box(slide, Inches(2), Inches(5.5), Inches(9.3), Inches(0.4),
             "Email: [Your Email]", font_size=16, color=RGBColor(0xBB, 0xBB, 0xBB), alignment=PP_ALIGN.CENTER)


# Save
output_path = r"c:\Users\Kanishka\Desktop\pet-shop\report\PetCare-Presentation.pptx"
prs.save(output_path)
print(f"Presentation saved to: {output_path}")
print(f"Total slides: {len(prs.slides)}")
