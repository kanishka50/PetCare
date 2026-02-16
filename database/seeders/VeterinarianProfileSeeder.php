<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class VeterinarianProfileSeeder extends Seeder
{
    public function run(): void
    {
        $vets = User::where('role', 'vet')->get();

        $vetProfiles = [
            'dr.saman@petcareshop.lk' => [
                'slvc_registration_number' => 'SLVC-2015-1234',
                'nic_number' => '198512345678',
                'specialization' => 'Small Animal Medicine',
                'qualifications' => 'BVSc (Peradeniya), MVSc (Small Animal Medicine)',
                'years_of_experience' => 12,
            ],
            'dr.anjali@petcareshop.lk' => [
                'slvc_registration_number' => 'SLVC-2018-2345',
                'nic_number' => '199023456789',
                'specialization' => 'Surgery & Orthopedics',
                'qualifications' => 'BVSc (Peradeniya), Diploma in Veterinary Surgery (India)',
                'years_of_experience' => 8,
            ],
            'dr.ravi@petcareshop.lk' => [
                'slvc_registration_number' => 'SLVC-2020-3456',
                'nic_number' => '199534567890',
                'specialization' => 'Dermatology & Allergies',
                'qualifications' => 'BVSc (Peradeniya), Certificate in Veterinary Dermatology',
                'years_of_experience' => 5,
            ],
        ];

        foreach ($vets as $vet) {
            if (isset($vetProfiles[$vet->email])) {
                $profile = $vetProfiles[$vet->email];

                DB::table('veterinarian_profiles')->updateOrInsert(
                    ['user_id' => $vet->id],
                    array_merge($profile, [
                        'user_id' => $vet->id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ])
                );
            }
        }
    }
}
