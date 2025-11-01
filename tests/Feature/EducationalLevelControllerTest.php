<?php

use App\Models\User;
use App\Models\School;
use App\Models\EducationalLevel;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    \Spatie\Permission\Models\Role::findOrCreate('admin');
    \Spatie\Permission\Models\Role::findOrCreate('teacher');
});

test('admin can list educational levels', function () {
    $user = User::factory()->create();
    $school = School::factory()->create();
    $user->school_id = $school->id;
    $user->save();
    $user->assignRole('admin');
    $level = EducationalLevel::factory()->for($school)->create();
    $this->actingAs($user);
    $response = $this->get('/educational-levels');
    $response->assertOk();
    $response->assertSee($level->name);
});

test('admin can create an educational level', function () {
    $user = User::factory()->create();
    $school = School::factory()->create();
    $user->school_id = $school->id;
    $user->save();
    $user->assignRole('admin');
    $this->actingAs($user);
    $response = $this->post('/educational-levels', [
        'name' => 'Niveau Test',
        'description' => 'Description test',
        'order' => 1,
    ]);
    $response->assertRedirect();
    $this->assertDatabaseHas('educational_levels', [
        'name' => 'Niveau Test',
        'school_id' => $school->id,
    ]);
});

test('admin cannot create an educational level with invalid data', function () {
    $user = User::factory()->create();
    $school = School::factory()->create();
    $user->school_id = $school->id;
    $user->save();
    $user->assignRole('admin');
    $this->actingAs($user);
    $response = $this->post('/educational-levels', [
        'name' => '',
        'order' => 'not-a-number',
    ]);
    $response->assertSessionHasErrors();
});

test('admin can update an educational level', function () {
    $user = User::factory()->create();
    $school = School::factory()->create();
    $user->school_id = $school->id;
    $user->save();
    $user->assignRole('admin');
    $level = EducationalLevel::factory()->for($school)->create();
    $this->actingAs($user);
    $response = $this->put('/educational-levels/' . $level->id, [
        'name' => 'Nouveau Nom',
        'description' => 'Nouvelle description',
        'order' => 2,
    ]);
    $response->assertRedirect();
    $this->assertDatabaseHas('educational_levels', [
        'id' => $level->id,
        'name' => 'Nouveau Nom',
    ]);
});

test('admin can delete an educational level', function () {
    $user = User::factory()->create();
    $school = School::factory()->create();
    $user->school_id = $school->id;
    $user->save();
    $user->assignRole('admin');
    $level = EducationalLevel::factory()->for($school)->create();
    $this->actingAs($user);
    $response = $this->delete('/educational-levels/' . $level->id);
    $response->assertRedirect();
    $this->assertSoftDeleted('educational_levels', [
        'id' => $level->id,
    ]);
});

test('teacher cannot create educational level', function () {
    $user = User::factory()->create();
    $user->assignRole('teacher');
    $school = School::factory()->create();
    $this->actingAs($user);
    $response = $this->post('/educational-levels', [
        'name' => 'Niveau Interdit',
        'description' => 'Should not be created',
        'order' => 1,
        'school_id' => $school->id,
    ]);
    $response->assertForbidden();
});
