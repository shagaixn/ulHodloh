<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class PropertySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create or get user 'Haan'
        $user = \App\Models\User::firstOrCreate(
            ['email' => 'haan@test.com'],
            [
                'name' => 'Haan',
                'password' => bcrypt('12345678'),
                'role' => 'agent',
            ]
        );

        // Create a sample approved property for Haan
        \App\Models\Property::firstOrCreate(
            ['slug' => 'haan-property'],
            [
                'title' => 'Haan Villa',
                'price' => 25000000,
                'address' => 'Haan Street 1',
                'city' => 'Ulaanbaatar',
                'country' => 'Mongolia',
                'beds' => 4,
                'baths' => 3,
                'area' => 320,
                'property_type' => 'villa',
                'status' => 'for_sale',
                'thumbnail' => null,
                'description' => 'Beautiful villa listed by Haan.',
                'featured' => false,
                'user_id' => $user->id,
                'approved' => true,
            ]
        );

        // Additional sample property for Haan
        \App\Models\Property::firstOrCreate(
            ['slug' => 'haan-property-2'],
            [
                'title' => 'Haan Apartment',
                'price' => 12000000,
                'address' => 'Haan Street 2',
                'city' => 'Ulaanbaatar',
                'country' => 'Mongolia',
                'beds' => 2,
                'baths' => 1,
                'area' => 85,
                'property_type' => 'apartment',
                'status' => 'for_sale',
                'thumbnail' => null,
                'description' => 'Cozy apartment by Haan.',
                'featured' => false,
                'user_id' => $user->id,
                'approved' => true,
            ]
        );
    }
}
