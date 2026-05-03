# 🍔 FastBite – Fast Food Shop Management System
**XAMPP | PHP | MySQL | Bootstrap 5 | JavaScript**

---

## ✅ Requirements
- XAMPP (Apache + MySQL + PHP 7.4 or higher)
- Any modern browser

---

## 🚀 Quick Setup (3 Steps)

### Step 1 – Copy Project
Copy the `fastfood` folder to your XAMPP htdocs directory:
- **Windows:** `C:\xampp\htdocs\fastfood`
- **Mac:**     `/Applications/XAMPP/htdocs/fastfood`
- **Linux:**   `/opt/lampp/htdocs/fastfood`

> ⚠️ The folder MUST be named `fastfood` for paths to work correctly.

### Step 2 – Import Database
1. Start Apache and MySQL in XAMPP Control Panel
2. Open `http://localhost/phpmyadmin`
3. Click **New** → Create database named `fastfood_db`
4. Select `fastfood_db` → click **Import** tab
5. Choose `database.sql` → click **Go**

### Step 3 – Open the Site
| Page         | URL                                           |
|--------------|-----------------------------------------------|
| Homepage     | `http://localhost/fastfood/`                  |
| Menu         | `http://localhost/fastfood/menu.php`          |
| Admin Panel  | `http://localhost/fastfood/admin/login.php`   |

---

## 🔐 Login Credentials

| Role   | Username | Password  |
|--------|----------|-----------|
| Admin  | `admin`  | `admin123`|
| User   | *(Register yourself at /user/register.php)* | |

---

## 📁 Project Structure
```
fastfood/
├── index.php              ← Homepage
├── menu.php               ← Food menu with filter + search
├── checkout.php           ← Checkout page
├── order_confirm.php      ← Order confirmation + receipt
├── contact.php            ← Contact form
├── database.sql           ← Import this into phpMyAdmin
│
├── includes/
│   ├── config.php         ← DB config, BASE_URL, helpers
│   ├── header.php         ← Navbar + cart sidebar
│   └── footer.php         ← Footer + Bootstrap JS
│
├── user/
│   ├── register.php       ← User registration
│   ├── login.php          ← User login
│   ├── logout.php         ← Logout
│   ├── profile.php        ← Edit profile + upload photo
│   └── orders.php         ← Order history
│
├── admin/
│   ├── login.php          ← Admin login
│   ├── logout.php         ← Admin logout
│   ├── dashboard.php      ← Stats overview
│   ├── orders.php         ← Manage + update orders
│   ├── menu.php           ← View/delete menu items
│   ├── add_item.php       ← Add food item
│   ├── edit_item.php      ← Edit food item
│   ├── customers.php      ← View customers
│   ├── messages.php       ← Contact messages
│   ├── admin_header.php   ← Admin layout header
│   └── admin_footer.php   ← Admin layout footer
│
├── assets/
│   ├── css/style.css      ← All styles (Red+Yellow theme)
│   ├── js/main.js         ← Cart, dark mode, search
│   └── images/            ← Food images go here
│
└── uploads/
    └── profiles/          ← User profile photos
```

---

## 🌟 Features

| Feature | ✓ |
|---|---|
| Admin login/logout | ✅ |
| Dashboard with stats | ✅ |
| Manage menu items (add/edit/delete) | ✅ |
| Toggle item availability | ✅ |
| Manage & update order status | ✅ |
| View customers with spend data | ✅ |
| View contact messages | ✅ |
| User register/login | ✅ |
| Profile edit + photo upload | ✅ |
| Order history | ✅ |
| Food menu with categories | ✅ |
| Search food items | ✅ |
| Category filter tabs | ✅ |
| Cart (localStorage, no reload) | ✅ |
| Checkout + place order | ✅ |
| Order confirmation + receipt | ✅ |
| Print receipt | ✅ |
| Cash on Delivery | ✅ |
| Contact form | ✅ |
| Dark mode (saved preference) | ✅ |
| Fully responsive (mobile/desktop) | ✅ |
| Dynamic BASE_URL (works in any folder) | ✅ |

---

## ⚠️ Troubleshooting

| Problem | Solution |
|---|---|
| "Connection failed" | Start MySQL in XAMPP; make sure database is imported |
| Blank/white page | Enable PHP error display in `php.ini`; check PHP version ≥7.4 |
| Images not showing | Confirm folder is named `fastfood` inside `htdocs` |
| Upload not working | Check `uploads/profiles/` folder exists and is writable |
| CSS not loading | Hard-refresh browser (Ctrl+Shift+R) to clear cache |

---

Made for students learning PHP + MySQL + Bootstrap 🎓
