<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Course;
use App\Models\Grade;
use App\Models\Material;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Bukti bahwa /mahasiswa/mata-kuliah/{id} tidak punya N+1:
 * jumlah query harus SAMA walau jumlah tugas, materi, pengumpulan, dan nilai bertambah.
 * (preventLazyLoading aktif di lingkungan test, jadi lazy load juga langsung error.)
 */
class MahasiswaDetailQueryCountTest extends TestCase
{
    use RefreshDatabase;

    private User $dosen;

    private User $mahasiswa;

    private Course $course;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        $this->dosen = User::factory()->dosen()->create();
        $this->mahasiswa = User::factory()->mahasiswa()->create();
        $this->course = Course::factory()->create(['lecturer_id' => $this->dosen->id, 'status' => 'active']);
        $this->course->students()->attach($this->mahasiswa->id, ['enrolled_at' => now()]);
    }

    public function test_jumlah_query_tidak_naik_saat_data_bertambah(): void
    {
        $url = route('mahasiswa.mata-kuliah.show', $this->course);

        // Kondisi awal HARUS sudah punya 1 tugas lengkap (pengumpulan, nilai, materi).
        // Kalau kosong, Eloquent melewati eager load submissions dan grade (induknya tidak ada),
        // sehingga selisih query muncul walau tidak ada N+1.
        $this->isiData(jumlahTugas: 1);

        // Pemanasan: request pertama bisa membawa query sekali jalan.
        $this->actingAs($this->mahasiswa)->get($url)->assertOk();

        $sedikit = $this->hitungQuery($url);

        $this->isiData(jumlahTugas: 7, mulaiDari: 2); // total 8 tugas

        $banyak = $this->hitungQuery($url);

        $this->assertSame(
            $sedikit,
            $banyak,
            "Jumlah query naik dari {$sedikit} (1 tugas) menjadi {$banyak} (8 tugas): ada N+1."
        );
    }

    private function hitungQuery(string $url): int
    {
        DB::flushQueryLog();
        DB::enableQueryLog();

        $this->actingAs($this->mahasiswa)->get($url)->assertOk();

        $jumlah = count(DB::getQueryLog());
        DB::disableQueryLog();

        return $jumlah;
    }

    private function isiData(int $jumlahTugas, int $mulaiDari = 1): void
    {
        for ($i = $mulaiDari; $i < $mulaiDari + $jumlahTugas; $i++) {
            $tugas = Assignment::factory()->active()->create([
                'course_id' => $this->course->id,
                'created_by' => $this->dosen->id,
                'session' => $i,
            ]);

            $pengumpulan = Submission::factory()->create([
                'assignment_id' => $tugas->id,
                'user_id' => $this->mahasiswa->id,
            ]);

            Grade::factory()->create([
                'submission_id' => $pengumpulan->id,
                'graded_by' => $this->dosen->id,
            ]);

            Material::factory()->link()->create([
                'course_id' => $this->course->id,
                'uploaded_by' => $this->dosen->id,
                'session' => $i,
            ]);
        }
    }
}
