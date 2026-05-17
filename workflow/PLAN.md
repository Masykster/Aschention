# CRM — Development Plan

> **This file:** Current and upcoming work only. No completed phases.
> **Completed phases:** [ARCHIVE.md](./ARCHIVE.md)
> **Stable API contracts:** [SPEC.md](./SPEC.md)

---

## Implementation Order

| Order | Phase | Scope | Status |
|---|---|---|---|
| **1** | [Phase 1 — Backend Foundation](#phase-1--backend-foundation) | Routes, Controllers, Requests, Policies | 🔜 Next |
| **2** | [Phase 2 — Seeders & Dev Data](#phase-2--seeders--dev-data) | Factories, Seeders, Roles seeder | After 1 |
| **3** | [Phase 3 — App Shell & Shared UI](#phase-3--app-shell--shared-ui) | AppLayout, HandleInertiaRequests, base components | After 2 |
| **4** | [Phase 4 — Dashboard Page](#phase-4--dashboard-page) | KPI cards, charts, activity feed | After 3 |
| **5** | [Phase 5 — Contacts Module](#phase-5--contacts-module) | Index, Show, Create, activity timeline | After 4 |
| **6** | [Phase 6 — Companies Module](#phase-6--companies-module) | Index, Show, linked contacts + deals | After 5 |
| **7** | [Phase 7 — Deals Kanban](#phase-7--deals-kanban) | Board, drag & drop, DealSlideOver, List view | After 6 |
| **8** | [Phase 8 — Activities Module](#phase-8--activities-module) | Index (list + calendar), LogActivity, complete | After 7 |
| **9** | [Phase 9 — Settings & Permissions](#phase-9--settings--permissions) | Pipeline builder, custom fields, team, profile | After 8 |
| **10** | [Phase 10 — Email & Notifications](#phase-10--email--notifications) | Email send/log, in-app notifications, Reverb | After 9 |
| **11** | [Phase 11 — Search & Import/Export](#phase-11--search--import--export) | Global Cmd+K search, CSV import contacts, export | After 10 |
| **12** | [Phase 12 — DX & Polish](#phase-12--dx--polish) | Tests, README, Docker setup, performance | Last |

---

## Phase 1 — Backend Foundation

> **Start here. Nothing else works without this.**

### Goal

Establish all routes, controllers, form request validation, and model policies so that the backend is fully functional and testable with Postman/Tinker — even before any frontend pages exist.

### Files to create

| File | Notes |
|---|---|
| `routes/web.php` | Auth routes (Breeze) + `/app/*` protected group (see SPEC.md for full route list) |
| `app/Http/Controllers/DashboardController.php` | `index` — return KPI data + chart arrays via `Inertia::render` |
| `app/Http/Controllers/ContactController.php` | Full resource. Eager-load: `company`, `owner`, `tags`, `deals` on `show` |
| `app/Http/Controllers/CompanyController.php` | Full resource. Eager-load: `contacts`, `deals` on `show` |
| `app/Http/Controllers/DealController.php` | Full resource + `moveStage` (PATCH `/deals/{deal}/stage`) |
| `app/Http/Controllers/ActivityController.php` | Full resource + `complete` (PATCH `/activities/{id}/complete`) |
| `app/Http/Controllers/PipelineController.php` | Full resource + `reorderStages` (POST `/pipelines/{id}/stages/reorder`) |
| `app/Http/Controllers/Settings/PipelineSettingsController.php` | Stage CRUD + reorder |
| `app/Http/Controllers/Settings/CustomFieldController.php` | CRUD per `entity_type` |
| `app/Http/Controllers/Settings/TagController.php` | Index, store, destroy |
| `app/Http/Controllers/Settings/TeamController.php` | List members, invite, remove, change role |
| `app/Http/Controllers/Settings/ProfileController.php` | Update name/email/avatar, change password |
| `app/Http/Requests/StoreContactRequest.php` | Validate all contact fields |
| `app/Http/Requests/UpdateContactRequest.php` | Same fields, `sometimes` rules |
| `app/Http/Requests/StoreDealRequest.php` | name, amount, close_date, pipeline_id, stage_id |
| `app/Http/Requests/UpdateDealRequest.php` | |
| `app/Http/Requests/StoreActivityRequest.php` | type, subject, body, due_date (conditional) |
| `app/Http/Resources/ContactResource.php` | Includes nested company, owner, tags |
| `app/Http/Resources/DealResource.php` | Includes stage, pipeline, contact, company |
| `app/Http/Resources/ActivityResource.php` | Includes owner, associated entity |
| `app/Policies/ContactPolicy.php` | `member` = own; `admin` = all team |
| `app/Policies/DealPolicy.php` | Same pattern |
| `app/Policies/CompanyPolicy.php` | Same pattern |
| `app/Policies/PipelinePolicy.php` | `admin` and `super_admin` only |

### Decisions needed before starting

1. **Team scoping strategy** — should all queries auto-scope via a global scope on models, or via explicit `->where('team_id', auth()->user()->team_id)` in each controller?
   - Recommendation: global scope via `HasTeamScope` trait on Contact, Company, Deal, Pipeline. Ask maintainer.

2. **Inertia response format for lists** — pass raw paginated collection or use API Resources?
   - Recommendation: use `ContactResource::collection($contacts)` → consistent shape even if we add an API later.

### Checklist

- [ ] `routes/web.php` — full route tree matching SPEC.md
- [ ] `HandleInertiaRequests` registered in `bootstrap/app.php`
- [ ] All controllers created, returning `Inertia::render('ModuleName/PageName', [...])`
- [ ] All form requests with validation rules
- [ ] All policies registered in `AuthServiceProvider` (or via `#[Policy]` attribute)
- [ ] Confirm `php artisan route:list` matches SPEC.md route table exactly

---

## Phase 2 — Seeders & Dev Data

> **After Phase 1. Needed for frontend development to have real data.**

### Goal

Realistic demo data so every frontend page can be developed and visually verified without manually creating records.

### Files to create

| File | Notes |
|---|---|
| `database/seeders/RolesAndPermissionsSeeder.php` | Roles: `super_admin`, `admin`, `member`. See SPEC.md for full permissions list |
| `database/seeders/TeamAndUserSeeder.php` | 1 team "Acme Corp", 1 super_admin, 1 admin, 2 members |
| `database/seeders/PipelineSeeder.php` | 1 default "Sales Pipeline" with 6 stages |
| `database/seeders/DemoDataSeeder.php` | 20 companies, 50 contacts, 30 deals, 20 activities |
| `database/factories/ContactFactory.php` | Realistic fake: name, email, phone, lifecycle_stage |
| `database/factories/CompanyFactory.php` | name, domain, industry, employee_count, annual_revenue |
| `database/factories/DealFactory.php` | name, amount (50k–2M), close_date (past + future mix) |
| `database/factories/ActivityFactory.php` | type spread: 40% task, 25% call, 20% note, 15% email |
| `database/seeders/DatabaseSeeder.php` | Calls all seeders in correct dependency order |

### Default credentials (after seeding)

| Role | Email | Password |
|---|---|---|
| super_admin | admin@aschention.test | password |
| admin | manager@aschention.test | password |
| member | sales@aschention.test | password |

### Checklist

- [ ] `DatabaseSeeder.php` calls seeders in order: Roles → Team/User → Pipeline → Demo
- [ ] `php artisan migrate:fresh --seed` runs clean
- [ ] All 50 contacts have a mix of lifecycle stages
- [ ] Deals are spread across all pipeline stages (not all in "Lead")
- [ ] Activities have a mix of completed/pending and past/future due dates

---

## Phase 3 — App Shell & Shared UI

> **After Phase 2. Required before any page is buildable.**

### Goal

The layout wrapper and foundational UI components that every page depends on.

### Decisions needed

1. **Sidebar collapse on mobile** — hamburger button stores state in `useLocalStorage` (`@vueuse/core`) or just `ref`?
   - Recommendation: `useLocalStorage('sidebar-open', true)` — persists across page navigation.

2. **Toast/flash system** — custom toast or Headless UI? 
   - Recommendation: custom `useToast` composable reading Inertia `flash` shared prop + `v-show` toast component in `AppLayout`. No external dependency.

### Files to create

| File | Notes |
|---|---|
| `app/Http/Middleware/HandleInertiaRequests.php` | Share: `auth.user` (with team + permissions), `flash`, `notifications` |
| `resources/js/Layouts/AppLayout.vue` | Dark sidebar (slate-800) + top bar + main slot |
| `resources/js/Layouts/Partials/SidebarNav.vue` | Nav links, active state via `usePage().url` |
| `resources/js/Layouts/Partials/NotificationBell.vue` | Unread count badge + last 5 dropdown |
| `resources/js/Layouts/Partials/UserDropdown.vue` | Avatar, name, role label, logout |
| `resources/js/Components/UI/Modal.vue` | Sizes: sm/md/lg/xl. ESC + backdrop close |
| `resources/js/Components/UI/SlideOver.vue` | Right-panel, CSS `translate-x` animation |
| `resources/js/Components/UI/Badge.vue` | Lifecycle stage + deal status variants |
| `resources/js/Components/UI/Pagination.vue` | Wraps Inertia paginated `links` array |
| `resources/js/Components/UI/EmptyState.vue` | Icon (heroicon), title, description, action slot |
| `resources/js/Components/UI/ConfirmDialog.vue` | Uses Modal, confirm/cancel callbacks |
| `resources/js/Components/UI/AvatarInitials.vue` | Deterministic color from name hash |
| `resources/js/Components/UI/DatePicker.vue` | Wraps flatpickr |
| `resources/js/Composables/useDebounce.js` | `useDebounce(value, delay = 300)` |
| `resources/js/Composables/useToast.js` | Reads `$page.props.flash`, shows toast |

### npm packages to install

```bash
npm install vue-draggable-plus @vueuse/core flatpickr
```

### Checklist

- [ ] `HandleInertiaRequests` shares correct prop shape (see SPEC.md)
- [ ] `AppLayout.vue` renders `<slot />` in main area
- [ ] Active nav link is highlighted correctly on every route
- [ ] Notification bell shows unread count from shared prop
- [ ] All base UI components accept documented props and emit documented events
- [ ] Mobile sidebar toggle works

---

## Phase 4 — Dashboard Page

> **After Phase 3. First real page — validates the full data flow.**

### Files to create

| File | Notes |
|---|---|
| `resources/js/Pages/Dashboard/Index.vue` | Receives props from `DashboardController@index` |

### Props shape (from DashboardController)

```js
{
  stats: {
    total_contacts: int,
    contacts_change_pct: float,   // vs last 30 days
    open_deals: int,
    total_pipeline_value: float,
    deals_won_month: int,
    revenue_won_month: float,
  },
  revenue_by_month: [{ month: 'Jan 2025', value: 45000 }],  // 6 items
  deals_by_stage: [{ stage: 'Lead', count: 12, value: 50000 }],
  recent_contacts: Contact[],     // last 5, with company
  activities_today: Activity[],   // due today, with contact
  top_deals: Deal[],              // top 5 open by amount, with contact + stage
}
```

### UI sections

1. KPI row (4 cards) — total contacts (with ↑↓ % badge), open deals, pipeline value, won this month
2. Two-column: revenue line chart (vue-chartjs `LineChart`) | deals-by-stage horizontal bar list
3. Two-column: recent contacts table | today's activities list (with "Complete" button)

### Checklist

- [ ] `DashboardController@index` computes all stats from DB (not hardcoded)
- [ ] Revenue chart renders with real data
- [ ] "Complete" button on activity calls `router.patch` and updates list optimistically
- [ ] Page uses `AppLayout` via `defineOptions({ layout: AppLayout })`

---

## Phase 5 — Contacts Module

> **After Phase 4. Largest module — forms the template for Companies.**

### Files to create

| File | Notes |
|---|---|
| `resources/js/Pages/Contacts/Index.vue` | Paginated table, lifecycle stage tabs, search, bulk actions |
| `resources/js/Pages/Contacts/Show.vue` | Two-col: contact info (left) + activity timeline (right) |
| `resources/js/Components/Contacts/CreateContactModal.vue` | Inertia `router.post` to `/app/contacts` |
| `resources/js/Components/Activities/LogActivityModal.vue` | Reusable — type selector, conditional fields |

### Key behaviours

- Search is debounced 300ms, updates URL query param via `router.get` (preserves browser history)
- Lifecycle stage filter tabs: `All | Subscriber | Lead | MQL | SQL | Opportunity | Customer`
- Inline editing on Show page: click field → becomes `<input>`, blur → `router.patch`
- Tag input: typeahead against `/app/tags` endpoint, add/remove with `×` button
- Activity timeline filters by type (All / Calls / Emails / Tasks / Notes)
- "Log Activity" opens `LogActivityModal` with `contact_id` pre-filled

### Checklist

- [ ] Pagination works (page param in URL)
- [ ] Filters are combinable (stage + owner + search simultaneously)
- [ ] Bulk select → bulk delete sends array of IDs
- [ ] Tags save correctly via separate PATCH endpoint (not part of main contact update)
- [ ] Activity timeline shows newest first, with correct type icons

---

## Phase 6 — Companies Module

> **After Phase 5. Simpler than Contacts — no lifecycle stage.**

### Files to create

| File | Notes |
|---|---|
| `resources/js/Pages/Companies/Index.vue` | List with search + industry filter |
| `resources/js/Pages/Companies/Show.vue` | Company info + linked Contacts list + linked Deals list + activity timeline |
| `resources/js/Components/Companies/CreateCompanyModal.vue` | |

### Checklist

- [ ] Show page lists all contacts associated with company
- [ ] Show page lists all open deals associated with company
- [ ] Clicking a contact name navigates to `Contacts/Show`

---

## Phase 7 — Deals Kanban

> **After Phase 6. Most complex frontend phase.**

### Files to create

| File | Notes |
|---|---|
| `resources/js/Pages/Deals/Board.vue` | Kanban columns, drag & drop via `vue-draggable-plus` |
| `resources/js/Pages/Deals/List.vue` | Table view, toggle to Board |
| `resources/js/Components/Deals/DealCard.vue` | Card rendered in each column |
| `resources/js/Components/Deals/DealSlideOver.vue` | Right-panel: edit fields, Won/Lost buttons, timeline |
| `resources/js/Components/Deals/CreateDealModal.vue` | Quick create, pipeline + stage selector |

### Key behaviours

- `Board.vue` receives `current_pipeline` with stages → each stage has paginated `deals`
- Drag end calls `router.patch('/app/deals/{id}/stage', { stage_id })` — optimistic update
- On drag fail (server error): revert card position, show toast error
- Won column: green header. Lost column: red/muted header, cards greyed out
- "Mark as Won" / "Mark as Lost" buttons in `DealSlideOver` open `ConfirmDialog`
- On Won/Lost: `DealObserver` auto-logs an activity (backend)
- Board/List view preference stored in `useLocalStorage('deals-view', 'board')`

### Checklist

- [ ] Drag & drop works across all stages including Won/Lost
- [ ] Optimistic UI reverts correctly on failure
- [ ] `DealSlideOver` opens without full page navigation
- [ ] Pipeline selector dropdown switches pipeline correctly
- [ ] List view has same filter options as Board view

---

## Phase 8 — Activities Module

> **After Phase 7.**

### Files to create

| File | Notes |
|---|---|
| `resources/js/Pages/Activities/Index.vue` | List + calendar toggle, filter by type + status |

### Key behaviours

- Three status tabs: **Today** (due_date = today, not completed) | **Upcoming** | **Overdue**
- Type filter: All / Calls / Emails / Tasks / Notes / Meetings
- Each row: type icon, subject, associated entity name (link), due date, owner avatar, Complete button
- Calendar view (stretch goal — can be deferred to Phase 12)

### Checklist

- [ ] "Complete" marks `completed_at = now()`, moves item out of Today tab
- [ ] Overdue items show due date in red
- [ ] Activities created from Contact/Deal show page appear here

---

## Phase 9 — Settings & Permissions

> **After Phase 8.**

### Files to create

| File | Notes |
|---|---|
| `resources/js/Pages/Settings/Pipeline.vue` | Pipeline tabs, stage CRUD, drag-to-reorder, color picker |
| `resources/js/Pages/Settings/Team.vue` | Member list, invite modal, remove member |
| `resources/js/Pages/Settings/CustomFields.vue` | Entity tabs, field CRUD, drag-to-reorder |
| `resources/js/Pages/Settings/Tags.vue` | Tag list with color picker, delete |
| `resources/js/Pages/Settings/Profile.vue` | Avatar upload (preview), name/email, password |

### Decisions needed

1. **Stage color** — 6 preset Tailwind colors or full hex picker?
   - Recommendation: 6 presets (simpler, looks better). Ask maintainer.

2. **Custom field types** — text, number, date, select, checkbox, url. Any others needed now?

### Checklist

- [ ] Only `admin` and `super_admin` can access `/app/settings/*` (enforced via middleware)
- [ ] Pipeline stage reorder calls `POST /settings/pipelines/{id}/stages/reorder` with `[{id, order}]` array
- [ ] Invite sends signed-URL email (expires 48h)
- [ ] Removing a member shows confirmation: "Their owned records will be reassigned to you"
- [ ] Avatar upload: preview before save, stored in `storage/app/public/avatars/`

---

## Phase 10 — Email & Notifications

> **After Phase 9. Adds real-time capability.**

### Goal

In-app notifications via Laravel Reverb (WebSockets) + email sending from the CRM.

### Files to create

| File | Notes |
|---|---|
| `app/Notifications/ActivityDueReminder.php` | Mail + database channel |
| `app/Notifications/DealAssigned.php` | Database channel |
| `app/Notifications/ContactAssigned.php` | Database channel |
| `app/Jobs/SendCrmEmail.php` | Queued job — logs result to `email_logs` |
| `app/Events/NotificationCreated.php` | Broadcast via Reverb |
| `resources/js/bootstrap.js` | Laravel Echo + Reverb setup |

### Key behaviours

- `NotificationBell` component listens to `Echo.private('App.Models.User.{id}')` channel
- New notification → unread count increments in real-time without page reload
- Email send from Contact/Deal show page → queued job → on complete, logged as `email_logs` entry + Activity

### Checklist

- [ ] Queue worker processes `SendCrmEmail` job
- [ ] `email_logs` entry created on success and failure
- [ ] Notification bell count updates without page reload (Reverb)
- [ ] Due task reminder email sends 30 min before `due_date`

---

## Phase 11 — Search & Import/Export

> **After Phase 10.**

### Files to create

| File | Notes |
|---|---|
| `resources/js/Components/CommandPalette.vue` | Cmd+K global search — searches contacts, companies, deals |
| `app/Http/Controllers/SearchController.php` | `GET /app/search?q=` — returns top 5 of each entity type |
| `app/Http/Controllers/ImportController.php` | `POST /app/contacts/import` — parses CSV, maps columns |
| `app/Http/Controllers/ExportController.php` | `GET /app/contacts/export` — streams CSV download |
| `resources/js/Components/Contacts/ImportModal.vue` | Upload CSV → column mapping UI → confirm → import |

### Checklist

- [ ] Cmd+K opens palette, Escape closes
- [ ] Results show entity type (Contact/Company/Deal) with icon
- [ ] Clicking result navigates to correct Show page
- [ ] CSV import shows column mapping step before confirming
- [ ] Export streams file without loading all records into memory (chunked query)

---

## Phase 12 — DX & Polish

> **Last. Do once all features are stable.**

### Goals

- Full test coverage of critical paths
- Docker Compose for local setup
- Performance: N+1 query audit, cache dashboard stats
- Accessibility audit on main pages

### Checklist

- [ ] `php artisan test` — Feature tests for all controllers (CRUD + policy enforcement)
- [ ] `docker-compose.yml` — app + mysql + reverb
- [ ] Dashboard stats cached for 5 minutes (`Cache::remember`)
- [ ] All index queries use `->with([...])` (no N+1)
- [ ] README updated with setup instructions, screenshots, feature list

---

## Deferred / Backlog

| Feature | Notes |
|---|---|
| Twilio / Exotel call integration | Phone calls from within the CRM (like frappe/crm) |
| WhatsApp integration | Send/receive via frappe_whatsapp equivalent |
| ERPNext / ERP bridge | Invoice + accounting data from deals |
| Email template builder | Drag-and-drop email template editor |
| Calendar view for Activities | Full month/week calendar (Phase 8 stretch goal) |
| Lead scoring | Automatic score based on activity + lifecycle rules |
| List view scripting | Column visibility, custom cell renderers |
| i18n / localization | Indonesian language support (Bahasa Indonesia) |

---

## Design Principles

1. **Generic-first** — No hard-coded team names or business assumptions in controllers or components. All customization via database records (pipelines, custom fields, tags).

2. **Ask before deciding** — Document options, pick with the maintainer. Especially for: global scope strategy, field validation shape, breaking API changes.

3. **Props over inject for public API** — Vue components accept props for core inputs. provide/inject is for internal trees only (e.g. form context).

4. **Eager load always** — Every controller method that returns related data must use `->with([...])`. N+1 is a bug.

5. **Incremental, independently shippable** — Each phase merges and is usable on its own. A phase is not "done" until its checklist is fully checked.

6. **Inertia is the API** — We do not build a separate JSON REST API alongside Inertia pages. Controller methods return `Inertia::render()`. If a future public API is needed, it goes in `routes/api.php` as a separate concern.
