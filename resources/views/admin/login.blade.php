@extends('layouts.app')
@section('title', 'Admin Login')
@section('content')

<!-- FontAwesome CDN for Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="max-w-md mx-auto mt-20 px-4">
    <div class="bg-white border border-slate-200/80 rounded-2xl p-8 shadow-sm">
        
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="w-12 h-12 bg-amber-500 rounded-2xl flex items-center justify-center text-white font-black text-lg shadow-sm shadow-amber-500/20 mx-auto mb-3">
                J
            </div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Admin Portal</h1>
            <p class="text-sm text-slate-500 mt-1">Sign in to manage your pass-thru system</p>
        </div>

        <!-- Alert Status Messages -->
        @if(session('error'))
            <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl mb-6 flex items-center gap-3 shadow-sm">
                <i class="fa-solid fa-circle-exclamation text-rose-500 text-lg"></i>
                <span class="text-sm font-medium">{{ session('error') }}</span>
            </div>
        @endif

        <!-- Form -->
        <form method="POST" action="/admin/login" class="space-y-5">
            @csrf
            
            <div>
                <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Username</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                        <i class="fa-regular fa-user text-sm"></i>
                    </span>
                    <input type="text" name="username" required autocomplete="username" placeholder="Enter your username"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-10 pr-4 py-2.5 text-sm font-medium text-slate-800 focus:outline-none focus:border-amber-500 focus:bg-white transition">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Password</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                        <i class="fa-solid fa-lock text-sm"></i>
                    </span>
                    <input type="password" name="password" required autocomplete="current-password" placeholder="••••••••"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-10 pr-4 py-2.5 text-sm font-medium text-slate-800 focus:outline-none focus:border-amber-500 focus:bg-white transition">
                </div>
            </div>

            <button type="submit" 
                class="w-full bg-amber-500 hover:bg-amber-600 active:bg-amber-700 text-white font-semibold text-sm py-3 rounded-xl shadow-sm transition flex items-center justify-center gap-2 mt-2">
                <span>Sign In</span>
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </button>
        </form>
        
    </div>
</div>
@endsection