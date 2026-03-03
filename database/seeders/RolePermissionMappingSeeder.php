<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Support\Facades\DB;

class RolePermissionMappingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Maps permissions to the new normalized roles table.
     */
    public function run(): void
    {
        $roles = Role::all()->keyBy('slug');
        $permissions = Permission::all()->keyBy('name');

        // Define permission mappings for each role
        $mappings = [
            'super-admin' => array_keys($permissions->toArray()), // All permissions

            'sub-super-admin' => [
                // Dashboard
                'view-dashboard',
                // User Management
                'view-users', 'create-users', 'edit-users',
                // Role Management
                'view-roles', 'edit-roles',
                // Patient Management
                'view-patients', 'view-all-patients', 'create-patients', 'edit-patients', 'delete-patients',
                // Doctor Management
                'view-doctors', 'create-doctors', 'edit-doctors', 'delete-doctors',
                // Appointment Management
                'view-appointments', 'create-appointments', 'edit-appointments', 'delete-appointments',
                // Department Management
                'view-departments', 'create-departments', 'edit-departments',
                // Billing
                'view-billing', 'create-billing', 'edit-billing', 'delete-billing', 'void-billing', 'manage-billing', 'view-billing-reports',
                // Payments
                'view-payments', 'record-payments', 'process-refunds',
                // Insurance
                'view-insurance-claims', 'create-insurance-claims', 'edit-insurance-claims', 'delete-insurance-claims',
                'submit-insurance-claims', 'process-insurance-claims',
                'view-insurance-providers', 'create-insurance-providers', 'edit-insurance-providers', 'delete-insurance-providers',
                // Wallet
                'wallet.view',
                // Pharmacy
                'view-pharmacy', 'manage-medicines', 'create-medicines', 'edit-medicines',
                'view-sales', 'create-sales', 'edit-sales',
                'view-medicine-alerts', 'view-pending-medicine-alerts', 'view-resolved-medicine-alerts',
                'update-medicine-alerts', 'trigger-medicine-alert-check',
                // Laboratory
                'view-laboratory', 'manage-lab-tests', 'create-lab-tests', 'edit-lab-tests',
                'view-lab-test-requests', 'create-lab-test-requests', 'edit-lab-test-requests', 'process-lab-test-requests',
                'view-lab-test-results', 'create-lab-test-results', 'edit-lab-test-results', 'verify-lab-test-results',
                'laboratory.quality.view', 'laboratory.reports.view',
                // Medical Records
                'view-medical-records', 'create-medical-records', 'edit-medical-records',
                // Clinical Assessments
                'view-clinical-assessments', 'create-clinical-assessments', 'edit-clinical-assessments',
                // Reports & Settings & RBAC
                'view-reports', 'view-settings', 'view-activity-logs',
                'view-rbac-dashboard', 'view-permission-matrix', 'view-admin-activities',
            ],

            'hospital-admin' => [
                // Dashboard
                'view-dashboard',
                // User Management
                'view-users',
                // Patient Management
                'view-patients', 'create-patients', 'edit-patients',
                // Doctor Management
                'view-doctors', 'create-doctors', 'edit-doctors',
                // Appointment Management
                'view-appointments', 'create-appointments', 'edit-appointments',
                // Department Management
                'view-departments', 'create-departments', 'edit-departments',
                // Billing
                'view-billing', 'create-billing', 'edit-billing', 'delete-billing', 'void-billing', 'manage-billing', 'view-billing-reports',
                // Payments
                'view-payments', 'record-payments', 'process-refunds',
                // Insurance
                'view-insurance-claims', 'create-insurance-claims', 'edit-insurance-claims', 'delete-insurance-claims',
                'submit-insurance-claims', 'process-insurance-claims',
                'view-insurance-providers', 'create-insurance-providers', 'edit-insurance-providers', 'delete-insurance-providers',
                // Wallet
                'wallet.view',
                // Medical Records
                'view-medical-records', 'create-medical-records', 'edit-medical-records',
                // Clinical Assessments
                'view-clinical-assessments', 'create-clinical-assessments', 'edit-clinical-assessments',
                // Reports & Activity Logs
                'view-reports', 'view-activity-logs', 'view-settings',
            ],

            'reception-admin' => [
                'view-dashboard',
                // Patient Management
                'view-patients', 'create-patients', 'edit-patients',
                // Doctor viewing
                'view-doctors',
                // Appointment Management
                'view-appointments', 'create-appointments', 'edit-appointments',
                // Billing (limited)
                'view-billing', 'create-billing', 'edit-billing',
                // Payments (limited)
                'view-payments', 'record-payments',
                // Insurance (limited)
                'view-insurance-claims', 'create-insurance-claims',
                // Reports
                'view-reports',
                // Settings
                'view-settings',
            ],

            'reception' => [
                'view-dashboard',
                // Patient Management
                'view-patients', 'create-patients', 'edit-patients',
                // Doctor viewing
                'view-doctors',
                // Appointment Management
                'view-appointments', 'create-appointments', 'edit-appointments',
                // Billing (limited)
                'view-billing', 'create-billing', 'edit-billing',
                // Payments (limited)
                'view-payments', 'record-payments',
                // Insurance (limited)
                'view-insurance-claims', 'create-insurance-claims',
                // Limited user view
                'view-users',
                // Reports & Settings
                'view-reports', 'view-settings',
            ],

            'pharmacy-admin' => [
                'view-dashboard',
                // Limited patient view
                'view-patients',
                // Pharmacy (full access)
                'view-pharmacy', 'manage-medicines', 'create-medicines', 'edit-medicines', 'delete-medicines', 'process-prescriptions',
                'view-sales', 'create-sales', 'edit-sales', 'delete-sales',
                'view-medicine-alerts', 'view-pending-medicine-alerts', 'view-resolved-medicine-alerts',
                'update-medicine-alerts', 'trigger-medicine-alert-check', 'delete-medicine',
                // Reports & Settings
                'view-reports', 'view-settings',
            ],

            'laboratory-admin' => [
                'view-dashboard',
                // Limited patient view
                'view-patients',
                // Laboratory (full access)
                'view-laboratory', 'manage-lab-tests', 'create-lab-tests', 'edit-lab-tests', 'delete-lab-tests', 'process-test-results',
                'view-lab-test-requests', 'create-lab-test-requests', 'edit-lab-test-requests', 'delete-lab-test-requests', 'process-lab-test-requests',
                'view-lab-test-results', 'create-lab-test-results', 'edit-lab-test-results', 'delete-lab-test-results', 'verify-lab-test-results',
                'laboratory.quality.view', 'laboratory.reports.view',
                // Reports & Settings
                'view-reports', 'view-settings',
            ],

            'doctor' => [
                'view-dashboard',
                // Patient Management (limited)
                'view-patients', 'edit-patients',
                // Doctor viewing
                'view-doctors',
                // Appointment Management (limited)
                'view-appointments', 'edit-appointments',
                // Laboratory (view only)
                'view-laboratory',
                'view-lab-test-requests', 'create-lab-test-requests',
                'view-lab-test-results',
                // Medical Records
                'view-medical-records', 'create-medical-records', 'edit-medical-records',
                // Clinical Assessments
                'view-clinical-assessments', 'create-clinical-assessments', 'edit-clinical-assessments',
                // Settings
                'view-settings',
            ],

            'patient' => [
                'view-dashboard',
                'view-appointments',
                'view-settings',
            ],
        ];

        $now = now();

        foreach ($mappings as $roleSlug => $permissionNames) {
            if (!isset($roles[$roleSlug])) {
                $this->command->warn("Role '{$roleSlug}' not found, skipping...");
                continue;
            }

            $role = $roles[$roleSlug];

            foreach ($permissionNames as $permName) {
                if (!isset($permissions[$permName])) {
                    $this->command->warn("Permission '{$permName}' not found, skipping...");
                    continue;
                }

                DB::table('role_permission_mappings')->insertOrIgnore([
                    'role_id' => $role->id,
                    'permission_id' => $permissions[$permName]->id,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        $this->command->info('Role permission mappings seeded successfully.');
    }
}
