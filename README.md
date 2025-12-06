# GadgetShop — Full-Featured E-commerce Platform

A complete PHP + MySQL e-commerce website for gadgets with admin panel, payment gateway integration, and modern responsive UI. Built with MDBootstrap for a professional look on both mobile and desktop.

## 🚀 Features

### User Features
- **Authentication System**
  - User registration with secure password hashing
  - Login/logout functionality with session management
  - User profile with order history
  
- **Product Browsing**
  - Product listing with search and filters (category, price sorting)
  - Detailed product pages with image gallery, specifications, and reviews
  - Product ratings and customer testimonials
  - Related products suggestions
  
- **Shopping Cart**
  - Session-based cart system
  - Add/remove items, update quantities
  - Real-time total calculation
  - Persistent cart across pages
  
- **Checkout & Payment**
  - Multi-step checkout process
  - Shipping address form
  - Multiple payment methods:
    - **Razorpay** integration (configurable in admin)
    - **Stripe** integration (configurable in admin)
    - **Cash on Delivery** (enable/disable in admin)
  - Tax and shipping calculation
  - Order confirmation and tracking
  
- **Order Management**
  - Order history with status tracking
  - Order status: Pending → Packed → Shipped → Delivered
  - Support for returns and cancellations

### Admin Features
- **Secure Authentication**
  - Admin login with role-based access control (Super Admin, Editor)
  - Protected admin routes with session verification
  - Admin logout functionality
  
- **Dashboard**
  - Quick stats: Products, Orders, Users, Revenue
  - Quick action buttons for common tasks
  
- **Product Management (CRUD)**
  - Add new products with image upload
  - Edit existing products
  - Delete products
  - Manage product details: title, description, price, SKU, stock
  - Category and brand assignment
  - Product status (Active/Inactive)
  
- **Order Management**
  - View all orders with user details
  - Update order status (Pending, Packed, Shipped, Delivered, Cancelled, Returned)
  - Filter and search orders
  
- **Settings**
  - Configure payment gateway (Razorpay or Stripe)
  - Set API keys for payment gateways
  - Enable/disable Cash on Delivery
  - Configure currency, tax rate, and shipping costs
  - All settings stored in database

### Design Features
- **Responsive Design**
  - Mobile-first approach with adaptive layouts
  - Desktop: Professional navbar, grid layouts, sidebar filters
  - Mobile: Bottom navigation bar, card-based layouts, touch-friendly buttons
  
- **Modern UI/UX**
  - Material Design inspired components
  - Gradient backgrounds and smooth animations
  - Card-based layouts with shadows and hover effects
  - Font Awesome icons throughout
  - Professional color scheme with primary gradients
  
- **Dark Mode**
  - Toggle with button in navbar or Ctrl+Shift+D
  - Persistent preference in localStorage
  - Adaptive colors for all components
  
- **Visual Enhancements**
  - Product image placeholders (SVG demo images included)
  - Star ratings on products and reviews
  - Status badges with color coding
  - Loading animations and transitions
  - Category icons and visual hierarchy

## 📋 Requirements
- XAMPP (Apache + MySQL) on Windows
- PHP 7.4 or higher (bundled with XAMPP)
- Modern web browser with JavaScript enabled

## 🛠️ Installation (Windows / XAMPP)

1. **Copy project files**
   ```
   Copy the `gadgetshop` folder to C:\xampp\htdocs\
   ```

2. **Start XAMPP services**
   - Open XAMPP Control Panel
   - Start Apache
   - Start MySQL

3. **Import database schema**
   
   **Option A: Using phpMyAdmin**
   - Navigate to http://localhost/phpmyadmin
   - Click "Import" tab
   - Choose `database.sql` file from the project
   - Click "Go"
   
   **Option B: Using MySQL CLI**

   **Option B: Using MySQL CLI**
   ```powershell
   cd C:\xampp\mysql\bin
   .\mysql -u root < "C:\xampp\htdocs\gadgetshop\database.sql"
   ```

4. **Configure database connection**
   - Open `includes/db.php`
   - Update database credentials if needed:
     ```php
     define('DB_HOST', '127.0.0.1');
     define('DB_USER', 'root');
     define('DB_PASS', '');  // Default XAMPP has no password
     define('DB_NAME', 'gadgetshop');
     ```

5. **Add product images (optional)**
   - Demo SVG images are included: `phone1.jpg`, `laptop1.jpg`, `placeholder.png`
   - Add your own images to `assets/images/` folder
   - Supported formats: JPG, PNG, WebP

6. **Access the website**
   - User site: http://localhost/gadgetshop/
   - Admin panel: http://localhost/gadgetshop/admin/login.php
   - **Setup verification**: 
   - Default admin credentials:
     - Email: `admin@example.com`
     - Password: `admin123` (⚠️ Change immediately in production!)


## 🎯 Quick Start Guide

### For Users
1. Browse products at http://localhost/gadgetshop/products/list.php
2. Register an account at http://localhost/gadgetshop/auth/register.php
3. Add products to cart
4. Proceed to checkout
5. View orders in your profile

### For Admins
1. Login at http://localhost/gadgetshop/admin/login.php
2. **Dashboard**: Overview of store stats
3. **Products**: Add/edit/delete products with image uploads
4. **Orders**: Manage order status and fulfillment
5. **Settings**: Configure payment gateways and store settings

## 🎨 UI Features Implemented

### Desktop Experience
- Professional navbar with dropdown menus
- Grid-based product layouts (3-4 per row)
- Sidebar filters on product listing
- Large product images with zoom capability
- Detailed checkout forms with validation
- Admin dashboard with data tables

### Mobile Experience
- Fixed bottom navigation (Home, Products, Cart, Profile)
- Card-based scrollable product list
- Touch-friendly buttons (48px+ tap targets)
- Collapsible filters
- Native app-like transitions
- Responsive forms optimized for mobile input

### Dark Mode
- Toggle button in navbar (moon/sun icon)
- Keyboard shortcut: Ctrl+Shift+D
- Saved preference in localStorage
- All components adapt to dark theme

## 💳 Payment Gateway Setup

### Razorpay Integration
1. Login to admin panel
2. Go to Settings
3. Select "Razorpay" as active gateway
4. Enter your Razorpay Key ID and Secret
5. Save settings
6. Users will see Razorpay payment option at checkout

### Stripe Integration
1. Login to admin panel
2. Go to Settings
3. Select "Stripe" as active gateway
4. Enter your Stripe Publishable and Secret keys
5. Save settings
6. Note: Stripe requires server-side checkout session creation

### Cash on Delivery
- Enable/disable in admin Settings
- No additional configuration required

## 📁 Project Structure

```
gadgetshop/
├── admin/                  # Admin panel
│   ├── auth_check.php     # Admin authentication middleware
│   ├── dashboard.php      # Admin dashboard
│   ├── login.php          # Admin login
│   ├── logout.php         # Admin logout
│   ├── products.php       # Product listing (CRUD)
│   ├── product_add.php    # Add product
│   ├── product_edit.php   # Edit product
│   ├── orders.php         # Order management
│   └── settings.php       # Store settings
├── assets/
│   ├── css/
│   │   └── style.css      # Custom styles with dark mode
│   ├── images/            # Product images
│   └── js/
│       └── app.js         # Frontend JavaScript
├── auth/
│   ├── login.php          # User login
│   └── register.php       # User registration
├── cart/
│   └── cart.php           # Shopping cart
├── checkout/
│   └── checkout.php       # Checkout with payment gateways
├── includes/
│   ├── db.php             # Database connection
│   ├── header.php         # Site header
│   └── footer.php         # Site footer with mobile nav
├── products/
│   ├── list.php           # Product listing with filters
│   └── detail.php         # Product detail page
├── profile/
│   └── profile.php        # User profile and orders
├── database.sql           # Database schema
├── index.php              # Homepage
└── README.md              # This file
```

## 🔒 Security Notes

⚠️ **Important for Production:**
- Change default admin password immediately
- Use strong passwords (min 12 characters)
- Enable HTTPS (SSL certificate)
- Validate and sanitize all user inputs
- Add CSRF protection to forms
- Use prepared statements (already implemented)
- Set proper file upload restrictions
- Enable PHP error logging (disable display_errors)
- Restrict admin folder with .htaccess
- Use environment variables for sensitive config

## 🐛 Troubleshooting

**Database connection error:**
- Verify MySQL is running in XAMPP
- Check credentials in `includes/db.php`
- Ensure database `gadgetshop` exists

**Images not showing:**
- Check `assets/images/` folder exists
- Verify file permissions
- Use correct image filenames in database

**Admin can't login:**
- Default credentials: `admin@example.com` / `admin123`
- Check `admin_users` table in database
- Clear browser cookies/session

**Payment gateway not working:**
- Verify API keys in Settings
- Check browser console for errors
- Razorpay/Stripe test mode vs live mode
- Ensure JavaScript is enabled

## 🚧 Next Steps (Production Enhancements)

### Essential
- [ ] Add CSRF token validation
- [ ] Implement password reset via email
- [ ] Add email notifications for orders
- [ ] Create admin user management interface
- [ ] Add product inventory alerts
- [ ] Implement coupon/discount system

### Advanced
- [ ] Multi-vendor support
- [ ] Product variants (size, color) management
- [ ] Advanced analytics and reports
- [ ] Wishlist functionality
- [ ] Product comparison feature
- [ ] Live chat support integration
- [ ] SMS notifications for order updates
- [ ] Invoice PDF generation
- [ ] Shipment tracking integration
- [ ] SEO optimization (meta tags, sitemaps)

## 📞 Support & Customization

This is a fully functional e-commerce platform ready for customization. You can:
- Modify the color scheme in `assets/css/style.css`
- Add more product categories in database
- Customize email templates
- Add shipping carrier integrations
- Implement additional payment methods
- Create mobile apps using the same backend

## 📝 License

This project is a demonstration scaffold. Use it as a starting point for your own e-commerce projects.

---

**Built with:** PHP, MySQL, MDBootstrap, Font Awesome, Razorpay, Stripe
