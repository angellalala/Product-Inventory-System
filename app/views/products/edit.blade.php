@extends('layouts.master')

@section('content')

<div class="form-container">
    <h2>Edit Product</h2>

    <form action="index.php?page=update&id={{ $product['id'] }}" method="POST">
        <input type="hidden" name="csrf" value="{{ $_SESSION['csrf'] }}">
        <div class="form-group">
            <label for="name">Product Name *</label>
            <input type="text" id="name" name="name" value="{{ $product['name'] }}" placeholder="Enter product name" required>
        </div>

        <div class="form-group">
            <label for="category">Category *</label>
            <input type="text" id="category" name="category" value="{{ $product['category'] }}" placeholder="Enter category" required>
        </div>

        <div class="form-group">
            <label for="price">Price *</label>
            <input type="number" id="price" name="price" value="{{ $product['price'] }}" placeholder="0.00" step="0.01" min="0" required>
        </div>

        <div class="form-group">
            <label for="quantity">Quantity *</label>
            <input type="number" id="quantity" name="quantity" value="{{ $product['quantity'] }}" placeholder="0" min="0" required>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" placeholder="Enter product description (optional)">{{ $product['description'] }}</textarea>
        </div>

        <div class="form-actions">
            <a href="index.php" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-success">Update Product</button>
        </div>

    </form>
</div>

@endsection
