# SMART QI Online Examination System - Deployment Guide

This document provides complete instructions for deploying the **SMART QI Online Examination System** to production environments (Docker, Linux VPS, or Traditional Shared/XAMPP hosting).

---

## 1. Environment Requirements
- **PHP:** 8.1 or higher (Extensions required: `pdo`, `pdo_mysql`, `mbstring`, `gd`, `zip`, `opcache`)
- **Web Server:** Nginx (recommended) or Apache 2.4+ (with `mod_rewrite`, `mod_headers`, `mod_deflate`, `mod_expires`)
- **Database:** MySQL 8.0+ or MariaDB 10.4+
- **SSL Certificate:** Required for HTTPS (`secure` cookies, HTTP Strict Transport Security)

---

## 2. Option A: Docker Deployment (Recommended)

The project includes an optimized Docker setup featuring PHP 8.2-FPM Alpine, Nginx Alpine, and MySQL 8.0.

### Steps:
1. Clone the repository and navigate to the project directory:
   ```bash
   cd online-exam-system
   ```
2. Copy `.env.example` to `.env` and adjust passwords if needed:
   ```bash
   cp .env.example .env
   ```
3. Build and launch all services with Docker Compose:
   ```bash
   docker compose up -d --build
   ```
4. Initialize the database seed if needed:
   ```bash
   docker exec -i smartqi_db mysql -u exam_user -pexam_pass_secure_2026 online_exam_db < database/seeds.sql
   ```
5. Access the application in your browser:
   - **URL:** `http://localhost:8080`
   - **Admin Credentials:** `admin@smartqi.com` / `Admin@123`
   - **Student Credentials:** `student@smartqi.com` / `Student@123`

---

## 3. Option B: Linux VPS (Ubuntu / Debian + Nginx + PHP-FPM)

### 1. Install Dependencies:
```bash
sudo apt update
sudo apt install -y nginx php8.2-fpm php8.2-mysql php8.2-mbstring php8.2-gd php8.2-zip php8.2-opcache mysql-server certbot python3-certbot-nginx
```

### 2. Configure Database:
```sql
CREATE DATABASE online_exam_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'exam_user'@'localhost' IDENTIFIED BY 'StrongPasswordHere!';
GRANT ALL PRIVILEGES ON online_exam_db.* TO 'exam_user'@'localhost';
FLUSH PRIVILEGES;
```
Import schema and seeds:
```bash
mysql -u exam_user -p online_exam_db < database/schema.sql
mysql -u exam_user -p online_exam_db < database/seeds.sql
```

### 3. Deploy Application Files:
```bash
sudo mkdir -p /var/www/smartqi
sudo cp -r . /var/www/smartqi/
sudo chown -R www-data:www-data /var/www/smartqi
sudo chmod -R 755 /var/www/smartqi
sudo chmod -R 775 /var/www/smartqi/storage
```

### 4. Configure Nginx:
Copy `nginx.conf` contents or create `/etc/nginx/sites-available/smartqi`:
```nginx
server {
    listen 80;
    server_name exam.yourdomain.com;
    root /var/www/smartqi/public;
    index index.php index.html;

    # Security Headers
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header Referrer-Policy "strict-origin-when-cross-origin" always;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
    }

    location ~ /\. {
        deny all;
    }
}
```
Enable site and test configuration:
```bash
sudo ln -s /etc/nginx/sites-available/smartqi /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

### 5. Setup Free SSL with Certbot:
```bash
sudo certbot --nginx -d exam.yourdomain.com
```

---

## 4. Option C: Traditional Apache / cPanel / XAMPP

1. Upload the entire project directory into your web root (or subdirectory).
2. The root `.htaccess` automatically routes all web traffic directly to `/public/` and blocks direct access to `app/`, `database/`, and `storage/`.
3. Import `database/schema.sql` and `database/seeds.sql` into phpMyAdmin.
4. Set credentials in `app/config/database.php` or provide `.env` values.

---

## 5. Security & Maintenance Checklist
- [x] Strict Session Cookie flags (`HttpOnly`, `SameSite=Lax`, `Secure` over HTTPS)
- [x] Brute-force rate limiter activated on `/login` (5 attempts per 60 seconds)
- [x] HTTP Security Headers emitted on every request (`X-Frame-Options`, `X-Content-Type-Options`, `X-XSS-Protection`)
- [x] PDO Prepared Statements enforced on all database queries (zero raw concatenation)
- [x] Input sanitization and HTML escaping (`htmlspecialchars`) across all template output
