@extends('layouts.app')

@section('content')

<div style="max-width: 900px; margin: 0 auto; padding: 30px;">

    <style>
        .product-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .product-header h1 {
            color: #333;
            margin: 0;
        }

        .btn-add {
            padding: 10px 18px;
            background: #4f46e5;
            color: #fff;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
        }
        .btn-add:hover {
            background: #4338ca;
        }

        .product-card {
            background: #fff;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.07);
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-left: 6px solid #4f46e5;
        }

        .product-info h3 {
            margin: 0 0 8px;
            color: #111;
        }
        .product-info p {
            margin: 0;
            color: #555;
        }

        .btn-edit {
            padding: 6px 14px;
            background: #0ea5e9;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            margin-right: 10px;
        }
        .btn-edit:hover {
            background: #0284c7;
        }

        .btn-delete {
            padding: 6px 14px;
            background: #dc2626;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
        }
        .btn-delete:hover {
            background: #b91c1c;
        }
    </style>

    <div class="product-header">
        <h1>Product List</h1>
        <a href="{{ route('product.create') }}" class="btn-add">+ Add Product</a>
    </div>

    @foreach ($products as $product)
    <div class="product-card">

        <div class="product-info">
            <h3>{{ $product->title }}</h3>
            <p><strong>Quantity:</strong> {{ $product->quantity }}</p>
            <p><strong>Price:</strong> {{ $product->price }} Tk</p>
        </div>

        <div class="actions">
            <a href="{{ route('product.edit', $product->id) }}" class="btn-edit">Edit</a>

            <form action="{{ route('product.destroy', $product->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-delete" onclick="return confirm('Are you sure?')">Delete</button>
            </form>
        </div>

    </div>
    @endforeach

</div>

@endsection
