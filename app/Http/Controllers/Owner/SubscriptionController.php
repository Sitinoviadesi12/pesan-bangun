<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\StoreSubscription;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SubscriptionController extends Controller
{
    public function index(Request $request): View
    {
        $store = $request->user()->store()->first();
        abort_if(! $store, 404, 'Profil toko belum tersedia.');

        $subscriptions = $store->subscriptions()->paginate(10);
        $hasPending = $store->subscriptions()
            ->where('status', StoreSubscription::STATUS_PENDING)
            ->exists();

        return view('owner.subscriptions.index', compact('store', 'subscriptions', 'hasPending'));
    }

    public function store(Request $request): RedirectResponse
    {
        $store = $request->user()->store()->first();
        abort_if(! $store, 404, 'Profil toko belum tersedia.');

        $validated = $request->validate([
            'type' => [
                'required',
                Rule::in([
                    StoreSubscription::TYPE_ACTIVATION,
                    StoreSubscription::TYPE_MONTHLY,
                    StoreSubscription::TYPE_ACTIVATION_AND_MONTHLY,
                ]),
            ],
            'duration_months' => ['nullable', 'integer', 'min:1', 'max:12'],
            'payment_method' => ['nullable', 'string', 'max:100'],
            'payment_proof' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'payment_proof.image' => 'Bukti pembayaran harus berupa file gambar (JPG, PNG, atau WEBP).',
            'payment_proof.max' => 'Ukuran file bukti pembayaran maksimal 3 MB.',
        ]);

        if ($validated['type'] === StoreSubscription::TYPE_ACTIVATION && $store->hasPaidActivation()) {
            return back()
                ->withInput()
                ->with('error', 'Biaya aktivasi toko sudah terbayar sebelumnya. Silakan pilih Perpanjangan Langganan Bulanan.');
        }

        if ($validated['type'] === StoreSubscription::TYPE_ACTIVATION_AND_MONTHLY && $store->hasPaidActivation()) {
            return back()
                ->withInput()
                ->with('error', 'Biaya aktivasi toko sudah terbayar sebelumnya. Silakan pilih Langganan Bulanan.');
        }

        if ($validated['type'] === StoreSubscription::TYPE_MONTHLY && ! $store->hasPaidActivation()) {
            return back()
                ->withInput()
                ->with('error', 'Biaya aktivasi toko (Rp100.000) belum dibayar. Pilih Paket Aktivasi + Langganan Bulanan atau Biaya Aktivasi Toko terlebih dahulu.');
        }

        $months = $validated['type'] === StoreSubscription::TYPE_ACTIVATION
            ? 0
            : (int) ($validated['duration_months'] ?? 1);

        $amount = StoreSubscription::calculateAmount($validated['type'], max(1, $months));

        $proofPath = null;
        if ($request->hasFile('payment_proof')) {
            $proofPath = $request->file('payment_proof')->store('subscriptions/proofs', 'public');
        }

        StoreSubscription::create([
            'store_id' => $store->id,
            'type' => $validated['type'],
            'amount' => $amount,
            'duration_months' => $months,
            'status' => StoreSubscription::STATUS_PENDING,
            'payment_method' => $validated['payment_method'] ?: 'QRIS',
            'payment_proof_path' => $proofPath,
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('owner.subscriptions.index')
            ->with('success', 'Pengajuan pembayaran langganan berhasil dikirim dan sedang menunggu verifikasi admin.');
    }
}
