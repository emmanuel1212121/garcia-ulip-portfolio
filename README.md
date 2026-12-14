# Northstar Studio Portfolio

A responsive student portfolio website built with **CodeIgniter 4**. This project follows the supplied group-project brief: it includes a Home/About area, Projects loaded from a model collection, a validated Contact form that does not persist submissions, a City College of Calapan school page, and Developer Info.

## Group members and module ownership

| Member | Module | Main files |
|---|---|---|
| Alex Reyes | About page and design system | `app/Views/pages/about.php`, `public/assets/style.css` |
| Sam Cruz | Projects and routing | `app/Models/ProjectModel.php`, `app/Controllers/Home.php`, `app/Config/Routes.php` |
| Jamie Santos | Contact and school page | `app/Views/pages/contact.php`, `app/Views/pages/school.php` |

## Requirements

- PHP 8.2 or newer
- Composer
- PHP `intl` and `mbstring` extensions

## Installation and running

```bash
composer install
cp env .env
php spark serve
```

Open `http://localhost:8080` in your browser. The default application URL is `http://localhost:8080/`; update `app.baseURL` in `.env` if deploying to another host.

## Routes

- `/` — Home and featured projects
- `/about` — Member bios and skills
- `/projects` — Complete project list from `ProjectModel`
- `/contact` — Validated contact form; intentionally does not save submissions
- `/school` — City College of Calapan Vision, Mission, and Philosophy
- `/developer` — Group ownership and OOP map

## OOP topics and where they appear

1. **Encapsulation** — `app/Models/ProjectModel.php`: the project collection is kept inside `ProjectModel`, and callers use `findAll()` or `featured()` rather than accessing the collection directly.
2. **Inheritance** — `app/Controllers/Home.php`: `Home` extends `BaseController`; CodeIgniter's controller behavior is reused by the portfolio controller.
3. **Abstraction / separation of concerns** — `app/Controllers/Home.php` handles request flow and validation, `app/Models/ProjectModel.php` handles project data, and `app/Views/` handles presentation.
4. **Polymorphism through framework contracts** — `Home::sendMessage()` returns a `RedirectResponse`, while the other actions return rendered view strings; both are valid controller responses handled by CodeIgniter's request lifecycle.

## GitHub collaboration workflow

1. Create one shared repository and add every member as a collaborator.
2. Use one branch per feature, such as `feature/projects`; do not commit directly to `main`.
3. Merge only through a pull request reviewed and approved by another member.
4. Use clear commit messages, for example `Add ProjectModel with featured project query`.
5. Keep commits spread across at least three different days. Each member should have at least 10 commits, 1 merged pull request, and 1 review on a teammate's pull request.
6. Keep this README updated with module ownership and the final repository link.

## Notes

Project data is currently a sample array inside `ProjectModel`, which is allowed by the supplied brief. It can be replaced with a database table later without changing the Projects view. The contact form validates name, email, and message on the server and uses CSRF protection, but deliberately does not write submissions to a database.
