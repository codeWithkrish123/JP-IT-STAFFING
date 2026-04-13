# JP IT Staffing - Deployment Guide

## Quick Deployment Instructions

### Option 1: Shared Hosting (cPanel, HostGator, Bluehost, etc.)

1. **Upload Files**
   - Compress all files into a ZIP file (exclude `node_modules`, `.git`, etc.)
   - Upload to your hosting provider's file manager or FTP
   - Extract files to the `public_html` directory

2. **Configure Database**
   - Create a MySQL database in your hosting control panel
   - Import the `db/schema.sql` file to create tables
   - Update `config.php` with your database credentials:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_NAME', 'your_database_name');
     define('DB_USER', 'your_database_user');
     define('DB_PASS', 'your_database_password');
     ```

3. **Update Site URL**
   - In `config.php`, update:
     ```php
     define('SITE_URL', 'https://your-domain.com');
     ```

4. **Set Permissions**
   - Ensure PHP can write to necessary directories if needed
   - Set appropriate file permissions (usually 644 for files, 755 for directories)

### Option 2: VPS/Cloud Hosting (DigitalOcean, AWS, Google Cloud)

1. **Install Requirements**
   ```bash
   # Update system
   sudo apt update && sudo apt upgrade -y
   
   # Install Apache, PHP, MySQL
   sudo apt install apache2 php php-mysql mysql-server -y
   
   # Enable required PHP extensions
   sudo apt install php-curl php-json php-mbstring php-xml -y
   ```

2. **Configure Apache**
   ```bash
   # Enable mod_rewrite
   sudo a2enmod rewrite
   
   # Create virtual host
   sudo nano /etc/apache2/sites-available/jpitstaffing.conf
   ```
   
   Add this configuration:
   ```apache
   <VirtualHost *:80>
       ServerName your-domain.com
       DocumentRoot /var/www/jpitstaffing
       
       <Directory /var/www/jpitstaffing>
           Options Indexes FollowSymLinks
           AllowOverride All
           Require all granted
       </Directory>
       
       ErrorLog ${APACHE_LOG_DIR}/jpitstaffing_error.log
       CustomLog ${APACHE_LOG_DIR}/jpitstaffing_access.log combined
   </VirtualHost>
   ```
   
   Enable the site:
   ```bash
   sudo a2ensite jpitstaffing.conf
   sudo systemctl restart apache2
   ```

3. **Upload Files**
   ```bash
   # Clone or upload files to /var/www/jpitstaffing
   sudo cp -r /path/to/your/files/* /var/www/jpitstaffing/
   sudo chown -R www-data:www-data /var/www/jpitstaffing
   sudo chmod -R 755 /var/www/jpitstaffing
   ```

4. **Setup Database**
   ```bash
   sudo mysql
   ```
   ```sql
   CREATE DATABASE jpitstaffing;
   CREATE USER 'jpituser'@'localhost' IDENTIFIED BY 'your_password';
   GRANT ALL PRIVILEGES ON jpitstaffing.* TO 'jpituser'@'localhost';
   FLUSH PRIVILEGES;
   EXIT;
   ```
   
   Import schema:
   ```bash
   mysql -u jpituser -p jpitstaffing < db/schema.sql
   ```

5. **Configure Application**
   ```bash
   sudo nano /var/www/jpitstaffing/config.php
   ```
   Update database credentials and SITE_URL

### Option 3: Free Hosting (000webhost, InfinityFree, etc.)

1. **Create Account**
   - Sign up for a free hosting account
   - Note your FTP credentials and database details

2. **Upload via FTP**
   - Use FileZilla or similar FTP client
   - Upload all files to `htdocs` or `public_html`

3. **Setup Database**
   - Create database in hosting control panel
   - Import `db/schema.sql` using phpMyAdmin
   - Update `config.php` with database credentials

4. **Update Site URL**
   - Set SITE_URL in `config.php` to your free hosting domain

## Pre-Deployment Checklist

- [ ] Update `config.php` with correct database credentials
- [ ] Update `SITE_URL` in `config.php` to your actual domain
- [ ] Import `db/schema.sql` to your database
- [ ] Test all pages (Home, About, Services, Jobs, Contact)
- [ ] Verify mobile responsiveness
- [ ] Check form submissions (contact, applications)
- [ ] Ensure all links work correctly
- [ ] Test admin panel if using it

## Post-Deployment Steps

1. **Test the Website**
   - Visit your domain
   - Test navigation on all pages
   - Test forms (contact, job application)
   - Check mobile view

2. **SSL Certificate (HTTPS)**
   - Enable free SSL using Let's Encrypt (most hosts offer this)
   - Update `SITE_URL` to use `https://`
   - Force HTTPS redirect in `.htaccess`:
     ```apache
     RewriteEngine On
     RewriteCond %{HTTPS} off
     RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
     ```

3. **SEO Optimization**
   - Update meta tags in `header.php` if needed
   - Submit sitemap to Google Search Console
   - Ensure robots.txt is accessible

## Troubleshooting

**Blank Pages:**
- Check PHP error logs
- Ensure all files are uploaded correctly
- Verify file permissions

**Database Connection Errors:**
- Verify database credentials in `config.php`
- Ensure database exists and schema is imported
- Check if MySQL server is running

**CSS/Styles Not Loading:**
- Verify CSS files are uploaded
- Check file paths in `header.php`
- Clear browser cache

**Forms Not Submitting:**
- Check PHP mail configuration
- Verify form action URLs
- Check browser console for JavaScript errors

## Support

If you encounter issues:
1. Check PHP error logs: `/var/log/apache2/error.log` (Linux) or hosting control panel
2. Verify database connection using phpMyAdmin
3. Test with a simple PHP file to ensure server is working

---

**Deployment Time Estimate:** 15-30 minutes depending on hosting choice
**Deadline:** Before 12 AM
