@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">All Orders</h2>

    @if($orders->count() > 0)
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>User ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Total Amount</th>
                     <th>Product</th>
                    <th>Created At</th>
                    <th>Update</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                    <tr>
                        <td>{{ $order->id }}</td>
                        <td>{{ $order->user_id ?? 'N/A' }}</td>
                        <td>{{ $order->name ?? 'N/A' }}</td>
                        <td>{{ $order->email ?? 'N/A' }}</td>
                        <td>{{ $order->phone ?? 'N/A' }}</td>
                        <td>{{ $order->address ?? 'N/A' }}</td>
                        <td>${{ number_format($order->total_amount ?? 0, 2) }}</td>
                        <td>{{ $order->product_names ?? 'No Product' }}</td>                        
                        <td>{{ \Carbon\Carbon::parse($order->created_at)->format('d M Y, h:i A') }}</td> 
                         <td>{{ \Carbon\Carbon::parse($order->updated_at)->format('d M Y, h:i A') }}</td>

                        <td data-label="Actions">
                               <a href="{{ route('cart.view', $order->id) }}" class="btn btn-sm btn-info">View</a>
                            </td>
                    </tr>
                    
                @endforeach
            </tbody>
        </table>
    @else
        <p>No orders found.</p>
    @endif
</div>
@endsection
