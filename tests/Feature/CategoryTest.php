<?php

namespace Tests\Feature;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_pages_render_and_category_can_be_managed(): void
    {
        $this->get(route('categories.index'))
            ->assertOk()
            ->assertSee('Tambah Kategori');

        $this->get(route('categories.create'))
            ->assertOk()
            ->assertSee('Nama Kategori');

        $this->post(route('categories.store'), ['name' => 'Elektronik'])
            ->assertRedirect(route('categories.index'));

        $category = Category::where('name', 'Elektronik')->firstOrFail();
        $this->assertModelExists($category);

        $this->get(route('categories.show', $category->id))
            ->assertOk()
            ->assertSee('Elektronik');

        $this->get(route('categories.edit', $category->id))
            ->assertOk()
            ->assertSee('Elektronik');

        $this->put(route('categories.update', $category->id), ['name' => 'Gadget'])
            ->assertRedirect(route('categories.index'));

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Gadget',
        ]);

        $this->delete(route('categories.destroy', $category->id))
            ->assertRedirect(route('categories.index'));

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_category_name_is_required(): void
    {
        $response = $this->post(route('categories.store'), ['name' => '']);

        $response->assertInvalid([
            'name' => 'The name field is required.',
        ]);
        $this->assertDatabaseCount('categories', 0);
    }
}
