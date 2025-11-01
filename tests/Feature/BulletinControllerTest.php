<?php

use App\Models\User;
use App\Models\Student;
use App\Models\Guardian;
use App\Models\Teacher;
use App\Models\SchoolClass;
use App\Models\Bulletin;
use App\Models\BulletinDetail;
use App\Models\Subject;
use App\Models\Grade;
use Illuminate\Support\Facades\Http;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    \Spatie\Permission\Models\Role::findOrCreate('admin');
    \Spatie\Permission\Models\Role::findOrCreate('teacher');
    \Spatie\Permission\Models\Role::findOrCreate('student');
    \Spatie\Permission\Models\Role::findOrCreate('guardian');
});

test('admin can list all bulletins', function () {
    $user = User::factory()->create();
    $user->assignRole('admin');
    $class = SchoolClass::factory()->create();
    $student = Student::factory()->for($class, 'schoolClass')->create();
    $bulletin = Bulletin::factory()->for($student)->for($class, 'schoolClass')->create();
    $this->actingAs($user);
    $response = $this->get('/bulletins');
    $response->assertOk();
    $response->assertSee($student->first_name);
});

test('student can only see their own bulletins', function () {
    $user = User::factory()->create();
    $user->assignRole('student');
    $class = SchoolClass::factory()->create();
    $student = Student::factory()->for($user)->for($class, 'schoolClass')->create();
    $otherStudent = Student::factory()->for($class, 'schoolClass')->create();
    $bulletin = Bulletin::factory()->for($student)->for($class, 'schoolClass')->create();
    $otherBulletin = Bulletin::factory()->for($otherStudent)->for($class, 'schoolClass')->create();
    $this->actingAs($user);
    $response = $this->get('/bulletins');
    $response->assertOk();
    $response->assertSee($student->first_name);
    $response->assertDontSee($otherStudent->first_name);
});

test('guardian can only see their wards bulletins', function () {
    $user = User::factory()->create();
    $user->assignRole('guardian');
    $guardian = Guardian::factory()->for($user)->create();
    $class = SchoolClass::factory()->create();
    $student = Student::factory()->for($class, 'schoolClass')->create();
    $guardian->students()->attach($student);
    $otherStudent = Student::factory()->for($class, 'schoolClass')->create();
    $bulletin = Bulletin::factory()->for($student)->for($class, 'schoolClass')->create();
    $otherBulletin = Bulletin::factory()->for($otherStudent)->for($class, 'schoolClass')->create();
    $this->actingAs($user);
    $response = $this->get('/bulletins');
    $response->assertOk();
    // Only the ward's bulletin should be present in the table rows
    $response->assertSee($student->first_name);
    // The other student's name may appear elsewhere (sidebar, etc.), so count table rows
    $this->assertEquals(1, substr_count($response->getContent(), '<tr class="hover:bg-gray-50">'));
});

test('teacher can only see bulletins for their classes', function () {
    $user = User::factory()->create();
    $user->assignRole('teacher');
    $teacher = Teacher::factory()->for($user)->create();
    $class = SchoolClass::factory()->create();
    $teacher->classes()->attach($class);
    $student = Student::factory()->for($class, 'schoolClass')->create();
    $otherClass = SchoolClass::factory()->create();
    $otherStudent = Student::factory()->for($otherClass, 'schoolClass')->create();
    $bulletin = Bulletin::factory()->for($student)->for($class, 'schoolClass')->create();
    $otherBulletin = Bulletin::factory()->for($otherStudent)->for($otherClass, 'schoolClass')->create();
    $this->actingAs($user);
    $response = $this->get('/bulletins');
    $response->assertOk();
    $response->assertSee($student->first_name);
    $response->assertDontSee($otherStudent->first_name);
});

test('admin can create a bulletin', function () {
    $user = User::factory()->create();
    $user->assignRole('admin');
    $class = SchoolClass::factory()->create();
    $student = Student::factory()->for($class, 'schoolClass')->create();
    $subject = Subject::factory()->for($class, 'schoolClass')->create();
    Grade::factory()->for($student)->for($subject)->create();
    $this->actingAs($user);
    $response = $this->post('/bulletins', [
        'student_id' => $student->id,
        'class_id' => $class->id,
        'term' => 'First',
        'academic_year' => '2024-2025',
        'issue_date' => now()->format('Y-m-d'),
    ]);
    $response->assertRedirect();
    $this->assertDatabaseHas('bulletins', [
        'student_id' => $student->id,
        'class_id' => $class->id,
    ]);
});

test('admin cannot create a bulletin with invalid data', function () {
    $user = User::factory()->create();
    $user->assignRole('admin');
    $this->actingAs($user);
    $response = $this->post('/bulletins', [
        'student_id' => 999,
        'class_id' => 999,
        'term' => 'Invalid',
        'academic_year' => '',
        'issue_date' => 'not-a-date',
    ]);
    $response->assertSessionHasErrors();
});

test('admin can update a bulletin', function () {
    $user = User::factory()->create();
    $user->assignRole('admin');
    $class = SchoolClass::factory()->create();
    $student = Student::factory()->for($class, 'schoolClass')->create();
    $bulletin = Bulletin::factory()->for($student)->for($class, 'schoolClass')->create();
    $this->actingAs($user);
    $response = $this->put('/bulletins/' . $bulletin->id, [
        'student_id' => $student->id,
        'class_id' => $class->id,
        'term' => 'Second',
        'academic_year' => '2024-2025',
        'issue_date' => now()->format('Y-m-d'),
    ]);
    $response->assertRedirect();
    $this->assertDatabaseHas('bulletins', [
        'id' => $bulletin->id,
        'term' => 'Second',
    ]);
});

test('admin can delete a bulletin', function () {
    $user = User::factory()->create();
    $user->assignRole('admin');
    $class = SchoolClass::factory()->create();
    $student = Student::factory()->for($class, 'schoolClass')->create();
    $bulletin = Bulletin::factory()->for($student)->for($class, 'schoolClass')->create();
    $this->actingAs($user);
    $response = $this->delete('/bulletins/' . $bulletin->id);
    $response->assertRedirect();
    $this->assertDatabaseMissing('bulletins', [
        'id' => $bulletin->id,
    ]);
});

test('admin can generate AI comment for a bulletin', function () {
    $user = User::factory()->create();
    $user->assignRole('admin');
    $class = SchoolClass::factory()->create();
    $student = Student::factory()->for($class, 'schoolClass')->create();
    $bulletin = Bulletin::factory()->for($student)->for($class, 'schoolClass')->create(['average' => 15]);
    $subject = Subject::factory()->for($class, 'schoolClass')->create();
    BulletinDetail::factory()->for($bulletin)->for($subject)->create();
    Http::fake(['https://api.openai.com/v1/chat/completions' => Http::response([
        'choices' => [
            ['message' => ['content' => 'Commentaire IA simulé.']],
        ],
    ], 200)]);
    $this->actingAs($user);
    $response = $this->post('/bulletins/' . $bulletin->id . '/ai-comment');
    $response->assertRedirect();
    $this->assertDatabaseHas('bulletins', [
        'id' => $bulletin->id,
        'ai_comment' => 'Commentaire IA simulé.',
    ]);
});
