# Cyber Business Management System
### A Full-Stack Business Management Platform

A production-deployed web application designed to digitize cyber business operations through centralized business administration, product and service management, customer interactions, order processing, inventory monitoring and M-PESA mobile payment integration.

**Built with:** Laravel · PHP · MySQL/MariaDB · Tailwind CSS · JavaScript

[![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)](https://laravel.com/)
[![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3.4-06B6D4?logo=tailwindcss&logoColor=white)](https://tailwindcss.com/)
[![MySQL](https://img.shields.io/badge/Database-MySQL%2FMariaDB-4479A1?logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Status](https://img.shields.io/badge/Status-Deployed-success)](https://skillfullcomputers.co.ke/)

**Live Application:** [https://skillfullcomputers.co.ke/](https://skillfullcomputers.co.ke/)

**Developer:** Jonathan Mutinda

**Repository:** [cyber-business-management-system](https://github.com/jonathanmutinda/cyber-business-management-system)



## Application Screenshots

### 1. Public Website

The public-facing website allows customers to explore products and services, discover business information, and make inquiries or orders.

![Public Homepage](docs/images/Home%20page.png)

### 2. Administrative Dashboard

The administrative dashboard provides an overview of business operations, including products, services, customers, inquiries, orders, and other management functions.

![Admin Dashboard](docs/images/Admin%20dashboard.png)

### 3. Customer Representative Dashboard

The customer representative dashboard provides an interface for handling customer-related operations and supporting day-to-day service delivery.

![Customer Service Dashboard](docs/images/customer%20service%20dashboard.png)
---

# 1. Project Overview

## The Problem

Cyber businesses often manage multiple products, services, customer requests, orders and payments through disconnected processes.

Managing these operations manually can create challenges such as:

- Difficulty maintaining accurate product and inventory records.
- Time-consuming service and product updates.
- Disorganized customer orders and inquiries.
- Limited visibility into business operations.
- Challenges tracking outstanding customer balances.
- Fragmented payment management.

## The Solution

The Cyber Business Management System provides an integrated digital platform that connects a customer-facing business website with a centralized administrative management system.

The platform allows customers to explore products and services, submit orders and inquiries, while authorized business staff manage products, inventory, services, customers and business transactions through a backend dashboard.

The system also incorporates M-PESA payment integration to support mobile-based payment workflows.

The overall objective is to improve business organization, streamline operational workflows and provide customers with a more accessible digital experience.

---

# 2. Project Objectives

The main objectives of the project were to:

1. Digitize product and service management.
2. Centralize business operations through an administrative dashboard.
3. Provide customers with an accessible online platform.
4. Improve customer order and inquiry management.
5. Introduce inventory monitoring capabilities.
6. Support point-of-sale business transactions.
7. Integrate mobile payment functionality through M-PESA.
8. Develop a maintainable and scalable web application.

---

# 3. Software Development Lifecycle

The project was approached through a structured software development process, moving from understanding the business problem to system design, implementation, testing and deployment.

## Phase 1: Business Understanding and Requirements Analysis

The initial stage focused on understanding how a cyber business operates and identifying the challenges that could be addressed through software.

Key activities included:

- Identifying business operational challenges.
- Understanding administrator and customer requirements.
- Identifying system users and their responsibilities.
- Defining functional requirements.
- Establishing application scope and objectives.

**Deliverables:**
- Problem definition.
- Business requirements.
- Functional requirements.
- System objectives.

## Phase 2: System Analysis and Planning

Business requirements were translated into technical specifications and system workflows.

Key activities included:

- Identifying application modules.
- Defining user roles and permissions.
- Mapping business processes.
- Identifying relationships between system modules.
- Planning application architecture.
- Defining major system interactions.

**Deliverables:**
- System requirements.
- User workflows.
- Use case documentation.
- System architecture planning.

## Phase 3: UI/UX Design

The interface design focused on providing separate but connected experiences for customers and business administrators.

### Customer-Facing Interface

The public website was designed to provide:

- Clear business navigation.
- Product and service discovery.
- Organized service categories.
- Accessible customer order submission.
- Business information and contact details.
- Responsive layouts across different screen sizes.

### Administrative Interface

The administrative dashboard was designed to support:

- Business operation monitoring.
- Product and inventory administration.
- Service management.
- Customer management.
- Order and inquiry management.
- Quick access to operational modules.

**Design considerations:**
- User-centered interface design.
- Information architecture.
- Navigation hierarchy.
- Responsive interface development.
- Consistent visual design.

**Deliverables:**
- User flows.
- Interface layouts.
- Application screenshots.
- Responsive user interfaces.

## Phase 4: Database Design

A relational database structure was implemented to organize business information and maintain relationships between application modules.

The database design focused on:

- Identifying system entities.
- Defining table structures and attributes.
- Establishing primary and foreign keys.
- Defining relationships between entities.
- Maintaining data consistency.
- Implementing database migrations.

**Deliverables:**
- Database schema.
- Entity Relationship Diagram (ERD).
- Database migrations.
- Relational data structures.

## Phase 5: Application Development

The application was developed using Laravel's Model-View-Controller (MVC) architecture.

### Backend Development

- Laravel application development.
- Database integration and management.
- Authentication and authorization.
- Role-based access control.
- Product and service management.
- Customer and order management.
- Business logic implementation.
- Form validation and request handling.

### Frontend Development

- Responsive public website.
- Administrative dashboard interfaces.
- Laravel Blade templates.
- Tailwind CSS styling.
- JavaScript interactions.
- Vite asset compilation.

### Business Modules

The application brings together several business operations:

- Product management.
- Inventory management.
- Service management.
- Customer management.
- Online inquiries.
- Point of Sale (POS).
- Order management.
- Payment management.

## Phase 6: M-PESA Payment Integration

Mobile payment functionality was implemented using the Safaricom Daraja API.

The integration focuses on connecting customer payment initiation with the application's order and payment workflows.

### Payment Workflow

1. A customer initiates a payment.
2. The application sends an STK Push request.
3. The customer receives a payment prompt on their mobile phone.
4. The customer authorizes the transaction.
5. Safaricom sends a payment callback to the application.
6. The application processes the callback and updates the relevant payment information.

**Technologies:** Laravel, PHP and Safaricom Daraja API.

*Actual payment processing depends on valid API credentials, network connectivity and a publicly accessible callback endpoint.*

## Phase 7: Testing and Quality Assurance

Testing is an important part of ensuring that the application behaves according to its requirements.

The testing approach covers the following areas:

| Testing area | What is verified |
|---|---|
| Authentication | Login and access restrictions |
| Authorization | Role-based permissions |
| Product management | Product creation, updates and deletion |
| Service management | Service administration |
| Inventory | Stock information and low-stock indicators |
| Customer management | Customer records and information |
| Orders | Order creation and payment status |
| Inquiries | Customer inquiry submission and management |
| Payments | STK Push initiation and callback processing |
| Responsive design | Mobile and desktop layouts |

## Phase 8: Deployment and Implementation

The application was deployed to a production hosting environment.

Deployment activities included:

- Production environment configuration.
- Database configuration.
- Dependency installation.
- Database migration.
- Frontend asset compilation.
- File storage configuration.
- Application routing and server configuration.
- Production application verification.

**Live deployment:** [https://skillfullcomputers.co.ke/](https://skillfullcomputers.co.ke/)

---

# 4. Application Architecture

The application follows Laravel's Model-View-Controller (MVC) architectural pattern.

### Architectural Components

| Component | Responsibility |
|---|---|
| Models | Represent application entities and database relationships |
| Views | Render public and administrative interfaces |
| Controllers | Handle requests and application business logic |
| Routes | Define application endpoints |
| Middleware | Manage authentication and access restrictions |
| Database | Store application and business information |
| External API | Support M-PESA payment integration |

### System Architecture Overview

The application connects three main operational layers:

**Presentation Layer**
- Public website.
- Administrative dashboard.
- Customer-facing forms.

**Application Layer**
- Laravel controllers.
- Business logic.
- Authentication and authorization.
- Product, service, order and payment workflows.

**Data and Integration Layer**
- MySQL/MariaDB database.
- Laravel Eloquent ORM.
- Safaricom Daraja API.
- Payment callback processing.

---

# 5. Application Screenshots

The system provides two primary interfaces that work together to support customer interactions and business administration.

## 5.1 Public Website

The customer-facing website provides access to business information, products, services, document resources and online ordering functionality.

![Skillful Computers Public Website](docs/images/public-homepage.webp)

*Figure 1: Public-facing website featuring business branding, navigation, promotional content and customer order entry points.*

## 5.2 Administrative Dashboard

The administrative dashboard provides authorized staff with a centralized overview of business operations.

Key dashboard indicators include:

- Total products.
- Total services.
- Total customers.
- Online inquiries.
- Orders with outstanding balances.
- Low-stock products.

The dashboard also provides access to operational modules such as Quick Counter / POS, customer management and product administration.

![Cyber Business Management System Administrative Dashboard](docs/images/admin-dashboard.webp)

*Figure 2: Administrative dashboard displaying business performance indicators and operational navigation.*

---

# 6. Database Design

The application uses a relational database to organize business records and maintain relationships between different operational modules.

The database supports the management of products, services, customers, orders, payments and other application information.

## Database Design Considerations

- Data organization and normalization.
- Primary and foreign key relationships.
- Referential integrity.
- Relational data consistency.
- Structured database migrations.
- Maintainable database relationships.

## Entity Relationship Diagram

The Entity Relationship Diagram illustrates the database structure, entities and relationships implemented in the application.

![Cyber Business Management System Database ERD](docs/images/database-erd.png)

*Figure 3: Database Entity Relationship Diagram.*

---

# 7. Technology Stack

| Technology | Purpose |
|---|---|
| PHP | Backend programming language |
| Laravel 13 | Backend application framework |
| MySQL / MariaDB | Relational database |
| Laravel Blade | Server-rendered frontend |
| Tailwind CSS | Responsive interface styling |
| JavaScript | Frontend interactions |
| Vite | Frontend asset development and compilation |
| Safaricom Daraja API | M-PESA payment integration |
| Composer | PHP dependency management |
| npm | Frontend dependency management |
| Git | Version control |
| GitHub | Source code hosting and collaboration |

---

# 8. Security and Access Control

The application incorporates authentication and role-based authorization to control access to administrative functionality.

Security considerations include:

- Authenticated access to protected application areas.
- Role-based access restrictions.
- Server-side request validation.
- Protected application configuration.
- Environment-based database credentials.
- Separation of public and administrative functionality.

Sensitive credentials, database passwords and API secrets are maintained outside the public source code.

---

# 9. Installation and Local Development

Follow these instructions to set up the project locally.

## Prerequisites

Ensure that the following tools are installed:

- PHP 8.3 or a compatible version.
- Composer.
- Node.js and npm.
- MySQL or MariaDB.
- Git.

## Step 1: Clone the Repository

```bash
git clone https://github.com/jonathanmutinda/cyber-business-management-system.git
```

Navigate into the project directory:

```bash
cd cyber-business-management-system
```

## Step 2: Install Backend Dependencies

```bash
composer install
```

## Step 3: Install Frontend Dependencies

```bash
npm install
```

## Step 4: Configure Environment Variables

Copy the example environment file:

```bash
cp .env.example .env
```

On Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Configure your database connection in the `.env` file.

## Step 5: Generate Application Key

```bash
php artisan key:generate
```

## Step 6: Run Database Migrations

```bash
php artisan migrate
```

If database seeders are available and required, run:

```bash
php artisan db:seed
```

## Step 7: Configure Storage

```bash
php artisan storage:link
```

## Step 8: Compile Frontend Assets

```bash
npm run build
```

## Step 9: Start the Development Server

```bash
php artisan serve
```

Open the application:

```text
http://127.0.0.1:8000
```

### M-PESA Configuration

Configure the required Safaricom Daraja API credentials and callback URL using the environment configuration expected by the application.

Do not publish real API credentials or production secrets.

---

# 10. Future Improvements

Potential areas for continued development include:

- Advanced business analytics and reporting.
- Enhanced payment reconciliation.
- Improved customer order tracking.
- Expanded inventory reporting.
- Additional business automation.
- Further improvements to customer experience.

---

# 11. Project Outcomes

The project brings together several important areas of software development:

- Translating real business requirements into software functionality.
- Designing customer-facing and administrative interfaces.
- Implementing relational database structures.
- Developing backend functionality with Laravel.
- Building responsive interfaces with Tailwind CSS.
- Managing user authentication and authorization.
- Integrating third-party payment services.
- Deploying a full-stack application to a production environment.

The project demonstrates the practical application of software engineering concepts in developing a business-oriented web solution.

---

# 12. About the Developer

## Jonathan Mutinda

**Full-Stack Developer | UI/UX Designer**

I am interested in building practical digital solutions that address real-world problems through software engineering and user-centered design.

My development interests include backend engineering, frontend development, mobile application development, database design and UI/UX.

### Connect with me

- **GitHub:** [@jonathanmutinda](https://github.com/jonathanmutinda)
- **Live Project:** [Skillful Computers](https://skillfullcomputers.co.ke/)

---

*Designed and developed by Jonathan Mutinda.*

*Cyber Business Management System — Bringing business operations together through technology.*