@extends('layouts.app')
@section('title', 'Admin Dashboard')
@section('content')

<!-- FontAwesome CDN for Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="max-w-6xl mx-auto px-4 py-8">
    <!-- Header Area -->
    <div class="flex justify-between items-center mb-8 pb-4 border-b border-slate-100">
        <div>
            <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Admin Dashboard</h1>
            <p class="text-sm text-slate-500 mt-1">Manage and update your menu items</p>
        </div>
        <a href="/admin/logout" class="flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-rose-600 transition bg-slate-100 hover:bg-rose-50 px-4 py-2 rounded-xl">
            <i class="fa-solid fa-arrow-right-from-bracket text-xs"></i>
            Logout
        </a>
    </div>

    <!-- Alert Status Messages -->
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

    <!-- Add New Product Panel -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-sm mb-8">
        <div class="flex items-center gap-2 mb-5">
            <i class="fa-solid fa-plus-circle text-amber-500 text-lg"></i>
            <h2 class="font-bold text-slate-800 text-lg">Add New Product</h2>
        </div>
        
        <form method="POST" action="/admin/products" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            @csrf
            <div class="md:col-span-1">
                <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Item Name</label>
                <input type="text" name="name" required placeholder="Ex: Classic Burger"
                    class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-800 focus:outline-none focus:border-amber-500 focus:bg-white transition">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Price (₱)</label>
                <input type="number" name="price" step="0.01" min="0" required placeholder="0.00"
                    class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-800 focus:outline-none focus:border-amber-500 focus:bg-white transition">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Item Image</label>
                <input type="file" name="image" accept="image/*" 
                    class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200 file:cursor-pointer cursor-pointer">
            </div>
            <button type="submit" class="w-full bg-amber-500 hover:bg-amber-600 text-white font-semibold text-sm py-2.5 rounded-xl shadow-sm transition">
                Create Item
            </button>
        </form>
    </div>

    <!-- Inventory / Products List Container -->
    <div class="bg-white border border-slate-200/80 rounded-2xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
            <h2 class="font-bold text-slate-800">Current Inventory</h2>
        </div>

        @if(empty($products))
            <div class="p-12 text-center">
                <i class="fa-solid fa-box-open text-slate-300 text-4xl mb-3 block"></i>
                <p class="text-slate-500 text-sm font-medium">No products found in database.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-slate-500 uppercase text-xs font-bold tracking-wider border-b border-slate-100">
                        <tr>
                            <th class="px-6 py-4 text-left w-32">Visual</th>
                            <th class="px-6 py-4 text-left">Product Name</th>
                            <th class="px-6 py-4 text-left w-40">Price Rate</th>
                            <th class="px-6 py-4 text-center w-48">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($products as $product)
                        <!-- View Row -->
                        <tr id="row-{{ $product['id'] }}" class="hover:bg-slate-50/50 transition">
                            <td class="px-6 py-4">
                                @if(!empty($product['image_url']))
                                    <div class="w-20 h-14 rounded-lg overflow-hidden border border-slate-100 bg-slate-50">
                                        <img src="{{ 'http://localhost:3000' . $product['image_url'] }}" 
                                             alt="{{ $product['name'] }}" class="w-full h-full object-cover">
                                    </div>
                                @else
                                    <div class="w-20 h-14 bg-slate-100 rounded-lg flex flex-col items-center justify-center text-slate-400 gap-1 text-[10px] font-bold uppercase tracking-wider">
                                        <i class="fa-regular fa-image text-sm"></i> None
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4 font-semibold text-slate-800" id="name-{{ $product['id'] }}">
                                {{ $product['name'] }}
                            </td>
                            <td class="px-6 py-4 font-bold text-slate-900" id="price-{{ $product['id'] }}">
                                ₱{{ number_format($product['price'], 2) }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <button onclick="showEdit('{{ $product['id'] }}', '{{ addslashes($product['name']) }}', {{ $product['price'] }})"
                                        class="flex items-center gap-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-3 py-1.5 rounded-lg text-xs transition">
                                        <i class="fa-regular fa-pen-to-square text-[11px]"></i> Edit
                                    </button>

                                    <form method="POST" action="/admin/products/{{ $product['id'] }}/delete" onsubmit="return confirm('Permanently remove this item?')" class="inline">
                                        @csrf
                                        <button type="submit" class="flex items-center gap-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 font-semibold px-3 py-1.5 rounded-lg text-xs transition">
                                            <i class="fa-regular fa-trash-can text-[11px]"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        <!-- Edit Inline Row Panel -->
                        <tr id="edit-row-{{ $product['id'] }}" class="hidden bg-amber-50/40 border-l-4 border-amber-500">
                            <td colspan="4" class="px-6 py-4 bg-amber-50/20">
                                <form method="POST" action="/admin/products/{{ $product['id'] }}" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end bg-white p-4 rounded-xl border border-amber-200/60 shadow-sm">
                                    @csrf
                                    @method('PUT')
                                    <div>
                                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1">Modify Name</label>
                                        <input type="text" name="name" id="edit-name-{{ $product['id'] }}" required
                                            class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-sm font-medium text-slate-800 focus:outline-none focus:border-amber-500 focus:bg-white transition">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1">Modify Price (₱)</label>
                                        <input type="number" name="price" id="edit-price-{{ $product['id'] }}" step="0.01" min="0" required
                                            class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-sm font-medium text-slate-800 focus:outline-none focus:border-amber-500 focus:bg-white transition">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1">Replace Image</label>
                                        <input type="file" name="image" accept="image/*" class="text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200 cursor-pointer">
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <button type="submit" class="flex-1 bg-amber-500 hover:bg-amber-600 text-white font-semibold text-sm py-2 rounded-lg shadow-sm transition">
                                            Save Changes
                                        </button>
                                        <button type="button" onclick="hideEdit('{{ $product['id'] }}')" class="bg-slate-100 hover:bg-slate-200 text-slate-600 font-semibold text-sm py-2 px-3 rounded-lg transition">
                                            Cancel
                                        </button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

<script>
function showEdit(id, name, price) {
    document.getElementById('edit-row-' + id).classList.remove('hidden');
    document.getElementById('edit-name-' + id).value = name;
    document.getElementById('edit-price-' + id).value = price;
}
function hideEdit(id) {
    document.getElementById('edit-row-' + id).classList.add('hidden');
}
</script>
@endsection