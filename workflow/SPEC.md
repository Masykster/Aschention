# CRM — Stable API Contracts

> **This file:** Stable contracts only. Updated when an interface changes.
> **Upcoming work:** [PLAN.md](./PLAN.md)
> **Decision history:** [ARCHIVE.md](./ARCHIVE.md)

---

## Role Names

| Slug (in code) | Display label (UI) | Icon |
|---|---|---|
| `admin` | Admin | Shield icon |
| `manager` | Manager | Building/office icon |
| `sales_user` | Sales User | Person/user icon |

> These slugs are used in: spatie roles, policies, `auth.user.role` shared prop, role dropdown values, seeder, `HandleInertiaRequests`.

---

## Route Table

All CRM routes are under `auth` + `verified` middleware. Prefix: `/app`.

### Dashboard

| Method | URI | Controller | Name |
|---|---|---|---|
| GET | `/app/dashboard` | `DashboardController@index` | `dashboard` |

### Contacts

| Method | URI | Controller | Name |
|---|---|---|---|
| GET | `/app/contacts` | `ContactController@index` | `contacts.index` |
| GET | `/app/contacts/create` | `ContactController@create` | `contacts.create` |
| POST | `/app/contacts` | `ContactController@store` | `contacts.store` |
| GET | `/app/contacts/{contact}` | `ContactController@show` | `contacts.show` |
| GET | `/app/contacts/{contact}/edit` | `ContactController@edit` | `contacts.edit` |
| PATCH | `/app/contacts/{contact}` | `ContactController@update` | `contacts.update` |
| DELETE | `/app/contacts/{contact}` | `ContactController@destroy` | `contacts.destroy` |
| POST | `/app/contacts/import` | `ImportController@contacts` | `contacts.import` |
| GET | `/app/contacts/export` | `ExportController@contacts` | `contacts.export` |

### Companies

| Method | URI | Controller | Name |
|---|---|---|---|
| GET | `/app/companies` | `CompanyController@index` | `companies.index` |
| POST | `/app/companies` | `CompanyController@store` | `companies.store` |
| GET | `/app/companies/{company}` | `CompanyController@show` | `companies.show` |
| PATCH | `/app/companies/{company}` | `CompanyController@update` | `companies.update` |
| DELETE | `/app/companies/{company}` | `CompanyController@destroy` | `companies.destroy` |

### Deals

| Method | URI | Controller | Name |
|---|---|---|---|
| GET | `/app/deals` | `DealController@index` | `deals.index` |
| GET | `/app/deals/board` | `DealController@board` | `deals.board` |
| POST | `/app/deals` | `DealController@store` | `deals.store` |
| GET | `/app/deals/{deal}` | `DealController@show` | `deals.show` |
| PATCH | `/app/deals/{deal}` | `DealController@update` | `deals.update` |
| DELETE | `/app/deals/{deal}` | `DealController@destroy` | `deals.destroy` |
| PATCH | `/app/deals/{deal}/stage` | `DealController@moveStage` | `deals.move-stage` |
| PATCH | `/app/deals/{deal}/won` | `DealController@markWon` | `deals.mark-won` |
| PATCH | `/app/deals/{deal}/lost` | `DealController@markLost` | `deals.mark-lost` |

### Activities

| Method | URI | Controller | Name |
|---|---|---|---|
| GET | `/app/activities` | `ActivityController@index` | `activities.index` |
| POST | `/app/activities` | `ActivityController@store` | `activities.store` |
| PATCH | `/app/activities/{activity}` | `ActivityController@update` | `activities.update` |
| DELETE | `/app/activities/{activity}` | `ActivityController@destroy` | `activities.destroy` |
| PATCH | `/app/activities/{activity}/complete` | `ActivityController@complete` | `activities.complete` |

### Notes

| Method | URI | Controller | Name |
|---|---|---|---|
| GET | `/app/notes` | `NoteController@index` | `notes.index` |
| POST | `/app/notes` | `NoteController@store` | `notes.store` |
| GET | `/app/notes/{note}` | `NoteController@show` | `notes.show` |
| PATCH | `/app/notes/{note}` | `NoteController@update` | `notes.update` |
| DELETE | `/app/notes/{note}` | `NoteController@destroy` | `notes.destroy` |

### Tasks

| Method | URI | Controller | Name |
|---|---|---|---|
| GET | `/app/tasks` | `TaskController@index` | `tasks.index` |
| POST | `/app/tasks` | `TaskController@store` | `tasks.store` |
| GET | `/app/tasks/{task}` | `TaskController@show` | `tasks.show` |
| PATCH | `/app/tasks/{task}` | `TaskController@update` | `tasks.update` |
| DELETE | `/app/tasks/{task}` | `TaskController@destroy` | `tasks.destroy` |

### Tags

| Method | URI | Controller | Name |
|---|---|---|---|
| GET | `/app/tags` | `TagController@index` | `tags.index` |
| POST | `/app/tags` | `TagController@store` | `tags.store` |
| DELETE | `/app/tags/{tag}` | `TagController@destroy` | `tags.destroy` |

### Search

| Method | URI | Controller | Name |
|---|---|---|---|
| GET | `/app/search` | `SearchController@index` | `search` |

### Settings

| Method | URI | Controller | Name |
|---|---|---|---|
| GET | `/app/settings/profile` | `Settings\ProfileController@edit` | `settings.profile` |
| PATCH | `/app/settings/profile` | `Settings\ProfileController@update` | `settings.profile.update` |
| PATCH | `/app/settings/password` | `Settings\ProfileController@updatePassword` | `settings.password` |
| GET | `/app/settings/team` | `Settings\TeamController@index` | `settings.team` |
| POST | `/app/settings/team/invite` | `Settings\TeamController@invite` | `settings.team.invite` |
| DELETE | `/app/settings/team/{user}` | `Settings\TeamController@remove` | `settings.team.remove` |
| PATCH | `/app/settings/team/{user}/role` | `Settings\TeamController@changeRole` | `settings.team.role` |
| GET | `/app/settings/users` | `Settings\UserController@index` | `settings.users` |
| POST | `/app/settings/users` | `Settings\UserController@store` | `settings.users.store` |
| GET | `/app/settings/pipelines` | `Settings\PipelineSettingsController@index` | `settings.pipelines` |
| POST | `/app/settings/pipelines` | `Settings\PipelineSettingsController@store` | `settings.pipelines.store` |
| PATCH | `/app/settings/pipelines/{pipeline}` | `Settings\PipelineSettingsController@update` | `settings.pipelines.update` |
| DELETE | `/app/settings/pipelines/{pipeline}` | `Settings\PipelineSettingsController@destroy` | `settings.pipelines.destroy` |
| POST | `/app/settings/pipelines/{pipeline}/stages` | `Settings\PipelineSettingsController@addStage` | `settings.pipelines.stages.store` |
| POST | `/app/settings/pipelines/{pipeline}/stages/reorder` | `Settings\PipelineSettingsController@reorderStages` | `settings.pipelines.stages.reorder` |
| GET | `/app/settings/custom-fields` | `Settings\CustomFieldController@index` | `settings.custom-fields` |
| POST | `/app/settings/custom-fields` | `Settings\CustomFieldController@store` | `settings.custom-fields.store` |
| PATCH | `/app/settings/custom-fields/{field}` | `Settings\CustomFieldController@update` | `settings.custom-fields.update` |
| DELETE | `/app/settings/custom-fields/{field}` | `Settings\CustomFieldController@destroy` | `settings.custom-fields.destroy` |

---

## Inertia Shared Props

```ts
{
  auth: {
    user: {
      id: number
      name: string
      email: string
      avatar: string | null
      role: 'admin' | 'manager' | 'sales_user'   // ← slug, not display label
      permissions: string[]
      team: { id: number; name: string }
    }
  }
  flash: {
    success: string | null
    error: string | null
  }
  notifications: {
    unread_count: number
    latest: Notification[]    // last 5 unread, newest first
  }
}
```

---

## Roles & Permissions Matrix

| Permission | sales_user | manager | admin |
|---|---|---|---|
| `contacts.create` | ✅ | ✅ | ✅ |
| `contacts.manage` | ❌ own only | ✅ | ✅ |
| `contacts.delete` | ❌ | ✅ | ✅ |
| `companies.create` | ✅ | ✅ | ✅ |
| `companies.manage` | ❌ | ✅ | ✅ |
| `deals.create` | ✅ | ✅ | ✅ |
| `deals.manage` | ❌ own only | ✅ | ✅ |
| `activities.manage` | ❌ own only | ✅ | ✅ |
| `notes.create` | ✅ | ✅ | ✅ |
| `notes.manage` | ❌ own only | ✅ | ✅ |
| `tasks.create` | ✅ | ✅ | ✅ |
| `tasks.manage` | ❌ own assigned | ✅ | ✅ |
| `settings.access` | ❌ | ✅ | ✅ |
| `team.manage` | ❌ | ✅ | ✅ |
| `reports.view` | ❌ | ✅ | ✅ |
| `records.hard_delete` | ❌ | ❌ | ✅ |
| `users.manage` | ❌ | ❌ | ✅ |

---

## Form Validation Shapes

### Note

```php
// StoreNoteRequest / UpdateNoteRequest
[
    'title'      => 'required|string|max:255',
    'content'    => 'nullable|string',          // raw Tiptap HTML, no stripping
    'contact_id' => 'nullable|exists:contacts,id',
    'company_id' => 'nullable|exists:companies,id',
    'deal_id'    => 'nullable|exists:deals,id',
]
```

> **Note:** `content` is stored as raw HTML output from Tiptap. Do NOT pass through `strip_tags()` or any HTML purifier on store/update — Tiptap output is trusted (user's own input). Display with `v-html` in Vue.

### Task

```php
// StoreTaskRequest / UpdateTaskRequest
[
    'title'       => 'required|string|max:255',
    'status'      => 'required|in:todo,backlog,in_progress,done',
    'priority'    => 'required|in:low,medium,high',
    'due_date'    => 'nullable|date',
    'assigned_to' => 'nullable|exists:users,id',
    'contact_id'  => 'nullable|exists:contacts,id',
    'deal_id'     => 'nullable|exists:deals,id',
]
```

### Contact

```php
[
    'first_name'      => 'required|string|max:100',
    'last_name'       => 'required|string|max:100',
    'email'           => 'required|email|unique:contacts,email',
    'phone'           => 'nullable|string|max:30',
    'mobile'          => 'nullable|string|max:30',
    'job_title'       => 'nullable|string|max:150',
    'company_id'      => 'nullable|exists:companies,id',
    'owner_id'        => 'nullable|exists:users,id',
    'lifecycle_stage' => 'nullable|in:subscriber,lead,mql,sql,opportunity,customer,evangelist',
    'lead_status'     => 'nullable|string|max:50',
    'source'          => 'nullable|string|max:50',
    'country'         => 'nullable|string|max:100',
    'city'            => 'nullable|string|max:100',
    'address'         => 'nullable|string|max:255',
    'website'         => 'nullable|url|max:255',
]
```

### Deal

```php
[
    'name'        => 'required|string|max:200',
    'amount'      => 'nullable|numeric|min:0',
    'currency'    => 'nullable|string|size:3',
    'close_date'  => 'nullable|date',
    'pipeline_id' => 'required|exists:pipelines,id',
    'stage_id'    => 'required|exists:pipeline_stages,id',
    'contact_id'  => 'nullable|exists:contacts,id',
    'company_id'  => 'nullable|exists:companies,id',
    'owner_id'    => 'nullable|exists:users,id',
    'probability' => 'nullable|integer|min:0|max:100',
]
```

### Activity

```php
[
    'type'        => 'required|in:call,email,task,note,meeting',
    'subject'     => 'required|string|max:255',
    'body'        => 'nullable|string',
    'due_date'    => 'nullable|date|required_if:type,task,call,meeting',
    'contact_id'  => 'nullable|exists:contacts,id',
    'company_id'  => 'nullable|exists:companies,id',
    'deal_id'     => 'nullable|exists:deals,id',
    'owner_id'    => 'nullable|exists:users,id',
]
```

---

## RichTextEditor — Tiptap Toolbar Spec

Toolbar buttons in exact order (left to right), matching screenshot Image 2:

| Position | Button | Tiptap Extension | Action |
|---|---|---|---|
| 1 | **H1** | `StarterKit` (Heading level 1) | Toggle heading 1 |
| 2 | **T** | Paragraph | Toggle paragraph (normal text) |
| 3 | **B** | Bold | Toggle bold |
| 4 | *I* | Italic | Toggle italic |
| 5 | ≡· | BulletList | Toggle bullet list |
| 6 | 1. | OrderedList | Toggle ordered list |
| 7 | ☑ | TaskList + TaskItem | Toggle task list |
| 8 | ≡← | TextAlign left | Align left |
| 9 | ≡↔ | TextAlign center | Align center |
| 10 | ≡→ | TextAlign right | Align right |
| 11 | **A** (colored) | Color | Text color picker |
| 12 | 🖼 | Image | Insert image (URL or upload) |
| 13 | ⊞ | Image (embed) | Embed image |
| 14 | ⊟ | Table | Insert table |
| 15 | — | HorizontalRule | Insert horizontal rule |
| 16 | ⛓ | Link | Set/unset link |
| 17 | " | Blockquote | Toggle blockquote |
| 18 | `<>` | CodeBlock | Toggle code block |
| 19 | `···` | — | Show overflow buttons |

Toolbar sits above a horizontal scrollbar (for narrow viewports). The editing area has min-height 200px and is scrollable.

**Props:**

```ts
defineProps<{
  modelValue: string        // HTML string (v-model)
  placeholder?: string
  readonly?: boolean
}>()
defineEmits<{ 'update:modelValue': [value: string] }>()
```

---

## Task Status — Display Spec

| Value | Display | Icon | Tailwind color |
|---|---|---|---|
| `todo` | Todo | ○ circle outline | `text-slate-500` |
| `backlog` | Backlog | ◌ dashed circle | `text-slate-400` |
| `in_progress` | In Progress | ⊙ circle-dot | `text-blue-500` |
| `done` | Done | ✓ filled circle | `text-green-500` |

## Task Priority — Display Spec

| Value | Display | Tailwind color |
|---|---|---|
| `low` | Low | `text-slate-500` |
| `medium` | Medium | `text-amber-500` |
| `high` | High | `text-orange-500` |

---

## Badge Variants (Badge.vue)

```ts
defineProps<{
  variant:
    | 'lifecycle'      // subscriber/lead/mql/sql/opportunity/customer/evangelist
    | 'deal_status'    // open/won/lost
    | 'task_status'    // todo/backlog/in_progress/done
    | 'task_priority'  // low/medium/high
    | 'role'           // admin/manager/sales_user
    | 'activity_type'  // call/email/task/note/meeting
  value: string
}>()
```

### Role badge colors

| Role | Background | Text |
|---|---|---|
| `admin` | `bg-violet-100` | `text-violet-700` |
| `manager` | `bg-blue-100` | `text-blue-700` |
| `sales_user` | `bg-slate-100` | `text-slate-700` |

---

## Lifecycle Stage Display Colors

| Stage | Background | Text |
|---|---|---|
| `subscriber` | `bg-slate-100` | `text-slate-700` |
| `lead` | `bg-blue-100` | `text-blue-700` |
| `mql` | `bg-violet-100` | `text-violet-700` |
| `sql` | `bg-indigo-100` | `text-indigo-700` |
| `opportunity` | `bg-amber-100` | `text-amber-700` |
| `customer` | `bg-green-100` | `text-green-700` |
| `evangelist` | `bg-pink-100` | `text-pink-700` |

---

## Activity Type Icons (Heroicons)

| Type | Icon |
|---|---|
| `call` | `PhoneIcon` |
| `email` | `EnvelopeIcon` |
| `task` | `CheckCircleIcon` |
| `note` | `DocumentTextIcon` |
| `meeting` | `CalendarIcon` |

---

## Vue Component Prop Contracts

### `<Modal>`

```ts
defineProps<{
  show: boolean
  size?: 'sm' | 'md' | 'lg' | 'xl'
  title?: string
  closeable?: boolean
}>()
defineEmits<{ close: [] }>()
```

### `<SlideOver>`

```ts
defineProps<{
  show: boolean
  title?: string
  width?: 'md' | 'lg' | 'xl'
}>()
defineEmits<{ close: [] }>()
```

### `<Badge>`

```ts
defineProps<{
  variant: 'lifecycle' | 'deal_status' | 'task_status' | 'task_priority' | 'role' | 'activity_type'
  value: string
}>()
```

### `<RichTextEditor>`

```ts
defineProps<{
  modelValue: string
  placeholder?: string
  readonly?: boolean
}>()
defineEmits<{ 'update:modelValue': [value: string] }>()
```

### `<EditNoteModal>`

```ts
defineProps<{
  show: boolean
  note: { id: number; title: string; content: string }
}>()
defineEmits<{ close: []; updated: [] }>()
```

### `<CreateNoteModal>`

```ts
defineProps<{
  show: boolean
  contactId?: number | null
  companyId?: number | null
  dealId?: number | null
}>()
defineEmits<{ close: []; created: [] }>()
```

### `<NoteCard>`

```ts
defineProps<{
  note: {
    id: number
    title: string
    content: string       // raw HTML — strip tags for preview
    owner: { name: string; avatar: string | null }
    updated_at: string    // ISO date string — display as relative time
  }
}>()
defineEmits<{ edit: []; delete: [] }>()
```

### `<CreateTaskModal>`

```ts
defineProps<{
  show: boolean
  contactId?: number | null
  dealId?: number | null
}>()
defineEmits<{ close: []; created: [] }>()
```

### `<LogActivityModal>`

```ts
defineProps<{
  show: boolean
  contactId?: number | null
  companyId?: number | null
  dealId?: number | null
}>()
defineEmits<{ close: []; saved: [] }>()
```

### `<DealSlideOver>`

```ts
defineProps<{
  show: boolean
  dealId: number | null
}>()
defineEmits<{ close: []; updated: [] }>()
```

### `<AvatarInitials>`

```ts
defineProps<{
  name: string
  size?: 'xs' | 'sm' | 'md' | 'lg'
}>()
```

### `<Pagination>`

```ts
defineProps<{
  links: Array<{ url: string | null; label: string; active: boolean }>
}>()
```

---

## Settings Sidebar Structure

Matches frappe/crm settings panel (screenshot Image 4):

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
  Users         ← admin only
  Invite User   ← manager + admin

Email
  Accounts
  Templates

Automation & Rules
  Assignment Rules
```

---

## HandleInertiaRequests — share() shape

```php
public function share(Request $request): array
{
    return array_merge(parent::share($request), [
        'auth' => [
            'user' => $request->user() ? [
                'id'          => $request->user()->id,
                'name'        => $request->user()->name,
                'email'       => $request->user()->email,
                'avatar'      => $request->user()->avatar_url,
                'role'        => $request->user()->roles->first()?->name, // 'admin'|'manager'|'sales_user'
                'permissions' => $request->user()->getPermissionNames(),
                'team'        => [
                    'id'   => $request->user()->team?->id,
                    'name' => $request->user()->team?->name,
                ],
            ] : null,
        ],
        'flash' => [
            'success' => $request->session()->get('success'),
            'error'   => $request->session()->get('error'),
        ],
        'notifications' => $request->user() ? [
            'unread_count' => $request->user()->unreadNotifications()->count(),
            'latest'       => $request->user()
                ->unreadNotifications()
                ->latest()
                ->take(5)
                ->get()
                ->map(fn ($n) => [
                    'id'         => $n->id,
                    'type'       => $n->type,
                    'data'       => $n->data,
                    'created_at' => $n->created_at->diffForHumans(),
                ]),
        ] : ['unread_count' => 0, 'latest' => []],
    ]);
}
```

---

## Search Response Shape

`GET /app/search?q={query}` — used by CommandPalette (Cmd+K).

```json
{
  "results": {
    "contacts": [{ "id": 1, "name": "Alice Smith", "company": "Acme", "url": "/app/contacts/1" }],
    "companies": [{ "id": 2, "name": "Acme Corp", "url": "/app/companies/2" }],
    "deals": [{ "id": 3, "name": "Q1 Deal", "amount": 150000, "stage": "Proposal", "url": "/app/deals/3" }],
    "notes": [{ "id": 4, "title": "Pricing Discussion", "url": "/app/notes/4" }],
    "tasks": [{ "id": 5, "title": "Send proposal", "status": "todo", "url": "/app/tasks/5" }]
  }
}
```

Max 5 results per entity type.

---

## Pagination Defaults

| Context | Per-page |
|---|---|
| Contacts index | 15 |
| Companies index | 15 |
| Deals list | 15 |
| Notes index | 20 |
| Tasks index | 20 |
| Activities index | 20 |
| Deals per Kanban column | 20 |
| Search results | 5 per type |