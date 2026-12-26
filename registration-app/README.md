# Assignment 2 — Online Student Registration Form

A simple, responsive student registration form built with **HTML, CSS, JavaScript, jQuery, and PHP** (no database or framework).

## Project Files

- **`index.html`** — Registration form with full name, email, mobile, date of birth, course dropdown, gender radio buttons, skills checkboxes, address textarea, and a Register button.
- **`style.css`** — Clean, mobile-friendly stylesheet using CSS Grid, Flexbox, media queries, focus highlights, error states, and table styling.
- **`script.js`** — Plain JavaScript live character counter for the address field (max 200 characters) plus jQuery client-side validation with inline error messages under each invalid field.
- **`submit.php`** — Server-side handler that accepts `POST` only (returns HTTP `405` otherwise), re-validates every field on the server, escapes all output with `htmlspecialchars`, and displays the submitted details in a styled table with a **Back to form** button.
- **`Dockerfile`** — Container definition using `php:8.3-apache` that copies the project files into `/var/www/html/`.

## Validation Rules

- **Full name**: required, 2–60 characters, letters only (spaces, `.`, `'`, `-` allowed).
- **Email**: required, valid email format.
- **Mobile**: required, 10 digits starting with `6–9`.
- **Date of birth**: required, valid date strictly in the past.
- **Course**: required, chosen from the dropdown list.
- **Gender**: required, one option selected.
- **Skills**: required, at least one checkbox selected.
- **Address**: required, maximum 200 characters.

## Run Locally

Make sure PHP is installed (`php -v`), then run from inside this folder:

```bash
php -S localhost:8000
```

Open <http://localhost:8000> in your browser.

## Deploy on GitHub & Render (Free Docker Web Service)

1. **Push to GitHub**
   - Sign in to [GitHub](https://github.com) and create a new empty repository (for example, `student-registration-form`).
   - Run these commands inside the folder containing the project files:
     ```bash
     git init
     git add index.html style.css script.js submit.php Dockerfile README.md
     git commit -m "Assignment 2: Student registration form"
     git branch -M main
     git remote add origin https://github.com/<your-username>/<your-repo>.git
     git push -u origin main
     ```

2. **Deploy on Render**
   - Sign in to [Render](https://render.com) with your GitHub account.
   - Click **New +** → **Web Service** and select your GitHub repository.
   - Choose **Docker** as the **Runtime** and select the **Free** instance type.
   - If your repo contains a nested `registration-app/` subfolder, set **Root Directory** to `registration-app`.
   - Under **Environment Variables**, add `PORT` = `80` (Apache inside `php:8.3-apache` listens on port `80`).
   - Click **Create Web Service** and wait for the Docker image to build and go live.
