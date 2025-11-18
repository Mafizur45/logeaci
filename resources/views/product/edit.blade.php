@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow-sm">
        <div class="card-header">
            <h4>Edit Product</h4>
        </div>
        <div class="card-body">

            <form action="{{ route('product.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Product Name</label>
                    <input type="text" name="title" value="{{ $product->title }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Quantity</label>
                    <input type="number" name="quantity" value="{{ $product->quantity }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Price</label>
                    <input type="number" name="price" value="{{ $product->price }}" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary">Update Product</button>
                <a href="{{ route('product.index') }}" class="btn btn-secondary">Back</a>

            </form>

        </div>
    </div>
</div>
@endsection
