<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class PetSeeder extends Seeder
{
    public function run(): void
    {
        $customers = User::where('role', 'customer')->get();

        // species must be lowercase enum: dog, cat, bird, fish, rabbit, other
        // notes column is 'special_notes' in the schema
        $pets = [
            'dilshan@example.com' => [
                [
                    'name' => 'Bruno',
                    'species' => 'dog',
                    'breed' => 'German Shepherd',
                    'date_of_birth' => '2021-03-15',
                    'gender' => 'male',
                    'weight' => 32.5,
                    'color' => 'Black and Tan',
                    'microchip_number' => 'SL-2021-DOG-001234',
                    'special_notes' => 'Friendly but protective. Good with children.',
                ],
                [
                    'name' => 'Milo',
                    'species' => 'cat',
                    'breed' => 'Persian',
                    'date_of_birth' => '2022-07-20',
                    'gender' => 'male',
                    'weight' => 4.2,
                    'color' => 'White',
                    'microchip_number' => 'SL-2022-CAT-005678',
                    'special_notes' => 'Indoor cat. Requires regular grooming.',
                ],
            ],
            'sachini@example.com' => [
                [
                    'name' => 'Luna',
                    'species' => 'dog',
                    'breed' => 'Golden Retriever',
                    'date_of_birth' => '2020-11-08',
                    'gender' => 'female',
                    'weight' => 28.0,
                    'color' => 'Golden',
                    'microchip_number' => 'SL-2020-DOG-002345',
                    'special_notes' => 'Very friendly and active. Loves swimming.',
                ],
            ],
            'kasun@example.com' => [
                [
                    'name' => 'Simba',
                    'species' => 'cat',
                    'breed' => 'British Shorthair',
                    'date_of_birth' => '2023-01-12',
                    'gender' => 'male',
                    'weight' => 5.1,
                    'color' => 'Blue Grey',
                    'microchip_number' => null,
                    'special_notes' => 'Calm temperament. Indoor cat.',
                ],
                [
                    'name' => 'Rocky',
                    'species' => 'dog',
                    'breed' => 'Rottweiler',
                    'date_of_birth' => '2019-06-25',
                    'gender' => 'male',
                    'weight' => 45.0,
                    'color' => 'Black and Mahogany',
                    'microchip_number' => 'SL-2019-DOG-003456',
                    'special_notes' => 'Well trained guard dog. Needs experienced handler.',
                ],
            ],
            'nimali@example.com' => [
                [
                    'name' => 'Bella',
                    'species' => 'dog',
                    'breed' => 'Labrador Retriever',
                    'date_of_birth' => '2022-02-28',
                    'gender' => 'female',
                    'weight' => 25.5,
                    'color' => 'Chocolate',
                    'microchip_number' => 'SL-2022-DOG-004567',
                    'special_notes' => 'Playful and energetic. Good with other pets.',
                ],
                [
                    'name' => 'Coco',
                    'species' => 'bird',
                    'breed' => 'Cockatiel',
                    'date_of_birth' => '2023-05-10',
                    'gender' => 'female',
                    'weight' => 0.09,
                    'color' => 'Grey with Yellow',
                    'microchip_number' => null,
                    'special_notes' => 'Loves to whistle. Can say a few words.',
                ],
            ],
        ];

        foreach ($customers as $customer) {
            if (isset($pets[$customer->email])) {
                foreach ($pets[$customer->email] as $pet) {
                    DB::table('pets')->updateOrInsert(
                        [
                            'owner_id' => $customer->id,
                            'name' => $pet['name'],
                        ],
                        array_merge($pet, [
                            'owner_id' => $customer->id,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ])
                    );
                }
            }
        }
    }
}
