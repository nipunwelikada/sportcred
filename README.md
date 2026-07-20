# SportCred - Social Media Platform for Sports Professionals and Fans

A dedicated social media platform connecting sports professionals with their fans: posts, reactions, comments, follows, notifications, and admin approval workflows.

**Developed by Nipun Welikada**

## Project Structure

```
SportCred/
├── app/
│   ├── controllers/
│   │   ├── AdminController.php
│   │   ├── AuthController.php
│   │   ├── NotificationController.php
│   │   ├── PagesController.php
│   │   ├── PostController.php
│   │   ├── SearchController.php
│   │   └── UserController.php
│   ├── models/
│   │   ├── Comment.php
│   │   ├── Follow.php
│   │   ├── Notification.php
│   │   ├── PasswordReset.php
│   │   ├── Post.php
│   │   ├── Reaction.php
│   │   └── User.php
│   ├── views/
│   │   ├── admin/
│   │   │   ├── dashboard.php
│   │   │   └── pending-approvals.php
│   │   ├── auth/
│   │   │   ├── forgot-password.php
│   │   │   ├── login.php
│   │   │   ├── register.php
│   │   │   └── reset-password.php
│   │   ├── home/
│   │   │   └── feed.php
│   │   ├── layouts/
│   │   │   ├── footer.php
│   │   │   └── header.php
│   │   ├── pages/
│   │   │   ├── about.php
│   │   │   ├── contact.php
│   │   │   ├── privacy.php
│   │   │   └── terms.php
│   │   ├── post/
│   │   │   └── edit.php
│   │   ├── profile/
│   │   │   ├── edit.php
│   │   │   └── view.php
│   │   ├── search/
│   │   │   └── results.php
│   │   └── user/
│   │       ├── followers.php
│   │       └── following.php
│   └── core/
│       ├── Database.php
│       ├── Mail.php
│       ├── Router.php
│       └── Session.php
├── config/
│   ├── database.php           # DB config, reads from .env
│   ├── mail_alerts/            # PHPMailer (bundled)
│   └── pdf_alerts/             # FPDF (bundled)
├── database/
│   └── schema.sql              # Full database schema + seed data (incl. default admin account)
├── public/
│   ├── assets/
│   │   ├── css/style.css
│   │   └── js/app.js
│   ├── uploads/
│   │   ├── posts/              # Post images
│   │   └── profiles/           # Profile images
│   ├── index.php               # Main entry point & router
│   └── .htaccess               # Apache rewrite rules
├── .env                          # Environment configuration (blank — fill in your own)
├── .gitignore
└── README.md                     # This file
```

## Tech Stack

### Frontend
- **HTML5** - Semantic markup
- **CSS3** - Modern styling with animations
- **JavaScript** - Interactive features

### Backend
- **PHP 8.2** - Server-side scripting
- **MySQL** - Database
- **Apache** - Web server

## Prerequisites (Ubuntu/Debian Linux)

- PHP 8.2+ with `pdo_mysql`, `mbstring` extensions
- MySQL 5.7+ or MariaDB
- Apache Web Server 2.4+ with `mod_rewrite`, `mod_headers`, `mod_deflate`, `mod_expires` enabled

Install the basics:

```bash
sudo apt update
sudo apt install php php-mysql php-mbstring apache2 mysql-server -y
sudo a2enmod rewrite headers deflate expires
```

## 1. Get the Code

```bash
git clone https://github.com/<your-username>/sportcred.git
cd sportcred
```

## 2. Configure Environment Variables

Edit the `.env` file in the project root:

```env
APP_NAME=SportCred
APP_ENV=development
APP_URL=http://localhost:8080

DB_HOST=localhost
DB_PORT=3306
DB_NAME=sportcred_db
DB_USER=sportcuser
DB_PASS=choose_a_strong_password

SESSION_LIFETIME=7200

MAX_UPLOAD_SIZE=5242880
ALLOWED_IMAGE_TYPES=jpg,jpeg,png,gif

BASE_PATH=/var/www/sportcred
PUBLIC_PATH=/var/www/sportcred/public
UPLOAD_PATH=/var/www/sportcred/public/uploads

CONTACT_SMTP_HOST=smtp.yourprovider.com
CONTACT_SMTP_PORT=587
CONTACT_SMTP_USERNAME=your_smtp_username
CONTACT_SMTP_PASSWORD=your_smtp_password
CONTACT_SMTP_FROM_EMAIL=noreply@yourdomain.com
CONTACT_SMTP_FROM_NAME="SportCred"
CONTACT_RECIPIENT_EMAIL=you@yourdomain.com

RESET_SMTP_HOST=smtp.yourprovider.com
RESET_SMTP_PORT=587
RESET_SMTP_USERNAME=your_smtp_username
RESET_SMTP_PASSWORD=your_smtp_password
RESET_SMTP_FROM_EMAIL=noreply@yourdomain.com
RESET_SMTP_FROM_NAME="SportCred Security"
```

> For a production deployment on a real domain with HTTPS, update `APP_ENV=production` and set `APP_URL` to your domain (e.g. `https://yourdomain.com`). The default `http://localhost:8080` matches the Apache vhost in step 5.

`config/database.php` reads the DB values automatically — no code changes needed.

## 3. Set Up the MySQL Database

Log in to MySQL as root:

```bash
sudo mysql -u root -p
```

Create the database user (match what you put in `.env`):

```sql
CREATE USER 'sportcuser'@'localhost' IDENTIFIED BY 'choose_a_strong_password';
GRANT ALL PRIVILEGES ON sportcred_db.* TO 'sportcuser'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

Import the schema (creates the database, all tables, and a default admin account):

```bash
mysql -u root -p < database/schema.sql
```

The schema seeds one bootstrap account so you can log in immediately:

- **Username:** `admin`
- **Password:** `admin123`

**Change this password immediately after your first login** (Profile → Change Password), or update it directly in MySQL with a freshly generated hash:

```bash
php -r "echo password_hash('your-new-password', PASSWORD_BCRYPT), PHP_EOL;"
```

```sql
UPDATE users SET password = '<paste-the-generated-hash-here>' WHERE username = 'admin';
```

Verify the tables were created:

```bash
mysql -u sportcuser -p -e "USE sportcred_db; SHOW TABLES;"
```

## 4. File Upload Permissions

Make sure the web server can write to the upload folders:

```bash
sudo chmod -R 775 public/uploads
sudo chown -R www-data:www-data public/uploads
```

## 5. Deploy with Apache

```bash
sudo cp -r . /var/www/sportcred
sudo chown -R www-data:www-data /var/www/sportcred
sudo chmod -R 755 /var/www/sportcred
sudo chmod -R 775 /var/www/sportcred/public/uploads
```

Install the provided virtual host config, then edit `ServerName` to match your own domain/IP:

```bash
sudo nano /etc/apache2/sites-available/sportcred.conf   # set ServerName
<VirtualHost *:8080>
    ServerName your-server-ip-or-domain
    ServerAlias localhost

    DocumentRoot /var/www/sportcred/public

    <Directory /var/www/sportcred/public>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    # Logging
    ErrorLog ${APACHE_LOG_DIR}/sportcred-error.log
    CustomLog ${APACHE_LOG_DIR}/sportcred-access.log combined

    # PHP settings
    <FilesMatch \.php$>
        SetHandler application/x-httpd-php
    </FilesMatch>
</VirtualHost>
sudo a2ensite sportcred.conf
sudo systemctl reload apache2
```

Make sure Apache is listening on the port used in the vhost (**8080** by default):

```bash
grep "8080" /etc/apache2/ports.conf || echo "Listen 8080" | sudo tee -a /etc/apache2/ports.conf
sudo systemctl reload apache2
```

The bundled `public/.htaccess` already routes everything through `index.php`, denies access to dotfiles, sets upload size limits, enables gzip compression, browser caching, and basic security headers.

## 6. Verify

Visit `http://yourdomain.com:8080` (or `http://localhost:8080` locally), log in with the admin account from step 3, and change its password.

## Version

Version: 1.0
Release Date: Jan 1, 2026

## License

© Nipun Welikada. All rights reserved.

---

**Developed by Nipun Welikada**
BSc Computer Science Student, Acadia University — Wolfville, Nova Scotia, Canada