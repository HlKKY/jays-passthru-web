@extends('layouts.app')
@section('title', "Menu - Jay's Pass-Thru")
@section('content')

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
</style>

<div class="max-w-7xl mx-auto px-4 py-6">
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl mb-6 flex items-center gap-3 shadow-sm">
            <i class="fa-solid fa-circle-check text-emerald-500 text-lg"></i>
            <span class="text-sm font-medium">{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl mb-6 flex items-center gap-3 shadow-sm">
            <i class="fa-solid fa-circle-exclamation text-rose-500 text-lg"></i>
            <span class="text-sm font-medium">{{ session('error') }}</span>
        </div>
    @endif

    <div class="flex flex-col lg:flex-row gap-8">
        <div class="flex-1">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Our Menu</h1>
                    <p class="text-sm text-slate-500 mt-1">Select your favorite meals below</p>
                </div>
            </div>

            @if(empty($products))
                <div class="bg-white border border-slate-100 rounded-2xl p-12 text-center shadow-sm">
                    <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fa-solid fa-utensils text-slate-400 text-xl"></i>
                    </div>
                    <p class="text-slate-500 font-medium">No products available at the moment.</p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                    @foreach($products as $product)
                    <div class="bg-white border border-slate-100 rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition duration-200 flex flex-col group">
                        <div class="relative bg-slate-50 aspect-video w-full overflow-hidden">
                            @if(!empty($product['image_url']))
                                <img src="{{ 'http://localhost:3000' . $product['image_url'] }}" 
                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center text-slate-400 gap-2">
                                    <i class="fa-regular fa-image text-2xl"></i>
                                    <span class="text-xs font-medium uppercase tracking-wider">No Image</span>
                                </div>
                            @endif
                        </div>

                        <div class="p-4 flex flex-col flex-1 justify-between">
                            <div class="mb-4">
                                <h3 class="font-bold text-slate-800 text-base line-clamp-1 group-hover:text-amber-600 transition">
                                    {{ $product['name'] }}
                                </h3>
                                <div class="flex items-baseline gap-1 mt-1">
                                    <span class="text-xs font-semibold text-amber-600">₱</span>
                                    <span class="text-xl font-bold text-amber-600">{{ number_format($product['price'], 2) }}</span>
                                </div>
                            </div>
                            
                            <button
                                onclick="addToCart('{{ $product['id'] }}', '{{ addslashes($product['name']) }}', {{ $product['price'] }})"
                                class="w-full bg-slate-900 hover:bg-amber-500 text-white font-medium text-sm py-2.5 px-4 rounded-xl transition duration-150 flex items-center justify-center gap-2 shadow-sm">
                                <i class="fa-solid fa-plus text-xs"></i>
                                Add to Order
                            </button>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="w-full lg:w-80 flex-shrink-0">
            <div class="bg-white border border-slate-100 rounded-2xl shadow-sm p-5 sticky top-6">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-bag-shopping text-amber-500"></i>
                        <h2 class="font-bold text-slate-800 text-lg">Current Order</h2>
                    </div>
                    <span id="cart-count" class="bg-amber-100 text-amber-800 text-xs font-bold px-2.5 py-0.5 rounded-full">0 items</span>
                </div>

                <div id="cart-items" class="custom-scrollbar space-y-4 my-4 max-h-[320px] overflow-y-auto min-h-[100px] pr-1">
                    <div id="empty-msg" class="text-center py-8">
                        <i class="fa-solid fa-basket-shopping text-slate-300 text-3xl mb-2 block"></i>
                        <p class="text-slate-400 text-sm">Your basket is empty</p>
                    </div>
                </div>

                <div class="border-t border-slate-100 pt-4 space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-sm font-medium text-slate-500">Total Amount</span>
                        <span id="cart-total" class="text-2xl font-bold text-slate-900">₱0.00</span>
                    </div>

                    <form method="POST" action="/menu/order" id="order-form">
                        @csrf
                        <input type="hidden" name="items" id="items-input">
                        <input type="hidden" name="total_price" id="total-input">
                        
                        <div class="mb-4">
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Table Assignment</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                    <i class="fa-solid fa-chair text-sm"></i>
                                </span>
                                <input type="number" name="table_number" min="1" required placeholder="Ex: 5"
                                    class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-9 pr-3 py-2.5 text-sm font-medium text-slate-800 focus:outline-none focus:border-amber-500 focus:bg-white transition">
                            </div>
                        </div>

                        <button type="button" onclick="submitOrder()"
                            class="w-full bg-amber-500 hover:bg-amber-600 active:bg-amber-700 text-white py-3 rounded-xl font-semibold text-sm shadow-sm transition flex items-center justify-center gap-2">
                            <span>Place Order</span>
                            <i class="fa-solid fa-paper-plane text-xs"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let cart = {};

function addToCart(id, name, price) {
    if (cart[id]) {
        cart[id].quantity += 1;
    } else {
        cart[id] = { name, price: parseFloat(price), quantity: 1 };
    }
    renderCart();
}

function changeQty(id, delta) {
    if (!cart[id]) return;
    cart[id].quantity += delta;
    if (cart[id].quantity <= 0) delete cart[id];
    renderCart();
}

function renderCart() {
    const container = document.getElementById('cart-items');
    const countBadge = document.getElementById('cart-count');
    const keys = Object.keys(cart);

    let totalItemCount = 0;
    if (keys.length === 0) {
        container.innerHTML = `
            <div id="empty-msg" class="text-center py-8">
                <i class="fa-solid fa-basket-shopping text-slate-300 text-3xl mb-2 block"></i>
                <p class="text-slate-400 text-sm">Your basket is empty</p>
            </div>`;
        document.getElementById('cart-total').textContent = '₱0.00';
        countBadge.textContent = '0 items';
        return;
    }

    let total = 0;
    let html = '';
    keys.forEach(id => {
        const item = cart[id];
        const subtotal = item.price * item.quantity;
        total += subtotal;
        totalItemCount += item.quantity;
        
        html += `
        <div class="flex flex-col gap-1 bg-slate-50 p-2.5 rounded-xl border border-slate-100/50">
            <div class="flex items-start justify-between gap-2">
                <span class="font-semibold text-slate-800 text-sm truncate flex-1">${item.name}</span>
                <span class="text-xs font-bold text-slate-500 whitespace-nowrap">₱${subtotal.toFixed(2)}</span>
            </div>
            <div class="flex items-center justify-between mt-1 pt-1 border-t border-slate-200/40">
                <span class="text-xs text-slate-400">₱${item.price.toFixed(2)} each</span>
                <div class="flex items-center bg-white border border-slate-200 rounded-lg p-0.5 shadow-sm">
                    <button onclick="changeQty('${id}', -1)" class="w-6 h-6 flex items-center justify-center text-slate-500 hover:bg-slate-100 rounded-md transition text-xs font-bold"><i class="fa-solid fa-minus"></i></button>
                    <span class="w-6 text-center text-xs font-bold text-slate-800">${item.quantity}</span>
                    <button onclick="changeQty('${id}', 1)" class="w-6 h-6 flex items-center justify-center text-slate-500 hover:bg-slate-100 rounded-md transition text-xs font-bold"><i class="fa-solid fa-plus"></i></button>
                </div>
            </div>
        </div>`;
    });

    container.innerHTML = html;
    document.getElementById('cart-total').textContent = '₱' + total.toFixed(2);
    countBadge.textContent = `${totalItemCount} ${totalItemCount === 1 ? 'item' : 'items'}`;
}

function submitOrder() {
    const keys = Object.keys(cart);
    if (keys.length === 0) { alert('Your checkout cart is completely empty.'); return; }
    const tableInput = document.querySelector('[name="table_number"]');
    if (!tableInput.value) { alert('Please supply a target dining table code.'); return; }

    const items = keys.map(id => ({
        name: cart[id].name,
        price: cart[id].price,
        quantity: cart[id].quantity
    }));
    let total = items.reduce((s, i) => s + i.price * i.quantity, 0);

    document.getElementById('items-input').value = JSON.stringify(items);
    document.getElementById('total-input').value = total.toFixed(2);
    document.getElementById('order-form').submit();
}
</script>
@endsection