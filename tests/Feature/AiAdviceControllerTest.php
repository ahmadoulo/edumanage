<?php

use App\Models\User;
use App\Models\Guardian;
use App\Models\Student;
use App\Models\Grade;
use App\Models\Absence;
use App\Models\Bulletin;
use App\Models\SchoolClass;
use Illuminate\Support\Facades\Http;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    \Spatie\Permission\Models\Role::findOrCreate('student');
    \Spatie\Permission\Models\Role::findOrCreate('guardian');
});

test('student can get AI advice for themselves', function () {
    $user = User::factory()->create();
    $user->assignRole('student');
    $class = SchoolClass::factory()->create();
    $student = Student::factory()->for($user)->for($class, 'schoolClass')->create();
    Grade::factory()->count(2)->for($student)->create();
    Absence::factory()->count(2)->for($student)->create();
    Bulletin::factory()->for($student)->create();

    Http::fake(['https://api.openai.com/v1/chat/completions' => Http::response([
        'choices' => [
            ['message' => ['content' => 'Conseil AI pour étudiant']],
        ],
    ], 200)]);

    $response = $this->actingAs($user)->getJson('/ai-advice/student');
    $response->assertOk();
    $response->assertJsonFragment(['advice' => 'Conseil AI pour étudiant']);
    $response->assertJsonStructure([
        'student' => ['id', 'first_name', 'last_name'],
        'advice',
    ]);
});

test('guardian can get AI advice for their wards', function () {
    $user = User::factory()->create();
    $user->assignRole('guardian');
    $guardian = Guardian::factory()->for($user)->create();
    $class = SchoolClass::factory()->create();
    $student = Student::factory()->for($class, 'schoolClass')->create();
    $guardian->students()->attach($student);
    Grade::factory()->for($student)->create();
    Absence::factory()->for($student)->create();
    Bulletin::factory()->for($student)->create();

    Http::fake(['https://api.openai.com/v1/chat/completions' => Http::response([
        'choices' => [
            ['message' => ['content' => 'Conseil AI pour parent']],
        ],
    ], 200)]);

    $response = $this->actingAs($user)->getJson('/ai-advice/parent');
    $response->assertOk();
    $response->assertJsonStructure([
        'guardian' => ['id', 'first_name', 'last_name'],
        'wards_advice' => [
            ['student' => ['id', 'first_name', 'last_name'], 'class', 'advice']
        ]
    ]);
    $response->assertJsonFragment(['advice' => 'Conseil AI pour parent']);
});

test('guardian cannot get advice if not guardian', function () {
    $user = User::factory()->create();
    $this->actingAs($user);
    $response = $this->getJson('/ai-advice/parent');
    $response->assertForbidden();
});

test('student cannot get advice if not found', function () {
    $user = User::factory()->create();
    $user->assignRole('student');
    // Do NOT create a Student for this user
    $this->actingAs($user);
    $response = $this->getJson('/ai-advice/student');
    $response->assertNotFound();
});

test('guardian gets 404 if no wards', function () {
    $user = User::factory()->create();
    $user->assignRole('guardian');
    Guardian::factory()->for($user)->create();
    $this->actingAs($user);
    $response = $this->getJson('/ai-advice/parent');
    $response->assertNotFound();
});

test('guardian cannot get advice for non-ward student', function () {
    $user = User::factory()->create();
    $user->assignRole('guardian');
    $guardian = Guardian::factory()->for($user)->create();
    $student = Student::factory()->create(); // Not attached to guardian
    $this->actingAs($user);
    $response = $this->getJson('/ai-advice/student?student_id=' . $student->id);
    $response->assertForbidden();
});
