<?php

namespace Database\Seeders;

use App\Models\Medicine;
use App\Models\MedicineCategory;
use App\Models\MedicineVariant;
use Illuminate\Database\Seeder;

class MedicineSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Medicine Categories
        $categories = [
            [
                'name' => 'Antibiotics',
                'slug' => 'antibiotics',
                'description' => 'Medicines used to treat bacterial infections in pets',
                'sort_order' => 1,
            ],
            [
                'name' => 'Vaccines',
                'slug' => 'vaccines',
                'description' => 'Preventive vaccines for dogs, cats, and other pets',
                'sort_order' => 2,
            ],
            [
                'name' => 'Anti-Parasitic',
                'slug' => 'anti-parasitic',
                'description' => 'Treatments for internal and external parasites (worms, fleas, ticks)',
                'sort_order' => 3,
            ],
            [
                'name' => 'Pain Relief',
                'slug' => 'pain-relief',
                'description' => 'Pain management and anti-inflammatory medications',
                'sort_order' => 4,
            ],
            [
                'name' => 'Vitamins & Supplements',
                'slug' => 'vitamins-supplements',
                'description' => 'Nutritional supplements and vitamins for pets',
                'sort_order' => 5,
            ],
            [
                'name' => 'Skin & Wound Care',
                'slug' => 'skin-wound-care',
                'description' => 'Topical treatments for skin conditions and wounds',
                'sort_order' => 6,
            ],
            [
                'name' => 'Digestive Health',
                'slug' => 'digestive-health',
                'description' => 'Medications for digestive issues and gastrointestinal health',
                'sort_order' => 7,
            ],
            [
                'name' => 'Eye & Ear Care',
                'slug' => 'eye-ear-care',
                'description' => 'Treatments for eye and ear infections and conditions',
                'sort_order' => 8,
            ],
        ];

        foreach ($categories as $categoryData) {
            MedicineCategory::updateOrCreate(
                ['slug' => $categoryData['slug']],
                $categoryData
            );
        }

        $this->command->info('Medicine categories created successfully!');

        // Create Medicines with Variants
        $medicines = [
            // Antibiotics
            [
                'category' => 'antibiotics',
                'name' => 'Amoxicillin',
                'generic_name' => 'Amoxicillin Trihydrate',
                'dosage_form' => 'tablet',
                'strength' => '250mg',
                'manufacturer' => 'VetPharma',
                'requires_prescription' => true,
                'storage_conditions' => 'Store below 25°C in a dry place',
                'description' => 'Broad-spectrum antibiotic for bacterial infections in dogs and cats',
                'variants' => [
                    ['name' => 'Strip of 10', 'pack_size' => 10, 'unit' => 'tablets', 'unit_price' => 40, 'unit_cost' => 25],
                    ['name' => 'Bottle of 100', 'pack_size' => 100, 'unit' => 'tablets', 'unit_price' => 35, 'unit_cost' => 22],
                ],
            ],
            [
                'category' => 'antibiotics',
                'name' => 'Cephalexin',
                'generic_name' => 'Cephalexin Monohydrate',
                'dosage_form' => 'capsule',
                'strength' => '500mg',
                'manufacturer' => 'PetMed Labs',
                'requires_prescription' => true,
                'storage_conditions' => 'Store below 30°C',
                'description' => 'First-generation cephalosporin antibiotic for skin and soft tissue infections',
                'variants' => [
                    ['name' => 'Strip of 10', 'pack_size' => 10, 'unit' => 'capsules', 'unit_price' => 65, 'unit_cost' => 45],
                ],
            ],
            [
                'category' => 'antibiotics',
                'name' => 'Metronidazole',
                'generic_name' => 'Metronidazole',
                'dosage_form' => 'tablet',
                'strength' => '400mg',
                'manufacturer' => 'VetPharma',
                'requires_prescription' => true,
                'storage_conditions' => 'Store in cool, dry place',
                'description' => 'Antibiotic and antiprotozoal for gastrointestinal infections',
                'variants' => [
                    ['name' => 'Strip of 10', 'pack_size' => 10, 'unit' => 'tablets', 'unit_price' => 30, 'unit_cost' => 18],
                ],
            ],

            // Vaccines
            [
                'category' => 'vaccines',
                'name' => 'Rabies Vaccine',
                'generic_name' => 'Rabies Virus Vaccine (Inactivated)',
                'dosage_form' => 'injection',
                'strength' => '1ml',
                'manufacturer' => 'BioVet International',
                'requires_prescription' => true,
                'storage_conditions' => 'Refrigerate at 2-8°C. Do not freeze.',
                'description' => 'Inactivated rabies vaccine for dogs and cats',
                'variants' => [
                    ['name' => 'Single Dose', 'pack_size' => 1, 'unit' => 'vials', 'unit_price' => 850, 'unit_cost' => 600],
                    ['name' => 'Pack of 10', 'pack_size' => 10, 'unit' => 'vials', 'unit_price' => 800, 'unit_cost' => 550],
                ],
            ],
            [
                'category' => 'vaccines',
                'name' => 'DHPP Vaccine',
                'generic_name' => 'Canine Distemper-Hepatitis-Parvo-Parainfluenza',
                'dosage_form' => 'injection',
                'strength' => '1ml',
                'manufacturer' => 'BioVet International',
                'requires_prescription' => true,
                'storage_conditions' => 'Refrigerate at 2-8°C',
                'description' => '5-in-1 vaccine for dogs against Distemper, Hepatitis, Parvovirus, Parainfluenza',
                'variants' => [
                    ['name' => 'Single Dose', 'pack_size' => 1, 'unit' => 'vials', 'unit_price' => 1200, 'unit_cost' => 850],
                ],
            ],
            [
                'category' => 'vaccines',
                'name' => 'FVRCP Vaccine',
                'generic_name' => 'Feline Viral Rhinotracheitis-Calicivirus-Panleukopenia',
                'dosage_form' => 'injection',
                'strength' => '1ml',
                'manufacturer' => 'FeliVax',
                'requires_prescription' => true,
                'storage_conditions' => 'Refrigerate at 2-8°C',
                'description' => '3-in-1 vaccine for cats against common viral diseases',
                'variants' => [
                    ['name' => 'Single Dose', 'pack_size' => 1, 'unit' => 'vials', 'unit_price' => 950, 'unit_cost' => 700],
                ],
            ],

            // Anti-Parasitic
            [
                'category' => 'anti-parasitic',
                'name' => 'Ivermectin',
                'generic_name' => 'Ivermectin',
                'dosage_form' => 'tablet',
                'strength' => '3mg',
                'manufacturer' => 'ParaGuard Vet',
                'requires_prescription' => true,
                'storage_conditions' => 'Store below 30°C',
                'description' => 'Broad-spectrum antiparasitic for internal and external parasites',
                'variants' => [
                    ['name' => 'Strip of 4', 'pack_size' => 4, 'unit' => 'tablets', 'unit_price' => 150, 'unit_cost' => 100],
                ],
            ],
            [
                'category' => 'anti-parasitic',
                'name' => 'Praziquantel',
                'generic_name' => 'Praziquantel',
                'dosage_form' => 'tablet',
                'strength' => '50mg',
                'manufacturer' => 'WormFree Labs',
                'requires_prescription' => true,
                'storage_conditions' => 'Store in cool, dry place',
                'description' => 'Dewormer for tapeworms in dogs and cats',
                'variants' => [
                    ['name' => 'Strip of 10', 'pack_size' => 10, 'unit' => 'tablets', 'unit_price' => 85, 'unit_cost' => 55],
                ],
            ],
            [
                'category' => 'anti-parasitic',
                'name' => 'Fipronil Spot-On',
                'generic_name' => 'Fipronil 10%',
                'dosage_form' => 'solution',
                'strength' => '0.67ml',
                'manufacturer' => 'FleaAway',
                'requires_prescription' => false,
                'storage_conditions' => 'Store below 25°C away from direct sunlight',
                'description' => 'Topical flea and tick treatment for dogs (small)',
                'variants' => [
                    ['name' => 'Single Pipette', 'pack_size' => 1, 'unit' => 'pipettes', 'unit_price' => 450, 'unit_cost' => 300],
                    ['name' => 'Pack of 3', 'pack_size' => 3, 'unit' => 'pipettes', 'unit_price' => 400, 'unit_cost' => 280],
                ],
            ],

            // Pain Relief
            [
                'category' => 'pain-relief',
                'name' => 'Meloxicam',
                'generic_name' => 'Meloxicam',
                'dosage_form' => 'suspension',
                'strength' => '1.5mg/ml',
                'manufacturer' => 'PainEase Vet',
                'requires_prescription' => true,
                'storage_conditions' => 'Store below 25°C',
                'description' => 'NSAID for pain and inflammation in dogs',
                'variants' => [
                    ['name' => 'Bottle 30ml', 'pack_size' => 30, 'unit' => 'ml', 'unit_price' => 35, 'unit_cost' => 22],
                    ['name' => 'Bottle 100ml', 'pack_size' => 100, 'unit' => 'ml', 'unit_price' => 30, 'unit_cost' => 18],
                ],
            ],
            [
                'category' => 'pain-relief',
                'name' => 'Tramadol',
                'generic_name' => 'Tramadol Hydrochloride',
                'dosage_form' => 'tablet',
                'strength' => '50mg',
                'manufacturer' => 'VetPharma',
                'requires_prescription' => true,
                'storage_conditions' => 'Store in cool, dry place',
                'description' => 'Opioid analgesic for moderate to severe pain',
                'variants' => [
                    ['name' => 'Strip of 10', 'pack_size' => 10, 'unit' => 'tablets', 'unit_price' => 55, 'unit_cost' => 35],
                ],
            ],

            // Vitamins & Supplements
            [
                'category' => 'vitamins-supplements',
                'name' => 'Pet Multivitamin',
                'generic_name' => 'Multivitamin Complex',
                'dosage_form' => 'tablet',
                'strength' => '500mg',
                'manufacturer' => 'NutriPet',
                'requires_prescription' => false,
                'storage_conditions' => 'Store in cool, dry place',
                'description' => 'Daily multivitamin supplement for dogs and cats',
                'variants' => [
                    ['name' => 'Bottle of 60', 'pack_size' => 60, 'unit' => 'tablets', 'unit_price' => 25, 'unit_cost' => 15],
                    ['name' => 'Bottle of 120', 'pack_size' => 120, 'unit' => 'tablets', 'unit_price' => 22, 'unit_cost' => 13],
                ],
            ],
            [
                'category' => 'vitamins-supplements',
                'name' => 'Calcium Plus',
                'generic_name' => 'Calcium Carbonate with Vitamin D3',
                'dosage_form' => 'tablet',
                'strength' => '500mg',
                'manufacturer' => 'BoneHealth Vet',
                'requires_prescription' => false,
                'storage_conditions' => 'Store in cool, dry place',
                'description' => 'Calcium supplement for bone health in growing puppies and nursing mothers',
                'variants' => [
                    ['name' => 'Bottle of 100', 'pack_size' => 100, 'unit' => 'tablets', 'unit_price' => 18, 'unit_cost' => 10],
                ],
            ],
            [
                'category' => 'vitamins-supplements',
                'name' => 'Omega-3 Fish Oil',
                'generic_name' => 'Omega-3 Fatty Acids (EPA/DHA)',
                'dosage_form' => 'capsule',
                'strength' => '1000mg',
                'manufacturer' => 'CoatShine',
                'requires_prescription' => false,
                'storage_conditions' => 'Store in refrigerator after opening',
                'description' => 'Fish oil supplement for healthy skin and coat',
                'variants' => [
                    ['name' => 'Bottle of 60', 'pack_size' => 60, 'unit' => 'capsules', 'unit_price' => 35, 'unit_cost' => 22],
                ],
            ],

            // Skin & Wound Care
            [
                'category' => 'skin-wound-care',
                'name' => 'Chlorhexidine Solution',
                'generic_name' => 'Chlorhexidine Gluconate 4%',
                'dosage_form' => 'solution',
                'strength' => '4%',
                'manufacturer' => 'CleanPet',
                'requires_prescription' => false,
                'storage_conditions' => 'Store at room temperature',
                'description' => 'Antiseptic solution for wound cleaning and disinfection',
                'variants' => [
                    ['name' => 'Bottle 100ml', 'pack_size' => 100, 'unit' => 'ml', 'unit_price' => 8, 'unit_cost' => 5],
                    ['name' => 'Bottle 500ml', 'pack_size' => 500, 'unit' => 'ml', 'unit_price' => 6, 'unit_cost' => 3.5],
                ],
            ],
            [
                'category' => 'skin-wound-care',
                'name' => 'Antibacterial Cream',
                'generic_name' => 'Neomycin-Bacitracin',
                'dosage_form' => 'cream',
                'strength' => '15g',
                'manufacturer' => 'DermaCare Vet',
                'requires_prescription' => false,
                'storage_conditions' => 'Store below 25°C',
                'description' => 'Topical antibiotic cream for minor cuts and wounds',
                'variants' => [
                    ['name' => 'Tube 15g', 'pack_size' => 1, 'unit' => 'tubes', 'unit_price' => 320, 'unit_cost' => 200],
                ],
            ],

            // Digestive Health
            [
                'category' => 'digestive-health',
                'name' => 'Probiotic Powder',
                'generic_name' => 'Multi-Strain Probiotic',
                'dosage_form' => 'powder',
                'strength' => '5g sachet',
                'manufacturer' => 'GutHealth',
                'requires_prescription' => false,
                'storage_conditions' => 'Store in cool, dry place',
                'description' => 'Probiotic supplement for digestive health and immunity',
                'variants' => [
                    ['name' => 'Box of 30 sachets', 'pack_size' => 30, 'unit' => 'sachets', 'unit_price' => 45, 'unit_cost' => 28],
                ],
            ],
            [
                'category' => 'digestive-health',
                'name' => 'Antacid Suspension',
                'generic_name' => 'Aluminium Hydroxide-Magnesium Hydroxide',
                'dosage_form' => 'suspension',
                'strength' => '200mg/5ml',
                'manufacturer' => 'DigestEase',
                'requires_prescription' => false,
                'storage_conditions' => 'Shake well before use. Store below 25°C',
                'description' => 'Antacid for stomach upset and acid reflux',
                'variants' => [
                    ['name' => 'Bottle 100ml', 'pack_size' => 100, 'unit' => 'ml', 'unit_price' => 8, 'unit_cost' => 5],
                ],
            ],

            // Eye & Ear Care
            [
                'category' => 'eye-ear-care',
                'name' => 'Eye Drops',
                'generic_name' => 'Ofloxacin 0.3%',
                'dosage_form' => 'drops',
                'strength' => '0.3%',
                'manufacturer' => 'OptiVet',
                'requires_prescription' => true,
                'storage_conditions' => 'Store below 25°C. Discard 28 days after opening.',
                'description' => 'Antibiotic eye drops for bacterial eye infections',
                'variants' => [
                    ['name' => 'Bottle 5ml', 'pack_size' => 5, 'unit' => 'ml', 'unit_price' => 120, 'unit_cost' => 80],
                ],
            ],
            [
                'category' => 'eye-ear-care',
                'name' => 'Ear Cleaner',
                'generic_name' => 'Ear Cleaning Solution',
                'dosage_form' => 'solution',
                'strength' => '100ml',
                'manufacturer' => 'EarCare Plus',
                'requires_prescription' => false,
                'storage_conditions' => 'Store at room temperature',
                'description' => 'Gentle ear cleaning solution for routine ear hygiene',
                'variants' => [
                    ['name' => 'Bottle 100ml', 'pack_size' => 100, 'unit' => 'ml', 'unit_price' => 6, 'unit_cost' => 3.5],
                ],
            ],
            [
                'category' => 'eye-ear-care',
                'name' => 'Ear Drops',
                'generic_name' => 'Clotrimazole-Gentamicin',
                'dosage_form' => 'drops',
                'strength' => '1%/0.3%',
                'manufacturer' => 'EarCare Plus',
                'requires_prescription' => true,
                'storage_conditions' => 'Store below 25°C',
                'description' => 'Antifungal-Antibiotic ear drops for ear infections',
                'variants' => [
                    ['name' => 'Bottle 10ml', 'pack_size' => 10, 'unit' => 'ml', 'unit_price' => 95, 'unit_cost' => 60],
                ],
            ],
        ];

        foreach ($medicines as $medicineData) {
            $category = MedicineCategory::where('slug', $medicineData['category'])->first();

            if (!$category) {
                $this->command->warn("Category not found: {$medicineData['category']}");
                continue;
            }

            $variants = $medicineData['variants'];
            unset($medicineData['variants'], $medicineData['category']);

            $medicine = Medicine::updateOrCreate(
                [
                    'name' => $medicineData['name'],
                    'strength' => $medicineData['strength'],
                ],
                array_merge($medicineData, [
                    'medicine_category_id' => $category->id,
                    'is_active' => true,
                ])
            );

            // Create variants
            foreach ($variants as $variantData) {
                $packPrice = $variantData['unit_price'] * $variantData['pack_size'];
                $packCost = $variantData['unit_cost'] * $variantData['pack_size'];

                MedicineVariant::updateOrCreate(
                    [
                        'medicine_id' => $medicine->id,
                        'variant_name' => $variantData['name'],
                    ],
                    [
                        'pack_size' => $variantData['pack_size'],
                        'unit' => $variantData['unit'],
                        'unit_price' => $variantData['unit_price'],
                        'unit_cost' => $variantData['unit_cost'],
                        'pack_price' => $packPrice,
                        'pack_cost' => $packCost,
                        'stock_quantity' => rand(50, 500), // Random initial stock
                        'reorder_level' => rand(10, 30),
                        'is_active' => true,
                    ]
                );
            }

            $this->command->info("Created medicine: {$medicine->name} {$medicine->strength}");
        }

        $this->command->info('');
        $this->command->info('Medicine seeder completed!');
        $this->command->info('Categories created: ' . MedicineCategory::count());
        $this->command->info('Medicines created: ' . Medicine::count());
        $this->command->info('Variants created: ' . MedicineVariant::count());
    }
}
