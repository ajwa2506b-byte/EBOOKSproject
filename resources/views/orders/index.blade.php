@extends('layout')

@section('content')

    <h2>My Orders</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <tr>
            <th>Book</th>
            <th>Format</th>
            <th>Payment Method</th>
            <th>Total</th>
            <th>Status</th>
            <th>Date</th>
        </tr>
        @forelse ($orders as $order)
            <tr>
                <td>{{ $order->book->title }}</td>
                <td>{{ ucfirst($order->format) }}</td>
                <td>{{ strtoupper(str_replace('_', ' ', $order->payment_method)) }}</td>
                <td>${{ number_format($order->total_amount, 2) }}</td>
                <td>
                    <span class="badge bg-{{ $order->status === 'paid' ? 'success' : 'warning' }}">
                        {{ ucfirst($order->status) }}
                    </span>
                </td>
                <td>{{ $order->created_at->format('d M Y') }}</td>
            </tr>
        @empty
            <tr><td colspan="6">No orders yet.</td></tr>
        @endforelse
    </table>

@endsection
