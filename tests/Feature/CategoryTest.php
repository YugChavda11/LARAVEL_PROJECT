<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create();
    }

    // ── Index ──────────────────────────────────────────────────────────────

    public function test_category_index_is_accessible_to_authenticated_users(): void
    {
        $this->actingAs($this->admin())
             ->get('/categories')
             ->assertStatus(200)
             ->assertSee('Category Management');
    }

    public function test_category_index_lists_categories(): void
    {
        Category::factory()->count(3)->create();

        $this->actingAs($this->admin())
             ->get('/categories')
             ->assertStatus(200);
    }

    // ── Create ─────────────────────────────────────────────────────────────

    public function test_create_category_page_loads(): void
    {
        $this->actingAs($this->admin())
             ->get('/categories/create')
             ->assertStatus(200)
             ->assertSee('Add Category');
    }

    public function test_can_create_a_valid_category(): void
    {
        $this->actingAs($this->admin())
             ->post('/categories', [
                 'name'        => 'Routers',
                 'description' => 'All routing devices',
                 'icon'        => '🌐',
             ])
             ->assertRedirect('/categories')
             ->assertSessionHas('success');

        $this->assertDatabaseHas('categories', ['name' => 'Routers']);
    }

    public function test_category_name_is_required(): void
    {
        $this->actingAs($this->admin())
             ->post('/categories', ['description' => 'test'])
             ->assertSessionHasErrors('name');
    }

    public function test_category_name_must_be_unique(): void
    {
        Category::factory()->create(['name' => 'Switches']);

        $this->actingAs($this->admin())
             ->post('/categories', ['name' => 'Switches'])
             ->assertSessionHasErrors('name');
    }

    public function test_category_name_max_100_chars(): void
    {
        $this->actingAs($this->admin())
             ->post('/categories', ['name' => str_repeat('x', 101)])
             ->assertSessionHasErrors('name');
    }

    // ── Edit / Update ──────────────────────────────────────────────────────

    public function test_edit_category_page_loads(): void
    {
        $cat = Category::factory()->create();

        $this->actingAs($this->admin())
             ->get("/categories/{$cat->id}/edit")
             ->assertStatus(200)
             ->assertSee($cat->name);
    }

    public function test_can_update_a_category(): void
    {
        $cat = Category::factory()->create(['name' => 'Old Name']);

        $this->actingAs($this->admin())
             ->put("/categories/{$cat->id}", [
                 'name'        => 'New Name',
                 'description' => 'Updated',
                 'icon'        => '🛜',
             ])
             ->assertRedirect('/categories')
             ->assertSessionHas('success');

        $this->assertDatabaseHas('categories', ['id' => $cat->id, 'name' => 'New Name']);
    }

    // ── Delete ─────────────────────────────────────────────────────────────

    public function test_can_delete_empty_category(): void
    {
        $cat = Category::factory()->create();

        $this->actingAs($this->admin())
             ->delete("/categories/{$cat->id}")
             ->assertRedirect('/categories')
             ->assertSessionHas('success');

        $this->assertDatabaseMissing('categories', ['id' => $cat->id]);
    }

    public function test_cannot_delete_category_with_devices(): void
    {
        $cat    = Category::factory()->create();
        $device = \App\Models\NetworkDevice::factory()->create(['category_id' => $cat->id]);

        $this->actingAs($this->admin())
             ->delete("/categories/{$cat->id}")
             ->assertRedirect('/categories')
             ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $cat->id]);
    }
}
