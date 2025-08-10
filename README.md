# DocuPet Registration - Symfony + Docker

This project is a pet registration app built using Symfony 6 and Docker. It’s part of a full-stack coding challenge and includes a dynamic form for collecting pet details like type, breed, DOB or approximate age, and whether the pet is considered dangerous.

The idea was to keep the setup simple, portable, and fully containerized so it runs the same way across any system using Docker.

## Features

- **Pet Registration Form** with:
  - Pet Name (required)
  - Gender selection via interactive buttons
  - Pet Type dropdown (Dog / Cat / Other)
  - Breed input with dynamic datalist suggestions
  - Dangerous breed detection (Pitbull, Mastiff)
  - Date of Birth or Approximate Age toggle
  - Dangerous flag checkbox (auto-checked for dangerous breeds)
- **Form validation** on both client and server
- **Summary Page** showing pet details and computed age
- **Bootstrap 5 UI** with custom styling
- **Separation of concerns**:
  - Backend logic in Controller & Entity
  - Form definition in FormType
  - View rendering in Twig
  - JavaScript in separate file (`public/js/pet-register.js`)
  
### Requirements

- Docker Desktop
- Node.js (for Tailwind CSS build)
- Git (to clone the repo)

### Steps to Run the Project

1. **Clone the repository**

git clone https://github.com/your-username/docupet-registration.git
cd docupet-registration

2. **Start the containers**

docker-compose up -d


This brings up PHP (Symfony), MySQL, and Nginx — all via Docker.

3. **Build the Tailwind CSS**

Tailwind CSS is already compiled and available in public/build/app.css, so you don’t need to build it manually unless you modify styles.

If you want to recompile:

a. Using included binary (no setup needed)

    ./tailwindcss.exe -i ./public/styles/app.css -o ./public/build/app.css --minify

b. Or using npm (requires Node.js)

    npm install
    npx tailwindcss -i ./public/styles/app.css -o ./public/build/app.css --watch

4. **Access the app**

Open your browser and go to:

http://localhost:8080

## Tech Stack

* PHP 8.2 (via Docker)
* Symfony 6.x
* MySQL 8
* Twig templates
* Tailwind CSS (compiled manually)
* Nginx (for routing)

## Project Structure

docker-compose.yml        # Defines PHP, Nginx, MySQL
docker/nginx/             # Nginx config
public/                   # Public files, including compiled CSS
src/                      # Symfony PHP code
templates/                # Twig files
config/                   # Symfony config
.env                      # Environment variables
tailwind.config.js        # Tailwind config
README.md

## Notes

* All services run in Docker, so you don’t need to install PHP, MySQL, or Nginx locally.
* You can stop everything anytime using:

-> docker-compose down

* Make sure to have Docker Desktop running before starting.


## Installation

1. **Clone repository**  

   git clone <repo-url>
   cd <project-directory>

Install dependencies->

composer install
Set up .env database config
Example (MySQL):

DATABASE_URL="mysql://user:pass@127.0.0.1:3306/dbname?serverVersion=8&charset=utf8mb4"
Run migrations

php bin/console doctrine:database:create
php bin/console make:migration
php bin/console doctrine:migrations:migrate

Visit: http://127.0.0.1:8000/register