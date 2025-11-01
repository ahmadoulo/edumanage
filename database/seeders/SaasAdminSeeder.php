<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class SaasAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Clearing all data except permissions and roles...');
        
        // Disable foreign key checks to allow truncating tables with relationships
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        
        // Tables to truncate (in order to avoid foreign key constraint issues)
        $tables = [
            'student_transfers',
            'bulletin_details',
            'bulletins',
            'recommendations',
            'event_payments',
            'event_registrations',
            'events',
            'grades',
            'absences',
            'subject_teacher',
            'class_teacher',
            'guardian_student',
            'student_transport',
            'payments',
            'students',
            'guardians',
            'teachers',
            'subjects',
            'timetables',
            'school_classes',
            'educational_levels',
            'transports',
            'accountants',
            'employee_documents',
            'subscriptions',
            'school_years',
        ];
        
        // Truncate all tables
        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                DB::table($table)->truncate();
                $this->command->info("Truncated table: {$table}");
            }
        }
        
        // Clear all users except those with saas_owner role
        $saasOwnerIds = DB::table('model_has_roles')
            ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
            ->where('roles.name', 'saas_owner')
            ->pluck('model_has_roles.model_id');
            
        // Delete all users except saas owners
        DB::table('users')
            ->whereNotIn('id', $saasOwnerIds)
            ->delete();
            
        $this->command->info('Deleted all users except SaaS owners');
        
        // Clear all schools
        DB::table('schools')->truncate();
        $this->command->info('Truncated schools table');
        
        // Re-enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
        
        // Create permissions if they don't exist
        $this->createPermissions();
        
        // Create SaaS admin if it doesn't exist
        $this->createSaasAdmin();
        
        $this->command->info('Database reset complete. Only SaaS admin remains.');
    }
    
    /**
     * Create necessary permissions and roles
     */
    private function createPermissions(): void
    {
        // Create permissions
        $permissions = [
            'manage_users',
            'manage_classes',
            'manage_subjects',
            'manage_teachers',
            'manage_students',
            'manage_guardians',
            'manage_timetables',
            'manage_transports',
            'manage_grades',
            'manage_payments',
            'manage_documents',
        ];

        // SaaS specific permissions
        $saasPermissions = [
            'manage_schools',
            'manage_subscriptions',
            'view_all_schools',
            'create_school',
            'edit_school',
            'delete_school',
            'suspend_school',
            'activate_school',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        foreach ($saasPermissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Create roles
        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin->syncPermissions($permissions);

        $teacher = Role::firstOrCreate(['name' => 'teacher', 'guard_name' => 'web']);
        $teacher->syncPermissions(['manage_timetables', 'manage_grades']);

        $accountant = Role::firstOrCreate(['name' => 'accountant', 'guard_name' => 'web']);
        $accountant->syncPermissions(['manage_payments']);

        $student = Role::firstOrCreate(['name' => 'student', 'guard_name' => 'web']);

        $guardian = Role::firstOrCreate(['name' => 'guardian', 'guard_name' => 'web']);

        // Create SaaS owner role with all permissions
        $saasOwner = Role::firstOrCreate(['name' => 'saas_owner', 'guard_name' => 'web']);
        $saasOwner->syncPermissions(array_merge($permissions, $saasPermissions));
    }
    
    /**
     * Create SaaS admin user
     */
    private function createSaasAdmin(): void
    {
        // Create SaaS admin user if it doesn't exist
        $saasAdmin = User::firstOrCreate(
            ['email' => 'saas@admin.com'],
            [
                'name' => 'SaaS Administrator',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );
        
        // Assign saas_owner role
        $saasAdmin->assignRole('saas_owner');
        
        $this->command->info('SaaS admin created: saas@admin.com / password123');
    }
}
