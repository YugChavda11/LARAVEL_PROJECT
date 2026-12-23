<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\MaintenanceRecord;
use App\Models\NetworkDevice;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MaintenanceTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create();
    }

    private function device(): NetworkDevice
    {
        $cat = Category::factory()->create();
        return NetworkDevice::factory()->create(['category_id' => $cat->id]);
    }

    private function validPayload(int $deviceId): array
    {
        return [
            'network_device_id' => $deviceId,
            'maintenance_date'  => '2026-10-01',
            'issue_description' => 'Device stopped responding to ping.',
            'action_taken'      => 'Rebooted and reconfigured.',
            'technician_name'   => 'Ravi Kumar',
            'repair_cost'       => '1500.00',
            'status'            => 'Completed',
            'notes'             => '',
        ];
    }

    // ── Index ──────────────────────────────────────────────────────────────

    public function test_maintenance_index_loads(): void
    {
        $this->actingAs($this->admin())
             ->get('/maintenance')
             ->assertStatus(200)
             ->assertSee('Maintenance Records');
    }

    // ── Create ─────────────────────────────────────────────────────────────

    public function test_create_maintenance_page_loads(): void
    {
        $this->actingAs($this->admin())
             ->get('/maintenance/create')
             ->assertStatus(200)
             ->assertSee('Record Maintenance');
    }

    public function test_can_create_valid_maintenance_record(): void
    {
        $device = $this->device();

        $this->actingAs($this->admin())
             ->post('/maintenance', $this->validPayload($device->id))
             ->assertRedirect('/maintenance')
             ->assertSessionHas('success');

        $this->assertDatabaseHas('maintenance_records', [
            'network_device_id' => $device->id,
            'technician_name'   => 'Ravi Kumar',
        ]);
    }

    public function test_device_is_required(): void
    {
        $this->actingAs($this->admin())
             ->post('/maintenance', array_merge($this->validPayload(999), ['network_device_id' => '']))
             ->assertSessionHasErrors('network_device_id');
    }

    public function test_device_must_exist(): void
    {
        $this->actingAs($this->admin())
             ->post('/maintenance', $this->validPayload(9999))
             ->assertSessionHasErrors('network_device_id');
    }

    public function test_maintenance_date_is_required(): void
    {
        $device = $this->device();

        $this->actingAs($this->admin())
             ->post('/maintenance', array_merge($this->validPayload($device->id), ['maintenance_date' => '']))
             ->assertSessionHasErrors('maintenance_date');
    }

    public function test_issue_description_is_required(): void
    {
        $device = $this->device();

        $this->actingAs($this->admin())
             ->post('/maintenance', array_merge($this->validPayload($device->id), ['issue_description' => '']))
             ->assertSessionHasErrors('issue_description');
    }

    public function test_technician_name_is_required(): void
    {
        $device = $this->device();

        $this->actingAs($this->admin())
             ->post('/maintenance', array_merge($this->validPayload($device->id), ['technician_name' => '']))
             ->assertSessionHasErrors('technician_name');
    }

    public function test_repair_cost_cannot_be_negative(): void
    {
        $device = $this->device();

        $this->actingAs($this->admin())
             ->post('/maintenance', array_merge($this->validPayload($device->id), ['repair_cost' => '-100']))
             ->assertSessionHasErrors('repair_cost');
    }

    public function test_status_must_be_valid(): void
    {
        $device = $this->device();

        $this->actingAs($this->admin())
             ->post('/maintenance', array_merge($this->validPayload($device->id), ['status' => 'Unknown']))
             ->assertSessionHasErrors('status');
    }

    // ── Show ───────────────────────────────────────────────────────────────

    public function test_can_view_maintenance_detail(): void
    {
        $device = $this->device();
        $record = MaintenanceRecord::factory()->create(['network_device_id' => $device->id]);

        $this->actingAs($this->admin())
             ->get("/maintenance/{$record->id}")
             ->assertStatus(200)
             ->assertSee($record->technician_name);
    }

    // ── Update ─────────────────────────────────────────────────────────────

    public function test_can_update_maintenance_record(): void
    {
        $device = $this->device();
        $record = MaintenanceRecord::factory()->create(['network_device_id' => $device->id]);

        $this->actingAs($this->admin())
             ->put("/maintenance/{$record->id}", array_merge($this->validPayload($device->id), [
                 'technician_name' => 'Updated Tech',
             ]))
             ->assertRedirect("/maintenance/{$record->id}")
             ->assertSessionHas('success');

        $this->assertDatabaseHas('maintenance_records', ['id' => $record->id, 'technician_name' => 'Updated Tech']);
    }

    // ── Delete ─────────────────────────────────────────────────────────────

    public function test_can_delete_maintenance_record(): void
    {
        $device = $this->device();
        $record = MaintenanceRecord::factory()->create(['network_device_id' => $device->id]);

        $this->actingAs($this->admin())
             ->delete("/maintenance/{$record->id}")
             ->assertRedirect('/maintenance')
             ->assertSessionHas('success');

        $this->assertDatabaseMissing('maintenance_records', ['id' => $record->id]);
    }
}
