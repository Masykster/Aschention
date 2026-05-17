# CRM — Stable API Contracts

> **This file:** Stable contracts only. Only updated when an interface changes.
> **Upcoming work:** [PLAN.md](./PLAN.md)
> **Decision history:** [ARCHIVE.md](./ARCHIVE.md)

---

## Route Table

All CRM routes are under the `auth` + `verified` middleware group. Prefix: `/app`.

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
| GET | `/app/settings/tags` | `Settings\TagController@index` | `settings.tags` |

---

## Inertia Shared Props

Defined in `app/Http/Middleware/HandleInertiaRequests.php`. Available on every page via `usePage().props`.

```ts
// TypeScript shape — actual values are PHP arrays
{
  auth: {
    user: {
      id: number
      name: string
      email: string
      avatar: string | null       // URL to avatar image, or null
      role: 'super_admin' | 'admin' | 'member'
      permissions: string[]       // e.g. ['contacts.create', 'deals.manage']
      team: {
        id: number
        name: string
      }
    }
  }
  flash: {
    success: string | null
    error: string | null
  }
  notifications: {
    unread_count: number
    latest: Notification[]        // last 5 unread, newest first
  }
}
```

---

## Roles & Permissions

Managed via `spatie/laravel-permission`. Seeded by `RolesAndPermissionsSeeder`.

### Roles

| Role | Description |
|---|---|
| `super_admin` | Full access, including hard delete, team management, system-level actions |
| `admin` | Full CRUD on all team records + settings (no hard delete, no super_admin promotion) |
| `member` | CRUD on own records only. Read-only settings |

### Permissions

| Permission | member | admin | super_admin |
|---|---|---|---|
| `contacts.create` | ✅ | ✅ | ✅ |
| `contacts.manage` | ❌ own only | ✅ | ✅ |
| `contacts.delete` | ❌ | ✅ | ✅ |
| `companies.create` | ✅ | ✅ | ✅ |
| `companies.manage` | ❌ | ✅ | ✅ |
| `deals.create` | ✅ | ✅ | ✅ |
| `deals.manage` | ❌ own only | ✅ | ✅ |
| `activities.manage` | ❌ own only | ✅ | ✅ |
| `settings.access` | ❌ | ✅ | ✅ |
| `team.manage` | ❌ | ✅ | ✅ |
| `reports.view` | ❌ | ✅ | ✅ |
| `records.hard_delete` | ❌ | ❌ | ✅ |
| `team.super_admin` | ❌ | ❌ | ✅ |

---

## Controller Response Conventions

All controllers return `Inertia::render()` — never `response()->json()` (that is for `routes/api.php` only).

### Index (list) response

```php
return Inertia::render('Contacts/Index', [
    'contacts' => ContactResource::collection(
        Contact::with(['company', 'owner', 'tags'])
            ->filter($request->only(['search', 'stage', 'owner_id']))
            ->paginate(15)
            ->withQueryString()
    ),
    'filters' => $request->only(['search', 'stage', 'owner_id']),
    'owners'  => UserResource::collection(User::ofTeam()->get()),
]);
```

### Show (detail) response

```php
return Inertia::render('Contacts/Show', [
    'contact' => new ContactResource(
        $contact->load(['company', 'owner', 'tags', 'deals.stage', 'activities.owner'])
    ),
    'users' => UserResource::collection(User::ofTeam()->get()),
]);
```

### Store / Update (success)

```php
return redirect()->route('contacts.show', $contact)
    ->with('success', 'Contact created.');
```

### Store / Update (validation failure)

Handled automatically by Inertia + Laravel form request — errors appear in `$page.props.errors`.

### Destroy (success)

```php
return redirect()->route('contacts.index')
    ->with('success', 'Contact deleted.');
```

---

## Form Validation Shapes

### Contact

```php
// StoreContactRequest / UpdateContactRequest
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
// StoreDealRequest / UpdateDealRequest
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
// StoreActivityRequest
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

### moveStage (Deal)

```php
// Inline validation in DealController@moveStage
[
    'stage_id' => 'required|exists:pipeline_stages,id',
]
```

---

## Data Models Summary

### Contact

| Field | Type | Notes |
|---|---|---|
| `lifecycle_stage` | enum | `subscriber \| lead \| mql \| sql \| opportunity \| customer \| evangelist` |
| `lead_status` | string | Free-form status distinct from lifecycle_stage |
| `owner_id` | FK → users | The member responsible for this contact |
| `company_id` | FK → companies | Nullable |

### Deal

| Field | Type | Notes |
|---|---|---|
| `status` | enum | `open \| won \| lost` |
| `pipeline_id` | FK → pipelines | Required |
| `stage_id` | FK → pipeline_stages | Required |
| `probability` | int 0–100 | Auto-set from stage on create, then editable |
| `lost_reason` | string | Required when `status = lost` |

### PipelineStage

| Field | Type | Notes |
|---|---|---|
| `is_won` | boolean | At most one stage per pipeline |
| `is_lost` | boolean | At most one stage per pipeline |
| `probability` | int 0–100 | Copied to deal on stage assignment |
| `color` | string | Tailwind color class or hex — TBD (see Phase 9 decisions) |

### Activity

| Field | Type | Notes |
|---|---|---|
| `type` | enum | `call \| email \| task \| note \| meeting` |
| `due_date` | datetime | Required for task, call, meeting |
| `completed_at` | datetime | null = incomplete |
| Polymorphic | — | Can belong to Contact OR Company OR Deal via `contact_id`, `company_id`, `deal_id` — all nullable, at least one required |

---

## Lifecycle Stage Display Colors

Used in `Badge.vue` and table cells. Tailwind classes.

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

Used in activity timeline and activity list rows.

| Type | Icon name |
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
  size?: 'sm' | 'md' | 'lg' | 'xl'   // default: 'md'
  title?: string
  closeable?: boolean                  // default: true
}>()
defineEmits<{ close: [] }>()
```

### `<SlideOver>`

```ts
defineProps<{
  show: boolean
  title?: string
  width?: 'md' | 'lg' | 'xl'         // default: 'lg' (480px)
}>()
defineEmits<{ close: [] }>()
```

### `<Badge>`

```ts
defineProps<{
  variant: 'lifecycle' | 'deal_status' | 'activity_type' | 'role'
  value: string     // e.g. 'lead', 'won', 'task', 'admin'
}>()
```

### `<Pagination>`

```ts
// Pass Inertia paginated meta directly
defineProps<{
  links: Array<{ url: string | null; label: string; active: boolean }>
}>()
```

### `<AvatarInitials>`

```ts
defineProps<{
  name: string
  size?: 'xs' | 'sm' | 'md' | 'lg'   // default: 'md'
}>()
// Color is deterministic from name hash — consistent across sessions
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
// Fetches deal data internally via Inertia visit or prop passed from parent
```

---

## HandleInertiaRequests — share() shape

```php
// app/Http/Middleware/HandleInertiaRequests.php
public function share(Request $request): array
{
    return array_merge(parent::share($request), [
        'auth' => [
            'user' => $request->user() ? [
                'id'          => $request->user()->id,
                'name'        => $request->user()->name,
                'email'       => $request->user()->email,
                'avatar'      => $request->user()->avatar_url,   // accessor
                'role'        => $request->user()->roles->first()?->name,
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
            'unread_count' => $request->user()
                ->unreadNotifications()
                ->count(),
            'latest' => $request->user()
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

`GET /app/search?q={query}` — used by CommandPalette.

```json
{
  "results": {
    "contacts": [
      { "id": 1, "name": "Alice Smith", "company": "Acme Corp", "url": "/app/contacts/1" }
    ],
    "companies": [
      { "id": 2, "name": "Acme Corp", "url": "/app/companies/2" }
    ],
    "deals": [
      { "id": 3, "name": "Acme Corp Q1 Deal", "amount": 150000, "stage": "Proposal", "url": "/app/deals/3" }
    ]
  }
}
```

Maximum 5 results per entity type. Searches by `name` + `email` (contacts), `name` + `domain` (companies), `name` (deals).

---

## Pagination Defaults

| Context | Per-page | Notes |
|---|---|---|
| Contacts index | 15 | |
| Companies index | 15 | |
| Deals list | 15 | |
| Activities index | 20 | |
| Deals per Kanban column | 20 | Loaded inline per stage |
| Search results | 5 per type | Not paginated |
