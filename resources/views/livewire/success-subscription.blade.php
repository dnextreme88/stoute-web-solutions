<div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
    <!-- Pricing -->
    <div class="max-w-[85rem] px-4 py-10 sm:px-6 lg:px-8 lg:py-14 mx-auto">
        <p class="text-gray-600 dark:text-gray-400">You are successfully subscribed to the Premium product!</p>

        {{-- Provide price id in 1st param, and product id in 2nd param --}}
        {{-- https://laravel.com/docs/12.x/billing#checking-subscription-status --}}
        @if (auth()->user()->subscribedToPrice(config('cashier.products.premium.monthly_plan'), config('cashier.products.premium.product_id')))
            <p class="text-gray-600 dark:text-gray-400">$4.99 / month</p>
        @elseif (auth()->user()->subscribedToPrice(config('cashier.products.premium.yearly_plan'), config('cashier.products.premium.product_id')))
            <p class="text-gray-600 dark:text-gray-400">$34.99 / year</p>
        @endif
    </div>
    <!-- End Pricing -->
</div>
