<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Course;
use App\Models\FinalGrade;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DosenCourseEnrollmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_view_roster_and_available_students(): void
    {
        $lecturer = User::factory()->dosen()->create();
        $course = Course::factory()->for($lecturer, 'lecturer')->create();
        $enrolled = User::factory()->mahasiswa()->create(['name' => 'Mahasiswa Terdaftar']);
        $available = User::factory()->mahasiswa()->create(['name' => 'Mahasiswa Tersedia']);
        $course->students()->attach($enrolled->id, ['enrolled_at' => now()]);

        $this->actingAs($lecturer)
            ->get(route('dosen.courses.enrollments.index', $course))
            ->assertOk()
            ->assertSee('Mahasiswa Terdaftar')
            ->assertSee('Mahasiswa Tersedia')
            ->assertSee('Daftarkan Mahasiswa')
            ->assertSee('1 mahasiswa');
    }

    public function test_search_filters_enrolled_roster_without_changing_total_count(): void
    {
        $lecturer = User::factory()->dosen()->create();
        $course = Course::factory()->for($lecturer, 'lecturer')->create();
        $matchingStudent = User::factory()->mahasiswa()->create([
            'name' => 'Andi Pratama',
        ]);
        $otherStudent = User::factory()->mahasiswa()->create([
            'name' => 'Budi Santoso',
        ]);
        $course->students()->attach([
            $matchingStudent->id => ['enrolled_at' => now()],
            $otherStudent->id => ['enrolled_at' => now()],
        ]);

        $response = $this->actingAs($lecturer)
            ->get(route('dosen.courses.enrollments.index', [$course, 'search' => 'andi']))
            ->assertOk()
            ->assertSee('Tidak ada mahasiswa yang dapat ditambahkan dengan kata kunci pencarian.');

        $this->assertSame(
            [$matchingStudent->id],
            $response->viewData('enrolledStudents')->modelKeys()
        );
        $this->assertCount(2, $response->viewData('students'));
        $this->assertCount(0, $response->viewData('availableStudents'));
    }

    public function test_available_student_list_is_paginated(): void
    {
        $lecturer = User::factory()->dosen()->create();
        $course = Course::factory()->for($lecturer, 'lecturer')->create();
        User::factory()->mahasiswa()->count(16)->create();

        $response = $this->actingAs($lecturer)
            ->get(route('dosen.courses.enrollments.index', $course))
            ->assertOk();

        $this->assertCount(16, $response->viewData('availableStudents'));
    }

    public function test_owner_can_enroll_multiple_students_and_duplicate_enrollment_is_safe(): void
    {
        $lecturer = User::factory()->dosen()->create();
        $course = Course::factory()->for($lecturer, 'lecturer')->create();
        $student = User::factory()->mahasiswa()->create();
        $secondStudent = User::factory()->mahasiswa()->create();

        $this->actingAs($lecturer)
            ->post(route('dosen.courses.enrollments.store', $course), [
                'student_ids' => [$student->id, $secondStudent->id],
            ])
            ->assertRedirect(route('dosen.courses.enrollments.index', $course))
            ->assertSessionHas('success');

        $enrolledAt = $course->students()->whereKey($student->id)->firstOrFail()->pivot->enrolled_at;
        $this->assertNotNull($enrolledAt);
        $this->assertDatabaseHas('course_user', [
            'course_id' => $course->id,
            'user_id' => $secondStudent->id,
        ]);

        $this->post(route('dosen.courses.enrollments.store', $course), [
            'student_ids' => [$student->id],
        ])->assertRedirect(route('dosen.courses.enrollments.index', $course));

        $this->assertSame(1, $course->students()->whereKey($student->id)->count());
    }

    public function test_enrollment_rejects_non_students_and_students_already_enrolled_elsewhere_are_allowed(): void
    {
        $lecturer = User::factory()->dosen()->create();
        $course = Course::factory()->for($lecturer, 'lecturer')->create();
        $otherCourse = Course::factory()->for($lecturer, 'lecturer')->create();
        $student = User::factory()->mahasiswa()->create();
        $otherCourse->students()->attach($student->id, ['enrolled_at' => now()]);
        $admin = User::factory()->admin()->create();

        $this->actingAs($lecturer)
            ->post(route('dosen.courses.enrollments.store', $course), [
                'student_ids' => [$admin->id],
            ])
            ->assertSessionHasErrors('student_ids.0');

        $this->post(route('dosen.courses.enrollments.store', $course), [
            'student_ids' => [$student->id],
        ])->assertRedirect(route('dosen.courses.enrollments.index', $course));

        $this->assertDatabaseHas('course_user', [
            'course_id' => $course->id,
            'user_id' => $student->id,
        ]);
    }

    public function test_owner_can_remove_student_without_deleting_the_student_account(): void
    {
        $lecturer = User::factory()->dosen()->create();
        $course = Course::factory()->for($lecturer, 'lecturer')->create();
        $student = User::factory()->mahasiswa()->create();
        $course->students()->attach($student->id, ['enrolled_at' => now()]);

        $this->actingAs($lecturer)
            ->delete(route('dosen.courses.enrollments.destroy', [$course, $student]))
            ->assertRedirect(route('dosen.courses.enrollments.index', $course))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('course_user', [
            'course_id' => $course->id,
            'user_id' => $student->id,
        ]);
        $this->assertDatabaseHas('users', ['id' => $student->id]);
    }

    public function test_owner_cannot_remove_student_with_submission_history(): void
    {
        $lecturer = User::factory()->dosen()->create();
        $course = Course::factory()->for($lecturer, 'lecturer')->create();
        $student = User::factory()->mahasiswa()->create();
        $assignment = Assignment::factory()->for($course)->create();
        $course->students()->attach($student->id, ['enrolled_at' => now()]);
        Submission::factory()->for($assignment)->for($student, 'student')->create();

        $this->actingAs($lecturer)
            ->delete(route('dosen.courses.enrollments.destroy', [$course, $student]))
            ->assertRedirect(route('dosen.courses.enrollments.index', $course))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('course_user', [
            'course_id' => $course->id,
            'user_id' => $student->id,
        ]);
    }

    public function test_owner_cannot_remove_student_with_final_grade(): void
    {
        $lecturer = User::factory()->dosen()->create();
        $course = Course::factory()->for($lecturer, 'lecturer')->create();
        $student = User::factory()->mahasiswa()->create();

        $course->students()->attach($student->id, ['enrolled_at' => now()]);

        FinalGrade::create([
            'course_id' => $course->id,
            'user_id' => $student->id,
            'total_score' => 85,
            'letter_grade' => 'A',
        ]);

        $this->actingAs($lecturer)
            ->delete(route('dosen.courses.enrollments.destroy', [$course, $student]))
            ->assertRedirect(route('dosen.courses.enrollments.index', $course))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('course_user', [
            'course_id' => $course->id,
            'user_id' => $student->id,
        ]);
    }

    public function test_enrollment_rejects_more_than_50_students(): void
    {
        $lecturer = User::factory()->dosen()->create();
        $course = Course::factory()->for($lecturer, 'lecturer')->create();
        $studentIds = User::factory()->mahasiswa()->count(51)->create()->modelKeys();

        $this->actingAs($lecturer)
            ->post(route('dosen.courses.enrollments.store', $course), [
                'student_ids' => $studentIds,
            ])
            ->assertSessionHasErrors('student_ids');
    }

    public function test_other_lecturer_cannot_view_or_change_course_enrollment(): void
    {
        $lecturer = User::factory()->dosen()->create();
        $owner = User::factory()->dosen()->create();
        $course = Course::factory()->for($owner, 'lecturer')->create();
        $student = User::factory()->mahasiswa()->create();

        $this->actingAs($lecturer)
            ->get(route('dosen.courses.enrollments.index', $course))
            ->assertForbidden();

        $this->post(route('dosen.courses.enrollments.store', $course), [
            'student_ids' => [$student->id],
        ])->assertForbidden();
    }

    public function test_owner_cannot_enroll_more_than_50_students_at_once(): void
    {
        $lecturer = User::factory()->dosen()->create();
        $course = Course::factory()->for($lecturer, 'lecturer')->create();
        $students = User::factory()->mahasiswa()->count(51)->create();

        $this->actingAs($lecturer)
            ->post(route('dosen.courses.enrollments.store', $course), [
                'student_ids' => $students->modelKeys(),
            ])
            ->assertSessionHasErrors('student_ids');

        $this->assertDatabaseCount('course_user', 0);
    }
}
