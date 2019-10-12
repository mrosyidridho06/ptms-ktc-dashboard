# PTM Dashboard IOT
Aplikasi Dashboard untuk monitoring 

# System & Server Requirement
- Apache Server
- Composer package
- PHP >= 7.1.3
- BCMath PHP Extension
- Ctype PHP Extension
- JSON PHP Extension
- Mbstring PHP Extension
- OpenSSL PHP Extension
- PDO PHP Extension
- Tokenizer PHP Extension
- XML PHP Extension

# Install
- Install composer. https://getcomposer.org/
- masuk ke folder var/www/html
    ```
    cd /var/www/html
    ```
- clone repository
    ```
    git clone https://gitlab.com/comtelindo/ptm/ptm-dashboard-iot
    ```
- masuk ke folder ptm-dashboard-iot
    ```
    cd ptm-dashboard-iot
    ```
- Install package yang dibutuhkan
    ```
    composer install
    ```
- Copy `env.example` dan paste dengan nama `.env`
    ```
    cp env.example .env
    ```
- sesuaikan konfigurasi yang ada pada file .env
- Migrate Database
    ```
    php artisan migrate
    ```
- (optional) Jalankan seeder
    ```
    php artisan db:seed
    ```
- Jalankan storage:link
    ```
    php artisan storage:link
    ```
- Copy file `apache2.conf` ke folder `site-availables`
    ```
    sudo cp ./apache2.conf /etc/apache2/sites-available/ptm-dashboard-iot.conf
    ```
- Jalankan test
    ```
    apachectl configtest
    ```
- Reload apache server
    ```
    sudo service apache2 reload
    ```

# File Permission
Jalankan perintah ini untuk mengeset file permission project laravel ptm-dashboard-iot  
- webserver sebagai owner
    ```
    sudo chown -R www-data:www-data /var/www/html/ptm-dashboard-iot
    ```
- tambahkan user login kedalam group
    ```
    sudo usermod -a -G www-data ubuntu
    ```
    * ubuntu diatas adalah username komputer server
- set semua folder ke 755 dan file ke 644
    - set file
        ```
        sudo find /var/www/html/ptm-dashboard-iot -type f -exec chmod 644 {} \;
        ```
    - set directory

        ```
        sudo find /var/www/html/ptm-dashboard-iot -type d -exec chmod 755 {} \;
        ```
- user login sebagai owner.
    ```
    sudo chown -R ubuntu:www-data /var/www/html/ptm-dashboard-iot
    ```
- Set direktori & file lagi
    ```
    sudo find /var/www/html/ptm-dashboard-iot -type f -exec chmod 664 {} \;  
    sudo find /var/www/html/ptm-dashboard-iot -type d -exec chmod 775 {} \;
    ```
- Terakhir kasih akses write dan read pada directory storage dan cache
    ```
    cd /var/www/html/ptm-dashboard-iot
    sudo chgrp -R www-data storage bootstrap/cache
    sudo chmod -R ug+rwx storage bootstrap/cache
    ```