<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

# WorkTrack – Employee Management System

**WorkTrack** is a web-based Employee Management System developed using Laravel. It provides a centralized platform to manage employee information, organize departments, and monitor workforce details through an intuitive dashboard.

The project aims to simplify employee record management, reduce manual work, and make organizational information easier to maintain.

## Features

- **Dashboard:** View workforce statistics and an overview of employee information.
- **Employee Management:** Manage employee records and their details.
- **Department Management:** Create, view, update, and manage departments.
- **Employee Status:** Maintain active and inactive employee records.
- **Authentication:** Secure login and logout functionality.
- **Search and Filtering:** Easily find and manage department records.
- **User-Friendly Interface:** Clean and organized interface for easier navigation.

## Technologies Used

| Technology | Purpose |
|---|---|
| Laravel 13 | Backend framework |
| PHP | Server-side programming |
| MySQL 8.4 | Database management |
| HTML5 | Web page structure |
| CSS3 | Styling |
| Bootstrap | Responsive UI components |
| JavaScript | Frontend interactions |

## Project Structure

```text
WorkTrack/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   └── Models/
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   └── seeders/
├── public/
├── resources/
│   └── views/
├── routes/
│   └── web.php
├── storage/
├── tests/
├── .env.example
├── artisan
├── composer.json
└── package.json
```

## Installation and Setup

Follow these steps to run WorkTrack locally.

### 1. Clone the Repository

```bash
git clone https://github.com/heyly01/WorkTrack---Employee-Management-System.git
```

### 2. Navigate to the Project Directory

```bash
cd WorkTrack---Employee-Management-System
```

### 3. Install PHP Dependencies

```bash
composer install
```

### 4. Create Environment File

```bash
cp .env.example .env
```

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Configure Database

Create a MySQL database and update the following details in your `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=worktrack
DB_USERNAME=root
DB_PASSWORD=your_password
```

Replace the database credentials with your local MySQL configuration.

### 7. Run Database Migrations

```bash
php artisan migrate
```

### 8. Install Frontend Dependencies

```bash
npm install
```

### 9. Build Frontend Assets

```bash
npm run build
```

### 10. Start the Development Server

```bash
php artisan serve
```

Open the following URL in your browser:

```text
http://127.0.0.1:8000
```

## Project Objectives

- To develop a centralized employee management system.
- To simplify employee and department record management.
- To provide an organized view of workforce information.
- To improve accessibility and management of employee records.
- To gain practical experience with Laravel, PHP, and MySQL.

## Future Enhancements

- Role-based access control.
- Employee attendance management.
- Employee profile management.
- Advanced reporting and analytics.

## Author

**Helly Jain**

GitHub: [@heyly01](https://github.com/heyly01)

---

*WorkTrack – Simplifying Employee and Department Management.*
