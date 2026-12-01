<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SubmissionDeadlineTest extends TestCase
{
    use RefreshDatabase;

    private function siapkanDataTugas(bool $allowLate, $dueAt): array
    {
        $dosen = User::factory()->create(['role' => 'dosen']);
        $mahasiswa = User::factory()->create(['role' => 'mahasiswa']);

        $course = Course::factory()->create([
            'lecturer_id' => $dosen->id,
            'status'      => 'active',
        ]);

        // Daftarkan mahasiswa ke mata kuliah langsung via tabel pivot course_user
        DB::table('course_user')->insert([
            'course_id'  => $course->id,
            'user_id'    => $mahasiswa->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $assignment = Assignment::factory()->create([
            'course_id'  => $course->id,
            'status'     => 'published',
            'allow_late' => $allowLate,
            'due_at'     => $dueAt,
        ]);

        return [$mahasiswa, $assignment];
    }

    /**
     * Test 1: Pengumpulan SUKSES sebelum deadline (Web & API)
     */
    public function test_mahasiswa_berhasil_mengumpulkan_tugas_sebelum_deadline(): void
    {
        Storage::fake('local');

        // Deadline masih 1 hari lagi, allow_late = false
        [$mahasiswa, $assignment] = $this->siapkanDataTugas(
            allowLate: false,
            dueAt: now()->addDay()
        );

        // 1. Uji Jalur Web
        $fileWeb = UploadedFile::fake()->create('jawaban_web.pdf', 500, 'application/pdf');
        $responseWeb = $this->actingAs($mahasiswa)->post(
            route('mahasiswa.assignments.submissions.store', $assignment),
            [
                'file' => $fileWeb,
                'note' => 'Pengumpulan tepat waktu via web',
            ]
        );

        $responseWeb->assertRedirect();
        $responseWeb->assertSessionHas('success');
        $this->assertDatabaseHas('submissions', [
            'assignment_id' => $assignment->id,
            'user_id'       => $mahasiswa->id,
            'is_late'       => false,
        ]);

        // 2. Uji Jalur API (gunakan tugas kedua agar tidak kena aturan 1x submit)
        [$mahasiswaApi, $assignmentApi] = $this->siapkanDataTugas(
            allowLate: false,
            dueAt: now()->addDay()
        );

        Sanctum::actingAs($mahasiswaApi);
        $fileApi = UploadedFile::fake()->create('jawaban_api.pdf', 500, 'application/pdf');

        $responseApi = $this->postJson(
            "/api/v1/assignments/{$assignmentApi->id}/submissions",
            [
                'file' => $fileApi,
                'note' => 'Pengumpulan tepat waktu via API',
            ]
        );

        $responseApi->assertCreated()
            ->assertJsonPath('data.is_late', false);
    }

    /**
     * Test 2: Pengumpulan DITOLAK setelah deadline bila allow_late = false (Web & API)
     */
    public function test_mahasiswa_ditolak_mengumpulkan_tugas_setelah_deadline_jika_allow_late_false(): void
    {
        Storage::fake('local');

        // Deadline sudah lewat 1 jam yang lalu, allow_late = false
        [$mahasiswa, $assignment] = $this->siapkanDataTugas(
            allowLate: false,
            dueAt: now()->subHour()
        );

        // 1. Uji Jalur Web (harus ditolak 403 oleh SubmissionPolicy)
        $fileWeb = UploadedFile::fake()->create('telat_web.pdf', 500, 'application/pdf');
        $responseWeb = $this->actingAs($mahasiswa)->post(
            route('mahasiswa.assignments.submissions.store', $assignment),
            [
                'file' => $fileWeb,
                'note' => 'Mencoba kumpul telat',
            ]
        );

        $responseWeb->assertForbidden();
        $this->assertDatabaseMissing('submissions', [
            'assignment_id' => $assignment->id,
            'user_id'       => $mahasiswa->id,
        ]);

        // 2. Uji Jalur API (harus ditolak 403 sesuai kontrak)
        Sanctum::actingAs($mahasiswa);
        $fileApi = UploadedFile::fake()->create('telat_api.pdf', 500, 'application/pdf');

        $responseApi = $this->postJson(
            "/api/v1/assignments/{$assignment->id}/submissions",
            [
                'file' => $fileApi,
                'note' => 'Mencoba kumpul telat via API',
            ]
        );

        $responseApi->assertForbidden()
            ->assertJsonFragment([
                'message' => 'Anda tidak memiliki akses ke sumber daya ini.',
            ]);

        $this->assertDatabaseMissing('submissions', [
            'assignment_id' => $assignment->id,
            'user_id'       => $mahasiswa->id,
        ]);
    }
}