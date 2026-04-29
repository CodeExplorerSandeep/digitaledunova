# DigitalEduNova - Installation Guide

This guide provides detailed instructions for installing DigitalEduNova on various platforms.

## Table of Contents
1. [System Requirements](#system-requirements)
2. [Quick Start Installation](#quick-start-installation)
3. [Platform-Specific Installation](#platform-specific-installation)
4. [Database Setup](#database-setup)
5. [Configuration](#configuration)
6. [Migration Scripts](#migration-scripts)
7. [Verification](#verification)
8. [Troubleshooting](#troubleshooting)

## System Requirements

### Minimum Requirements
- **PHP**: 7.4 or higher
- **MySQL**: 5.7 or higher / MariaDB 10.2+
- **Web Server**: Apache 2.4+ or Nginx 1.18+
- **RAM**: 2GB minimum
- **Disk Space**: 5GB minimum
- **PHP Extensions**:
  - PDO
  - PDO_MySQL
  - GD (for image processing)
  - MBString
  - JSON
  - OpenSSL
  - Session
  - Fileinfo

### Recommended Requirements
- **PHP**: 8.0 or higher
- **MySQL**: 8.0+ / MariaDB 10.6+
- **RAM**: 4GB or higher
- **Disk Space**: 10GB or higher

## Quick Start Installation

### Windows (XAMPP)

1. **Download and Install XAMPP**
   - Visit https://www.apachefriends.org/
   - Download XAMPP for Windows
   - Run installer with default settings
   - Start Apache and MySQL from XAMPP Control Panel

2. **Download DigitalEduNova**
   - Download the project files
   - Extract to `C:\xampp\htdocs\digitaledunova`

3. **Setup Database**
   - Open browser: http://localhost/phpmyadmin
   - Click "New" to create database
   - Name: `digitaledunova`
   - Collation: `utf8mb4_unicode_ci`
   - Click "Create"
   - Import `database.sql` file from project root

4. **Configure Application**
   - Open `C:\xampp\htdocs\digitaledunova\config.php`
   - Update database credentials if needed:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'digitaledunova');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('SITE_URL', 'http://localhost/digitaledunova');
   ```

5. **Run Migration Scripts**
   - Open command prompt
   - Navigate to project directory:
   ```cmd
   cd C:\xampp\htdocs\digitaledunova
   php add_batch_thumbnail.php
   php add_course_image_column.php
   php add_enrollments_table.php
   php add_parent_enrollment_system.php
   php add_mcq_tables.php
   php add_teacher_batch_table.php
   ```

6. **Access Application**
   - Open browser: http://localhost/digitaledunova
   - Default Admin: admin@digitaledunova.com / admin123

### Linux (Ubuntu/Debian)

1. **Install Dependencies**
   ```bash
   sudo apt update
   sudo apt install apache2 mysql-server php php-mysql php-gd php-mbstring php-json php-xml php-curl -y
   ```

2. **Setup MySQL**
   ```bash
   sudo mysql_secure_installation
   sudo mysql -u root -p
   ```
   ```sql
   CREATE DATABASE digitaledunova CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE USER 'digitaledunova'@'localhost' IDENTIFIED BY 'your_password';
   GRANT ALL PRIVILEGES ON digitaledunova.* TO 'digitaledunova'@'localhost';
   FLUSH PRIVILEGES;
   EXIT;
   ```

3. **Import Database**
   ```bash
   mysql -u digitaledunova -p digitaledunova < database.sql
   ```

4. **Deploy Application**
   ```bash
   sudo cp -r digitaledunova /var/www/
   sudo chown -R www-data:www-data /var/www/digitaledunova
   sudo chmod -R 755 /var/www/digitaledunova
   sudo chmod -R 777 /var/www/digitaledunova/uploads
   ```

5. **Configure Apache**
   ```bash
   sudo nano /etc/apache2/sites-available/digitaledunova.conf
   ```
   Add:
   ```apache
   <VirtualHost *:80>
       ServerName digitaledunova.local
       DocumentRoot /var/www/digitaledunova
       <Directory /var/www/digitaledunova>
           Options Indexes FollowSymLinks
           AllowOverride All
           Require all granted
       </Directory>
   </VirtualHost>
   ```
   ```bash
   sudo a2ensite digitaledunova.conf
   sudo systemctl restart apache2
   ```

6. **Update Configuration**
   ```bash
   sudo nano /var/www/digitaledunova/config.php
   ```
   Update with your database credentials

7. **Run Migrations**
   ```bash
   cd /var/www/digitaledunova
   sudo -u www-data php add_batch_thumbnail.php
   sudo -u www-data php add_course_image_column.php
   sudo -u www-data php add_enrollments_table.php
   sudo -u www-data php add_parent_enrollment_system.php
   sudo -u www-data php add_mcq_tables.php
   sudo -u www-data php add_teacher_batch_table.php
   ```

8. **Add to Hosts File**
   ```bash
   sudo nano /etc/hosts
   ```
   Add: `127.0.0.1 digitaledunova.local`

## Platform-Specific Installation

### macOS (Homebrew)

1. **Install Homebrew**
   ```bash
   /bin/bash -c "$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)"
   ```

2. **Install Dependencies**
   ```bash
   brew install apache2 mysql php
   brew services start apache2
   brew services start mysql
   ```

3. **Setup Database**
   ```bash
   mysql -u root
   ```
   ```sql
   CREATE DATABASE digitaledunova CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   EXIT;
   ```
   ```bash
   mysql -u root digitaledunova < database.sql
   ```

4. **Deploy Application**
   ```bash
   sudo cp -r digitaledunova /usr/local/var/www/
   sudo chown -R _www:_www /usr/local/var/www/digitaledunova
   sudo chmod -R 755 /usr/local/var/www/digitaledunova
   sudo chmod -R 777 /usr/local/var/www/digitaledunova/uploads
   ```

5. **Configure Apache**
   ```bash
   sudo nano /usr/local/etc/httpd/httpd.conf
   ```
   Uncomment: `LoadModule rewrite_module lib/httpd/modules/mod_rewrite.so`
   Add virtual host configuration

6. **Run Migrations**
   ```bash
   cd /usr/local/var/www/digitaledunova
   php add_batch_thumbnail.php
   php add_course_image_column.php
   php add_enrollments_table.php
   php add_parent_enrollment_system.php
   php add_mcq_tables.php
   php add_teacher_batch_table.php
   ```

### Docker Installation

1. **Create Dockerfile**
   ```dockerfile
   FROM php:8.0-apache
   
   RUN apt-get update && apt-get install -y \
       libpng-dev \
       libonig-dev \
       libxml2-dev \
       && docker-php-ext-install pdo_mysql gd mbstring xml
   
   COPY . /var/www/html/
   
   RUN chown -R www-data:www-data /var/www/html
   RUN chmod -R 755 /var/www/html
   RUN chmod -R 777 /var/www/html/uploads
   
   EXPOSE 80
   ```

2. **Create docker-compose.yml**
   ```yaml
   version: '3'
   services:
     web:
       build: .
       ports:
         - "80:80"
       depends_on:
         - db
       environment:
         - DB_HOST=db
         - DB_NAME=digitaledunova
         - DB_USER=root
         - DB_PASS=rootpassword
     db:
       image: mysql:8.0
       environment:
         MYSQL_ROOT_PASSWORD: rootpassword
         MYSQL_DATABASE: digitaledunova
       volumes:
         - db_data:/var/lib/mysql
         - ./database.sql:/docker-entrypoint-initdb.d/database.sql
       ports:
         - "3306:3306"
   volumes:
     db_data:
   ```

3. **Build and Run**
   ```bash
   docker-compose up -d --build
   docker-compose exec web php add_batch_thumbnail.php
   docker-compose exec web php add_course_image_column.php
   docker-compose exec web php add_enrollments_table.php
   docker-compose exec web php add_parent_enrollment_system.php
   docker-compose exec web php add_mcq_tables.php
   docker-compose exec web php add_teacher_batch_table.php
   ```

## Database Setup

### Manual Database Creation

1. **Create Database**
   ```sql
   CREATE DATABASE digitaledunova CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

2. **Import Schema**
   ```bash
   mysql -u username -p digitaledunova < database.sql
   ```

3. **Verify Tables**
   ```sql
   USE digitaledunova;
   SHOW TABLES;
   ```

### Database User Creation

```sql
CREATE USER 'digitaledunova'@'localhost' IDENTIFIED BY 'strong_password';
GRANT ALL PRIVILEGES ON digitaledunova.* TO 'digitaledunova'@'localhost';
FLUSH PRIVILEGES;
```

## Configuration

### config.php Settings

```php
<?php
// Database Configuration
define('DB_HOST', 'localhost');        // Database host
define('DB_NAME', 'digitaledunova');   // Database name
define('DB_USER', 'root');             // Database username
define('DB_PASS', '');                 // Database password

// Site Configuration
define('SITE_NAME', 'DIGITAL EDUNOVA'); // Site name
define('SITE_URL', 'http://localhost/digitaledunova'); // Site URL

// Error Reporting (Disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone
date_default_timezone_set('Asia/Kolkata');

// File Upload Settings
define('UPLOAD_DIR', __DIR__ . '/uploads/');
define('MAX_FILE_SIZE', 10485760); // 10MB
define('ALLOWED_FILE_TYPES', ['pdf', 'docx', 'jpg', 'jpeg', 'png', 'gif']);
?>
```

### Production Configuration

```php
// Disable error reporting
error_reporting(0);
ini_set('display_errors', 0);

// Use HTTPS
define('SITE_URL', 'https://yourdomain.com');

// Strong database password
define('DB_PASS', 'very_strong_password_here');
```

## Migration Scripts

### Core Migrations (Run in Order)

These scripts add essential features to the database:

1. **add_batch_thumbnail.php**
   - Adds `thumbnail` column to batches table
   - Enables batch image upload functionality

2. **add_course_image_column.php**
   - Adds `course_image` column to courses table
   - Enables course image upload functionality

3. **add_enrollments_table.php**
   - Creates `enrollments` table
   - Tracks student batch enrollments and payments

4. **add_parent_enrollment_system.php**
   - Creates `parent_student_requests` table
   - Creates `parent_student_relationships` table
   - Enables parent enrollment request system

5. **add_mcq_tables.php**
   - Creates MCQ test system tables
   - Enables multiple choice question functionality

6. **add_teacher_batch_table.php**
   - Creates teacher-batch assignment table
   - Enables proper teacher batch management

### Running Migrations

**Windows:**
```cmd
cd C:\xampp\htdocs\digitaledunova
php add_batch_thumbnail.php
php add_course_image_column.php
php add_enrollments_table.php
php add_parent_enrollment_system.php
php add_mcq_tables.php
php add_teacher_batch_table.php
```

**Linux/Mac:**
```bash
cd /path/to/digitaledunova
php add_batch_thumbnail.php
php add_course_image_column.php
php add_enrollments_table.php
php add_parent_enrollment_system.php
php add_mcq_tables.php
php add_teacher_batch_table.php
```

**Docker:**
```bash
docker-compose exec web php add_batch_thumbnail.php
docker-compose exec web php add_course_image_column.php
docker-compose exec web php add_enrollments_table.php
docker-compose exec web php add_parent_enrollment_system.php
docker-compose exec web php add_mcq_tables.php
docker-compose exec web php add_teacher_batch_table.php
```

## Verification

### Check Installation

1. **Test Database Connection**
   ```php
   <?php
   require_once 'config.php';
   require_once 'includes/db.php';
   try {
       $db->query("SELECT 1");
       echo "Database connection successful!";
   } catch (PDOException $e) {
       echo "Database connection failed: " . $e->getMessage();
   }
   ?>
   ```

2. **Check PHP Extensions**
   ```bash
   php -m | grep -E "pdo|mysql|gd|mbstring|json"
   ```

3. **Test File Uploads**
   - Login as admin
   - Try uploading a test image
   - Check if file appears in uploads directory

4. **Test User Roles**
   - Create test users for each role
   - Test login for each role
   - Verify role-specific features

### Functional Testing Checklist

- [ ] Admin login works
- [ ] Teacher login works
- [ ] Student login works
- [ ] Parent login works
- [ ] Course creation works
- [ ] Batch creation works
- [ ] Student enrollment works
- [ ] File upload works
- [ ] Materials display works
- [ ] Parent enrollment request works
- [ ] Admin approval works

## Troubleshooting

### Common Installation Issues

**1. Database Connection Failed**
```
Error: SQLSTATE[HY000] [2002] Connection refused
```
**Solution:**
- Check MySQL service is running
- Verify database credentials in config.php
- Check firewall settings
- Ensure MySQL is listening on correct port

**2. PHP Extensions Missing**
```
Error: Class 'PDO' not found
```
**Solution:**
```bash
# Ubuntu/Debian
sudo apt install php-pdo php-mysql

# CentOS/RHEL
sudo yum install php-pdo php-mysqlnd

# Windows
Enable extensions in php.ini:
extension=pdo_mysql
extension=gd
extension=mbstring
```

**3. File Upload Permissions**
```
Error: Failed to move uploaded file
```
**Solution:**
```bash
# Linux/Mac
chmod -R 777 uploads/
chown -R www-data:www-data uploads/

# Windows
Right-click uploads folder → Properties → Security
Give Full Control to IUSR and IIS_IUSRS
```

**4. Migration Script Errors**
```
Error: Table already exists
```
**Solution:**
- Check if migration already ran
- Use `DROP TABLE IF EXISTS` in migration scripts
- Or manually check database structure

**5. Session Issues**
```
Error: Session start failed
```
**Solution:**
```bash
# Check session directory permissions
chmod 777 /var/lib/php/sessions

# Or configure custom session path in php.ini
session.save_path = "/tmp"
```

### Getting Help

If you encounter issues:

1. **Check Error Logs**
   - Apache error log: `/var/log/apache2/error.log`
   - PHP error log: `/var/log/php_errors.log`
   - Application logs (if configured)

2. **Verify Requirements**
   - PHP version: `php -v`
   - MySQL version: `mysql --version`
   - Apache version: `apache2 -v`

3. **Test Database Connection**
   ```bash
   mysql -u username -p -h localhost
   ```

4. **Check PHP Configuration**
   ```bash
   php -i | grep -E "upload_max_filesize|post_max_size|memory_limit"
   ```

## Post-Installation Steps

### Security Configuration

1. **Change Default Passwords**
   - Login as admin
   - Change admin password immediately
   - Change all default user passwords

2. **Disable Error Display** (Production)
   ```php
   error_reporting(0);
   ini_set('display_errors', 0);
   ```

3. **Setup SSL Certificate**
   - Install Let's Encrypt certificate
   - Force HTTPS redirect
   - Update SITE_URL to use HTTPS

4. **Configure Firewall**
   ```bash
   # Ubuntu (UFW)
   sudo ufw allow 80/tcp
   sudo ufw allow 443/tcp
   sudo ufw enable
   ```

### Performance Optimization

1. **Enable OPcache**
   ```ini
   opcache.enable=1
   opcache.memory_consumption=128
   opcache.max_accelerated_files=4000
   ```

2. **Configure MySQL Cache**
   ```sql
   SET GLOBAL query_cache_size = 268435456;
   SET GLOBAL query_cache_type = ON;
   ```

3. **Enable Gzip Compression**
   ```apache
   <IfModule mod_deflate.c>
       AddOutputFilterByType DEFLATE text/html text/plain text/xml text/css
   </IfModule>
   ```

## Default Credentials

**Admin Account:**
- Email: admin@digitaledunova.com
- Password: admin123

**Important:** Change all default passwords immediately after installation!

## Support

For installation issues:
1. Review this documentation
2. Check error logs
3. Verify system requirements
4. Test database connection
5. Contact technical support if needed

## Next Steps

After successful installation:
1. Review the README.md for system features
2. Review DEPLOYMENT.md for production deployment
3. Create initial users and data
4. Configure system settings
5. Test all features
6. Setup backup procedures
