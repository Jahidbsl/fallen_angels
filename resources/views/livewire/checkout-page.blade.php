<div class="w-full max-w-[85rem] py-10 px-4 sm:px-6 lg:px-8 mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 dark:text-white mb-4">
        Checkout
    </h1>

    <form wire:submit.prevent='placeOrder'>
        <div class="grid grid-cols-12 gap-4">
            <!-- Left Section: Shipping and Payment -->
            <div class="md:col-span-12 lg:col-span-8 col-span-12">
                <div class="bg-white rounded-xl shadow p-4 sm:p-7 dark:bg-slate-900">
                    <!-- Shipping Address -->
                    <div class="mb-6">
                        <h2 class="text-xl font-bold underline text-gray-700 dark:text-white mb-2">
                            Shipping Address
                        </h2>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-gray-700 dark:text-white mb-1" for="first_name">First
                                    Name</label>
                                <input wire:model='first_name'
                                    class="w-full rounded-lg border py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none @error('first_name') border-red-500 @enderror"
                                    id="first_name" type="text" />
                                @error('first_name')
                                    <div class="text-red-500 text-sm">{{ $message }}</div>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-gray-700 dark:text-white mb-1" for="last_name">Last
                                    Name</label>
                                <input wire:model='last_name'
                                    class="w-full rounded-lg border py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none @error('last_name') border-red-500 @enderror"
                                    id="last_name" type="text" />
                                @error('last_name')
                                    <div class="text-red-500 text-sm">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-4">
                            <label class="block text-gray-700 dark:text-white mb-1" for="phone">Phone</label>
                            <input wire:model='phone'
                                class="w-full rounded-lg border py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none @error('phone') border-red-500 @enderror"
                                id="phone" type="text" />
                            @error('phone')
                                <div class="text-red-500 text-sm">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mt-4">
                            <label class="block text-gray-700 dark:text-white mb-1" for="address">Address</label>
                            <input wire:model='street_address'
                                class="w-full rounded-lg border py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none @error('street_address') border-red-500 @enderror"
                                id="address" type="text" />
                            @error('street_address')
                                <div class="text-red-500 text-sm">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mt-4">
                            <label class="block text-gray-700 dark:text-white mb-1" for="city">City</label>
                            <input wire:model='city'
                                class="w-full rounded-lg border py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none @error('city') border-red-500 @enderror"
                                id="city" type="text" />
                            @error('city')
                                <div class="text-red-500 text-sm">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4 mt-4">
                            <div>
                                <label class="block text-gray-700 dark:text-white mb-1" for="state">State</label>
                                <input wire:model='state'
                                    class="w-full rounded-lg border py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none @error('state') border-red-500 @enderror"
                                    id="state" type="text" />
                                @error('state')
                                    <div class="text-red-500 text-sm">{{ $message }}</div>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-gray-700 dark:text-white mb-1" for="zip">ZIP Code</label>
                                <input wire:model='zip_code'
                                    class="w-full rounded-lg border py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none @error('zip_code') border-red-500 @enderror"
                                    id="zip" type="text" />
                                @error('zip_code')
                                    <div class="text-red-500 text-sm">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div class="text-lg font-semibold mb-4">Select Payment Method</div>
                    <ul class="grid w-full gap-6 md:grid-cols-2">
                        <li>
                            <input wire:model='payment_method' class="hidden peer" id="cod" type="radio"
                                value="cod" />
                            <label
                                class="inline-flex items-center justify-between w-full p-5 border rounded-lg cursor-pointer peer-checked:border-blue-600 peer-checked:text-blue-600 hover:bg-gray-100 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-gray-700 dark:border-gray-700"
                                for="cod">
                                <span class="text-lg font-semibold">Cash on Delivery</span>
                            </label>
                        </li>
                        <li>
                            <input wire:model='payment_method' class="hidden peer" id="stripe" type="radio"
                                value="stripe" />
                            <label
                                class="inline-flex items-center justify-between w-full p-5 border rounded-lg cursor-pointer peer-checked:border-blue-600 peer-checked:text-blue-600 hover:bg-gray-100 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-gray-700 dark:border-gray-700"
                                for="stripe">
                                <span class="text-lg font-semibold">Stripe</span>
                            </label>
                        </li>
                    </ul>
                    @error('payment_method')
                        <div class="text-red-500 text-sm">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Right Section: Order Summary -->
            <div class="md:col-span-12 lg:col-span-4 col-span-12">
                <div class="bg-white rounded-xl shadow p-4 sm:p-7 dark:bg-slate-900">
                    <div class="text-xl font-bold underline text-gray-700 dark:text-white mb-4">
                        ORDER SUMMARY
                    </div>

                    <!-- Coupon Section -->
                    <div class="mb-4">
                        <label for="coupon_code" class="block text-gray-700 dark:text-white mb-2">Coupon Code</label>
                        <div class="flex gap-2 py-3">
                            <input wire:model.defer="coupon_code" id="coupon_code" type="text"
                                class="w-full rounded-lg border py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none"
                                placeholder="Enter coupon code" />

                            <button type="button" wire:click="applyCoupon"
                                class="bg-blue-500 px-4 rounded-lg text-white hover:bg-blue-600">
                                Apply
                            </button>
                        </div>

                        @if ($coupon_error)
                            <div class="text-red-500 text-sm mt-1">{{ $coupon_error }}</div>
                        @endif

                        @if ($applied_coupon)
                            <div class="text-green-500 text-sm mt-1">
                                Coupon applied: <strong>{{ $applied_coupon->code }}</strong>
                            </div>
                        @endif
                    </div>



                    <!-- Subtotal -->
                    <div class="flex justify-between mb-2 font-bold">
                        <span>Subtotal</span>
                        <span>{{ Number::currency($subtotal, 'USD') }}</span>
                    </div>

                    <!-- Discount -->
                    @if ($discount > 0)
                        <div class="flex justify-between mb-2 font-bold text-green-600">
                            <span>Discount</span>
                            <span>- {{ Number::currency($discount, 'USD') }}</span>
                        </div>
                    @endif

                    <!-- Taxes -->
                    <div class="flex justify-between mb-2 font-bold">
                        <span>Taxes</span>
                        <span>{{ Number::currency(0, 'USD') }}</span>
                    </div>

                    <!-- Shipping -->
                    <div class="flex justify-between mb-2 font-bold">
                        <span>Shipping Cost</span>
                        <span>{{ Number::currency(0, 'USD') }}</span>
                    </div>

                    <hr class="bg-slate-400 my-4 h-1 rounded">

                    <!-- Grand Total -->
                    <div class="flex justify-between mb-2 font-bold text-lg">
                        <span>Grand Total</span>
                        <span>{{ Number::currency($grand_total, 'USD') }}</span>
                    </div>

                    <!-- Place Order Button -->
                    <button type="submit"
                        class="bg-green-500 mt-4 w-full p-3 rounded-lg text-lg text-white hover:bg-green-600">
                        <span wire:loading.remove>Place Order</span>
                        <span wire:loading>Processing...</span>
                    </button>

                    <!-- Basket Summary -->
                    <div class="bg-white mt-4 rounded-xl shadow p-4 sm:p-7 dark:bg-slate-900">
                        <div class="text-xl font-bold underline text-gray-700 dark:text-white mb-2">
                            BASKET SUMMARY
                        </div>
                        <ul class="divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach ($cart_items as $ci)
                                <li class="py-3 sm:py-4" wire:key='{{ $ci['product_id'] }}'>
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0">
                                            <img alt="{{ $ci['name'] }}" class="w-12 h-12 rounded-full"
                                                src="{{ url('Storage/' . $ci['images']) }}" />
                                        </div>
                                        <div class="flex-1 min-w-0 ms-4">
                                            <p class="text-sm font-medium text-gray-900 truncate dark:text-white">
                                                {{ $ci['name'] }}
                                            </p>
                                            <p class="text-sm text-gray-500 truncate dark:text-gray-400">
                                                Quantity: {{ $ci['quantity'] }}
                                            </p>
                                        </div>
                                        <div
                                            class="inline-flex items-center text-base font-semibold text-gray-900 dark:text-white">
                                            {{ Number::currency($ci['total_amount'], 'USD') }}
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                </div>
            </div>
        </div>
    </form>
</div>
