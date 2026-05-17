# CRM — Project Context

## What this project is

**Aschention** is an open-source CRM web application inspired by [frappe/crm](https://github.com/frappe/crm) and HubSpot, built on a modern PHP/JS stack instead of the Frappe framework. It is designed for small-to-medium sales teams and is fully self-hostable.

**Stack:**
- Backend: Laravel 13 (PHP 8.3), Eloquent ORM, spatie/laravel-permission
- Frontend: Inertia.js v2 + Vue 3 (Composition API, `<script setup>`), Tailwind CSS
- Auth: Laravel Breeze (Inertia stack), signed invitation URLs
- Queue: Laravel Queues (database driver)
- Real-time: Laravel Reverb (WebSockets) or Pusher
- DB: MySQL 8

**Core entities:** Contact, Company, Deal, Pipeline, PipelineStage, Activity, Tag, CustomField, CustomFieldValue, EmailLog, Notification, Team, User

**Roles (spatie/laravel-permission):** `super_admin`, `admin`, `member`

**Status:** Early development — migrations and models are complete. Controllers, views, and frontend pages are in progress. See [PLAN.md](./.pi/PLAN.md) for what is being built next.

---

## Where to read before working

| Task | Read first |
|---|---|
| What are we building next | [PLAN.md](./.pi/PLAN.md) |
| Stable API contracts (routes, controller conventions, Inertia shared props) | [SPEC.md](./.pi/SPEC.md) |
| Why code is the way it is (decisions, bugs fixed, history) | [ARCHIVE.md](./.pi/ARCHIVE.md) |
| User workflow documentation (all three roles, edge cases) | [WORKFLOW.md](./.pi/WORKFLOW.md) |
| Form scripting user guide | [feats/form-scripting/guide.md](./.pi/feats/form-scripting/guide.md) |

---

## Key files

### Backend — Core

| File | Role |
|---|---|
| `routes/web.php` | All Inertia routes. Auth routes (Breeze) + protected `/app/*` group + settings routes |
| `app/Http/Middleware/HandleInertiaRequests.php` | Shares `auth.user`, `flash`, `notifications` to every Inertia page |
| `bootstrap/app.php` | Registers `HandleInertiaRequests` middleware |
| `app/Http/Controllers/DashboardController.php` | KPI stats, chart data, recent records — all passed via `Inertia::render` |

### Backend — CRM Controllers

| File | Role |
|---|---|
| `app/Http/Controllers/ContactController.php` | Resourceful. Index = paginated + filtered. Show = with activities, deals, tags |
| `app/Http/Controllers/CompanyController.php` | Resourceful. Scoped to team |
| `app/Http/Controllers/DealController.php` | Resourceful + `moveStage` (PATCH `/deals/{deal}/stage`) |
| `app/Http/Controllers/ActivityController.php` | Resourceful + `complete` (PATCH `/activities/{id}/complete`) |
| `app/Http/Controllers/PipelineController.php` | Resourceful + `reorderStages` |
| `app/Http/Controllers/Settings/*Controller.php` | Pipeline settings, CustomField, Tag, Team, Profile |

### Backend — Authorization

| File | Role |
|---|---|
| `app/Policies/ContactPolicy.php` | member = own records only; admin = all team records |
| `app/Policies/DealPolicy.php` | Same pattern as ContactPolicy |
| `app/Policies/CompanyPolicy.php` | Same pattern |
| `app/Policies/PipelinePolicy.php` | admin/super_admin only |
| `database/seeders/RolesAndPermissionsSeeder.php` | Defines all roles + permissions via spatie |

### Backend — Models

| File | Role |
|---|---|
| `app/Models/Contact.php` | BelongsTo Company, User (owner). HasMany Activities, Deals. MorphMany Tags (taggable) |
| `app/Models/Deal.php` | BelongsTo Pipeline, PipelineStage, Contact, Company, User. HasMany Activities |
| `app/Models/Activity.php` | Polymorphic: belongs to Contact OR Company OR Deal |
| `app/Models/Pipeline.php` | HasMany PipelineStages |
| `app/Models/CustomField.php` | HasMany CustomFieldValues. Scoped to entity_type |
| `app/Models/User.php` | HasRoles (spatie), BelongsTo Team |

### Frontend — Layout

| File | Role |
|---|---|
| `resources/js/Layouts/AppLayout.vue` | Main shell: fixed dark sidebar + top bar + notification bell + user dropdown |
| `resources/js/Layouts/Partials/SidebarNav.vue` | Nav links with active-state detection via `usePage().url` |
| `resources/js/Layouts/Partials/NotificationBell.vue` | Unread count badge + dropdown of last 5 notifications |
| `resources/js/Layouts/Partials/UserDropdown.vue` | Avatar, name, role, profile/settings/logout links |

### Frontend — Pages

| File | Role |
|---|---|
| `resources/js/Pages/Dashboard/Index.vue` | KPI cards, revenue chart (vue-chartjs), deals-by-stage, recent contacts, today's activities |
| `resources/js/Pages/Contacts/Index.vue` | Paginated table, lifecycle stage filter tabs, bulk actions, CSV import |
| `resources/js/Pages/Contacts/Show.vue` | Contact detail: inline editing, tags, associated deals, activity timeline |
| `resources/js/Pages/Deals/Board.vue` | Kanban board, drag & drop (vue-draggable-plus), deal cards, DealSlideOver |
| `resources/js/Pages/Deals/List.vue` | Table view of deals, toggle to Board view |
| `resources/js/Pages/Companies/Index.vue` | Company list with filters |
| `resources/js/Pages/Companies/Show.vue` | Company detail with contacts, deals, activities |
| `resources/js/Pages/Activities/Index.vue` | All activities: calendar + list view, filter by type |
| `resources/js/Pages/Settings/Pipeline.vue` | Pipeline CRUD, stage reorder (drag), stage color + probability |
| `resources/js/Pages/Settings/Team.vue` | Invite member, role management, remove member |
| `resources/js/Pages/Settings/CustomFields.vue` | Custom field CRUD per entity type |
| `resources/js/Pages/Settings/Profile.vue` | Avatar upload, name/email, password change |

### Frontend — Reusable Components

| File | Role |
|---|---|
| `resources/js/Components/UI/Modal.vue` | Backdrop + ESC close, size variants (sm/md/lg/xl) |
| `resources/js/Components/UI/SlideOver.vue` | Right-side panel, animated slide-in, title prop |
| `resources/js/Components/UI/Badge.vue` | Lifecycle stage and deal status colored badges |
| `resources/js/Components/UI/Pagination.vue` | Wraps Inertia paginated link data |
| `resources/js/Components/UI/EmptyState.vue` | Icon, title, description, optional action button |
| `resources/js/Components/UI/ConfirmDialog.vue` | Confirm/cancel modal with callback |
| `resources/js/Components/UI/AvatarInitials.vue` | Colored circle with initials from name string |
| `resources/js/Components/UI/DatePicker.vue` | Flatpickr wrapper component |
| `resources/js/Components/Contacts/CreateContactModal.vue` | Inertia form POST to `/app/contacts` |
| `resources/js/Components/Activities/LogActivityModal.vue` | Reusable — used in Contact, Deal, Company show pages |
| `resources/js/Components/Deals/DealCard.vue` | Card for Kanban board: name, company, amount, close date, owner |
| `resources/js/Components/Deals/DealSlideOver.vue` | Right-panel deal detail: editable fields, Won/Lost buttons, timeline |

### Frontend — Composables

| File | Role |
|---|---|
| `resources/js/Composables/useDebounce.js` | Debounces search inputs (300ms default) |
| `resources/js/Composables/useToast.js` | Reads `flash` from Inertia shared props, shows toast |
| `resources/js/Composables/useConfirm.js` | Programmatic confirm dialog helper |

---

## Running the project

```bash
# Backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve

# Frontend
npm install
npm run dev

# Queue worker (for emails, notifications)
php artisan queue:work

# Tests (PHP)
php artisan test

# Tests (JS — when added)
npm run test
```

---

## Commit style

```
feat: short description
fix: short description
refactor: short description
test: short description
docs: short description
```

One commit per coherent change — not one giant commit per session.

---

## Docs structure

```
.pi/
  AGENT.md     — this file. Project context for AI agents and new developers
  PLAN.md      — upcoming phases only (what is being built next)
  SPEC.md      — stable contracts (routes, controller conventions, shared props shape)
  ARCHIVE.md   — completed phases + decision rationale
  WORKFLOW.md  — user workflow docs for all three roles
  feats/       — user-facing feature docs
```

When a phase completes: move its section from PLAN.md into ARCHIVE.md, update SPEC.md if the API surface changed.
