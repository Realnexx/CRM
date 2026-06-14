You can give Antigravity (or any AI coding agent) a detailed specification like this:

```text
You are a Senior Software Architect, Senior Full Stack Developer, Database Architect, UI/UX Designer, and Security Engineer.

Build a production-ready Enterprise CRM + CMS + Client Management System named:

"Reyal CRM"

Technology Stack:
- PHP 8+
- MySQL 8+
- MySQLi (NOT PDO)
- HTML5
- CSS3
- Bootstrap 5
- JavaScript
- jQuery
- AJAX
- SweetAlert2
- DataTables
- Chart.js
- PHPMailer
- Composer
- Apache/XAMPP Compatible

Architecture:
- Semi MVC Architecture
- Clean Code Principles
- SOLID Principles where applicable
- Reusable Components
- Modular Development
- OOP PHP
- Secure Coding Standards

Folder Structure:

project-root/
│
├── app/
│   ├── controllers/
│   ├── models/
│   ├── services/
│   ├── middleware/
│   ├── helpers/
│   └── validators/
│
├── config/
│   ├── database.php
│   ├── app.php
│   └── permissions.php
│
├── public/
│   ├── assets/
│   │   ├── css/
│   │   ├── js/
│   │   ├── images/
│   │   └── uploads/
│   │
│   └── index.php
│
├── routes/
│   ├── web.php
│   └── ajax.php
│
├── views/
│   ├── layouts/
│   ├── components/
│   ├── auth/
│   ├── dashboard/
│   ├── users/
│   ├── roles/
│   ├── permissions/
│   ├── clients/
│   ├── projects/
│   ├── leads/
│   ├── quotations/
│   ├── invoices/
│   ├── services/
│   ├── tickets/
│   ├── cms/
│   ├── reports/
│   └── settings/
│
├── storage/
│   ├── logs/
│   ├── backups/
│   └── temp/
│
├── vendor/
│
└── database/
    ├── migrations/
    ├── seeders/
    └── reyal_crm.sql

==================================================
SECURITY REQUIREMENTS
==================================================

Implement:

- CSRF Protection
- XSS Protection
- SQL Injection Protection
- Session Regeneration
- Session Timeout
- Login Attempt Limiter
- Account Lockout
- Password Hashing using password_hash()
- Audit Logging
- Role Permission Middleware
- Input Sanitization
- File Upload Validation
- Secure Authentication

==================================================
AUTHENTICATION MODULE
==================================================

Features:

- Login
- Logout
- Forgot Password
- Reset Password
- Remember Me
- Change Password
- Profile Management
- Login History
- Last Login Tracking
- Active Sessions

==================================================
RBAC SYSTEM
==================================================

Create complete Role Based Access Control.

Tables:

users
roles
permissions
role_permissions
user_roles

Permissions Examples:

users.view
users.create
users.edit
users.delete

roles.view
roles.create
roles.edit
roles.delete

clients.view
clients.create
clients.edit
clients.delete

projects.view
projects.create
projects.edit
projects.delete

services.view
services.create
services.edit
services.delete

tickets.view
tickets.reply
tickets.close

reports.view

settings.manage

Create Permission Middleware.

Every page must check permissions.

==================================================
ADMIN DASHBOARD
==================================================

Dashboard Widgets:

- Total Users
- Total Clients
- Active Projects
- Open Tickets
- Total Revenue
- Monthly Revenue
- Recent Activities
- Revenue Charts
- Client Growth Chart
- Lead Conversion Chart

Use Chart.js.

==================================================
USER MANAGEMENT
==================================================

Features:

- Create User
- Update User
- Delete User
- Activate User
- Suspend User
- Reset Password
- Search Users
- User Activity Logs

==================================================
ROLE MANAGEMENT
==================================================

Features:

- Create Role
- Edit Role
- Delete Role
- Assign Permissions
- Clone Role

==================================================
CLIENT MANAGEMENT
==================================================

Features:

- Client Profiles
- Contact Information
- Notes
- Documents
- Contracts
- Client Login Access

Client Details:

Company Name
Contact Person
Phone
Email
Address
Website

==================================================
SERVICE MANAGEMENT
==================================================

Features:

- Service Categories
- Service Packages
- Pricing
- Service Features
- Add-ons

Categories:

Web Development
Mobile Development
IT Support
Computer Repair
Printer Repair
Networking
Custom Systems

==================================================
CRM LEAD MANAGEMENT
==================================================

Lead Pipeline:

New Lead
Contacted
Proposal Sent
Negotiation
Won
Lost

Features:

- Lead Tracking
- Follow Ups
- Lead Notes
- Conversion Tracking

==================================================
PROJECT MANAGEMENT
==================================================

Features:

- Create Projects
- Assign Developers
- Milestones
- Tasks
- Progress Tracking
- File Uploads
- Comments

Statuses:

Planning
Development
Testing
Deployment
Completed
Cancelled

Create Kanban Board.

==================================================
QUOTATION SYSTEM
==================================================

Features:

- Quotation Builder
- Dynamic Line Items
- Tax Computation
- Discounts
- PDF Export

Statuses:

Draft
Sent
Accepted
Rejected
Expired

==================================================
INVOICE SYSTEM
==================================================

Features:

- Invoice Generation
- Payment Tracking
- Due Date Monitoring
- Balance Computation
- PDF Export

Statuses:

Paid
Partial
Unpaid
Overdue

==================================================
SUPPORT TICKET SYSTEM
==================================================

Features:

- Ticket Creation
- Ticket Replies
- Assign Staff
- Priority Levels
- Attachments

Priorities:

Low
Medium
High
Critical

Statuses:

Open
In Progress
Waiting Client
Resolved
Closed

==================================================
CMS MODULE
==================================================

Dynamic Website CMS.

Manage:

- Home Page
- About Page
- Services Page
- Contact Page

Dynamic Sections:

- Hero
- Features
- Testimonials
- FAQ
- Team Members
- Portfolio

Blog Module:

- Categories
- Tags
- Posts
- SEO Metadata

==================================================
PORTFOLIO MODULE
==================================================

Features:

- Portfolio Categories
- Screenshots
- Project Showcase
- Technologies Used

==================================================
NOTIFICATION SYSTEM
==================================================

Features:

- Real Time Notifications
- Email Notifications
- Notification Center

Events:

- New Lead
- New Client
- New Ticket
- Invoice Due
- Contract Expiry

==================================================
REPORTS MODULE
==================================================

Generate:

- Revenue Reports
- Client Reports
- Project Reports
- Service Reports
- Ticket Reports

Filters:

- Daily
- Weekly
- Monthly
- Yearly

Export:

- PDF
- Excel

==================================================
AUDIT LOGS
==================================================

Track every system action.

Fields:

- User
- Action
- Module
- IP Address
- DateTime

==================================================
SETTINGS MODULE
==================================================

Features:

General Settings
Company Information
Logo Upload
SMTP Settings
Backup Settings
Security Settings

==================================================
DATABASE
==================================================

Generate:

1. Complete Database Schema
2. Foreign Keys
3. Indexes
4. SQL File
5. Seed Data
6. Default Roles
7. Default Permissions

==================================================
UI/UX REQUIREMENTS
==================================================

Design Style:

- Modern SaaS
- Enterprise Grade
- Responsive
- Mobile Friendly
- Clean Dashboard
- Professional Admin Panel
- Dark Mode Support
- Light Mode Support

Inspired By:

- HubSpot CRM
- Zoho CRM
- Salesforce
- Bitwarden Admin
- Monday.com

==================================================
OUTPUT REQUIREMENTS
==================================================

Generate:

1. Complete Database Design
2. SQL Schema
3. Folder Structure
4. All Models
5. All Controllers
6. All Views
7. AJAX Handlers
8. Routing System
9. Authentication System
10. RBAC System
11. Middleware
12. Dashboard
13. CRUD Modules
14. Reusable Components
15. Documentation
16. Installation Guide

The system must be fully functional, production-ready, scalable, maintainable, secure, and follow clean code practices.
```

This prompt is detailed enough that Antigravity can generate the entire CRM foundation with RBAC, CMS, CRM, project management, quotations, invoicing, ticketing, and a semi-MVC architecture using PHP MySQLi.
