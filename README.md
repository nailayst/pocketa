# Pocketa — Personal Finance Management & Analytics

**Small habits. Big goals.**

Pocketa is a web-based personal finance management application designed to help students and young professionals track income, manage expenses, set monthly budgets, and understand their financial habits through interactive analytics.

## Live Demo

[Explore Pocketa](https://pocketa.ethiodeploy.app)

## Key Features

- **Dashboard:** Financial overview, balance tracking, cash flow visualization, and spending insights.
- **Transactions:** Record, edit, delete, search, and filter income and expenses.
- **Categories:** Create and manage personalized transaction categories.
- **Budgets:** Set monthly spending limits and monitor budget utilization.
- **Reports:** Analyze financial performance, export CSV files, and print financial reports.
- **Account Management:** User authentication and personal account settings.

## Application Screenshots

### Landing Page

![Landing Page](docs/screenshots/landing-page.png)

### Dashboard

![Dashboard](docs/screenshots/dashboard.png)

### Transactions

![Transactions](docs/screenshots/transactions.png)

### Categories

![Categories](docs/screenshots/categories.png)

### Budgets

![Budgets](docs/screenshots/budgets.png)

### Reports

![Reports](docs/screenshots/reports.png)

### Authentication

| Login | Register |
| --- | --- |
| ![Login](docs/screenshots/login.png) | ![Register](docs/screenshots/register.png) |

### Account Settings

![Account Settings](docs/screenshots/account-settings.png)

## Tech Stack

| Technology | Purpose |
| --- | --- |
| Laravel 12 & PHP 8.4 | Backend development |
| MySQL | Database management |
| Blade & Tailwind CSS | User interface |
| Alpine.js | Frontend interactivity |
| Chart.js | Data visualization |
| Laravel Breeze | Authentication |
| Vite | Frontend asset management |
| Git & GitHub | Version control |
| EthioDeploy | Production deployment |

## Database Design

The relational database consists of four core entities: Users, Categories, Transactions, and Budgets. Financial records are scoped to their respective users.

## Local Installation

Prerequisites: PHP 8.4 (with PDO MySQL), Composer, Node.js, npm, and MySQL.

```bash
git clone https://github.com/nailayst/pocketa.git
cd pocketa
composer install
npm install
```

Copy `.env.example` to `.env` and generate the application key:

```bash
cp .env.example .env
php artisan key:generate
```

On Windows PowerShell, use `Copy-Item .env.example .env` instead of `cp` if needed.

Create a MySQL database named `pocketa` and configure the following environment variables with your local credentials:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pocketa
DB_USERNAME=root
DB_PASSWORD=
```

Run migrations and start the application:

```bash
php artisan migrate
php artisan serve
```

In a separate terminal:

```bash
npm run dev
```

Open `http://localhost:8000` in your browser.

## Testing

```bash
php artisan test
```

## Project Documentation

- [Project Overview](docs/01-project-overview.md)
- [Requirement Analysis](docs/02-requirement-analysis.md)
- [System Design](docs/03-system-design.md)
- [UI/UX Design](docs/04-ui-ux-design.md)

## Project Status

Version 1.0 — Deployed.

An individual full-stack portfolio project covering requirement analysis, system design, database modeling, application development, testing, and production deployment.

## Author

**Naila Yustiara** — [GitHub](https://github.com/nailayst)
