<?php

namespace Database\Seeders;

use App\Models\Criteria;
use App\Models\Grade;
use App\Models\Student;
use App\Services\SAWService;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $names = [
            'Ahmad Fauzi', 'Budi Santoso', 'Citra Lestari', 'Dedi Kurniawan', 'Eka Putri',
            'Fajar Ramadhan', 'Gita Permata', 'Hendra Wijaya', 'Indah Sari', 'Joko Susilo',
            'Kiki Amalia', 'Lutfi Hakim', 'Maya Sophia', 'Nanda Pratama', 'Olivia Zalianty',
            'Putu Gede', 'Qori Sandioriva', 'Rian Hidayat', 'Siti Aminah', 'Taufik Hidayat',
            'Umar Bakri', 'Vina Panduwinata', 'Wawan Setiawan', 'Xena Gabriella', 'Yayan Ruhian',
            'Zaki Mubarak', 'Adi Saputra', 'Bella Shofie', 'Chandra Liow', 'Dina Mariana',
            'Erwin Gutawa', 'Fanny Fabriana', 'Gilang Dirga', 'Hesti Purwadinata', 'Irfan Hakim',
            'Jessica Mila', 'Kevin Julio', 'Luna Maya', 'Melly Goeslaw', 'Nikita Willy',
            'Onky Alexander', 'Pevita Pearce', 'Raffi Ahmad', 'Sule Prikitiw', 'Tora Sudiro'
        ];

        $criterias = Criteria::all();

        foreach ($names as $index => $name) {
            $student = Student::create([
                'nis' => 'NISN' . (1000 + $index),
                'nama' => $name,
                'is_active' => true,
            ]);

            foreach ($criterias as $criteria) {
                Grade::create([
                    'student_id' => $student->id,
                    'criteria_id' => $criteria->id,
                    // Kita buat data variatif, ada yang tinggi ada yang rendah
                    'score' => rand(75, 98),
                ]);
            }
        }

        // Jalankan kalkulasi pertama kali
        app(SAWService::class)->calculate();
    }
}
