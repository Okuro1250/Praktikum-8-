<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_products_page_displays_products(): void
    {
        $category = Category::create(['name' => 'Elektronik']);
        Product::create([
            'name' => 'Laptop',
            'description' => 'Laptop kantor',
            'price' => 7500000,
            'category_id' => $category->id,
        ]);

        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee('Laptop');
    }

    public function test_product_can_be_created_updated_and_deleted(): void
    {
        $category = Category::create(['name' => 'Elektronik']);

        $this->get(route('products.create'))
            ->assertOk()
            ->assertSee('Nama Produk')
            ->assertSee('Kategori');

        $this->post(route('products.store'), [
            'name' => 'Mouse',
            'description' => 'Mouse wireless',
            'price' => 150000,
            'category_id' => $category->id,
        ])
            ->assertRedirect(route('products.index'));

        $product = Product::where('name', 'Mouse')->firstOrFail();

        $this->get(route('products.show', $product->id))
            ->assertOk()
            ->assertSee('Mouse');

        $this->get(route('products.edit', $product->id))
            ->assertOk()
            ->assertSee('Mouse')
            ->assertSee('Elektronik');

        $this->put(route('products.update', $product->id), [
            'name' => 'Mouse Baru',
            'description' => 'Mouse diperbarui',
            'price' => 175000,
            'category_id' => $category->id,
        ])
            ->assertRedirect(route('products.index'));

        $this->assertDatabaseHas('produks', [
            'id' => $product->id,
            'name' => 'Mouse Baru',
        ]);

        $this->delete(route('products.destroy', $product->id))
            ->assertRedirect(route('products.index'));

        $this->assertDatabaseMissing('produks', ['id' => $product->id]);
    }
}
