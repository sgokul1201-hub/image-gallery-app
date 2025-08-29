# 📸 Image Gallery App

A Laravel-based Image Gallery application that allows users to securely upload, manage, and view images in a clean, responsive gallery format.  

## ✨ Features
- 🚀 Built with **Laravel 12.0**
- 📤 Upload multiple image formats (JPG, JPEG, PNG, GIF, SVG, WEBP, etc.)
- 🖼️ Responsive and modern gallery view
- 🔍 Image preview with details
- 🗑️ Delete and manage uploaded images
- 🔒 Secure validation (file type & size restrictions)
- 📂 Organized image storage using Laravel Filesystem
- 🗄️ MySQL database integration

---

## 🛠️ Tech Stack
- **Backend:** Laravel (PHP)
- **Frontend:** Blade Templates + CSS
- **Database:** MySQL
- **Storage:** Laravel Filesystem

---

## ⚙️ Installation

1. Clone the repository:
   ```bash
   git clone https://github.com/sgokul1201-hub/image-gallery-app.git
   cd image-gallery-app
   ```

2. Install dependencies:
   ```bash
   composer install
   ```

3. Copy `.env` file and set up your environment:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Configure your database in `.env`:
   ```
   DB_DATABASE=gallery
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. Run migrations:
   ```bash
   php artisan migrate
   ```

6. Run command:
   ```bash
   php artisan storage:link
   ```

7. Start the development server:
   ```bash
   php artisan serve
   ```

---

## 👨‍💻 Usage
1. Upload your images using the dashboard.
2. View uploaded images in a responsive gallery.
3. delete images as needed.

---

## 📷 Screenshots
https://prnt.sc/cH4u3YxeHyQ0

---

## 🤝 Contributing
Pull requests are welcome. For major changes, please open an issue first to discuss what you would like to change.  

---

## 📜 License
This project is open-source and available under the [MIT License](LICENSE).

---

## 👤 Author
**Gokul S**  
Madurai, India – 625001  
📞 +91 9384585332  
📧 sgokul12012005@gmail.com
