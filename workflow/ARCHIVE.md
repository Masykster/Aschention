# CRM — Completed Work Archive

> **This file:** Completed phases + decision rationale only.
> **Current API contracts:** [SPEC.md](./SPEC.md)
> **Upcoming work:** [PLAN.md](./PLAN.md)

---

## Phase 0 — Project Bootstrap

> **Completed.** Initial Laravel project scaffolded with full stack and database schema.

### Stack choices

| Choice | Decision | Rationale |
|---|---|---|
| Backend | Laravel 13 (PHP 8.3) | Modern LTS, Eloquent ideal for CRM data shapes |
| Frontend | Inertia.js v2 + Vue 3 | SPA feel without a separate API; `<script setup>` is clean |
| CSS | Tailwind CSS | Utility-first, no UI library dependency |
| Auth | Laravel Breeze (Inertia stack) | Email verify + password reset for free |
| Roles | spatie/laravel-permission | Industry standard; flexible enough for 3-role CRM |
| Charts | vue-chartjs | Thin Chart.js wrapper, sufficient for dashboard needs |
| Icons | @heroicons/vue | Consistent set, Vue 3 native, tree-shakeable |
| Router helpers | tightenco/ziggy | Named routes in Vue via `route()` |

**Not chosen:**
- Livewire — too server-round-trip heavy for Kanban and real-time
- Nuxt/SPA — requires separate JSON API, doubles maintenance
- Vue + React hybrid — single framework is cleaner

---

### Database schema (`populate_schema.php`)

| Table | Key decisions |
|---|---|
| `users` | `avatar`, `team_id` FK |
| `teams` | `owner_id` FK → users |
| `contacts` | `lifecycle_stage` enum string, `soft_deletes` |
| `companies` | `domain` unique per team, `soft_deletes` |
| `deals` | `status` enum `open/won/lost`, `probability` int, `lost_reason`, `soft_deletes` |
| `pipelines` | `is_default` boolean — one default per team |
| `pipeline_stages` | `is_won` + `is_lost` boolean flags |
| `activities` | Three nullable FKs (`contact_id`, `company_id`, `deal_id`) |
| `notes` | `title` string, `content` longText (raw Tiptap HTML). Three nullable FKs |
| `tasks` | `status` enum, `priority` enum, `assigned_to` FK, `due_date`. Two nullable FKs (contact, deal) |
| `tags` | Polymorphic `taggables` pivot — Contact/Company/Deal |
| `custom_fields` | `entity_type` string + `key` + `type` enum + `options` JSON |
| `custom_field_values` | Polymorphic `entity_id` + `entity_type` |
| `email_logs` | Separate from activities — needs `status`, `to`, `from` fields |
| `notifications` | Laravel default shape — `type`, `data` JSON, `read_at` |

---

### Eloquent models (`populate_models.php`)

All models generated with `$fillable`, `$casts`, `SoftDeletes` where applicable, `HasRoles` on User.

Key relationships:
```
User         → belongsTo(Team), hasMany(Contact), hasMany(Deal), hasMany(Activity), hasMany(Note), hasMany(Task [as creator]), hasMany(Task [as assignee])
Contact      → belongsTo(Company), belongsTo(User owner), hasMany(Activity), hasMany(Deal), hasMany(Note), hasMany(Task), morphMany(Tag)
Deal         → belongsTo(Pipeline, PipelineStage, Contact, Company, User), hasMany(Activity, Note, Task), morphMany(Tag)
Note         → belongsTo(User owner). Nullable: belongsTo(Contact), belongsTo(Company), belongsTo(Deal)
Task         → belongsTo(User assigned_to). Nullable: belongsTo(Contact), belongsTo(Deal)
Pipeline     → hasMany(PipelineStage), belongsTo(Team)
```

---

## Decisions Log

---

### D-001: Inertia over SPA + REST API

**Date:** Project start
**Decision:** Inertia.js — controllers return `Inertia::render()`.
**Rationale:** CRM data is server-authoritative. No need for client-side caching. Laravel handles auth/policy natively. Doubles developer speed vs maintaining a separate API.
**Consequence:** No public JSON API. If needed later: `routes/api.php` as a separate concern.

---

### D-002: Three-role model

**Date:** Project start (updated in D-008)
**Decision:** Three named roles via spatie: `admin`, `manager`, `sales_user`.
**Rationale:** CRM maps naturally to three tiers. Named roles are easier to reason about in policies and display in UI than permission-only assignments.
**Consequence:** Role promotions are always explicit. No permission-only role assignments in v1.

---

### D-003: Activities use three nullable FKs (not polymorphic)

**Date:** Schema design
**Decision:** `contact_id`, `company_id`, `deal_id` — all nullable, at least one required.
**Rationale:** A single call logged from a Deal should also appear in the Contact timeline. With polymorphic, an activity belongs to exactly one entity. Three-column allows joining on any.
**Consequence:** Validation requires `required_without_all:company_id,deal_id`. Timeline queries join on all three.

---

### D-004: `lifecycle_stage` as enum string column

**Date:** Schema design
**Decision:** Fixed enum string column, not a FK to a configurable table.
**Rationale:** Lifecycle stages are an industry standard (subscriber→evangelist). Not the same as pipeline stages (which are configurable). Making them configurable adds complexity with no v1 benefit.
**Consequence:** Stages cannot be renamed by users. Migration + UI change required if this ever becomes a requirement.

---

### D-005: `pipeline_stages` use `is_won`/`is_lost` boolean flags

**Date:** Schema design
**Decision:** Boolean columns instead of magic name strings.
**Rationale:** Magic strings break when a user renames a stage. Boolean flags survive renames. At most one `is_won = true` and one `is_lost = true` per pipeline — enforced in `PipelineSettingsController`.

---

### D-006: `email_logs` as a separate table

**Date:** Schema design
**Decision:** Separate `email_logs` table, not reusing `activities`.
**Rationale:** Email logs need fields activities don't: `to`, `from`, `status` (sent/failed/bounced), raw body for re-display. Cramming into activities adds 4+ nullable columns used only for emails. Email logs still create an `activities` entry as a timeline record — they are complementary.

---

### D-007: Plain JavaScript (no TypeScript) in Vue components

**Date:** Project start
**Decision:** `<script setup>` without `lang="ts"`.
**Rationale:** Team is most productive in plain JS. TypeScript adds value on large shared libraries, not component-level files where Inertia props have a known shape. Props are documented as TypeScript types in SPEC.md for reference only.
**Consequence:** Can be migrated per-file if needed. JSDoc used for critical composables.

---

### D-008: Role rename — `super_admin`/`admin`/`member` → `admin`/`manager`/`sales_user`

**Date:** Post-bootstrap revision (based on frappe/crm reference UI)
**Context:** Original role names (`super_admin`, `admin`, `member`) were generic. The frappe/crm reference shows three roles: **Admin**, **Manager**, **Sales User** — which better reflect CRM team hierarchy and are more user-friendly as display labels.

**Old → New mapping:**

| Old slug | New slug | Display label |
|---|---|---|
| `super_admin` | `admin` | Admin |
| `admin` | `manager` | Manager |
| `member` | `sales_user` | Sales User |

**Impact (everything using old names must be updated):**
- `RolesAndPermissionsSeeder.php` — role name strings
- All `*Policy.php` files — role name checks in `before()` and method guards
- `HandleInertiaRequests.php` — `auth.user.role` value
- `Settings/Team.vue` — role dropdown options and display labels
- `Settings/Users.vue` — same
- `UserDropdown.vue` — role chip display
- `WORKFLOW.md` — all role references
- `database/seeders/TeamAndUserSeeder.php` — credential table

**Rationale:** Better alignment with frappe/crm UX conventions. "Sales User" is more meaningful to an end user than "member". Rename done early (before any controller or frontend code was written) to avoid a later breaking migration.

**Consequence:** The slug `sales_user` (with underscore) is used everywhere in code. The display label "Sales User" (with space) is only used in UI text and role dropdown labels.

---

### D-009: Notes use Tiptap v2 (not a textarea or Quill)

**Date:** Notes module design
**Context:** Notes need rich text formatting. Three editor options evaluated.

**Options:**
- A: Plain `<textarea>` — simplest, but no formatting
- B: Quill — mature but heavy, Vue 3 support is community-maintained
- C: Tiptap v2 — headless, Vue 3 first-class, extensible, matches frappe/crm reference screenshots

**Decision:** C — Tiptap v2.
**Rationale:** Tiptap is the standard for Vue 3 rich text editors. It is headless (we own the toolbar UI, which matches our Tailwind-only approach). The toolbar in the reference screenshots (Image 2) maps exactly to Tiptap extensions. Quill's Vue 3 wrapper is not officially maintained.
**Consequence:** 10+ Tiptap extension packages installed (see Phase 3 npm install command). `RichTextEditor.vue` is a single reusable component wrapping all extensions. `content` stored as raw HTML string in the `notes.content` longText column.

---

### D-010: Notes and Tasks use three nullable FKs (same pattern as Activities)

**Date:** Notes + Tasks module design
**Context:** A note or task created from the main Notes/Tasks index page has no entity association. But a note created from within a Contact's show page should be linked to that contact.

**Options:**
- A: Polymorphic (`notable_type`, `notable_id`) — one association per note/task
- B: Three nullable FK columns (`contact_id`, `company_id`, `deal_id` for notes; `contact_id`, `deal_id` for tasks)

**Decision:** B — nullable FKs (same pattern as D-003 for Activities).
**Rationale:** A note created in a Deal context may also be relevant to the Deal's Contact. Three-column lets it appear in both timelines. Tasks are scoped to Contact or Deal only (not Company) — simpler than notes.
**Consequence:** Notes: three nullable FKs. Tasks: two nullable FKs (`contact_id`, `deal_id`). Both: FK is set by the UI context (show page pre-fills it); standalone creation from index page leaves all FKs null.

---

### D-011: Task status uses four values (todo/backlog/in_progress/done)

**Date:** Tasks module design
**Context:** Needed a minimal but complete task status set.
**Reference:** frappe/crm Tasks list (screenshot Image 3) shows: `Todo`, `Backlog`, `In Progress`, `Done`.
**Decision:** Four values matching frappe/crm exactly: `todo`, `backlog`, `in_progress`, `done`.
**Icons:**
- `todo` — ○ circle outline (slate)
- `backlog` — ◌ dashed circle (slate, lighter)
- `in_progress` — ⊙ circle with dot (blue)
- `done` — ✓ filled circle (green)

**Consequence:** Status is stored as a PHP enum-compatible string. Display icons are SVG/heroicon overrides in `Badge.vue` for `task_status` variant.

---

*New decisions are appended here as the project evolves. Format: D-NNN, date, context, options, decision, rationale, consequence.*