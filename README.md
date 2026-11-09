# Masjid & Madrassa Funding Management System

A web-based accounting system to manage donations, funding, and student fees for a Masjid and Madrassa — built with Laravel 12, MySQL, Bootstrap 5.

---

## Purpose

This system was built to solve a real problem: tracking money coming in from multiple sources (people, boxes, groups, students) across two separate organizations — the **Masjid** and the **Madrassa** — in one clean, organized place.

Before this, records were likely kept manually or in spreadsheets. This system replaces that with a proper database-backed application that tracks every rupee, who gave it, when, and for what purpose.

---

## How It Works

### Two Organizations, One System
Everything is separated into **Masjid** and **Madrassa**. Each has its own funding types, reports, and records — but they share the same people, groups, and box locations.

### People / Funders
A central list of all donors and funders. A person can donate to Masjid, Madrassa, or both. They can also belong to a **Welfare Group**, which is a regular monthly contributor group.

### Fund Types

**Masjid:**
- Friday Fund — collected every Friday
- Welfare Fund — from Welfare Group members
- Box Fund — from donation boxes placed at shops/businesses
- Other Fund — one-time or miscellaneous donations

**Madrassa:**
- Monthly Student Fees — each student pays monthly
- Welfare Fund — Welfare Group members contributing to Madrassa
- Box Fund — same box collection concept
- Other Fund — miscellaneous
- Ramadan / Zakat Fund — Zakat, Sadaqah, Fitrana

### Groups
Groups like the **Welfare Group** have members. When recording a welfare fund transaction, you link it to the person and their group. The system tracks when each person joined.

### Students
Madrassa students are managed separately. Each student has a monthly fee. The admin can record payments individually or in bulk for the whole month at once. The system tracks paid / partial / unpaid status.

### Box Locations
Donation boxes are placed at shops and businesses. Each box has a name and location. Collections are recorded per box so you can see how much each location has contributed over time.

### Reports
Every module generates a report:
- Masjid monthly and yearly breakdown
- Madrassa monthly and yearly breakdown
- Per-person contribution history
- Per-group contribution summary
- Overall combined report with filters
- All reports can be downloaded as **PDF**

### Audit Trail
Every transaction records who created it and when. Updates are tracked. Financial records are never permanently deleted — they are voided or soft-deleted so the history is always intact.

---

## What Is Built

| Module | Status |
|--------|--------|
| Login / Authentication | ✅ Done |
| Roles & Permissions (Super Admin, Admin, Data Entry, Report Viewer) | ✅ Done |
| Dashboard with live stats | ✅ Done |
| Funders / People management | ✅ Done |
| Groups + Member management | ✅ Done |
| Masjid Funding (all 4 types) | ✅ Done |
| Madrassa Funding (all 5 types) | ✅ Done |
| Student management | ✅ Done |
| Monthly Student Fees (individual + bulk) | ✅ Done |
| Box Locations management | ✅ Done |
| All Transactions list with filters | ✅ Done |
| Masjid Reports (monthly + yearly) | ✅ Done |
| Madrassa Reports (monthly + yearly) | ✅ Done |
| Person Report | ✅ Done |
| Group Report | ✅ Done |
| Overall Combined Report | ✅ Done |
| PDF export for all 7 reports | ✅ Done |
| User management (admin users) | ✅ Done |
| Audit Logs | ✅ Done |

---

## Quick Start

**Login URL:** `http://masjid_accounts.test`

| Email | Password | Role |
|-------|----------|------|
| admin@masjid.local | admin123 | Super Admin |

---

## Tech Stack

- **Backend:** Laravel 12, PHP 8.2
- **Database:** MySQL
- **Frontend:** Bootstrap 5, Select2, Font Awesome
- **PDF:** barryvdh/laravel-dompdf
- **Permissions:** spatie/laravel-permission
