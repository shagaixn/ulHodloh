<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Property;
use Illuminate\Support\Facades\Hash;

class TestDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create test user
        $user = User::create([
            'name' => 'Тест Хэрэглэгч',
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
            'role' => 'agent',
        ]);

        // Create test properties
        Property::create([
            'title' => 'Төвд байрлах орон сууц',
            'slug' => 'tuvd-bairlah-oron-suuts',
            'description' => 'Маш тав тухтай 3 өрөө орон сууц. Бүх зүйлтэй, шинэ засвар хийлгэсэн.',
            'price' => 450000000,
            'beds' => 3,
            'baths' => 2,
            'area' => 85,
            'property_type' => 'Орон сууц',
            'status' => 'for_sale',
            'approved' => true,
            'city' => 'Улаанбаатар',
            'country' => 'Монгол',
            'address' => 'Сүхбаатар дүүрэг, 1-р хороо',
            'user_id' => $user->id,
        ]);

        Property::create([
            'title' => 'Хан-Уул дахь байшин',
            'slug' => 'han-uul-dahi-baishin',
            'description' => '2 давхар том байшин, гараж болон цэцэрлэгтэй.',
            'price' => 650000000,
            'beds' => 4,
            'baths' => 3,
            'area' => 250,
            'property_type' => 'Байшин',
            'status' => 'for_sale',
            'approved' => true,
            'city' => 'Улаанбаатар',
            'country' => 'Монгол',
            'address' => 'Хан-Уул дүүрэг',
            'user_id' => $user->id,
        ]);

        Property::create([
            'title' => 'Түрээслэх оффис',
            'slug' => 'tureesleh-offis',
            'description' => 'Төвд байрлах оффис орон зай, сарын түрээс.',
            'price' => 5000000,
            'beds' => 0,
            'baths' => 1,
            'area' => 120,
            'property_type' => 'Оффис',
            'status' => 'for_rent',
            'approved' => true,
            'city' => 'Улаанбаатар',
            'country' => 'Монгол',
            'address' => 'Чингэлтэй дүүрэг, Сүхбаатар талбай',
            'user_id' => $user->id,
        ]);

        Property::create([
            'title' => 'Дархан хотын гар байшин',
            'slug' => 'darkhan-hotyn-gar-baishin',
            'description' => 'Том цэцэрлэг, гараж бүхий тав тухтай гар байшин',
            'price' => 350000000,
            'beds' => 3,
            'baths' => 2,
            'area' => 180,
            'property_type' => 'Байшин',
            'status' => 'for_sale',
            'approved' => true,
            'city' => 'Дархан',
            'country' => 'Монгол',
            'address' => 'Дархан хот, 10-р хороолол',
            'user_id' => $user->id,
        ]);

        Property::create([
            'title' => 'Газар зарна',
            'slug' => 'gazar-zarna',
            'description' => '500 м² газар, барилга барих зөвшөөрөлтэй',
            'price' => 80000000,
            'beds' => 0,
            'baths' => 0,
            'area' => 500,
            'property_type' => 'Газар',
            'status' => 'for_sale',
            'approved' => true,
            'city' => 'Улаанбаатар',
            'country' => 'Монгол',
            'address' => 'Багахангай, Баянзүрх дүүрэг',
            'user_id' => $user->id,
        ]);
    }
}

