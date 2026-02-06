# KhaiAI (kenkai.vn) - WordPress Development Setup

A Vietnamese-language platform focused on **Tech**, **Courses**, and **AI**. Built with WordPress and Composer for modern dependency management.

KhaiAI delivers high-quality content across three core pillars:
- **Tech**: Technology insights and industry developments
- **Courses**: Educational content and learning resources
- **AI**: Artificial intelligence news, tutorials, and applications

## Prerequisites

Before you begin, ensure you have the following installed on your Linux system:

- **PHP**: Version 8.1 or higher
- **MySQL**: Version 5.7 or higher / MariaDB 10.3 or higher
- **Composer**: Version 2.0 or higher
- **Nginx**: Latest stable version
- **Git**: For version control

### Install Prerequisites on Ubuntu/Debian

```bash
sudo apt update
sudo apt install -y php8.1 php8.1-fpm php8.1-mysql php8.1-xml php8.1-mbstring php8.1-curl php8.1-zip php8.1-gd php8.1-imagick
sudo apt install -y nginx mysql-server composer git
```

## Dependencies

This project uses the following key dependencies (managed via Composer):

- **johnpbloch/wordpress**: WordPress core
- **wpackagist-plugin/integrate-ga4-google-analytics**: GA4 integration
- **wpackagist-plugin/duracelltomi-google-tag-manager**: Google Tag Manager
- **hoangpv/wordpress-youtube-downloader**: YouTube downloader plugin
- **wpackagist-plugin/contact-form-7**: Contact Form 7

## Project Setup Instructions

### 1. Clone the Repository

```bash
git clone https://gitlab.com/getkenka/itblog.git
cd itblog
```

> **Note**: The repository name is `itblog` but the project is branded as **KhaiAI** (kenkai.vn).

### 2. Install Dependencies

```bash
composer install
```

This will install WordPress core and all required plugins into the `wordpress/` directory.

### 3. Create Database

Log into MySQL and create a database for the project:

```bash
sudo mysql -u root -p
```

Then run:

```sql
CREATE DATABASE khaiai CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'khaiai_user'@'localhost' IDENTIFIED BY 'your_secure_password';
GRANT ALL PRIVILEGES ON khaiai.* TO 'khaiai_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### 4. Configure WordPress

Copy the sample configuration file and edit it:

```bash
cp wordpress/wp-config-sample.php wordpress/wp-config.php
nano wordpress/wp-config.php
```

Update the following database settings:

```php
define( 'DB_NAME', 'khaiai' );
define( 'DB_USER', 'khaiai_user' );
define( 'DB_PASSWORD', 'your_secure_password' );
define( 'DB_HOST', 'localhost' );
```

Generate unique authentication keys and salts from [WordPress Salt Generator](https://api.wordpress.org/secret-key/1.1/salt/) and replace the placeholder values in `wp-config.php`.

### 5. Set File Permissions

```bash
sudo chown -R www-data:www-data wordpress/
sudo chmod -R 755 wordpress/
```

## Nginx Configuration

### 1. Create Nginx Server Block

Create a new Nginx configuration file:

```bash
sudo nano /etc/nginx/sites-available/khaiai.local
```

Add the following configuration (for local development without SSL):

```nginx
server {
    listen 80;
    server_name khaiai.local www.khaiai.local;

    root /var/www/itblog/wordpress;
    index index.php index.html index.htm;

    # WordPress permalinks
    location / {
        try_files $uri $uri/ /index.php?$args;
    }

    # PHP processing
    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }

    # Static file caching
    location ~* \.(js|css|png|jpg|jpeg|gif|ico|svg|webp|woff|woff2|ttf|eot)$ {
        expires max;
        log_not_found off;
        access_log off;
    }

    # Favicon
    location = /favicon.ico {
        log_not_found off;
        access_log off;
    }

    # Robots.txt
    location = /robots.txt {
        allow all;
        log_not_found off;
        access_log off;
    }

    # Error pages
    error_page 404 /404.html;
    error_page 500 502 503 504 /50x.html;

    # Deny access to .htaccess files
    location ~ /\.ht {
        deny all;
    }

    # Deny access to hidden files
    location ~ /\. {
        deny all;
    }
}
```

### 2. Enable the Site

```bash
sudo ln -s /etc/nginx/sites-available/khaiai.local /etc/nginx/sites-enabled/
```

### 3. Add Local Domain to /etc/hosts

```bash
sudo nano /etc/hosts
```

Add this line:

```
127.0.0.1    khaiai.local www.khaiai.local
```

### 4. Test and Restart Nginx

```bash
sudo nginx -t
sudo systemctl restart nginx
sudo systemctl restart php8.1-fpm
```

## HTTPS Setup on Linux Localhost

For local HTTPS development, use `mkcert` to generate trusted SSL certificates.

### 1. Install mkcert

```bash
# Install mkcert
sudo apt install libnss3-tools
wget https://github.com/FiloSottile/mkcert/releases/download/v1.4.4/mkcert-v1.4.4-linux-amd64
chmod +x mkcert-v1.4.4-linux-amd64
sudo mv mkcert-v1.4.4-linux-amd64 /usr/local/bin/mkcert

# Create local CA
mkcert -install
```

### 2. Generate SSL Certificates

```bash
# Create directory for certificates
sudo mkdir -p /etc/nginx/ssl

# Generate certificates for your local domain
cd /etc/nginx/ssl
sudo mkcert khaiai.local www.khaiai.local localhost 127.0.0.1 ::1

# Rename files for clarity
sudo mv khaiai.local+4.pem khaiai.local.pem
sudo mv khaiai.local+4-key.pem khaiai.local-key.pem
```

### 3. Update Nginx Configuration for HTTPS

Edit your Nginx configuration:

```bash
sudo nano /etc/nginx/sites-available/khaiai.local
```

Update to include SSL:

```nginx
server {
    listen 443 ssl http2;
    listen [::]:443 ssl http2;
    server_name khaiai.local www.khaiai.local;

    # SSL Configuration
    ssl_certificate /etc/nginx/ssl/khaiai.local.pem;
    ssl_certificate_key /etc/nginx/ssl/khaiai.local-key.pem;
    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_prefer_server_ciphers on;
    ssl_ciphers HIGH:!aNULL:!MD5;

    root /var/www/itblog/wordpress;
    index index.php index.html index.htm;

    # WordPress permalinks
    location / {
        try_files $uri $uri/ /index.php?$args;
    }

    # PHP processing
    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_param HTTPS on;
    }

    # Static file caching
    location ~* \.(js|css|png|jpg|jpeg|gif|ico|svg|webp|woff|woff2|ttf|eot)$ {
        expires max;
        log_not_found off;
        access_log off;
    }

    # Favicon
    location = /favicon.ico {
        log_not_found off;
        access_log off;
    }

    # Robots.txt
    location = /robots.txt {
        allow all;
        log_not_found off;
        access_log off;
    }

    # Error pages
    error_page 404 /404.html;
    error_page 500 502 503 504 /50x.html;

    # Deny access to hidden files
    location ~ /\. {
        deny all;
    }
}

# HTTP to HTTPS redirect
server {
    listen 80;
    listen [::]:80;
    server_name khaiai.local www.khaiai.local;
    return 301 https://$host$request_uri;
}
```

### 4. Restart Nginx

```bash
sudo nginx -t
sudo systemctl restart nginx
```

### 5. Verify HTTPS

Open your browser and navigate to:

```
https://khaiai.local
```

You should see a secure connection with no certificate warnings.

## WordPress Installation

Once your server is running, complete the WordPress installation:

1. Open your browser and navigate to `https://khaiai.local`
2. Follow the WordPress installation wizard:
   - Choose language: Vietnamese or English
   - Set site title
   - Create admin username and password
   - Enter admin email
3. Click "Install WordPress"
4. Log in to the WordPress admin panel at `https://khaiai.local/wp-admin`

## Troubleshooting

### Permission Issues

If you encounter permission errors:

```bash
sudo chown -R www-data:www-data /var/www/itblog/wordpress/
sudo chmod -R 755 /var/www/itblog/wordpress/
sudo chmod -R 775 /var/www/itblog/wordpress/wp-content/
```

### Nginx Not Starting

Check for syntax errors:

```bash
sudo nginx -t
```

View error logs:

```bash
sudo tail -f /var/log/nginx/error.log
```

### PHP-FPM Issues

Check PHP-FPM status:

```bash
sudo systemctl status php8.1-fpm
```

View PHP-FPM logs:

```bash
sudo tail -f /var/log/php8.1-fpm.log
```

### Database Connection Errors

Verify MySQL is running:

```bash
sudo systemctl status mysql
```

Test database connection:

```bash
mysql -u khaiai_user -p khaiai
```

## Production Deployment

For production deployment (like the kenkai.vn example), use Let's Encrypt for SSL certificates:

```bash
sudo apt install certbot python3-certbot-nginx
sudo certbot --nginx -d yourdomain.com -d www.yourdomain.com
```

Certbot will automatically configure Nginx with SSL certificates and set up auto-renewal.

## Additional Tools

### WP-CLI

The project includes WP-CLI for command-line WordPress management:

```bash
php wp-cli.phar --info
```

Example commands:

```bash
# Update WordPress core
php wp-cli.phar core update

# Install a plugin
php wp-cli.phar plugin install <plugin-name> --activate

# Clear cache
php wp-cli.phar cache flush
```

## License

MIT License - See composer.json for details

## Support

For issues and questions, please contact the development team or create an issue in the GitLab repository.
