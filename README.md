# Job & Application Tracker Portal

## Versions
- PHP 8.3.38
- Laravel 13.49.0
- Node v26.15.1
- MySQL: C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysql.exe  Ver 8.4.3 for Win64 on x86_64 (MySQL Community Server - GPL)
- Composer 2, Vue 3, Inertia, Tailwind (Breeze)

## Setup
1. `git clone https://github.com/Umul-Baneen13/placement-job-portal.git` then `cd placement-job-portal`
2. `composer install` and `npm install`
3. `cp .env.example .env` then `php artisan key:generate`
4. Create a MySQL database named `job_portal`
5. `php artisan migrate`
6. `npm run build` then `php artisan serve`

## Data policy
Synthetic seed data only. Never commit real credentials or personal data.
