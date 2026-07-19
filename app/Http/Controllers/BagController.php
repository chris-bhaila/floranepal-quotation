<?php

namespace App\Http\Controllers;

use App\Models\QuoteCart;
use App\Models\QuoteCartItem;
use App\Models\QuoteInquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BagController extends Controller
{
    public function index(Request $request): View
    {
        $cart = $this->cart($request);
        $cart->load('items.plant.nursery');

        // The bag modal fetches this same route over AJAX and swaps the
        // fragment straight into its body, so it never has to duplicate
        // the markup or navigate the page away from wherever it was opened.
        if ($request->ajax()) {
            return view('bag._content', ['cart' => $cart]);
        }

        return view('bag.index', ['cart' => $cart]);
    }

    public function store(Request $request): RedirectResponse|View
    {
        $data = $request->validate([
            'plant_id' => ['required', 'integer', 'exists:plants,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cart = $this->cart($request);

        $item = QuoteCartItem::firstOrNew([
            'quote_cart_id' => $cart->id,
            'plant_id' => $data['plant_id'],
        ]);
        $item->quantity = ($item->exists ? $item->quantity : 0) + $data['quantity'];
        $item->save();

        return $this->respond($request, $cart, 'Added to your bag.');
    }

    public function update(Request $request, QuoteCartItem $item): RedirectResponse|View
    {
        $this->authorizeItem($request, $item);

        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $item->update(['quantity' => $data['quantity']]);

        return $this->respond($request, $this->cart($request), 'Bag updated.');
    }

    public function destroy(Request $request, QuoteCartItem $item): RedirectResponse|View
    {
        $this->authorizeItem($request, $item);

        $item->delete();

        return $this->respond($request, $this->cart($request), 'Removed from your bag.');
    }

    public function send(Request $request): View
    {
        $cart = $this->cart($request);
        $cart->load('items.plant.nursery');

        abort_if($cart->items->isEmpty(), 400, 'Your bag is empty.');

        $inquiries = DB::transaction(function () use ($request, $cart) {
            $inquiries = $cart->items
                ->groupBy('plant.nursery_id')
                ->map(function ($items, $nurseryId) use ($request) {
                    $inquiry = QuoteInquiry::create([
                        'user_id' => $request->user()->id,
                        'nursery_id' => $nurseryId,
                    ]);

                    foreach ($items as $item) {
                        $inquiry->items()->create([
                            'plant_id' => $item->plant_id,
                            'quantity' => $item->quantity,
                            'price_at_send' => $item->plant->effective_price,
                        ]);
                    }

                    return $inquiry;
                })
                ->values();

            $cart->items()->delete();

            return $inquiries;
        });

        $inquiries->load('nursery', 'items.plant');

        return view('bag.sent', ['inquiries' => $inquiries]);
    }

    private function cart(Request $request): QuoteCart
    {
        return $request->attributes->get('quoteCart');
    }

    /**
     * Cart items aren't tied to a policy/gate, so ownership is verified by
     * matching the item's cart to the cart resolved for the signed-in user.
     */
    private function authorizeItem(Request $request, QuoteCartItem $item): void
    {
        abort_unless($item->quote_cart_id === $this->cart($request)->id, 404);
    }

    /**
     * The bag item forms (add/update/remove) are submitted both from inside
     * the bag modal — via fetch, which needs the refreshed fragment back so
     * it can swap it in without leaving the page — and from plain full-page
     * forms elsewhere (nursery/plant listings), which expect the usual
     * redirect-back-with-flash behavior.
     */
    private function respond(Request $request, QuoteCart $cart, string $status): RedirectResponse|View
    {
        if ($request->ajax()) {
            $cart->load('items.plant.nursery');

            return view('bag._content', ['cart' => $cart]);
        }

        return back()->with('status', $status);
    }
}
