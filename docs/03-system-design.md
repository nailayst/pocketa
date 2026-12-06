# System & Database Design

## System Architecture

Pocketa uses the Model-View-Controller (MVC)
architecture provided by Laravel.

- Model: Database interaction
- View: User interface
- Controller: Request handling and business logic
- Database: MySQL

## Use Case Diagram

### Guest
- View landing page
- Register
- Login

### Registered User
- View dashboard
- Manage transactions
- Manage categories
- View transaction history
- Manage profile
- Change language
- Logout

## Transaction Process Flow

```mermaid
flowchart TD
    A[Login] --> B[Open Transaction Page]
    B --> C[Fill Transaction Form]
    C --> D{Valid Data?}
    D -->|Yes| E[Save Transaction]
    D -->|No| F[Display Validation Error]
    F --> C
    E --> G[Update Dashboard]
```

## Entity Relationship Diagram

```mermaid
erDiagram
    USERS ||--o{ CATEGORIES : owns
    USERS ||--o{ TRANSACTIONS : records
    CATEGORIES ||--o{ TRANSACTIONS : classifies

    USERS {
        bigint id PK
        varchar name
        varchar email UK
        varchar password
        varchar locale
        timestamp created_at
        timestamp updated_at
    }

    CATEGORIES {
        bigint id PK
        bigint user_id FK
        varchar name
        enum type
        timestamp created_at
        timestamp updated_at
    }

    TRANSACTIONS {
        bigint id PK
        bigint user_id FK
        bigint category_id FK
        decimal amount
        date transaction_date
        varchar description
        timestamp created_at
        timestamp updated_at
    }
```

## Database Schema

| Table | Purpose |
|---|---|
| users | User accounts and preferences |
| categories | Income and expense categories |
| transactions | Financial transaction records |

## Data Dictionary

| Attribute | Description |
|---|---|
| user_id | Record owner |
| category_id | Transaction category |
| amount | Transaction amount in IDR |
| type | Income or expense |
| locale | User language preference |
| transaction_date | Actual transaction date |
| created_at | Record creation time |
| updated_at | Last modification time |

## Business Rules

1. Each user must have a unique email.
2. Passwords must be hashed.
3. Users can only access their own data.
4. Transaction amounts must be greater than zero.
5. Every transaction requires a valid category.
6. Categories must belong to the authenticated user.
7. Balance equals total income minus total expenses.
8. Categories in use cannot be deleted or change type.
9. Dashboard values reflect current transaction data.
10. The default currency is IDR.
11. Supported languages are Indonesian and English.

## Future Database Entities
- budgets
- saving_goals
