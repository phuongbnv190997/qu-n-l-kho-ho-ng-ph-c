#!/usr/bin/env bash
set -e

cd /var/www/html

# Xóa cache cấu hình/route/view cũ để Laravel đọc đúng biến môi trường từ Render
php artisan config:clear
php artisan cache:clear

# Tự động migrate các bảng (categories, products, stock_transactions, users, ...)
php artisan migrate --force

# Khởi động Apache ở foreground để giữ container chạy
exec apache2-foreground