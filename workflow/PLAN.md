# CRM — Development Plan

> **This file:** Current and upcoming work only. No completed phases.
> **Completed phases:** [ARCHIVE.md](./ARCHIVE.md)
> **Stable API contracts:** [SPEC.md](./SPEC.md)

---

## Implementation Order

| Order | Phase | Scope | Status |
|---|---|---|---|
| **1** | [Phase 1 — Backend Foundation](#phase-1--backend-foundation) | Routes, Controllers, Requests, Policies | ✅ Done |
| **2** | [Phase 2 — Seeders & Dev Data](#phase-2--seeders--dev-data) | Factories, Seeders, Roles seeder | ✅ Done |
| **3** | [Phase 3 — App Shell & Shared UI](#phase-3--app-shell--shared-ui) | AppLayout, HandleInertiaRequests, base components | ✅ Done |
| **4** | [Phase 4 — Dashboard Page](#phase-4--dashboard-page) | KPI cards, charts, activity feed | ✅ Done |
| **5** | [Phase 5 — Notes Module](#phase-5--notes-module) | Card grid, rich text editor, Create/Edit modal | ✅ Done |
| **6** | [Phase 6 — Tasks Module](#phase-6--tasks-module) | List view, status/priority, assign, filter | ✅ Done |
| **7** | [Phase 7 — Contacts Module](#phase-7--contacts-module) | Index, Show, Create, activity/notes/tasks tabs | ✅ Done |
| **8** | [Phase 8 — Companies Module](#phase-8--companies-module) | Index, Show, linked contacts + deals | ✅ Done |
| **9** | [Phase 9 — Deals Kanban](#phase-9--deals-kanban) | Board, drag & drop, DealSlideOver, List view | ✅ Done |
| **10** | [Phase 10 — Activities Module](#phase-10--activities-module) | Index list, LogActivity, complete | ✅ Done |
| **11** | [Phase 11 — Settings & Permissions](#phase-11--settings--permissions) | Pipeline builder, custom fields, team (role dropdown), profile | ✅ Done |
| **12** | [Phase 12 — Email & Notifications](#phase-12--email--notifications) | Email send/log, in-app notifications, Reverb | ✅ Done |
| **13** | [Phase 13 — Search & Import/Export](#phase-13--search--importexport) | Global Cmd+K, CSV import contacts, export | ✅ Done |
| **14** | [Phase 14 — DX & Polish](#phase-14--dx--polish) | Tests, README, performance | ✅ Done |

---

## Phase 1 — Backend Foundation

> **Start here. Nothing else works without this.**

### Goal

All routes, controllers, form validation, and model policies functional and testable before any frontend pages exist.

### New in this version

Roles are now `admin`, `manager`, `sales_user` (renamed from `super_admin`/`admin`/`member`).
Two new controllers: `NoteController` and `TaskController`.

### Files to create

| File | Notes |
|---|---|
| `routes/web.php` | Full route tree — see SPEC.md. Includes `/app/notes` and `/app/tasks` |
| `app/Http/Middleware/HandleInertiaRequests.php` | Share auth.user (with role string `admin`/`manager`/`sales_user`), flash, notifications |
| `app/Http/Controllers/DashboardController.php` | KPI + chart data |
| `app/Http/Controllers/ContactController.php` | Full resource |
| `app/Http/Controllers/CompanyController.php` | Full resource |
| `app/Http/Controllers/DealController.php` | Full resource + `moveStage`, `markWon`, `markLost` |
| `app/Http/Controllers/ActivityController.php` | Full resource + `complete` |
| `app/Http/Controllers/NoteController.php` | Full resource. `content` stored as raw HTML from Tiptap |
| `app/Http/Controllers/TaskController.php` | Full resource. Status/priority validation |
| `app/Http/Controllers/PipelineController.php` | Full resource + `reorderStages` |
| `app/Http/Controllers/Settings/PipelineSettingsController.php` | Stage CRUD + reorder |
| `app/Http/Controllers/Settings/CustomFieldController.php` | CRUD per `entity_type` |
| `app/Http/Controllers/Settings/TagController.php` | Index, store, destroy |
| `app/Http/Controllers/Settings/TeamController.php` | List members, invite, remove, change role (admin/manager/sales_user) |
| `app/Http/Controllers/Settings/ProfileController.php` | Update name/email/avatar, change password |
| `app/Http/Requests/StoreNoteRequest.php` | title required, content nullable HTML |
| `app/Http/Requests/UpdateNoteRequest.php` | Same, `sometimes` rules |
| `app/Http/Requests/StoreTaskRequest.php` | title required, status/priority enums, due_date nullable, assigned_to FK |
| `app/Http/Requests/UpdateTaskRequest.php` | |
| `app/Http/Requests/StoreContactRequest.php` | All contact fields |
| `app/Http/Requests/UpdateContactRequest.php` | |
| `app/Http/Requests/StoreDealRequest.php` | |
| `app/Http/Requests/UpdateDealRequest.php` | |
| `app/Http/Requests/StoreActivityRequest.php` | |
| `app/Http/Resources/NoteResource.php` | Includes owner (id, name, avatar_url) |
| `app/Http/Resources/TaskResource.php` | Includes assigned_to user, associated entity |
| `app/Http/Resources/ContactResource.php` | |
| `app/Http/Resources/DealResource.php` | |
| `app/Http/Resources/ActivityResource.php` | |
| `app/Policies/NotePolicy.php` | All create; sales_user = own; manager/admin = all |
| `app/Policies/TaskPolicy.php` | Same pattern |
| `app/Policies/ContactPolicy.php` | sales_user = own; manager/admin = all |
| `app/Policies/DealPolicy.php` | Same |
| `app/Policies/CompanyPolicy.php` | Same |
| `app/Policies/PipelinePolicy.php` | manager/admin only |

### Decisions needed before starting

1. **Note association** — should a Note created from the Notes index page be standalone (no FK), while a Note created from within a Contact/Deal show page auto-sets the FK? Recommendation: yes.
2. **Task `assigned_to` default** — auto-assign to current user or leave null until explicitly set? Recommendation: null, assignee is always explicit.
3. **Team scoping strategy** — global scope trait on all models or explicit in controllers? Recommendation: `HasTeamScope` trait on Contact, Company, Deal, Note, Task, Pipeline.

### Checklist

- [ ] `routes/web.php` matches SPEC.md route table exactly
- [ ] `NoteController` stores Tiptap HTML without stripping tags
- [ ] `TaskController@index` accepts filter params: `status`, `priority`, `assigned_to`, `due_date_from`, `due_date_to`
- [ ] All policies use new role names (`admin`, `manager`, `sales_user`)
- [ ] `HandleInertiaRequests` role field returns lowercase string (e.g. `'sales_user'`)
- [ ] `php artisan route:list` output matches SPEC.md

---

## Phase 2 — Seeders & Dev Data

> **After Phase 1.**

### Changes from previous version

- Role names updated: `admin`, `manager`, `sales_user`
- New seeders: `NoteSeeder`, `TaskSeeder`

### Files to create

| File | Notes |
|---|---|
| `database/seeders/RolesAndPermissionsSeeder.php` | Roles: `admin`, `manager`, `sales_user`. See SPEC.md for full permission list |
| `database/seeders/TeamAndUserSeeder.php` | 1 team "Acme Corp". admin@, manager@, 2× sales@ |
| `database/seeders/PipelineSeeder.php` | 1 default "Sales Pipeline" with 6 stages |
| `database/seeders/DemoDataSeeder.php` | Calls Contact/Company/Deal/Note/Task factories |
| `database/factories/NoteFactory.php` | Realistic title, HTML content (2–4 paragraphs), random owner |
| `database/factories/TaskFactory.php` | Spread across all status values, mix of priorities and due dates |
| `database/factories/ContactFactory.php` | |
| `database/factories/CompanyFactory.php` | |
| `database/factories/DealFactory.php` | |
| `database/factories/ActivityFactory.php` | |
| `database/seeders/DatabaseSeeder.php` | Roles → Team/User → Pipeline → DemoData |

### Default credentials

| Role | Email | Password |
|---|---|---|
| admin | admin@aschention.test | password |
| manager | manager@aschention.test | password |
| sales_user | sales@aschention.test | password |

### Checklist

- [ ] 10 seeded notes — mix of standalone + linked to contacts/deals
- [ ] 15 seeded tasks — spread: 4 todo, 3 backlog, 4 in_progress, 4 done
- [ ] Tasks have mix of assigned users and past/future due dates
- [ ] `php artisan migrate:fresh --seed` runs clean

---

## Phase 3 — App Shell & Shared UI

> **After Phase 2.**

### Changes from previous version

- Sidebar nav now includes **Notes** and **Tasks** links
- Role display in UserDropdown shows "Admin" / "Manager" / "Sales User" (human-readable)
- `RichTextEditor.vue` added as a base component (needed by Notes)

### Files to create

| File | Notes |
|---|---|
| `app/Http/Middleware/HandleInertiaRequests.php` | Share auth.user with role as `admin`/`manager`/`sales_user` |
| `resources/js/Layouts/AppLayout.vue` | Sidebar includes Notes + Tasks nav items |
| `resources/js/Layouts/Partials/SidebarNav.vue` | Nav order: Dashboard, Leads, Deals, Contacts, Organizations, Notes, Tasks, Call Logs |
| `resources/js/Layouts/Partials/NotificationBell.vue` | |
| `resources/js/Layouts/Partials/UserDropdown.vue` | Role chip: maps `admin` → "Admin", `manager` → "Manager", `sales_user` → "Sales User" |
| `resources/js/Components/UI/Modal.vue` | |
| `resources/js/Components/UI/SlideOver.vue` | |
| `resources/js/Components/UI/Badge.vue` | Variants: lifecycle, deal_status, **task_status**, **task_priority**, role |
| `resources/js/Components/UI/Pagination.vue` | |
| `resources/js/Components/UI/EmptyState.vue` | |
| `resources/js/Components/UI/ConfirmDialog.vue` | |
| `resources/js/Components/UI/AvatarInitials.vue` | |
| `resources/js/Components/UI/DatePicker.vue` | Flatpickr wrapper |
| `resources/js/Components/UI/RichTextEditor.vue` | Tiptap v2 — see toolbar spec in SPEC.md |

### npm packages to install

```bash
npm install vue-draggable-plus @vueuse/core flatpickr
npm install @tiptap/vue-3 @tiptap/starter-kit @tiptap/extension-text-align \
  @tiptap/extension-color @tiptap/extension-image @tiptap/extension-table \
  @tiptap/extension-link @tiptap/extension-task-list @tiptap/extension-task-item \
  @tiptap/extension-horizontal-rule @tiptap/extension-blockquote \
  @tiptap/extension-code-block
```

### Checklist

- [ ] `RichTextEditor.vue` renders Tiptap with all toolbar buttons visible (matching screenshot)
- [ ] Toolbar scrolls horizontally on narrow viewports
- [ ] Role chip in UserDropdown maps slug → human label correctly
- [ ] All base Badge variants defined for task status and priority

---

## Phase 4 — Dashboard Page

> **After Phase 3.**

No changes from previous plan. See original Phase 4 for props shape and UI sections.

### Checklist

- [ ] "Today's activities" section replaced with or supplemented by "Today's tasks" from Task model
- [ ] Page uses `AppLayout` via `defineOptions({ layout: AppLayout })`

---

## Phase 5 — Notes Module

> **After Phase 4. New module — reference: screenshots Image 2.**

### Goal

Standalone notes with a rich text editor. Notes appear in a card grid layout similar to frappe/crm. Notes can optionally be linked to a Contact, Company, or Deal.

### Files to create

| File | Notes |
|---|---|
| `resources/js/Pages/Notes/Index.vue` | Card grid layout |
| `resources/js/Components/Notes/NoteCard.vue` | Individual card component |
| `resources/js/Components/Notes/CreateNoteModal.vue` | New note modal |
| `resources/js/Components/Notes/EditNoteModal.vue` | Edit existing note modal |

### UI specification (from screenshot Image 2)

**Index page layout:**
- Page header: `Notes / ≡ Notes View ▾` breadcrumb + view switcher dropdown
- Top filter bar: Title filter input, Content filter input, refresh button, Filter button, Sort button, `···` more button
- `+ Create` button top-right
- Card grid: 3 columns on desktop, 2 on tablet, 1 on mobile
- Each card: title (bold), content preview (2-line clamp), footer row: author avatar (circle) + author name + relative timestamp (e.g. "1 month ago"), `···` menu top-right corner

**EditNoteModal (from screenshot):**
- Modal title: "Edit Note" + external-link icon (top-left of header) + × close button
- `Title *` label + full-width text input (required)
- `Content` label
- Tiptap toolbar row (scrollable): H1, **T** (normal text), **B**, *I*, BulletList, OrderedList, CheckList, AlignLeft, AlignCenter, AlignRight, TextColor(**A**), Image, EmbedImage, Table, HorizontalRule, Link(**⛓**), Blockquote(**"**), Code(**<>**), `···` more
- Scrollbar below toolbar
- Rich text editing area (~200px min height)
- `Update` button bottom-right (dark, rounded)

### Props shape (from NoteController)

```js
// Notes/Index
{
  notes: NoteResource[],   // paginated, with owner
  filters: { title, content }
}

// EditNoteModal receives:
{
  note: { id, title, content, owner, updated_at }
}
```

### Checklist

- [ ] Card grid renders correctly with 3 columns
- [ ] `NoteCard` content is 2-line clamped (`line-clamp-2`)
- [ ] `···` menu per card has: Edit (opens `EditNoteModal`), Delete (opens `ConfirmDialog`)
- [ ] `EditNoteModal` pre-fills title and content from props
- [ ] Tiptap content is saved as raw HTML string
- [ ] Content is rendered as HTML (not escaped) in card preview and full note view
- [ ] Empty state: "No notes yet. Create your first note."

---

## Phase 6 — Tasks Module

> **After Phase 5. New module — reference: screenshots Image 3.**

### Goal

Standalone task management. Tasks can be assigned to any team member. Each task has a status and priority. Tasks can optionally be linked to a Contact or Deal.

### Files to create

| File | Notes |
|---|---|
| `resources/js/Pages/Tasks/Index.vue` | List view (see screenshot) |
| `resources/js/Components/Tasks/CreateTaskModal.vue` | New task form |
| `resources/js/Components/Tasks/EditTaskModal.vue` | Edit task form |

### UI specification (from screenshot Image 3)

**Index page layout:**
- Page header: `Tasks / ≡ List ▾` + view switcher
- Top filter bar: Title filter, Priority select (All/High/Medium/Low), Assigned To select, Status select (All/Todo/Backlog/In Progress/Done), Due Date range. Refresh, Filter, Sort, Columns buttons. `···` more
- `+ Create` button top-right
- Table with checkbox column + columns: Title, Status, Priority, Due Date, Assigned To, Last Modified
- Row checkbox for bulk actions
- Sortable column headers

**Status values & display:**

| Status | Icon | Color |
|---|---|---|
| `todo` | ○ (circle outline) | slate/grey |
| `backlog` | ◌ (dashed circle) | slate/grey |
| `in_progress` | ⊙ (circle with dot) | blue |
| `done` | ✓ (filled circle) | green |

**Priority values & display:**

| Priority | Color |
|---|---|
| `low` | slate/grey text |
| `medium` | amber/yellow text |
| `high` | orange/red text |

**Assigned To column:** avatar circle + name (same as `AvatarInitials` component)

**Last Modified column:** relative time (e.g. "yesterday", "2 days ago")

### Props shape (from TaskController)

```js
// Tasks/Index
{
  tasks: TaskResource[],    // paginated, with assigned_to user
  filters: { title, status, priority, assigned_to, due_date_from, due_date_to },
  users: UserResource[],    // for Assigned To select filter
}
```

### Checklist

- [ ] All 4 status values have correct icon + color
- [ ] All 3 priority values have correct color
- [ ] Assigned To column shows avatar + name
- [ ] Last Modified shows relative time (use `dayjs` or `date-fns`)
- [ ] Filter bar: all filters combinable simultaneously
- [ ] Clicking a row opens `EditTaskModal`
- [ ] `+ Create` button opens `CreateTaskModal`
- [ ] Bulk checkbox select → bulk delete or bulk assign
- [ ] Empty state: "No tasks yet."

---

## Phase 7 — Contacts Module

> **After Phase 6. Same as previous Phase 5.**

Contact Show page now has tabs for Activities, Notes, and Tasks linked to that contact.

### Additional vs previous plan

- `Contacts/Show.vue` right panel has tab strip: **Activity** | **Notes** | **Tasks**
- Notes tab: mini card list of notes linked to `contact_id` + "Add Note" button
- Tasks tab: mini task list linked to `contact_id` + "Add Task" button
- "Add Note" in Contact context pre-fills `contact_id` in `CreateNoteModal`
- "Add Task" in Contact context pre-fills `contact_id` in `CreateTaskModal`

### Checklist

- [ ] Tab strip active state works
- [ ] Notes tab shows notes linked to this contact only
- [ ] Tasks tab shows tasks linked to this contact only
- [ ] Creating a note/task from Contact Show correctly sets `contact_id`

---

## Phase 8 — Companies Module

> **After Phase 7. Same as previous Phase 6.**

No changes.

---

## Phase 9 — Deals Kanban

> **After Phase 8. Same as previous Phase 7.**

Deal Show / SlideOver also has Notes and Tasks tabs (same pattern as Contact Show).

---

## Phase 10 — Activities Module

> **After Phase 9. Same as previous Phase 8.**

No changes.

---

## Phase 11 — Settings & Permissions

> **After Phase 10.**

### Changes from previous plan

Settings → Team page now shows the three-role dropdown **Admin / Manager / Sales User** (matching screenshot Image 1 & 4):
- Role dropdown per user: `Admin` (shield icon), `Manager` (building icon), `Sales User` (person icon) with checkmark on current role
- `admin` role cannot be changed via the UI (protected — only via seeder or direct DB)
- `manager` can invite `sales_user` only; `admin` can invite any role

### Settings pages

| Page | Notes |
|---|---|
| `Settings/Team.vue` | Members table: avatar, name, email, role dropdown (Admin/Manager/Sales User), `···` menu |
| `Settings/Pipeline.vue` | No change |
| `Settings/CustomFields.vue` | No change |
| `Settings/Profile.vue` | No change |
| `Settings/Users.vue` | Full user management (admin only) — same UI as frappe/crm Settings → Users panel |

### Settings sidebar sections (from screenshot Image 4)

```
User Configuration
  Profile
  Preferences

System Configuration
  General
  Dashboard
  Defaults
  Brand

User Management
  Users
  Invite User

Email
  Accounts
  Templates

Automation & Rules
  Assignment Rules
  ...
```

### Checklist

- [ ] Role dropdown shows correct icon per role (shield/building/person)
- [ ] Checkmark on currently active role
- [ ] `admin` role row has no role dropdown (locked)
- [ ] `manager` cannot invite/promote to `admin`
- [ ] Settings sidebar matches frappe/crm section structure above

---

## Phase 12 — Email & Notifications

> **After Phase 11. Same as previous Phase 10.**

No changes.

---

## Phase 13 — Search & Import/Export

> **After Phase 12. Same as previous Phase 11.**

Command palette searches now include Notes (by title) and Tasks (by title).

---

## Phase 14 — DX & Polish

> **Last. Same as previous Phase 12.**

---

## Deferred / Backlog

| Feature | Notes |
|---|---|
| Call Logs module | Log inbound/outbound calls with duration, recording URL |
| Twilio / Exotel integration | Make/receive calls from within the CRM |
| WhatsApp integration | Send/receive messages |
| Email template builder | Rich text email templates for bulk send |
| Lead scoring | Auto-score based on activity + lifecycle rules |
| Calendar view (Activities/Tasks) | Month/week calendar for tasks and activities |
| i18n — Bahasa Indonesia | Indonesian language support |
| Note public share link | Share a note via public URL (read-only) |
| Task recurrence | Recurring tasks (daily/weekly) |

---

## Design Principles

1. **Generic-first** — No hardcoded business assumptions. All customization via DB (pipelines, custom fields, tags).
2. **Ask before deciding** — Document options, decide with maintainer. Especially for: global scope strategy, Tiptap extension set, breaking API changes.
3. **Props over inject** — Vue components accept props for core inputs. provide/inject for internal trees only.
4. **Eager load always** — Every controller with related data uses `->with([...])`. N+1 is a bug.
5. **Incremental, independently shippable** — Each phase merges usable on its own.
6. **Inertia is the API** — Controllers return `Inertia::render()`. No parallel JSON API.