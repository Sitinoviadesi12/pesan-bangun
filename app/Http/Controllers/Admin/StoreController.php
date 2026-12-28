<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StoreController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', ''));

        $stores = Store::with('user')
            ->withCount('products')
            ->search($search)
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.stores.index', compact('stores', 'search', 'status'));
    }

    public function edit(Store $store): View
    {
        $store->load('user');

        return view('admin.stores.edit', compact('store'));
    }

    public function update(Request $request, Store $store): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'city' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:500'],
            'google_maps_url' => ['nullable', 'url', 'max:500'],
            'whatsapp_number' => Store::whatsappValidationRules($store->id),
            'description' => ['nullable', 'string', 'max:1500'],
            'status' => ['required', Rule::in([
                Store::STATUS_PENDING,
                Store::STATUS_APPROVED,
                Store::STATUS_REJECTED,
                Store::STATUS_INACTIVE,
            ])],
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

        if ($validated['status'] === Store::STATUS_APPROVED && ! $store->approved_at) {
            $store->approved_at = now();
        }

        $store->fill([
            'name' => $validated['name'],
            'city' => $validated['city'],
            'address' => $validated['address'],
            'google_maps_url' => $validated['google_maps_url'] ?? null,
            'whatsapp_number' => Store::normalizeWhatsappNumber($validated['whatsapp_number'] ?? null),
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'],
        ]);

        $store->save();

        return redirect()->route('admin.stores.index')
            ->with('success', "Data toko {$store->name} berhasil diperbarui.");
    }

    public function approve(Store $store): RedirectResponse
    {
        $store->update([
            'status' => Store::STATUS_APPROVED,
            'approved_at' => $store->approved_at ?? now(),
        ]);

        return back()->with('success', "Toko {$store->name} berhasil disetujui dan kini tampil di halaman publik.");
    }

    public function reject(Store $store): RedirectResponse
    {
        $store->update([
            'status' => Store::STATUS_REJECTED,
        ]);

        return back()->with('success', "Pendaftaran toko {$store->name} telah ditolak.");
    }

    public function toggleStatus(Store $store): RedirectResponse
    {
        if ($store->status === Store::STATUS_APPROVED) {
            $store->update(['status' => Store::STATUS_INACTIVE]);
            $message = "Toko {$store->name} berhasil dinonaktifkan.";
        } else {
            $store->update([
                'status' => Store::STATUS_APPROVED,
                'approved_at' => $store->approved_at ?? now(),
            ]);
            $message = "Toko {$store->name} berhasil diaktifkan kembali.";
        }

        return back()->with('success', $message);
    }

    public function destroy(Store $store): RedirectResponse
    {
        if ($store->logo_path && ! str_starts_with($store->logo_path, 'images/')) {
            Storage::disk('public')->delete($store->logo_path);
        }

        if ($store->photo_path && ! str_starts_with($store->photo_path, 'images/')) {
            Storage::disk('public')->delete($store->photo_path);
        }

        foreach ($store->products as $product) {
            if ($product->image_path && ! str_starts_with($product->image_path, 'images/')) {
                Storage::disk('public')->delete($product->image_path);
            }
        }

        $name = $store->name;
        $store->delete();

        return redirect()->route('admin.stores.index')
            ->with('success', "Toko {$name} beserta produknya berhasil dihapus.");
    }
}
