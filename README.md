# Vega Dijital — Corporate Website & Admin Panel

[![Live Demo](https://img.shields.io/badge/LIVE%20DEMO-OPEN%20NOW-00D9FF?style=for-the-badge&logo=githubpages&logoColor=white)](https://mustafa-z3hir.github.io/vega-dijital-site/)


A full-stack corporate business website and management dashboard built with **PHP**, **MySQL**, and **Bootstrap 5**. Includes visitor/click analytics, contact form pipeline, IP ban & rate limiting, database backup tools, and maintenance mode controls.

## Features
- **Responsive Corporate Pages:** Home, Services, Digital Transformation, Products, Blog, Contact, KVKK/Privacy, and custom HTTP error pages (`401`, `403`, `404`, `500`, `503`).
- **Admin Dashboard (`admin/`):** Real-time visitor logs, click tracking, contact submissions with CSV export, admin role management (`SUPER_ADMIN`, `ADMIN`, `EDITOR`, `VIEWER`), IP ban list, error logs, and maintenance mode toggle.
- **Security & API (`api/`, `includes/`):** Rate limiting, honeypot spam protection, session auth, environment-based DB & SMTP configuration (`.env.example`).

## Quick Start
1. Import `database.sql` into your MySQL server.
2. Copy `.env.example` and configure your database and SMTP environment variables (or adjust local XAMPP defaults in `includes/config.php`).
3. Create your first admin account via `tools/create-first-admin.php`, then remove or protect the setup script.
4. Serve the project with Apache / XAMPP / Nginx + PHP-FPM.

## Türkçe Özet
Bootstrap 5, PHP ve MySQL tabanlı kurumsal web sitesi; ziyaretçi/tıklama analitiği, iletişim formu yönetimi, IP ban/güvenlik ve bakım modu özelliklerine sahip tam kapsamlı yönetim paneli.

## License
MIT

## Brand & Trademark Notice
The source code is licensed under MIT, however the **Vega Dijital** name, brand identity, and logos are proprietary to **Mustafa Işık** and may not be used in forks or derivative deployments without written permission.
