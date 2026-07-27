<p align="center">
  <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="300" alt="Laravel Logo">
</p>

<h1 align="center">🛒 E-Commerce Platform</h1>

<p align="center">
  A full-featured e-commerce platform built with Laravel 12, featuring multi-language support and an integrated AI assistant
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel">
  <img src="https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">
  <img src="https://img.shields.io/badge/Docker-Ready-2496ED?style=for-the-badge&logo=docker&logoColor=white" alt="Docker">
  <img src="https://img.shields.io/badge/Vite-Latest-646CFF?style=for-the-badge&logo=vite&logoColor=white" alt="Vite">
  <img src="https://img.shields.io/badge/License-MIT-22c55e?style=for-the-badge" alt="License">
</p>

---

## 📋 About The Project

This is a complete **E-Commerce Platform** built with **Laravel 12**, providing a seamless shopping experience for customers and a powerful admin panel for store managers. Key highlights:

- 🌍 **Multi-language support** via `mcamara/laravel-localization`
- 🤖 **Built-in AI assistant** powered by `laravel/ai`
- 🛡️ **Role-based access control** differentiating admins from regular users
- 🗑️ **Soft Delete** for products and categories with full restore capability
- 🐳 **Docker-ready** for fast and consistent deployment

---

## ✨ Features

### 🧑‍💻 Customer-Facing (Frontend)

| Feature | Description |
|---------|-------------|
| 🏠 Homepage | Featured products and categories with a hero slider |
| 🛍️ Shop | Browse all products with pagination |
| 🔍 Search | Search products by name |
| 📦 Product Page | Full details, related products and prev/next navigation |
| ⭐ Reviews | Star ratings and comments (authenticated users only) |
| 🛒 Shopping Cart | Add to cart with automatic quantity updates |
| 💳 Checkout | Full checkout page |
| 🏷️ Categories | Filter products by category |
| 📞 Contact | Contact us page |
| ℹ️ About | Store introduction page |
| 🤖 AI Assistant | Chat with a smart AI assistant tailored for the store |

### 🔐 Admin Panel

| Feature | Description |
|---------|-------------|
| 📊 Dashboard | Admin overview dashboard |
| 📁 Categories | Create / Edit / Soft-Delete / Restore categories |
| 📦 Products | Create / Edit / Soft-Delete / Restore products |
| 🛡️ Route Protection | Middleware blocking regular users from admin routes |

---

## 🏗️ Project Structure

```
e-commerce/
├── app/
│   ├── Ai/
│   │   ├── Agents/              # AssistantAgent — AI shopping assistant
│   │   └── Tools/               # AI tool definitions
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/           # AdminController, CategoryController, ProductController
│   │   │   ├── Auth/            # Authentication controllers
│   │   │   ├── CartController.php
│   │   │   ├── HomeController.php
│   │   │   └── SiteController.php
│   │   └── Middleware/
│   │       └── CheckUserType.php    # Protects admin routes
│   ├── Models/
│   │   ├── User.php, Product.php, Category.php
│   │   ├── Cart.php, Order.php, Order_Item.php
│   │   ├── Payment.php, Review.php
│   │   ├── PromoCode.php, Testimonial.php
│   └── Traits/
├── database/migrations/         # 16 migration files
├── resources/views/site/        # Frontend Blade views
├── routes/
│   ├── web.php                  # Public routes + Auth
│   └── admin.php                # Admin panel routes
├── Dockerfile
└── docker-compose.yml
```

---

## 🗄️ Database Schema

| Table | Description |
|-------|-------------|
| `users` | Users with a `type` field (`admin` / `user`) |
| `categories` | Categories with Soft Delete + JSON names for multi-language |
| `products` | Products with `price`, `sale_price`, and Soft Delete |
| `carts` | Shopping cart items per user |
| `orders` | Customer orders |
| `order_items` | Line items within each order |
| `payments` | Payment records |
| `reviews` | Product star ratings and comments |
| `testimonials` | Customer testimonials |
| `promo_codes` | Discount and promo codes |
| `agent_conversations` | AI assistant conversation history |

---

## ⚙️ Requirements

- **PHP** >= 8.2
- **Composer**
- **Node.js** and npm
- **MySQL** >= 8.0 *(or SQLite for local development)*
- **Docker** *(optional)*

---

## 🚀 Getting Started

### Option 1 — Local Setup

**1. Clone the repository**
```bash
git clone https://github.com/Ibrahimhassouna2022/e-commerce.git
cd e-commerce
```

**2. Install dependencies**
```bash
composer install
npm install
```

**3. Configure environment**
```bash
cp .env.example .env
php artisan key:generate
```

**4. Set up your database in `.env`**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ecommerce
DB_USERNAME=root
DB_PASSWORD=your_password
```

**5. Run migrations**
```bash
php artisan migrate
```

**6. Start the development server**
```bash
composer run dev
```

> ✅ App available at: **http://localhost:8000**

---

### Option 2 — Docker 🐳

**1. Make sure Docker is installed on your machine**

**2. Build and start containers**
```bash
docker-compose up -d --build
```

**3. Run migrations inside the container**
```bash
docker exec -it laravel_app php artisan migrate
```

> ✅ App available at: **http://localhost:8080**

**Default Docker services:**

| Service | Port |
|---------|------|
| Laravel App (Apache) | `8080` |
| MySQL 8 | `3306` |

---

## 🤖 AI Assistant Setup

This project uses the `laravel/ai` package to power an intelligent shopping assistant.

Add your AI provider API key to `.env`:

```env
# OpenAI
OPENAI_API_KEY=sk-...

# Google Gemini
GOOGLE_API_KEY=...
```

The `AssistantAgent` is pre-configured to respond in the user's language and help with product queries, orders, and account information.

---

## 🌍 Multi-Language Support

Powered by `mcamara/laravel-localization`:

- Supported locales are defined in `config/laravellocalization.php`
- Category names are stored as **JSON** in the database for seamless per-locale translation

---

## 📦 Dependencies

### Backend

| Package | Version | Purpose |
|---------|---------|---------|
| `laravel/framework` | `^12.0` | Core framework |
| `laravel/ui` | `^4.6` | Authentication scaffolding |
| `laravel/ai` | `^0.7.2` | AI assistant integration |
| `mcamara/laravel-localization` | `^2.4` | Multi-language routing |
| `laravel/tinker` | `^2.10.1` | Interactive REPL |

### Dev Tools

| Tool | Purpose |
|------|---------|
| Vite | Asset bundling (CSS / JS) |
| `laravel/sail` | Docker development environment |
| `laravel/pint` | PHP code style fixer |
| `phpunit/phpunit` | Unit and feature testing |

---

## 🔑 Roles and Permissions

| Role | Access Level |
|------|-------------|
| **Admin** | Full access to all routes including the `/admin` dashboard |
| **User** | Browse store, add to cart, write reviews, use AI chat |
| **Guest** | Browse products and categories only |

> Access control is enforced by `CheckUserType` middleware, which redirects regular users to `/not-allowed` if they attempt to access admin routes.

---

## 🧪 Testing

```bash
# Run all tests
composer run test

# Or directly via Artisan
php artisan test
```

---

## 🤝 Contributing

Contributions are welcome! Follow these steps:

1. **Fork** the project
2. Create a feature branch: `git checkout -b feature/your-feature-name`
3. **Commit** your changes: `git commit -m "feat: add your feature description"`
4. **Push** to the branch: `git push origin feature/your-feature-name`
5. Open a **Pull Request**

---

## 📄 License

This project is licensed under the **MIT License** — see the [LICENSE](LICENSE) file for details.

---

<p align="center">Made with ❤️ using <a href="https://laravel.com">Laravel</a></p>
