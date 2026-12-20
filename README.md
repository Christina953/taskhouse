# taskhouse

# TaskHouse

KTA25 school project for learning agile software development.

TaskHouse is a web application for a self-employed builder who currently manages project quotes, working hours and material costs in Excel. The app helps keep track of construction sites (projects), completed work, workers' hours and expenses, so it's easy to see whether a project stays within budget.

## Features (MVP)

- **Workers** – list, add, change hourly rate, delete (only if the worker has no work entries)
- **Projects** – add, edit, finish (with end date validation), delete
- **Home page** – active and finished projects in separate tables
- **Project view** – all work entries and expenses of one project
- **Work entries** – add, edit, delete; cost = hours × hourly rate saved at the time of entry, so later rate changes don't affect old entries (optional checkbox to apply the worker's new rate)
- **Expenses** – add, edit, delete (materials and services)
- **Budget summary** – budget, total spent, remaining, % used with a progress bar; over-budget shown in red; projects without a budget are supported
- **Workers summary** – hours and cost per worker on each project

All forms are validated and error messages are in Estonian.

## Tech stack

- Laravel 13, PHP 8.4
- SQLite
- Blade templates, Tailwind CSS v4 (Vite)
- Laravel Herd (local development on Windows)

## Getting started

Requirements: PHP 8.4, Composer, Node.js.

```bash
git clone https://github.com/Christina953/taskhouse.git
cd taskhouse
composer install
npm install
cp .env.example .env        # Windows: copy .env.example .env
php artisan key:generate
php artisan migrate         # creates the SQLite database
npm run build
```

Open the app via Laravel Herd at `http://taskhouse.test` or run `php artisan serve` and open `http://localhost:8000`.

## Project management

The project was managed with **Kanban** in Jira (project key `TH`, WIP limit 2). Work was split into epics (Planning, Technical foundation, MVP, Further development) and user stories. Every commit message starts with the Jira issue key (e.g. `TH-37 ...`), so commits are linked to Jira cards. MVP plan: [MVP.md](MVP.md)

## Testing

The MVP was tested manually in Chrome (20.12.2026).

**Functional tests:** 17 test cases (TC-01…TC-17) based on the requirements FR-1…FR-5, designed with equivalence partitioning and boundary value analysis (positive, negative and boundary cases). **All 17 passed.**

**Non-functional tests:** all 5 passed:
- Performance – home page with 100 projects loads in under 1 s
- Security – requests without a CSRF token are rejected (419)
- Security – user input such as `<script>` is shown as text (XSS protection)
- Usability – all pages work on a 375 px wide mobile screen
- Usability – all texts and error messages are in Estonian; numbers like `12 000,50` and `12000.50` are both accepted

**Changes made during testing:**
- Project name limit lowered from 255 to 40 characters (255 was unnecessarily long for the builder)
- "Mark as finished" button moved from the edit page to the project view, as it is a common action

## Further development

Ideas collected during development and moved out of the MVP scope:

- Planned tasks per project with status (done / not done / in progress)
- Archiving workers
- Reopening a finished project
- Locking finished projects (no new work entries or expenses)
- Icons for edit/delete buttons
- More compact project view layout
- Fix: Vite dev server sometimes doesn't load styles (workaround: `npm run build`)
