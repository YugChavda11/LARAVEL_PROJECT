<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Default categories — only inserted if not already present.
     */
    public function run(): void
    {
        $categories = [
            [
                'name'        => 'Router',
                'description' => 'Devices that forward data packets between computer networks.',
                'icon'        => '🌐',
            ],
            [
                'name'        => 'Switch',
                'description' => 'Network switches that connect devices within a LAN.',
                'icon'        => '🔗',
            ],
            [
                'name'        => 'Modem',
                'description' => 'Devices that modulate and demodulate signals for internet access.',
                'icon'        => '📡',
            ],
            [
                'name'        => 'Firewall',
                'description' => 'Network security devices that monitor and control traffic.',
                'icon'        => '🛡️',
            ],
            [
                'name'        => 'Access Point',
                'description' => 'Wireless access points that extend network coverage.',
                'icon'        => '📶',
            ],
            [
                'name'        => 'Server',
                'description' => 'Servers providing computing resources and services.',
                'icon'        => '🖥️',
            ],
            [
                'name'        => 'Load Balancer',
                'description' => 'Devices that distribute network traffic across multiple servers.',
                'icon'        => '⚖️',
            ],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(
                ['name' => $cat['name']],
                ['description' => $cat['description'], 'icon' => $cat['icon']]
            );
        }
    }
}
