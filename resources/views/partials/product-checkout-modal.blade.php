{{-- =====================================================
     PRODUCT CHECKOUT POPUP
====================================================== --}}

<div
    id="product-checkout-modal"
    class="fixed inset-0 z-[100] hidden items-center justify-center bg-slate-950/60 px-4 py-6"
    aria-hidden="true"
>
    <div
        class="relative max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-2xl bg-white p-6 shadow-2xl sm:p-8"
        role="dialog"
        aria-modal="true"
        aria-labelledby="checkout-heading"
    >

        {{-- CLOSE BUTTON --}}
        <button
            type="button"
            onclick="closeProductCheckout()"
            class="absolute right-5 top-5 flex h-9 w-9 items-center justify-center rounded-full bg-slate-100 text-xl text-slate-600 transition hover:bg-slate-200"
            aria-label="Close checkout"
        >
            &times;
        </button>

        {{-- POPUP HEADING --}}
        <div class="mb-6 pr-10">
            <span class="text-xs font-bold uppercase tracking-wider text-[#4169E1]">
                Skillful Computers
            </span>

            <h2 id="checkout-heading" class="mt-2 text-2xl font-bold text-[#102544]">
                Complete Your Order
            </h2>

            <p class="mt-2 text-sm text-slate-500">
                Enter your contact details to place your order.
            </p>
        </div>

        {{-- SELECTED PRODUCT --}}
        <div class="mb-6 rounded-xl border border-[#D1DCEB] bg-[#F7FAFF] p-4">

            <p class="mb-1 text-xs font-semibold uppercase tracking-wide text-slate-500">
                Selected Product
            </p>

            <h3 id="checkout-product-name" class="text-base font-bold text-[#102544]">
                Product name
            </h3>

            <p class="mt-2 text-sm text-slate-600">
                Category:
                <span id="checkout-product-category" class="font-semibold text-[#102544]">
                    Product category
                </span>
            </p>

            <p class="mt-2 text-lg font-extrabold text-[#4169E1]">
                KSh <span id="checkout-product-price">0.00</span>
            </p>

        </div>

        {{-- CHECKOUT FORM --}}
        <form
            id="product-checkout-form"
            action="{{ route('online-inquiries.store') }}"
            method="POST"
            class="flex flex-col gap-4"
        >
            @csrf

            {{-- PRODUCT ID --}}
            <input
                type="hidden"
                name="product_id"
                id="checkout-product-id"
            >

            {{-- CATEGORY --}}
            <input
                type="hidden"
                name="category"
                id="checkout-category-input"
            >

            {{-- PRODUCT NAME --}}
            <input
                type="hidden"
                name="item_service"
                id="checkout-product-input"
            >

            {{-- CUSTOMER NAME --}}
            <div>
                <label for="checkout-full-name" class="mb-2 block text-sm font-semibold text-slate-700">
                    Full Name <span class="text-red-500">*</span>
                </label>

                <input
                    type="text"
                    id="checkout-full-name"
                    name="full_name"
                    required
                    minlength="4"
                    maxlength="255"
                    autocomplete="name"
                    placeholder="Enter your full name"
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-[#4169E1] focus:ring-2 focus:ring-[#4169E1]/20"
                >
            </div>

            {{-- PHONE NUMBER --}}
            <div>
                <label for="checkout-phone" class="mb-2 block text-sm font-semibold text-slate-700">
                    Phone Number <span class="text-red-500">*</span>
                </label>

                <input
                    type="tel"
                    id="checkout-phone"
                    name="phone_number"
                    required
                    pattern="(07|01)[0-9]{8}"
                    minlength="10"
                    maxlength="10"
                    autocomplete="tel"
                    placeholder="07XXXXXXXX"
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-[#4169E1] focus:ring-2 focus:ring-[#4169E1]/20"
                >
            </div>

            {{-- QUANTITY --}}
            <div>
                <label for="checkout-quantity" class="mb-2 block text-sm font-semibold text-slate-700">
                    Quantity <span class="text-red-500">*</span>
                </label>

                <input
                    type="number"
                    id="checkout-quantity"
                    name="quantity"
                    value="1"
                    min="1"
                    required
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-[#4169E1] focus:ring-2 focus:ring-[#4169E1]/20"
                >
            </div>

            {{-- OPTIONAL ORDER DETAILS --}}
            <div>
                <label for="checkout-order-details" class="mb-2 block text-sm font-semibold text-slate-700">
                    Additional Details
                    <span class="font-normal text-slate-400">(Optional)</span>
                </label>

                <textarea
                    id="checkout-order-details"
                    name="order_details"
                    rows="3"
                    maxlength="1000"
                    placeholder="Any additional information about your order?"
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-[#4169E1] focus:ring-2 focus:ring-[#4169E1]/20"
                ></textarea>
            </div>

            {{-- SUBMIT BUTTON --}}
            <button
                type="submit"
                class="mt-2 inline-flex min-h-12 w-full items-center justify-center rounded-full bg-[#CC5500] px-6 py-3 text-sm font-bold text-white transition-colors duration-150 hover:bg-[#A94400]"
            >
                Submit Order
            </button>

            <p class="text-center text-xs text-slate-500">
                Our team will contact you to confirm your order.
            </p>

        </form>

    </div>
</div>



<script>
    function openProductCheckout(id, name, category, price) {
        const modal = document.getElementById('product-checkout-modal');

        if (!modal) return;

        document.getElementById('checkout-product-id').value = id;
        document.getElementById('checkout-product-name').textContent = name;
        document.getElementById('checkout-product-category').textContent = category || 'Uncategorized';
        document.getElementById('checkout-product-price').textContent = price;

        document.getElementById('checkout-product-input').value = name;
        document.getElementById('checkout-category-input').value = category || '';

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        modal.setAttribute('aria-hidden', 'false');

        document.body.classList.add('overflow-hidden');

        document.getElementById('checkout-full-name').focus();
    }

    function openGeneralCheckout() {
        openProductCheckout('', 'General Order Inquiry', 'General Inquiry', 'To be confirmed');
    }

    function closeProductCheckout() {
        const modal = document.getElementById('product-checkout-modal');

        if (!modal) return;

        modal.classList.add('hidden');
        modal.classList.remove('flex');
        modal.setAttribute('aria-hidden', 'true');

        document.body.classList.remove('overflow-hidden');
    }

    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('product-checkout-modal');

        if (!modal) return;

        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                closeProductCheckout();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeProductCheckout();
            }
        });
    });
</script>