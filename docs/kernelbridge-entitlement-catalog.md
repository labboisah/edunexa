# KernelBridge modules and usage limits

EduNexa publishes the definitions KernelBridge needs to build subscription plans. The catalog contains stable module and feature capability keys, plus nine limit definitions. It deliberately sends `plans: []`: plan names, included modules, and each plan's finite or unlimited grants are configured in KernelBridge against these definitions.

## Publish

```sh
php artisan kernelbridge:publish-entitlement-catalog --check-only
php artisan kernelbridge:publish-entitlement-catalog
```

The publisher validates the payload with the installed KernelBridge client, then sends it to `/platform/entitlement-catalogs` using `KERNELBRIDGE_API_URL` and `KERNELBRIDGE_API_TOKEN`. The API URL must use HTTPS outside local development. KernelBridge must have the `EDUNEXA` product and catalog-write access for the token. Increase `EDUNEXA_ENTITLEMENT_CATALOG_REVISION` when changing published definitions; publish the new revision before issuing licenses that reference its keys.

## Modules and route access

The implemented modules are `core-school-operations`, `admission-and-enrollment`, `academic-records-and-results`, `finance-and-fees`, `inventory-and-stock-control`, and `learning-programmes`. Each module has an `edunexa.module.<module-slug>` capability and feature capabilities under `edunexa.feature.<module-slug>.<feature-key>`. Route middleware `edunexa.module:<module-slug>` checks the active license grant, and Livewire components recheck their module grant on every request. Existing permission middleware still decides which staff role can use a route; a route is usable only when both checks pass.

Revision 2 publishes definitions for ten roadmap modules, and revision 3 adds the notification module:

| Module key | Scope |
| --- | --- |
| `parent-and-guardian-portal` | Guardian access, student progress, family messaging, consent preferences |
| `timetable-and-attendance` | Schedule planning, room allocation, student and staff attendance, absence follow-up |
| `staff-hr-and-payroll` | Staff employment records, leave and attendance, payroll workflows |
| `multi-school-tenancy-and-saas` | Tenant isolation, group management, customer billing, tenant-aware roles |
| `api-integrations-and-analytics` | Standard import/export, APIs and webhooks, institutional analytics |
| `vocational-programmes-and-skills` | Skills catalogue, programmes and classes, enrolment, practical assessment evidence |
| `library-and-resource-lending` | Catalogue, circulation and reservations, overdue/lost items |
| `school-transport` | Fleet and routes, student assignments, billing, family updates |
| `student-welfare-and-safeguarding` | Welfare incidents, restricted casework, interventions and follow-up |
| `learning-and-classroom-tools` | Lesson planning, assignments, learning resources, online class support |
| `notifications-and-messaging` | In-app notifications, email notifications, SMS notifications |

Revision 4 adds `learning-programmes`, which covers the school programme catalogue and assigning subjects to programmes. The initial programme records are Islamiyya, Western, and Vocational; schools can add their own programme names. Subject records have an optional programme association, so existing subjects remain valid until an administrator classifies them.

KernelBridge's catalog schema has no readiness/status field. These definitions allow plan builders to see the planned capability keys, but publication alone does not implement the workflows. Do not add these module grants to customer plans until each module is implemented and reviewed. Vocational programme routes exist in EduNexa today and are gated by their module grant; keep the capability disabled in customer plans until its implementation is reviewed end-to-end.

The notifications module contains separate feature capabilities for in-app, email, and SMS delivery so a KernelBridge plan can grant each channel independently. The catalog defines those channel entitlements; notification delivery still depends on the corresponding EduNexa workflow and provider configuration.

## Seven record limits

The record limits are school-wide totals with no calendar reset, except installation count which is subscription-wide. KernelBridge plans can set each limit to a finite integer or explicitly unlimited. A finite limit is enforced before the new record is committed; an exhausted limit returns a validation error. Missing, disabled, malformed, or unverifiable grants do not imply unlimited access: new registrations are rejected, while an explicitly unlimited grant allows them. Concurrent registrations serialize on a per-limit database lock so two requests cannot both consume the last slot. Deleting a counted record releases its capacity. The current catalog keys and counting rules are:

| Record | Capability | Counted data |
| --- | --- | --- |
| Administrator | `edunexa.limit.max_administrators` | Users assigned the built-in `admin` role |
| Teacher | `edunexa.limit.max_teachers` | Teacher records |
| Student | `edunexa.limit.max_students` | Student records |
| Class | `edunexa.limit.max_classes` | Section class records |
| Subject | `edunexa.limit.max_subjects` | School subject records |
| Programme | `edunexa.limit.max_programmes` | Learning programme records, including the initial Islamiyya, Western, and Vocational records |
| Subject in a class | `edunexa.limit.max_class_subjects` | Class subject offering records |
| Payment | `edunexa.limit.max_payments` | Finance payments plus legacy section class student payment records |
| Branch installations | `edunexa.limit.max_installations` | Maximum EduNexa branch installations under one subscription, enforced by KernelBridge activation |

Enforcement is in the shared `RegistrationLimit` service and is connected to staff user and role assignment, teacher creation, student admission and enrollment, class and programme creation, subject and class-subject creation, and both current and legacy payment entry services. Registration does not consume capacity when editing an existing record. These counts are current record totals, not usage events or monthly transaction counts.

The installation limit has `scope: subscription`, so a plan can allow multiple EduNexa branch installations under one subscription. Its aggregate use cannot be counted in one branch's local database. KernelBridge must apply this grant to its installation activation count for it to enforce the plan limit; publishing the catalog only defines the capability. The superadmin subscription screen displays the grant and explains that aggregate usage is managed by KernelBridge.

Platform superadmins can view the cached package, module, feature, and limit grants at **Subscription** in the superadmin menu. **Refresh entitlement** forces a verification with KernelBridge and updates the signed local entitlement snapshot. School-scoped limit usage is shown from the current branch database; subscription-scoped installation usage remains KernelBridge-managed.

The quota lock table is created by the normal migration `2026_12_22_000001_create_edunexa_quota_locks_table.php`.
