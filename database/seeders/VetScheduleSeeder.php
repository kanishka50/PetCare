<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class VetScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $vets = User::where('role', 'vet')->get();

        // Standard schedules for each vet (no max_appointments column in this schema)
        $schedules = [
            // Dr. Saman - Works Mon-Fri, morning shift
            'dr.saman@petcareshop.lk' => [
                ['day_of_week' => 1, 'is_working' => true, 'start_time' => '08:00:00', 'end_time' => '14:00:00'],
                ['day_of_week' => 2, 'is_working' => true, 'start_time' => '08:00:00', 'end_time' => '14:00:00'],
                ['day_of_week' => 3, 'is_working' => true, 'start_time' => '08:00:00', 'end_time' => '14:00:00'],
                ['day_of_week' => 4, 'is_working' => true, 'start_time' => '08:00:00', 'end_time' => '14:00:00'],
                ['day_of_week' => 5, 'is_working' => true, 'start_time' => '08:00:00', 'end_time' => '14:00:00'],
                ['day_of_week' => 6, 'is_working' => false, 'start_time' => null, 'end_time' => null],
                ['day_of_week' => 0, 'is_working' => false, 'start_time' => null, 'end_time' => null],
            ],
            // Dr. Anjali - Works Mon-Sat, afternoon shift
            'dr.anjali@petcareshop.lk' => [
                ['day_of_week' => 1, 'is_working' => true, 'start_time' => '14:00:00', 'end_time' => '20:00:00'],
                ['day_of_week' => 2, 'is_working' => true, 'start_time' => '14:00:00', 'end_time' => '20:00:00'],
                ['day_of_week' => 3, 'is_working' => true, 'start_time' => '14:00:00', 'end_time' => '20:00:00'],
                ['day_of_week' => 4, 'is_working' => true, 'start_time' => '14:00:00', 'end_time' => '20:00:00'],
                ['day_of_week' => 5, 'is_working' => true, 'start_time' => '14:00:00', 'end_time' => '20:00:00'],
                ['day_of_week' => 6, 'is_working' => true, 'start_time' => '09:00:00', 'end_time' => '15:00:00'],
                ['day_of_week' => 0, 'is_working' => false, 'start_time' => null, 'end_time' => null],
            ],
            // Dr. Ravi - Works Tue-Sat, full day
            'dr.ravi@petcareshop.lk' => [
                ['day_of_week' => 1, 'is_working' => false, 'start_time' => null, 'end_time' => null],
                ['day_of_week' => 2, 'is_working' => true, 'start_time' => '09:00:00', 'end_time' => '17:00:00'],
                ['day_of_week' => 3, 'is_working' => true, 'start_time' => '09:00:00', 'end_time' => '17:00:00'],
                ['day_of_week' => 4, 'is_working' => true, 'start_time' => '09:00:00', 'end_time' => '17:00:00'],
                ['day_of_week' => 5, 'is_working' => true, 'start_time' => '09:00:00', 'end_time' => '17:00:00'],
                ['day_of_week' => 6, 'is_working' => true, 'start_time' => '09:00:00', 'end_time' => '13:00:00'],
                ['day_of_week' => 0, 'is_working' => false, 'start_time' => null, 'end_time' => null],
            ],
        ];

        foreach ($vets as $vet) {
            if (isset($schedules[$vet->email])) {
                foreach ($schedules[$vet->email] as $schedule) {
                    DB::table('vet_schedules')->updateOrInsert(
                        [
                            'vet_id' => $vet->id,
                            'day_of_week' => $schedule['day_of_week'],
                        ],
                        array_merge($schedule, [
                            'vet_id' => $vet->id,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ])
                    );
                }
            }
        }
    }
}
