# EduSkill Marketplace System (EMS)
**BIT210 Web Programming — Semester 3, 2023**

A full-stack web application built with HTML5, CSS3, Bootstrap 5, JavaScript, PHP 8, and MySQL.

---

## Group Members

| Name | Student ID | Role |
|------|-----------|------|
| Prashant Thapa | e2300564 | Front-end Lead — Registration & Auth (UC1) |
| Sayam Man Shrestha | E2400010 | Full-stack — Officer Dashboard & Analytics (UC2, UC6) |
| Sukriya Khatri | TBC | Full-stack — Courses, Enrolment & Review (UC3, UC4, UC5) |

---

## Installation (XAMPP)

1. Extract this folder into `C:\xampp\htdocs\`
2. Start **Apache** and **MySQL** in XAMPP Control Panel
3. Open `http://localhost/phpmyadmin`
   - Create database: `ems_db`
   - Click **Import** → select `database/ems_db.sql` → click **Go**
4. Visit `http://localhost/WebProE2300564/`

---

## Test Accounts (password for all: `password`)

| Role | Email |
|------|-------|
| Ministry Officer | officer@ems.gov.my |
| Training Provider | provider@techskills.com |
| Learner | ahmad@learner.com |

**Mock payment card:** `4242 4242 4242 4242` · Expiry `12/26` · CVV `123`

---

## Use Cases Implemented

| UC | Feature | Files |
|----|---------|-------|
| UC1 | Register Training Provider | `provider/register.php` |
| UC2 | Review Provider Registration (Approve/Reject) | `officer/review_providers.php` |
| UC3 | Manage Courses (Add / Edit / Delete) | `provider/manage_courses.php` |
| UC4 | Enrol in Course + Payment + Receipt | `learner/enrol.php`, `learner/payment.php`, `learner/receipt.php` |
| UC5 | Rate & Review Course (1–5 stars) | `learner/review.php` |
| UC6 | View Analytics Reports | `officer/analytics.php`, `provider/reports.php` |

---

## Directory Structure

```
WebProE2300564/
├── index.php                  Landing page
├── login.php                  Login router (all roles)
├── logout.php                 Session & cookie destroy
├── assets/
│   ├── css/
│   │   ├── Prashant.css       Global, navbar, auth, hero
│   │   ├── Sayam.css          Sidebar dashboard, stat cards, tables
│   │   └── Sukriya.css        Course cards, enrolment, payment, receipt, star rating
│   ├── js/
│   │   ├── Prashant.js        Registration & login validation
│   │   ├── Sayam.js           Provider filtering, modal, analytics
│   │   └── Sukriya.js         Enrolment, payment, review validation
│   ├── images/                (Static images folder)
│   └── uploads/documents/     (Provider document uploads — auto-created)
├── provider/
│   ├── register.php           UC1
│   ├── login.php              Cookie remember-me login
│   ├── dashboard.php          Stats + recent enrolments
│   ├── manage_courses.php     UC3
│   └── reports.php            UC6 (provider-side)
├── officer/
│   ├── login.php              Cookie remember-me login
│   ├── dashboard.php          Overview stats
│   ├── review_providers.php   UC2
│   └── analytics.php          UC6 (system-wide, Chart.js)
├── learner/
│   ├── register.php           Learner self-registration
│   ├── login.php              Cookie remember-me login
│   ├── browse_courses.php     Search & filter courses
│   ├── enrol.php              UC4 — Step 1
│   ├── payment.php            UC4 — Step 2 (mock payment)
│   ├── receipt.php            UC4 — Step 3 (printable receipt)
│   ├── my_courses.php         Enrolled courses list
│   └── review.php             UC5
├── includes/
│   ├── db.php                 PDO database connection
│   ├── header.php             Navbar + CSS includes
│   └── footer.php             Footer + JS includes
└── database/
    └── ems_db.sql             Full schema + seed data
```

---

## GitHub Repository

- **Repository:** `WebProE2300564`
- **URL:** https://github.com/[YourGitHubUsername]/WebProE2300564
- **Branches:** `main` (front-end) · `backend-integration` (PHP/MySQL)
