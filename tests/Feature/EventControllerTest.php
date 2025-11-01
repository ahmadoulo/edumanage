<?php

use App\Models\User;
use App\Models\School;
use App\Models\Event;
use App\Models\SchoolYear;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Register dummy profile.edit route if not already registered
    if (!\Illuminate\Support\Facades\Route::has('profile.edit')) {
        \Illuminate\Support\Facades\Route::get('/profile/edit', function () {
            return 'Profile Edit';
        })->name('profile.edit');
    }

    \Spatie\Permission\Models\Role::findOrCreate('admin');
    \Spatie\Permission\Models\Role::findOrCreate('teacher');
    \Spatie\Permission\Models\Role::findOrCreate('student');
    \Spatie\Permission\Models\Role::findOrCreate('guardian');
});

test('admin can list events', function () {
    $user = User::factory()->create();
    $school = School::factory()->create();
    $user->school_id = $school->id;
    $user->save();
    $user->assignRole('admin');
    $event = Event::factory()->for($school)->create();
    $this->actingAs($user);
    $response = $this->get('/events');
    $response->assertOk();
    $response->assertSee($event->title);
});

test('admin can create an event', function () {
    $user = User::factory()->create();
    $school = School::factory()->create();
    $user->school_id = $school->id;
    $user->save();
    $user->assignRole('admin');
    $year = SchoolYear::factory()->for($school)->create(['is_active' => true]);
    $this->actingAs($user);
    $response = $this->post('/events', [
        'title' => 'Test Event',
        'description' => 'Test desc',
        'start_date' => now()->addDay()->toDateString(),
        'end_date' => now()->addDays(2)->toDateString(),
        'price' => 0,
        'is_free' => true,
        'school_year_id' => $year->id,
    ]);
    $response->assertRedirect();
    $this->assertDatabaseHas('events', [
        'title' => 'Test Event',
        'school_id' => $school->id,
    ]);
});

test('admin cannot create event with invalid data', function () {
    $user = User::factory()->create();
    $school = School::factory()->create();
    $user->school_id = $school->id;
    $user->save();
    $user->assignRole('admin');
    $this->actingAs($user);
    $response = $this->post('/events', [
        'title' => '',
        'description' => '',
        'start_date' => 'not-a-date',
        'end_date' => '',
        'price' => -1,
    ]);
    $response->assertSessionHasErrors();
});

test('admin can update an event', function () {
    $user = User::factory()->create();
    $school = School::factory()->create();
    $user->school_id = $school->id;
    $user->save();
    $user->assignRole('admin');
    $event = Event::factory()->for($school)->create();
    $this->actingAs($user);
    $response = $this->put('/events/' . $event->id, [
        'title' => 'Updated Event',
        'description' => 'Updated desc',
        'start_date' => now()->addDay()->toDateString(),
        'end_date' => now()->addDays(2)->toDateString(),
        'price' => 10,
        'is_free' => false,
        'status' => 'upcoming',
    ]);
    $response->assertRedirect();
    $this->assertDatabaseHas('events', [
        'id' => $event->id,
        'title' => 'Updated Event',
    ]);
});

test('admin can delete an event', function () {
    $user = User::factory()->create();
    $school = School::factory()->create();
    $user->school_id = $school->id;
    $user->save();
    $user->assignRole('admin');
    $event = Event::factory()->for($school)->create();
    $this->actingAs($user);
    $response = $this->delete('/events/' . $event->id);
    $response->assertRedirect();
    $this->assertSoftDeleted('events', [
        'id' => $event->id,
    ]);
});

test('student cannot create event', function () {
    $user = User::factory()->create();
    $school = School::factory()->create();
    $user->school_id = $school->id;
    $user->save();
    $user->assignRole('student');
    $this->actingAs($user);
    $response = $this->post('/events', [
        'title' => 'Should not work',
        'description' => 'No',
        'start_date' => now()->addDay()->toDateString(),
        'end_date' => now()->addDays(2)->toDateString(),
        'price' => 0,
        'is_free' => true,
    ]);
    $response->assertForbidden();
});

test('admin cannot view event from another school', function () {
    $user = User::factory()->create();
    $school = School::factory()->create();
    $user->school_id = $school->id;
    $user->save();
    $user->assignRole('admin');
    $otherSchool = School::factory()->create();
    $event = Event::factory()->for($otherSchool)->create();
    $this->actingAs($user);
    $response = $this->get('/events/' . $event->id);
    $response->assertRedirect('/events');
});

test('admin can view event from their school', function () {
    $user = User::factory()->create();
    $school = School::factory()->create();
    $user->school_id = $school->id;
    $user->save();
    $user->assignRole('admin');
    $event = Event::factory()->for($school)->create();
    $this->actingAs($user);
    $response = $this->get('/events/' . $event->id);
    $response->assertOk();
    $response->assertSee($event->title);
});

test('admin can view calendar', function () {
    $user = User::factory()->create();
    $school = School::factory()->create([
        'status' => 'active',
        'subscription_status' => 'active',
        'subscription_ends_at' => now()->addMonth(),
        'trial_ends_at' => now()->addMonth(),
    ]);
    $user->school_id = $school->id;
    $user->save();
    $user->assignRole('admin');
    $this->actingAs($user);
    app()->instance('school_id', $school->id);
    $response = $this->get('/events/calendar');
    $response->assertOk();
});

test('admin can view simple calendar', function () {
    $user = User::factory()->create();
    $school = School::factory()->create([
        'status' => 'active',
        'subscription_status' => 'active',
        'subscription_ends_at' => now()->addMonth(),
        'trial_ends_at' => now()->addMonth(),
    ]);
    $user->school_id = $school->id;
    $user->save();
    $user->assignRole('admin');
    $this->actingAs($user);
    app()->instance('school_id', $school->id);
    $response = $this->get('/events/simple-calendar');
    $response->assertOk();
});
