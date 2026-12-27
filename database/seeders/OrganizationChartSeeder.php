<?php

namespace Database\Seeders;

use App\Models\OrganizationPosition;
use Illuminate\Database\Seeder;

class OrganizationChartSeeder extends Seeder
{
    public function run(): void
    {
        $principal = $this->position('Kepala Sekolah', null, 1, 1);

        $administration = $this->position('Kepala Tata Usaha', $principal->id, 1, 2);
        $curriculum = $this->position('Wakasek Kurikulum', $principal->id, 1, 1);
        $studentAffairs = $this->position('Wakasek Kesiswaan', $principal->id, 2, 1);

        $this->position('Staf Administrasi', $administration->id, 1, 1);
        $this->position('Koordinator BP/BK', $curriculum->id, 1, 1);
        $this->position('Kepala Laboratorium', $curriculum->id, 2, 1);
        $this->position('Kepala Perpustakaan', $curriculum->id, 3, 1);
        $this->position('Pembina OSIS', $studentAffairs->id, 1, 1);
        $this->position('Wali Kelas', $studentAffairs->id, 2, 1);
        $this->position('Perwakilan Siswa', $studentAffairs->id, 3, 1);

        $this->position('Wakasek Sarpras', $principal->id, 3, 1);
        $this->position('Wakasek Humas', $principal->id, 4, 1);
        $this->position('Guru Mata Pelajaran', $principal->id, 2, 2);
    }

    private function position(string $title, ?int $parentId, int $sortOrder, int $chartRow): OrganizationPosition
    {
        $position = OrganizationPosition::query()->firstOrCreate(
            ['title' => $title, 'parent_id' => $parentId],
            [
                'person_name' => 'Nama belum diisi',
                'sort_order' => $sortOrder,
                'chart_row' => $chartRow,
                'is_active' => true,
            ],
        );

        $position->update(['sort_order' => $sortOrder, 'chart_row' => $chartRow]);

        return $position;
    }
}
