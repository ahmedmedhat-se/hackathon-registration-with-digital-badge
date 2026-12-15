# Hackathon Registration with Digital Badge

## Project Overview
A university capstone web application for managing hackathon events and
participant registrations. Participants can browse events, register, and
receive a digital badge after approval. Administrators can review
registrations and approve or reject them. Each generated badge contains
a unique verification code and can be checked through a public
verification page.

## Features
-   Participant and administrator authentication.
-   Event browsing and event registration.
-   Admin review, approval, and rejection of registrations.
-   Automatic generation of a digital badge as an HTML file after
    approval.
-   Unique code assigned to each generated badge.
-   Public badge verification page.
-   Badge download.

## Tech Stack
-   **Backend:** Pure PHP (no framework)
-   **Database:** PostgreSQL
-   **Frontend:** Bootstrap 5 via CDN, vanilla JavaScript
-   **Database access:** PHP PDO

## Project Structure
``` bash
project/
├── public/
│   ├── index.php              # Front controller / application entry point
│   └── ...                    # Public assets
├── src/
│   ├── core/
│   │   ├── Router.php
│   │   ├── Auth.php
│   │   ├── Csrf.php
│   │   └── Database.php
│   ├── controllers/
│   ├── models/
│   ├── services/
│   │   └── BadgeService.php
│   └── views/                  # PHP templates
├── database/
│   ├── schema.sql
│   └── seed.sql
├── .env                        # Local environment configuration
└── README.md
```

The application handles incoming requests through `public/index.php`.
The router dispatches requests to controllers, models handle database
operations, services contain application logic such as badge generation,
and views render PHP templates.

## Setup
### Requirements
-   PHP 8.1 or later
-   PostgreSQL
-   PHP PDO and PDO PostgreSQL extensions (`pdo` and `pdo_pgsql`)
-   A web browser
-   Composer is not required unless additional project dependencies are
    introduced.

### 1. Create the database
Create a PostgreSQL database:

``` sql
CREATE DATABASE hackathon_registration;
```

### 2. Import the database files
From the project root, run:

``` bash
psql -U postgres -d hackathon_registration -f database/schema.sql
psql -U postgres -d hackathon_registration -f database/seed.sql
```

Replace `postgres` with your PostgreSQL username if necessary. Import
`schema.sql` before `seed.sql`.

### 3. Configure environment variables
Create a `.env` file in the project root and set the database connection
values. Use the variable names expected by `src/core/Database.php`.

Example:
``` dotenv
DB_HOST=127.0.0.1
DB_PORT=5432
DB_NAME=hackathon_registration
DB_USER=postgres
DB_PASSWORD=your_database_password
```

Do not commit real credentials or production secrets to version control.

### 4. System Architecture / Design
## 4.1 ERD
```mermaid
erDiagram
    USERS ||--o{ REGISTRATIONS : "makes"
    EVENTS ||--o{ REGISTRATIONS : "receives"
    REGISTRATIONS ||--|| BADGES : "generates"

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        enum role "participant | admin"
        timestamp created_at
    }

    EVENTS {
        bigint id PK
        string title
        text description
        date event_date
        string location
        int max_participants "nullable"
        timestamp created_at
        timestamp updated_at
    }

    REGISTRATIONS {
        bigint id PK
        bigint user_id FK
        bigint event_id FK
        enum status "pending | approved | rejected"
        timestamp created_at
        timestamp updated_at
    }

    BADGES {
        bigint id PK
        bigint registration_id FK
        string badge_code UK
        timestamp issued_at
        timestamp created_at
        timestamp updated_at
    }
```

## 4.2 Request/Response Flow
```mermaid
flowchart LR
    A[Browser] -->|HTTP Request| B[public/index.php]
    B --> C[Router]
    C --> D{Auth required?}
    D -->|No| F[Controller]
    D -->|Yes| E{Logged in?}
    E -->|No| L[Redirect /login]
    E -->|Yes| F
    F --> G[Model / DB via PDO]
    G --> H[(PostgreSQL)]
    F --> I[Service if needed]
    I --> H
    F --> J[Render View]
    J -->|HTML Response| A
```

## 4.3 Security Flow
```mermaid
flowchart TD
    A[Incoming Request] --> B[Start Session]
    B --> C[CSRF Token Check on POST]
    C -->|Invalid| X[403 Abort]
    C -->|Valid| D[Sanitize Input]
    D --> E[PDO Prepared Statements]
    E --> F{SQL Injection Safe}
    F -->|Yes| G[Execute Query]
    G --> H[Escape Output with htmlspecialchars]
    H --> I[Send Response]
    I --> J[Set Security Headers]
```

## 4.4 Authentication/Authorization Flow
```mermaid
flowchart TD
    A[User] --> B{Has account?}
    B -->|No| C[Register: name/email/password]
    C --> D[Hash password, INSERT users]
    D --> E[Redirect /login]
    B -->|Yes| E
    E --> F[POST /login]
    F --> G[SELECT user by email]
    G --> H{password_verify OK?}
    H -->|No| I[Flash error, back to /login]
    H -->|Yes| J[session_regenerate_id + store user_id, role]
    J --> K{Role?}
    K -->|participant| L[Redirect /events]
    K -->|admin| M[Redirect /admin/dashboard]
```

## 4.5 Route Authorization
```mermaid
flowchart LR
    A[Route] --> B{Middleware}
    B -->|Public| C[/login /register /verify/code]
    B -->|Auth required| D[/events /my-registrations /badges/download]
    B -->|Admin only| E[/admin/*]
    E --> F{role == admin?}
    F -->|No| G[403 Forbidden]
    F -->|Yes| H[Allow]
```

## 4.6 Registration CRUD Flow
```mermaid
sequenceDiagram
    actor U as Participant
    participant R as Router
    participant C as RegistrationController
    participant M as Registration Model
    participant DB as PostgreSQL

    U->>R: POST /events/5/register
    R->>C: store(event_id=5)
    C->>C: Auth::check()
    C->>M: exists(user_id, event_id)
    M->>DB: SELECT COUNT(*)
    DB-->>M: 0
    M-->>C: false
    C->>M: create(user_id, event_id)
    M->>DB: INSERT status='pending'
    DB-->>M: id=12
    C-->>U: Redirect /my-registrations (flash success)
```

## 4.7 Business Logic - Approval → Badge Generation
```mermaid
flowchart TD
    A[Admin clicks Approve] --> B[POST /admin/registrations/12/approve]
    B --> C[Auth::requireRole admin]
    C --> D[Load registration]
    D --> E{status == pending?}
    E -->|No| F[Flash error]
    E -->|Yes| G[UPDATE status='approved']
    G --> H[BadgeService::generate]
    H --> I[Generate code: HACK-YEAR-6RAND]
    I --> J[INSERT badges]
    J --> K[Render badge_pdf view to HTML]
    K --> L[Save HTML to /public/uploads/badges/code.pdf]
    L --> M[Flash success, redirect admin]
```

## 4.8 Database Handling Flow
```mermaid
flowchart TD
    A[config/database.php] --> B[PDO DSN pgsql:host=...;dbname=...]
    B --> C[Singleton DB::conn]
    C --> D[Model methods]
    D --> E[prepare + execute]
    E --> F[(PostgreSQL)]
    F --> G[fetchAll / fetch / lastInsertId]
    G --> D
```

## 4.9 Full System Overview
```mermaid
flowchart TB
    subgraph Client
        B[Browser - HTML/CSS/Bootstrap/JS]
    end

    subgraph Server[PHP Server]
        FP[index.php Front Controller]
        RT[Router]
        MW[Auth / CSRF Middleware]
        CT[Controllers]
        MD[Models]
        SV[BadgeService]
        VW[Views]
    end

    subgraph Storage
        DB[(PostgreSQL)]
        FS[public/uploads/badges/]
    end

    B -->|HTTP| FP
    FP --> RT --> MW --> CT
    CT --> MD --> DB
    CT --> SV --> FS
    SV --> DB
    CT --> VW --> B
```

### 5. Start the development server
Run from the project root:

``` bash
php -S localhost:8000 -t public
```

Open <http://localhost:8000> in your browser.

## Demo Credentials
The seed data is expected to provide the following accounts:

  Role          Email                          Password
  ------------- ------------------------------ ------------
  Admin         `admin@hackathon.test`         `password`
  Participant   `participant@hackathon.test`   `password`

These credentials are for local demonstration only. Change or remove
them before deploying the application.

## Routes Summary
The exact route paths are defined in the application router. The
following summarizes the main route groups and expected actions:
  -------------------------------------------------------------------------------------
  Route / page                          Access                  Purpose
  ------------------------------------- ----------------------- -----------------------
  `/`                                   Public                  Browse available events

  `/login`                              Public                  Sign in

  `/register`                           Public                  Create a participant
                                                                account

  `/logout`                             Authenticated           End the current session

  `/events`                             Public                  View available events

  `/events/{id}`                        Public                  View event details

  `/events/{id}/register`               Participant             Register for an event

  `/dashboard`                          Authenticated           View the user's
                                                                dashboard and
                                                                registration status

  `/admin`                              Admin                   Open the administration
                                                                area

  `/admin/registrations`                Admin                   Review pending
                                                                registrations

  `/admin/registrations/{id}/approve`   Admin                   Approve a registration
                                                                and trigger badge
                                                                generation

  `/admin/registrations/{id}/reject`    Admin                   Reject a registration

  `/badges/{code}/verify`               Public                  Verify a badge using
                                                                its unique code

  `/badges/{code}/download`             Authorized participant  Download the generated
                                        / as configured         badge HTML file
  -------------------------------------------------------------------------------------

These entries are a functional summary, not a substitute for checking
the route definitions in `public/index.php` or the router.

## Security Notes
-   Database operations use PDO prepared statements to reduce SQL
    injection risk.
-   State-changing forms use CSRF tokens.
-   Dynamic output is escaped with `htmlspecialchars`.
-   Passwords are stored using `password_hash` and should be checked
    with `password_verify`.
-   Session IDs are regenerated after authentication.
-   Role-based route middleware restricts administrator actions to admin
    accounts.
-   Production deployments should use HTTPS, secure cookie settings,
    protected environment files, and non-demo credentials.

## Limitations / Future Work
-   Add automated unit and integration tests.
-   Add email notifications for registration decisions and badge
    issuance.
-   Add badge expiration, revocation, and administrative re-issuance.
-   Improve badge verification with rate limiting and clearer
    invalid/revoked states.
-   Add pagination, filtering, and search for events and registrations.
-   Add deployment configuration, production logging, and backup
    procedures.
-   Replace demo credentials and review authorization rules before
    production use.

## License
**PROPRIETARY LICENSE** — © 2026 Hackathon Registration with Digital Badge Team. All Rights Reserved.
This project is a university capstone project. This software and associated documentation are proprietary and confidential. No part may be reproduced, distributed, or transmitted in any form without prior written permission from the authors.