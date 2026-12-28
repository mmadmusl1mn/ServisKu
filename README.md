# ServisKu: Car Service & Maintenance Management System

**ServisKu** is a full-stack web application built with **CakePHP 5.4**, **MySQL**, **Bootstrap 5.3**, **Chart.js**, and **Dompdf 3.1** for **IMS566 - Advanced Web Design Development and Content Management** at **Universiti Teknologi MARA (UiTM)**.

It turns the paper **car service card / maintenance invoice** and the **windscreen reminder sticker** into an online system with one database.

---

## Group Members (UiTM - IMS566)

| No. | Full Name | Student ID | Email |
| :-: | :--- | :--- | :--- |
| 1 | **Muhammadia Bin Muslimin** | `2023674252` | `2023674252@student.uitm.edu.my` |
| 2 | **Adila Humaira Bt Ahmad Hawardy** | `2023672986` | `2023672986@student.uitm.edu.my` |
| 3 | **Moh Yassir Bin Bensaudi** | `2023652378` | `2023652378@student.uitm.edu.my` |
| 4 | **Muhammad Syahkir Bin Mohamad Rosdi** | `2023870286` | `2023870286@student.uitm.edu.my` |

---

## Key Features

- **Login and roles:** admin, workshop staff and vehicle owner. Owners can register themselves. Passwords are hashed.
- **Dashboard:** totals and Chart.js charts for the signed-in role.
- **Vehicles:** cars and motorcycles with their model, owner, mileage, road tax and insurance dates, and service history.
- **Service cards:** a form with many part lines. The server calculates the total, updates the vehicle's mileage and can create the next reminder.
- **Reminders:** due by date or by mileage, with an overdue status.
- **Reports:** filter by date, workshop, category, plate, payment method and warranty.
- **PDF export:** service invoice and service report, made with Dompdf.
- **Admin pages:** workshops, vehicle models, service types, parts and users.
- **Responsive design:** works on desktop, tablet and phone.

---

## Tech Stack

| Layer | Technology |
| :--- | :--- |
| **Backend Framework** | CakePHP 5.4 (`cakephp/authentication` 4.2, `cakephp/migrations` 5.0) |
| **Runtime** | PHP 8.3 or newer |
| **Database** | MySQL 8.x (`servisku_db`, 3NF relational schema) |
| **Frontend** | Bootstrap 5.3.3, Bootstrap Icons 1.11.3, Custom CSS Design System (`webroot/css/servisku.css`), Vanilla JS (`webroot/js/servisku.js`) |
| **Charts & PDF** | Chart.js 4.4.4, Dompdf 3.1 |

---

## Database Schema (3NF - 9 Tables)

The `servisku_db` schema is normalised to Third Normal Form (3NF):

1. `workshops` - Authorised 3S centres and independent partner workshops.
2. `users` - Vehicle owners, workshop staff (`workshop_id` FK), and admins.
3. `vehicle_models` - Make, model, variant, vehicle type, engine CC, fuel type, and transmission.
4. `vehicles` - Registered vehicles (`user_id` and `vehicle_model_id` FKs), plate, chassis, odometer, road tax & insurance expiry.
5. `service_types` - Standard service packages and recommended km/month intervals.
6. `parts` - Spare parts catalogue and default unit prices.
7. `service_records` - Service cards & invoices (`vehicle_id`, `workshop_id`, `service_type_id` FKs), labour/parts/total cost, payment method, warranty.
8. `service_record_parts` - M:N junction table storing quantity and snapshotted `unit_price` per invoice line item.
9. `reminders` - Date- and mileage-based maintenance reminders linked to vehicles and optionally originating service records.

---

## Project Structure

```text
config/          Settings, page addresses (routes.php), Migrations and Seeds
database/        servisku_phpmyadmin.sql: the 9 tables plus sample data
                 servisku_data_500.sql: more sample data, 500 records in total
docs/            ERD and workflows, report draft, screenshots
src/Controller/  One file per module: what each page does
src/Model/       Table = rules and relationships, Entity = one row
templates/       The HTML of each page, plus the PDF layouts in templates/Pdf
tests/           Automated tests
webroot/         CSS and JavaScript
```

---

## Local Setup & Installation

You need **Laragon** with **PHP 8.3 or newer**, **MySQL 8** and **Composer**. The PHP extensions `intl`, `gd`, `mbstring` and `pdo_mysql` must be on.

1. Put the project in `C:\laragon\www\` and open the Laragon Terminal inside the project folder.
2. Install the packages. This also creates your own `config/app_local.php` with Laragon's default database login:
   ```powershell
   composer install
   ```
3. Open phpMyAdmin, click **Import** and choose `database/servisku_phpmyadmin.sql`. It creates `servisku_db` with sample data. **It deletes any older ServisKu tables first.**
4. Import `database/servisku_data_500.sql` the same way. It adds more sample data, so every situation in the [table below](#accounts-for-each-situation) can be tried. It only adds rows and deletes nothing.
5. Start the app and open <http://127.0.0.1:8088> in Google Chrome:
   ```powershell
   php bin/cake.php server -H 127.0.0.1 -p 8088
   ```

The pages load Bootstrap, the icons and Chart.js from the internet, so stay online while presenting.
Before presenting, set `'debug' => false` in `config/app_local.php` to hide developer tools.

### Running the tests

Create an empty database named `servisku_test_db`, then run:

```powershell
vendor\bin\phpunit
```

---

## Demo Accounts

Default password for all seeded demo accounts: `password123`

| Role | Name | Email | Permissions |
| :--- | :--- | :--- | :--- |
| **Admin** | System Administrator | `admin@servisku.my` | Full system access + Master Data CRUD (`Workshops`, `Vehicle Models`, `Service Types`, `Parts`, `Users`) |
| **Workshop Staff** | Faizal Rosli | `faizal@servisku.my` | Manage vehicles and reminders, add and edit service cards of own workshop only, reports & PDF |
| **Workshop Staff** | Hafizuddin Kamarul | `hafiz@servisku.my` | Same as above, for another workshop |
| **Vehicle Owner** | Muhammadia Bin Muslimin | `2023674252@student.uitm.edu.my` | Manage own vehicles, view service history & PDF invoices, track reminders |
| **Vehicle Owner** | Adila Humaira Bt Ahmad Hawardy | `2023672986@student.uitm.edu.my` | Manage own vehicles, view service history & PDF invoices, track reminders |
| **Vehicle Owner** | Moh Yassir Bin Bensaudi | `2023652378@student.uitm.edu.my` | Manage own vehicles, view service history & PDF invoices, track reminders |
| **Vehicle Owner** | Muhammad Syahkir Bin Mohamad Rosdi | `2023870286@student.uitm.edu.my` | Manage own vehicles, view service history & PDF invoices, track reminders |

### Accounts for each situation

These accounts come from `database/servisku_data_500.sql`. With both files imported, the system has 500 records: 100 users, 120 vehicles, 150 service cards, 50 reminders, and the workshops, vehicle models, service types and parts they use. All people and vehicles in this file are made up. The password is also `password123`.

| Try this | Log in as | What to look for |
| :--- | :--- | :--- |
| Admin only | `aminah.admin@servisku.my` | Sees everything. The Workshop and Owner buttons are grey |
| Admin who also works at a workshop | `boonhuat.admin@servisku.my` | Can switch between Admin and Workshop view |
| Admin who also owns a car | `shahrul.admin@servisku.my` | Can switch between Admin and Owner view |
| Admin with all three views | `thivya.admin@servisku.my` | Can switch between Admin, Workshop and Owner view |
| Workshop staff who also owns a car | `zixuan@servisku.my` | Workshop view shows only the Johor Bahru workshop's service cards |
| Workshop staff only | `nurulain@servisku.my` | Can edit only the service cards of the Klang workshop |
| New staff without a workshop | `syafiqah@servisku.my` | No service cards until an admin assigns a workshop |
| Owner who also helps at a workshop | `zulkifli.noor@example.com` | Can switch between Workshop and Owner view |
| Owner with a long service history | `razak.harun@example.com` | 3 vehicles, regular services, an overdue reminder and invoices to export as PDF |
| Owner with many vehicles | `mohd.asri.deraman@example.com` | 5 vehicles and 10 service cards |
| Owner with brand new cars | `yeeteng.chong@example.com` | 2 vehicles with no service cards yet |
| Owner with no vehicle | `koh.yi.ling@example.com` | Empty lists, ready to register a first vehicle |
