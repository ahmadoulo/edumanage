<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\School;
use App\Models\User;
use App\Models\Student;
use App\Models\SchoolYear;
use App\Models\SchoolClass;
use App\Models\EducationalLevel;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class TestDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer des écoles de test si elles n'existent pas déjà
        if (School::count() < 2) {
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
                ]
            );

            $school2 = School::firstOrCreate(
                ['name' => 'Collège Secondaire Test'],
                [
                    'address' => '456 Avenue de l\'Éducation',
                    'city' => 'Rabat',
                    'postal_code' => '10000',
                    'country' => 'Maroc',
                    'phone' => '0537654321',
                    'email' => 'contact@college-test.ma',
                    'website' => 'www.college-test.ma',
                    'status' => 'active',
                    'subscription_status' => 'active',
                ]
            );
        } else {
            $school1 = School::first();
            $school2 = School::skip(1)->first();
        }

        // Créer des rôles s'ils n'existent pas déjà
        if (!Role::where('name', 'admin')->exists()) {
            Role::create(['name' => 'admin']);
        }
        if (!Role::where('name', 'teacher')->exists()) {
            Role::create(['name' => 'teacher']);
        }
        if (!Role::where('name', 'student')->exists()) {
            Role::create(['name' => 'student']);
        }
        if (!Role::where('name', 'guardian')->exists()) {
            Role::create(['name' => 'guardian']);
        }

        // Créer un administrateur pour chaque école
        $admin1 = User::firstOrCreate(
            ['email' => 'admin1@test.com'],
            [
                'name' => 'Admin École 1',
                'password' => Hash::make('password'),
                'school_id' => $school1->id,
            ]
        );
        $admin1->assignRole('admin');

        $admin2 = User::firstOrCreate(
            ['email' => 'admin2@test.com'],
            [
                'name' => 'Admin École 2',
                'password' => Hash::make('password'),
                'school_id' => $school2->id,
            ]
        );
        $admin2->assignRole('admin');

        // Créer une année scolaire active pour chaque école
        $schoolYear1 = SchoolYear::firstOrCreate(
            [
                'school_id' => $school1->id,
                'name' => '2023-2024',
            ],
            [
                'start_date' => '2023-09-01',
                'end_date' => '2024-06-30',
                'is_active' => true,
            ]
        );

        $schoolYear2 = SchoolYear::firstOrCreate(
            [
                'school_id' => $school2->id,
                'name' => '2023-2024',
            ],
            [
                'start_date' => '2023-09-01',
                'end_date' => '2024-06-30',
                'is_active' => true,
            ]
        );

        // Créer des niveaux éducatifs
        $level1 = EducationalLevel::firstOrCreate(
            [
                'school_id' => $school1->id,
                'name' => 'Primaire',
            ]
        );

        $level2 = EducationalLevel::firstOrCreate(
            [
                'school_id' => $school2->id,
                'name' => 'Collège',
            ]
        );

        // Créer des classes pour chaque école
        $class1 = SchoolClass::firstOrCreate(
            [
                'school_id' => $school1->id,
                'name' => 'CE2-A',
            ],
            [
                'educational_level_id' => $level1->id,
                'school_year_id' => $schoolYear1->id,
                'capacity' => 30,
            ]
        );

        $class2 = SchoolClass::firstOrCreate(
            [
                'school_id' => $school2->id,
                'name' => '6ème-A',
            ],
            [
                'educational_level_id' => $level2->id,
                'school_year_id' => $schoolYear2->id,
                'capacity' => 30,
            ]
        );

        // Créer des étudiants pour l'école 1
        for ($i = 1; $i <= 5; $i++) {
            $user = User::firstOrCreate(
                ['email' => "student{$i}@ecole1.com"],
                [
                    'name' => "Élève {$i} École 1",
                    'password' => Hash::make('password'),
                    'school_id' => $school1->id,
                ]
            );
            $user->assignRole('student');

            Student::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'first_name' => "Prénom{$i}",
                    'last_name' => "Nom{$i}",
                    'birth_date' => "2015-0{$i}-01",
                    'address' => "Adresse de l'élève {$i}",
                    'city' => 'Casablanca',
                    'postal_code' => '20000',
                    'country' => 'Maroc',
                    'phone' => "06123456{$i}",
                    'school_id' => $school1->id,
                    'class_id' => $class1->id,
                    'matricule' => "E1-2023-{$i}",
                ]
            );
        }

        // Créer des étudiants pour l'école 2
        for ($i = 1; $i <= 5; $i++) {
            $user = User::firstOrCreate(
                ['email' => "student{$i}@ecole2.com"],
                [
                    'name' => "Élève {$i} École 2",
                    'password' => Hash::make('password'),
                    'school_id' => $school2->id,
                ]
            );
            $user->assignRole('student');

            Student::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'first_name' => "Prénom{$i}",
                    'last_name' => "Nom{$i}",
                    'birth_date' => "2012-0{$i}-01",
                    'address' => "Adresse de l'élève {$i}",
                    'city' => 'Rabat',
                    'postal_code' => '10000',
                    'country' => 'Maroc',
                    'phone' => "06765432{$i}",
                    'school_id' => $school2->id,
                    'class_id' => $class2->id,
                    'matricule' => "E2-2023-{$i}",
                ]
            );
        }

        $this->command->info('Données de test créées avec succès!');
        $this->command->info('Utilisateurs créés:');
        $this->command->info('- Admin École 1: admin1@test.com / password');
        $this->command->info('- Admin École 2: admin2@test.com / password');
        $this->command->info('- Élèves École 1: student1@ecole1.com à student5@ecole1.com / password');
        $this->command->info('- Élèves École 2: student1@ecole2.com à student5@ecole2.com / password');
    }
}
