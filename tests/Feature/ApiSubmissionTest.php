<?php

namespace Tests\Feature;

use App\Events\SubmissionCreated;
use App\Models\Assignment;
use App\Models\Course;
use App\Models\Grade;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiSubmissionTest extends TestCase
{
    use RefreshDatabase;

    private function createSubmissionContext(): array
    {
        $lecturer = User::factory()->dosen()->create();
        $student = User::factory()->mahasiswa()->create();

        $course = Course::factory()
            ->for($lecturer, 'lecturer')
            ->create();

        $course->students()->attach($student, [
            'enrolled_at' => now(),
        ]);

        $assignment = Assignment::factory()
            ->for($course)
            ->create([
                'created_by' => $lecturer->id,
                'status' => 'published',
                'due_at' => now()->addDays(7),
            ]);

        return compact('lecturer', 'student', 'course', 'assignment');
    }

    public function test_enrolled_student_can_submit_assignment_via_api(): void
    {
        Storage::fake('local');
        Event::fake([SubmissionCreated::class]);

        $context = $this->createSubmissionContext();
        Sanctum::actingAs($context['student']);

        $this->withHeader('Accept', 'application/json')
            ->post("/api/v1/assignments/{$context['assignment']->id}/submissions", [
                'file' => UploadedFile::fake()->create(
                    'laporan.pdf',
                    100,
                    'application/pdf'
                ),
                'note' => 'Pengumpulan pertama',
            ])
            ->assertCreated()
            ->assertJsonPath('data.original_name', 'laporan.pdf');

        $this->assertDatabaseHas('submissions', [
            'assignment_id' => $context['assignment']->id,
            'user_id' => $context['student']->id,
            'original_name' => 'laporan.pdf',
        ]);

        $submission = Submission::firstOrFail();

        Storage::disk('local')->assertExists($submission->file_path);

        Event::assertDispatched(SubmissionCreated::class);
    }

    public function test_student_can_resubmit_and_old_file_is_deleted(): void
    {
        Storage::fake('local');
        Event::fake([SubmissionCreated::class]);

        $context = $this->createSubmissionContext();
        Sanctum::actingAs($context['student']);

        $url = "/api/v1/assignments/{$context['assignment']->id}/submissions";

        $this->withHeader('Accept', 'application/json')
            ->post($url, [
                'file' => UploadedFile::fake()->create(
                    'pertama.pdf',
                    100,
                    'application/pdf'
                ),
            ])
            ->assertCreated();

        $submission = Submission::firstOrFail();
        $oldPath = $submission->file_path;

        Storage::disk('local')->assertExists($oldPath);

        $this->withHeader('Accept', 'application/json')
            ->post($url, [
                'file' => UploadedFile::fake()->create(
                    'revisi.pdf',
                    150,
                    'application/pdf'
                ),
                'note' => 'File revisi',
            ])
            ->assertOk()
            ->assertJsonPath('data.original_name', 'revisi.pdf');

        $this->assertDatabaseCount('submissions', 1);

        $submission->refresh();

        $this->assertSame('revisi.pdf', $submission->original_name);
        $this->assertNotSame($oldPath, $submission->file_path);

        Storage::disk('local')->assertMissing($oldPath);
        Storage::disk('local')->assertExists($submission->file_path);
    }

    public function test_student_cannot_resubmit_after_submission_has_been_graded(): void
    {
        Storage::fake('local');

        $context = $this->createSubmissionContext();
        Sanctum::actingAs($context['student']);

        $url = "/api/v1/assignments/{$context['assignment']->id}/submissions";

        // Mahasiswa mengumpulkan tugas pertama kali.
        $this->withHeader('Accept', 'application/json')
            ->post($url, [
                'file' => UploadedFile::fake()->create(
                    'laporan.pdf',
                    100,
                    'application/pdf'
                ),
            ])
            ->assertCreated();

        $submission = Submission::firstOrFail();
        $oldPath = $submission->file_path;

        Storage::disk('local')->assertExists($oldPath);

        // Dosen memberikan nilai pada submission tersebut.
        Grade::factory()->for($submission)->create();

        // Mahasiswa mencoba mengumpulkan revisi setelah dinilai.
        $this->withHeader('Accept', 'application/json')
            ->post($url, [
                'file' => UploadedFile::fake()->create(
                    'revisi.pdf',
                    150,
                    'application/pdf'
                ),
            ])
            ->assertStatus(409);

        // Submission lama tidak berubah.
        $submission->refresh();

        $this->assertSame('laporan.pdf', $submission->original_name);
        $this->assertSame($oldPath, $submission->file_path);

        Storage::disk('local')->assertExists($oldPath);
        $this->assertSame(
            [$oldPath],
            Storage::disk('local')->allFiles(
                "submissions/{$context['assignment']->id}"
            )
        );

        $this->assertDatabaseCount('submissions', 1);
        $this->assertDatabaseCount('grades', 1);
    }

    public function test_student_not_enrolled_cannot_submit_via_api(): void
    {
        Storage::fake('local');

        $context = $this->createSubmissionContext();
        $outsider = User::factory()->mahasiswa()->create();

        Sanctum::actingAs($outsider);

        $this->withHeader('Accept', 'application/json')
            ->post("/api/v1/assignments/{$context['assignment']->id}/submissions", [
                'file' => UploadedFile::fake()->create(
                    'laporan.pdf',
                    100,
                    'application/pdf'
                ),
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('submissions', 0);
    }

    public function test_student_cannot_submit_to_draft_assignment_via_api(): void
    {
        Storage::fake('local');

        $context = $this->createSubmissionContext();
        $context['assignment']->update(['status' => 'draft']);

        Sanctum::actingAs($context['student']);

        $this->withHeader('Accept', 'application/json')
            ->post("/api/v1/assignments/{$context['assignment']->id}/submissions", [
                'file' => UploadedFile::fake()->create(
                    'laporan.pdf',
                    100,
                    'application/pdf'
                ),
            ])
            ->assertNotFound();

        $this->assertDatabaseCount('submissions', 0);
    }
}
