<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Store;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectToRoleDashboard(Auth::user());
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            return back()
                ->withErrors(['email' => 'Email atau kata sandi tidak sesuai.'])
                ->onlyInput('email');
        }

        $user = Auth::user();

        if (! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withErrors(['email' => 'Akun Anda sedang dinonaktifkan oleh admin.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return $this->redirectToRoleDashboard($user)
            ->with('success', 'Selamat datang kembali, '.$user->name.'!');
    }

    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectToRoleDashboard(Auth::user());
        }

        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:25'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'store_name' => ['required', 'string', 'max:150'],
            'city' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:500'],
            'google_maps_url' => ['nullable', 'url', 'max:500'],
            'whatsapp_number' => Store::whatsappValidationRules(),
            'description' => ['nullable', 'string', 'max:1000'],
        ], [
            'whatsapp_number.regex' => 'Nomor WhatsApp harus berupa angka yang valid (contoh: 081234567890).',
        ]);

        $user = DB::transaction(function () use ($validated): User {
            $owner = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'password' => Hash::make($validated['password']),
                'role' => User::ROLE_STORE_OWNER,
                'is_active' => true,
            ]);

            $baseSlug = Str::slug($validated['store_name']);
            $slug = $baseSlug ?: 'toko-bangunan';
            $counter = 1;
            while (Store::where('slug', $slug)->exists()) {
                $slug = "{$baseSlug}-{$counter}";
                $counter++;
            }

            Store::create([
                'user_id' => $owner->id,
                'name' => $validated['store_name'],
                'slug' => $slug,
                'city' => $validated['city'],
                'address' => $validated['address'],
                'google_maps_url' => $validated['google_maps_url'] ?? null,
                'whatsapp_number' => Store::normalizeWhatsappNumber($validated['whatsapp_number'] ?? null),
                'description' => $validated['description'] ?? null,
                'status' => Store::STATUS_PENDING,
            ]);

            return $owner;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('owner.dashboard')
            ->with('success', 'Pendaftaran mitra berhasil! Toko Anda sedang menunggu persetujuan admin sebelum tampil di halaman publik.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Anda telah keluar dari sistem.');
    }

    private function redirectToRoleDashboard(User $user): RedirectResponse
    {
        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'));
        }

        return redirect()->intended(route('owner.dashboard'));
    }
}
