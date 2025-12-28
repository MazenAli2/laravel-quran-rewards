<?php

namespace App\Livewire\Store;

use Livewire\Component;


use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;

class ShowStore extends Component
{
    public $userPoints = 0;

    public function mount()
    {
        if (Auth::check() && Auth::user()->hasRole(['super_admin', 'moderator', 'admin'])) {
            return redirect('/admin');
        }
        $this->refreshUserPoints();
    }

    public function refreshUserPoints()
    {
        $this->userPoints = Auth::check() ? Auth::user()->fresh()->points : 0;
    }

    public function buyProduct($productId)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        try {
            DB::transaction(function () use ($user, $productId) {
                // Lock the product row for update to prevent race conditions
                $product = Product::where('id', $productId)->lockForUpdate()->first();

                if (!$product) {
                    session()->flash('error', 'المنتج غير موجود.');
                    return;
                }

                if ($product->stock < 1) {
                    session()->flash('error', 'المنتج غير متوفر حالياً.');
                    return;
                }

                if ($user->points < $product->price_points) {
                    session()->flash('error', 'نقاطك غير كافية لإتمام عملية الشراء.');
                    return;
                }

                // Deduct points from user
                $user->decrement('points', $product->price_points);

                // Decrement product stock
                $product->decrement('stock');

                // Create Transaction record
                Transaction::create([
                    'user_id' => $user->id,
                    'type' => 'purchase',
                    'points_change' => -$product->price_points,
                    'notes' => "شراء المنتج: {$product->name}",
                ]);

                // Create Order record for delivery management
                \App\Models\Order::create([
                    'user_id' => $user->id,
                    'product_id' => $product->id,
                    'points_spent' => $product->price_points,
                    'status' => 'pending',
                ]);

                session()->flash('success', 'تمت عملية الشراء بنجاح! سيتم مراجعة طلبك وتسليم الجائزة قريباً.');
            });

            // Refresh user points after transaction
            $this->refreshUserPoints();

        } catch (\Exception $e) {
            session()->flash('error', 'حدث خطأ أثناء عملية الشراء: ' . $e->getMessage());
        }
    }

    #[Layout('layouts.app')] 
    public function render()
    {
        return view('livewire.store.show-store', [
            'products' => Product::paginate(12),
        ]);
    }
}
