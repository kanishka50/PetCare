<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServiceTypeSeeder extends Seeder
{
    public function run(): void
    {
        $serviceTypes = [
            [
                'name' => 'General Checkup',
                'description' => 'Comprehensive health examination for your pet including weight check, temperature, heart rate, and overall wellness assessment.',
                'duration_minutes' => 30,
                'fee' => 1500.00,
                'is_active' => true,
            ],
            [
                'name' => 'Vaccination',
                'description' => 'Essential vaccinations for dogs and cats including rabies, distemper, parvovirus, and other preventive immunizations.',
                'duration_minutes' => 20,
                'fee' => 2500.00,
                'is_active' => true,
            ],
            [
                'name' => 'Dental Checkup',
                'description' => 'Oral health examination including teeth cleaning, tartar removal, and dental health assessment.',
                'duration_minutes' => 45,
                'fee' => 3500.00,
                'is_active' => true,
            ],
            [
                'name' => 'Skin Treatment',
                'description' => 'Diagnosis and treatment of skin conditions, allergies, infections, and parasitic issues.',
                'duration_minutes' => 30,
                'fee' => 2000.00,
                'is_active' => true,
            ],
            [
                'name' => 'Emergency Care',
                'description' => 'Urgent medical attention for accidents, sudden illness, or critical health situations.',
                'duration_minutes' => 60,
                'fee' => 5000.00,
                'is_active' => true,
            ],
            [
                'name' => 'Surgery Consultation',
                'description' => 'Pre-surgical assessment and consultation for planned surgical procedures.',
                'duration_minutes' => 45,
                'fee' => 3000.00,
                'is_active' => true,
            ],
            [
                'name' => 'Spay/Neuter Consultation',
                'description' => 'Consultation for spaying or neutering procedures including pre-operative assessment.',
                'duration_minutes' => 30,
                'fee' => 2000.00,
                'is_active' => true,
            ],
            [
                'name' => 'Deworming',
                'description' => 'Internal parasite treatment and prevention for puppies, kittens, and adult pets.',
                'duration_minutes' => 15,
                'fee' => 1000.00,
                'is_active' => true,
            ],
            [
                'name' => 'X-Ray & Imaging',
                'description' => 'Diagnostic imaging services including X-rays for bone, chest, and abdominal examinations.',
                'duration_minutes' => 45,
                'fee' => 4500.00,
                'is_active' => true,
            ],
            [
                'name' => 'Laboratory Tests',
                'description' => 'Blood tests, urinalysis, and other diagnostic laboratory examinations.',
                'duration_minutes' => 30,
                'fee' => 3500.00,
                'is_active' => true,
            ],
        ];

        foreach ($serviceTypes as $service) {
            DB::table('service_types')->updateOrInsert(
                ['name' => $service['name']],
                array_merge($service, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}
