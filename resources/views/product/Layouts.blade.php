<!DOCTYPE html>
<html>
<head>
    <title>Product Information</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <!-- Navigation Bar -->
    <nav class="bg-blue-600 text-white p-4">
        <div class="container mx-auto flex justify-between">
            <div class="flex space-x-4">
                <a href="{{ route('products.index') }}" class="hover:underline">Home</a>
                <a href="#add-product" class="hover:underline">Add Product</a>
                <a href="#search" class="hover:underline">Search</a>
            </div>
            <div>
                <a href="#" class="hover:underline">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mx-auto p-4">
        <h1 class="text-2xl font-bold mb-4">Product Information</h1>

        <!-- Display Success Message -->
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 p-2 mb-4 rounded">
                {{ session('success') }}
            </div>
        @endif

        <!-- Add Product Form -->
        <form action="{{ route('products.store') }}" method="POST" id="add-product" class="mb-4">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <input type="text" name="name" placeholder="Product Name" class="p-2 border" required>
                <input type="text" name="category" placeholder="Product Category" class="p-2 border" required>
                <input type="number" name="quantity" placeholder="Product Quantity" class="p-2 border" required>
                <input type="number" step="0.01" name="price" placeholder="Product Price" class="p-2 border" required>
            </div>
            <button type="submit" class="mt-2 bg-blue-500 text-white p-2 rounded">Add Product</button>

            <!-- Display Validation Errors -->
            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 p-2 mt-2 rounded">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </form>

        <!-- Product Table -->
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-200">
                    <th class="p-2 border">ID</th>
                    <th class="p-2 border">Name</th>
                    <th class="p-2 border">Category</th>
                    <th class="p-2 border">Quantity</th>
                    <th class="p-2 border">Price</th>
                    <th class="p-2 border">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td class="p-2 border">{{ $product->id }}</td>
                        <td class="p-2 border">{{ $product->name }}</td>
                        <td class="p-2 border">{{ $product->category }}</td>
                        <td class="p-2 border">{{ $product->quantity }}</td>
                        <td class="p-2 border">${{ number_format($product->price, 2) }}</td>
                        <td class="p-2 border">
                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-2 border text-center">No products found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Search Form -->
        <form action="{{ route('products.search') }}" method="GET" id="search" class="mt-4">
            <input type="text" name="name" placeholder="Search by Product Name" class="p-2 border" value="{{ request('name') }}">
            <button type="submit" class="bg-green-500 text-white p-2 rounded">Search</button>
        </form>
    </div>
</body>
</html>
