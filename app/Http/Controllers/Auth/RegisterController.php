<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\DeliveryMethod;
use App\Models\Shop;
use App\Models\ShopPaymentMethod;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function showRegistrationForm(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'in:pembeli,penjual'],
            'shop_name' => ['required_if:role,penjual', 'nullable', 'string', 'max:120'],
            'village_name' => ['required_if:role,penjual', 'nullable', 'string', 'max:120'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah terdaftar.',
            'phone.required' => 'Nomor WhatsApp / HP wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'shop_name.required_if' => 'Nama toko UMKM wajib diisi untuk akun penjual.',
            'village_name.required_if' => 'Nama desa wajib diisi untuk akun penjual.',
        ]);

        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => mb_strtolower(trim($data['email'])),
                'phone' => $data['phone'],
                'address' => $data['address'] ?? null,
                'password' => Hash::make($data['password']),
            ]);

            $user->assignRole($data['role']);

            if ($data['role'] === 'penjual') {
                $shop = Shop::create([
                    'user_id' => $user->id,
                    'name' => $data['shop_name'],
                    'village_name' => $data['village_name'],
                    'address' => $data['address'] ?? null,
                    'whatsapp_number' => $data['phone'],
                    'pickup_address' => $data['address'] ?? $data['village_name'],
                    'opening_hours' => 'Senin - Sabtu, 08:00 - 17:00',
                    'is_verified' => false,
                    'is_active' => true,
                ]);

                foreach (['pickup', 'village_courier', 'expedition'] as $method) {
                    DeliveryMethod::create([
                        'shop_id' => $shop->id,
                        'type' => $method,
                        'is_enabled' => $method === 'pickup',
                        'flat_rate' => $method === 'expedition' ? 15000 : null,
                    ]);
                }

                foreach (['cash', 'qris_static', 'qris_dynamic'] as $payMethod) {
                    ShopPaymentMethod::create([
                        'shop_id' => $shop->id,
                        'method' => $payMethod,
                        'is_enabled' => $payMethod === 'cash',
                    ]);
                }
            }

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        if ($user->hasRole('penjual')) {
            return redirect('/penjual')->with('success', 'Toko UMKM Anda berhasil didaftarkan! Menunggu verifikasi Admin Desa agar tampil di katalog publik.');
        }

        return redirect()->route('home')->with('success', 'Selamat datang di Marketplace UMKM Desa!');
    }
}
