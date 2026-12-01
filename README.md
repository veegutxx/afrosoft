# Afrosoft Holdings — Website Redesign & Enterprise CMS

A full-stack redesign and custom Content Management System for **Afrosoft Holdings** (`afrosoft.co.zw`), engineered with **PHP 8**, **MySQL / MariaDB (PDO)**, **Tailwind CSS v3**, **Three.js**, **GSAP**, **Lucide Icons**, and custom Tailwind-themed **SweetAlert2** dialogs.

## Design Philosophy & Brand System

- **Exact Brand Palette**: Deep Midnight Navy (`#181b4c`), Crimson Red (`#9c1c1f`), and Architectural Gray (`#939598`), with full **Light & Dark Mode** support.
- **Swiss-Grid Architectural Engineering**: Zero CSS gradients, no pill badges on subheadings, hairline 1px borders, minimal shadows, and monospaced technical telemetry (`Space Grotesk`, `Inter`, `JetBrains Mono`).
- **100vh Interactive 3D Hero Carousel**: Powered by Three.js (`assets/js/hero-canvas.js`) rendering an instanced undulating 3D voxel lattice and orthogonal orbital circuit rings with slide-triggered shockwave ripples.
- **Transparent-Before-Scroll Navbar**: Starts transparent over the hero/banners and transitions to a solid blurred surface on scroll with automatic logo switching.

## Folder-Based Routing

### Public Website
- `/` — Home (100vh Hero Carousel, 5 Core Pillars, Telemetry, Flagship Solutions, Featured Systems, Accolades, Careers CTA, AJAX Contact Form)
- `/about/` — Our Story, Corporate Timeline, Vision & Mission, Experience, Regional Offices (ZW / ZM / TZ)
- `/our-work/` — Live AJAX Category & Tech Search across all 12 Afrosoft Systems + Architecture Modal + Tech Stack Matrix
- `/our-team/` — Live AJAX Department Filter across all 20 Team Members
- `/careers/` — Live AJAX Job Search, Employment/Discipline Filters, Job Details & Online Application Modal
- `/quality-policy/` — Full ISO 9001 Quality Management System Policy & 7 Objectives
- `/contact/` — Direct Engineering Desk & AJAX Inquiry Form

### Enterprise CMS (`/admin/`)
- `/admin/` — Overview Dashboard (hatched KPI sparkline cards, weekly bar chart, Latest Updates feed, Inquiries SLA queue)
- `/admin/login/` — Administrator Authentication
- `/admin/inquiries/` — Split Inbox & Ticket Conversation Workspace (`Conversation`, `Internal Notes`, `Activity Logs`)
- `/admin/hero/` — 100vh Hero Carousel Slides Manager
- `/admin/services/` — Core Services & Flagship Solutions Manager
- `/admin/projects/` — Portfolio Systems Database with Image Upload
- `/admin/team/` — Team Member Database with Photo Upload
- `/admin/careers/` — Open Roles & Candidate Applications Pipeline
- `/admin/accolades/` — Awards & Industry Recognition Manager
- `/admin/pages/` — About Us & ISO 9001 Quality Policy Live Block Editor
- `/admin/settings/` — Global Brand, Contact, Platform Links & Social Settings

## Local Setup & Commands

1. **Configure MySQL** in `config/config.php` (or via environment variables `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`).
2. **Migrate & Seed Database** (choose either option):
   - **Option A — phpMyAdmin / MAMP (Recommended)**: Import `database/seed.sql` directly in phpMyAdmin (creates `afrosoft_cms`, all tables, and all seed data in one step).
   - **Option B — PHP CLI**:
     ```bash
     php database/seed.php
     ```
3. **Compile Tailwind CSS**:
   ```bash
   npm install
   npm run build:css
   ```
4. **Run Locally (Folder-Based Router)**:
   ```bash
   php -S 0.0.0.0:8080 router.php
   ```
   *(Apache `.htaccess` is also included for standard LAMP/cPanel deployments.)*

### Default CMS Credentials
- **URL**: `/admin/login/`
- **Email**: `admin@afrosoft.co.zw`
- **Password**: `Afrosoft@2026`
