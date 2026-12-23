<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\NetworkDevice;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class NetworkDeviceTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create();
    }

    private function category(): Category
    {
        return Category::factory()->create();
    }

    private function validPayload(int $categoryId): array
    {
        return [
            'device_name' => 'Core Router 01',
            'ip_address'  => '192.168.1.1',
            'category_id' => $categoryId,
            'status'      => 'Active',
            'location'    => 'Server Room A',
        ];
    }

    // ── Index ──────────────────────────────────────────────────────────────

    public function test_device_index_is_accessible(): void
    {
        $this->actingAs($this->admin())
             ->get('/network-devices')
             ->assertStatus(200);
    }

    public function test_device_index_search(): void
    {
        $cat    = $this->category();
        $device = NetworkDevice::factory()->create(['category_id' => $cat->id, 'device_name' => 'UniqueSwitch99']);

        $this->actingAs($this->admin())
             ->get('/network-devices?search=UniqueSwitch99')
             ->assertStatus(200)
             ->assertSee('UniqueSwitch99');
    }

    public function test_device_index_filter_by_status(): void
    {
        $cat = $this->category();
        NetworkDevice::factory()->create(['category_id' => $cat->id, 'status' => 'Active']);

        $this->actingAs($this->admin())
             ->get('/network-devices?status=Active')
             ->assertStatus(200);
    }

    // ── Show ───────────────────────────────────────────────────────────────

    public function test_can_view_device_detail(): void
    {
        $device = NetworkDevice::factory()->create(['category_id' => $this->category()->id]);

        $this->actingAs($this->admin())
             ->get("/network-devices/{$device->id}")
             ->assertStatus(200)
             ->assertSee($device->device_name);
    }

    // ── Create ─────────────────────────────────────────────────────────────

    public function test_create_device_page_loads(): void
    {
        Category::factory()->create();
        $this->actingAs($this->admin())
             ->get('/network-devices/create')
             ->assertStatus(200)
             ->assertSee('Add Network Device');
    }

    public function test_can_create_valid_device(): void
    {
        $cat = $this->category();

        $this->actingAs($this->admin())
             ->post('/network-devices', $this->validPayload($cat->id))
             ->assertRedirect('/network-devices')
             ->assertSessionHas('success');

        $this->assertDatabaseHas('network_devices', ['ip_address' => '192.168.1.1']);
    }

    public function test_device_name_is_required(): void
    {
        $cat = $this->category();

        $this->actingAs($this->admin())
             ->post('/network-devices', array_merge($this->validPayload($cat->id), ['device_name' => '']))
             ->assertSessionHasErrors('device_name');
    }

    public function test_ip_address_must_be_valid(): void
    {
        $cat = $this->category();

        $this->actingAs($this->admin())
             ->post('/network-devices', array_merge($this->validPayload($cat->id), ['ip_address' => 'not-an-ip']))
             ->assertSessionHasErrors('ip_address');
    }

    public function test_ip_address_must_be_unique(): void
    {
        $cat = $this->category();
        NetworkDevice::factory()->create(['category_id' => $cat->id, 'ip_address' => '10.0.0.1']);

        $this->actingAs($this->admin())
             ->post('/network-devices', array_merge($this->validPayload($cat->id), ['ip_address' => '10.0.0.1']))
             ->assertSessionHasErrors('ip_address');
    }

    public function test_category_must_exist(): void
    {
        $this->actingAs($this->admin())
             ->post('/network-devices', array_merge($this->validPayload(999), ['category_id' => 999]))
             ->assertSessionHasErrors('category_id');
    }

    public function test_status_must_be_valid_enum(): void
    {
        $cat = $this->category();

        $this->actingAs($this->admin())
             ->post('/network-devices', array_merge($this->validPayload($cat->id), ['status' => 'Unknown']))
             ->assertSessionHasErrors('status');
    }

    public function test_warranty_expiry_must_be_after_purchase_date(): void
    {
        $cat = $this->category();

        $this->actingAs($this->admin())
             ->post('/network-devices', array_merge($this->validPayload($cat->id), [
                 'purchase_date'        => '2024-01-01',
                 'warranty_expiry_date' => '2023-01-01',
             ]))
             ->assertSessionHasErrors('warranty_expiry_date');
    }

    // ── Image upload ───────────────────────────────────────────────────────

    public function test_can_upload_image_with_device(): void
    {
        Storage::fake('public');
        $cat  = $this->category();
        $file = UploadedFile::fake()->image('device.jpg', 200, 200);

        $this->actingAs($this->admin())
             ->post('/network-devices', array_merge($this->validPayload($cat->id), ['image' => $file]))
             ->assertRedirect('/network-devices');

        $device = NetworkDevice::where('ip_address', '192.168.1.1')->first();
        $this->assertNotNull($device->image_path);
        Storage::disk('public')->assertExists($device->image_path);
    }

    public function test_image_validation_rejects_non_image(): void
    {
        $cat  = $this->category();
        $file = UploadedFile::fake()->create('malware.exe', 100);

        $this->actingAs($this->admin())
             ->post('/network-devices', array_merge($this->validPayload($cat->id), ['image' => $file]))
             ->assertSessionHasErrors('image');
    }

    // ── Update ─────────────────────────────────────────────────────────────

    public function test_can_update_device(): void
    {
        $device = NetworkDevice::factory()->create(['category_id' => $this->category()->id]);

        $this->actingAs($this->admin())
             ->put("/network-devices/{$device->id}", [
                 'device_name' => 'Updated Name',
                 'ip_address'  => $device->ip_address,
                 'category_id' => $device->category_id,
                 'status'      => 'Inactive',
             ])
             ->assertRedirect("/network-devices/{$device->id}")
             ->assertSessionHas('success');

        $this->assertDatabaseHas('network_devices', ['id' => $device->id, 'device_name' => 'Updated Name']);
    }

    // ── Delete ─────────────────────────────────────────────────────────────

    public function test_can_delete_a_device(): void
    {
        $device = NetworkDevice::factory()->create(['category_id' => $this->category()->id]);

        $this->actingAs($this->admin())
             ->delete("/network-devices/{$device->id}")
             ->assertRedirect('/network-devices')
             ->assertSessionHas('success');

        $this->assertDatabaseMissing('network_devices', ['id' => $device->id]);
    }

    public function test_deleting_device_removes_image_from_storage(): void
    {
        Storage::fake('public');
        $cat  = $this->category();
        $file = UploadedFile::fake()->image('test.jpg');
        Storage::disk('public')->putFileAs('network-devices', $file, 'test.jpg');

        $device = NetworkDevice::factory()->create([
            'category_id' => $cat->id,
            'image_path'  => 'network-devices/test.jpg',
        ]);

        $this->actingAs($this->admin())
             ->delete("/network-devices/{$device->id}");

        Storage::disk('public')->assertMissing('network-devices/test.jpg');
    }
}
