<?php

namespace Database\Factories;

use App\Models\Store;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Store>
 */
class StoreFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = 'TB '.fake()->unique()->company();

        return [
            'user_id' => User::factory()->storeOwner(),
            'name' => $name,
            'slug' => Str::slug($name).'-'.Str::lower(Str::random(4)),
            'description' => 'Toko material bangunan lokal mitra Pesan Bangun.',
            'address' => fake()->streetAddress(),
            'city' => fake()->city(),
            'whatsapp_number' => '62812'.fake()->unique()->numerify('########'),
            'logo_path' => null,
            'photo_path' => null,
            'status' => Store::STATUS_APPROVED,
            'approved_at' => now(),
        ];
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Store::STATUS_PENDING,
            'approved_at' => null,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Store::STATUS_INACTIVE,
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Store::STATUS_REJECTED,
            'approved_at' => null,
        ]);
    }
}
