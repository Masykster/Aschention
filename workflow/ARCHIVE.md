# CRM — Completed Work Archive

> **This file:** Completed phases only — decision rationale, what was built, bugs fixed, history.
> **Current API contracts:** [SPEC.md](./SPEC.md)
> **Upcoming work:** [PLAN.md](./PLAN.md)

---

## Phase 0 — Project Bootstrap

> **Completed.** Initial Laravel project scaffolded with full stack and database schema.

### What was set up

**Stack choices (all decided at project start):**

| Choice | Decision | Rationale |
|---|---|---|
| Backend | Laravel 13 (PHP 8.3) | Modern LTS, Eloquent is ideal for CRM data shapes |
| Frontend | Inertia.js v2 + Vue 3 | Single-page feel without a separate API; Vue 3 `<script setup>` is clean and fast |
| CSS | Tailwind CSS | Utility-first, no UI library dependency, easy to maintain |
| Auth | Laravel Breeze (Inertia stack) | Least friction, gives email verify + password reset for free |
| Roles | spatie/laravel-permission | Industry standard for Laravel; flexible enough for 3-role CRM |
| Charts | vue-chartjs | Thin wrapper over Chart.js, sufficient for dashboard line + bar charts |
| Icons | @heroicons/vue | Consistent set, Vue 3 native, tree-shakeable |
| Router helpers | tightenco/ziggy | Named routes available in Vue via `route()` — prevents hardcoded URL strings |

**Not chosen:**
- Livewire — too server-round-trip heavy for Kanban drag & drop and real-time features
- Nuxt / SPA — would require a separate JSON API, doubling maintenance overhead
- Inertia + React — Vue 3 Composition API is cleaner for the team's workflow

---

### Database schema (`populate_schema.php`)

All migrations are captured in `populate_schema.php` (a scaffold helper, not a real migration runner). The following tables were designed:

| Table | Key decisions |
|---|---|
| `users` | `avatar`, `team_id` FK |
| `teams` | `owner_id` FK → users |
| `contacts` | `lifecycle_stage` as enum string (not separate table — simpler query, sufficient for CRM), `soft_deletes` |
| `companies` | `domain` unique per team (for deduplication), `soft_deletes` |
| `deals` | `status` enum `open/won/lost`, `probability` int, `lost_reason` nullable, `soft_deletes` |
| `pipelines` | `is_default` boolean — one default per team |
| `pipeline_stages` | `is_won` + `is_lost` boolean flags instead of magic stage names — avoids "Won" string matching |
| `activities` | Three nullable FKs (`contact_id`, `company_id`, `deal_id`) — at least one required. Not polymorphic morphMap to keep SQL joins simple |
| `tags` | Separate `taggables` pivot table — polymorphic, reused across Contact/Company/Deal |
| `custom_fields` | `entity_type` string + `key` (machine name) + `type` enum. `options` JSON column for select fields |
| `custom_field_values` | Polymorphic via `entity_id` + `entity_type` — allows one table for all entity custom values |
| `email_logs` | Separate from `activities` — email logs need `status` (sent/failed/bounced) and `to` address that activities don't |
| `notifications` | Laravel default `notifications` table shape — `type`, `data` JSON, `read_at` |

**Decision: `lifecycle_stage` as enum string, not FK**
- Option A: separate `lifecycle_stages` table — more normalized, but adds a join to every contact query and the stages are fixed by business convention, not user-configurable
- Option B: enum string column — chosen. Simpler queries, stages shown as constants in code. Users can't rename lifecycle stages (which is fine; they are industry-standard)

**Decision: `activities` three-column association vs polymorphic morphMap**
- Option A: polymorphic (`activityable_type`, `activityable_id`) — cleaner Eloquent API (`$activity->activityable`)
- Option B: three nullable FK columns — chosen. Allows a single activity to show up on both a Contact page and its related Deal page simultaneously. With polymorphic, an activity can only belong to one entity. Three-column cost: slightly more complex validation (at least one must be non-null)

---

### Eloquent models (`populate_models.php`)

All models generated with:
- `$fillable` arrays
- `$casts` (enums, dates, JSON)
- `SoftDeletes` on Contact, Company, Deal
- `HasRoles` on User (spatie)
- Full relationship methods

**Relationships defined:**

```
User         → belongsTo(Team), hasMany(Contact), hasMany(Deal), hasMany(Activity)
Team         → hasMany(User), hasMany(Pipeline)
Contact      → belongsTo(Company), belongsTo(User owner), hasMany(Activity),
               hasMany(Deal), morphMany(Tag via taggable)
Company      → hasMany(Contact), hasMany(Deal), hasMany(Activity),
               morphMany(Tag via taggable)
Deal         → belongsTo(Pipeline), belongsTo(PipelineStage), belongsTo(Contact),
               belongsTo(Company), belongsTo(User owner), hasMany(Activity),
               morphMany(Tag via taggable)
Pipeline     → hasMany(PipelineStage), belongsTo(Team)
PipelineStage→ belongsTo(Pipeline), hasMany(Deal)
Activity     → belongsTo(Contact, nullable), belongsTo(Company, nullable),
               belongsTo(Deal, nullable), belongsTo(User owner)
Tag          → morphedByMany(Contact), morphedByMany(Company), morphedByMany(Deal)
CustomField  → hasMany(CustomFieldValue), belongsTo(Team)
```

---

## Decisions Log

This section records all architectural decisions made during the project. Referenced from phases above.

---

### D-001: Inertia over SPA + REST API

**Date:** Project start
**Context:** Needed a reactive frontend with server-side auth and minimal setup.
**Options:**
- A: Vue 3 SPA + Laravel REST API (separate auth, JWT or Sanctum)
- B: Inertia.js (server-side routing, Eloquent data passed directly to components)

**Decision:** B — Inertia.
**Rationale:** CRM data is server-authoritative; no need for client-side caching strategy. Inertia gives SPA feel without doubling the codebase. Laravel handles all auth/policy logic natively.
**Consequence:** No public API. If one is needed later, it goes in `routes/api.php` as a separate layer — not mixed with Inertia controllers.

---

### D-002: Three-role model (super_admin / admin / member)

**Date:** Project start
**Context:** Needed access control for a multi-user CRM.
**Options:**
- A: Flat roles + granular permissions only (no role hierarchy)
- B: Three named roles that map to permission sets

**Decision:** B — three named roles via spatie.
**Rationale:** CRM context maps naturally to three tiers: system-level (super_admin), team manager (admin), sales person (member). Named roles are easier to reason about in policies and to display in the UI.
**Consequence:** Role promotions are always explicit (admin promotes member; super_admin promotes admin). No permission-only role assignments.

---

### D-003: Activities use three nullable FKs (not polymorphic)

**Date:** Schema design
**Context:** An activity (call, note, task) can be associated with a Contact, Company, or Deal.
**Options:**
- A: Polymorphic (`activityable_type` + `activityable_id`)
- B: Three nullable FK columns (`contact_id`, `company_id`, `deal_id`)

**Decision:** B — three nullable FKs.
**Rationale:** A single call activity logged from a Deal page should still appear in the Contact timeline (because the deal is associated with that contact). With polymorphic, an activity can only belong to one entity. Three-column approach allows joining on any of the three. Validation rule: at least one of the three must be non-null.
**Consequence:** `ActivityController@store` must validate `required_without_all:company_id,deal_id` etc. Controllers and timeline queries join on all three fields.

---

### D-004: `lifecycle_stage` as enum string column (not FK to a stages table)

**Date:** Schema design
**Context:** Contacts move through a funnel of stages (subscriber → evangelist).
**Options:**
- A: Separate `lifecycle_stages` table — user-configurable
- B: Enum string column — fixed set

**Decision:** B — enum string column.
**Rationale:** Lifecycle stages are an industry standard (HubSpot model). They are not the same as pipeline stages (which are user-configurable). Making lifecycle stages configurable adds complexity (UI, migration, seeder) for no business benefit in v1.
**Consequence:** Lifecycle stages cannot be renamed or added by users. If this becomes a requirement, it is a migration + UI change scoped to the `contacts` table only.

---

### D-005: `pipeline_stages` use `is_won` / `is_lost` boolean flags

**Date:** Schema design
**Context:** Need to distinguish Won and Lost stages for deal reporting.
**Options:**
- A: Magic string names ("Won", "Lost") — detect by name
- B: Boolean columns `is_won`, `is_lost`

**Decision:** B — boolean columns.
**Rationale:** Magic strings break when a user renames a stage. Boolean flags are explicit and survive rename. Constraint: at most one `is_won = true` and one `is_lost = true` per pipeline (enforced at application level in `PipelineSettingsController`).

---

### D-006: `email_logs` as a separate table (not reusing `activities`)

**Date:** Schema design
**Context:** Emails sent from the CRM need to be tracked.
**Options:**
- A: Use `activities` table with `type = email` — one table
- B: Separate `email_logs` table

**Decision:** B — separate table.
**Rationale:** Email logs need fields that activities don't: `to` (recipient address), `from`, `status` (sent/failed/bounced), raw `body` for display. Cramming these into `activities` would add 4 nullable columns used only by email entries. The trade-off (two tables) is worth the cleaner shape. Email logs still create an `activities` record as a timeline entry — they are complementary.

---

### D-007: Stack language for Vue components — no TypeScript

**Date:** Project start
**Context:** Whether to use TypeScript in Vue single-file components.
**Options:**
- A: TypeScript (`<script setup lang="ts">`)
- B: Plain JavaScript (`<script setup>`)

**Decision:** B — plain JavaScript for now.
**Rationale:** The team is most productive in plain JS. TypeScript adds value on large shared libraries, not on component-level files where Inertia props already have a known shape. Can be migrated per-file if needed later.
**Consequence:** Props are documented in `SPEC.md` as TypeScript types for reference, but the actual code uses `defineProps({})` with JSDoc if needed.

---

*New decisions are appended here as the project evolves. Format: D-NNN, date, context, options, decision, rationale, consequence.*
