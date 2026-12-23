<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\NetworkDevice;
use Illuminate\Database\Eloquent\Factories\Factory;

class NetworkDeviceFactory extends Factory
{
    protected $model = NetworkDevice::class;

    public function definition(): array
    {
        $manufacturers = ['Cisco', 'Juniper', 'HP', 'Dell', 'Netgear', 'TP-Link', 'Aruba', 'Ubiquiti'];
        $statuses      = ['Active', 'Inactive', 'Maintenance'];

        return [
            'device_name'          => $this->faker->words(3, true),
            'ip_address'           => $this->faker->unique()->ipv4(),
            'category_id'          => Category::factory(),
            'location'             => $this->faker->randomElement(['Server Room A', 'Server Room B', 'IT Lab', 'Network Rack 1']),
            'manufacturer'         => $this->faker->randomElement($manufacturers),
            'model_number'         => strtoupper($this->faker->bothify('??-####')),
            'serial_number'        => $this->faker->unique()->bothify('SN-##########'),
            'purchase_date'        => $this->faker->dateTimeBetween('-5 years', '-6 months')->format('Y-m-d'),
            'warranty_expiry_date' => $this->faker->dateTimeBetween('now', '+3 years')->format('Y-m-d'),
            'status'               => $this->faker->randomElement($statuses),
            'image_path'           => null,
            'description'          => $this->faker->sentence(),
        ];
    }
}
