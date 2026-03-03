<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;
use App\Models\RolePermission;
use Illuminate\Support\Facades\DB;

class RBACSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->createRoles();
        $this->createPermissions();
        $this->assignRolePermissions();
        $this->setupRoleHierarchy();
    }

    /**
     * Create the hierarchical roles.
     */
    protected function createRoles(): void
    {
        $roles = [
            [
                'name' => 'Super Admin',
                'slug' => 'super-admin',
                'description' => 'Ultimate system authority with unrestricted access',
                'is_system' => true,
                'priority' => 100,
                'reporting_structure' => 'Top of hierarchy, reports to board/ownership',
                'module_access' => [
                    'users', 'roles', 'permissions', 'patients', 'doctors', 
                    'appointments', 'billing', 'pharmacy', 'laboratory', 'reports'
                ],
                'data_visibility_scope' => 'All system data across all departments and facilities',
                'user_management_capabilities' => [
                    'create_users', 'delete_users', 'assign_roles', 'reset_passwords'
                ],
                'system_configuration_access' => [
                    'database_config', 'security_settings', 'backup_restore', 'maintenance'
                ],
                'reporting_permissions' => [
                    'all_system_reports', 'audit_logs', 'performance_metrics', 'compliance'
                ],
                'role_specific_limitations' => [
                    'cannot_delete_own_account', 'cannot_remove_super_admin_role'
                ]
            ],
            [
                'name' => 'Sub Super Admin',
                'slug' => 'sub-super-admin',
                'description' => 'Senior administrative role with broad system access',
                'is_system' => true,
                'priority' => 90,
                'reporting_structure' => 'Reports to Super Admin, manages Hospital Admin level',
                'module_access' => [
                    'users', 'roles', 'patients', 'doctors', 'appointments', 
                    'billing', 'pharmacy', 'laboratory', 'reports'
                ],
                'data_visibility_scope' => 'All departments within assigned facilities',
                'user_management_capabilities' => [
                    'create_users', 'assign_roles', 'reset_passwords'
                ],
                'system_configuration_access' => [
                    'department_settings', 'ui_customization', 'report_templates'
                ],
                'reporting_permissions' => [
                    'department_reports', 'user_activity', 'operational_metrics'
                ],
                'role_specific_limitations' => [
                    'cannot_modify_super_admin', 'limited_financial_operations'
                ]
            ],
            [
                'name' => 'Pharmacy Admin',
                'slug' => 'pharmacy-admin',
                'description' => 'Specialized administrator for pharmaceutical operations',
                'is_system' => false,
                'priority' => 60,
                'reporting_structure' => 'Reports to Hospital Admin, manages pharmacy staff',
                'module_access' => [
                    'pharmacy', 'medicines', 'suppliers', 'purchase_orders', 
                    'stock_management', 'prescriptions'
                ],
                'data_visibility_scope' => [
                    'pharmacy_inventory', 'prescription_records', 'supplier_info'
                ],
                'user_management_capabilities' => [
                    'manage_pharmacy_staff', 'assign_pharmacy_roles'
                ],
                'system_configuration_access' => [
                    'pharmacy_settings', 'inventory_thresholds', 'supplier_configs'
                ],
                'reporting_permissions' => [
                    'inventory_reports', 'expiry_tracking', 'procurement_analytics'
                ],
                'role_specific_limitations' => [
                    'limited_patient_medical_history', 'no_financial_settings'
                ]
            ],
            [
                'name' => 'Laboratory Admin',
                'slug' => 'laboratory-admin',
                'description' => 'Specialized administrator for laboratory operations',
                'is_system' => false,
                'priority' => 60,
                'reporting_structure' => 'Reports to Hospital Admin, manages laboratory staff',
                'module_access' => [
                    'laboratory', 'lab_tests', 'test_requests', 'test_results', 
                    'equipment', 'quality_control'
                ],
                'data_visibility_scope' => [
                    'laboratory_tests', 'patient_diagnostics', 'equipment_records'
                ],
                'user_management_capabilities' => [
                    'manage_laboratory_staff', 'assign_laboratory_roles'
                ],
                'system_configuration_access' => [
                    'laboratory_settings', 'test_parameters', 'instrument_configs'
                ],
                'reporting_permissions' => [
                    'test_volume_reports', 'turnaround_analytics', 'qc_reports'
                ],
                'role_specific_limitations' => [
                    'limited_patient_medical_history', 'no_test_pricing_changes'
                ]
            ],
            [
                'name' => 'Reception',
                'slug' => 'reception',
                'description' => 'Front-desk personnel for patient interaction',
                'is_system' => false,
                'priority' => 60,
                'reporting_structure' => 'Reports to Hospital Admin, serves as primary patient interface',
                'module_access' => [
                    'patient_registration', 'appointments', 'basic_patient_info', 'communications'
                ],
                'data_visibility_scope' => [
                    'patient_demographics', 'appointment_schedules', 'basic_billing_info'
                ],
                'user_management_capabilities' => [],
                'system_configuration_access' => [
                    'appointment_preferences', 'communication_templates'
                ],
                'reporting_permissions' => [
                    'daily_schedules', 'patient_flow_reports', 'reception_metrics'
                ],
                'role_specific_limitations' => [
                    'no_medical_records', 'no_financial_transactions', 'no_patient_deletion'
                ]
            ]
        ];

        foreach ($roles as $roleData) {
            Role::updateOrCreate(
                ['slug' => $roleData['slug']],
                $roleData
            );
        }
    }

    /**
     * Create comprehensive permissions.
     * Covers all permissions referenced across routes, controllers, policies, and seeders.
     */
    protected function createPermissions(): void
    {
        $permissions = [
            // =====================================================================
            // Dashboard
            // =====================================================================
            ['name' => 'view-dashboard', 'slug' => 'view_dashboard', 'description' => 'Access the main dashboard', 'resource' => 'dashboard', 'action' => 'view', 'category' => 'Dashboard', 'module' => 'dashboard', 'segregation_group' => 'general', 'risk_level' => 1],

            // =====================================================================
            // User Management
            // =====================================================================
            ['name' => 'view-users', 'slug' => 'view_users', 'description' => 'View user list', 'resource' => 'users', 'action' => 'view', 'category' => 'User Management', 'module' => 'users', 'segregation_group' => 'user_management', 'risk_level' => 2],
            ['name' => 'create-users', 'slug' => 'create_users', 'description' => 'Create new users', 'resource' => 'users', 'action' => 'create', 'category' => 'User Management', 'module' => 'users', 'segregation_group' => 'user_management', 'risk_level' => 3, 'requires_approval' => true],
            ['name' => 'edit-users', 'slug' => 'edit_users', 'description' => 'Edit existing users', 'resource' => 'users', 'action' => 'edit', 'category' => 'User Management', 'module' => 'users', 'segregation_group' => 'user_management', 'risk_level' => 2],
            ['name' => 'delete-users', 'slug' => 'delete_users', 'description' => 'Delete users', 'resource' => 'users', 'action' => 'delete', 'category' => 'User Management', 'module' => 'users', 'segregation_group' => 'user_management', 'risk_level' => 3, 'requires_approval' => true, 'is_critical' => true],
            ['name' => 'manage-users', 'slug' => 'manage_users', 'description' => 'Full user management capabilities', 'resource' => 'users', 'action' => 'manage', 'category' => 'User Management', 'module' => 'users', 'segregation_group' => 'user_management', 'risk_level' => 3, 'requires_approval' => true, 'is_critical' => true],

            // =====================================================================
            // Role Management
            // =====================================================================
            ['name' => 'view-roles', 'slug' => 'view_roles', 'description' => 'View role list', 'resource' => 'roles', 'action' => 'view', 'category' => 'Role Management', 'module' => 'roles', 'segregation_group' => 'role_management', 'risk_level' => 1],
            ['name' => 'create-roles', 'slug' => 'create_roles', 'description' => 'Create new roles', 'resource' => 'roles', 'action' => 'create', 'category' => 'Role Management', 'module' => 'roles', 'segregation_group' => 'role_management', 'risk_level' => 3, 'requires_approval' => true, 'is_critical' => true],
            ['name' => 'edit-roles', 'slug' => 'edit_roles', 'description' => 'Edit existing roles', 'resource' => 'roles', 'action' => 'edit', 'category' => 'Role Management', 'module' => 'roles', 'segregation_group' => 'role_management', 'risk_level' => 2],
            ['name' => 'delete-roles', 'slug' => 'delete_roles', 'description' => 'Delete roles', 'resource' => 'roles', 'action' => 'delete', 'category' => 'Role Management', 'module' => 'roles', 'segregation_group' => 'role_management', 'risk_level' => 3, 'requires_approval' => true, 'is_critical' => true],

            // =====================================================================
            // Patient Management
            // =====================================================================
            ['name' => 'view-patients', 'slug' => 'view_patients', 'description' => 'View patient list', 'resource' => 'patients', 'action' => 'view', 'category' => 'Patient Management', 'module' => 'patients', 'segregation_group' => 'patient_care', 'risk_level' => 1],
            ['name' => 'view-all-patients', 'slug' => 'view_all_patients', 'description' => 'View all patients including unassigned', 'resource' => 'patients', 'action' => 'view_all', 'category' => 'Patient Management', 'module' => 'patients', 'segregation_group' => 'patient_care', 'risk_level' => 2],
            ['name' => 'create-patients', 'slug' => 'create_patients', 'description' => 'Create new patients', 'resource' => 'patients', 'action' => 'create', 'category' => 'Patient Management', 'module' => 'patients', 'segregation_group' => 'patient_care', 'risk_level' => 1],
            ['name' => 'edit-patients', 'slug' => 'edit_patients', 'description' => 'Edit existing patients', 'resource' => 'patients', 'action' => 'edit', 'category' => 'Patient Management', 'module' => 'patients', 'segregation_group' => 'patient_care', 'risk_level' => 2],
            ['name' => 'delete-patients', 'slug' => 'delete_patients', 'description' => 'Delete patients', 'resource' => 'patients', 'action' => 'delete', 'category' => 'Patient Management', 'module' => 'patients', 'segregation_group' => 'patient_care', 'risk_level' => 3, 'requires_approval' => true],

            // =====================================================================
            // Doctor Management
            // =====================================================================
            ['name' => 'view-doctors', 'slug' => 'view_doctors', 'description' => 'View doctor list', 'resource' => 'doctors', 'action' => 'view', 'category' => 'Doctor Management', 'module' => 'doctors', 'segregation_group' => 'doctor_management', 'risk_level' => 1],
            ['name' => 'create-doctors', 'slug' => 'create_doctors', 'description' => 'Create new doctors', 'resource' => 'doctors', 'action' => 'create', 'category' => 'Doctor Management', 'module' => 'doctors', 'segregation_group' => 'doctor_management', 'risk_level' => 2],
            ['name' => 'edit-doctors', 'slug' => 'edit_doctors', 'description' => 'Edit existing doctors', 'resource' => 'doctors', 'action' => 'edit', 'category' => 'Doctor Management', 'module' => 'doctors', 'segregation_group' => 'doctor_management', 'risk_level' => 2],
            ['name' => 'delete-doctors', 'slug' => 'delete_doctors', 'description' => 'Delete doctors', 'resource' => 'doctors', 'action' => 'delete', 'category' => 'Doctor Management', 'module' => 'doctors', 'segregation_group' => 'doctor_management', 'risk_level' => 3, 'requires_approval' => true],

            // =====================================================================
            // Appointment Management
            // =====================================================================
            ['name' => 'view-appointments', 'slug' => 'view_appointments', 'description' => 'View appointment list', 'resource' => 'appointments', 'action' => 'view', 'category' => 'Appointment Management', 'module' => 'appointments', 'segregation_group' => 'appointment_management', 'risk_level' => 1],
            ['name' => 'create-appointments', 'slug' => 'create_appointments', 'description' => 'Create new appointments', 'resource' => 'appointments', 'action' => 'create', 'category' => 'Appointment Management', 'module' => 'appointments', 'segregation_group' => 'appointment_management', 'risk_level' => 1],
            ['name' => 'edit-appointments', 'slug' => 'edit_appointments', 'description' => 'Edit existing appointments', 'resource' => 'appointments', 'action' => 'edit', 'category' => 'Appointment Management', 'module' => 'appointments', 'segregation_group' => 'appointment_management', 'risk_level' => 1],
            ['name' => 'delete-appointments', 'slug' => 'delete_appointments', 'description' => 'Delete appointments', 'resource' => 'appointments', 'action' => 'delete', 'category' => 'Appointment Management', 'module' => 'appointments', 'segregation_group' => 'appointment_management', 'risk_level' => 2],

            // =====================================================================
            // Department Management
            // =====================================================================
            ['name' => 'view-departments', 'slug' => 'view_departments', 'description' => 'View department list', 'resource' => 'departments', 'action' => 'view', 'category' => 'Department Management', 'module' => 'departments', 'segregation_group' => 'department_management', 'risk_level' => 1],
            ['name' => 'create-departments', 'slug' => 'create_departments', 'description' => 'Create new departments', 'resource' => 'departments', 'action' => 'create', 'category' => 'Department Management', 'module' => 'departments', 'segregation_group' => 'department_management', 'risk_level' => 2],
            ['name' => 'edit-departments', 'slug' => 'edit_departments', 'description' => 'Edit existing departments', 'resource' => 'departments', 'action' => 'edit', 'category' => 'Department Management', 'module' => 'departments', 'segregation_group' => 'department_management', 'risk_level' => 2],
            ['name' => 'delete-departments', 'slug' => 'delete_departments', 'description' => 'Delete departments', 'resource' => 'departments', 'action' => 'delete', 'category' => 'Department Management', 'module' => 'departments', 'segregation_group' => 'department_management', 'risk_level' => 3, 'requires_approval' => true],

            // =====================================================================
            // Billing Management
            // =====================================================================
            ['name' => 'view-billing', 'slug' => 'view_billing', 'description' => 'View billing records', 'resource' => 'billing', 'action' => 'view', 'category' => 'Billing', 'module' => 'billing', 'segregation_group' => 'billing_operations', 'risk_level' => 1],
            ['name' => 'create-billing', 'slug' => 'create_billing', 'description' => 'Create billing records', 'resource' => 'billing', 'action' => 'create', 'category' => 'Billing', 'module' => 'billing', 'segregation_group' => 'billing_operations', 'risk_level' => 2],
            ['name' => 'edit-billing', 'slug' => 'edit_billing', 'description' => 'Edit billing records', 'resource' => 'billing', 'action' => 'edit', 'category' => 'Billing', 'module' => 'billing', 'segregation_group' => 'billing_operations', 'risk_level' => 2],
            ['name' => 'delete-billing', 'slug' => 'delete_billing', 'description' => 'Delete billing records', 'resource' => 'billing', 'action' => 'delete', 'category' => 'Billing', 'module' => 'billing', 'segregation_group' => 'billing_operations', 'risk_level' => 3, 'requires_approval' => true],
            ['name' => 'void-billing', 'slug' => 'void_billing', 'description' => 'Void billing records', 'resource' => 'billing', 'action' => 'void', 'category' => 'Billing', 'module' => 'billing', 'segregation_group' => 'billing_operations', 'risk_level' => 3, 'requires_approval' => true],
            ['name' => 'manage-billing', 'slug' => 'manage_billing', 'description' => 'Manage billing records (send reminders, etc.)', 'resource' => 'billing', 'action' => 'manage', 'category' => 'Billing', 'module' => 'billing', 'segregation_group' => 'billing_operations', 'risk_level' => 2],
            ['name' => 'view-billing-reports', 'slug' => 'view_billing_reports', 'description' => 'View billing reports', 'resource' => 'billing-reports', 'action' => 'view', 'category' => 'Billing', 'module' => 'billing', 'segregation_group' => 'billing_operations', 'risk_level' => 2],

            // =====================================================================
            // Payment Management
            // =====================================================================
            ['name' => 'view-payments', 'slug' => 'view_payments', 'description' => 'View payment records', 'resource' => 'payments', 'action' => 'view', 'category' => 'Billing', 'module' => 'billing', 'segregation_group' => 'billing_operations', 'risk_level' => 1],
            ['name' => 'record-payments', 'slug' => 'record_payments', 'description' => 'Record payments', 'resource' => 'payments', 'action' => 'create', 'category' => 'Billing', 'module' => 'billing', 'segregation_group' => 'billing_operations', 'risk_level' => 2],
            ['name' => 'process-refunds', 'slug' => 'process_refunds', 'description' => 'Process refunds', 'resource' => 'payments', 'action' => 'refund', 'category' => 'Billing', 'module' => 'billing', 'segregation_group' => 'billing_operations', 'risk_level' => 3, 'requires_approval' => true],

            // =====================================================================
            // Insurance Management
            // =====================================================================
            ['name' => 'view-insurance-claims', 'slug' => 'view_insurance_claims', 'description' => 'View insurance claims', 'resource' => 'insurance-claims', 'action' => 'view', 'category' => 'Insurance', 'module' => 'billing', 'segregation_group' => 'insurance_operations', 'risk_level' => 1],
            ['name' => 'create-insurance-claims', 'slug' => 'create_insurance_claims', 'description' => 'Create insurance claims', 'resource' => 'insurance-claims', 'action' => 'create', 'category' => 'Insurance', 'module' => 'billing', 'segregation_group' => 'insurance_operations', 'risk_level' => 2],
            ['name' => 'edit-insurance-claims', 'slug' => 'edit_insurance_claims', 'description' => 'Edit insurance claims', 'resource' => 'insurance-claims', 'action' => 'edit', 'category' => 'Insurance', 'module' => 'billing', 'segregation_group' => 'insurance_operations', 'risk_level' => 2],
            ['name' => 'delete-insurance-claims', 'slug' => 'delete_insurance_claims', 'description' => 'Delete insurance claims', 'resource' => 'insurance-claims', 'action' => 'delete', 'category' => 'Insurance', 'module' => 'billing', 'segregation_group' => 'insurance_operations', 'risk_level' => 3, 'requires_approval' => true],
            ['name' => 'submit-insurance-claims', 'slug' => 'submit_insurance_claims', 'description' => 'Submit insurance claims', 'resource' => 'insurance-claims', 'action' => 'submit', 'category' => 'Insurance', 'module' => 'billing', 'segregation_group' => 'insurance_operations', 'risk_level' => 2],
            ['name' => 'process-insurance-claims', 'slug' => 'process_insurance_claims', 'description' => 'Process insurance claims', 'resource' => 'insurance-claims', 'action' => 'process', 'category' => 'Insurance', 'module' => 'billing', 'segregation_group' => 'insurance_operations', 'risk_level' => 2],
            ['name' => 'view-insurance-providers', 'slug' => 'view_insurance_providers', 'description' => 'View insurance providers', 'resource' => 'insurance-providers', 'action' => 'view', 'category' => 'Insurance', 'module' => 'billing', 'segregation_group' => 'insurance_operations', 'risk_level' => 1],
            ['name' => 'create-insurance-providers', 'slug' => 'create_insurance_providers', 'description' => 'Create insurance providers', 'resource' => 'insurance-providers', 'action' => 'create', 'category' => 'Insurance', 'module' => 'billing', 'segregation_group' => 'insurance_operations', 'risk_level' => 2],
            ['name' => 'edit-insurance-providers', 'slug' => 'edit_insurance_providers', 'description' => 'Edit insurance providers', 'resource' => 'insurance-providers', 'action' => 'edit', 'category' => 'Insurance', 'module' => 'billing', 'segregation_group' => 'insurance_operations', 'risk_level' => 2],
            ['name' => 'delete-insurance-providers', 'slug' => 'delete_insurance_providers', 'description' => 'Delete insurance providers', 'resource' => 'insurance-providers', 'action' => 'delete', 'category' => 'Insurance', 'module' => 'billing', 'segregation_group' => 'insurance_operations', 'risk_level' => 3, 'requires_approval' => true],

            // =====================================================================
            // Wallet & Revenue Tracking
            // =====================================================================
            ['name' => 'wallet.view', 'slug' => 'wallet_view', 'description' => 'View wallet and revenue tracking', 'resource' => 'wallet', 'action' => 'view', 'category' => 'Finance', 'module' => 'wallet', 'segregation_group' => 'finance', 'risk_level' => 2],

            // =====================================================================
            // Pharmacy Management
            // =====================================================================
            ['name' => 'view-pharmacy', 'slug' => 'view_pharmacy', 'description' => 'View pharmacy section', 'resource' => 'pharmacy', 'action' => 'view', 'category' => 'Pharmacy Management', 'module' => 'pharmacy', 'segregation_group' => 'pharmacy_operations', 'risk_level' => 1],
            ['name' => 'manage-medicines', 'slug' => 'manage_medicines', 'description' => 'Manage medicine inventory', 'resource' => 'medicines', 'action' => 'manage', 'category' => 'Pharmacy Management', 'module' => 'pharmacy', 'segregation_group' => 'pharmacy_operations', 'risk_level' => 2],
            ['name' => 'create-medicines', 'slug' => 'create_medicines', 'description' => 'Add new medicines', 'resource' => 'medicines', 'action' => 'create', 'category' => 'Pharmacy Management', 'module' => 'pharmacy', 'segregation_group' => 'pharmacy_operations', 'risk_level' => 2],
            ['name' => 'edit-medicines', 'slug' => 'edit_medicines', 'description' => 'Edit existing medicines', 'resource' => 'medicines', 'action' => 'edit', 'category' => 'Pharmacy Management', 'module' => 'pharmacy', 'segregation_group' => 'pharmacy_operations', 'risk_level' => 2],
            ['name' => 'delete-medicines', 'slug' => 'delete_medicines', 'description' => 'Delete medicines', 'resource' => 'medicines', 'action' => 'delete', 'category' => 'Pharmacy Management', 'module' => 'pharmacy', 'segregation_group' => 'pharmacy_operations', 'risk_level' => 3, 'requires_approval' => true],
            ['name' => 'process-prescriptions', 'slug' => 'process_prescriptions', 'description' => 'Process prescriptions', 'resource' => 'prescriptions', 'action' => 'process', 'category' => 'Pharmacy Management', 'module' => 'pharmacy', 'segregation_group' => 'pharmacy_operations', 'risk_level' => 2],

            // Pharmacy Sales
            ['name' => 'view-sales', 'slug' => 'view_sales', 'description' => 'View pharmacy sales', 'resource' => 'sales', 'action' => 'view', 'category' => 'Pharmacy Management', 'module' => 'pharmacy', 'segregation_group' => 'pharmacy_operations', 'risk_level' => 1],
            ['name' => 'create-sales', 'slug' => 'create_sales', 'description' => 'Create pharmacy sales', 'resource' => 'sales', 'action' => 'create', 'category' => 'Pharmacy Management', 'module' => 'pharmacy', 'segregation_group' => 'pharmacy_operations', 'risk_level' => 2],
            ['name' => 'edit-sales', 'slug' => 'edit_sales', 'description' => 'Edit pharmacy sales', 'resource' => 'sales', 'action' => 'edit', 'category' => 'Pharmacy Management', 'module' => 'pharmacy', 'segregation_group' => 'pharmacy_operations', 'risk_level' => 2],
            ['name' => 'delete-sales', 'slug' => 'delete_sales', 'description' => 'Delete pharmacy sales', 'resource' => 'sales', 'action' => 'delete', 'category' => 'Pharmacy Management', 'module' => 'pharmacy', 'segregation_group' => 'pharmacy_operations', 'risk_level' => 3, 'requires_approval' => true],

            // Pharmacy Alerts
            ['name' => 'view-medicine-alerts', 'slug' => 'view_medicine_alerts', 'description' => 'View medicine alerts', 'resource' => 'medicine-alerts', 'action' => 'view', 'category' => 'Pharmacy Management', 'module' => 'pharmacy', 'segregation_group' => 'pharmacy_operations', 'risk_level' => 1],
            ['name' => 'view-pending-medicine-alerts', 'slug' => 'view_pending_medicine_alerts', 'description' => 'View pending medicine alerts', 'resource' => 'medicine-alerts', 'action' => 'view_pending', 'category' => 'Pharmacy Management', 'module' => 'pharmacy', 'segregation_group' => 'pharmacy_operations', 'risk_level' => 1],
            ['name' => 'view-resolved-medicine-alerts', 'slug' => 'view_resolved_medicine_alerts', 'description' => 'View resolved medicine alerts', 'resource' => 'medicine-alerts', 'action' => 'view_resolved', 'category' => 'Pharmacy Management', 'module' => 'pharmacy', 'segregation_group' => 'pharmacy_operations', 'risk_level' => 1],
            ['name' => 'update-medicine-alerts', 'slug' => 'update_medicine_alerts', 'description' => 'Update medicine alert status', 'resource' => 'medicine-alerts', 'action' => 'update', 'category' => 'Pharmacy Management', 'module' => 'pharmacy', 'segregation_group' => 'pharmacy_operations', 'risk_level' => 2],
            ['name' => 'trigger-medicine-alert-check', 'slug' => 'trigger_medicine_alert_check', 'description' => 'Trigger medicine alert check', 'resource' => 'medicine-alerts', 'action' => 'trigger', 'category' => 'Pharmacy Management', 'module' => 'pharmacy', 'segregation_group' => 'pharmacy_operations', 'risk_level' => 2],
            ['name' => 'delete-medicine', 'slug' => 'delete_medicine', 'description' => 'Delete a single medicine', 'resource' => 'medicines', 'action' => 'delete', 'category' => 'Pharmacy Management', 'module' => 'pharmacy', 'segregation_group' => 'pharmacy_operations', 'risk_level' => 3, 'requires_approval' => true],

            // =====================================================================
            // Laboratory Management
            // =====================================================================
            ['name' => 'view-laboratory', 'slug' => 'view_laboratory', 'description' => 'View laboratory section', 'resource' => 'laboratory', 'action' => 'view', 'category' => 'Laboratory Management', 'module' => 'laboratory', 'segregation_group' => 'laboratory_operations', 'risk_level' => 1],
            ['name' => 'manage-lab-tests', 'slug' => 'manage_lab_tests', 'description' => 'Manage lab tests', 'resource' => 'lab-tests', 'action' => 'manage', 'category' => 'Laboratory Management', 'module' => 'laboratory', 'segregation_group' => 'laboratory_operations', 'risk_level' => 2],
            ['name' => 'create-lab-tests', 'slug' => 'create_lab_tests', 'description' => 'Create new lab tests', 'resource' => 'lab-tests', 'action' => 'create', 'category' => 'Laboratory Management', 'module' => 'laboratory', 'segregation_group' => 'laboratory_operations', 'risk_level' => 2],
            ['name' => 'edit-lab-tests', 'slug' => 'edit_lab_tests', 'description' => 'Edit existing lab tests', 'resource' => 'lab-tests', 'action' => 'edit', 'category' => 'Laboratory Management', 'module' => 'laboratory', 'segregation_group' => 'laboratory_operations', 'risk_level' => 2],
            ['name' => 'delete-lab-tests', 'slug' => 'delete_lab_tests', 'description' => 'Delete lab tests', 'resource' => 'lab-tests', 'action' => 'delete', 'category' => 'Laboratory Management', 'module' => 'laboratory', 'segregation_group' => 'laboratory_operations', 'risk_level' => 3, 'requires_approval' => true],
            ['name' => 'process-test-results', 'slug' => 'process_test_results', 'description' => 'Process test results', 'resource' => 'lab-test-results', 'action' => 'process', 'category' => 'Laboratory Management', 'module' => 'laboratory', 'segregation_group' => 'laboratory_operations', 'risk_level' => 2],

            // Lab Test Requests
            ['name' => 'view-lab-test-requests', 'slug' => 'view_lab_test_requests', 'description' => 'View lab test requests', 'resource' => 'lab-test-requests', 'action' => 'view', 'category' => 'Laboratory Management', 'module' => 'laboratory', 'segregation_group' => 'laboratory_operations', 'risk_level' => 1],
            ['name' => 'create-lab-test-requests', 'slug' => 'create_lab_test_requests', 'description' => 'Create lab test requests', 'resource' => 'lab-test-requests', 'action' => 'create', 'category' => 'Laboratory Management', 'module' => 'laboratory', 'segregation_group' => 'laboratory_operations', 'risk_level' => 1],
            ['name' => 'edit-lab-test-requests', 'slug' => 'edit_lab_test_requests', 'description' => 'Edit lab test requests', 'resource' => 'lab-test-requests', 'action' => 'edit', 'category' => 'Laboratory Management', 'module' => 'laboratory', 'segregation_group' => 'laboratory_operations', 'risk_level' => 2],
            ['name' => 'delete-lab-test-requests', 'slug' => 'delete_lab_test_requests', 'description' => 'Delete lab test requests', 'resource' => 'lab-test-requests', 'action' => 'delete', 'category' => 'Laboratory Management', 'module' => 'laboratory', 'segregation_group' => 'laboratory_operations', 'risk_level' => 2],
            ['name' => 'process-lab-test-requests', 'slug' => 'process_lab_test_requests', 'description' => 'Process lab test requests (change status)', 'resource' => 'lab-test-requests', 'action' => 'process', 'category' => 'Laboratory Management', 'module' => 'laboratory', 'segregation_group' => 'laboratory_operations', 'risk_level' => 2],

            // Lab Test Results
            ['name' => 'view-lab-test-results', 'slug' => 'view_lab_test_results', 'description' => 'View lab test results', 'resource' => 'lab-test-results', 'action' => 'view', 'category' => 'Laboratory Management', 'module' => 'laboratory', 'segregation_group' => 'laboratory_operations', 'risk_level' => 1],
            ['name' => 'create-lab-test-results', 'slug' => 'create_lab_test_results', 'description' => 'Create lab test results', 'resource' => 'lab-test-results', 'action' => 'create', 'category' => 'Laboratory Management', 'module' => 'laboratory', 'segregation_group' => 'laboratory_operations', 'risk_level' => 2],
            ['name' => 'edit-lab-test-results', 'slug' => 'edit_lab_test_results', 'description' => 'Edit lab test results', 'resource' => 'lab-test-results', 'action' => 'edit', 'category' => 'Laboratory Management', 'module' => 'laboratory', 'segregation_group' => 'laboratory_operations', 'risk_level' => 2],
            ['name' => 'delete-lab-test-results', 'slug' => 'delete_lab_test_results', 'description' => 'Delete lab test results', 'resource' => 'lab-test-results', 'action' => 'delete', 'category' => 'Laboratory Management', 'module' => 'laboratory', 'segregation_group' => 'laboratory_operations', 'risk_level' => 3, 'requires_approval' => true],
            ['name' => 'verify-lab-test-results', 'slug' => 'verify_lab_test_results', 'description' => 'Verify lab test results', 'resource' => 'lab-test-results', 'action' => 'verify', 'category' => 'Laboratory Management', 'module' => 'laboratory', 'segregation_group' => 'laboratory_operations', 'risk_level' => 2],

            // Laboratory Quality & Reports (dot-notation used in routes)
            ['name' => 'laboratory.quality.view', 'slug' => 'laboratory_quality_view', 'description' => 'View laboratory quality control', 'resource' => 'laboratory-quality', 'action' => 'view', 'category' => 'Laboratory Management', 'module' => 'laboratory', 'segregation_group' => 'laboratory_operations', 'risk_level' => 1],
            ['name' => 'laboratory.reports.view', 'slug' => 'laboratory_reports_view', 'description' => 'View laboratory reports', 'resource' => 'laboratory-reports', 'action' => 'view', 'category' => 'Laboratory Management', 'module' => 'laboratory', 'segregation_group' => 'laboratory_operations', 'risk_level' => 1],

            // =====================================================================
            // Medical Records
            // =====================================================================
            ['name' => 'view-medical-records', 'slug' => 'view_medical_records', 'description' => 'View medical records', 'resource' => 'medical-records', 'action' => 'view', 'category' => 'Medical Records', 'module' => 'medical', 'segregation_group' => 'medical_records', 'risk_level' => 2],
            ['name' => 'create-medical-records', 'slug' => 'create_medical_records', 'description' => 'Create medical records', 'resource' => 'medical-records', 'action' => 'create', 'category' => 'Medical Records', 'module' => 'medical', 'segregation_group' => 'medical_records', 'risk_level' => 2],
            ['name' => 'edit-medical-records', 'slug' => 'edit_medical_records', 'description' => 'Edit medical records', 'resource' => 'medical-records', 'action' => 'edit', 'category' => 'Medical Records', 'module' => 'medical', 'segregation_group' => 'medical_records', 'risk_level' => 2],

            // =====================================================================
            // Clinical Assessments
            // =====================================================================
            ['name' => 'view-clinical-assessments', 'slug' => 'view_clinical_assessments', 'description' => 'View clinical assessments', 'resource' => 'clinical-assessments', 'action' => 'view', 'category' => 'Clinical Assessments', 'module' => 'medical', 'segregation_group' => 'medical_records', 'risk_level' => 2],
            ['name' => 'create-clinical-assessments', 'slug' => 'create_clinical_assessments', 'description' => 'Create clinical assessments', 'resource' => 'clinical-assessments', 'action' => 'create', 'category' => 'Clinical Assessments', 'module' => 'medical', 'segregation_group' => 'medical_records', 'risk_level' => 2],
            ['name' => 'edit-clinical-assessments', 'slug' => 'edit_clinical_assessments', 'description' => 'Edit clinical assessments', 'resource' => 'clinical-assessments', 'action' => 'edit', 'category' => 'Clinical Assessments', 'module' => 'medical', 'segregation_group' => 'medical_records', 'risk_level' => 2],

            // =====================================================================
            // Reports
            // =====================================================================
            ['name' => 'view-reports', 'slug' => 'view_reports', 'description' => 'View reports', 'resource' => 'reports', 'action' => 'view', 'category' => 'Reports', 'module' => 'reports', 'segregation_group' => 'reporting', 'risk_level' => 1],

            // =====================================================================
            // Settings
            // =====================================================================
            ['name' => 'view-settings', 'slug' => 'view_settings', 'description' => 'View and manage settings', 'resource' => 'settings', 'action' => 'view', 'category' => 'Settings', 'module' => 'settings', 'segregation_group' => 'system_config', 'risk_level' => 1],

            // =====================================================================
            // RBAC Management
            // =====================================================================
            ['name' => 'view-rbac-dashboard', 'slug' => 'view_rbac_dashboard', 'description' => 'View RBAC dashboard', 'resource' => 'rbac', 'action' => 'view', 'category' => 'RBAC Management', 'module' => 'rbac', 'segregation_group' => 'rbac_management', 'risk_level' => 1],
            ['name' => 'manage-role-permissions', 'slug' => 'manage_role_permissions', 'description' => 'Manage role permissions', 'resource' => 'role-permissions', 'action' => 'manage', 'category' => 'RBAC Management', 'module' => 'rbac', 'segregation_group' => 'rbac_management', 'risk_level' => 3, 'requires_approval' => true, 'is_critical' => true],
            ['name' => 'manage-user-roles', 'slug' => 'manage_user_roles', 'description' => 'Assign and manage user roles', 'resource' => 'user-roles', 'action' => 'manage', 'category' => 'RBAC Management', 'module' => 'rbac', 'segregation_group' => 'rbac_management', 'risk_level' => 3, 'requires_approval' => true, 'is_critical' => true],
            ['name' => 'view-permission-matrix', 'slug' => 'view_permission_matrix', 'description' => 'View permission matrix', 'resource' => 'permissions', 'action' => 'view', 'category' => 'RBAC Management', 'module' => 'rbac', 'segregation_group' => 'rbac_management', 'risk_level' => 1],
            ['name' => 'view-activity-logs', 'slug' => 'view_activity_logs', 'description' => 'View audit/activity logs', 'resource' => 'audit-logs', 'action' => 'view', 'category' => 'RBAC Management', 'module' => 'rbac', 'segregation_group' => 'rbac_management', 'risk_level' => 1],
            ['name' => 'view-admin-activities', 'slug' => 'view_admin_activities', 'description' => 'View admin activity feed', 'resource' => 'admin-activities', 'action' => 'view', 'category' => 'RBAC Management', 'module' => 'rbac', 'segregation_group' => 'rbac_management', 'risk_level' => 1],
            ['name' => 'export-rbac-configuration', 'slug' => 'export_rbac_configuration', 'description' => 'Export RBAC configuration', 'resource' => 'rbac-configuration', 'action' => 'export', 'category' => 'RBAC Management', 'module' => 'rbac', 'segregation_group' => 'rbac_management', 'risk_level' => 2],
            ['name' => 'import-rbac-configuration', 'slug' => 'import_rbac_configuration', 'description' => 'Import RBAC configuration', 'resource' => 'rbac-configuration', 'action' => 'import', 'category' => 'RBAC Management', 'module' => 'rbac', 'segregation_group' => 'rbac_management', 'risk_level' => 3, 'requires_approval' => true, 'is_critical' => true],
            ['name' => 'manage-permissions', 'slug' => 'manage_permissions', 'description' => 'Full permissions management', 'resource' => 'permissions', 'action' => 'manage', 'category' => 'RBAC Management', 'module' => 'rbac', 'segregation_group' => 'rbac_management', 'risk_level' => 3, 'requires_approval' => true, 'is_critical' => true],
        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate(
                ['name' => $permission['name']],
                $permission
            );
        }
    }

    /**
     * Assign permissions to roles.
     * Comprehensive mapping covering all modules in the application.
     */
    protected function assignRolePermissions(): void
    {
        $rolePermissions = [
            'super-admin' => [
                // Dashboard
                'view-dashboard',
                // User Management
                'view-users', 'create-users', 'edit-users', 'delete-users', 'manage-users',
                // Role Management
                'view-roles', 'create-roles', 'edit-roles', 'delete-roles',
                // Patient Management
                'view-patients', 'view-all-patients', 'create-patients', 'edit-patients', 'delete-patients',
                // Doctor Management
                'view-doctors', 'create-doctors', 'edit-doctors', 'delete-doctors',
                // Appointment Management
                'view-appointments', 'create-appointments', 'edit-appointments', 'delete-appointments',
                // Department Management
                'view-departments', 'create-departments', 'edit-departments', 'delete-departments',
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
                'view-pharmacy', 'manage-medicines', 'create-medicines', 'edit-medicines', 'delete-medicines', 'process-prescriptions',
                'view-sales', 'create-sales', 'edit-sales', 'delete-sales',
                'view-medicine-alerts', 'view-pending-medicine-alerts', 'view-resolved-medicine-alerts',
                'update-medicine-alerts', 'trigger-medicine-alert-check', 'delete-medicine',
                // Laboratory
                'view-laboratory', 'manage-lab-tests', 'create-lab-tests', 'edit-lab-tests', 'delete-lab-tests', 'process-test-results',
                'view-lab-test-requests', 'create-lab-test-requests', 'edit-lab-test-requests', 'delete-lab-test-requests', 'process-lab-test-requests',
                'view-lab-test-results', 'create-lab-test-results', 'edit-lab-test-results', 'delete-lab-test-results', 'verify-lab-test-results',
                'laboratory.quality.view', 'laboratory.reports.view',
                // Medical Records
                'view-medical-records', 'create-medical-records', 'edit-medical-records',
                // Clinical Assessments
                'view-clinical-assessments', 'create-clinical-assessments', 'edit-clinical-assessments',
                // Reports
                'view-reports',
                // Settings
                'view-settings',
                // RBAC
                'view-rbac-dashboard', 'manage-role-permissions', 'manage-user-roles',
                'view-permission-matrix', 'view-activity-logs', 'view-admin-activities',
                'export-rbac-configuration', 'import-rbac-configuration', 'manage-permissions',
            ],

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
                // Reports & Settings
                'view-reports', 'view-settings',
                // RBAC
                'view-rbac-dashboard', 'view-permission-matrix', 'view-activity-logs', 'view-admin-activities',
            ],

            'pharmacy-admin' => [
                // Dashboard
                'view-dashboard',
                // Limited patient view
                'view-patients',
                // Pharmacy (full access)
                'view-pharmacy', 'manage-medicines', 'create-medicines', 'edit-medicines', 'delete-medicines', 'process-prescriptions',
                'view-sales', 'create-sales', 'edit-sales', 'delete-sales',
                'view-medicine-alerts', 'view-pending-medicine-alerts', 'view-resolved-medicine-alerts',
                'update-medicine-alerts', 'trigger-medicine-alert-check', 'delete-medicine',
                // Reports
                'view-reports',
                // Settings
                'view-settings',
            ],

            'laboratory-admin' => [
                // Dashboard
                'view-dashboard',
                // Limited patient view
                'view-patients',
                // Laboratory (full access)
                'view-laboratory', 'manage-lab-tests', 'create-lab-tests', 'edit-lab-tests', 'delete-lab-tests', 'process-test-results',
                'view-lab-test-requests', 'create-lab-test-requests', 'edit-lab-test-requests', 'delete-lab-test-requests', 'process-lab-test-requests',
                'view-lab-test-results', 'create-lab-test-results', 'edit-lab-test-results', 'delete-lab-test-results', 'verify-lab-test-results',
                'laboratory.quality.view', 'laboratory.reports.view',
                // Reports
                'view-reports',
                // Settings
                'view-settings',
            ],

            'reception' => [
                // Dashboard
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
                // Reports
                'view-reports',
                // Settings
                'view-settings',
            ],
        ];

        foreach ($rolePermissions as $roleSlug => $permissionNames) {
            $role = Role::where('slug', $roleSlug)->first();
            if ($role) {
                $permissions = Permission::whereIn('name', $permissionNames)->get();
                $role->permissions()->sync($permissions->pluck('id')->toArray());
            }
        }
    }

    /**
     * Setup role hierarchy relationships.
     */
    protected function setupRoleHierarchy(): void
    {
        $hierarchy = [
            'sub-super-admin' => 'super-admin',
            'pharmacy-admin' => 'sub-super-admin',
            'laboratory-admin' => 'sub-super-admin',
            'reception' => 'sub-super-admin',
        ];

        foreach ($hierarchy as $subordinateSlug => $supervisorSlug) {
            $subordinate = Role::where('slug', $subordinateSlug)->first();
            $supervisor = Role::where('slug', $supervisorSlug)->first();
            
            if ($subordinate && $supervisor) {
                $subordinate->update(['parent_role_id' => $supervisor->id]);
            }
        }
    }
}
