# Aschention CRM

A modern, multi-tenant CRM platform built with **Laravel 13**, **Inertia.js**, **Vue 3**, and **Tailwind CSS**. Featuring a Kanban deal pipeline, rich-text notes, task management, RBAC permissions, real-time notifications, global search (Cmd+K), and CSV import/export.

## Features

- **Dashboard** — KPI cards, charts, recent activity feed
- **Contacts** — Full lifecycle management, bulk actions, CSV import/export
- **Companies** — Linked contacts and deals
- **Deals** — Kanban board with drag-and-drop, list view, pipeline stages
- **Activities** — Log calls, emails, meetings; mark complete
- **Notes** — Rich text editor (Tiptap), card grid layout
- **Tasks** — Status/priority toggles, assignment, filtering
- **Global Search** — Cmd+K command palette across all modules
- **Notifications** — Real-time via Laravel Reverb + database
- **Settings** — Team management, role assignment, pipeline builder, profile
- **RBAC** — Three roles: Admin, Manager, Sales User (Spatie Permission)

## Tech Stack

| Layer | Technology |
|---|---|
| Backend | Laravel 13, PHP 8.4 |
| Frontend | Vue 3 (Composition API), Inertia.js |
| Styling | Tailwind CSS |
| Rich Text | Tiptap (with table, task list, image, link extensions) |
| Auth | Laravel Breeze |
| Permissions | spatie/laravel-permission |
| Real-time | Laravel Reverb |
| Database | MySQL 8 / SQLite |

## Requirements

- PHP ≥ 8.2
- Composer
- Node.js ≥ 18
- MySQL 8+ (or SQLite for development)

## Installation

```bash
# Clone
git clone <repo-url> aschention-crm
cd aschention-crm

# Install dependencies
composer install
npm install

# Environment
cp .env.example .env
php artisan key:generate

# Database
php artisan migrate --seed

# Run
php artisan serve
npm run dev
```

### Default Credentials

| Role | Email | Password |
|---|---|---|
| Admin | admin@aschention.test | password |
| Manager | manager@aschention.test | password |
| Sales User | sales@aschention.test | password |

## Real-time Notifications

To enable real-time notifications, start the Reverb server:

```bash
php artisan reverb:start
```

## Testing

```bash
php artisan test
```

## CSV Import Format

The contacts import expects a CSV with these headers:

```
first_name,last_name,email,phone,job_title
```

## Project Structure

```
app/
├── Http/Controllers/    # Inertia controllers
├── Models/              # Eloquent models with HasTeamScope trait
├── Policies/            # Authorization policies
├── Notifications/       # RecordAssigned notification
└── Mail/                # SimpleEmail mailable

resources/js/
├── Components/          # Shared Vue components
├── Layouts/             # AppLayout with sidebar + command palette
└── Pages/               # Inertia page components
    ├── Contacts/
    ├── Companies/
    ├── Deals/
    ├── Activities/
    ├── Notes/
    ├── Tasks/
    ├── Dashboard/
    └── Settings/
```

## License

Proprietary — All rights reserved.
