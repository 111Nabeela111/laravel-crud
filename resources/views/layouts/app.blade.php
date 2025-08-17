<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel CRUD</title>
    <!-- Tailwind CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <!-- Feather Icons CDN -->
    <script src="https://unpkg.com/feather-icons"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <!-- Navbar -->
    <nav class="bg-blue-500 text-white shadow-md">
        <div class="max-w-6xl mx-auto px-4 py-3 flex justify-between items-center">
            <div class="text-2xl font-bold">My CRUD App</div>
            <div class="space-x-4">
                <a href="{{ route('products.index') }}" class="hover:underline">Products List</a>
                <a href="{{ route('products.create') }}" class="hover:underline">Add Product</a>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    <div class="max-w-4xl mx-auto mt-6 px-4">
        @if(session('success'))
            <div class="flash-message mb-4 p-4 rounded bg-green-100 text-green-800 border border-green-300">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="flash-message mb-4 p-4 rounded bg-red-100 text-red-800 border border-red-300">
                {{ session('error') }}
            </div>
        @endif
    </div>

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-8">
        @yield('content')
    </div>

    <script>
        feather.replace(); // render feather icons

        // Auto-hide flash messages after 4 seconds
        setTimeout(() => {
            document.querySelectorAll('.flash-message').forEach(flash => flash.style.display = 'none');
        }, 4000);
    </script>

</body>
</html>
