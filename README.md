# ⚡ SurgeIQ — SaaS Analytics Dashboard

<p align="center">
  <img src="https://img.shields.io/badge/PHP-8.2-777BB4?style=for-the-badge&logo=php&logoColor=white"/>
  <img src="https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white"/>
  <img src="https://img.shields.io/badge/Apache-XAMPP-FB7A24?style=for-the-badge&logo=apache&logoColor=white"/>
  <img src="https://img.shields.io/badge/Chart.js-4.4-FF6384?style=for-the-badge&logo=chartdotjs&logoColor=white"/>
  <img src="https://img.shields.io/badge/CSS3-Custom_Design-1572B6?style=for-the-badge&logo=css3&logoColor=white"/>
</p>

<p align="center">
  A full-featured SaaS analytics dashboard built with a custom PHP MVC framework — no Laravel, no Symfony, no bloat. Just clean architecture, real-time data, and a beautiful dark UI.
</p>

---

## 📸 Preview

| Landing Page | Dashboard | Revenue |
|---|---|---|
| ![Landing](https://via.placeholder.com/300x180/0f1117/6c63ff?text=Landing+Page) | ![Dashboard](https://via.placeholder.com/300x180/0f1117/6c63ff?text=Dashboard) | ![Revenue](https://via.placeholder.com/300x180/0f1117/6c63ff?text=Revenue) |

---

## 🚀 Features

### 📊 Analytics & Reporting
- **Real-time Dashboard** — Live MRR, ARR, active users, churn rate, and bounce rate stats
- **Revenue Tracking** — MRR growth charts, ARR projections, ARPU, and outstanding invoices
- **Analytics Page** — Daily visitors, signups, revenue trends, funnel analysis, top traffic sources
- **Interactive Charts** — Line, bar, and doughnut charts powered by Chart.js 4.4

### 👥 Customer Management
- Full customer table with search, filter by plan/status, and pagination
- Add, edit, and delete customers via AJAX modals (no page reload)
- Customer fields: name, email, plan, MRR, country, status, join date
- Status badges: Active, Trial, Churned, Paused

### 🛒 Orders & Products
- Order lifecycle tracking — Pending → Shipped → Delivered → Cancelled
- Product catalog with categories (Subscription, Add-on, One-time)
- Per-product subscriber counts and revenue data

### 💳 Revenue & Invoices
- Invoice table with status filtering (Paid, Pending, Overdue, Cancelled)
- Revenue by plan breakdown (donut chart)
- AJAX invoice filter — no page reload

### 🔔 Smart Notifications
- Real-time notification panel (slide-in from sidebar)
- Mark individual or all notifications as read
- Notification types: success, info, warning with color-coded icons
- Unread badge count in sidebar

### ⚙️ Settings
- **Profile** — Update name and email with live sidebar refresh
- **Notifications** — Toggle preferences for signups, churn, milestones, invoices, weekly digest
- **Billing** — Plan overview and card management UI
- **Integrations** — Connect/disconnect Slack, Google Analytics, Mailchimp, Stripe, Zapier
- **Appearance** — Live theme switching (Dark / Light / System) + 5 accent color options, persisted to DB

### 🛡️ Security
- Change password with current password verification
- Two-Factor Authentication UI (Authenticator App + SMS Backup)
- Active sessions viewer with "Revoke All Others" action
- Login history log

### 🔐 Authentication
- Secure login with AJAX (no page reload)
- CSRF token protection on all POST requests
- Brute-force protection — lockout after 5 failed attempts (15 min)
- Remember Me — 30-day persistent cookie with SHA-256 hashed token
- Session fixation protection — ID regeneration every 30 min
- Idle timeout — auto logout after 30 min inactivity

### 🌐 Landing Page
- Full marketing landing page at `/`
- Sticky nav, hero with animated badge, stats bar
- Features grid, product preview mockup, pricing cards, testimonials, CTA section
- Auto-redirects logged-in users to dashboard

---

## 🛠️ Tech Stack

| Layer | Technology |
|---|---|
| **Language** | PHP 8.2 |
| **Architecture** | Custom MVC Framework (no third-party framework) |
| **Database** | MySQL 8 via PDO with prepared statements |
| **Frontend** | Vanilla JS (ES6+), CSS3 Custom Properties |
| **Charts** | Chart.js 4.4.1 |
| **Fonts** | Sora + JetBrains Mono (Google Fonts) |
| **Server** | Apache 2.4 via XAMPP |
| **Security** | CSRF tokens, bcrypt passwords, session hardening |

---

## 📁 Project Structure

```
surgeiq/
├── app/
│   ├── bootstrap.php           # App initializer — loads config, helpers, libraries
│   ├── config/
│   │   └── config.php          # DB credentials, URLROOT, session constants
│   ├── controllers/
│   │   ├── Auth.php            # Login, logout, remember-me
│   │   ├── Dashboard.php       # Overview stats + activity feed
│   │   ├── Analytics.php       # Traffic, funnels, top sources
│   │   ├── Customers.php       # CRUD + AJAX modals
│   │   ├── Revenue.php         # Invoices, MRR charts
│   │   ├── Orders.php          # Order management
│   │   ├── Products.php        # Product catalog
│   │   ├── Notifications.php   # Panel + mark as read
│   │   ├── Settings.php        # Profile, appearance, notifications
│   │   ├── Security.php        # Password change, sessions
│   │   └── Home.php            # Landing page
│   ├── models/
│   │   ├── User.php            # Auth, remember tokens, login history
│   │   ├── DashboardModel.php
│   │   ├── AnalyticsModel.php
│   │   ├── CustomerModel.php
│   │   ├── RevenueModel.php
│   │   ├── OrderModel.php
│   │   ├── ProductModel.php
│   │   ├── NotificationModel.php
│   │   ├── SecurityModel.php
│   │   └── SettingsModel.php
│   ├── views/
│   │   ├── layouts/
│   │   │   ├── header.php      # <head>, Chart.js, theme injection
│   │   │   ├── sidebar.php     # Nav, user popup, topbar
│   │   │   └── footer.php      # Modals, toasts, scripts
│   │   ├── auth/login.php
│   │   ├── home/index.php      # Landing page
│   │   ├── dashboard/index.php
│   │   ├── analytics/index.php
│   │   ├── customers/index.php
│   │   ├── revenue/index.php
│   │   ├── orders/index.php
│   │   ├── products/index.php
│   │   ├── notifications/index.php
│   │   ├── settings/index.php
│   │   └── security/index.php
│   ├── helpers/
│   │   └── SessionHelper.php   # Auth guards, CSRF, flash, redirect, sanitize
│   └── libraries/
│       ├── Core.php            # URL routing
│       ├── Controller.php      # Base controller (model loader, view renderer)
│       └── Database.php        # PDO wrapper
├── public/
│   ├── index.php               # Entry point
│   ├── .htaccess               # Rewrite rules
│   ├── css/
│   │   ├── style.css           # Main dashboard stylesheet
│   │   └── landing.css         # Landing page stylesheet
│   └── js/
│       └── main.js             # AJAX helpers, modals, toasts, UI interactions
├── sql/
│   └── surgeiq.sql             # Full database schema + seed data
└── .htaccess                   # Root rewrite to public/
```

---

## ⚙️ Installation

### Requirements
- XAMPP (PHP 8.2+, Apache, MySQL)
- `mod_rewrite` enabled

### Steps

**1. Clone the repo**
```bash
git clone https://github.com/noicaromike/surgeiq.git
cd surgeiq
```

**2. Place in XAMPP htdocs**
```
C:\xampp\htdocs\surgeiq\
```

**3. Import the database**
- Open phpMyAdmin → `http://localhost/phpmyadmin`
- Create a database named `cleanmvc`
- Import `sql/surgeiq.sql`

**4. Configure**

Edit `app/config/config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'cleanmvc');
define('URLROOT', 'http://localhost:5050/surgeiq'); // adjust port if needed
```

**5. Visit the app**
```
http://localhost:5050/surgeiq
```

**Demo credentials:**
```
Email:    admin@surgeiq.io
Password: password
```

---

## 🎨 Design System

| Token | Value |
|---|---|
| Background | `#0f1117` |
| Surface | `#16181f` |
| Accent | `#6c63ff` (customizable) |
| Success | `#43e97b` |
| Danger | `#ff6584` |
| Warning | `#f9ca24` |
| Info | `#38bdf8` |
| Font | Sora (UI) + JetBrains Mono (code/numbers) |

---

## 📄 License

MIT — free to use, modify, and distribute.

---

<p align="center">Built with ❤️ by <a href="https://github.com/noicaromike">Dev Mike</a></p>
