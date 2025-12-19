# user_management
Dynamic form Generation for contact and save and merge contact

composer update

add .env

php artisan migrate

php artisan db:seed --class=ContactFormFieldSeeder
php artisan db:seed --class=AdminUserSeeder

npm run dev

php artisan serve