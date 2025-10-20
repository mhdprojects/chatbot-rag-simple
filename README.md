<p align="center">
  <a href="https://laravel.com" target="_blank">
    <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo">
  </a>
</p>

<p align="center">
  <a href="https://github.com/laravel/framework/actions">
    <img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status">
  </a>
  <a href="https://packagist.org/packages/laravel/framework">
    <img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads">
  </a>
  <a href="https://packagist.org/packages/laravel/framework">
    <img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version">
  </a>
  <a href="https://packagist.org/packages/laravel/framework">
    <img src="https://img.shields.io/packagist/l/laravel/framework" alt="License">
  </a>
</p>

## Simple Chatbot App

Simple Chatbot App is a platform for creating and managing RAG-based (Retrieval-Augmented Generation) AI chatbots. This application allows users to create custom chatbots that can learn from uploaded documents and interact through various communication channels, primarily Telegram.

## Key Features

- **Chatbot Management**: Create chatbots with custom personas, language styles, and response rules
- **Knowledge Base**: Upload documents (PDF, DOCX, TXT) with automatic text extraction and chunking
- **Vector Search**: Semantic search using OpenAI vector embeddings
- **Multi-Channel**: Telegram integration with webhook and member management
- **Conversation AI**: RAG system with memory and context tracking
- **External API**: Function calling for integration with external APIs
- **Testing Interface**: Direct chatbot testing interface from the dashboard

## Technology Stack

- **Backend**: Laravel 12 with PHP 8.2+
- **Frontend**: React + Inertia.js + Tailwind CSS
- **AI**: OpenAI API (GPT-4o-mini, text-embedding-3-small)
- **Database**: PostgreSQL with vector search capability
- **File Processing**: PDF, DOCX, XLSX with OCR support
- **Queue**: Background processing for documents and conversations

## System Requirements

- PHP 8.2+
- PostgreSQL 15+
- Node.js 18+
- Composer
- Redis (optional for cache and queue)
- OpenAI API Key

## Local Installation

1. **Clone repository**
   ```bash
   git clone https://github.com/mhdprojects/chatbot-rag-simple.git
   cd chatbot-rag-simple
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Configure environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configure database**
   ```bash
   # Edit .env file
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=mhd_chatbot_webapp
   DB_USERNAME=your_db_username
   DB_PASSWORD=your_db_password
   
   # Configure OpenAI
   OPENAI_API_KEY=your_openai_api_key
   OPENAI_ORGANIZATION=your_openai_org_id
   ```

5. **Setup database**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

6. **Build assets**
   ```bash
   npm run build
   ```

7. **Start development server**
   ```bash
   # Run all services at once
   composer run dev
   
   # Or run separately:
   php artisan serve
   php artisan queue:work
   npm run dev
   ```

## Production Server Setup

### 1. Server Preparation

Install required packages:
```bash
# Ubuntu/Debian
sudo apt update
sudo apt install php8.2 php8.2-fpm php8.2-pgsql php8.2-mbstring php8.2-xml php8.2-curl php8.2-zip php8.2-bcmath php8.2-gd php8.2-intl
sudo apt install postgresql postgresql-contrib
sudo apt install nginx
sudo apt install redis-server
sudo apt install composer
sudo apt install nodejs npm

# CentOS/RHEL
sudo dnf install php php-pgsql php-mbstring php-xml php-curl php-zip php-bcmath php-gd php-intl
sudo dnf install postgresql-server postgresql-contrib
sudo dnf install nginx
sudo dnf install redis
sudo dnf install composer
sudo dnf install nodejs npm
```

### 2. PostgreSQL Configuration

```bash
# Create database and user
sudo -u postgres psql
CREATE DATABASE mhd_chatbot_webapp;
CREATE USER chatbot_user WITH PASSWORD 'your_secure_password';
GRANT ALL PRIVILEGES ON DATABASE mhd_chatbot_webapp TO chatbot_user;
\q
```

Enable pgvector extension (required for vector search):
```bash
sudo -u postgres psql mhd_chatbot_webapp
CREATE EXTENSION IF NOT EXISTS vector;
\q
```

### 3. Application Deployment

```bash
# Clone or upload code
cd /var/www/
git clone <repository-url> simple-chatbot-app
cd simple-chatbot-app

# Install dependencies
composer install --optimize-autoloader --no-dev
npm install
npm run build

# Configure environment
cp .env.example .env
php artisan key:generate
```

Edit `.env` for production:
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=pgsql
DB_HOST=localhost
DB_PORT=5432
DB_DATABASE=mhd_chatbot_webapp
DB_USERNAME=chatbot_user
DB_PASSWORD=your_secure_password

# Cache and Queue
CACHE_DRIVER=redis
QUEUE_CONNECTION=redis
SESSION_DRIVER=redis

# OpenAI
OPENAI_API_KEY=your_production_openai_key
```

### 4. Database Setup

```bash
php artisan migrate --force
php artisan db:seed --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 5. Nginx Configuration

Create Nginx configuration file:
```bash
sudo nano /etc/nginx/sites-available/simple-chatbot-app
```

Fill with the following configuration:
```nginx
server {
    listen 80;
    server_name yourdomain.com;
    root /var/www/simple-chatbot-app/public;
    index index.php index.html;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.ht {
        deny all;
    }

    # Security headers
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header Referrer-Policy "no-referrer-when-downgrade" always;
    add_header Content-Security-Policy "default-src 'self' http: https: data: blob: 'unsafe-inline'" always;
}
```

Enable site:
```bash
sudo ln -s /etc/nginx/sites-available/simple-chatbot-app /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl restart nginx
```

### 6. SSL Setup with Let's Encrypt

```bash
sudo apt install certbot python3-certbot-nginx
sudo certbot --nginx -d yourdomain.com
```

### 7. Queue Worker Setup

Create systemd service for queue worker:
```bash
sudo nano /etc/systemd/system/chatbot-queue.service
```

Fill with:
```ini
[Unit]
Description=Chatbot Queue Worker
After=network.target

[Service]
User=www-data
Group=www-data
Restart=always
ExecStart=/usr/bin/php /var/www/simple-chatbot-app/artisan queue:work --sleep=3 --tries=3 --max-time=3600

[Install]
WantedBy=multi-user.target
```

Enable service:
```bash
sudo systemctl daemon-reload
sudo systemctl enable chatbot-queue
sudo systemctl start chatbot-queue
```

### 8. Cron Job Setup

```bash
sudo crontab -e
```

Add:
```cron
* * * * * cd /var/www/simple-chatbot-app && php artisan schedule:run >> /dev/null 2>&1
```

### 9. File Permissions Setup

```bash
sudo chown -R www-data:www-data /var/www/simple-chatbot-app
sudo chmod -R 755 /var/www/simple-chatbot-app/storage
sudo chmod -R 755 /var/www/simple-chatbot-app/bootstrap/cache
```

### 10. Monitoring and Maintenance

Setup log rotation:
```bash
sudo nano /etc/logrotate.d/simple-chatbot-app
```

Fill with:
```
/var/www/simple-chatbot-app/storage/logs/*.log {
    daily
    missingok
    rotate 52
    compress
    delaycompress
    notifempty
    create 644 www-data www-data
    postrotate
        systemctl reload php8.2-fpm
    endscript
}
```

## Telegram Configuration

1. Create a bot through [@BotFather](https://t.me/botfather) on Telegram
2. Get the bot token
3. Setup webhook:
   ```bash
   php artisan telegram:set-webhook {chatbot_id} {bot_token}
   ```

## Troubleshooting

### Common Issues

1. **Vector Extension Error**
   - Ensure pgvector extension is installed in PostgreSQL
   - Run: `CREATE EXTENSION IF NOT EXISTS vector;`

2. **Queue Not Processing**
   - Check queue worker status: `sudo systemctl status chatbot-queue`
   - Restart worker: `sudo systemctl restart chatbot-queue`

3. **File Upload Issues**
   - Check storage permissions: `ls -la storage/`
   - Ensure proper ownership: `sudo chown -R www-data:www-data storage/`

4. **OpenAI API Errors**
   - Verify API key is valid
   - Check rate limits and quota
   - Ensure correct model names in configuration

## Contributing

Thank you for considering contributing to the Simple Chatbot App project! The contribution guide can be found in the Laravel documentation.

## License

The Simple Chatbot App project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
