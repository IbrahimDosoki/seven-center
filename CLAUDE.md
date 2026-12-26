# CLAUDE.md — Seven Center Project Memory

This file is the single source of truth for the Seven Center Laravel project's architecture, conventions, design system, and development status. Read it first at the start of every session.

---

## Project Overview

- **Name:** SEVEN CENTER
- **Purpose:** Tutoring center management system built with Laravel 12 and PHP 8.2.
- **Target Users:** Students, teachers, assistants, and administrators of the tutoring center.
- **Main Features:** Role-based registration/login, attendance tracking, timetable management, payments/subscriptions, reporting and analytics.
- **Core Design Rule:** UI stays English during development. Arabic/RTL localization is done by the user at the very end themselves. Do NOT translate or add Arabic text.

## Technical Stack

| Layer | Technology | Notes |
|-------|-----------|-------|
| Framework | Laravel 12 | Streamlined structure — middleware/routing in `bootstrap/app.php`, providers in `bootstrap/providers.php`. No `app/Http/Kernel.php`. |
| PHP | 8.2 | Use constructor property promotion, explicit return types, type hints. |
| Database | MySQL | Migrations under `database/migrations/` |
| Frontend | Blade + Vite 7 + Tailwind CSS v4 | Assets under `public/assets/` and `resources/css/`, `resources/js/` |
| Auth Scaffolding | Laravel Breeze (Blade stack) | Customized auth views in `resources/views/auth/` |
| Testing | Pest PHP ^3.8 | Downgraded from v5 for PHP 8.2 compatibility |
| Code Formatter | Laravel Pint | Run `vendor/bin/pint --format agent` after PHP/Blade changes |
| Icons | Lucide (CDN) | `data-lucide` attributes |

## Directory Structure (relevant paths)

```
resources/
  views/
    layouts/guest.blade.php      # Two-panel auth shell (auth-art + auth-panel + auth-card)
    auth/
      login.blade.php
      register.blade.php
      forgot-password.blade.php
      reset-password.blade.php
      confirm-password.blade.php
      verify-email.blade.php
    components/auth-session-status.blade.php
    welcome.blade.php             # Root landing page (/)
public/
  assets/
    css/style.css, components.css, animations.css, pages.css, roles.css
    js/storage.js, components.js, auth.js, app.js, tailwind-config.js
  build/manifest.json             # Vite manifest
bootstrap/
  app.php                         # Middleware, exception, routing registration
  providers.php                   # Service providers
database/migrations/              # Role, students, teachers, subjects, levels, grades, terms, enrollments, attendance
```

## Architecture & Conventions

- **Artisan commands:** Use `php artisan make:` commands with `--no-interaction`. Never create models without user approval; prefer factories.
- **Pint:** After modifying any PHP/Blade file, run `vendor/bin/pint --format agent` before finalizing.
- **URL generation:** Prefer named routes with `route()`.
- **Controller/Model naming:** TitleCase, descriptive names (e.g., `isRegisteredForDiscounts`, not `discount()`).
- **PHP 8 constructor property promotion:** `public function __construct(public GitHub $github) { }`. No empty zero-parameter `__construct()` unless private.
- **No new base folders** without approval. **No dependency changes** without approval.
- **No verification scripts/tinker** when tests cover functionality.
- **No documentation files** unless explicitly requested by the user.

## Authentication & Authorization

- Registration: Students self-register; Teachers and Assistants are registered by Admin.
- Login / Logout / Password Reset / Forgot Password / Email Verify / Confirm Password all scaffolded via Breeze and customized.
- Auth pages use `layouts/guest.blade.php` shell: two-panel `auth-shell` with `auth-art` (brand + copy) and `auth-panel`/`auth-card` (form).
- Auth logic, routes, migrations, and business logic must NOT be modified unless verified necessary.

## Frontend Design System

- **Background:** Midnight Navy (#1b1b18)
- **Accents:** Electric Indigo, Amber (#FBBF24 / var(--amber-400))
- **Typography:** Plus Jakarta Sans / Inter / Manrope (Google Fonts)
- **Colors in CSS:** `--indigo-600`, `--amber-400`, `--success`, `--danger`, `--muted`, `--text-strong`, `--surface`, `--bg`, `--border`, `--navy-900`
- **Buttons:** `.btn`, `.btn-primary`, `.btn-outline`, `.btn-ghost`, `.btn-block`, `.btn-lg`
- **Inputs:** `.input`, `.with-ico`, `.input-wrap`, `.field`, `.field-error`
- **Cards:** `.card`, `.card-body`, `.card-foot`
- **Auth shell:** `.auth-shell`, `.auth-art`, `.auth-panel`, `.auth-card`, `.auth-foot`
- **Landing page:** `.landing`, `.landing-top`, `.landing-hero`, `.landing-roles`, `.landing-foot`
- **Responsive:** `@media (max-width: 960px)` for auth shell; `@media (max-width: 900px)` and `(max-width: 520px)` for landing roles grid; padding uses `px-4 sm:px-6 lg:px-8` pattern.
- **NO dark mode.** Do not implement dark mode.
- **Brand name:** SEVEN CENTER (brand mark "7"). All user-facing text updated from FIVE CENTER → SEVEN CENTER.

## UI Reference (Source of Inspiration)

- The UI design is inspired by the static frontend located at `C:\Users\hima\Desktop\Front-End\five-center`.
- **Before creating any new view**, always check that folder to see how the UI is structured and replicate its design language (colors, spacing, components, layout patterns).
- Assets were migrated from that folder into `public/assets/` (CSS/JS). Static assets may still contain FIVE CENTER references — do NOT blindly replace them.
- Keep the same design system: Midnight Navy background, Electric Indigo accents, Plus Jakarta Sans/Inter/Manrope fonts, Lucide icons.

## Brand Name Enforcement

- User-facing text must say SEVEN CENTER, not FIVE CENTER.
- Static assets under `public/assets/` (CSS/JS) may still contain FIVE CENTER references — do NOT blindly replace every occurrence; those are static assets, not user-facing view text.
- Do NOT rename DB tables, PHP namespaces, classes, routes, or internal identifiers unless clearly technically necessary.

## Git Status

- Branch: `main`
- Recent commits:
  - `ac895d4` Install Breeze and Run npm build and dev
  - `488b626` Finished the Migration Files
  - `02a1649` first commit
- Modified files include several migrations under `database/migrations/` and Blade views under `resources/views/`.
- Untracked: `public/assets/`
- Git user: IbrahimDosoki

## Development Status

| Area | Status |
|------|--------|
| Laravel Breeze installation | Completed |
| Auth view customization | Completed |
| Root landing page (`/`) | Completed |
| UI polish pass (branding + spacing) | Completed |
| Database: migrations | Completed |
| Database: models & relationships | Completed |
| Database: factories | Completed |
| Database: seeders (master data + demo) | Completed |
| Roles & Permissions (native Gates/Policies, CheckRole middleware) | Completed |
| Phase 6: Controller Authorization (`TeacherController`, `StudentController`, `AssistantController` with `$this->authorize()` CRUD) | Completed |
| Arabic/RTL localization | Pending (user will do at end themselves) |
| Dark mode | Not planned (user explicitly declined) |

## Current Task

No active task pending — Phase 6 (Controller Authorization) is complete. Next planned phase: Phase 7 (Blade Authorization `@can`/`@cannot` in dashboard views).

## Rules for Future Sessions

1. Read `CLAUDE.md` first.
2. Understand architecture and current status.
3. Identify last completed task and current task.
4. Inspect relevant source files before making changes.
5. Continue from documented progress; never restart completed work without a clear reason.
6. Ask the user only when an essential decision cannot be recovered.

## Maintenance

- Update this file after every Git commit and whenever explicitly requested.
- Automatic post-commit updates: **NOT configured**. No Git hook is installed. Recommend setting up a `post-commit` hook if automated updates are desired — ask for approval before installing.
- Never overwrite the entire file unnecessarily; preserve historical decisions.
- Do not document secrets, API keys, or `.env` values.
