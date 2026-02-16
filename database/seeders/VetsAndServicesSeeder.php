<?php

namespace Database\Seeders;

use App\Models\ServiceType;
use App\Models\User;
use App\Models\VeterinarianProfile;
use App\Models\VetSchedule;
use App\Models\VetService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class VetsAndServicesSeeder extends Seeder
{
    public function run(): void
    {
        // Clear existing data (be careful with foreign key constraints)
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Delete vet-related data first
        VetSchedule::truncate();
        VetService::truncate();
        VeterinarianProfile::truncate();

        // Delete vet users
        User::where('role', 'vet')->delete();

        // Delete existing services
        ServiceType::truncate();

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Create Services with Categories
        $services = [
            // Consultation Services
            [
                'name' => 'General Consultation',
                'category' => 'Consultation',
                'description' => 'Complete health checkup and consultation for your pet. Includes physical examination, vital signs check, and health assessment.',
                'image' => 'services/consultation.jpg',
                'duration_minutes' => 30,
                'fee' => 1500.00,
                'is_active' => true,
            ],
            [
                'name' => 'Follow-up Consultation',
                'category' => 'Consultation',
                'description' => 'Follow-up visit to monitor your pet\'s recovery and progress after initial treatment.',
                'image' => 'services/consultation.jpg',
                'duration_minutes' => 20,
                'fee' => 800.00,
                'is_active' => true,
            ],
            [
                'name' => 'Senior Pet Wellness Check',
                'category' => 'Consultation',
                'description' => 'Comprehensive health assessment for senior pets (7+ years) including joint evaluation and age-related concerns.',
                'image' => 'services/consultation.jpg',
                'duration_minutes' => 45,
                'fee' => 2500.00,
                'is_active' => true,
            ],

            // Vaccination Services
            [
                'name' => 'Rabies Vaccination',
                'category' => 'Vaccination',
                'description' => 'Essential rabies vaccination for dogs and cats. Valid certificate provided for travel and licensing.',
                'image' => 'services/vaccination.jpg',
                'duration_minutes' => 15,
                'fee' => 1200.00,
                'is_active' => true,
            ],
            [
                'name' => 'DHPP Vaccine (Dogs)',
                'category' => 'Vaccination',
                'description' => 'Combination vaccine protecting against Distemper, Hepatitis, Parvovirus, and Parainfluenza.',
                'image' => 'services/vaccination.jpg',
                'duration_minutes' => 15,
                'fee' => 1800.00,
                'is_active' => true,
            ],
            [
                'name' => 'FVRCP Vaccine (Cats)',
                'category' => 'Vaccination',
                'description' => 'Core vaccine for cats protecting against Feline Viral Rhinotracheitis, Calicivirus, and Panleukopenia.',
                'image' => 'services/vaccination.jpg',
                'duration_minutes' => 15,
                'fee' => 1600.00,
                'is_active' => true,
            ],
            [
                'name' => 'Puppy/Kitten Vaccination Package',
                'category' => 'Vaccination',
                'description' => 'Complete vaccination series for puppies and kittens. Includes all essential vaccines and health check.',
                'image' => 'services/vaccination.jpg',
                'duration_minutes' => 30,
                'fee' => 4500.00,
                'is_active' => true,
            ],

            // Grooming Services
            [
                'name' => 'Full Grooming - Small Pet',
                'category' => 'Grooming',
                'description' => 'Complete grooming service for small pets (up to 10kg). Includes bath, haircut, nail trim, and ear cleaning.',
                'image' => 'services/grooming.jpg',
                'duration_minutes' => 60,
                'fee' => 2000.00,
                'is_active' => true,
            ],
            [
                'name' => 'Full Grooming - Medium Pet',
                'category' => 'Grooming',
                'description' => 'Complete grooming service for medium pets (10-25kg). Includes bath, haircut, nail trim, and ear cleaning.',
                'image' => 'services/grooming.jpg',
                'duration_minutes' => 90,
                'fee' => 3000.00,
                'is_active' => true,
            ],
            [
                'name' => 'Full Grooming - Large Pet',
                'category' => 'Grooming',
                'description' => 'Complete grooming service for large pets (25kg+). Includes bath, haircut, nail trim, and ear cleaning.',
                'image' => 'services/grooming.jpg',
                'duration_minutes' => 120,
                'fee' => 4000.00,
                'is_active' => true,
            ],
            [
                'name' => 'Bath & Brush Only',
                'category' => 'Grooming',
                'description' => 'Basic bathing and brushing service. Perfect for pets that need regular cleaning without a full groom.',
                'image' => 'services/grooming.jpg',
                'duration_minutes' => 45,
                'fee' => 1200.00,
                'is_active' => true,
            ],

            // Surgery Services
            [
                'name' => 'Spay/Neuter Surgery',
                'category' => 'Surgery',
                'description' => 'Safe and professional spaying (female) or neutering (male) surgery. Includes pre-surgery consultation and post-op care instructions.',
                'image' => 'services/surgery.jpg',
                'duration_minutes' => 120,
                'fee' => 8500.00,
                'is_active' => true,
            ],
            [
                'name' => 'Tumor Removal',
                'category' => 'Surgery',
                'description' => 'Surgical removal of tumors and growths. Price varies based on size and location. Consultation required first.',
                'image' => 'services/surgery.jpg',
                'duration_minutes' => 180,
                'fee' => 15000.00,
                'is_active' => true,
            ],
            [
                'name' => 'Wound Repair Surgery',
                'category' => 'Surgery',
                'description' => 'Surgical treatment for wounds, lacerations, and injuries requiring stitches.',
                'image' => 'services/surgery.jpg',
                'duration_minutes' => 60,
                'fee' => 5000.00,
                'is_active' => true,
            ],

            // Dental Services
            [
                'name' => 'Dental Cleaning',
                'category' => 'Dental',
                'description' => 'Professional dental cleaning and scaling under anesthesia. Includes dental examination and polishing.',
                'image' => 'services/dental.jpg',
                'duration_minutes' => 90,
                'fee' => 6000.00,
                'is_active' => true,
            ],
            [
                'name' => 'Tooth Extraction',
                'category' => 'Dental',
                'description' => 'Extraction of damaged or infected teeth. Price per tooth, anesthesia included.',
                'image' => 'services/dental.jpg',
                'duration_minutes' => 60,
                'fee' => 3500.00,
                'is_active' => true,
            ],
            [
                'name' => 'Dental Checkup',
                'category' => 'Dental',
                'description' => 'Comprehensive dental examination to assess oral health and identify any issues.',
                'image' => 'services/dental.jpg',
                'duration_minutes' => 20,
                'fee' => 1000.00,
                'is_active' => true,
            ],

            // Laboratory Services
            [
                'name' => 'Blood Test - Complete Panel',
                'category' => 'Laboratory',
                'description' => 'Comprehensive blood work including CBC, chemistry panel, and organ function tests.',
                'image' => 'services/lab-tests.jpg',
                'duration_minutes' => 30,
                'fee' => 3500.00,
                'is_active' => true,
            ],
            [
                'name' => 'Urinalysis',
                'category' => 'Laboratory',
                'description' => 'Complete urine analysis to check kidney function and detect infections.',
                'image' => 'services/lab-tests.jpg',
                'duration_minutes' => 20,
                'fee' => 1500.00,
                'is_active' => true,
            ],
            [
                'name' => 'X-Ray/Radiography',
                'category' => 'Laboratory',
                'description' => 'Digital X-ray imaging for diagnosis of bone fractures, foreign objects, and internal issues.',
                'image' => 'services/lab-tests.jpg',
                'duration_minutes' => 30,
                'fee' => 4000.00,
                'is_active' => true,
            ],

            // Preventive Care
            [
                'name' => 'Deworming Treatment',
                'category' => 'Preventive Care',
                'description' => 'Internal parasite treatment and prevention. Recommended every 3 months for optimal health.',
                'image' => 'services/deworming.jpg',
                'duration_minutes' => 15,
                'fee' => 800.00,
                'is_active' => true,
            ],
            [
                'name' => 'Flea & Tick Treatment',
                'category' => 'Preventive Care',
                'description' => 'Professional flea and tick treatment with long-lasting protection.',
                'image' => 'services/deworming.jpg',
                'duration_minutes' => 20,
                'fee' => 1200.00,
                'is_active' => true,
            ],
            [
                'name' => 'Microchipping',
                'category' => 'Preventive Care',
                'description' => 'Permanent identification microchip implantation. Includes registration in national database.',
                'image' => 'services/deworming.jpg',
                'duration_minutes' => 15,
                'fee' => 2500.00,
                'is_active' => true,
            ],

            // Emergency Services
            [
                'name' => 'Emergency Consultation',
                'category' => 'Emergency',
                'description' => 'Urgent care consultation for emergency situations. Available during clinic hours.',
                'image' => 'services/emergency.jpg',
                'duration_minutes' => 45,
                'fee' => 3000.00,
                'is_active' => true,
            ],
            [
                'name' => 'Emergency Stabilization',
                'category' => 'Emergency',
                'description' => 'Initial emergency treatment and stabilization for critically ill or injured pets.',
                'image' => 'services/emergency.jpg',
                'duration_minutes' => 60,
                'fee' => 5000.00,
                'is_active' => true,
            ],
        ];

        $createdServices = [];
        foreach ($services as $service) {
            $createdServices[] = ServiceType::create($service);
        }

        // Create Veterinarians
        $vets = [
            [
                'user' => [
                    'name' => 'Dr. Amal Perera',
                    'email' => 'dr.amal@petcare.lk',
                    'password' => Hash::make('password'),
                    'phone' => '077 123 4567',
                    'role' => 'vet',
                    'is_active' => true,
                    'email_verified_at' => now(),
                ],
                'profile' => [
                    'slvc_registration_number' => 'SLVC-2015-1234',
                    'nic_number' => '851234567V',
                    'specialization' => 'Small Animal Medicine',
                    'qualifications' => 'BVSc (University of Peradeniya), MVSc (Small Animal Medicine)',
                    'years_of_experience' => 10,
                    'profile_photo' => 'vets/vet-1.jpg',
                ],
                'services' => ['General Consultation', 'Follow-up Consultation', 'Senior Pet Wellness Check', 'Rabies Vaccination', 'DHPP Vaccine (Dogs)', 'FVRCP Vaccine (Cats)', 'Deworming Treatment', 'Flea & Tick Treatment'],
            ],
            [
                'user' => [
                    'name' => 'Dr. Kumari Silva',
                    'email' => 'dr.kumari@petcare.lk',
                    'password' => Hash::make('password'),
                    'phone' => '077 234 5678',
                    'role' => 'vet',
                    'is_active' => true,
                    'email_verified_at' => now(),
                ],
                'profile' => [
                    'slvc_registration_number' => 'SLVC-2012-0892',
                    'nic_number' => '827654321V',
                    'specialization' => 'Veterinary Surgery',
                    'qualifications' => 'BVSc (University of Peradeniya), MS (Veterinary Surgery - UK)',
                    'years_of_experience' => 13,
                    'profile_photo' => 'vets/vet-2.jpg',
                ],
                'services' => ['General Consultation', 'Spay/Neuter Surgery', 'Tumor Removal', 'Wound Repair Surgery', 'Emergency Consultation', 'Emergency Stabilization'],
            ],
            [
                'user' => [
                    'name' => 'Dr. Rashid Fernando',
                    'email' => 'dr.rashid@petcare.lk',
                    'password' => Hash::make('password'),
                    'phone' => '077 345 6789',
                    'role' => 'vet',
                    'is_active' => true,
                    'email_verified_at' => now(),
                ],
                'profile' => [
                    'slvc_registration_number' => 'SLVC-2018-2456',
                    'nic_number' => '901234567V',
                    'specialization' => 'Veterinary Dentistry',
                    'qualifications' => 'BVSc (University of Peradeniya), Diploma in Veterinary Dentistry',
                    'years_of_experience' => 7,
                    'profile_photo' => 'vets/vet-3.jpg',
                ],
                'services' => ['General Consultation', 'Dental Cleaning', 'Tooth Extraction', 'Dental Checkup', 'Puppy/Kitten Vaccination Package', 'Microchipping'],
            ],
            [
                'user' => [
                    'name' => 'Dr. Nishani Jayawardena',
                    'email' => 'dr.nishani@petcare.lk',
                    'password' => Hash::make('password'),
                    'phone' => '077 456 7890',
                    'role' => 'vet',
                    'is_active' => true,
                    'email_verified_at' => now(),
                ],
                'profile' => [
                    'slvc_registration_number' => 'SLVC-2016-1789',
                    'nic_number' => '887654321V',
                    'specialization' => 'Diagnostic Medicine & Imaging',
                    'qualifications' => 'BVSc (University of Peradeniya), Certificate in Veterinary Ultrasonography',
                    'years_of_experience' => 9,
                    'profile_photo' => 'vets/vet-4.jpg',
                ],
                'services' => ['General Consultation', 'Blood Test - Complete Panel', 'Urinalysis', 'X-Ray/Radiography', 'Follow-up Consultation', 'Senior Pet Wellness Check'],
            ],
        ];

        foreach ($vets as $vetData) {
            // Create user
            $user = User::create($vetData['user']);

            // Create profile
            $vetData['profile']['user_id'] = $user->id;
            VeterinarianProfile::create($vetData['profile']);

            // Assign services
            foreach ($vetData['services'] as $serviceName) {
                $service = ServiceType::where('name', $serviceName)->first();
                if ($service) {
                    VetService::create([
                        'vet_id' => $user->id,
                        'service_type_id' => $service->id,
                        'is_active' => true,
                    ]);
                }
            }

            // Create schedule (Monday to Saturday, 9 AM to 5 PM)
            for ($day = 1; $day <= 6; $day++) { // 1 = Monday, 6 = Saturday
                VetSchedule::create([
                    'vet_id' => $user->id,
                    'day_of_week' => $day,
                    'is_working' => true,
                    'start_time' => '09:00:00',
                    'end_time' => '17:00:00',
                ]);
            }

            // Sunday off
            VetSchedule::create([
                'vet_id' => $user->id,
                'day_of_week' => 0, // Sunday
                'is_working' => false,
                'start_time' => null,
                'end_time' => null,
            ]);
        }

        $this->command->info('Created ' . count($services) . ' services in ' . count(array_unique(array_column($services, 'category'))) . ' categories');
        $this->command->info('Created ' . count($vets) . ' veterinarians with profiles and schedules');
    }
}
