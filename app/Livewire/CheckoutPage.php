<?php

namespace App\Livewire;

use App\Helpers\CartManagement;
use App\Mail\OrderPlaced;
use App\Models\Address;
use App\Models\Order;
use App\Models\Coupon;
use App\Models\CouponRedemption;
use App\Models\Product;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Title;
use Livewire\Component;
use Stripe\Checkout\Session;
use Stripe\Stripe;
use Carbon\Carbon;

#[Title('Checkout - Fallen Angels')]
class CheckoutPage extends Component
{
    public $first_name;
    public $last_name;
    public $phone;
    public $street_address;
    public $city;
    public $state;
    public $zip_code;
    public $payment_method;

    // Coupon related
    public $coupon_code;
    public $applied_coupon = null;
    public $coupon_error = null;
    public $discount = 0;

    // Totals
    public $subtotal = 0;
    public $grand_total = 0;

    public function mount()
    {
        $cart_items = CartManagement::getCartItemsFromCookie();

        if (count($cart_items) == 0) {
            return redirect('/products');
        }

        $this->calculateTotals();
    }

    /**
     * Coupon Apply
     */
    public function applyCoupon()
    {
        $this->coupon_error = null;
        $this->applied_coupon = null;
        $this->discount = 0;

        $coupon = Coupon::where('code', $this->coupon_code)
            ->where('is_active', true)
            ->first();

        if (!$coupon) {
            $this->coupon_error = 'Invalid coupon code.';
            return;
        }

        $now = now();

        if ($coupon->start_at && $now->lt($coupon->start_at)) {
            $this->coupon_error = 'This coupon is not active yet.';
            return;
        }

        if ($coupon->end_at && $now->gt($coupon->end_at)) {
            $this->coupon_error = 'This coupon has expired.';
            return;
        }

        $alreadyUsed = CouponRedemption::where('coupon_id', $coupon->id)
            ->where('user_id', auth()->id())
            ->count();

        if ($coupon->usage_limit > 0 && $alreadyUsed >= $coupon->usage_limit) {
            $this->coupon_error = 'You have already used this coupon.';
            return;
        }

        // Calculate discount
        if ($coupon->type === 'fixed') {
            $this->discount = min($coupon->value, $this->subtotal);
        } elseif ($coupon->type === 'percent') {
            $this->discount = ($this->subtotal * $coupon->value) / 100;
        }

        $this->applied_coupon = $coupon;
        $this->calculateTotals();
    }





    /**
     * Calculate totals including offers and coupon
     */
    private function calculateTotals()
    {
        $cart_items = CartManagement::getCartItemsFromCookie();
        $this->subtotal = 0;

        foreach ($cart_items as $item) {
            $product = Product::find($item['product_id']);
            $price = $item['unit_amount'];

            // Apply product offer
            if ($product && $product->offer && $product->offer->is_active) {
                $offer = $product->offer;
                if ($offer->type === 'fixed') {
                    $price -= $offer->value;
                } else {
                    $price -= ($price * $offer->value) / 100;
                }
                $price = max(0, $price);
            }

            $this->subtotal += ($price * $item['quantity']);
        }

        $this->grand_total = max(0, $this->subtotal - $this->discount);
    }


    /**
     * Place Order
     */
    public function placeOrder()
    {
        $this->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'phone' => 'required',
            'street_address' => 'required',
            'city' => 'required',
            'state' => 'required',
            'zip_code' => 'required',
            'payment_method' => 'required',
        ]);

        $cart_items = CartManagement::getCartItemsFromCookie();
        $this->calculateTotals();

        $line_items = [];

        foreach ($cart_items as $item) {
            $line_items[] = [
                'price_data' => [
                    'currency' => 'USD',
                    'unit_amount' => $item['unit_amount'] * 100,
                    'product_data' => [
                        'name' => $item['name'],
                    ]
                ],
                'quantity' => $item['quantity'],
            ];
        }

        // Create order
        $order = new Order();
        $order->user_id = auth()->id();
        $order->grand_total = $this->grand_total;
        $order->discount_amount = $this->discount;
        $order->coupon_id = $this->applied_coupon?->id;
        $order->payment_method = $this->payment_method;
        $order->payment_status = 'pending';
        $order->status = 'new';
        $order->currency = 'USD';
        $order->shipping_amount = 0;
        $order->shipping_method = 'none';
        $order->notes = 'Order placed by ' . auth()->user()->name;
        $order->save();

        // Save address
        $address = new Address();
        $address->order_id = $order->id;
        $address->first_name = $this->first_name;
        $address->last_name = $this->last_name;
        $address->phone = $this->phone;
        $address->street_address = $this->street_address;
        $address->city = $this->city;
        $address->state = $this->state;
        $address->zip_code = $this->zip_code;
        $address->save();

        $redirect_url = '';

        // Save order items with offer info
        foreach ($cart_items as $item) {
            $product = Product::find($item['product_id']);
            $offer_id = null;
            $discount_amount = 0;

            if ($product && $product->offer && $product->offer->is_active) {
                $offer_id = $product->offer->id;

                if ($product->offer->type === 'fixed') {
                    $discount_amount = $product->offer->value;
                } elseif ($product->offer->type === 'percent') {
                    $discount_amount = ($item['unit_amount'] * $product->offer->value) / 100;
                }
            }

            $order->orderItems()->create([
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'unit_amount' => $item['unit_amount'],
                'discount_amount' => $discount_amount,
                'total_amount' => ($item['unit_amount'] - $discount_amount) * $item['quantity'],
                'offer_id' => $offer_id,
            ]);
        }

        // Track coupon redemption
        if ($this->applied_coupon) {
            CouponRedemption::create([
                'coupon_id' => $this->applied_coupon->id,
                'user_id' => auth()->id(),
                'order_id' => $order->id,
            ]);
        }

        // Stripe Payment or COD
        if ($this->payment_method === 'stripe') {
            Stripe::setApiKey(env('STRIPE_SECRET'));

            $sessionCheckout = Session::create([
                'payment_method_types' => ['card'],
                'customer_email' => auth()->user()->email,
                'line_items' => $line_items,
                'mode' => 'payment',
                'success_url' => route('success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('cancel'),
            ]);



            $redirect_url = $sessionCheckout->url;
        } else {
            $redirect_url = route('success');
        }
        $order->save();
        $address->order_id = $order->id;
        $address->save;
        $order->orderItems()->createMany($cart_items);
        // Clear cart
        CartManagement::clearCartItems();

        // Send email
        Mail::to(auth()->user())->send(new OrderPlaced($order));

        return redirect($redirect_url);
    }

    public function render()
    {
        $cart_items = CartManagement::getCartItemsFromCookie();
        $this->calculateTotals();

        return view('livewire.checkout-page', [
            'cart_items' => $cart_items,
            'subtotal' => $this->subtotal,
            'discount' => $this->discount,
            'grand_total' => $this->grand_total,
            'applied_coupon' => $this->applied_coupon,
            'coupon_error' => $this->coupon_error,
        ]);
    }
}
