<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PromotionRequest;
use App\Models\Promotion;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PromotionController extends Controller
{
    /**
     * Display the promo codes list.
     */
    public function index(): View
    {
        return view('back.promotions.index', [
            'promotions' => $this->promotions(),
        ]);
    }

    /**
     * Return the promo codes table rows, used to refresh the list via AJAX
     * after a create/update/delete without reloading the page.
     */
    public function rows(): View
    {
        return view('back.promotions._rows', [
            'promotions' => $this->promotions(),
        ]);
    }

    /**
     * Store a newly created promo code.
     */
    public function store(PromotionRequest $request): JsonResponse|RedirectResponse
    {
        Promotion::create($request->validated());

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Promo code created successfully.']);
        }

        return redirect()
            ->route('admin.promotions.index')
            ->with('success', 'Promo code created successfully.');
    }

    /**
     * Update the specified promo code.
     */
    public function update(PromotionRequest $request, Promotion $promotion): JsonResponse|RedirectResponse
    {
        $promotion->update($request->validated());

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Promo code updated successfully.']);
        }

        return redirect()
            ->route('admin.promotions.index')
            ->with('success', 'Promo code updated successfully.');
    }

    /**
     * Remove the specified promo code.
     */
    public function destroy(Promotion $promotion): JsonResponse|RedirectResponse
    {
        $promotion->delete();

        if (request()->expectsJson()) {
            return response()->json(['message' => 'Promo code deleted successfully.']);
        }

        return redirect()
            ->route('admin.promotions.index')
            ->with('success', 'Promo code deleted successfully.');
    }

    /**
     * Get the promo codes, most recently created first.
     */
    private function promotions()
    {
        return Promotion::latest()->get();
    }
}
