<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <div class="page">
        <h1>Add Product</h1>

        <div class="card">
            <form class="stacked-form" action="{{ route('products.store') }}" method="POST">
                @csrf

                <label for="name">Name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}">

                <label for="description">Description</label>
                <textarea id="description" name="description">{{ old('description') }}</textarea>

                <label for="price">Price</label>
                <input type="number" step="0.01" id="price" name="price" value="{{ old('price') }}">

                <label for="quantity">Quantity</label>
                <input type="number" id="quantity" name="quantity" value="{{ old('quantity') }}">

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Save</button>
                    <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    @include('products.partials.footer')
</body>
</html>
