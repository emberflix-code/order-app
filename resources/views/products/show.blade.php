<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $product->name }}</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <div class="page">
        <h1>{{ $product->name }}</h1>

        <div class="card">
            <p><strong>Description</strong><br>
                {{ $product->description ?: 'No description provided.' }}
            </p>

            <p><strong>Price</strong><br>
                ${{ number_format($product->price, 2) }}
            </p>

            <p><strong>Quantity</strong><br>
                {{ $product->quantity }}
            </p>

            <div class="form-actions">
                <a href="/products/edit/{{ $product->id }}" class="btn btn-secondary">Edit</a>
                <a href="{{ route('products.index') }}" class="btn btn-secondary">Back to Products</a>
            </div>
        </div>
    </div>

    @include('products.partials.footer')
</body>
</html>
