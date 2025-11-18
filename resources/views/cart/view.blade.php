@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h3 class="mb-0">🧾 Order Details (ID: {{ $order->id }})</h3>
            <button onclick="window.print()" class="btn btn-light btn-sm text-primary fw-bold shadow-sm">
                <i class="bi bi-printer-fill me-1"></i> Print
            </button>
        </div>

        <div class="card-body p-4" id="printArea">
            <div class="row mb-4">
                <div class="col-md-6">
                    <h5 class="fw-bold mb-3 text-secondary">Customer Information</h5>
                    <p><strong>Name:</strong> {{ $order->name ?? 'N/A' }}</p>
                    <p><strong>Email:</strong> {{ $order->email ?? 'N/A' }}</p>
                    <p><strong>Phone:</strong> {{ $order->phone ?? 'N/A' }}</p>
                    <p><strong>Address:</strong> {{ $order->address ?? 'N/A' }}</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <h5 class="fw-bold mb-3 text-secondary">Order Summary</h5>
                    <p><strong>Total Amount:</strong> 
                        <span class="text-success fw-semibold">${{ number_format($order->total_amount ?? 0, 2) }}</span>
                    </p>
                    <p><strong>Created At:</strong> {{ \Carbon\Carbon::parse($order->created_at)->format('d M Y, h:i A') }}</p>
                    <p><strong>Updated At:</strong> {{ \Carbon\Carbon::parse($order->updated_at)->format('d M Y, h:i A') }}</p>
                </div>
            </div>

            <hr class="my-4">

            <h4 class="mb-3 fw-bold text-dark">🛒 Ordered Products</h4>
            @if(isset($order->items) && $order->items->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-bordered align-middle">
                        <thead class="table-dark text-white">
                            <tr>
                                <th>#</th>
                                <th>Product Name</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $key => $item)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $item->product->product_names ?? 'N/A' }}</td>
                                    <td>{{ $item->quantity ?? 0 }}</td>
                                    <td>${{ number_format($item->price ?? 0, 2) }}</td>
                                    <td>${{ number_format(($item->quantity * $item->price) ?? 0, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-warning mt-3">No products found for this order.</div>
            @endif

            <div class="mt-4 text-end">
                <a href="{{ route('cart.show') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Back to Orders
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Custom styles for design + print --}}
<style>
    .card-header {
        background: linear-gradient(90deg, #0d6efd, #004085);
    }

    .table-striped tbody tr:nth-of-type(odd) {
        background-color: #f8f9fa;
    }

    .table td, .table th {
        vertical-align: middle;
    }

    /* ✨ Print Styling ✨ */
    @media print {
        body * {
            visibility: hidden;
        }
        #printArea, #printArea * {
            visibility: visible;
        }
        #printArea {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }
        .btn, .card-header button, a.btn {
            display: none !important;
        }
        .card {
            border: none;
            box-shadow: none;
        }
    }
</style>
@endsection
