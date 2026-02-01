@extends('layouts.master')

@section('content')

<div class="page-header">
    <h1>Product Inventory System</h1>
    <p>Manage your products efficiently</p>
</div>

<div class="content-wrapper">
    
    <div class="search-action-bar">
        <div class="search-container">
            <div class="search-wrapper">
                <input type="text" id="search" placeholder="Search products..." />
            </div>
        </div>
        <a href="index.php?page=create" class="btn btn-add">Add Product</a>
    </div>

    <div class="products-container">
        <div class="products-header">
            <div>NAME</div>
            <div>CATEGORY</div>
            <div>PRICE</div>
            <div>QUANTITY</div>
            <div>DESCRIPTION</div>
            <div>ACTION</div>
        </div>

        <div id="searchResults">
            @foreach($products as $p)
                <div class="product-row">
                    <div class="product-name">{{ $p['name'] }}</div>
                    <div class="product-category">{{ $p['category'] }}</div>
                    <div class="product-price">{{ $p['price'] }}</div>
                    <div class="product-quantity">{{ $p['quantity'] }}</div>
                    <div class="product-description">{{ $p['description'] }}</div>
                    <div class="product-actions">
                        <a href="index.php?page=edit&id={{ $p['id'] }}" class="btn btn-edit">Edit</a>
                        <form action="index.php?page=delete" method="POST" style="display:inline;">
                            <input type="hidden" name="csrf" value="{{ $_SESSION['csrf'] }}">
                            <input type="hidden" name="id" value="{{ $p['id'] }}">
                            <button type="submit" class="btn btn-delete"
                                onclick="return confirm('Delete this product?')">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

</div>

@endsection

