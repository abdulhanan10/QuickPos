# QuickPOS — CS4002 Semester Project

Responsive PHP marketing landing page for **QuickPOS**, a fictional Point of Sale (POS) product, built for **FAST-NUCES Chiniot-Faisalabad Campus — CS4002 Fundamentals of Software Project Management** (Instructor: Ms. Maham Saleem).

## Group Information
- **Group ID:** `QP-22F3444-22F8762`
- **Muhammad Abdul Hanan Nadeem** — `22F-8762` (GitHub: [@abdulhanan10](https://github.com/abdulhanan10))
- **Muhammad Abdullah** — `22F-3444`

## Project Links
- **GitHub Repository:** https://github.com/abdulhanan10/QuickPos
- **Jira Project (`KAN`):** https://quick-pos.atlassian.net/jira/software/projects/KAN/boards/2

## Technologies Used
- **Backend:** PHP 8.2 (`session`, `filter_var`, `htmlspecialchars`, Post/Redirect/Get pattern)
- **Frontend:** Semantic HTML5, custom responsive CSS3 (Grid, Flexbox, CSS variables), vanilla JavaScript
- **Testing:** Executable PHP CLI validation test suite (`tests/contact_validation_test.php`)
- **Project Management & CI:** Jira Software, GitHub Pull Requests, GitHub Actions (`ubuntu-latest`, PHP 8.2)
- **No paid services, database, email server, or payment gateway required.**

## Features & Required Sections
1. **Navigation & Header** — Sticky glassmorphic header with QuickPOS SVG brand logo, section anchors (`Features`, `Pricing`, `Contact`), `Sign up` CTA, and accessible mobile menu toggle.
2. **Hero Section** — Value proposition headline, subheading, `Get started` / `Explore features` CTAs, trust highlights, and a responsive POS terminal dashboard mockup with KPIs, 7-day bar chart, and recent order rows.
3. **Features Section** — Four feature cards with inline SVG icons (`Smart Inventory`, `Clear Analytics`, `Customer Records`, `Connected Workflow`).
4. **Pricing Section** — Three plans (`Basic`, `Pro` — Most Popular, `Enterprise`) with feature checklists and CTAs that scroll to the contact form and pre-fill the selected plan inquiry.
5. **Contact Form & Server-Side Validation** — POST form (`Name`, `Email`, `Message`) validated on the server in `src/contact_validation.php`. Invalid submissions preserve safe user input and render per-field + summary errors. Valid submissions use **Post/Redirect/Get** to redirect to `public/thank-you.php` with a simulated reference ID.
6. **Footer** — QuickPOS brand, tagline, internal links, social-link placeholders (`GitHub`, `LinkedIn`, `X/Twitter`), and copyright notice.

## Repository Structure
```text
.
├── .github/
│   ├── ISSUE_TEMPLATE/bug_report.md
│   ├── pull_request_template.md
│   └── workflows/ci.yml
├── docs/
│   ├── jira-backlog.csv
│   ├── sprint-plan.md
│   ├── submission-checklist.md
│   ├── viva-preparation.md
│   └── QuickPOS_Evidence_Report_TEMPLATE.docx
├── public/
│   ├── assets/
│   │   ├── app.js
│   │   └── styles.css
│   ├── index.php
│   └── thank-you.php
├── src/
│   └── contact_validation.php
├── tests/
│   └── contact_validation_test.php
├── .gitignore
└── README.md
```

## Run Locally
Requirements: **PHP 8.2** (or compatible PHP 8.x).

From the repository root:

```bash
php -S localhost:8000 -t public
```

Open `http://localhost:8000` in your browser.
- Submit an empty form or malformed email to verify server-side validation messages.
- Submit valid details to verify redirection to `thank-you.php` with a simulated reference ID.
- Resize browser or use DevTools Device Toolbar to verify layout at `375px`, `768px`, and `1280px`.

## Run Syntax Checks & Automated Tests
Run PHP syntax linting on all `.php` files:
```bash
php -l public/index.php
php -l public/thank-you.php
php -l src/contact_validation.php
php -l tests/contact_validation_test.php
```

Run the automated contact-form validation test suite (7 test cases):
```bash
php tests/contact_validation_test.php
```

A failing assertion or PHP error returns exit code `1` and fails CI.

## Continuous Integration (GitHub Actions)
The workflow file is `.github/workflows/ci.yml`:
- **Triggers:** Pushes to `feature/**`, `bugfix/**`, and `main`; pull requests targeting `main`; manual `workflow_dispatch`.
- **Runner:** `ubuntu-latest` with `actions/checkout@v4` and `shivammathur/setup-php@v2` (PHP `8.2`).
- **Checks:**
  1. Finds every `.php` file in the repository and runs `php -l` on each.
  2. Executes `php tests/contact_validation_test.php`.

## Git & Jira Branching Workflow
- Use real Jira issue keys from project `KAN` in branch names, commit messages, and PR titles:
  ```bash
  git checkout -b feature/KAN-12-contact-validation
  git add .
  git commit -m "KAN-12: Add server-side contact validation and PRG thank-you page"
  git push -u origin feature/KAN-12-contact-validation
  ```
- Merge normal development changes via Pull Requests after peer review and passing CI checks.
