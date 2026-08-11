<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Products</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <div class="page">
        <h1>Products List</h1>

        <div class="actions-bar">
            <a href="{{ route('products.create') }}" class="btn btn-primary">+ Add Product</a>
        </div>

        <div class="card">
            @if ($products->isEmpty())
                <p class="empty-state">No products yet.</p>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Quantity</th>
                            <th>Price</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr>
                                <td>{{ $product->id }}</td>
                                <td><a href="/products/{{ $product->id }}">{{ $product->name }}</a></td>
                                <td>{{ $product->quantity }}</td>
                                <td>${{ number_format($product->price, 2) }}</td>
                                <td>
                                    <div class="actions-cell">
                                        <a href="/products/edit/{{ $product->id }}" class="btn btn-secondary btn-sm">Edit</a>
                                        <form action="/products/{{ $product->id }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    @include('products.partials.footer')
</body>
</html>
