# ServisKu — Car Service & Maintenance Management System

**ServisKu** is a full-stack web application built with **CakePHP 5.4**, **MySQL**, **Bootstrap 5.3**, **Chart.js**, and **Dompdf 3.1** for **IMS566 — Advanced Web Design Development and Content Management** at **Universiti Teknologi MARA (UiTM)**.

It digitalises the traditional paper-based automotive **Car Service Card / Maintenance Invoice** and **Windshield Service Reminder Sticker** into a centralised, Third Normal Form (3NF) database-driven platform with an **Apple-inspired minimalist UI/UX**.

---

## Group Members (UiTM — IMS566)

| No. | Full Name | Student ID | Email |
| :-: | :--- | :--- | :--- |
| 1 | **Muhammadia Bin Muslimin** | `2023674252` | `2023674252@student.uitm.edu.my` |
| 2 | **Adila Humaira Bt Ahmad Hawardy** | `2023672986` | `2023672986@student.uitm.edu.my` |
| 3 | **Moh Yassir Bin Bensaudi** | `2023652378` | `2023652378@student.uitm.edu.my` |
| 4 | **Muhammad Syahkir Bin Mohamad Rosdi** | `2023870286` | `2023870286@student.uitm.edu.my` |

---

## Key Features

- **Authentication & Role-Based Access Control (RBAC)**
  - Supports three roles: **System Admin**, **Workshop Staff** (linked to a workshop), and **Vehicle Owner** (with self-registration at `/register`).
  - CSRF protection, password hashing, and role-scoped data access across all controllers.
- **Interactive Analytics Dashboard**
  - Bento-style KPI tiles (registered vehicles, service revenue/spend, open & overdue reminders, active owners).
  - Interactive **Chart.js** monthly service revenue/spend bar chart and service category doughnut chart.
- **Vehicle Registry & History**
  - Manage cars and motorcycles linked to normalised `vehicle_models` (make, model, variant, engine CC, fuel type, transmission), road tax/insurance expiry dates, and live odometer tracking.
- **Service Cards & Itemised Spare Parts (M:N)**
  - Dynamic line-item parts builder with live subtotal and grand total calculation (`parts + labour`).
  - Automatic **unit price snapshotting** onto historical invoices so future catalogue price updates do not alter past bills.
  - Automatic vehicle odometer update and optional **auto-creation of the next maintenance reminder**.
- **Maintenance Reminders**
  - Track upcoming and overdue servicing by **date** or **mileage**, with notification (`notified_at`) and completion (`completed_at`) timestamps.
- **Multi-Criteria Reports & PDF Exports (Dompdf 3.1)**
  - Filter service records by date range, workshop, service category, vehicle plate, payment method, and warranty status.
  - Export individual **Official Service Card Invoices** and **Service & Cost Summary Reports** as printable PDFs styled to match the web interface.
- **Admin Master Data Management**
  - Full CRUD for **Workshops**, **Vehicle Models**, **Service Types**, **Parts Catalogue**, and **System Users**.
- **Apple-Inspired UI/UX Design System**
  - Clean `#f5f5f7` canvas, crisp `#ffffff` Bento cards, frosted translucent sidebar & sticky topbar, SF Pro / Inter typography with tabular numerals, Apple Blue (`#0071e3`) primary actions, soft-tinted semantic pills, integrated confirmation modals, and full desktop/tablet/mobile responsiveness.

---

## Tech Stack

| Layer | Technology |
| :--- | :--- |
| **Backend Framework** | CakePHP 5.4 (`cakephp/authentication` 4.2, `cakephp/migrations` 5.0) |
| **Runtime** | PHP >= 8.2 (tested on PHP 8.3 via Laragon) |
| **Database** | MySQL 8.x (`servisku_db`, 3NF relational schema) |
| **Frontend** | Bootstrap 5.3.3, Bootstrap Icons 1.11.3, Custom CSS Design System (`webroot/css/servisku.css`), Vanilla JS (`webroot/js/servisku.js`) |
| **Charts & PDF** | Chart.js 4.4.4, Dompdf 3.1 |

---

## Database Schema (3NF — 9 Tables)

The `servisku_db` schema is normalised to Third Normal Form (3NF):

1. `workshops` — Authorised 3S centres and independent partner workshops.
2. `users` — Vehicle owners, workshop staff (`workshop_id` FK), and admins.
3. `vehicle_models` — Make, model, variant, vehicle type, engine CC, fuel type, and transmission.
4. `vehicles` — Registered vehicles (`user_id` and `vehicle_model_id` FKs), plate, chassis, odometer, road tax & insurance expiry.
5. `service_types` — Standard service packages and recommended km/month intervals.
6. `parts` — Spare parts catalogue and default unit prices.
7. `service_records` — Service cards & invoices (`vehicle_id`, `workshop_id`, `service_type_id` FKs), labour/parts/total cost, payment method, warranty.
8. `service_record_parts` — M:N junction table storing quantity and snapshotted `unit_price` per invoice line item.
9. `reminders` — Date- and mileage-based maintenance reminders linked to vehicles and optionally originating service records.

---

## Project Structure

```text
servisku/
├── config/
│   ├── app_local.php           # Local database & security configuration
│   ├── routes.php              # Application routes (/, /login, /register, /dashboard)
│   ├── Migrations/             # CakePHP Phinx schema migrations
│   └── Seeds/ServisKuSeed.php  # Sample data seeder
├── database/
│   └── servisku_v3.sql         # Full MySQL dump (schema + seed data)
├── docs/
│   └── IMS566_ServisKu_Project_Report.md
├── src/
│   ├── Controller/             # Dashboard, Vehicles, ServiceRecords, Reminders, Reports, Admin CRUD
│   └── Model/                  # Entities & Table classes with validation and associations
├── templates/
│   ├── layout/                 # default.php, auth.php, error.php
│   ├── element/flash/          # Apple-styled flash notification banners
│   ├── Pdf/                    # service_invoice.php & service_report.php (Dompdf)
│   └── ...                     # Page templates per controller
└── webroot/
    ├── css/servisku.css        # Apple-inspired design tokens & component styles
    └── js/servisku.js          # Sidebar drawer, confirmation modal, odometer hint, parts calculator
```

---

## Local Setup & Installation

### Prerequisites
- **Laragon** (or XAMPP / WAMP) with **PHP >= 8.2**, **MySQL 8.x**, and **Composer**.

### Steps
1. **Install PHP dependencies:**
   ```powershell
   composer install
   ```
2. **Create the MySQL database:**
   Create an empty database named `servisku_db` (UTF-8 / `utf8mb4_unicode_ci`) and verify credentials in `config/app_local.php`.
3. **Populate the database (choose either option):**
   - **Option A — CakePHP Migrations & Seed (recommended):**
     ```powershell
     php bin/cake.php migrations migrate
     php bin/cake.php migrations seed --seed ServisKuSeed
     ```
   - **Option B — Import SQL Dump:**
     Import `database/servisku_v3.sql` directly into `servisku_db` using HeidiSQL, phpMyAdmin, or the MySQL CLI.
4. **Run the application:**
   - Via **Laragon** virtual host (e.g. `http://servisku.test` or `http://localhost/ServisKu/servisku`), or
   - Via CakePHP's built-in development server:
     ```powershell
     php bin/cake.php server -H 127.0.0.1 -p 8088
     ```
     Then open `http://127.0.0.1:8088` in your browser.

---

## Demo Accounts

Default password for all seeded demo accounts: `password123`

| Role | Name | Email | Permissions |
| :--- | :--- | :--- | :--- |
| **Admin** | System Administrator | `admin@servisku.my` | Full system access + Master Data CRUD (`Workshops`, `Vehicle Models`, `Service Types`, `Parts`, `Users`) |
| **Workshop Staff** | Faizal Rosli | `faizal@servisku.my` | Manage customer vehicles, create/edit service cards & parts, reminders, reports & PDF |
| **Workshop Staff** | Hafizuddin Kamarul | `hafiz@servisku.my` | Assigned to ServisKu Auto Care Glenmarie |
| **Vehicle Owner** | Muhammadia Bin Muslimin | `2023674252@student.uitm.edu.my` | Manage own vehicles, view service history & PDF invoices, track reminders |
| **Vehicle Owner** | Adila Humaira Bt Ahmad Hawardy | `2023672986@student.uitm.edu.my` | Manage own vehicles, view service history & PDF invoices, track reminders |
| **Vehicle Owner** | Moh Yassir Bin Bensaudi | `2023652378@student.uitm.edu.my` | Manage own vehicles, view service history & PDF invoices, track reminders |
| **Vehicle Owner** | Muhammad Syahkir Bin Mohamad Rosdi | `2023870286@student.uitm.edu.my` | Manage own vehicles, view service history & PDF invoices, track reminders |

---

## Documentation

The complete project report, ERD documentation, and user manual are available in [docs/IMS566_ServisKu_Project_Report.md](docs/IMS566_ServisKu_Project_Report.md).
