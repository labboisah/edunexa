# Database-backed access control

## Ownership model

The platform superadmin owns the permission catalog. The superadmin creates, edits, and retires permission definitions and decides whether each permission can be assigned to a school role. A school admin cannot edit that catalog or grant a platform-only permission.

The school admin owns day-to-day access within the school. An admin creates roles from existing school-assignable permissions, assigns those roles to staff, and controls user account status. A role assignment is stored in the database and takes effect through `User::hasPermission()` on protected requests. `users.role` is not an authorization source.

The built-in `admin` role is intended to have the complete approved school-operation bundle. The built-in `superadmin` role is reserved for platform work. Do not assign it to a school admin to obtain school-wide access.

## Permission and route matrix

The route files below contain the route families governed by each permission. A parent group applies its listed permission to every child route unless a child group lists a narrower permission. Comma-separated permission middleware means the user needs at least one listed permission.

| Feature and route family | Required permission | Owner and notes |
| --- | --- | --- |
| School user accounts: `/configuration/users`, `/administration/user` legacy routes removed | `manage-users` | School admin; role changes additionally require `assign-user-roles`. Livewire protects its actions. |
| Role definitions and role grants: `/configuration/role`, Access Control role actions | `manage-roles` | School admin creates roles and chooses school-assignable permissions. Reserved built-in roles cannot be edited/deleted by school admins. |
| Staff role assignment: `/configuration/permission/users`, Access Control assignment actions | `assign-user-roles` | School admin assigns existing roles; cannot assign `superadmin` or alter a superadmin account. |
| Permission catalog: `/configuration/permission` and catalog actions | `manage-permission-catalog` | Platform superadmin only. Server checks enforce this separately from school role management. |
| School welcome page: `/admin/welcome-page` | `manage-school-settings` | School admin. |
| Full school data export: `/download/data` | `export-school-data` | School admin. |
| Statistics export and analytics: `/statistics/*`, `routes/patron.php` | `view-school-analytics` or `manage-school-results` for export; `view-school-analytics` for patron routes | School analytics scope. |
| Academic calendar: `/session/*`, dynamic `/admin/manage/calendar` | `manage-calendar` | School admin/authorized calendar staff. |
| Teachers and teacher records: `/teacher/*` administration routes, `/head/teachers`, dynamic `/admin/manage/teachers` | `manage-teachers` | Teacher score-sheet administration is currently also within the teacher route family. |
| Sections and classes: `routes/sections.php`, `/dashboard/class/*`, dynamic `/admin/manage/sections` | `manage-sections` | Nested class subjects, fees, results, exams, and students use their feature permissions below. |
| Student records and enrolment: admission student routes and section student routes | `manage-students` or `manage-admissions` according to route family | Admissions routes use `manage-admissions`; section student routes use `manage-students`. |
| Admissions and promotions: `routes/admissions.php`, `/dashboard/application/*`, promotion screens/actions | `manage-admissions` (some promotion routes accept `manage-students`) | School admission staff. |
| Subjects: `/admin/manage/subjects`, section subject routes | `manage-subjects` or `manage-class-subjects` | `manage-subjects` maintains subject definitions; `manage-class-subjects` manages class offerings. |
| Class teacher and subject teacher allocation | `manage-class-teacher-allocation` or `manage-class-subjects` | Assignments are separate from teacher record management. |
| Assessments and attendance: section accessment and teacher assessment/attendance routes | `manage-assessments` | Teacher class actions also require `manage-assigned-classes` and verify the teacher’s class assignment. |
| Score entry and result uploads: teacher CA/assignment/exam routes, teacher result routes, exam upload routes | `manage-scores`, `manage-result-uploads`, or `manage-examinations`, depending on route family | Teacher routes also require `manage-assigned-classes` and verify class, subject, upload, and submitted result IDs against the signed-in teacher. |
| Result publishing and school-wide result management: section result, class result, exam result routes | `manage-school-results` or `manage-examinations` | Student result viewing uses `view-student-results`. |
| Result access codes: `routes/exams.php` access-code routes | `view-result-access-codes` | Separate from publishing and result editing. |
| Report-card grading scales | `manage-grading-scales` | Configuration routes and Livewire resource manager. |
| Report-card remarks | `manage-remark-scales` | Configuration routes and Livewire resource manager. |
| Report-card text, psychomotor, and affective traits | `manage-report-card-configuration` | Configuration routes and Livewire resource manager. |
| Teacher/head-teacher comments | `manage-comments` | `/dashboard/comment/*` and comment resource manager. |
| Class fees and fee settings | `manage-fees` | Section class fees and finance fee routes. |
| Payment collection, reports, receipts, advance payments, epayment administration | `manage-payments` | Finance routes and `/dashboard/epayment/*`; the legacy `/payment/*` administration flow is now authenticated and permission protected. |
| Inventory items, stock, reconciliation, and usage | `manage-inventory` | Finance inventory routes and Livewire actions. |
| Inventory sales | `manage-sales` or `manage-inventory` | Finance routes and Livewire actions. |
| Inventory rentals | `manage-rents` or `manage-inventory` | Finance routes and Livewire actions. |
| Sanitary material screens/actions | `view-sanitary-material` or `manage-sanitary-material` | Read and write actions separately require the matching database grant. Platform superadmin is intentionally excluded from these school screens. |
| Material collection and collection records | `manage-material-collection` | Route middleware and Livewire actions. |
| Card requests | `manage-card-requests` | Both admin and school administration card routes. |
| Profile and password | Authenticated user for own profile/password; profile controller requires ownership or `manage-users` for supported staff changes | No role string grants access. Qualification edits check the owner or `manage-teachers`. |
| Guardian child linking | Authenticated guardian account and server-verified unclaimed child | Student verification is held in session; link action checks guardian ownership and unclaimed status. |
| Public result lookup | Valid result access code submitted through the throttled search route | Session-bound result pages and guardian updates check the verified student-term and matching guardian. |
| Setup/license activation, public welcome page, restricted page, password update | Public setup/welcome or authenticated password flow | Platform setup and payment-provider callback flows are not school staff permissions. |
| AJAX class student list | `manage-students` or `manage-payments` | Other AJAX lookup routes return section/class/subject/address lookup data. |
| API `/api/user` | Authenticated Sanctum user | No school data management API routes are registered. |

## Enforcement rules

1. `PermissionMiddleware` requires an active account and at least one listed database permission. Protected Livewire components repeat their checks in `boot()` and guard sensitive actions.
2. `User::hasPermission()` reads direct grants and role grants from the database, and filters out permissions marked not school-assignable for non-superadmins. `User::usesRole()` reads the role pivot only.
3. Catalog mutations are superadmin-only. School admins can only create/update school roles and attach permissions whose `school_assignable` flag is true. Permission slugs remain stable because routes and actions reference them in code.
4. User role assignment is separate from user maintenance. `manage-users` can maintain accounts; role assignment changes additionally require `assign-user-roles`. Last-active-admin and last-active-superadmin safeguards apply to assignment, status, and deletion flows.
5. Guardian and public result flows use ownership/session verification rather than staff permissions. Access-code search is throttled. The public result session is bound to the student-term validated by the access-code lookup.
6. Profile edits, guardian child linking, and teacher class/subject/result operations verify the target record in the controller/action. A broad permission does not by itself establish ownership.
7. Menu visibility is not authorization. Every route family and Livewire action must continue to enforce permission or ownership on the server.

## Bootstrap and migration

Run migrations to add `permissions.school_assignable`. Run `php artisan rbac:sync-legacy` first as a dry run, inspect the role mapping and intended grants, then use `--execute` in a backed-up staging database. The sync command does not create users or passwords. Create a platform superadmin with the interactive `php artisan edunexa:superadmin:create` command. Verify a school admin has the database-backed `admin` role and that role has the approved school permission bundle.

The sync command preserves existing role and permission rows/assignments where possible, maps legacy accounts to database roles, and explicitly removes school access to the platform-only catalog permission. The legacy `users.role` value is retained for display/migration compatibility only.

## Remaining verification work

Route and feature coverage is recorded above and the legacy role middleware aliases/routes have been removed. State-changing routes identified in the implementation audit now use POST/PUT/DELETE forms with CSRF protection. Before production rollout, run a route inventory and automated authorization checks for allowed, denied, inactive, unmapped, and cross-record users. Add school tenancy checks if the application begins hosting multiple schools in one database.

## Completion criteria

- Only platform superadmins edit permission definitions; school admins build staff roles from the approved catalog and assign them to staff.
- Every school feature route has a permission listed above, with narrower permission groups for nested features.
- Staff access follows database role grants and stops when the grant or assignment is removed.
- Legacy `users.role` does not authorize routes, UI actions, or account management.
- Account status is checked by permission middleware and protected Livewire components.
- Record ownership is enforced for self-service and public token/session flows independently of staff permissions.
- The RBAC sync command creates no named account or hard-coded password.
- Automated tests verify permission boundaries and high-risk record access before production rollout.
