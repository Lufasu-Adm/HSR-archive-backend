# 🌌 HSR Archive API

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-316192?style=for-the-badge&logo=postgresql&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)

> **The high-performance Headless CMS powering the Nexus Archive
> Wiki.**\
> Built with Laravel 11, featuring advanced JSONB data structures for
> dynamic game mechanics.

------------------------------------------------------------------------

## 🔗 Connected Frontend

This repository hosts the **Backend API**.\
To see the User Interface (Next.js), please visit the client
repository:\
👉 **[HSR-Archive-frontend
(Frontend)](https://github.com/Lufasu-Adm/HSR-archive-frontend)**

*(Replace `USERNAME_KAMU` and `HSR-archive-frontend` with your actual GitHub
username and repo name)*

------------------------------------------------------------------------

## ⚔️ Project Overview

**HSR-Archive** is a modern game database designed for *Honkai: Star
Rail*. Unlike traditional SQL schemas, this backend utilizes
**PostgreSQL JSONB** columns to store complex, variable data such as
character skills, scaling multipliers, and tier list rankings without
altering the database schema.

### Key Features 🌟

-   🚀 Optimized REST API --- delivers lightweight JSON responses
    tailored for Next.js Static Site Generation (SSG).
-   🛡️ Dynamic Schema (JSONB) --- flexible storage for Character Stats,
    Skill Scaling, and Build Recommendations.
-   🏆 Meta Tier List System --- backend support for dynamic ranking
    (SS, S, A) managed via Seeders/DB.
-   🔍 Search & Filter Logic --- efficient querying for Elements, Paths,
    and Rarities.

------------------------------------------------------------------------

## 🛠️ Tech Stack

-   **Framework:** Laravel 11\
-   **Database:** PostgreSQL (Primary)\
-   **Language:** PHP 8.2+\
-   **Tools:** Artisan, Composer

------------------------------------------------------------------------

## ⚡ Getting Started

Follow these steps to set up the backend locally.

### 1. Clone the Repository

``` bash
git clone https://github.com/Lufasu-Adm/HSR-archive-backend.git
cd HSR-archive-backend
```

### 2. Install Dependencies

``` bash
composer install
```

### 3. Environment Setup

``` bash
cp .env.example .env
php artisan key:generate
```

> **Note:** Ensure `DB_CONNECTION=pgsql` is set in your `.env` file.

### 4. Database Migration & Seeding

Populate the database with initial game data (Firefly, Acheron, Tier
Lists, etc.).

``` bash
php artisan migrate:fresh --seed
```

### 5. Run Server

``` bash
php artisan serve
```

The API will be available at:\
👉 **http://127.0.0.1:8000**

------------------------------------------------------------------------

## 📡 API Endpoints

**GET** `/api/characters`\
Retrieve all characters with Tier List data.

**GET** `/api/characters/{slug}`\
Retrieve detailed stats, skills, and build guides for a character.

------------------------------------------------------------------------

## 📤 Ekspor ke Spreadsheet

Use the "Ekspor ke Spreadsheet" button in your API dashboard to download
all character data as an Excel/Sheets-ready file.

------------------------------------------------------------------------
