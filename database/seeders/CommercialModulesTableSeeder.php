<?php

namespace Database\Seeders;

use App\Models\CommercialFeature;
use App\Models\CommercialModule;
use Illuminate\Database\Seeder;

class CommercialModulesTableSeeder extends Seeder
{
    /**
     * Seed commercialization modules and features.
     */
    public function run(): void
    {
        $modules = [
            [
                'name' => 'Core School Operations',
                'slug' => 'core-school-operations',
                'status' => 'ready',
                'monthly_price' => 250.00,
                'setup_fee' => 500.00,
                'description' => 'Essential school administration for users, roles, classes, sections, academic calendar and dashboard operations.',
                'features' => [
                    ['name' => 'User and access management', 'status' => 'ready', 'description' => 'Admin users, roles, permissions and secure access control.'],
                    ['name' => 'Academic sessions and terms', 'status' => 'ready', 'description' => 'Academic year configuration, session management and term setup.'],
                    ['name' => 'Sections and class management', 'status' => 'ready', 'description' => 'School structures, classes, streams and allocation controls.'],
                    ['name' => 'School dashboard and reports', 'status' => 'ready', 'description' => 'Summary reporting and operational visibility for administrators.'],
                ],
            ],
            [
                'name' => 'Admission and Enrollment',
                'slug' => 'admission-and-enrollment',
                'status' => 'ready',
                'monthly_price' => 180.00,
                'setup_fee' => 400.00,
                'description' => 'Application intake, enrollment, student data capture and student onboarding workflow.',
                'features' => [
                    ['name' => 'Student application intake', 'status' => 'ready', 'description' => 'Capture prospective student information and application records.'],
                    ['name' => 'Enrollment workflow', 'status' => 'ready', 'description' => 'Track enrolment decisions, approvals and student activation.'],
                    ['name' => 'Student identity and profile management', 'status' => 'ready', 'description' => 'Maintain student records and profile information.'],
                    ['name' => 'Document and admission tracking', 'status' => 'not_ready', 'description' => 'Bulk document verification and admission checklist tracking.'],
                ],
            ],
            [
                'name' => 'Academic Records and Results',
                'slug' => 'academic-records-and-results',
                'status' => 'ready',
                'monthly_price' => 260.00,
                'setup_fee' => 600.00,
                'description' => 'Academic classification, subjects, continuous assessments, examinations and report card generation.',
                'features' => [
                    ['name' => 'Subjects and class allocations', 'status' => 'ready', 'description' => 'Manage subjects and assign them to classes.'],
                    ['name' => 'Continuous assessment and exam uploads', 'status' => 'ready', 'description' => 'Collect and process assessments and exam results.'],
                    ['name' => 'Result publication and report cards', 'status' => 'ready', 'description' => 'Generate report cards and publish student results.'],
                    ['name' => 'Versioned grading and remark policy', 'status' => 'not_ready', 'description' => 'Per-school, per-session and historical grading configuration.'],
                ],
            ],
            [
                'name' => 'Finance and Fees',
                'slug' => 'finance-and-fees',
                'status' => 'ready',
                'monthly_price' => 220.00,
                'setup_fee' => 450.00,
                'description' => 'Fees, payments, receipts, discounts and reconciliation workflows.',
                'features' => [
                    ['name' => 'Fee configuration', 'status' => 'ready', 'description' => 'Configure fee items and class-based billing rules.'],
                    ['name' => 'Payment collection and receipts', 'status' => 'ready', 'description' => 'Record payments, print receipts and reconcile cash flows.'],
                    ['name' => 'Advanced discounts and waivers', 'status' => 'not_ready', 'description' => 'Flexible discount rules, scholarship structures and waiver approvals.'],
                    ['name' => 'Finance audit trail', 'status' => 'not_ready', 'description' => 'Immutable transaction logs and approval history for financial records.'],
                ],
            ],
            [
                'name' => 'Inventory and Stock Control',
                'slug' => 'inventory-and-stock-control',
                'status' => 'ready',
                'monthly_price' => 180.00,
                'setup_fee' => 350.00,
                'description' => 'Inventory items, stock movement, sales and rental records for school resources.',
                'features' => [
                    ['name' => 'Inventory items and stock batches', 'status' => 'ready', 'description' => 'Track stock items and batch records.'],
                    ['name' => 'Sales and rentals', 'status' => 'ready', 'description' => 'Record item sales and rental movements.'],
                    ['name' => 'Usage tracking and reconciliation', 'status' => 'not_ready', 'description' => 'Detailed usage records, cost reconciliation and audit review.'],
                ],
            ],
            [
                'name' => 'Parent and Guardian Portal',
                'slug' => 'parent-and-guardian-portal',
                'status' => 'not_ready',
                'monthly_price' => 140.00,
                'setup_fee' => 300.00,
                'description' => 'A secure parent communication and student access experience.',
                'features' => [
                    ['name' => 'Guardian relationship records', 'status' => 'not_ready', 'description' => 'Verified guardian-to-child mapping and record access.'],
                    ['name' => 'Result access and notifications', 'status' => 'not_ready', 'description' => 'Parent access to results, notices and reporting updates.'],
                    ['name' => 'Consent and communication preferences', 'status' => 'not_ready', 'description' => 'Manage communication channels, consent and alerts.'],
                ],
            ],
            [
                'name' => 'Timetable and Attendance',
                'slug' => 'timetable-and-attendance',
                'status' => 'not_ready',
                'monthly_price' => 200.00,
                'setup_fee' => 400.00,
                'description' => 'Class timetables, room allocation, attendance and time tracking.',
                'features' => [
                    ['name' => 'Schedule planning', 'status' => 'not_ready', 'description' => 'Create class and subject timetable schedules.'],
                    ['name' => 'Attendance tracking', 'status' => 'not_ready', 'description' => 'Capture daily attendance across classes.'],
                    ['name' => 'Absence monitoring and alerts', 'status' => 'not_ready', 'description' => 'Generate alerts for absenteeism and follow-up actions.'],
                ],
            ],
            [
                'name' => 'Staff HR and Payroll',
                'slug' => 'staff-hr-and-payroll',
                'status' => 'not_ready',
                'monthly_price' => 220.00,
                'setup_fee' => 500.00,
                'description' => 'Staff records, leave, contracts, payroll interfaces and performance workflows.',
                'features' => [
                    ['name' => 'Staff profiles and contracts', 'status' => 'not_ready', 'description' => 'Manage staff identity, employment records and contracts.'],
                    ['name' => 'Leave and attendance tracking', 'status' => 'not_ready', 'description' => 'Track leave requests and staffing attendance.'],
                    ['name' => 'Payroll and payout workflows', 'status' => 'not_ready', 'description' => 'Prepare payroll interfaces and compensation reporting.'],
                ],
            ],
            [
                'name' => 'Multi-School Tenancy and SaaS',
                'slug' => 'multi-school-tenancy-and-saas',
                'status' => 'not_ready',
                'monthly_price' => 300.00,
                'setup_fee' => 800.00,
                'description' => 'Tenant-level isolation, multi-school configuration, billing and enterprise SaaS controls.',
                'features' => [
                    ['name' => 'School tenant boundaries', 'status' => 'not_ready', 'description' => 'Strict tenant isolation and per-school configuration.'],
                    ['name' => 'Billing and customer management', 'status' => 'not_ready', 'description' => 'Subscription billing, plan controls and customer lifecycle support.'],
                    ['name' => 'Role and data isolation', 'status' => 'not_ready', 'description' => 'Tenant-aware permissions and protected data separation.'],
                ],
            ],
            [
                'name' => 'API, Integrations and Analytics',
                'slug' => 'api-integrations-and-analytics',
                'status' => 'not_ready',
                'monthly_price' => 180.00,
                'setup_fee' => 400.00,
                'description' => 'Exports, APIs, integrations and analytics for enterprise growth and interoperability.',
                'features' => [
                    ['name' => 'CSV and Excel import/export', 'status' => 'not_ready', 'description' => 'Standardized import and export templates for bulk operations.'],
                    ['name' => 'API access and webhooks', 'status' => 'not_ready', 'description' => 'Stable API and event integration endpoints.'],
                    ['name' => 'Institution analytics and dashboards', 'status' => 'not_ready', 'description' => 'Advanced reporting dashboards and business intelligence views.'],
                ],
            ],
        ];

        foreach ($modules as $index => $moduleData) {
            $module = CommercialModule::firstOrCreate(
                ['slug' => $moduleData['slug']],
                [
                    'name' => $moduleData['name'],
                    'description' => $moduleData['description'],
                    'status' => $moduleData['status'],
                    'monthly_price' => $moduleData['monthly_price'],
                    'setup_fee' => $moduleData['setup_fee'],
                    'sort_order' => $index + 1,
                ]
            );

            foreach ($moduleData['features'] as $featureIndex => $featureData) {
                CommercialFeature::firstOrCreate(
                    [
                        'commercial_module_id' => $module->id,
                        'name' => $featureData['name'],
                    ],
                    [
                        'description' => $featureData['description'],
                        'status' => $featureData['status'],
                        'sort_order' => $featureIndex + 1,
                    ]
                );
            }
        }
    }
}
