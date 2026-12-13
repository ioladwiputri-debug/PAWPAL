<?php

namespace Database\Seeders;

use App\Models\Adoption;
use App\Models\AdoptionRequest;
use App\Models\Category;
use App\Models\HealthRecord;
use App\Models\Pet;
use App\Models\Shelter;
use App\Models\User;
use Illuminate\Database\Seeder;

class PawpalSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@pawpal.id'],
            ['name' => 'Admin Pawpal', 'password' => 'password', 'role' => 'admin']
        );

        $shelterUser = User::firstOrCreate(
            ['email' => 'shelter@pawpal.id'],
            ['name' => 'Shelter Paw', 'password' => 'password', 'role' => 'shelter']
        );

        $rina = User::firstOrCreate(
            ['email' => 'rina@example.com'],
            ['name' => 'Rina', 'password' => 'password', 'role' => 'adopter']
        );

        $dimas = User::firstOrCreate(
            ['email' => 'dimas@example.com'],
            ['name' => 'Dimas', 'password' => 'password', 'role' => 'adopter']
        );

        $shelter = Shelter::firstOrCreate(
            ['user_id' => $shelterUser->id],
            [
                'name' => 'Shelter Paw',
                'address' => 'Jl. Cendrawasih No. 12, Bandung',
                'phone' => '081234567890',
            ]
        );

        $categories = [];
        foreach (['Anjing', 'Kucing', 'Kelinci'] as $name) {
            $categories[$name] = Category::firstOrCreate(['name' => $name]);
        }

        $mainPets = [
            [
                'name' => 'Milo',
                'slug' => 'milo',
                'category' => 'Kucing',
                'breed' => 'Domestic Short Hair',
                'age_months' => 8,
                'gender' => 'male',
                'emoji' => '🐱',
                'entered_at' => '2025-09-12',
                'description' => 'Milo anak yang ramah dan sudah terbiasa dengan manusia. Cocok untuk keluarga dengan anak.',
            ],
            [
                'name' => 'Luna',
                'slug' => 'luna',
                'category' => 'Kucing',
                'breed' => 'Domestic Long Hair',
                'age_months' => 12,
                'gender' => 'female',
                'emoji' => '😺',
                'entered_at' => '2025-10-03',
                'description' => 'Luna tenang dan suka dipeluk. Cocok untuk apartemen.',
            ],
            [
                'name' => 'Max',
                'slug' => 'max',
                'category' => 'Anjing',
                'breed' => 'Golden Retriever',
                'age_months' => 12,
                'gender' => 'male',
                'emoji' => '🐶',
                'entered_at' => '2025-08-20',
                'description' => 'Max aktif dan penuh energi. Butuh ruang bermain.',
            ],
            [
                'name' => 'Bubu',
                'slug' => 'bubu',
                'category' => 'Kelinci',
                'breed' => 'Lionhead',
                'age_months' => 6,
                'gender' => 'female',
                'emoji' => '🐰',
                'entered_at' => '2025-11-01',
                'description' => 'Bubu jinak dan mudah dirawat.',
            ],
            [
                'name' => 'Coco',
                'slug' => 'coco',
                'category' => 'Anjing',
                'breed' => 'Beagle',
                'age_months' => 36,
                'gender' => 'female',
                'emoji' => '🐕',
                'entered_at' => '2025-07-09',
                'description' => 'Coco sudah terlatih dan ramah dengan anak.',
            ],
        ];

        foreach ($mainPets as $data) {
            Pet::firstOrCreate(
                ['slug' => $data['slug']],
                [
                    'shelter_id' => $shelter->id,
                    'category_id' => $categories[$data['category']]->id,
                    'name' => $data['name'],
                    'breed' => $data['breed'],
                    'age_months' => $data['age_months'],
                    'gender' => $data['gender'],
                    'status' => 'tersedia',
                    'steril' => false,
                    'emoji' => $data['emoji'],
                    'description' => $data['description'],
                    'entered_at' => $data['entered_at'],
                ]
            );
        }

        $processed = [
            ['Rocky', 'Anjing', '🐕', 24, 'male'],
            ['Kitty', 'Kucing', '🐈', 10, 'female'],
            ['Snow', 'Kucing', '🐈‍⬛', 14, 'female'],
            ['Bruno', 'Anjing', '🐕‍🦺', 30, 'male'],
            ['Pompom', 'Kelinci', '🐇', 8, 'female'],
            ['Loki', 'Kucing', '🐱', 18, 'male'],
            ['Mochi', 'Kelinci', '🐰', 5, 'female'],
        ];

        foreach ($processed as $i => [$name, $category, $emoji, $age, $gender]) {
            Pet::firstOrCreate(
                ['slug' => strtolower($name)],
                [
                    'shelter_id' => $shelter->id,
                    'category_id' => $categories[$category]->id,
                    'name' => $name,
                    'breed' => null,
                    'age_months' => $age,
                    'gender' => $gender,
                    'status' => 'diproses',
                    'steril' => false,
                    'emoji' => $emoji,
                    'description' => $name.' sedang dalam proses adopsi.',
                    'entered_at' => now()->subDays(20 + $i)->toDateString(),
                ]
            );
        }

        $adopted = [
            ['Bella', 'Anjing', '🐶', 20, 'female'],
            ['Cimol', 'Kucing', '🐱', 9, 'male'],
            ['Daisy', 'Kelinci', '🐰', 7, 'female'],
            ['Gogo', 'Anjing', '🐕', 28, 'male'],
            ['Kiki', 'Kucing', '😺', 11, 'female'],
            ['Lala', 'Kelinci', '🐇', 6, 'female'],
            ['Momo', 'Kucing', '🐈', 15, 'male'],
            ['Nala', 'Anjing', '🐕‍🦺', 33, 'female'],
            ['Oyen', 'Kucing', '🐱', 13, 'male'],
            ['Panda', 'Anjing', '🐶', 26, 'male'],
            ['Rambo', 'Anjing', '🐕', 40, 'male'],
            ['Salsa', 'Kelinci', '🐰', 12, 'female'],
            ['Toby', 'Anjing', '🐕', 22, 'male'],
        ];

        foreach ($adopted as $i => [$name, $category, $emoji, $age, $gender]) {
            Pet::firstOrCreate(
                ['slug' => strtolower($name)],
                [
                    'shelter_id' => $shelter->id,
                    'category_id' => $categories[$category]->id,
                    'name' => $name,
                    'breed' => null,
                    'age_months' => $age,
                    'gender' => $gender,
                    'status' => 'teradopsi',
                    'steril' => true,
                    'emoji' => $emoji,
                    'description' => $name.' sudah menemukan rumah barunya.',
                    'entered_at' => now()->subDays(120 + $i)->toDateString(),
                ]
            );
        }

        HealthRecord::firstOrCreate(
            ['pet_id' => Pet::where('slug', 'milo')->value('id'), 'type' => 'Vaksin lengkap'],
            ['checked_at' => '2025-11-02', 'notes' => 'Vaksin lengkap; steril belum.']
        );

        $rocky = Pet::where('slug', 'rocky')->first();
        $pendingLuna = Pet::where('slug', 'luna')->first();
        $pendingMax = Pet::where('slug', 'max')->first();

        AdoptionRequest::firstOrCreate(
            ['code' => 'APW001'],
            [
                'user_id' => $rina->id,
                'pet_id' => $rocky->id,
                'applicant_name' => 'Sinta',
                'phone' => '081298765432',
                'address' => 'Jl. Melati No. 8, Bandung',
                'reason' => 'Saya menyukai hewan dan memiliki halaman luas untuk bermain bersama.',
                'status' => 'disetujui',
            ]
        );

        AdoptionRequest::firstOrCreate(
            ['code' => 'APW010'],
            [
                'user_id' => $rina->id,
                'pet_id' => $pendingLuna->id,
                'applicant_name' => 'Rina',
                'phone' => '081211112222',
                'address' => 'Jl. Kenanga No. 4, Bandung',
                'reason' => 'Saya ingin merawat Luna dengan penuh kasih dan memberi rumah yang nyaman.',
                'status' => 'diajukan',
            ]
        );

        AdoptionRequest::firstOrCreate(
            ['code' => 'APW011'],
            [
                'user_id' => $dimas->id,
                'pet_id' => $pendingMax->id,
                'applicant_name' => 'Dimas',
                'phone' => '081233334444',
                'address' => 'Jl. Anggrek No. 10, Bandung',
                'reason' => 'Max akan saya ajak bermain setiap hari di taman dekat rumah.',
                'status' => 'diajukan',
            ]
        );

        $adoptedPets = Pet::where('status', 'teradopsi')->orderBy('id')->take(5)->get();

        foreach ($adoptedPets as $i => $pet) {
            $request = AdoptionRequest::firstOrCreate(
                ['code' => 'APW00'.($i + 2)],
                [
                    'user_id' => $rina->id,
                    'pet_id' => $pet->id,
                    'applicant_name' => 'Adopter '.$pet->name,
                    'phone' => '08120000000'.$i,
                    'address' => 'Jl. Contoh No. '.($i + 1).', Bandung',
                    'reason' => 'Saya siap merawat '.$pet->name.' dengan baik dan penuh tanggung jawab.',
                    'status' => 'selesai',
                ]
            );

            Adoption::firstOrCreate(
                ['adoption_request_id' => $request->id],
                ['adopted_at' => now()->startOfMonth()->addDays($i)->toDateString()]
            );
        }
    }
}
