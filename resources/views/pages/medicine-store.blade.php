@extends('layouts.authenticated')

@section('title', 'Medicine Store')

@section('page-content')
    <div class="space-y-6 scroll-fade">

        <!-- Header -->
        <div class="flex items-center justify-between">
            <h1 class="font-display text-3xl font-700 text-white">Medicine <span class="gradient-text">Store</span></h1>
            <div class="relative">
                <button id="cartBtn"
                    class="glass-light p-2.5 rounded-xl text-gray-400 hover:text-white transition-colors relative">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <span
                        class="absolute -top-1 -right-1 w-5 h-5 bg-accent-pink rounded-full text-white text-xs flex items-center justify-center font-display font-700">{{ $cartCount ?? 0 }}</span>
                </button>
                <!-- Fake Cart Popup -->
                <div id="cartModal" class="fixed inset-0 z-50 flex items-center justify-center hidden">
                    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6 relative">
                        <button onclick="closeCart()" class="absolute top-3 right-3 text-gray-400 hover:text-red-500">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                        <h2 class="font-display text-xl font-700 mb-4 text-gray-800">Your Cart</h2>

                        <form action="{{ route('medicine.checkout') }}" method="POST">
                            @csrf
                            <div class="max-h-60 overflow-y-auto pr-2 divide-y divide-gray-200 mb-4 custom-scrollbar">
                                @forelse($cartItems ?? [] as $item)
                                    <div class="py-3 flex items-center justify-between">
                                        <div>
                                            <span
                                                class="font-medium text-gray-700 block">{{ optional($item->medicine)->name ?? 'Unknown Item' }}</span>
                                            <span class="text-xs text-gray-500">{{ $item->quantity }}x &#64; Rp.
                                                {{ number_format(optional($item->medicine)->price ?? 0, 0, ',', '.') }}</span>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <span class="text-gray-700 font-medium whitespace-nowrap">Rp.
                                                {{ number_format($item->quantity * (optional($item->medicine)->price ?? 0), 0, ',', '.') }}</span>
                                            <button type="button" onclick="removeFromCart({{ $item->id }})"
                                                class="w-6 h-6 rounded-md bg-red-50 hover:bg-red-100 flex items-center justify-center text-red-500 transition-colors"
                                                title="Remove item">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M20 12H4" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                @empty
                                    <div class="py-4 text-center text-gray-500 text-sm">
                                        Your cart is empty.
                                    </div>
                                @endforelse
                            </div>

                            <div
                                class="flex items-center justify-between mb-4 bg-gray-50 p-3 rounded-xl border border-gray-100">
                                <span class="font-display font-700 text-lg text-gray-800">Total</span>
                                <span class="font-display font-700 text-lg text-secondary">Rp.
                                    {{ number_format($cartTotal ?? 0, 0, ',', '.') }}</span>
                            </div>

                            @if(($cartCount ?? 0) > 0)
                                <div class="space-y-3 mb-6">
                                    <div>
                                        <label class="block text-xs text-gray-500 mb-1 font-medium">Delivery Address</label>
                                        <textarea name="address" rows="2" required placeholder="Full street address..."
                                            class="w-full bg-gray-50 border border-gray-200 text-gray-800 text-sm rounded-xl px-4 py-2 focus:outline-none focus:border-secondary transition-colors resize-none"></textarea>
                                    </div>
                                    <div>
                                        <label class="block text-xs text-gray-500 mb-1 font-medium">Payment Method</label>
                                        <select name="payment_method" required
                                            class="w-full bg-gray-50 border border-gray-200 text-gray-800 text-sm rounded-xl px-4 py-2.5 focus:outline-none focus:border-secondary transition-colors appearance-none cursor-pointer">
                                            <option value="transfer">Bank Transfer</option>
                                            <option value="ewallet">E-Wallet (OVO / GoPay)</option>
                                            <option value="cod">Cash on Delivery</option>
                                        </select>
                                    </div>
                                </div>
                                <button type="submit"
                                    class="btn-primary w-full py-3 rounded-xl text-white text-lg font-display font-700 shadow-lg shadow-primary/30">Checkout
                                    securely</button>
                            @else
                                <button type="button" onclick="closeCart()"
                                    class="w-full py-3 rounded-xl bg-gray-100 text-gray-400 text-lg font-display font-700">Continue
                                    Shopping</button>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
            @push('scripts')
                <script>
                    const cartBtn = document.getElementById('cartBtn');
                    const cartModal = document.getElementById('cartModal');
                    if (cartBtn && cartModal) {
                        cartBtn.addEventListener('click', () => {
                            cartModal.classList.remove('hidden');
                        });
                    }
                    function closeCart() {
                        cartModal.classList.add('hidden');
                    }

                    async function addToCart(medicineId) {
                        try {
                            const response = await fetch("{{ route('medicine.cart.add') }}", {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json'
                                },
                                body: JSON.stringify({
                                    medicine_id: medicineId,
                                    quantity: 1
                                })
                            });

                            if (response.ok) {
                                window.location.reload();
                            } else {
                                const data = await response.json();
                                alert(data.message || 'Error adding to cart');
                            }
                        } catch (error) {
                            console.error('Error:', error);
                        }
                    }

                    async function removeFromCart(cartItemId) {
                        try {
                            const response = await fetch(`/medicine-store/cart/remove/${cartItemId}`, {
                                method: 'DELETE',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json'
                                }
                            });

                            if (response.ok) {
                                window.location.reload();
                            } else {
                                const data = await response.json();
                                alert(data.message || 'Error removing from cart');
                            }
                        } catch (error) {
                            console.error('Error:', error);
                        }
                    }
                </script>
            @endpush
        </div>

        <!-- Search Bar -->
        <div class="relative">
            <input type="text" placeholder="Search medicines, vitamins, supplements..."
                class="input-field w-full pl-12 pr-4 py-3.5 rounded-xl text-sm" />
            <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-500" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </div>

        <!-- Filters -->
        <div class="flex items-center gap-3 flex-wrap">
            <select class="input-field px-4 py-2.5 rounded-xl text-sm appearance-none cursor-pointer">
                <option>All Types</option>
                <option>Prescription</option>
                <option>OTC</option>
                <option>Vitamins</option>
                <option>Supplements</option>
            </select>
            <select class="input-field px-4 py-2.5 rounded-xl text-sm appearance-none cursor-pointer">
                <option>Sort By: Popular</option>
                <option>Sort By: Price Low-High</option>
                <option>Sort By: Price High-Low</option>
                <option>Sort By: Rating</option>
            </select>
            <button
                class="glass-light px-4 py-2.5 rounded-xl text-sm text-gray-400 hover:text-white transition-colors flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                </svg>
                Filter
            </button>
        </div>

        <!-- Medicine Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 stagger">
            @forelse($medicines as $med)
                <div class="glass rounded-2xl overflow-hidden card-hover group cursor-pointer">
                    <!-- Image area -->
                    <div
                        class="h-36 bg-gradient-to-br from-primary/60 to-secondary/40 relative flex items-center justify-center overflow-hidden">
                        <img src="{{ $med->image_url ?? asset('images/medicine-placeholder.png') }}" alt="Medicine image"
                            class="w-full h-full object-cover" />
                        @if($med->tag)
                            <span
                                class="absolute top-2 right-2 text-xs {{ $med->tag_color }} px-2 py-0.5 rounded-lg font-medium">{{ $med->tag }}</span>
                        @endif
                    </div>
                    <!-- Info -->
                    <div class="p-4">
                        <p class="text-xs text-gray-500 mb-1">{{ $med->type }}</p>
                        <p class="font-display font-600 text-white text-sm mb-2">{{ $med->name }}</p>
                        <div class="flex items-center justify-between">
                            <p class="text-secondary text-sm font-medium">Rp. {{ number_format($med->price, 0, ',', '.') }}</p>
                            <button onclick="addToCart({{ $med->id }})"
                                class="w-7 h-7 rounded-lg bg-primary/20 hover:bg-primary/40 flex items-center justify-center text-secondary transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-gray-400">No medicines found.</div>
            @endforelse
        </div>

        <!-- Load More -->
        <div class="flex justify-center pt-4">
            <button
                class="glass-light px-8 py-3 rounded-xl text-sm text-gray-400 hover:text-white transition-colors font-medium">
                Load More
            </button>
        </div>
    </div>
@endsection