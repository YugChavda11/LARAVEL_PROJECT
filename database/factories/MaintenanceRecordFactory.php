<?php

namespace Database\Factories;

use App\Models\MaintenanceRecord;
use App\Models\NetworkDevice;
use Illuminate\Database\Eloquent\Factories\Factory;

class MaintenanceRecordFactory extends Factory
{
    protected $model = MaintenanceRecord::class;

    public function definition(): array
    {
        $issues = [
            'Device not responding to ping',
            'Interface flapping detected',
            'Firmware update required',
            'Hardware port damaged',
            'Configuration corrupted after power outage',
        ];

        $actions = [
            'Rebooted and reconfigured',
            'Replaced damaged cable',
            'Updated firmware to latest stable version',
            'Replaced network interface card',
            'Restored from backup configuration',
        ];

        $technicians = ['Ravi Kumar', 'Priya Shah', 'Mohammed Ali', 'Sunita Devi', 'Hari Babu'];
        $statuses    = ['Pending', 'In Progress', 'Completed'];

        return [
            'network_device_id' => NetworkDevice::factory(),
            'maintenance_date'  => $this->faker->dateTimeBetween('-2 years', 'now')->format('Y-m-d'),
            'issue_description' => $this->faker->randomElement($issues),
            'action_taken'      => $this->faker->randomElement($actions),
            'technician_name'   => $this->faker->randomElement($technicians),
            'repair_cost'       => $this->faker->randomFloat(2, 100, 15000),
            'status'            => $this->faker->randomElement($statuses),
            'notes'             => $this->faker->optional()->sentence(),
        ];
    }
}
