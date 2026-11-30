<?php

namespace Database\Seeders;

use App\Models\GymClass;
use App\Models\Package;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Packages
        $monthly = Package::firstOrCreate(
            ['name' => 'Paket Bulanan'],
            [
                'price' => 250000,
                'period' => 'bulan',
                'note' => null,
                'description' => 'Akses penuh ke semua alat dan kelas grup, fleksibel tanpa kontrak jangka panjang.',
                'months' => 1,
            ]
        );

        $yearly = Package::firstOrCreate(
            ['name' => 'Paket Tahunan'],
            [
                'price' => 2400000,
                'period' => 'tahun',
                'note' => 'hemat 2 bulan',
                'description' => 'Semua benefit paket bulanan, plus 1x sesi konsultasi personal trainer gratis tiap bulan.',
                'months' => 12,
            ]
        );

        // 2. Classes
        $classes = [
            [
                'name' => 'Yoga & Pilates',
                'description' => 'Latihan fokus pernapasan dan fleksibilitas, cocok untuk meredakan stres sekaligus memperkuat otot inti.',
                'trainer' => 'Rina Maharani',
                'days' => 'Selasa & Jumat',
                'start_time' => '07:00',
                'end_time' => '08:00',
            ],
            [
                'name' => 'Weight Training',
                'description' => 'Program angkat beban terstruktur untuk membangun massa otot dan kekuatan secara bertahap.',
                'trainer' => 'Abdoel Fatah',
                'days' => 'Senin - Jumat',
                'start_time' => '08:00',
                'end_time' => '11:00',
            ],
            [
                'name' => 'Cardio & HIIT',
                'description' => 'Sesi interval intensitas tinggi yang membakar kalori maksimal dalam waktu singkat.',
                'trainer' => 'Bima Prakoso',
                'days' => 'Senin & Kamis',
                'start_time' => '16:00',
                'end_time' => '17:00',
            ],
            [
                'name' => 'Zumba',
                'description' => 'Kelas dansa berenergi diiringi musik, cara seru membakar kalori tanpa terasa seperti olahraga.',
                'trainer' => 'Sari Dewi',
                'days' => 'Rabu & Sabtu',
                'start_time' => '18:30',
                'end_time' => '19:30',
            ],
        ];

        foreach ($classes as $class) {
            GymClass::firstOrCreate(['name' => $class['name']], $class);
        }

        // 3. Demo Member
        $demoUser = User::firstOrCreate(
            ['email' => 'abdoel@example.com'],
            [
                'name' => 'Abdoel Fatah',
                'password' => Hash::make('password123'),
                'status' => 'Aktif',
                'photo' => 'assets/logo.png',
                'package_id' => $yearly->id,
                'expires_at' => Carbon::today()->addYear(),
            ]
        );

        // Enroll demo user in first class
        $firstClass = GymClass::first();
        if ($firstClass && ! $demoUser->classes()->where('class_id', $firstClass->id)->exists()) {
            $demoUser->classes()->attach($firstClass->id);
        }
    }
}
