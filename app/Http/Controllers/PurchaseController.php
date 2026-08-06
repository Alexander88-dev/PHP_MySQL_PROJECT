<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PurchaseController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim(
            (string) $request->query('search', '')
        );

        $status = trim(
            (string) $request->query('status', '')
        );

        $purchase = Purchase::query()
            ->search($search)
            ->status($status)
            ->latest()
            ->paginate(5)
            ->withQueryString();
        return view('purchases.index', [
            'purchases' => $purchase,
            'search' => $search,
            'selectedStatus' => $status,
            'statuses' => Purchase::statuses(),
        ]);
    }

    public function create(): View
    {
        return view('purchases.create', [
            'purchase' => new Purchase(),
            'statuses' => Purchase::statuses(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([]);

        $purchase = Purchase::create($validated);

        return redirect()
            ->route('purchases.show', $purchase)
            ->with('success', 'Продукт успешно добавлен');
    }


    public function show(Purchase $purchase): View
    {
        return view('purchases.show', [
            'purchase' => $purchase
        ]);
    }


    public function edit(Purchase $purchase): View
    {
        return view('purchases.edit', [
            'purchase' => $purchase,
            'statuses' => Purchase::statuses(),
        ]);
    }


    public function update(Request $request, Purchase $purchase): RedirectResponse
    {
        $purchase->update(
            $request->validated()
        );

        return redirect()
            ->route('purchases.show', $purchase)
            ->with(
                'success',
                'Продукт успешно обнавлён'
            );
    }


    public function destroy(Purchase $purchase): RedirectResponse
    {
        $purchase->delete();

        return redirect()
            ->route('purchases.index')
            ->with(
                'success',
                'Продукт успешно удаленён.'
            );
    }
}
