# Jira Scrum Plan — QuickPOS (`KAN`)

- **Jira Project URL:** https://quick-pos.atlassian.net/jira/software/projects/KAN/boards/2
- **Jira Project Key:** `KAN`
- **GitHub Repository:** https://github.com/abdulhanan10/QuickPos
- **Group ID:** `QP-22F3444-22F8762`
- **Members:**
  - Muhammad Abdul Hanan Nadeem (`22F-8762`) — `@abdulhanan10`
  - Muhammad Abdullah (`22F-3444`)

> **Important Jira Setup Check:** Because your project key is `KAN`, verify in **Project settings → Features** that **Backlog**, **Sprints**, and **Reports** are enabled (Scrum layout), since Atlassian defaults `KAN` keys to a Kanban template without Sprint buttons.

## Epics (7 total)
1. Navigation & Header
2. Hero Section
3. Features Section
4. Pricing Section
5. Contact Form & PHP Validation
6. Footer
7. Testing & CI

## Sprint 1 — Foundation & Core UI
- **Brief reference window:** 23–29 November 2026 *(late submission approved by instructor — record actual execution dates truthfully in Jira)*
- **Sprint Goal:** Establish the shared GitHub/Jira workflow and deliver the responsive landing-page foundation: header/navigation, hero with POS mockup, and four feature cards.
- **Planned Scope:**
  - Setup task: GitHub repo, `.gitignore`, README, PR/issue templates
  - Responsive navigation links & mobile menu (`app.js`)
  - QuickPOS brand identity (SVG mark)
  - Hero product presentation & POS dashboard mockup
  - Four feature cards with inline SVG icons

## Sprint 2 — Pricing, PHP Contact Flow, Testing & CI
- **Brief reference window:** 30 November–6 December 2026 *(record actual execution dates truthfully in Jira)*
- **Sprint Goal:** Deliver pricing plans with CTA pre-fill, PHP POST contact form with server-side validation and PRG thank-you redirect, footer with social links, automated tests, GitHub Actions CI, and responsive QA fixes.
- **Planned Scope:**
  - Three pricing plans (`Basic`, `Pro`, `Enterprise`) with pre-fill JS
  - Contact form fields & server-side PHP validation (`src/contact_validation.php`)
  - Post/Redirect/Get confirmation page (`public/thank-you.php`)
  - Footer with copyright, links, and social placeholders
  - 7 automated CLI tests (`tests/contact_validation_test.php`)
  - GitHub Actions CI workflow (`.github/workflows/ci.yml`) + real fail/fix run
  - Cross-viewport QA (`375px`, `768px`, `1280px`)

## Workflow & Code Review Rules
- Status flow: `To Do → In Progress → Done`
- Move an issue to `Done` only after its branch is pushed, PR is reviewed, CI passes, and changes are merged into `main`.
- Branch naming: `feature/KAN-<num>-short-description` or `bugfix/KAN-<num>-short-description`
- Commit format: `KAN-<num>: Concise imperative summary`
- Pull Requests: At least 4 meaningful merged PRs total (2 authored by each member), reviewed by the other member before merge.

## Sprint Retrospective Templates (Fill with Real Notes After Each Sprint)

### Sprint 1 Retrospective
- **What went well:**
- **Problems encountered:**
- **One concrete improvement/action for Sprint 2:**
- **Unfinished items carried forward (if any):**

### Sprint 2 Retrospective
- **What went well:**
- **Problems encountered:**
- **One concrete improvement/action for future projects:**
- **Final status of planned items:**
