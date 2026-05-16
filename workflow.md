You are a technical documentation writer. Generate a complete, 
production-grade Markdown documentation file explaining the full 
user workflow for all three roles in Aschention CRM — a HubSpot-clone 
built with Laravel 13 + Inertia.js + Vue 3.

---

## CONTEXT: APPLICATION OVERVIEW

App Name: Aschention CRM
Stack: Laravel 13, Inertia.js v2, Vue 3, Tailwind CSS, spatie/laravel-permission
Roles (via spatie): super_admin, admin, user

Core Modules: Dashboard, Contacts, Companies, Deals (Kanban Pipeline), 
Activities, Settings (Pipeline, Custom Fields, Tags, Team Management)

Auth: Laravel Breeze (email/password), email verification required

---

## ROLES & PERMISSION MATRIX

### user
- contacts: create, read own, update own, delete own
- companies: read all, create
- deals: create, read own, update own (cannot delete)
- activities: create, read own, complete own
- settings: read-only (cannot modify)
- team management: none

### admin
- contacts: full CRUD on all contacts in team
- companies: full CRUD
- deals: full CRUD + change pipeline stages for all deals
- activities: full CRUD on all activities
- settings: manage pipelines, tags, custom fields
- team: invite members, remove members, change user roles (cannot promote to super_admin)

### super_admin
- everything admin can do PLUS:
- manage team-level settings
- manage all users across teams
- delete pipelines (including default)
- export all data (CSV)
- access system-level logs
- promote/demote admins

---

## DOCUMENTATION REQUIREMENTS

Generate a single Markdown file (WORKFLOW.md) with the following structure:

---

### 1. Table of Contents (auto-linked anchors)

### 2. Overview Section
- Brief description of role hierarchy (pyramid diagram in ASCII)
- How roles are assigned (by super_admin or admin during invitation)
- Session & auth flow: login → email verify → redirect to dashboard

### 3. Authentication Workflow (all roles)
Explain step by step with edge cases:
- Registration: who can register? (only via invitation link)
- Login flow: email + password → 2FA placeholder note
- Forgot password: email → reset link (expires 60 min) → new password
- Email verification: what happens if unverified user tries to access /app/*
- Session expiry: what happens when token expires mid-session (Inertia reload behavior)
- Edge cases:
  - Wrong password (5 attempts → lockout 15 min)
  - Expired invitation link
  - Already-registered email tries to register again

### 4. user Workflow
For each action below, document:
- Entry point (which page, which button/link)
- Step-by-step user actions
- What the system does in the background (Laravel side)
- Success state (what user sees)
- Error/edge cases (validation errors, permission denied, not found)

Actions to document:
4.1 Login & view Dashboard
4.2 Create a new Contact (with validation errors example)
4.3 Edit own Contact (attempt to edit others → 403 behavior)
4.4 Add a tag to a Contact
4.5 Log an Activity (Call/Email/Task/Note) on a Contact
4.6 Complete an Activity
4.7 Create a Deal and associate with Contact + Company
4.8 Move own Deal to next pipeline stage
4.9 View Company detail (read-only for companies owned by others)
4.10 View own Activity feed (filter by type)
4.11 Update profile (name, avatar, password)
4.12 Attempt to access Settings → redirect behavior

### 5. Admin Workflow
Document additional capabilities beyond user:
5.1 Invite a new team user (email input → signed invitation link sent)
5.2 Assign/change user role (user ↔ admin only, not super_admin)
5.3 Remove a user from team (what happens to their owned records — reassign or orphan)
5.4 Create & configure a Pipeline (add stages, set colors, set probabilities, reorder)
5.5 Edit/delete any Contact, Company, Deal (not just own)
5.6 Bulk-assign contacts to a different owner
5.7 Create and manage Tags
5.8 Create Custom Fields (per entity: Contact/Company/Deal)
5.9 Reorder Custom Fields (drag and drop)
5.10 View all team Activities (not just own)
5.11 Export Contacts to CSV
5.12 Attempt to promote user to super_admin → error behavior

### 6. Super Admin Workflow
Document additional capabilities beyond admin:
6.1 Access system dashboard (user count, team stats, total records)
6.2 Create a new Team
6.3 Promote admin to super_admin (confirmation dialog)
6.4 Demote super_admin to admin
6.5 Delete a Pipeline (including default — with warning: moves deals to another pipeline)
6.6 Hard delete records (bypass soft delete) — Contact, Company, Deal
6.7 View and restore soft-deleted records (trash view)
6.8 Export full data dump (all entities, CSV/JSON)
6.9 View activity/audit logs (who changed what, when)
6.10 Manage system-wide settings

### 7. Cross-Role Edge Cases & Error Handling

Document these scenarios explicitly with HTTP status codes and UI behavior:

| Scenario | Role | Expected Behavior | HTTP Code | UI Response |
|---|---|---|---|---|
| Access /app/* without login | any | Redirect to /login | 302 | Flash message |
| Access /app/* unverified email | any | Redirect to /email/verify | 302 | Verification notice |
| user edits another user's contact | user | Forbidden | 403 | Toast error + redirect |
| user accesses /settings/pipelines | user | Forbidden | 403 | 403 page or redirect |
| Admin tries to promote to super_admin | admin | Forbidden | 403 | Toast: "Insufficient permissions" |
| Delete contact with linked open deals | admin/super | Warning modal | 200 | Confirm dialog: "X deals will be unlinked" |
| Move deal to Won/Lost stage | user/admin | Confirmation dialog | 200 | Deal card changes color, activity auto-logged |
| Invite already-registered email | admin/super | Validation error | 422 | Inline form error |
| Expired password reset link | any | Error page | 400 | "Link expired, request new one" button |
| Session expires during Inertia navigation | any | Inertia reload / re-auth | 401 | Modal: "Session expired, please login again" |
| Soft-deleted record accessed by ID | any | Not found | 404 | 404 page |
| Hard delete (super_admin only) | user/admin | Forbidden | 403 | Toast error |

### 8. Notification Triggers by Role

List all events that generate in-app notifications:
- For user: deal assigned to them, activity due reminder, contact assigned
- For admin: new user joined, deal moved to Won/Lost, bulk import completed
- For super_admin: all of the above + system events

### 9. Data Ownership & Visibility Rules

Explain clearly:
- What "owner_id" means per model (Contact, Deal, Activity)
- Team-scoping: members only see records within their team
- What happens to records when owner is removed from team
- Admin visibility vs user visibility on index pages

### 10. Glossary
Define all domain terms used in the app:
- Lifecycle Stage (subscriber → lead → mql → sql → opportunity → customer → evangelist)
- Pipeline vs Stage
- Activity types (call/email/task/note/meeting)
- Lead Status vs Lifecycle Stage (difference)
- Soft Delete vs Hard Delete

---

## OUTPUT FORMAT REQUIREMENTS

- Pure Markdown (.md), no HTML tags
- Use proper heading hierarchy (# ## ### ####)
- Use tables for permission matrices and edge cases
- Use numbered lists for step-by-step workflows
- Use blockquotes (>) for "Note:", "Warning:", "Tip:" callouts
- Use code blocks for example URLs, route names, error messages
- Include emoji icons per section header for visual scanning 
  (e.g. 🔐 Auth, 👤 user, 🛡️ Admin, 👑 Super Admin, ⚠️ Edge Cases)
- Every workflow step must follow this format:
  1. **[Actor]** does [action] on [page/component]
  2. **[System]** validates/processes [what]
  3. **[Result]** user sees [success state] OR [error state]
- Minimum 2000 words, comprehensive enough to hand to a new developer
  joining the project

Generate the complete WORKFLOW.md file now.
