<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use App\Models\Teacher;
use App\Models\Guardian;
use App\Models\Student;
use App\Models\School;
use App\Models\SchoolYear;
use App\Models\SchoolClass;
use App\Models\EducationalLevel;
use App\Models\Subject;
use Carbon\Carbon;


class RoleSeeder extends Seeder
{
    public function run(): void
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

        // Create roles and assign permissions
        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin->syncPermissions($permissions);

        $teacher = Role::firstOrCreate(['name' => 'teacher', 'guard_name' => 'web']);
        $teacher->syncPermissions(['manage_timetables', 'manage_grades']);

        $accountant = Role::firstOrCreate(['name' => 'accountant', 'guard_name' => 'web']);
        $accountant->syncPermissions(['manage_payments']);

        $conducteur = Role::firstOrCreate(['name' => 'conducteur', 'guard_name' => 'web']);
        $conducteur->syncPermissions(['manage_transports']);

        $student = Role::firstOrCreate(['name' => 'student', 'guard_name' => 'web']);

        $guardian = Role::firstOrCreate(['name' => 'guardian', 'guard_name' => 'web']);
        // You can give guardians read-only permissions if needed:
        $guardian->syncPermissions([]);

        // Create SaaS owner role with all permissions
        $saasOwner = Role::firstOrCreate(['name' => 'saas_owner', 'guard_name' => 'web']);
        $saasOwner->syncPermissions(array_merge($permissions, $saasPermissions));

        // Create test users
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin User', 'password' => bcrypt('password123')]
        );
        $adminUser->assignRole('admin');

        $teacherUser = User::firstOrCreate(
            ['email' => 'teacher@example.com'],
            ['name' => 'Test Teacher', 'password' => bcrypt('password123')]
        );
        $teacherUser->assignRole('teacher');

        if (!$teacherUser->teacher) {
            Teacher::create([
                'user_id' => $teacherUser->id,
                'first_name' => 'Test',
                'last_name' => 'Teacher',
                'email' => $teacherUser->email,
            ]);
        }

        $accountantUser = User::firstOrCreate(
            ['email' => 'accountant@example.com'],
            ['name' => 'Test Accountant', 'password' => bcrypt('password123')]
        );
        $accountantUser->assignRole('accountant');

        $guardianUser = User::firstOrCreate(
            ['email' => 'guardian@example.com'],
            ['name' => 'Test Guardian', 'password' => bcrypt('password123')]
        );
        $guardianUser->assignRole('guardian');

        if (!$guardianUser->guardian) {
            Guardian::create([
                'user_id' => $guardianUser->id,
                'first_name' => 'Test',
                'last_name' => 'Guardian',
                'phone' => '0612345678',
                'address' => '123 Rue Example',
                'city' => 'Casablanca',
            ]);
        }

        // Create SaaS owner user
        $saasOwnerUser = User::firstOrCreate(
            ['email' => 'saas_admin@example.com'],
            ['name' => 'SaaS Admin', 'password' => bcrypt('password123')]
        );
        $saasOwnerUser->assignRole('saas_owner');

        // Create test school owner
        $schoolOwnerUser = User::firstOrCreate(
            ['email' => 'ecole_test@example.com'],
            ['name' => 'Propriétaire École Test', 'password' => bcrypt('password123')]
        );
        $schoolOwnerUser->assignRole('admin');

        // Create test student
        $studentUser = User::firstOrCreate(
            ['email' => 'student@example.com'],
            ['name' => 'Test Student', 'password' => bcrypt('password123')]
        );
        $studentUser->assignRole('student');

        // Create test schools
        $school1 = School::firstOrCreate(
            ['name' => 'École Primaire Test'],
            [
                'address' => '123 Rue de l\'École',
                'city' => 'Casablanca',
                'postal_code' => '20000',
                'country' => 'Maroc',
                'phone' => '0522123456',
                'email' => 'contact@ecole-test.ma',
                'website' => 'www.ecole-test.ma',
                'status' => 'active',
                'subscription_status' => 'active',
                'owner_id' => $schoolOwnerUser->id
            ]
        );

        $school2 = School::firstOrCreate(
            ['name' => 'Collège Test'],
            [
                'address' => '456 Avenue de l\'Éducation',
                'city' => 'Rabat',
                'postal_code' => '10000',
                'country' => 'Maroc',
                'phone' => '0537123456',
                'email' => 'contact@college-test.ma',
                'website' => 'www.college-test.ma',
                'status' => 'active',
                'subscription_status' => 'active',
                'owner_id' => $saasOwnerUser->id
            ]
        );

        // Update users with school_id
        $adminUser->update(['school_id' => $school1->id]);
        $teacherUser->update(['school_id' => $school1->id]);
        $accountantUser->update(['school_id' => $school1->id]);
        $guardianUser->update(['school_id' => $school1->id]);
        $studentUser->update(['school_id' => $school1->id]);
        $schoolOwnerUser->update(['school_id' => $school1->id]);

        // Create educational levels
        $primaryLevel = EducationalLevel::firstOrCreate(
            ['name' => 'Primaire', 'school_id' => $school1->id],
            ['description' => 'Niveau primaire', 'order' => 1]
        );

        $middleLevel = EducationalLevel::firstOrCreate(
            ['name' => 'Collège', 'school_id' => $school2->id],
            ['description' => 'Niveau collège', 'order' => 2]
        );

        // Create school years
        $currentYear = SchoolYear::firstOrCreate(
            ['name' => '2023-2024', 'school_id' => $school1->id],
            [
                'start_date' => '2023-09-01',
                'end_date' => '2024-06-30',
                'description' => 'Année scolaire actuelle',
                'is_active' => true
            ]
        );

        $nextYear = SchoolYear::firstOrCreate(
            ['name' => '2024-2025', 'school_id' => $school1->id],
            [
                'start_date' => '2024-09-01',
                'end_date' => '2025-06-30',
                'description' => 'Année scolaire prochaine',
                'is_active' => false
            ]
        );

        // Create school classes
        $class1 = SchoolClass::firstOrCreate(
            ['name' => 'CP-A', 'school_id' => $school1->id],
            [
                'educational_level_id' => $primaryLevel->id,
                'school_year_id' => $currentYear->id,
                'capacity' => 30,
                'description' => 'Classe de CP section A'
            ]
        );

        $class2 = SchoolClass::firstOrCreate(
            ['name' => 'CP-B', 'school_id' => $school1->id],
            [
                'educational_level_id' => $primaryLevel->id,
                'school_year_id' => $currentYear->id,
                'capacity' => 30,
                'description' => 'Classe de CP section B'
            ]
        );

        // Create subjects
        $subject1 = Subject::firstOrCreate(
            ['name' => 'Mathématiques', 'class_id' => $class1->id, 'school_id' => $school1->id],
            [
                'description' => 'Cours de mathématiques',
                'coefficient' => 3,
                'school_year_id' => $currentYear->id
            ]
        );

        $subject2 = Subject::firstOrCreate(
            ['name' => 'Français', 'class_id' => $class1->id, 'school_id' => $school1->id],
            [
                'description' => 'Cours de français',
                'coefficient' => 3,
                'school_year_id' => $currentYear->id
            ]
        );

        // Update teacher with subjects
        if ($teacherUser->teacher) {
            $teacherUser->teacher->update(['school_id' => $school1->id]);
            $teacherUser->teacher->subjects()->sync([$subject1->id, $subject2->id]);
        }

        // Create student
        if (!Student::where('user_id', $studentUser->id)->exists()) {
            $student = Student::create([
                'user_id' => $studentUser->id,
                'school_id' => $school1->id,
                'first_name' => 'Test',
                'last_name' => 'Student',
                'birth_date' => '2015-01-15',
                'gender' => 'male',
                'class_id' => $class1->id
            ]);

            // Link student to guardian
            if ($guardianUser->guardian) {
                $guardianUser->guardian->update(['school_id' => $school1->id]);
                $guardianUser->guardian->students()->attach($student->id);
            }
        }
    }
}
