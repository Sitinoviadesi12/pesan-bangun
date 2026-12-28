<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class StoreProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $store = $request->user()->store;
        abort_if(! $store, 404, 'Profil toko belum tersedia.');

        return view('owner.store.edit', compact('store'));
    }

    public function update(Request $request): RedirectResponse
    {
        $store = $request->user()->store;
        abort_if(! $store, 404, 'Profil toko belum tersedia.');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'city' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:500'],
            'google_maps_url' => ['nullable', 'url', 'max:500'],
            'whatsapp_number' => Store::whatsappValidationRules($store->id),
            'description' => ['nullable', 'string', 'max:1500'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ], [
            'whatsapp_number.regex' => 'Nomor WhatsApp harus berupa angka yang valid (contoh: 081234567890).',
            'logo.image' => 'Logo toko harus berupa file gambar.',
            'logo.max' => 'Ukuran logo maksimal 2 MB.',
            'photo.image' => 'Foto toko harus berupa file gambar.',
            'photo.max' => 'Ukuran foto toko maksimal 3 MB.',
        ]);

        if ($store->name !== $validated['name']) {
            $baseSlug = Str::slug($validated['name']) ?: 'toko-bangunan';
            $slug = $baseSlug;
            $counter = 1;
            while (Store::where('slug', $slug)->where('id', '!=', $store->id)->exists()) {
                $slug = "{$baseSlug}-{$counter}";
                $counter++;
            }
            $store->slug = $slug;
        }

        if ($request->boolean('remove_logo') && $store->logo_path) {
            if (! str_starts_with($store->logo_path, 'images/')) {
                Storage::disk('public')->delete($store->logo_path);
            }
            $store->logo_path = null;
        }

        if ($request->hasFile('logo')) {
            if ($store->logo_path && ! str_starts_with($store->logo_path, 'images/')) {
                Storage::disk('public')->delete($store->logo_path);
            }
            $store->logo_path = $request->file('logo')->store('stores/logos', 'public');
        }

        if ($request->boolean('remove_photo') && $store->photo_path) {
            if (! str_starts_with($store->photo_path, 'images/')) {
                Storage::disk('public')->delete($store->photo_path);
            }
            $store->photo_path = null;
        }

        if ($request->hasFile('photo')) {
            if ($store->photo_path && ! str_starts_with($store->photo_path, 'images/')) {
                Storage::disk('public')->delete($store->photo_path);
            }
            $store->photo_path = $request->file('photo')->store('stores/photos', 'public');
        }

        $store->fill([
            'name' => $validated['name'],
            'city' => $validated['city'],
            'address' => $validated['address'],
            'google_maps_url' => $validated['google_maps_url'] ?? null,
            'whatsapp_number' => Store::normalizeWhatsappNumber($validated['whatsapp_number'] ?? null),
            'description' => $validated['description'] ?? null,
        ]);

        $store->save();

        return redirect()->route('owner.store.edit')
            ->with('success', 'Profil toko berhasil diperbarui.');
    }
}
