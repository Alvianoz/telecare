<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Medicine;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;

class MedicineController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Store Index
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $type = $request->input('medicine_type');
        $sortBy = $request->input('sort_by', 'popular');

        $medicines = Medicine::query()
            ->when($type, fn($q) => $q->where('type', $type))
            ->when($sortBy === 'popular', fn($q) => $q->orderByDesc('sales_count'))
            ->when($sortBy === 'price_asc', fn($q) => $q->orderBy('price'))
            ->when($sortBy === 'price_desc', fn($q) => $q->orderByDesc('price'))
            ->when($sortBy === 'rating', fn($q) => $q->orderByDesc('rating'))
            ->paginate(8)
            ->withQueryString();

        $cartItems = CartItem::where('user_id', Auth::id())
            ->with('medicine')
            ->get();
        $cartCount = $cartItems->sum('quantity');
        $cartTotal = $cartItems->sum(fn($item) => $item->quantity * ($item->medicine->price ?? 0));

        return view('pages.medicine-store', compact('medicines', 'cartCount', 'cartItems', 'cartTotal'));
    }

    /*
    |--------------------------------------------------------------------------
    | Search
    |--------------------------------------------------------------------------
    */

    public function search(Request $request)
    {
        $query = $request->input('q');
        $type = $request->input('medicine_type');
        $sortBy = $request->input('sort_by', 'popular');

        $medicines = Medicine::query()
            ->when($query, fn($q) => $q->where(function ($sub) use ($query) {
                $sub->where('name', 'like', "%{$query}%")
                    ->orWhere('description', 'like', "%{$query}%");
            }))
            ->when($type, fn($q) => $q->where('type', $type))
            ->when($sortBy === 'popular', fn($q) => $q->orderByDesc('sales_count'))
            ->when($sortBy === 'price_asc', fn($q) => $q->orderBy('price'))
            ->when($sortBy === 'price_desc', fn($q) => $q->orderByDesc('price'))
            ->paginate(8)
            ->withQueryString();

        if ($request->expectsJson()) {
            return response()->json($medicines);
        }

        $cartItems = CartItem::where('user_id', Auth::id())
            ->with('medicine')
            ->get();
        $cartCount = $cartItems->sum('quantity');
        $cartTotal = $cartItems->sum(fn($item) => $item->quantity * ($item->medicine->price ?? 0));

        return view('pages.medicine-store', compact('medicines', 'cartCount', 'cartItems', 'cartTotal', 'query', 'type', 'sortBy'));
    }

    /*
    |--------------------------------------------------------------------------
    | Medicine Detail
    |--------------------------------------------------------------------------
    */

    public function show(int $id)
    {
        $medicine = Medicine::findOrFail($id);

        return view('pages.medicine-detail', compact('medicine'));
    }

    /*
    |--------------------------------------------------------------------------
    | Cart — Add Item
    |--------------------------------------------------------------------------
    */

    public function addToCart(Request $request)
    {
        $request->validate([
            'medicine_id' => ['required', 'exists:medicines,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cartItem = CartItem::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'medicine_id' => $request->medicine_id,
            ],
            [
                'quantity' => \DB::raw("quantity + {$request->quantity}"),
            ]
        );

        $cartCount = CartItem::where('user_id', Auth::id())->sum('quantity');

        return response()->json([
            'message' => 'Added to cart.',
            'cart_count' => $cartCount,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Cart — Remove Item
    |--------------------------------------------------------------------------
    */

    public function removeFromCart(int $id)
    {
        CartItem::where('user_id', Auth::id())
            ->where('id', $id)
            ->delete();

        $cartCount = CartItem::where('user_id', Auth::id())->sum('quantity');

        return response()->json([
            'message' => 'Removed from cart.',
            'cart_count' => $cartCount,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Cart Page
    |--------------------------------------------------------------------------
    */

    public function cart()
    {
        $cartItems = CartItem::where('user_id', Auth::id())
            ->with('medicine')
            ->get();

        $total = $cartItems->sum(fn($item) => $item->quantity * $item->medicine->price);

        return view('pages.cart', compact('cartItems', 'total'));
    }

    /*
    |--------------------------------------------------------------------------
    | Checkout
    |--------------------------------------------------------------------------
    */

    public function checkout(Request $request)
    {
        $request->validate([
            'address' => ['required', 'string', 'max:500'],
            'payment_method' => ['required', 'in:transfer,cod,ewallet'],
        ]);

        $cartItems = CartItem::where('user_id', Auth::id())
            ->with('medicine')
            ->get();

        if ($cartItems->isEmpty()) {
            return back()->withErrors(['cart' => 'Your cart is empty.']);
        }

        // Validate stock before proceeding
        foreach ($cartItems as $item) {
            if ($item->medicine->stock < $item->quantity) {
                return back()->with('error', 'Insufficient stock for ' . $item->medicine->name);
            }
        }

        $total = $cartItems->sum(fn($item) => $item->quantity * $item->medicine->price);

        $order = Order::create([
            'user_id' => Auth::id(),
            'total' => $total,
            'address' => $request->address,
            'payment_method' => $request->payment_method,
            'status' => 'pending',
        ]);

        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'medicine_id' => $item->medicine_id,
                'quantity' => $item->quantity,
                'price' => $item->medicine->price,
            ]);

            // Deduct from stock
            $item->medicine->decrement('stock', $item->quantity);
        }

        // Clear cart after checkout
        CartItem::where('user_id', Auth::id())->delete();

        return redirect()->route('medicine.index')
            ->with('success', 'Order placed successfully! Order #' . $order->id);
    }
}