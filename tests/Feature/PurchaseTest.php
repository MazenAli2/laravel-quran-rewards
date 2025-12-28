<?php

namespace Tests\Feature;

use App\Livewire\Store\ShowStore;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PurchaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_purchase_product_with_sufficient_points_and_stock()
    {
        $user = User::factory()->create(['points' => 100]);
        $product = Product::factory()->create([
            'price_points' => 50,
            'stock' => 10,
        ]);

        Livewire::actingAs($user)
            ->test(ShowStore::class)
            ->call('buyProduct', $product->id)
            ->assertSee('تمت عملية الشراء بنجاح!');

        $this->assertEquals(50, $user->fresh()->points);
        $this->assertEquals(9, $product->fresh()->stock);
        $this->assertDatabaseHas('transactions', [
            'user_id' => $user->id,
            'type' => 'purchase',
            'points_change' => -50,
        ]);
    }

    public function test_user_cannot_purchase_with_insufficient_points()
    {
        $user = User::factory()->create(['points' => 20]);
        $product = Product::factory()->create([
            'price_points' => 50,
            'stock' => 10,
        ]);

        Livewire::actingAs($user)
            ->test(ShowStore::class)
            ->call('buyProduct', $product->id)
            ->assertSee('نقاطك غير كافية لإتمام عملية الشراء.');

        $this->assertEquals(20, $user->fresh()->points);
        $this->assertEquals(10, $product->fresh()->stock);
        $this->assertDatabaseMissing('transactions', [
            'user_id' => $user->id,
            'type' => 'purchase',
        ]);
    }

    public function test_user_cannot_purchase_out_of_stock_product()
    {
        $user = User::factory()->create(['points' => 100]);
        $product = Product::factory()->create([
            'price_points' => 50,
            'stock' => 0,
        ]);

        Livewire::actingAs($user)
            ->test(ShowStore::class)
            ->call('buyProduct', $product->id)
            ->assertSee('المنتج غير متوفر حالياً.');

        $this->assertEquals(100, $user->fresh()->points);
        $this->assertEquals(0, $product->fresh()->stock);
        $this->assertDatabaseMissing('transactions', [
            'user_id' => $user->id,
            'type' => 'purchase',
        ]);
    }
}
