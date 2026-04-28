# 🌿 EcoVerse – Sustainable Awareness Website
### Practical 10 | Mini Project | Environmental Sustainability

---

## 📋 Project Overview

**EcoVerse** is a fully animated, premium environmental sustainability awareness website built as a mini-project (Practical 10). It covers the theme of **Environmental Sustainability** with a complete 6-page website, validated forms, PHP backend, and MongoDB database integration.

---

## 🗂️ Project Structure

```
sustainable-website/
├── index.html          ← Home Page (Hero, Stats, Features, Testimonials)
├── about.html          ← About Page (Mission, Team, Timeline)
├── issues.html         ← Environmental Issues (6 crisis cards with data)
├── solutions.html      ← Solutions Page (9 solutions + daily tips)
├── gallery.html        ← Visual Gallery (9 items, filters, lightbox)
├── contact.html        ← Contact Page (validated form + newsletter)
│
├── css/
│   └── style.css       ← Full CSS (animations, responsive, design system)
│
├── js/
│   └── main.js         ← JavaScript (cursor, particles, validation, etc.)
│
├── php/
│   ├── db.php          ← MongoDB connection helper
│   ├── contact.php     ← Contact form handler (validation + DB save)
│   ├── newsletter.php  ← Newsletter subscription handler
│   └── admin.php       ← Admin panel (password-protected dashboard)
│
├── composer.json       ← PHP dependency manager config
├── .htaccess           ← Apache security & performance config
└── README.md           ← This file
```

---

## ✅ Requirements Checklist

| Requirement          | Status | Details |
|----------------------|--------|---------|
| Minimum 5 pages      | ✅ Done | 6 pages: Home, About, Issues, Solutions, Gallery, Contact |
| Form validation      | ✅ Done | Client-side JS + Server-side PHP validation |
| PHP backend          | ✅ Done | contact.php, newsletter.php, admin.php |
| Proper UI/UX         | ✅ Done | Premium animated design with particles, cursor, reveal effects |
| MongoDB database     | ✅ Done | Stores contacts & newsletter subscribers |

---

## 🚀 Setup & Installation

### Prerequisites
- **PHP** 7.4 or higher
- **MongoDB** 4.4 or higher
- **Composer** (PHP dependency manager)
- **Apache** or **Nginx** web server

### Step 1: Install MongoDB PHP Library
```bash
cd sustainable-website
composer install
```

### Step 2: Start MongoDB
```bash
# Start MongoDB service
mongod --dbpath /data/db

# Or on Linux with systemd:
sudo systemctl start mongod
```

### Step 3: Configure Database
Edit `php/db.php` if your MongoDB URI is different:
```php
define('MONGO_URI', 'mongodb://localhost:27017');
define('DB_NAME',   'ecoverse');
```

Or set environment variables:
```bash
export MONGO_URI="mongodb://localhost:27017"
export DB_NAME="ecoverse"
```

### Step 4: Run with PHP Built-in Server (Development)
```bash
cd sustainable-website
php -S localhost:8000
```
Then open: **http://localhost:8000**

### Step 5: Admin Panel
Open: **http://localhost:8000/php/admin.php**  
Default password: `ecoverse2025` (change in admin.php!)

---

## 📄 Pages Description

### 1. 🏠 Home (`index.html`)
- Animated hero with floating particles and grid background
- Live counter stats (temperature rise, plastic, species at risk)
- Feature cards for climate topics
- Call-to-action banner
- User testimonials

### 2. 👥 About (`about.html`)
- Mission and vision section
- Animated rotating Earth
- Team members grid
- Interactive timeline

### 3. ⚠️ Issues (`issues.html`)
- 6 environmental crisis cards with severity bars
- Animated fill indicators (Climate, Ocean, Deforestation, Biodiversity, Air, Water)
- Key data facts panel

### 4. 💡 Solutions (`solutions.html`)
- 9 solution cards (Solar, Wind, Reforestation, Circular Economy, EVs, etc.)
- 12-item daily tips grid
- Carbon footprint breakdown panel

### 5. 🖼️ Gallery (`gallery.html`)
- 9 visual story cards with CSS gradient illustrations
- Filter buttons (All, Forests, Oceans, Climate, Solutions, Wildlife)
- Lightbox modal with detailed descriptions

### 6. 📬 Contact (`contact.html`)
- Full contact form with **real-time validation**
- Fields: Name, Email, Phone, Topic (select), Organisation, Message, Source, Privacy checkbox, Newsletter opt-in
- Character counter for message field
- Newsletter subscription strip
- Admin submissions visible at `/php/admin.php`

---

## 🔒 Form Validation (Client + Server)

### Client-side (JavaScript):
- Name: letters only, min 2 characters
- Email: valid format (regex)
- Phone: optional, valid format if provided
- Topic: must select a value
- Message: minimum 20 characters, max 1000
- Privacy checkbox: must be checked
- Real-time inline error messages
- Character counter with warning at 900+

### Server-side (PHP):
- All fields sanitized with `htmlspecialchars` + `strip_tags`
- Same validation rules applied in PHP
- Rate limiting: 1 submission per 60 seconds per IP
- MongoDB injection-safe (uses official PHP driver)
- Returns JSON response `{ success: bool, message: string }`

---

## 🎨 Design Features

- **Custom cursor** with magnetic ring effect
- **Particle canvas** with 120 connected floating dots
- **Scroll progress bar** at page top
- **Reveal animations** on scroll (IntersectionObserver)
- **3D tilt effect** on cards (mousemove)
- **Animated stat counters** (eased number count-up)
- **Gallery lightbox** with category filters
- **Responsive** – works on mobile, tablet, desktop
- **Dark green nature theme** with gradient accents

---

## 🗃️ MongoDB Collections

### `contacts`
```json
{
  "_id": ObjectId,
  "name": "string",
  "email": "string",
  "phone": "string",
  "topic": "string",
  "organisation": "string",
  "message": "string",
  "how_found": "string",
  "newsletter": true,
  "ip_address": "string",
  "user_agent": "string",
  "submitted_at": ISODate,
  "status": "new"
}
```

### `newsletter`
```json
{
  "_id": ObjectId,
  "email": "string",
  "subscribed_at": ISODate,
  "status": "active",
  "source": "website"
}
```

---

## 🛠️ Tech Stack

| Layer      | Technology |
|------------|------------|
| Frontend   | HTML5, CSS3, Vanilla JavaScript |
| Styling    | Custom CSS (no frameworks) |
| Fonts      | Google Fonts (Playfair Display + DM Sans) |
| Backend    | PHP 7.4+ |
| Database   | MongoDB 4.4+ |
| Driver     | mongodb/mongodb (Composer) |
| Server     | Apache / PHP built-in |

---

## 👨‍💻 Credits

- **Project:** Practical 10 – Mini Project (Sustainable Awareness Website)
- **Theme:** Environmental Sustainability
- **Team:** EcoVerse Student Group, Pune, Maharashtra
- **Faculty Advisor:** Dr. Anil Desai

---

*"The Earth does not belong to us. We belong to the Earth." – Chief Seattle*
