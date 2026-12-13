# Laravel developer portfolio

This Laravel and Blade demo lets a developer edit a seeded profile and create, edit, or delete projects. Each project belongs to the developer. Profile skills are entered as a comma-separated list and saved as JSON.

## Run locally

1. Install PHP 8.2 or newer with PDO SQLite, and Composer.
2. Copy `.env.example` to `.env`. Run `composer install` and `php artisan key:generate`.
3. Create an empty `database/database.sqlite` file, then run `php artisan migrate --seed`.
4. Run `php artisan serve` and open <http://127.0.0.1:8000>.

The demo uses one seeded developer. Edit the profile from the home page, then add a project to try the validation and project actions.
