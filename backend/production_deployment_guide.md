# Panduan Deployment Barber Booking (Laravel & Flutter)

Panduan ini berisi langkah-langkah untuk mendeploy aplikasi Barber Booking ke lingkungan produksi (*production*).

---

## 1. Backend & Admin Web (Laravel)

### Persyaratan Server
- PHP >= 8.2 (lengkap dengan extension: BCMath, Ctype, Fileinfo, JSON, Mbstring, OpenSSL, PDO, Tokenizer, XML, Zip)
- Database MySQL / MariaDB
- Web Server: Nginx (sangat disarankan) atau Apache
- Composer (untuk manajemen package php)

### Langkah-Langkah Deployment di VPS (Nginx)

1. **Clone & Setup Codebase**
   Clone project ke folder web server Anda (misal: `/var/www/barber-booking`):
   ```bash
   cd /var/www
   git clone <repository_url> barber-booking
   cd barber-booking
   composer install --no-dev --optimize-autoloader
   ```

2. **Konfigurasi Environment (.env)**
   Copy file `.env.example` menjadi `.env`, lalu konfigurasikan database dan mode produksi:
   ```env
   APP_NAME="Barber Booking"
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://barber-booking-anda.com

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=barber_booking_prod
   DB_USERNAME=user_prod
   DB_PASSWORD=password_aman_anda
   ```

3. **Generate App Key & Jalankan Migrasi**
   ```bash
   php artisan key:generate
   php artisan migrate --force
   php artisan db:seed --force
   ```

4. **Optimasi Cache Laravel (Crucial untuk Produksi)**
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

5. **Pengaturan Direktori (Permissions)**
   Pastikan web server (misal: `www-data`) memiliki akses write ke folder `storage` dan `bootstrap/cache`:
   ```bash
   chown -R www-data:www-data /var/www/barber-booking
   find /var/www/barber-booking -type f -exec chmod 644 {} \;
   find /var/www/barber-booking -type d -exec chmod 755 {} \;
   chmod -R 775 /var/www/barber-booking/storage
   chmod -R 775 /var/www/barber-booking/bootstrap/cache
   ```

6. **Konfigurasi Nginx**
   Gunakan konfigurasi server block berikut:
   ```nginx
   server {
       listen 80;
       server_name barber-booking-anda.com;
       root /var/www/barber-booking/public;

       add_header X-Frame-Options "SAMEORIGIN";
       add_header X-Content-Type-Options "nosniff";

       index index.php;

       charset utf-8;

       location / {
           try_files $uri $uri/ /index.php?$query_string;
       }

       location = /favicon.ico { access_log off; log_not_found off; }
       location = /robots.txt  { access_log off; log_not_found off; }

       error_page 404 /index.php;

       location ~ \.php$ {
           fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
           fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
           include fastcgi_params;
           fastcgi_hide_header X-Powered-By;
       }

       location ~ /\.(?!well-known).* {
           deny all;
       }
   }
   ```

---

## 2. Mobile App (Flutter)

### Langkah-Langkah Build Release (Android)

1. **Ubah Base URL API**
   Buka file [api_endpoints.dart](file:///c:/laragon/www/barber%20booking/mobile/lib/core/constants/api_endpoints.dart) dan ganti konstanta `baseUrl` dengan domain backend Anda yang asli:
   ```dart
   static const String baseUrl = 'https://barber-booking-anda.com/api';
   ```

2. **Konfigurasi Proguard (Opsional - Untuk obfuscation & keamanan kode)**
   Konfigurasikan proguard jika dibutuhkan di `android/app/build.gradle`.

3. **Generate Keystore (Untuk tanda tangan APK)**
   Buat file keystore baru (jika belum punya) menggunakan perintah `keytool`:
   ```bash
   keytool -genkey -v -keystore barber-booking-key.jks -keyalg RSA -keysize 2048 -validity 10000 -alias key
   ```

4. **Konfigurasi Signing di Flutter**
   Buat file `android/key.properties` berisi path keystore dan password Anda:
   ```properties
   storePassword=<password>
   keyPassword=<password>
   keyAlias=key
   storeFile=<path/ke/barber-booking-key.jks>
   ```

5. **Build APK / App Bundle (AAB)**
   Gunakan perintah flutter untuk mengompilasi kode program menjadi format rilis:
   - **Build Release APK**:
     ```bash
     flutter build apk --release
     ```
     File APK rilis akan tersimpan di: `build/app/outputs/flutter-apk/app-release.apk`
   - **Build Release App Bundle (Untuk Google Play Store)**:
     ```bash
     flutter build appbundle --release
     ```
     File AAB rilis akan tersimpan di: `build/app/outputs/bundle/release/app-release.aab`
