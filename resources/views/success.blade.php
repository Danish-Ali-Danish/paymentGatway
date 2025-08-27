<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Payment Successful</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-green-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-10 rounded-3xl shadow-xl w-full max-w-md text-center">
        <h1 class="text-3xl font-bold mb-4 text-green-700">✅ Payment Successful!</h1>
        <p class="text-gray-700 mb-6">Thank you for your payment of ${{ session('amount', '0') }}.</p>
        <a href="{{ route('checkout') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded-xl transition duration-300">Make Another Payment</a>
    </div>
</body>
</html>
