<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Store;
use App\Models\StoreSubscription;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SubscriptionController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', ''));

        $subscriptions = StoreSubscription::with(['store.user', 'verifier'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->whereHas('store', function ($storeQuery) use ($search): void {
                    $storeQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('city', 'like', "%{$search}%");
                });
            })
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        $stores = Store::orderBy('name')->get(['id', 'name', 'activation_paid_at', 'subscription_ends_at']);

        $stats = [
            'total_revenue' => (int) StoreSubscription::where('status', StoreSubscription::STATUS_ACTIVE)->sum('amount'),
            'pending_count' => StoreSubscription::where('status', StoreSubscription::STATUS_PENDING)->count(),
            'active_stores' => Store::whereDate('subscription_ends_at', '>=', today())->count(),
            'activated_stores' => Store::whereNotNull('activation_paid_at')->count(),
        ];

        return view('admin.subscriptions.index', compact('subscriptions', 'stores', 'stats', 'search', 'status'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'store_id' => ['required', 'exists:stores,id'],
            'type' => [
                'required',
                Rule::in([
                    StoreSubscription::TYPE_ACTIVATION,
                    StoreSubscription::TYPE_MONTHLY,
                    StoreSubscription::TYPE_ACTIVATION_AND_MONTHLY,
                ]),
            ],
            'duration_months' => ['nullable', 'integer', 'min:1', 'max:12'],
            'payment_method' => ['required', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $store = Store::findOrFail($validated['store_id']);

        if (
            in_array($validated['type'], [StoreSubscription::TYPE_ACTIVATION, StoreSubscription::TYPE_ACTIVATION_AND_MONTHLY], true)
            && $store->hasPaidActivation()
        ) {
            return back()
                ->withInput()
                ->with('error', "Toko {$store->name} sudah melunasi biaya aktivasi toko sebelumnya.");
        }

        $months = $validated['type'] === StoreSubscription::TYPE_ACTIVATION
            ? 0
            : (int) ($validated['duration_months'] ?? 1);

        $subscription = StoreSubscription::create([
            'store_id' => $store->id,
            'type' => $validated['type'],
            'amount' => StoreSubscription::calculateAmount($validated['type'], max(1, $months)),
            'duration_months' => $months,
            'status' => StoreSubscription::STATUS_PENDING,
            'payment_method' => $validated['payment_method'],
            'notes' => $validated['notes'] ?? null,
        ]);

        $subscription->activate($request->user(), $validated['notes'] ?? null);

        return redirect()->route('admin.subscriptions.index')
            ->with('success', "Pembayaran {$subscription->type_label} untuk {$store->name} berhasil dicatat dan diaktifkan.");
    }

    public function approve(Request $request, StoreSubscription $subscription): RedirectResponse
    {
        if ($subscription->status === StoreSubscription::STATUS_ACTIVE) {
            return back()->with('error', 'Tagihan langganan ini sudah diverifikasi sebelumnya.');
        }

        $subscription->activate($request->user(), $request->input('notes'));

        return back()->with('success', "Pembayaran {$subscription->store->name} sebesar {$subscription->formatted_amount} berhasil diverifikasi.");
    }

    public function reject(Request $request, StoreSubscription $subscription): RedirectResponse
    {
        $validated = $request->validate([
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $reason = trim((string) ($validated['notes'] ?? ''));

        $subscription->update([
            'status' => StoreSubscription::STATUS_REJECTED,
            'verified_at' => now(),
            'verified_by' => $request->user()->id,
            'notes' => $reason !== '' ? $reason : $subscription->notes,
        ]);

        return back()->with('success', "Pengajuan pembayaran dari {$subscription->store->name} ditolak.");
    }
}
