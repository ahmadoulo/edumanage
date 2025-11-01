<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Absence;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use App\Models\SchoolClass;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class AbsenceControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Run the migrations
        Artisan::call('migrate');
        // Ensure the admin role exists for Spatie permissions
        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
    }

    /** @test */
    public function index_displays_absences_for_admin()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $this->actingAs($admin);
        $response = $this->get(route('absences.index'));
        $response->assertStatus(200);
        $response->assertViewIs('absences.index');
    }

    /** @test */
    public function store_creates_absence()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $student = Student::factory()->create();
        $subject = Subject::factory()->create();
        $this->actingAs($admin);
        $data = [
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'date' => now()->toDateString(),
            'start_time' => '08:00',
            'end_time' => '09:00',
            'reason' => 'Sick'
        ];
        $response = $this->post(route('absences.store'), $data);
        $response->assertRedirect(route('absences.index'));
        $this->assertDatabaseHas('absences', [
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'reason' => 'Sick'
        ]);
    }

    /** @test */
    public function show_displays_absence()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $student = Student::factory()->create();
        $subject = Subject::factory()->create();
        $absence = Absence::factory()->create([
            'student_id' => $student->id,
            'subject_id' => $subject->id,
        ]);
        $this->actingAs($admin);
        $response = $this->get(route('absences.show', $absence));
        $response->assertStatus(200);
        $response->assertViewIs('absences.show');
    }

    /** @test */
    public function update_modifies_absence()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $student = Student::factory()->create();
        $subject = Subject::factory()->create();
        $absence = Absence::factory()->create([
            'student_id' => $student->id,
            'subject_id' => $subject->id,
        ]);
        $this->actingAs($admin);
        $data = [
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'date' => $absence->date,
            'start_time' => '10:00',
            'end_time' => '11:00',
            'reason' => 'Updated reason'
        ];
        $response = $this->put(route('absences.update', $absence), $data);
        $response->assertRedirect(route('absences.index'));
        $this->assertDatabaseHas('absences', [
            'id' => $absence->id,
            'reason' => 'Updated reason'
        ]);
    }

    /** @test */
    public function destroy_deletes_absence()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $student = Student::factory()->create();
        $subject = Subject::factory()->create();
        $absence = Absence::factory()->create([
            'student_id' => $student->id,
            'subject_id' => $subject->id,
        ]);
        $this->actingAs($admin);
        $response = $this->delete(route('absences.destroy', $absence));
        $response->assertRedirect(route('absences.index'));
        $this->assertDatabaseMissing('absences', [
            'id' => $absence->id,
        ]);
    }
}
