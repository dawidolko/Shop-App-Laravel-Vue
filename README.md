<p align="center">
  <a href="https://shop.dawidolko.pl/"><img src="docs/readme/share-banner.jpg" alt="Shop App: the start page with the search field and the first products, above a band with the name and shop.dawidolko.pl" width="100%"></a>
</p>

<p align="center">
  <a href="https://www.youtube.com/watch?v=WTi2i2wHPt0"><img src="docs/readme/banner.webp" alt="Shop App: products from the catalogue of the shop" width="100%"></a>
</p>

# Shop-App-Laravel-Vue

> 🚀 **Modern E-Commerce Shop Application** - An online store with a Laravel API and a Vue.js frontend

![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?logo=php&logoColor=white)
![Vue.js](https://img.shields.io/badge/Vue.js-3-4FC08D?logo=vuedotjs&logoColor=white)
![Pinia](https://img.shields.io/badge/Pinia-2-FFD859?logo=vuedotjs&logoColor=black)
![Vite](https://img.shields.io/badge/Vite-5-444444?logo=vite&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8-4479A1?logo=mysql&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green)

**Video:** [youtube.com/watch?v=WTi2i2wHPt0](https://www.youtube.com/watch?v=WTi2i2wHPt0) · **Documentation:** [PDF](docs/Documentation.pdf) · [DOCX](docs/Documentation.docx)

## 📋 Description

Welcome to the **Shop App** repository! This full-stack e-commerce application serves product data from its own Laravel API and displays them in a modern, user-friendly interface. (The first version read the products from an external mock API; the same data now comes from the database seeder.) Built with a powerful Laravel backend and dynamic Vue.js frontend, this project demonstrates professional web development practices for building scalable online stores.

The application features product listing, detailed product pages, shopping cart functionality, checkout, user accounts, and seamless navigation using Vue Router. This project showcases best practices in API integration, state management, and responsive design implementation.

## 📁 Repository Structure

```
Shop-App-Laravel-Vue/
├── 📁 backend/                       # Laravel backend application
│   ├── 📁 app/
│   │   ├── 🛒 Actions/               # PlaceOrder: the basket becomes purchases
│   │   ├── 🎮 Http/
│   │   │   ├── Controllers/          # Product, Cart, Checkout, Purchase, Auth, Subscribe, Contact
│   │   │   └── Requests/             # Validation of the requests
│   │   ├── 📦 Models/                # Eloquent models
│   │   └── 🔧 Policies/              # Access to the cart
│   ├── 📁 config/                    # Configuration files
│   ├── 📁 database/
│   │   ├── 🌱 seeders/               # Database seeders (products, users)
│   │   └── 🔄 migrations/            # Database migrations
│   ├── 📁 routes/
│   │   ├── 🌐 web.php                # Web routes
│   │   ├── 🔌 api.php                # API endpoints
│   │   └── ⚙️ console.php            # Console commands
│   ├── 📁 public/                    # Public assets
│   ├── 📁 resources/                 # Views and assets
│   ├── 📁 storage/                   # Application storage, product images
│   ├── 📁 tests/                     # Unit and feature tests
│   ├── ⚙️ .env.example               # Environment template
│   ├── 🎯 artisan                    # Laravel CLI
│   ├── 📦 composer.json              # PHP dependencies
│   ├── 🔧 vite.config.js             # Vite configuration
│   ├── 🔧 start.sh                   # Linux/macOS startup script
│   ├── 🔧 start.bat                  # Windows startup script
│   └── 📖 README.md                  # Backend documentation
├── 📁 frontend/                      # Vue.js frontend application
│   ├── 📁 src/
│   │   ├── ⚛️ layouts/               # Navbar, Sidebar, MainSection, Footer
│   │   ├── 📄 views/                 # Page views, Auth/ with the account pages
│   │   ├── 🗂️ stores/                # Pinia state management
│   │   ├── 🔀 router/                # Vue Router configuration
│   │   ├── 🎨 assets/                # Images and styles
│   │   ├── 💻 App.vue                # Main Vue component
│   │   └── 🚀 main.js                # Vue entry point
│   ├── 📄 index.html                 # Main HTML file
│   ├── 📦 package.json               # Node.js dependencies
│   ├── 🔧 vite.config.js             # Vite configuration
│   ├── 🎨 tailwind.config.js         # Tailwind CSS config
│   ├── 🔧 start.sh                   # Linux/macOS startup script
│   ├── 🔧 start.bat                  # Windows startup script
│   └── 📖 README.md                  # Frontend documentation
├── 📁 docs/                          # Project documentation
├── 📁 database/                      # ERD diagram, migrations and SQL dump
├── 📁 .tools/docker/                 # Docker setup
├── 📁 deploy/                        # The public demo in one container, see deploy/README.md
├── 📦 archive.sh, archive.bat        # Project archiving scripts
├── 📝 CHANGELOG                      # Version history
└── 📖 README.md                      # Main project documentation
```

## 🚀 Getting Started

### 1. Clone the Repository

```bash
git clone https://github.com/dawidolko/Shop-App-Laravel-Vue.git
cd Shop-App-Laravel-Vue
```

### 2. Backend Setup (Laravel)

#### Navigate to Backend Directory:

```bash
cd backend
```

#### Linux/macOS:

```bash
bash start.sh
```

#### Windows:

```bash
start.bat
```

#### Manual Setup:

```bash
# Install PHP dependencies
composer install

# Create environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Configure database in .env file

# Link the storage directory (product images)
php artisan storage:link

# Run database migrations
php artisan migrate

# Seed database: fills the shop with products and sample users
php artisan db:seed
```

The startup scripts do all of this in one step; they expect XAMPP in its default location. The sample accounts are in `backend/database/seeders`.

### 3. Frontend Setup (Vue.js)

#### Navigate to Frontend Directory:

```bash
cd ../frontend
```

#### Linux/macOS:

```bash
bash start.sh
```

#### Windows:

```bash
start.bat
```

#### Manual Setup:

```bash
# Install Node.js dependencies
npm install
```

### 4. Start the Application

#### Start Laravel Backend:

```bash
cd backend
php artisan serve
```

- Backend API runs at [http://localhost:8000](http://localhost:8000)

#### Start Vue Frontend:

```bash
cd frontend
VITE_API_TARGET=http://127.0.0.1:8000 npm run dev
```

- Frontend application runs at [http://localhost:5173](http://localhost:5173) (or the port shown in terminal)

A Docker setup (API on port 8000, frontend on 5173, MySQL on 3307, phpMyAdmin on 8080) is described in [.tools/docker](.tools/docker/README.md).

## ⚙️ System Requirements

### **Essential Tools:**

- **PHP** (version 8.2 or higher)
- **Composer** for PHP dependency management
- **Node.js** (version 18 or higher)
- **npm** or **yarn** for JavaScript packages
- **MySQL** or compatible database system
- **Git** for version control

### **Development Environment:**

- **Laravel** 12 (installed by Composer)
- **Vue.js 3** with Composition API
- **Vite** for fast development and building
- **Code Editor** (VS Code, PhpStorm, WebStorm)
- **API Testing Tool** (Postman, Insomnia)

### **External Services:**

- None at run time. The product data originally came from a mock API at [run.mocky.io](https://run.mocky.io/v3/3266bd9d-30b5-4ace-bc63-71e411028060); it is now in `ProductsTableSeeder.php`

### **Recommended Extensions:**

- **Volar** for Vue 3 support in VS Code
- **Laravel** and **PHP** IntelliSense
- **Vue DevTools** browser extension
- **ESLint** for JavaScript code quality
- **Prettier** for code formatting
- **Tailwind CSS IntelliSense**

### **Frontend Stack:**

- **Vue.js 3** - Progressive JavaScript framework
- **Vue Router** - Client-side routing
- **Pinia** - State management
- **Tailwind CSS** - Utility-first CSS framework
- **Vite** - Next generation frontend tooling

## ✨ Key Features

### **🛍️ Product Catalog**

- Dynamic product listing from the Laravel API
- Browsing by category and by brand, and product search
- Prices with the discount taken off, the same in the list, the cart and the order
- Product grid with four, three or two columns, a search field and sorting by price or name
- Product images, prices, and descriptions

### **📄 Product Details**

- Dedicated product detail pages
- Comprehensive product information display
- High-quality product images
- Add to cart functionality from detail page

### **🛒 Shopping Cart**

- Add products to cart from list or detail pages
- Real-time cart state management
- Cart item quantity management
- Persistent cart state across navigation: in the browser for guests, in the database for signed-in users

### **💳 Checkout and Accounts**

- Registration, login and profile update with Laravel Sanctum tokens that last 30 days; a new password needs the current one and ends the other sessions
- Checkout in steps: shipping, invoice and payment details, each saved in its own table (a demonstration, no payment is taken). Of the card only the last four digits, the holder and the date are kept
- Purchase history in the user panel
- Newsletter sign-up and contact form saved in the database

### **🔀 Seamless Navigation**

- Vue Router for single-page application experience
- Smooth transitions between views
- Sidebar with categories and brands
- Guarded routes for signed-in users and a 404 page
- Back/forward browser support

### **📊 State Management**

- Global state management with Pinia (user session, cart, messages)
- Persistent cart state across pages
- Centralized application data flow
- Reactive state updates

### **📱 Responsive Design**

- Own styles in `frontend/src/assets/styles/main.css`, on top of the Tailwind reset
- Fully responsive layouts for all devices
- Modern CSS Grid and Flexbox
- Touch-friendly interface elements

### **⚡ Modern Build Tools**

- Vite for lightning-fast HMR (Hot Module Replacement)
- Optimized production builds
- Efficient code splitting
- Asset optimization

## 🛠️ Technologies Used

- **Laravel** - Robust PHP framework for backend
- **Vue.js 3** - Progressive JavaScript framework
- **Vue Router** - Official routing library for Vue
- **Laravel Sanctum** - Token authentication
- **Pinia** - State management library
- **MySQL** - Relational database management
- **Tailwind CSS** - Utility-first CSS framework
- **Vite** - Next generation frontend build tool
- **Composer** - PHP dependency management
- **NPM** - Node.js package management

## 🌍 API Configuration

### **API Endpoints**

The frontend retrieves its data from the Laravel API at `http://localhost:8000/api`:

| Method   | Path                             | Guard   | Purpose                              |
| -------- | -------------------------------- | ------- | ------------------------------------ |
| `POST`   | `/api/register`                  | none    | Create an account.                   |
| `POST`   | `/api/login`                     | none    | Issue a Sanctum token.               |
| `POST`   | `/api/demo/login`                | none    | A guest account, in the public demo only. |
| `POST`   | `/api/logout`                    | sanctum | Revoke the current token.            |
| `POST`   | `/api/user/update`               | sanctum | Update the account; a new password needs `current_password`. |
| `GET`    | `/api/products`                  | none    | The catalogue.                       |
| `GET`    | `/api/products/categories`       | none    | Category list.                       |
| `GET`    | `/api/products/brands/{category}`| none    | Brands within a category.            |
| `GET`    | `/api/products/category/{slug}`  | none    | Products in a category.              |
| `GET`    | `/api/products/brand/{brand}`    | none    | Products of a brand.                 |
| `GET`    | `/api/products/search`           | none    | Search the catalogue.                |
| `GET`    | `/api/products/{id}`             | none    | One product.                         |
| `GET`    | `/api/cart`                      | sanctum | The basket.                          |
| `POST`   | `/api/cart/add`                  | sanctum | Add a product, `quantity` pieces or one. |
| `POST`   | `/api/cart/update-quantity`      | sanctum | Change a quantity.                   |
| `DELETE` | `/api/cart/{id}`                 | sanctum | Remove a line.                       |
| `POST`   | `/api/cart/buy`                  | sanctum | Turn the basket into a purchase.     |
| `POST`   | `/api/checkout`                  | sanctum | Shipping, invoice and payment data.  |
| `GET`    | `/api/purchases`                 | sanctum | Purchase history.                    |
| `POST`   | `/api/subscribe`                 | sanctum | Newsletter sign-up.                  |
| `POST`   | `/api/contact`                   | sanctum | Contact message.                     |

### **Mock API Endpoint**

The first version of the application retrieved product data from:

```
https://run.mocky.io/v3/3266bd9d-30b5-4ace-bc63-71e411028060
```

The same catalogue is now created by `backend/database/seeders/ProductsTableSeeder.php`. The pages call `/api` on their own address. In development Vite passes the requests on to `VITE_API_TARGET` (`http://backend:80` in Docker); pages served from another host than the API are built with its address in `VITE_API_URL`.

### **Database Configuration**

Update `.env` in the Laravel `backend` folder to match your local MySQL configuration:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=shop_app
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

The tables and their relations:

![Entity relationship diagram of the shop_app database](database/ERD.png)

### **State Management Setup**

Pinia is configured in the `frontend/src/stores` folder: `auth.js` (user session), `cart.js` (cart on the server or in the browser) and `message.js` (the message box).

### **Tests**

`cd backend && php artisan test` runs on SQLite in memory and needs no database server.

## 📖 Usage Guide

### **1. Browse Products**

Visit the Vue application homepage to see all products retrieved from the API. The field above them searches by name, and the list beside it sorts them.

### **2. View Product Details**

Click on any product to navigate to its detail page with comprehensive information and the ability to add to cart.

### **3. Manage Shopping Cart**

- Add items from product list or detail pages
- Cart state persists across page navigation
- View cart contents and manage quantities

### **4. Backend Integration**

Laravel provides core logic and stores the data (users, carts, purchases, shipping, invoice and payment details, newsletter sign-ups, contact messages) in MySQL.

## 📊 Project Status

✅ **Completed** - Fully functional e-commerce application with cart management!

## 🎬 Demo

[![Watch the demo of the shop on YouTube](https://img.youtube.com/vi/WTi2i2wHPt0/hqdefault.jpg)](https://www.youtube.com/watch?v=WTi2i2wHPt0)

## 🤝 Contributing

Contributions are highly welcomed! Here's how you can help:

- 🐛 **Report bugs** - Found an issue? Let us know!
- 💡 **Suggest improvements** - Have ideas for better features?
- 🔧 **Submit pull requests** - Share your enhancements and solutions
- 📖 **Improve documentation** - Help make the project clearer

Feel free to open issues or reach out through GitHub for any questions or suggestions.

## 👨‍💻 Author

Created by **Dawid Olko** - Part of the full-stack web development series.

## ♿ Accessibility

An accessibility panel in the corner of every page changes text size, contrast, font and motion, and remembers the choice on the device. It sits on top of the markup and does not replace accessible markup.

## ❤️ Support

Like the project? You can support it with [GitHub Sponsors](https://github.com/sponsors/dawidolko) or [Buy Coffee](https://buycoffee.to/dawidolko).

## 📄 License

This project is open source and available under the [MIT License](LICENSE). Images keep their own terms, listed in [CREDITS.md](CREDITS.md).
