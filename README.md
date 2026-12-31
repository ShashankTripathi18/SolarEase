☀️ SolarEase – Solar Energy Service Management Platform

SolarEase is a web-based solar energy service management platform designed to simplify solar service operations and improve customer interaction through a centralized system.

The platform provides customers with access to solar-related services while allowing administrators to manage users, products, inventory, and service requests efficiently.

🚀 Key Features

👤 User Module

- User Registration and Login
- Secure Authentication
- Customer Dashboard
- Solar Service Information
- Service Request Management

🛠️ Admin Module

- Dedicated Admin Dashboard
- Customer and Service Management
- Product and Inventory Management
- Supplier Management
- Token-Based Service Management

☀️ Solar Services

- Subsidy Consultation
- Site Survey
- Equipment Counter
- Solar Scheme Information

💻 Technologies Used

Technology| Purpose
HTML5| Website Structure
CSS3| Styling and Responsive UI
JavaScript| Client-Side Functionality
PHP| Backend Development
MySQL| Database Management
XAMPP| Local Development Environment

📁 Project Structure

SolarEase/
│
├── admin/          # Admin dashboard
├── api/            # Backend API endpoints
├── assets/         # CSS, JavaScript and assets
├── inc/            # Database and shared components
├── sql/            # Database schema
│
├── index.php       # Homepage
├── login.php       # Login page
├── register.php    # Registration page
├── dashboard.php   # Customer dashboard
├── services.php    # Solar services
├── scheme.php      # Solar schemes
├── about.php       # About page
├── contact.php     # Contact page
│
├── app.js
├── style.css
└── .gitignore

⚙️ Installation & Setup

Follow these steps to run SolarEase locally:

1. Install "XAMPP" (https://www.apachefriends.org/).
2. Clone or download this repository.
3. Place the project folder inside "htdocs".
4. Start Apache and MySQL from XAMPP.
5. Open phpMyAdmin and create a database named "solarease".
6. Import the database schema from "sql/schema.sql".
7. Create "inc/config.local.php" using the example configuration file and enter your local database credentials.
8. Open the following URL in your browser:

http://localhost/solarease/

🔐 Configuration & Security

- Database credentials are stored in a separate local configuration file.
- Sensitive configuration files are excluded using ".gitignore".
- Prepared statements are used for database operations.
- Session-based authentication and CSRF protection are implemented.

Note: Never upload your actual "config.local.php" file or private credentials to GitHub.

🎯 Project Objective

The main objective of SolarEase is to create a centralized platform for managing solar energy services, customer requests, and administrative operations. It demonstrates practical implementation of frontend development, backend programming, database integration, and authentication.

👨‍💻 Developer

Shashank Tripathi

B.Tech – Computer Science & Engineering

- GitHub: "@ShashankTripathi18" (https://github.com/ShashankTripathi18)

---

⭐ If you find this project interesting, feel free to explore the repository!

Built with passion for technology and sustainable energy. ☀️
