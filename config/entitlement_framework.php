<?php

return [
    'schema_version' => 1,
    'product_code' => env('KERNELBRIDGE_PRODUCT_CODE', 'EDUNEXA'),
    'catalog_revision' => (int) env('EDUNEXA_ENTITLEMENT_CATALOG_REVISION', 4),
    'module_groups' => [
        'core' => ['core-school-operations'],
        'admissions' => ['admission-and-enrollment'],
        'academics' => ['academic-records-and-results'],
        'finance' => ['finance-and-fees', 'inventory-and-stock-control'],
        'planned-operations' => ['parent-and-guardian-portal', 'timetable-and-attendance', 'staff-hr-and-payroll'],
        'planned-enterprise' => ['multi-school-tenancy-and-saas', 'api-integrations-and-analytics'],
        'planned-learning' => ['learning-programmes', 'vocational-programmes-and-skills', 'library-and-resource-lending', 'school-transport', 'student-welfare-and-safeguarding', 'learning-and-classroom-tools'],
        'planned-communications' => ['notifications-and-messaging'],
    ],
    'modules' => [
        'learning-programmes' => [
            'name' => 'Learning Programmes',
            'description' => 'Configure school learning programmes and associate subjects with Islamiyya, Western, Vocational, or school-defined programmes.',
            'features' => [
                ['key' => 'programme-catalog', 'name' => 'Programme catalogue', 'description' => 'Create and maintain the learning programmes offered by the school.'],
                ['key' => 'subject-programme-assignment', 'name' => 'Subject programme assignment', 'description' => 'Associate academic subjects with a learning programme.'],
            ],
        ],
        'core-school-operations' => [
            'name' => 'Core School Operations',
            'description' => 'School administration, access management, academic calendar, class structure, and dashboard operations.',
            'features' => [
                ['key' => 'user-access-management', 'name' => 'User and access management', 'description' => 'Manage school user accounts, roles, permissions, and secure access.'],
                ['key' => 'academic-calendar', 'name' => 'Academic sessions and terms', 'description' => 'Configure academic sessions, terms, and calendars.'],
                ['key' => 'sections-and-classes', 'name' => 'Sections and class management', 'description' => 'Manage school sections and classes.'],
                ['key' => 'dashboard-and-reports', 'name' => 'School dashboard and reports', 'description' => 'View school operations and core reports.'],
            ],
        ],
        'admission-and-enrollment' => [
            'name' => 'Admission and Enrollment',
            'description' => 'Student application intake, enrollment, profiles, and admission workflows.',
            'features' => [
                ['key' => 'application-intake', 'name' => 'Student application intake', 'description' => 'Capture and review prospective student applications.'],
                ['key' => 'enrollment-workflow', 'name' => 'Enrollment workflow', 'description' => 'Approve admissions and assign students to classes.'],
                ['key' => 'student-records', 'name' => 'Student identity and profile management', 'description' => 'Maintain student records and profiles.'],
            ],
        ],
        'academic-records-and-results' => [
            'name' => 'Academic Records and Results',
            'description' => 'Subjects, class offerings, assessments, examinations, results, and report cards.',
            'features' => [
                ['key' => 'subjects-and-allocations', 'name' => 'Subjects and class allocations', 'description' => 'Manage subjects and class subject offerings.'],
                ['key' => 'assessments-and-exams', 'name' => 'Assessments and examination results', 'description' => 'Enter, review, and publish assessments and examination results.'],
                ['key' => 'reports-and-results', 'name' => 'Result publication and report cards', 'description' => 'Publish student results and generate report cards.'],
            ],
        ],
        'finance-and-fees' => [
            'name' => 'Finance and Fees',
            'description' => 'School fee configuration, payment collection, receipts, and financial reports.',
            'features' => [
                ['key' => 'fee-configuration', 'name' => 'Fee configuration', 'description' => 'Configure school fees and class billing rules.'],
                ['key' => 'payment-collection', 'name' => 'Payment collection and receipts', 'description' => 'Record school payments and issue receipts.'],
            ],
        ],
        'inventory-and-stock-control' => [
            'name' => 'Inventory and Stock Control',
            'description' => 'Inventory items, stock, sales, rentals, and school resource tracking.',
            'features' => [
                ['key' => 'inventory-stock', 'name' => 'Inventory items and stock', 'description' => 'Maintain inventory items and stock records.'],
                ['key' => 'sales-and-rentals', 'name' => 'Sales and rentals', 'description' => 'Record inventory sales and rentals.'],
            ],
        ],
        'parent-and-guardian-portal' => [
            'name' => 'Parent and Guardian Portal',
            'description' => 'A planned family access module. Published for future plan design; not ready for sale or use.',
            'features' => [
                ['key' => 'guardian-access', 'name' => 'Guardian relationship access', 'description' => 'Provide verified guardians with scoped access to linked student records.'],
                ['key' => 'student-progress', 'name' => 'Student progress and fee visibility', 'description' => 'Show guardians approved attendance, results, and fee information.'],
                ['key' => 'family-messaging', 'name' => 'Family messaging and notifications', 'description' => 'Send school notices and support two-way guardian communication.'],
                ['key' => 'consent-preferences', 'name' => 'Consent and communication preferences', 'description' => 'Manage guardian consent and preferred communication channels.'],
            ],
        ],
        'timetable-and-attendance' => [
            'name' => 'Timetable and Attendance',
            'description' => 'A planned scheduling and daily attendance module. Published for future plan design; not ready for sale or use.',
            'features' => [
                ['key' => 'schedule-planning', 'name' => 'Class and subject schedule planning', 'description' => 'Create and manage class, teacher, and subject schedules.'],
                ['key' => 'room-allocation', 'name' => 'Room allocation', 'description' => 'Assign rooms and manage timetable conflicts.'],
                ['key' => 'student-staff-attendance', 'name' => 'Student and staff attendance', 'description' => 'Record daily presence, lateness, and absence.'],
                ['key' => 'absence-follow-up', 'name' => 'Absence monitoring and follow-up', 'description' => 'Review attendance patterns and manage absence follow-up.'],
            ],
        ],
        'staff-hr-and-payroll' => [
            'name' => 'Staff HR and Payroll',
            'description' => 'A planned staff employment and payroll module. Published for future plan design; not ready for sale or use.',
            'features' => [
                ['key' => 'staff-employment-records', 'name' => 'Staff profiles and contracts', 'description' => 'Maintain staff employment, role, and contract records.'],
                ['key' => 'leave-and-staff-attendance', 'name' => 'Leave and staff attendance', 'description' => 'Track staff leave requests, approvals, and attendance.'],
                ['key' => 'payroll-and-payouts', 'name' => 'Payroll and payout workflows', 'description' => 'Prepare payroll calculations, approvals, and payout records.'],
            ],
        ],
        'multi-school-tenancy-and-saas' => [
            'name' => 'Multi-School Tenancy and SaaS',
            'description' => 'A planned multi-school platform module. Published for future plan design; not ready for sale or use.',
            'features' => [
                ['key' => 'school-tenant-isolation', 'name' => 'School tenant boundaries', 'description' => 'Isolate school data, configuration, and operations by tenant.'],
                ['key' => 'cross-school-management', 'name' => 'Cross-school management', 'description' => 'Manage multiple schools through controlled group administration.'],
                ['key' => 'subscription-customer-management', 'name' => 'Billing and customer management', 'description' => 'Manage customer lifecycle and subscription billing workflows.'],
                ['key' => 'tenant-role-isolation', 'name' => 'Tenant role and data isolation', 'description' => 'Enforce tenant-aware roles and scoped data access.'],
            ],
        ],
        'api-integrations-and-analytics' => [
            'name' => 'API, Integrations and Analytics',
            'description' => 'A planned interoperability and analytics module. Published for future plan design; not ready for sale or use.',
            'features' => [
                ['key' => 'standard-import-export', 'name' => 'Standardized data import and export', 'description' => 'Provide validated CSV and spreadsheet import and export workflows.'],
                ['key' => 'api-and-webhooks', 'name' => 'API access and webhooks', 'description' => 'Expose documented integrations and event notifications.'],
                ['key' => 'institution-analytics', 'name' => 'Institution analytics', 'description' => 'Provide cross-functional dashboards and analysis for school leaders.'],
            ],
        ],
        'vocational-programmes-and-skills' => [
            'name' => 'Vocational Programmes and Skills',
            'description' => 'Vocational programme setup, practical skill enrolment, teaching, and assessment. Published for future plan design; review implementation readiness before sale.',
            'features' => [
                ['key' => 'skills-catalog', 'name' => 'Vocational skills catalogue', 'description' => 'Define practical skills taught and assessed by the school.'],
                ['key' => 'programme-and-class-setup', 'name' => 'Programme and class setup', 'description' => 'Create programmes and assign classes, skills, and instructors.'],
                ['key' => 'vocational-enrolment', 'name' => 'Student programme enrolment', 'description' => 'Enrol students into vocational programmes and class offerings.'],
                ['key' => 'practical-assessment-evidence', 'name' => 'Practical assessment and evidence', 'description' => 'Record skill assessments and attach supporting evidence.'],
            ],
        ],
        'library-and-resource-lending' => [
            'name' => 'Library and Resource Lending',
            'description' => 'A planned library catalogue and circulation module. Published for future plan design; not ready for sale or use.',
            'features' => [
                ['key' => 'library-catalogue', 'name' => 'Library catalogue', 'description' => 'Maintain searchable book and learning resource records.'],
                ['key' => 'circulation-and-reservations', 'name' => 'Borrowing, returns, and reservations', 'description' => 'Manage lending, returns, renewals, and reservations.'],
                ['key' => 'overdue-and-loss-management', 'name' => 'Overdue and lost item management', 'description' => 'Track overdue items, losses, and configured charges.'],
            ],
        ],
        'school-transport' => [
            'name' => 'School Transport',
            'description' => 'A planned student transport and fleet module. Published for future plan design; not ready for sale or use.',
            'features' => [
                ['key' => 'fleet-and-routes', 'name' => 'Vehicles and routes', 'description' => 'Maintain school vehicles, drivers, stops, and routes.'],
                ['key' => 'student-route-assignments', 'name' => 'Student transport assignments', 'description' => 'Assign students to routes and transport services.'],
                ['key' => 'transport-billing', 'name' => 'Transport billing', 'description' => 'Configure and track transport charges.'],
                ['key' => 'family-transport-updates', 'name' => 'Family transport updates', 'description' => 'Share approved route and service updates with guardians.'],
            ],
        ],
        'student-welfare-and-safeguarding' => [
            'name' => 'Student Welfare and Safeguarding',
            'description' => 'A planned confidential student support and safeguarding module. Published for future plan design; not ready for sale or use.',
            'features' => [
                ['key' => 'behavior-and-welfare-incidents', 'name' => 'Behavior and welfare incidents', 'description' => 'Record incidents and student support concerns.'],
                ['key' => 'safeguarding-casework', 'name' => 'Safeguarding casework', 'description' => 'Manage restricted safeguarding cases and authorized access.'],
                ['key' => 'interventions-and-follow-up', 'name' => 'Interventions and follow-up', 'description' => 'Track referrals, agreed actions, and follow-up outcomes.'],
            ],
        ],
        'learning-and-classroom-tools' => [
            'name' => 'Learning and Classroom Tools',
            'description' => 'A planned digital teaching and learning module. Published for future plan design; not ready for sale or use.',
            'features' => [
                ['key' => 'lesson-planning', 'name' => 'Lesson planning', 'description' => 'Prepare and share lesson plans linked to classes and subjects.'],
                ['key' => 'assignments-and-homework', 'name' => 'Assignments and homework', 'description' => 'Issue, collect, and review classroom assignments.'],
                ['key' => 'learning-resource-sharing', 'name' => 'Learning resource sharing', 'description' => 'Share learning materials with assigned classes and students.'],
                ['key' => 'online-class-support', 'name' => 'Online class support', 'description' => 'Support remote lesson sessions and related class resources.'],
            ],
        ],
        'notifications-and-messaging' => [
            'name' => 'Notifications and Messaging',
            'description' => 'Deliver in-app, email, and SMS notifications to authorized school users and families.',
            'features' => [
                ['key' => 'in-app-notifications', 'name' => 'In-app notifications', 'description' => 'Deliver and display notifications inside EduNexa.'],
                ['key' => 'email-notifications', 'name' => 'Email notifications', 'description' => 'Send school notifications through configured email delivery.'],
                ['key' => 'sms-notifications', 'name' => 'SMS notifications', 'description' => 'Send school notifications through configured SMS delivery.'],
            ],
        ],
    ],
    'module_capabilities' => [
        'core-school-operations' => 'edunexa.module.core-school-operations',
        'admission-and-enrollment' => 'edunexa.module.admission-and-enrollment',
        'academic-records-and-results' => 'edunexa.module.academic-records-and-results',
        'finance-and-fees' => 'edunexa.module.finance-and-fees',
        'inventory-and-stock-control' => 'edunexa.module.inventory-and-stock-control',
        'parent-and-guardian-portal' => 'edunexa.module.parent-and-guardian-portal',
        'timetable-and-attendance' => 'edunexa.module.timetable-and-attendance',
        'staff-hr-and-payroll' => 'edunexa.module.staff-hr-and-payroll',
        'multi-school-tenancy-and-saas' => 'edunexa.module.multi-school-tenancy-and-saas',
        'api-integrations-and-analytics' => 'edunexa.module.api-integrations-and-analytics',
        'vocational-programmes-and-skills' => 'edunexa.module.vocational-programmes-and-skills',
        'learning-programmes' => 'edunexa.module.learning-programmes',
        'library-and-resource-lending' => 'edunexa.module.library-and-resource-lending',
        'school-transport' => 'edunexa.module.school-transport',
        'student-welfare-and-safeguarding' => 'edunexa.module.student-welfare-and-safeguarding',
        'learning-and-classroom-tools' => 'edunexa.module.learning-and-classroom-tools',
        'notifications-and-messaging' => 'edunexa.module.notifications-and-messaging',
    ],
    'limit_capabilities' => [
        'edunexa.limit.max_administrators' => ['unit' => 'administrators', 'scope' => 'school', 'description' => 'Maximum school administrator accounts assigned the built-in administrator role.'],
        'edunexa.limit.max_teachers' => ['unit' => 'teachers', 'scope' => 'school', 'description' => 'Maximum teacher records registered in the school.'],
        'edunexa.limit.max_students' => ['unit' => 'students', 'scope' => 'school', 'description' => 'Maximum student records registered in the school.'],
        'edunexa.limit.max_classes' => ['unit' => 'classes', 'scope' => 'school', 'description' => 'Maximum class records registered in the school.'],
        'edunexa.limit.max_subjects' => ['unit' => 'subjects', 'scope' => 'school', 'description' => 'Maximum subject records registered in the school.'],
        'edunexa.limit.max_programmes' => ['unit' => 'programmes', 'scope' => 'school', 'description' => 'Maximum learning programmes configured in the school.'],
        'edunexa.limit.max_class_subjects' => ['unit' => 'class_subjects', 'scope' => 'school', 'description' => 'Maximum subject offerings registered in classes across the school.'],
        'edunexa.limit.max_payments' => ['unit' => 'payments', 'scope' => 'school', 'description' => 'Maximum payment records registered across school payment workflows.'],
        'edunexa.limit.max_installations' => ['unit' => 'installations', 'scope' => 'subscription', 'description' => 'Maximum EduNexa school branch installations activated under one subscription.'],
    ],
];
