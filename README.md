<div align="center">

<img src="public/assets/images/logo_project.webp" alt="Outstanding Pabrik III" width="160">

# Outstanding Pabrik III

A web dashboard for monitoring **outstanding maintenance work orders** at Plant III of **PT Petrokimia Gresik**, built for the routine maintenance planning and control team (Candal Rutin III).

![Laravel](https://img.shields.io/badge/Laravel-9-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.0%2B-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Velzon-Bootstrap_5-7952B3?logo=bootstrap&logoColor=white)
![Status](https://img.shields.io/badge/status-completed%20(2023)-success)

</div>

---

## Overview

Plant III runs maintenance jobs across several production units (ZA, Phonska/PA, SASU, UBB, Gypsum AlF3). Each job has a work order, a scope (mechanical, electrical, instrumentation, workshop), a person in charge, a target date, and a priority. Tracking all of them in spreadsheets made it hard to see what was still outstanding, what was overdue, and what needed attention first.

**Outstanding Pabrik III** gives the team one place to record every job, update its progress, and show the current picture on a shared dashboard.

## Screenshots

| Login | Work order list |
| :---: | :---: |
| ![Login page](docs/screenshots/login.jpg) | ![Work order list](docs/screenshots/work-orders.jpg) |

## Features

- **Work order tracking**: unit, equipment, work program (routine or general), job description, WO number, scope, PIC, target date, progress, and priority (`Low`, `Medium`, `High`, `Emergency`).
- **Job status**: `Belum` (not started), `IP` (in progress), and `OK` (done), shown as color-coded badges.
- **Attachments**: upload photos and supporting documents for each job.
- **Dashboard**: charts of progress per unit and jobs per priority, plus a filtered list of jobs marked *Show*.
- **Show/Hide control**: choose which jobs appear on the shared dashboard.
- **Filters and printing**: filter by unit, status, priority, and visibility, then print the current list.
- **Drawing library**: register drawings (name, number, equipment, PDF) and keep their revision history.
- **Activity log**: every create, update, and delete is recorded with the user and the changed data.
- **Role-based access control**: *Super Admin*, *Drafter*, and *User* roles with fine-grained permissions (Spatie Permission).
- **NIK-based login**: employees sign in with their SAP employee ID (NIK).

## Tech Stack

| Layer | Technology |
| --- | --- |
| Backend | PHP 8, Laravel 9, Laravel Fortify, Sanctum |
| Architecture | Modular monolith with [`nwidart/laravel-modules`](https://github.com/nWidart/laravel-modules), Repository pattern |
| Authorization | [`spatie/laravel-permission`](https://github.com/spatie/laravel-permission) |
| Frontend | Blade, Velzon admin template (Bootstrap 5), jQuery, DataTables, Chart.js |
| Database | MySQL |
| Tooling | Composer, Yarn, Laravel Mix, Laravel Debugbar |

## Getting Started

### Prerequisites

- PHP 8.0.2 or newer
- Composer
- Node.js and Yarn (or npm)
- MySQL

### Installation

```bash
git clone https://github.com/muharienal/outstanding-work-order-monitoring.git
cd outstanding-work-order-monitoring

composer install
yarn install && yarn dev

cp .env.example .env
php artisan key:generate
```

Create a MySQL database, set its credentials in `.env`, then migrate and seed:

```bash
php artisan migrate:fresh --seed
php artisan serve
```

Open `http://127.0.0.1:8000`.

### Demo Accounts

The seeder creates these accounts. All of them use the password `password`.

| NIK | Role |
| --- | --- |
| `000000` | Super Admin |
| `DRF001`, `DRF002` | Drafter |
| `USR001`, `USR002` | User |

## Project Structure

```text
app/
├── Http/Controllers/
│   ├── ActivityLogController.php   # audit trail
│   └── LibraryController.php       # drawing library and revisions
modules/
├── Report/                # work orders: CRUD, filters, dashboard list
├── Dashboard/             # charts and layout components
├── Infrastructure/        # drawing records
├── Revision/              # revision history
├── Notivication/          # in-app notifications
├── UserManagement/        # users, profiles, account validation
├── PermissionManagement/  # roles and permissions
├── MenuManagement/        # dynamic sidebar menus
└── Setting/               # general application settings
```

## Credits

Built on the [Laravel 9 + Velzon starter](https://github.com/b0rnt0ber00t/laravel-v9-starter-velzon) by b0rnt0ber00t. The Velzon UI template is by Themesbrand.

## Author

**Muhammad Arienal Haq** ([@muharienal](https://github.com/muharienal))

---

<sub>Built for PT Petrokimia Gresik in 2023. Shared as a portfolio piece; company names, logos, and photos belong to their respective owner. All data in the screenshots is fictitious.</sub>
