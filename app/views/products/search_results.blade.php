@if($results->num_rows > 0)
    @foreach($results as $p)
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
                    <button type="submit" class="btn btn-delete" onclick="return confirm('Delete this product?')">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    @endforeach
@else
    <div class="product-row">
        <div style="grid-column: 1 / -1; text-align: center; color: #999; padding: 40px;">
            No results found
        </div>
    </div>
@endif