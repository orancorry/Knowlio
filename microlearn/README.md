# Knowlio – Social Media Style Micro-Learning Platform

## Project Overview

Knowlio is a web-based micro-learning platform developed as part of my MSc Software Development dissertation at Queen’s University Belfast.

The purpose of the platform is to combine educational quiz-based learning with social interaction and performance tracking features to improve user engagement and support active revision techniques. The system allows educators to create quizzes while students can attempt quizzes, track their performance and interact with other users through social features.

The project was developed using the Laravel framework and follows a Model-View-Controller (MVC) architecture.

---
# Main Features

## Student Features

- Attempt quizzes
- View quiz scores and averages
- Track topic performance
- Bookmark and like quizzes
- Follow other users
- View Leaderboard
- Share quizzes with users
- Recieve quiz recommendations

---

## Educator Features

- Create and manage quizzes 
- Edit and delete quizzes
- Upload quizzes using CSV import
- Manage quiz questions and answers
- Search quizzes

---

## Admin Features

- Manage Users
- Remove inappropriate profile content 
- Access platform statistics

--

## Techologies Used

- Laravel
- PHP
- MySQL
- Blade Templates
- Tailwind CSS
- Laravel Breeze
- PHPUnit
- GitLab

---

# Installation Guide

## 1.  Clone the Repository

```bash
git clone https://gitlab.eeecs.qub.ac.uk/40258096/microlearn.git
cd microlearn
```

---
 
## 2. Install dependencies
```bash
composer install
npm install
```

## 3 Configure .env file
```bash
cp. env.example .env
```

Update the database details inside the `.env` file depending on your local MySQL setup.

Example:

```env
DB_DATABASE=microlearn
DB_USERNAME=root
DB_PASSWORD=root

```

---
## 4. Generate Application Key

```bash
php artisan key:generate
```

---

## 5. Run Database Migrations

```bash
php artisan migrate
```

---

## 6. Run Seeders

The project currently uses separate seeders which should be run individually.


```bash
php artisan db:seed --class=CategorySeeder
php artisan db:seed --class=UserSeeder
```

---

## 7. Build Frontend Files

```bash
npm run build
```

---

## 8. Run the Application

```bash
php artisan serve
```

The application should now run locally.

---
## Testing

The project includes automated feature and unit tests using Laravel’s PHPUnit framework.

Run tests using:

```bash
php artisan test
```

---

## CSV Import Format

Educators can upload quizzes using CSV files.

Required columns:
- question
- answer_a
- answer_b
- answer_c
- answer_d
- correct

---

## Author

Oran Corry

MSc Software Development

Queen’s University Belfast