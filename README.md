# Glow Jewelry Store 💎

Welcome to the **Glow Jewelry Store**! This is a modern, responsive e-commerce web application dedicated to premium jewelry, featuring a sleek design with built-in dark mode support.

## ✨ Features

- **Storefront**: Browse a curated collection of elegant jewelry.
- **Dynamic Product Pages**: Detailed information for every item in the catalog.
- **Shopping Cart System**: Add, update, and remove items with a persistent cart experience.
- **Checkout Ready**: Streamlined checkout process for a smooth customer journey.
- **Modern UI**: Built with Bootstrap 5 for responsiveness and a professional look.
- **Dark Mode**: Toggle between light and dark themes for optimal viewing.
- **Database Backend**: Managed via MySQL for dynamic content and inventory.

## 🛠️ Technology Stack

- **Backend**: PHP 7.4+
- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Styling**: Bootstrap 5, FontAwesome 6 for icons.
- **Database**: MySQL

## 🚀 Getting Started

### Prerequisites

- A local server environment like **XAMPP**, **WAMP**, or **MAMP**.
- PHP 7.4 or higher.
- MySQL database.

### Installation

1. **Clone the repository**:

   ```bash
   git clone https://github.com/Hourahmed/Glow-Jewelry-Store.git
   ```

2. **Move to your server root**:
   Copy the `jewelry-store` folder to your `htdocs` (XAMPP) or `www` (WAMP) directory.

3. **Database Setup**:
   - Open **phpMyAdmin**.
   - Create a new database named `jewelry_store` (or the name specified in `db.php`).
   - Import the `jewelry-store.sql` file provided in the repository.

4. **Configure Database Connection**:
   Update `db.php` if your local MySQL credentials (username/password) differ from the defaults.

5. **Run the Application**:
   Open your browser and navigate to `http://localhost/jewelry-store`.

## 📂 Project Structure

- `index.php` - Homepage with featured products.
- `products.php` - Full product catalog.
- `product.php` - Individual product details.
- `cart.php` - Shopping cart management.
- `checkout.php` - Order processing.
- `db.php` - Database connection settings.
- `css/` - Custom stylesheets and theme colors.
- `js/` - JavaScript logic and theme toggling.
- `images/` - High-quality jewelry product images.
- `includes/` - Reusable components like footers.

## 🎨 Aesthetic

Glow Jewelry focuses on elegance and luxury. It uses a clean typography system, smooth hover animations, and a sophisticated color palette to ensure your products shine.

---

*Made with ❤️ for all jewelry lovers.*
