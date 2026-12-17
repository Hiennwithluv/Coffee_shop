# Coffee_shop
☕ Coffee Shop E-Commerce Website

Dự án website bán cà phê và dụng cụ pha chế được xây dựng bằng PHP thuần theo mô hình kiến trúc MVC (Model-View-Controller) kết hợp cơ sở dữ liệu MySQL.

✨ Tính năng chính

Phía người dùng (Client)

Trang chủ (Home): Hiển thị banner và danh sách sản phẩm cà phê, dụng cụ pha chế.

Danh mục & Sản phẩm:

Xem danh sách sản phẩm (products/index.php) và chi tiết từng sản phẩm (products/show.php).

Hỗ trợ bình luận / đánh giá sản phẩm (Comment model).

Tài khoản người dùng (Auth):

Đăng ký tài khoản mới (register.php).

Đăng nhập / Đăng xuất (login.php).

Giỏ hàng (Cart):

Thêm sản phẩm vào giỏ, cập nhật số lượng và xem giỏ hàng (cart/index.php).

Phía quản trị (Admin / Quản lý)

Quản lý danh mục (CategoryController): Thêm, sửa, xem chi tiết và xóa danh mục sản phẩm.

Quản lý sản phẩm (ProductController): Thêm mới (có upload hình ảnh vào assets/uploads/products/), chỉnh sửa và quản lý danh sách sản phẩm.

📂 Cấu trúc thư mục

coffee_shop/
├── assets/
│   ├── admin/                # CSS/JS cho giao diện quản trị
│   ├── client/               # CSS/JS cho giao diện người dùng
│   └── uploads/
│       └── products/         # Thư mục lưu trữ hình ảnh sản phẩm & banner
├── configs/
│   ├── env.php               # Cấu hình môi trường & kết nối database
│   └── helper.php            # Các hàm tiện ích dùng chung (helper functions)
├── controllers/
│   ├── AuthController.php    # Xử lý đăng nhập, đăng ký
│   ├── CartController.php    # Xử lý giỏ hàng
│   ├── CategoryController.php# Quản lý danh mục
│   ├── HomeController.php    # Xử lý trang chủ
│   └── ProductController.php # Quản lý sản phẩm
├── models/
│   ├── BaseModel.php         # Model cơ sở kết nối PDO/MySQL
│   ├── Cart.php              # Model giỏ hàng
│   ├── Category.php          # Model danh mục
│   ├── Comment.php           # Model bình luận sản phẩm
│   ├── Product.php           # Model sản phẩm
│   └── User.php              # Model người dùng
├── routes/
│   └── web.php               # Định tuyến (routing) các URL trong ứng dụng
├── views/
│   ├── auth/                 # Giao diện đăng nhập, đăng ký
│   ├── cart/                 # Giao diện giỏ hàng
│   ├── categories/           # Giao diện quản lý danh mục (CRUD)
│   ├── products/             # Giao diện quản lý & xem chi tiết sản phẩm
│   ├── home.php              # Trang chủ
│   └── main.php              # Layout chính
├── coffee_shop.sql           # File cơ sở dữ liệu mẫu
└── index.php                 # Điểm khởi đầu (entry point) của ứng dụng



🛠️ Công nghệ sử dụng

Backend: PHP (Kiến trúc MVC)

Database: MySQL (coffee_shop.sql)

Frontend: HTML5, CSS3, JavaScript (phân tách riêng tài nguyên cho client và admin)

🚀 Hướng dẫn cài đặt và chạy dự án

Chuẩn bị môi trường:

Cài đặt XAMPP, Laragon hoặc WAMP (hỗ trợ PHP & MySQL).

Giải nén mã nguồn:

Giải nén thư mục coffee_shop vào thư mục gốc của web server:

Với XAMPP: C:/xampp/htdocs/coffee_shop

Với Laragon: C:/laragon/www/coffee_shop

Import cơ sở dữ liệu:

Mở phpMyAdmin (http://localhost/phpmyadmin).

Tạo một database mới (ví dụ: coffee_shop).

Import file coffee_shop/coffee_shop.sql vào database vừa tạo.

Cấu hình kết nối:

Mở file configs/env.php và kiểm tra lại thông số kết nối Database (DB_HOST, DB_NAME, DB_USERNAME, DB_PASSWORD) cũng như đường dẫn gốc (BASE_URL) cho phù hợp với môi trường máy bạn.

Chạy ứng dụng:

Truy cập trình duyệt theo đường dẫn:

http://localhost/coffee_shop/ (với XAMPP)

hoặc http://coffee_shop.test/ (với Laragon).

🔑 Tài khoản đăng nhập mẫu

Quản trị viên (Admin):

Email: hienizbetter@gmail.com

Mật khẩu: wqsaxz123
