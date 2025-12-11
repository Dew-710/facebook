# Meta Form Backend - Laravel API

Backend Laravel cho hệ thống Meta Form với tích hợp Telegram bot.

## 🎯 Flow Hoạt động

```
Information Form → API /submit-information → 🔔 Telegram Step 1 (Toàn bộ thông tin)
Password Form → API /submit-password → 🔔 Telegram Step 2 (Info + Password)
2FA Form → API /submit-2fa → 🔔 Telegram Step 3 (Info + Password + 2FA - HOÀN THÀNH)
```

### 📨 Chi tiết thông báo Telegram:

**Step 1:** Gửi toàn bộ thông tin form Information
**Step 2:** Gửi thông tin Information + Password
**Step 3:** Gửi đầy đủ tất cả thông tin từ 3 bước form

## 🚀 Cài đặt & Chạy

### 1. Cài đặt Dependencies
```bash
composer install
```

### 2. Cấu hình Environment
```bash
cp .env.example .env
php artisan key:generate
```

### 3. Cấu hình Telegram Bot
Chỉnh sửa file `.env`:
```env
TELEGRAM_BOT_TOKEN=your_bot_token_here
TELEGRAM_CHAT_ID=your_chat_id_here
```

### 4. Chạy Server
```bash
php artisan serve
```

Backend sẽ chạy tại: `http://localhost:8000`

## 🧪 Test Hệ thống

### Test Telegram Bot
```bash
php artisan telegram:test
```

### Test API Flow (3 bước)
```bash
# Từ thư mục gốc project
node test-flow.js
```

## 📡 API Endpoints

| Method | Endpoint | Description | Telegram |
|--------|----------|-------------|----------|
| POST | `/api/submit-information` | Step 1: Thông tin cá nhân | 🔔 Step 1 |
| POST | `/api/submit-password` | Step 2: Mật khẩu | 🔔 Step 2 |
| POST | `/api/submit-2fa` | Step 3: Mã 2FA | 🔔 Step 3 |

## 🔧 Troubleshooting

### Lỗi "Class not found"
```bash
composer dump-autoload
```

### Lỗi Database
```bash
php artisan migrate
```

### Lỗi CORS (cho Frontend)
- Đảm bảo CORS middleware đã được cấu hình trong `bootstrap/app.php`
- Frontend cần gọi API từ đúng port (8000)

### Lỗi Telegram
- Kiểm tra bot token và chat ID trong `.env`
- Test với: `php artisan telegram:test`

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
