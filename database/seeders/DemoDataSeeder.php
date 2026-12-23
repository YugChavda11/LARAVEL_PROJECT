<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\MaintenanceRecord;
use App\Models\NetworkDevice;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // ── Ensure categories exist first ────────────────────────────────────
        $categories = Category::all();

        if ($categories->isEmpty()) {
            $this->command->warn('No categories found — running CategorySeeder first.');
            $this->call(CategorySeeder::class);
            $categories = Category::all();
        }

        $this->command->info('Creating 20 Network Devices...');

        // ── 20 Network Devices ───────────────────────────────────────────────
        $devices = collect();

        $deviceData = [
            ['Core Router 01',       '192.168.1.1',   'Router',       'Server Room A',  'Cisco',     'ISR4321',     'SN-CSC001234', '2022-03-10', '2025-03-10', 'Active'],
            ['Core Router 02',       '192.168.1.2',   'Router',       'Server Room B',  'Cisco',     'ISR4431',     'SN-CSC001235', '2021-06-15', '2024-06-15', 'Active'],
            ['Distribution Switch',  '192.168.2.1',   'Switch',       'Network Rack 1', 'Cisco',     'C9300-48P',   'SN-CSC002001', '2022-01-20', '2025-01-20', 'Active'],
            ['Access Switch Lab 1',  '192.168.2.2',   'Switch',       'IT Lab',         'HP',        'J9574A',      'SN-HPE002002', '2020-11-01', '2023-11-01', 'Inactive'],
            ['Access Switch Lab 2',  '192.168.2.3',   'Switch',       'IT Lab',         'HP',        'J9575A',      'SN-HPE002003', '2021-08-14', '2024-08-14', 'Active'],
            ['Branch Firewall',      '10.0.0.1',      'Firewall',     'Server Room A',  'Fortinet',  'FG-100F',     'SN-FTN003001', '2023-02-28', '2026-02-28', 'Active'],
            ['DMZ Firewall',         '10.0.0.2',      'Firewall',     'Data Centre',    'Fortinet',  'FG-200F',     'SN-FTN003002', '2022-09-05', '2025-09-05', 'Active'],
            ['WiFi AP Block A',      '172.16.1.1',    'Access Point', 'Block A',        'Ubiquiti',  'UAP-AC-PRO',  'SN-UBQ004001', '2021-04-18', '2024-04-18', 'Active'],
            ['WiFi AP Block B',      '172.16.1.2',    'Access Point', 'Block B',        'Ubiquiti',  'UAP-AC-LR',   'SN-UBQ004002', '2021-04-18', '2024-04-18', 'Maintenance'],
            ['WiFi AP Library',      '172.16.1.3',    'Access Point', 'Library',        'Aruba',     'AP-305',      'SN-ARB004003', '2022-07-30', '2025-07-30', 'Active'],
            ['Internet Modem 01',    '10.10.10.1',    'Modem',        'Server Room A',  'Huawei',    'MA5671A',     'SN-HUW005001', '2020-01-15', '2023-01-15', 'Inactive'],
            ['Internet Modem 02',    '10.10.10.2',    'Modem',        'Server Room B',  'Huawei',    'MA5675A',     'SN-HUW005002', '2022-05-22', '2025-05-22', 'Active'],
            ['Edge Router 01',       '203.0.113.1',   'Router',       'Data Centre',    'Juniper',   'MX204',       'SN-JNP001236', '2023-01-10', '2026-01-10', 'Active'],
            ['Core Switch DC',       '192.168.3.1',   'Switch',       'Data Centre',    'Cisco',     'Nexus-9300',  'SN-CSC002004', '2023-06-01', '2026-06-01', 'Active'],
            ['VPN Gateway',          '10.20.0.1',     'Firewall',     'Server Room A',  'Cisco',     'ASA-5506-X',  'SN-CSC003003', '2021-11-11', '2024-11-11', 'Active'],
            ['Backup Router',        '192.168.1.254', 'Router',       'Server Room B',  'MikroTik',  'CCR2004',     'SN-MKT001237', '2022-08-08', '2025-08-08', 'Inactive'],
            ['WiFi AP Cafeteria',    '172.16.2.1',    'Access Point', 'Cafeteria',      'TP-Link',   'EAP660 HD',   'SN-TPL004004', '2023-03-15', '2026-03-15', 'Active'],
            ['WiFi AP Admin Block',  '172.16.2.2',    'Access Point', 'Admin Block',    'TP-Link',   'EAP670',      'SN-TPL004005', '2023-03-15', '2026-03-15', 'Active'],
            ['ADSL Modem Branch',    '10.10.20.1',    'Modem',        'Branch Office',  'ZTE',       'F660',        'SN-ZTE005003', '2019-06-20', '2022-06-20', 'Maintenance'],
            ['Campus Switch Floor2', '192.168.4.1',   'Switch',       'Floor 2',        'Netgear',   'M4350-24X4V', 'SN-NTG002005', '2022-12-01', '2025-12-01', 'Active'],
        ];

        // Build a lookup of category name → id
        $catMap = $categories->keyBy('name');

        // Fallback type → category mapping
        $typeToCategory = [
            'Router'       => $categories->where('name', 'like', '%Router%')->first()
                              ?? $categories->where('name', 'like', '%router%')->first()
                              ?? $categories->first(),
            'Switch'       => $categories->where('name', 'like', '%Switch%')->first()
                              ?? $categories->where('name', 'like', '%switch%')->first()
                              ?? $categories->first(),
            'Firewall'     => $categories->where('name', 'like', '%Fire%')->first()
                              ?? $categories->where('name', 'like', '%fire%')->first()
                              ?? $categories->first(),
            'Access Point' => $categories->where('name', 'like', '%Access%')->first()
                              ?? $categories->where('name', 'like', '%WiFi%')->first()
                              ?? $categories->where('name', 'like', '%wireless%')->first()
                              ?? $categories->first(),
            'Modem'        => $categories->where('name', 'like', '%Modem%')->first()
                              ?? $categories->where('name', 'like', '%modem%')->first()
                              ?? $categories->first(),
        ];

        foreach ($deviceData as $row) {
            [$name, $ip, $type, $location, $mfr, $model, $serial,
             $purchaseDate, $warrantyDate, $status] = $row;

            // Skip if IP already exists
            if (NetworkDevice::where('ip_address', $ip)->exists()) {
                $this->command->warn("  Skipping {$name} — IP {$ip} already exists.");
                continue;
            }

            $cat = $typeToCategory[$type] ?? $categories->first();

            $device = NetworkDevice::create([
                'device_name'          => $name,
                'ip_address'           => $ip,
                'category_id'          => $cat->id,
                'location'             => $location,
                'manufacturer'         => $mfr,
                'model_number'         => $model,
                'serial_number'        => $serial,
                'purchase_date'        => $purchaseDate,
                'warranty_expiry_date' => $warrantyDate,
                'status'               => $status,
                'image_path'           => null,
                'description'          => "YR Network device – {$name}. Managed by YR Network Control Center.",
            ]);

            $devices->push($device);
            $this->command->line("  ✔ Device: {$name} ({$ip}) — {$status}");
        }

        $this->command->info("\nCreating 20 Maintenance Records...");

        // ── 20 Maintenance Records ───────────────────────────────────────────
        $allDevices = NetworkDevice::all(); // includes pre-existing

        $technicians = [
            'Ravi Kumar', 'Priya Shah', 'Mohammed Ali',
            'Sunita Devi', 'Hari Babu', 'Anitha Reddy',
            'Suresh Nair', 'Divya Menon',
        ];

        $maintenanceData = [
            [0,  '2026-01-05', 'Device stopped responding to ping — link down detected.', 'Rebooted device and replaced faulty cable.', 'Ravi Kumar',   1200.00, 'Completed', 'Warranty verified; cable replaced.'],
            [1,  '2026-01-12', 'Firmware outdated, security vulnerability flagged.', 'Updated firmware to latest stable release v15.2.', 'Priya Shah',   0.00,    'Completed', 'No hardware cost; software update only.'],
            [2,  '2026-02-03', 'Port 12 flapping intermittently causing packet loss.', 'Replaced SFP module on port 12.', 'Mohammed Ali', 3500.00, 'Completed', 'SFP module sourced from warehouse.'],
            [3,  '2026-02-18', 'Device unreachable from management VLAN.', 'Reconfigured VLAN settings and updated ACL.', 'Hari Babu',    500.00,  'Completed', null],
            [4,  '2026-03-01', 'High CPU usage — 94% sustained load for 3 hours.', 'Identified rogue process and optimised routing table.', 'Ravi Kumar',   0.00,    'Completed', 'No hardware replacement needed.'],
            [5,  '2026-03-14', 'Firewall rule misconfiguration blocking internal traffic.', 'Corrected firewall rule set and tested connectivity.', 'Sunita Devi',  750.00,  'Completed', 'Caused by last week\'s policy update.'],
            [6,  '2026-04-02', 'WiFi AP not broadcasting SSID after power cycle.', 'Factory reset and re-provisioned configuration.', 'Anitha Reddy', 0.00,    'Completed', null],
            [7,  '2026-04-20', 'Physical damage to antenna from storm.', 'Replaced external antenna unit.', 'Suresh Nair',  2200.00, 'Completed', 'Antenna imported; 5-day lead time.'],
            [8,  '2026-05-06', 'Device reporting incorrect time causing certificate errors.', 'Re-synced NTP server settings.', 'Ravi Kumar',   0.00,    'Completed', null],
            [9,  '2026-05-17', 'Modem dropping connection every 2–3 hours.', 'Replaced modem power adapter and updated PPPoE settings.', 'Priya Shah',   1800.00, 'Completed', 'ISP also notified.'],
            [10, '2026-06-01', 'Switch port security violation — MAC flood detected.', 'Enabled port security and isolated affected ports.', 'Mohammed Ali', 0.00,    'Completed', 'Security audit triggered.'],
            [11, '2026-06-22', 'VPN tunnel unstable — frequent disconnections.', 'Replaced IPSec certificates and tuned IKE settings.', 'Hari Babu',    0.00,    'Completed', 'Certificate rotation added to calendar.'],
            [12, '2026-07-08', 'Router memory leak noticed — uptime 300+ days.', 'Scheduled maintenance reboot and cleared memory.', 'Ravi Kumar',   0.00,    'Completed', null],
            [13, '2026-07-25', 'Core switch fan failure — high temperature alert.', 'Replaced two internal cooling fans.', 'Divya Menon',  4500.00, 'Completed', 'Spare fans kept in stock now.'],
            [14, '2026-08-10', 'WiFi AP showing authentication failures in logs.', 'Updated RADIUS server certificate and restarted services.', 'Sunita Devi',  0.00,    'In Progress', 'Monitoring for 3 days.'],
            [15, '2026-08-29', 'Modem firmware incompatible with new ISP protocol.', 'Flashed new ISP-provided firmware build.', 'Anitha Reddy', 0.00,    'Completed', null],
            [16, '2026-09-12', 'Access switch unresponsive — SNMP timeout.', 'Investigated and found corrupted config file; restored backup.', 'Suresh Nair',  0.00,    'Completed', 'Backup config implemented.'],
            [17, '2026-09-28', 'Firewall blocking legitimate outbound DNS traffic.', 'Updated DNS inspection rules in firewall policy.', 'Priya Shah',   0.00,    'Completed', 'Issue traced to recent signature update.'],
            [18, '2026-10-05', 'Router interface eth0/0 showing CRC errors.', 'Replaced Ethernet cable and tested BER — now clean.', 'Ravi Kumar',   200.00,  'Completed', null],
            [19, '2026-10-20', 'Campus switch reboot loop — hardware fault suspected.', 'Diagnosed faulty power supply unit; replacement ordered.', 'Mohammed Ali', 6800.00, 'Pending', 'PSU delivery expected in 3 days.'],
        ];

        foreach ($maintenanceData as $index => $row) {
            [$deviceIndex, $date, $issue, $action, $tech, $cost, $status, $notes] = $row;

            // Map device index → actual device (cycle through available devices)
            $device = $allDevices->values()->get($deviceIndex % $allDevices->count());

            if (!$device) {
                $this->command->warn("  Skipping maintenance record #{$index} — no device found.");
                continue;
            }

            MaintenanceRecord::create([
                'network_device_id' => $device->id,
                'maintenance_date'  => $date,
                'issue_description' => $issue,
                'action_taken'      => $action,
                'technician_name'   => $tech,
                'repair_cost'       => $cost,
                'status'            => $status,
                'notes'             => $notes,
            ]);

            $this->command->line("  ✔ Maintenance #{$index}: [{$status}] {$device->device_name} — {$tech} — ₹{$cost}");
        }

        $deviceCount = NetworkDevice::count();
        $maintCount  = MaintenanceRecord::count();
        $this->command->newLine();
        $this->command->info("✅ Done! Database now has:");
        $this->command->line("   • {$deviceCount} Network Devices");
        $this->command->line("   • {$maintCount} Maintenance Records");
    }
}
