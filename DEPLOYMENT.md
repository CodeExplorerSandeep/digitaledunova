# DigitalEduNova - Deployment Guide

This guide provides step-by-step instructions for deploying DigitalEduNova to production servers.

## Table of Contents
1. [Pre-Deployment Checklist](#pre-deployment-checklist)
2. [Server Requirements](#server-requirements)
3. [Local Development Setup](#local-development-setup)
4. [Production Deployment](#production-deployment)
5. [Post-Deployment Tasks](#post-deployment-tasks)
6. [Troubleshooting](#troubleshooting)

## Pre-Deployment Checklist

Before deploying to production, ensure you have:

- [ ] Source code from repository
- [ ] Database access credentials
- [ ] Domain name configured
- [ ] SSL certificate ready
- [ ] Backup of existing data (if upgrading)
- [ ] Tested all features locally
- [ ] Changed default passwords
- [ ] Reviewed security settings

## Server Requirements

### Minimum Requirements
- **PHP**: 7.4 or higher
- **MySQL**: 5.7 or higher / MariaDB 10.2+
- **Web Server**: Apache 2.4+ or Nginx 1.18+
- **RAM**: 2GB minimum (4GB recommended)
- **Disk Space**: 10GB minimum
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
- **Disk Space**: 20GB or higher
- **SSL Certificate**: Valid HTTPS certificate

## Local Development Setup

### XAMPP/WAMP (Windows)

1. **Install XAMPP**
   - Download from https://www.apachefriends.org/
   - Run installer with default settings
   - Start Apache and MySQL services from XAMPP Control Panel

2. **Setup Database**
   ```bash
   # Open phpMyAdmin
   http://localhost/phpmyadmin
   
   # Create database
   Database name: digitaledunova
   Collation: utf8mb4_unicode_ci
   ```

3. **Import Database Schema**
   ```bash
   # Import database.sql via phpMyAdmin
   # Or use command line:
   mysql -u root -p digitaledunova < database.sql
   ```

4. **Configure Application**
   ```bash
   # Copy project to htdocs
   Copy to: C:\xampp\htdocs\digitaledunova
   
   # Update config.php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'digitaledunova');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('SITE_URL', 'http://localhost/digitaledunova');
   ```

5. **Run Migration Scripts**
   ```bash
   cd C:\xampp\htdocs\digitaledunova
   php add_batch_thumbnail.php
   php add_course_image_column.php
   php add_enrollments_table.php
   php add_parent_enrollment_system.php
   php add_mcq_tables.php
   php add_teacher_batch_table.php
   ```

6. **Set Permissions**
   ```bash
   # Make uploads directory writable
   chmod -R 755 uploads/
   ```

7. **Access Application**
   ```
   http://localhost/digitaledunova
   Default Admin: admin@digitaledunova.com / admin123
   ```

### Linux/Mac (Local)

1. **Install Dependencies**
   ```bash
   # Ubuntu/Debian
   sudo apt update
   sudo apt install apache2 mysql-server php php-mysql php-gd php-mbstring php-json php-xml
   
   # macOS (Homebrew)
   brew install apache2 mysql php
   ```

2. **Setup Database**
   ```bash
   mysql -u root -p
   CREATE DATABASE digitaledunova CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   EXIT;
   
   mysql -u root -p digitaledunova < database.sql
   ```

3. **Configure Apache**
   ```bash
   # Create virtual host
   sudo nano /etc/apache2/sites-available/digitaledunova.conf
   
   # Add configuration
   <VirtualHost *:80>
       ServerName digitaledunova.local
       DocumentRoot /var/www/digitaledunova
       <Directory /var/www/digitaledunova>
           Options Indexes FollowSymLinks
           AllowOverride All
           Require all granted
       </Directory>
   </VirtualHost>
   
   # Enable site
   sudo a2ensite digitaledunova.conf
   sudo systemctl restart apache2
   ```

4. **Run Migrations**
   ```bash
   cd /var/www/digitaledunova
   php add_batch_thumbnail.php
   php add_course_image_column.php
   php add_enrollments_table.php
   php add_parent_enrollment_system.php
   php add_mcq_tables.php
   php add_teacher_batch_table.php
   ```

## Production Deployment

### Option 1: Shared Hosting (cPanel)

1. **Upload Files**
   - Compress project files to ZIP
   - Upload via cPanel File Manager or FTP
   - Extract to public_html or subdirectory

2. **Create Database**
   - Log in to cPanel
   - Navigate to MySQL Database Wizard
   - Create database: `digitaledunova`
   - Create database user with strong password
   - Grant all privileges to user on database

3. **Import Database**
   - Navigate to phpMyAdmin
   - Select created database
   - Import `database.sql` file

4. **Update Configuration**
   ```php
   // Edit config.php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'digitaledunova');
   define('DB_USER', 'your_db_user');
   define('DB_PASS', 'your_strong_password');
   define('SITE_URL', 'https://yourdomain.com');
   
   // Disable error reporting
   error_reporting(0);
   ini_set('display_errors', 0);
   ```

5. **Set Permissions**
   - Navigate to File Manager
   - Right-click `uploads` folder
   - Change permissions to 755
   - Ensure all subdirectories have same permissions

6. **Run Migrations**
   - Access migration scripts via browser or SSH
   - Run in order specified in README.md

7. **Configure SSL**
   - Navigate to SSL/TLS in cPanel
   - Install Let's Encrypt SSL certificate
   - Force HTTPS redirect in .htaccess

### Option 2: VPS/Cloud Server (Ubuntu)

1. **Install LAMP Stack**
   ```bash
   # Update system
   sudo apt update && sudo apt upgrade -y
   
   # Install Apache
   sudo apt install apache2 -y
   sudo ufw allow 'Apache'
   
   # Install MySQL
   sudo apt install mysql-server -y
   sudo mysql_secure_installation
   
   # Install PHP
   sudo apt install php libapache2-mod-php php-mysql php-gd php-mbstring php-json php-xml php-curl -y
   
   # Restart Apache
   sudo systemctl restart apache2
   ```

2. **Setup Database**
   ```bash
   sudo mysql -u root -p
   CREATE DATABASE digitaledunova CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE USER 'digitaledunova'@'localhost' IDENTIFIED BY 'strong_password_here';
   GRANT ALL PRIVILEGES ON digitaledunova.* TO 'digitaledunova'@'localhost';
   FLUSH PRIVILEGES;
   EXIT;
   
   # Import schema
   mysql -u digitaledunova -p digitaledunova < database.sql
   ```

3. **Deploy Application**
   ```bash
   # Clone or upload files
   cd /var/www
   sudo git clone <repository-url> digitaledunova
   # OR upload via SCP/FTP
   
   # Set ownership
   sudo chown -R www-data:www-data /var/www/digitaledunova
   sudo chmod -R 755 /var/www/digitaledunova
   sudo chmod -R 777 /var/www/digitaledunova/uploads
   ```

4. **Configure Apache Virtual Host**
   ```bash
   sudo nano /etc/apache2/sites-available/digitaledunova.conf
   
   # Add:
   <VirtualHost *:80>
       ServerName yourdomain.com
       ServerAlias www.yourdomain.com
       DocumentRoot /var/www/digitaledunova
       
       <Directory /var/www/digitaledunova>
           Options Indexes FollowSymLinks
           AllowOverride All
           Require all granted
       </Directory>
       
       ErrorLog ${APACHE_LOG_DIR}/digitaledunova_error.log
       CustomLog ${APACHE_LOG_DIR}/digitaledunova_access.log combined
   </VirtualHost>
   
   # Enable site
   sudo a2ensite digitaledunova.conf
   sudo a2dissite 000-default.conf
   sudo systemctl restart apache2
   ```

5. **Update Configuration**
   ```bash
   sudo nano /var/www/digitaledunova/config.php
   
   # Update with production values
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'digitaledunova');
   define('DB_USER', 'digitaledunova');
   define('DB_PASS', 'strong_password_here');
   define('SITE_URL', 'https://yourdomain.com');
   error_reporting(0);
   ini_set('display_errors', 0);
   ```

6. **Run Migrations**
   ```bash
   cd /var/www/digitaledunova
   sudo -u www-data php add_batch_thumbnail.php
   sudo -u www-data php add_course_image_column.php
   sudo -u www-data php add_enrollments_table.php
   sudo -u www-data php add_parent_enrollment_system.php
   sudo -u www-data php add_mcq_tables.php
   sudo -u www-data php add_teacher_batch_table.php
   ```

7. **Setup SSL with Let's Encrypt**
   ```bash
   # Install Certbot
   sudo apt install certbot python3-certbot-apache -y
   
   # Obtain certificate
   sudo certbot --apache -d yourdomain.com -d www.yourdomain.com
   
   # Auto-renewal
   sudo certbot renew --dry-run
   ```

### Option 3: Docker Deployment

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
       ports:
         - "3306:3306"
   volumes:
     db_data:
   ```

3. **Deploy**
   ```bash
   docker-compose up -d
   docker-compose exec web php add_batch_thumbnail.php
   docker-compose exec web php add_course_image_column.php
   docker-compose exec web php add_enrollments_table.php
   docker-compose exec web php add_parent_enrollment_system.php
   docker-compose exec web php add_mcq_tables.php
   docker-compose exec web php add_teacher_batch_table.php
   ```

## Post-Deployment Tasks

### 1. Security Configuration
- [ ] Change default admin password
- [ ] Change all default user passwords
- [ ] Disable error display in production
- [ ] Enable HTTPS with valid SSL
- [ ] Configure firewall rules
- [ ] Set up database backups
- [ ] Review file permissions
- [ ] Remove debug scripts

### 2. Performance Optimization
- [ ] Enable PHP OPcache
- [ ] Configure MySQL query cache
- [ ] Enable Gzip compression
- [ ] Optimize images
- [ ] Setup CDN for static assets
- [ ] Configure browser caching

### 3. Monitoring Setup
- [ ] Setup error logging
- [ ] Configure log rotation
- [ ] Setup uptime monitoring
- [ ] Configure backup automation
- [ ] Setup SSL certificate auto-renewal

### 4. Testing
- [ ] Test login functionality
- [ ] Test file uploads
- [ ] Test payment processing
- [ ] Test email notifications
- [ ] Test all user roles
- [ ] Test enrollment flow
- [ ] Test parent enrollment system

### 5. Backup Strategy
```bash
# Database backup script
#!/bin/bash
DATE=$(date +%Y%m%d_%H%M%S)
mysqldump -u user -p digitaledunova > /backups/digitaledunova_$DATE.sql
gzip /backups/digitaledunova_$DATE.sql

# File backup
tar -czf /backups/digitaledunova_files_$DATE.tar.gz /var/www/digitaledunova

# Cron job for daily backups
0 2 * * * /path/to/backup-script.sh
```

## Troubleshooting

### Common Issues

**1. Database Connection Failed**
```bash
# Check MySQL service
sudo systemctl status mysql

# Check credentials
mysql -u username -p -h localhost

# Check PHP MySQL extension
php -m | grep mysql
```

**2. File Upload Not Working**
```bash
# Check permissions
ls -la uploads/

# Fix permissions
chmod -R 755 uploads/
chown -R www-data:www-data uploads/

# Check PHP upload settings
php -i | grep upload_max_filesize
php -i | grep post_max_size
```

**3. Session Issues**
```bash
# Check session directory
php -i | grep session.save_path

# Fix permissions
chmod 777 /var/lib/php/sessions
```

**4. SSL Certificate Issues**
```bash
# Check certificate status
sudo certbot certificates

# Renew certificate
sudo certbot renew

# Force renewal
sudo certbot renew --force-renewal
```

**5. Migration Script Errors**
```bash
# Check PHP version
php -v

# Check database connection
php -r "try { new PDO('mysql:host=localhost;dbname=digitaledunova', 'user', 'pass'); echo 'OK'; } catch(Exception $e) { echo 'Error: ' . $e->getMessage(); }"

# Run with error reporting
php -d display_errors=1 add_batch_thumbnail.php
```

### Getting Help

For additional support:
1. Check error logs: `/var/log/apache2/error.log`
2. Check PHP error logs: `/var/log/php_errors.log`
3. Review database logs
4. Check application logs if configured

## Maintenance

### Regular Tasks
- Weekly database backups
- Monthly security updates
- Quarterly performance reviews
- Annual SSL certificate renewal

### Update Procedure
1. Backup current installation
2. Test updates in staging
3. Deploy to production during low-traffic hours
4. Run migration scripts
5. Test critical functionality
6. Monitor for issues

## Security Best Practices

1. **Keep Software Updated**
   - Regular PHP updates
   - MySQL/MariaDB updates
   - Apache/Nginx updates
   - Security patches

2. **Strong Passwords**
   - Minimum 12 characters
   - Mix of letters, numbers, symbols
   - Regular password changes
   - Use password manager

3. **Access Control**
   - Limit admin access
   - Use SSH keys instead of passwords
   - Implement 2FA where possible
   - Regular access reviews

4. **Data Protection**
   - Regular encrypted backups
   - Secure off-site storage
   - Data retention policy
   - GDPR compliance if applicable

## Support

For deployment issues or questions:
- Review this documentation
- Check error logs
- Test in staging environment first
- Contact technical support if needed
