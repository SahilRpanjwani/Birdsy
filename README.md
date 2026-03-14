# 🐦 Birdsy

A full-stack Twitter/X clone built with Laravel. Created as a college project — and a personal challenge after getting banned on Twitter.

---

## ✨ Features

**Core Social**
- Post, delete tweets with photo upload support
- Retweet, like, comment, and reply to comments
- Hashtag support with trending section
- Explore page to discover content

**Users & Profiles**
- Register, login, email verification
- Password reset and forgot password flow
- Profile setup, avatar upload, username editing
- Follow / unfollow system

**Messaging**
- Direct messages — only available between mutually following users
- Conversation threading

**Notifications**
- Real-time notifications for likes, comments, and retweets

**Admin**
- Admin role with dedicated dashboard

---

## 🛠️ Tech Stack

- **Backend:** Laravel (PHP)
- **Frontend:** Blade templates, Tailwind CSS, vanilla JS
- **Database:** MySQL
- **Auth:** Laravel Breeze
- **Local Server:** XAMPP

---

## ⚙️ Setup & Installation
```bash
# Clone the repo
git clone https://github.com/SahilRpanjwani/Birdsy.git
cd Birdsy

# Install dependencies
composer install
npm install

# Environment setup
cp .env.example .env
php artisan key:generate

# Configure your database in .env
DB_DATABASE=your_db_name
DB_USERNAME=your_username
DB_PASSWORD=your_password

# Run migrations
php artisan migrate

# Start the app
php artisan serve
npm run dev
```

> Requires PHP 8.x, Composer, Node.js, and a running MySQL instance (XAMPP recommended for local setup)

---

## 📸 Screenshots

*(Coming soon)*

---

## 👤 Author

**Sahil Panjwani**
- GitHub: [@SahilRpanjwani](https://github.com/SahilRpanjwani)
- LinkedIn: [linkedin.com/in/sahil-panjwani-6843a92b1](https://www.linkedin.com/in/sahil-panjwani-6843a92b1)
