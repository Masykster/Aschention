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

**Core entities:** Contact, Company, Deal, Pipeline, PipelineStage, Activity, Note, Task, Tag, CustomField, CustomFieldValue, EmailLog, Notification, Team, User

**Roles (spatie/laravel-permission):** `admin`, `manager`, `sales_user`

> ⚠️ **Role rename (from previous version):** `super_admin` → `admin`, `admin` → `manager`, `member` → `sales_user`.
> All policies, seeders, UI labels, and SPEC references use the new names. See ARCHIVE.md D-008.

**Status:** Early development — migrations and models are complete. Controllers, views, and frontend pages are in progress. See [PLAN.md](./.pi/PLAN.md) for what is being built next.

---

## Where to read before working

| Task | Read first |
|---|---|
| What are we building next | [PLAN.md](./.pi/PLAN.md) |
| Stable API contracts (routes, controller conventions, Inertia shared props) | [SPEC.md](./.pi/SPEC.md) |
| Why code is the way it is (decisions, bugs fixed, history) | [ARCHIVE.md](./.pi/ARCHIVE.md) |
| User workflow documentation (all three roles, edge cases) | [WORKFLOW.md](./.pi/WORKFLOW.md) |

---

## Key files

### Backend — Core

| File | Role |
|---|---|
| `routes/web.php` | All Inertia routes. Auth (Breeze) + protected `/app/*` group + settings routes |
| `app/Http/Middleware/HandleInertiaRequests.php` | Shares `auth.user`, `flash`, `notifications` to every Inertia page |
| `bootstrap/app.php` | Registers `HandleInertiaRequests` middleware |
| `app/Http/Controllers/DashboardController.php` | KPI stats, chart data, recent records — via `Inertia::render` |

### Backend — CRM Controllers

| File | Role |
|---|---|
| `app/Http/Controllers/ContactController.php` | Resourceful. Eager-load: `company`, `owner`, `tags`, `deals` on `show` |
| `app/Http/Controllers/CompanyController.php` | Resourceful. Scoped to team |
| `app/Http/Controllers/DealController.php` | Resourceful + `moveStage` + `markWon` + `markLost` |
| `app/Http/Controllers/ActivityController.php` | Resourceful + `complete` (PATCH) |
| `app/Http/Controllers/NoteController.php` | Resourceful. Body stored as HTML (Tiptap output). Standalone + optionally linked to Contact/Company/Deal |
| `app/Http/Controllers/TaskController.php` | Resourceful. Status: `todo/backlog/in_progress/done`. Priority: `low/medium/high` |
| `app/Http/Controllers/PipelineController.php` | Resourceful + `reorderStages` |
| `app/Http/Controllers/Settings/*` | Pipeline settings, CustomField, Tag, Team, Profile, Users |

### Backend — Authorization

| File | Role |
|---|---|
| `app/Policies/ContactPolicy.php` | `sales_user` = own; `manager`/`admin` = all team |
| `app/Policies/DealPolicy.php` | Same pattern as ContactPolicy |
| `app/Policies/CompanyPolicy.php` | Same pattern |
| `app/Policies/NotePolicy.php` | All roles create; `sales_user` = own; `manager`/`admin` = all |
| `app/Policies/TaskPolicy.php` | All roles create/view; `sales_user` = own assigned; `manager`/`admin` = all |
| `app/Policies/PipelinePolicy.php` | `manager` and `admin` only |
| `database/seeders/RolesAndPermissionsSeeder.php` | Roles: `admin`, `manager`, `sales_user` + all permissions |

### Backend — Models

| File | Role |
|---|---|
| `app/Models/Contact.php` | BelongsTo Company, User(owner). HasMany Activities, Deals, Notes, Tasks. MorphMany Tags |
| `app/Models/Deal.php` | BelongsTo Pipeline, PipelineStage, Contact, Company, User. HasMany Activities, Notes, Tasks |
| `app/Models/Note.php` | Standalone + optional FKs to contact/company/deal. `title` string, `content` longText (HTML) |
| `app/Models/Task.php` | `status` enum, `priority` enum. BelongsTo User(assigned_to). Optional FK to contact/deal |
| `app/Models/Activity.php` | Three nullable FKs (contact_id, company_id, deal_id) — at least one required |
| `app/Models/Pipeline.php` | HasMany PipelineStages. BelongsTo Team |
| `app/Models/User.php` | HasRoles (spatie), BelongsTo Team |

### Frontend — Layout

| File | Role |
|---|---|
| `resources/js/Layouts/AppLayout.vue` | Dark sidebar (slate-800) + top bar + main slot |
| `resources/js/Layouts/Partials/SidebarNav.vue` | Nav: Dashboard, Leads, Deals, Contacts, Organizations, **Notes**, **Tasks**, Call Logs |
| `resources/js/Layouts/Partials/NotificationBell.vue` | Unread count badge + dropdown last 5 |
| `resources/js/Layouts/Partials/UserDropdown.vue` | Avatar, name, role chip, profile/settings/logout |

### Frontend — Pages

| File | Role |
|---|---|
| `resources/js/Pages/Dashboard/Index.vue` | KPI cards, revenue chart, deals-by-stage, recent contacts, today's tasks |
| `resources/js/Pages/Contacts/Index.vue` | Paginated table, lifecycle tabs, bulk actions, CSV import |
| `resources/js/Pages/Contacts/Show.vue` | Detail: inline edit, tags, deals, activity + notes + tasks tabs |
| `resources/js/Pages/Deals/Board.vue` | Kanban, drag & drop (vue-draggable-plus), DealSlideOver |
| `resources/js/Pages/Deals/List.vue` | Table view, toggle to Board |
| `resources/js/Pages/Companies/Index.vue` | Company list with search + industry filter |
| `resources/js/Pages/Companies/Show.vue` | Detail: contacts, deals, activities |
| `resources/js/Pages/Activities/Index.vue` | List view, filter by type/status |
| `resources/js/Pages/Notes/Index.vue` | **Card grid layout.** Each card: Title, content preview (2 lines), author avatar + name, relative timestamp (e.g. "1 month ago"). Top-right `···` menu per card. Filter/Sort bar at top |
| `resources/js/Pages/Tasks/Index.vue` | **List view.** Columns: ☐ checkbox, Title, Status badge, Priority badge, Due Date, Assigned To (avatar + name), Last Modified. Filter bar: Priority select, Assigned To select, Status select, Due Date range |
| `resources/js/Pages/Settings/Pipeline.vue` | Pipeline CRUD, stage reorder, color + probability |
| `resources/js/Pages/Settings/Team.vue` | Member list with role dropdown (Admin / Manager / Sales User), Invite User button |
| `resources/js/Pages/Settings/CustomFields.vue` | Custom field CRUD per entity type |
| `resources/js/Pages/Settings/Profile.vue` | Avatar upload, name/email, password |

### Frontend — Components (Notes & Tasks specific)

| File | Role |
|---|---|
| `resources/js/Components/UI/RichTextEditor.vue` | Tiptap v2 editor. Toolbar buttons (in order): H1, **T** (paragraph), **B**, *I*, BulletList, OrderedList, TaskList, AlignLeft, AlignCenter, AlignRight, TextColor, Image, Table, HorizontalRule, Link, Blockquote, Code, `···` (more). Scrollable toolbar on overflow |
| `resources/js/Components/Notes/CreateNoteModal.vue` | Modal: Title* input + RichTextEditor for Content. Submit → POST `/app/notes` |
| `resources/js/Components/Notes/EditNoteModal.vue` | Same layout as Create. Title pre-filled, content pre-filled. Submit → PATCH `/app/notes/{id}`. Has external-link icon in header (open full page) |
| `resources/js/Components/Notes/NoteCard.vue` | Card component: white bg, shadow-sm, rounded-xl. Title bold, content preview 2-line clamp, footer: author avatar + name + timestamp. Top-right `···` dropdown: Edit, Delete |
| `resources/js/Components/Tasks/CreateTaskModal.vue` | Title, Status select, Priority select, Due Date (flatpickr), Assigned To (user select) |
| `resources/js/Components/Tasks/EditTaskModal.vue` | Same as create, pre-filled |

### Frontend — Composables

| File | Role |
|---|---|
| `resources/js/Composables/useDebounce.js` | 300ms debounce for search inputs |
| `resources/js/Composables/useToast.js` | Reads `$page.props.flash`, shows toast |
| `resources/js/Composables/useConfirm.js` | Programmatic confirm dialog |

---

## Running the project

```bash
# Backend
composer install && cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve

# Frontend
npm install
npm run dev

# Workers
php artisan queue:work
php artisan reverb:start   # real-time notifications

# Tests
php artisan test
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

---

## Docs structure

```
.pi/
  AGENT.md     — project context (this file)
  PLAN.md      — upcoming phases
  SPEC.md      — stable API contracts
  ARCHIVE.md   — completed phases + decision rationale
  WORKFLOW.md  — role workflow docs (admin / manager / sales_user)
  feats/       — user-facing feature docs
```