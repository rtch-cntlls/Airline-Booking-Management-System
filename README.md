# Skyline – Flight Booking and Airline Management System

A full-stack web application for managing flight bookings and airline operations. Designed to provide a centralized platform for flight reservations, cabin seating, fare management, and airline operations.

This academic project was developed in 2024 using Laravel, Blade, and Bootstrap 5.

## Project Information

| Detail | Description |
|---|---|
| Project Category | Full-Stack Web Application |
| Application | Flight Booking and Airline Management System |
| Developed | 2024 |
| Platform | Web |

## Technology Stack

| Technology | Purpose |
|---|---|
| Laravel 12 | Backend Framework |
| PHP 8.3 | Programming Language |
| Blade | Templating Engine |
| Bootstrap 5 | Frontend Framework |
| MySQL | Database Management |
| JavaScript | Frontend Functionality |

## Features

- Flight booking management
- Cabin seating management
- Fare and yield management
- Flight scheduling and operations
- Airline operations dashboard
- Reservation management

## Getting Started

Follow these instructions to set up and run the project locally.

### Prerequisites

Make sure the following tools are installed:

- PHP 8.3 or later
- Composer
- MySQL

### Installation

**1. Clone the repository**

```bash
git clone https://github.com/rtch-cntlls/Flight-Booking-and-Airline-Management-System.git
```

**2. Navigate to the project directory**

```bash
cd Flight Booking and Airline Management System
```

**3. Install PHP dependencies**

```bash
composer install
```

**4. Create the environment file**

```bash
cp .env.example .env
```

**5. Generate the application key**

```bash
php artisan key:generate
```

**6. Configure the database**

Create a MySQL database, then update the database configuration in your `.env` file.

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

**7. Run database migrations**

```bash
php artisan migrate
```

**8. Start the development server**

```bash
php artisan serve
```

Open the application in your browser:

```text
http://127.0.0.1:8000
```

