<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Checkout</title>
<script src="https://js.stripe.com/v3/"></script>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

<div class="bg-white p-10 rounded-3xl shadow-xl w-full max-w-md">
    <h1 class="text-2xl font-bold mb-6 text-center">Stripe Payment</h1>

    @if(session('error'))
        <p class="bg-red-200 text-red-800 p-3 rounded mb-4">{{ session('error') }}</p>
    @endif

    <form id="payment-form" class="space-y-6" method="POST" action="{{ route('payment') }}">
        @csrf
        <label class="block">
            <span class="text-gray-700">Amount ($)</span>
            <input type="number" name="amount" value="50" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
        </label>

        <label class="block">
            <span class="text-gray-700">Card Details</span>
            <div id="card-element" class="mt-1 p-3 border rounded-md bg-white"></div>
        </label>

        <input type="hidden" name="payment_method" id="payment_method">
        <button id="submit-button" class="w-full py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl transition duration-300">
            Pay Now
        </button>
    </form>
</div>

<script>
const stripe = Stripe("{{ env('STRIPE_KEY') }}");
const elements = stripe.elements();
const cardElement = elements.create('card');
cardElement.mount('#card-element');

const form = document.getElementById('payment-form');
const submitButton = document.getElementById('submit-button');

form.addEventListener('submit', async (e) => {
    e.preventDefault();
    submitButton.disabled = true;

    const {paymentMethod, error} = await stripe.createPaymentMethod({
        type: 'card',
        card: cardElement,
    });

    if(error){
        alert(error.message);
        submitButton.disabled = false;
    } else {
        document.getElementById('payment_method').value = paymentMethod.id;
        form.submit();
    }
});
</script>
</body>
</html>
