@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2>Your Shopping Cart</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(!empty($cart))
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @php $grandTotal = 0; @endphp
                @foreach($cart as $id => $item)
                    @php $grandTotal += $item['price'] * $item['quantity']; @endphp
                    <tr>
                        <td>{{ $item['name'] }}</td>
                        <td>${{ number_format($item['price'], 2) }}</td>
                        <td>{{ $item['quantity'] }}</td>
                        <td>${{ number_format($item['price'] * $item['quantity'], 2) }}</td>
                        <td>
                            <form method="POST" action="{{ route('cart.remove') }}">
                                @csrf
                                <input type="hidden" name="id" value="{{ $id }}">
                                <button type="submit" class="btn btn-danger btn-sm">Remove</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <h4 class="text-end">Grand Total: ${{ number_format($grandTotal, 2) }}</h4>

        <hr>

        <!-- ✅ Order Form -->
        <h4>Customer Information</h4>
        <form method="POST" action="{{ route('order.store') }}">
            @csrf
            <div class="mb-3">
                <label>Name</label>
                <input type="text" name="name" class="form-control" required>
                       <!-- value="{{ Auth::check() ? Auth::user()->name : '' }}" readonly> -->
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
                       <!-- value="{{ Auth::check() ? Auth::user()->email : '' }}" readonly> -->
            </div>

            <div class="mb-3">
                <label>Phone</label>
                <input type="text" name="phone" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Address</label>
                <textarea name="address" class="form-control" rows="3" required></textarea>
            </div>

            <input type="hidden" name="total_amount" value="{{ $grandTotal }}">

            <button type="submit" class="btn btn-success">Place Order</button>
        </form>
    @else
        <p>Your cart is empty!</p>
    @endif
</div>
@endsection