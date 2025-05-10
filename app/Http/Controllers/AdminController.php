<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AdminController extends Controller
{
    private $apiBase = 'http://localhost:3000/api';
    private $adminUser = 'jay';
    private $adminPass = 'jay12345';

    public function showLogin()
    {
        if (session('admin_logged_in')) return redirect('/admin');
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        if ($request->username === $this->adminUser && $request->password === $this->adminPass) {
            session(['admin_logged_in' => true]);
            return redirect('/admin');
        }
        return back()->with('error', 'Invalid credentials.');
    }

    public function logout()
    {
        session()->forget('admin_logged_in');
        return redirect('/admin/login');
    }

    public function index()
    {
        if (!session('admin_logged_in')) return redirect('/admin/login');
        try {
            $response = Http::get("{$this->apiBase}/products");
            $products = $response->successful() ? $response->json() : [];
        } catch (\Exception $e) {
            $products = [];
        }
        return view('admin.index', compact('products'));
    }

    public function store(Request $request)
    {
        if (!session('admin_logged_in')) return redirect('/admin/login');

        $request->validate([
            'name'  => 'required|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image',
        ]);

        try {
            $http = Http::asMultipart()
                ->attach('name', $request->name)
                ->attach('price', (string) $request->price);

            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $http = $http->attach('image', file_get_contents($file->getRealPath()), $file->getClientOriginalName());
            }

            $response = $http->post("{$this->apiBase}/products");

            if ($response->successful()) {
                return back()->with('success', 'Product added.');
            }
            return back()->with('error', 'Failed to add product: ' . $response->body());
        } catch (\Exception $e) {
            return back()->with('error', 'API error: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        if (!session('admin_logged_in')) return redirect('/admin/login');

        $request->validate([
            'name'  => 'required|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image',
        ]);

        try {
            $http = Http::asMultipart()
                ->attach('name', $request->name)
                ->attach('price', (string) $request->price);

            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $http = $http->attach('image', file_get_contents($file->getRealPath()), $file->getClientOriginalName());
            }

            $response = $http->put("{$this->apiBase}/products/{$id}");

            if ($response->successful()) {
                return back()->with('success', 'Product updated.');
            }
            return back()->with('error', 'Failed to update: ' . $response->body());
        } catch (\Exception $e) {
            return back()->with('error', 'API error: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        if (!session('admin_logged_in')) return redirect('/admin/login');

        try {
            $response = Http::delete("{$this->apiBase}/products/{$id}");
            if ($response->successful()) {
                return back()->with('success', 'Product deleted.');
            }
            return back()->with('error', 'Failed to delete: ' . $response->body());
        } catch (\Exception $e) {
            return back()->with('error', 'API error: ' . $e->getMessage());
        }
    }
}
