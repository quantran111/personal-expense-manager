# BÁO CÁO DỰ ÁN QUẢN LÝ CHI TIÊU CÁ NHÂN
## Personal Expense Manager

---

## I. GIỚI THIỆU DỰ ÁN

**Tên dự án:** Personal Expense Manager (Quản Lý Chi Tiêu Cá Nhân)

**Mục đích:** Xây dựng ứng dụng web giúp người dùng quản lý chi tiêu hàng ngày, theo dõi bộ phận chi tiêu, lập kế hoạch ngân sách theo tháng.

**Đối tượng sử dụng:** Các cá nhân muốn quản lý tài chính cá nhân một cách hiệu quả

---

## II. CÔNG NGHỆ SỬ DỤNG

### Backend:
- **Framework:** Laravel 12.0 (PHP 8.2+)
- **Database:** MySQL/MariaDB
- **ORM:** Eloquent
- **Authentication:** Laravel Breeze

### Frontend:
- **Templating:** Blade (Laravel)
- **CSS:** Tailwind CSS / Bootstrap
- **Build Tool:** Vite

### Tools & Libraries:
- **PHP Unit:** Kiểm thử ứng dụng
- **Faker:** Sinh dữ liệu giả
- **Laravel Pint:** Code formatter

---

## III. TÍNH NĂNG ĐÃ THỰC HIỆN

### 1. **Quản Lý Xác Thực (Authentication)**
- ✅ Đăng ký tài khoản mới
- ✅ Đăng nhập với email/password
- ✅ Đăng xuất
- ✅ Bảo mật mật khẩu (hash)
- ✅ Kiểm soát truy cập (Authorization)

### 2. **Quản Lý Khoản Chi Tiêu (Expenses)**
- ✅ Thêm khoản chi tiêu mới
  - Mô tả chi tiêu
  - Số tiền
  - Ngày chi tiêu
  - Danh mục (Category)
  - Ghi chú (Note)
  
- ✅ Xem danh sách khoản chi tiêu
  - Sắp xếp theo ngày (mới nhất trước)
  - Liên kết với danh mục
  - Hiển thị tổng chi tiêu
  - Filter theo danh mục
  
- ✅ Chỉnh sửa khoản chi tiêu
  - Cập nhật thông tin chi tiêu
  - Kiểm soát quyền (chỉ người tạo mới được sửa)
  
- ✅ Xóa khoản chi tiêu
  - Kiểm tra quyền trước khi xóa
  
- ✅ Tìm kiếm/Lọc khoản chi tiêu
  - Tìm kiếm theo mô tả
  - Lọc theo danh mục
  
- ✅ Thống kê chi tiêu (Statistics)
  - Biểu đồ chi tiêu theo danh mục
  - Tổng chi tiêu theo tháng
  - So sánh ngân sách vs chi tiêu thực tế

### 3. **Quản Lý Danh Mục (Categories)**
- ✅ Các danh mục mặc định có sẵn
- ✅ Liên kết giữa chi tiêu và danh mục
- ✅ Gán màu sắc cho danh mục
- ✅ Tổ chức chi tiêu theo danh mục

### 4. **Lập Kế Hoạch Ngân Sách (Budget Management)**
- ✅ Tạo ngân sách mới cho mỗi tháng/năm
  - Đặt mức ngân sách tối đa
  - Chỉ định tháng và năm
  
- ✅ Xem danh sách ngân sách
  - Sắp xếp theo năm và tháng
  - Hiển thị ngân sách đã chi
  - Hiển thị ngân sách còn lại
  - Tính phần trăm sử dụng (%)
  
- ✅ Chỉnh sửa ngân sách
  - Cập nhật mức chi tiêu
  
- ✅ Xóa ngân sách
  
- ✅ Cảnh báo ngân sách
  - Kiểm tra xem chi tiêu có vượt ngân sách không
  - API endpoint để kiểm tra cảnh báo

### 5. **Bảo Mật & Kiểm Soát Quyền**
- ✅ Xác thực người dùng (Middleware auth)
- ✅ Kiểm soát truy cập (Authorization)
  - Người dùng chỉ được xem/sửa/xóa dữ liệu của mình
  - Chặn truy cập trái phép (403 Forbidden)

### 6. **Giao Diện Người Dùng (UI)**
- ✅ Layout chính (Navigation)
- ✅ Trang đăng nhập
- ✅ Trang đăng ký
- ✅ Trang chủ (Dashboard)
- ✅ Trang quản lý chi tiêu (CRUD)
- ✅ Trang quản lý ngân sách (CRUD)
- ✅ Trang thống kê
- ✅ Responsive design

### 7. **Cơ Sở Dữ Liệu (Database)**
- ✅ Migration cho bảng Users
- ✅ Migration cho bảng Categories
- ✅ Migration cho bảng Expenses
- ✅ Migration cho bảng Budgets
- ✅ Quan hệ (Relationships)
  - User → Expenses (1:N)
  - User → Budgets (1:N)
  - Category → Expenses (1:N)
  - Expense → Category (N:1)
  - Expense → User (N:1)
  - Budget → User (N:1)

---

## IV. KIẾN TRÚC MVC

### Models (Tầng Dữ Liệu)
```
├── User.php           (Người dùng)
├── Expense.php        (Khoản chi tiêu)
├── Budget.php         (Ngân sách)
└── Category.php       (Danh mục)
```

**Các quan hệ được thiết lập:**
- User có nhiều Expenses
- User có nhiều Budgets
- Category có nhiều Expenses
- Expense thuộc về User
- Expense thuộc về Category
- Budget thuộc về User

### Controllers (Tầng Điều Khiển)
```
├── ExpenseController  (Quản lý chi tiêu)
├── BudgetController   (Quản lý ngân sách)
└── AuthController     (Xác thực)
```

**Các action chính:**
- `index()` - Danh sách
- `create()` - Tạo mới (form)
- `store()` - Lưu dữ liệu
- `show()` - Chi tiết
- `edit()` - Chỉnh sửa (form)
- `update()` - Cập nhật
- `destroy()` - Xóa

### Views (Tầng Hiển Thị)
```
views/
├── expenses/
│   ├── index.blade.php      (Danh sách chi tiêu)
│   ├── create.blade.php     (Tạo chi tiêu)
│   ├── edit.blade.php       (Chỉnh sửa chi tiêu)
│   └── statistics.blade.php (Thống kê)
├── budgets/
│   ├── index.blade.php      (Danh sách ngân sách)
│   ├── create.blade.php     (Tạo ngân sách)
│   └── edit.blade.php       (Chỉnh sửa ngân sách)
├── auth/                    (Đăng nhập/Đăng ký)
└── layouts/                 (Layout chung)
```

---

## V. CÁC ROUTE CHÍNH

### Routes Công Khai (Guest)
```
GET    /register              - Form đăng ký
POST   /register              - Xử lý đăng ký
GET    /login                 - Form đăng nhập
POST   /login                 - Xử lý đăng nhập
```

### Routes Yêu Cầu Đăng Nhập (Protected)
```
POST   /logout                - Đăng xuất

EXPENSES:
GET    /expenses              - Danh sách chi tiêu
GET    /expenses/create       - Form thêm chi tiêu
POST   /expenses              - Lưu chi tiêu
GET    /expenses/{id}         - Chi tiết chi tiêu
GET    /expenses/{id}/edit    - Form chỉnh sửa
PUT    /expenses/{id}         - Cập nhật chi tiêu
DELETE /expenses/{id}         - Xóa chi tiêu
GET    /expenses/search       - Tìm kiếm
GET    /statistics            - Thống kê

BUDGETS:
GET    /budgets               - Danh sách ngân sách
GET    /budgets/create        - Form thêm ngân sách
POST   /budgets               - Lưu ngân sách
GET    /budgets/{id}/edit     - Form chỉnh sửa
PUT    /budgets/{id}          - Cập nhật ngân sách
DELETE /budgets/{id}          - Xóa ngân sách
GET    /api/budget-alert      - Kiểm tra cảnh báo ngân sách
```

---

## VI. VALIDATION (XÁC MINH DỮ LIỆU)

### Expense Validation
```php
- description: required|string|max:255
- amount: required|numeric|min:0
- date: required|date
- category_id: required|exists:categories,id
```

### Budget Validation
```php
- amount: required|numeric|min:0
- month: required|integer|between:1,12
- year: required|integer|min:2020|max:2030
```

---

## VII. BẢNG DỮ LIỆU

### Users Table
```
id | name | email | password | email_verified_at | remember_token | created_at | updated_at
```

### Categories Table
```
id | name | color | created_at | updated_at
```

### Expenses Table
```
id | description | amount | date | category_id | note | user_id | created_at | updated_at
```

### Budgets Table
```
id | amount | month | year | user_id | created_at | updated_at
```

---

## VIII. TÍNH NĂNG NỔI BẬT

1. **Multi-User Support** - Mỗi người dùng có dữ liệu riêng
2. **Real-time Budget Tracking** - Theo dõi ngân sách theo tháng
3. **Budget Alert System** - Cảnh báo khi vượt ngân sách
4. **Category Management** - Phân loại chi tiêu
5. **Statistics & Analytics** - Biểu đồ thống kê chi tiêu
6. **Secure Authentication** - Bảo mật dữ liệu người dùng
7. **Responsive Design** - Hoạt động trên mọi thiết bị
8. **Date-based Organization** - Sắp xếp theo thời gian

---

## IX. CẬP NHẬT GẦN ĐÂY (Recent Changes)

✅ Thêm quan hệ User → Expenses  
✅ Thêm quan hệ User → Budgets  
✅ Thêm authorization checks (kiểm soát quyền)  
✅ Thêm validation cho Expenses và Budgets  
✅ Thêm `statistics` view  
✅ Thêm `search` functionality  
✅ Thêm `budget alert` API  
✅ Tích hợp Blade templating  

---

## X. HƯỚNG DẪN CÀI ĐẶT & SỬ DỤNG

### Cài đặt (Installation)

**1. Clone hoặc download dự án:**
```bash
cd d:\xampp\htdocs\personal-expense-manager
```

**2. Cài đặt dependencies:**
```bash
composer install
npm install
```

**3. Cấu hình môi trường:**
```bash
cp .env.example .env
php artisan key:generate
```

**4. Thiết lập database:**
```bash
php artisan migrate
php artisan db:seed
```

**5. Chạy development server:**
```bash
php artisan serve
npm run dev
```

**6. Truy cập ứng dụng:**
```
http://localhost:8000
```

### Sử Dụng (Usage)

**1. Đăng ký tài khoản mới**
- Truy cập `/register`
- Nhập thông tin (Tên, Email, Mật khẩu)
- Click "Đăng Ký"

**2. Đăng nhập**
- Truy cập `/login`
- Nhập Email và Mật khẩu
- Click "Đăng Nhập"

**3. Thêm khoản chi tiêu**
- Click "Thêm Chi Tiêu"
- Nhập thông tin (Mô tả, Số tiền, Ngày, Danh mục)
- Click "Lưu"

**4. Xem danh sách chi tiêu**
- Truy cập `/expenses`
- Xem tất cả khoản chi tiêu của bạn

**5. Lập ngân sách**
- Truy cập `/budgets`
- Click "Tạo Ngân Sách"
- Nhập Số tiền, Tháng, Năm
- Click "Lưu"

**6. Xem thống kê**
- Truy cập `/statistics`
- Xem biểu đồ chi tiêu theo danh mục
- Xem tổng chi tiêu theo tháng

---

## XI. CẤPU TRÚ THÀNH PHẦN

```
personal-expense-manager/
│
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── AuthController.php
│   │       ├── ExpenseController.php
│   │       └── BudgetController.php
│   └── Models/
│       ├── User.php
│       ├── Expense.php
│       ├── Budget.php
│       └── Category.php
│
├── database/
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 2025_12_01_054102_create_categories_table.php
│   │   ├── 2025_12_01_054256_create_expenses_table.php
│   │   ├── 2025_12_01_054410_create_budgets_table.php
│   │   ├── 2025_12_02_151214_add_user_id_to_expenses_table.php
│   │   └── 2025_12_02_151215_add_user_id_to_budgets_table.php
│   └── seeders/
│       ├── CategorySeeder.php
│       └── DatabaseSeeder.php
│
├── resources/
│   ├── views/
│   │   ├── expenses/
│   │   │   ├── index.blade.php
│   │   │   ├── create.blade.php
│   │   │   ├── edit.blade.php
│   │   │   └── statistics.blade.php
│   │   ├── budgets/
│   │   │   ├── index.blade.php
│   │   │   ├── create.blade.php
│   │   │   └── edit.blade.php
│   │   ├── auth/
│   │   └── layouts/
│   ├── css/
│   │   └── app.css
│   └── js/
│       ├── app.js
│       └── bootstrap.js
│
├── routes/
│   └── web.php
│
├── config/
│   ├── app.php
│   ├── auth.php
│   ├── database.php
│   └── ... (config files)
│
├── composer.json
├── package.json
├── vite.config.js
├── phpunit.xml
└── README.md
```

---

## XII. PHÁT TRIỂN TIẾP THEO (Future Improvements)

- 🔄 Xuất báo cáo PDF/Excel
- 📱 Mobile app (React Native/Flutter)
- 💰 Quản lý thu nhập
- 📊 Biểu đồ nâng cao (Chart.js/ApexCharts)
- 🔔 Notification system
- 👥 Multi-user collaboration
- 📧 Email reports
- 🔐 Two-factor authentication
- 💳 Payment gateway integration
- 📈 Forecasting features

---

## XIII. KIỂM THỬ

### Unit Tests
```bash
php artisan test
```

### Feature Tests
```bash
php artisan test --filter=ExampleTest
```

### Code Quality
```bash
./vendor/bin/pint
```

---

## XIV. DEPLOYMENT

### Yêu cầu Server
- PHP 8.2+
- MySQL/MariaDB 5.7+
- Composer
- Node.js (cho frontend build)

### Deploy Steps
1. Upload code lên server
2. Cài dependencies: `composer install --no-dev`
3. Build frontend: `npm run build`
4. Cấu hình `.env`
5. Generate key: `php artisan key:generate`
6. Migrate database: `php artisan migrate --force`
7. Clear cache: `php artisan cache:clear`
8. Config web server (Apache/Nginx)

---

## XV. KẾT LUẬN

Dự án "Personal Expense Manager" là một ứng dụng web hoàn chỉnh giúp người dùng quản lý chi tiêu cá nhân một cách hiệu quả. Với các tính năng chính bao gồm:

- ✅ Xác thực & Bảo mật
- ✅ Quản lý chi tiêu (CRUD)
- ✅ Quản lý ngân sách
- ✅ Thống kê & Analytics
- ✅ Kiểm soát quyền (Authorization)
- ✅ Responsive UI
- ✅ Database relationships

Ứng dụng được xây dựng theo chuẩn MVC của Laravel, có kiến trúc rõ ràng, code sạch, dễ bảo trì và mở rộng.

**Người phát triển:** [Tên của bạn]  
**Ngày hoàn thành:** Tháng 12, 2025  
**Framework:** Laravel 12.0  
**License:** MIT

---

**Lưu ý:** Tài liệu này được tạo để báo cáo tiến độ dự án. Vui lòng liên hệ nếu có câu hỏi thêm.
