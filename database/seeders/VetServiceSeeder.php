<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\ServiceType;

class VetServiceSeeder extends Seeder
{
    public function run(): void
    {
        $vets = User::where('role', 'vet')->get();
        $services = ServiceType::pluck('id', 'name');

        // Assign services to each vet based on their specialization
        $vetServices = [
            'dr.saman@petcareshop.lk' => [
                'General Checkup',
                'Vaccination',
                'Deworming',
                'Laboratory Tests',
                'Emergency Care',
            ],
            'dr.anjali@petcareshop.lk' => [
                'General Checkup',
                'Surgery Consultation',
                'Spay/Neuter Consultation',
                'X-Ray & Imaging',
                'Emergency Care',
            ],
            'dr.ravi@petcareshop.lk' => [
                'General Checkup',
                'Skin Treatment',
                'Vaccination',
                'Laboratory Tests',
                'Dental Checkup',
            ],
        ];

        foreach ($vets as $vet) {
            if (isset($vetServices[$vet->email])) {
                foreach ($vetServices[$vet->email] as $serviceName) {
                    if (isset($services[$serviceName])) {
                        DB::table('vet_services')->updateOrInsert(
                            [
                                'vet_id' => $vet->id,
                                'service_type_id' => $services[$serviceName],
                            ],
                            [
                                'vet_id' => $vet->id,
                                'service_type_id' => $services[$serviceName],
                                'is_active' => true,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]
                        );
                    }
                }
            }
        }
    }
}
