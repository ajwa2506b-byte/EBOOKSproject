@extends('layout')

@section('content')

    <h2>All Orders (Admin)</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <tr>
            <th>Customer</th>
            <th>Book</th>
            <th>Format</th>
            <th>Payment Method</th>
            <th>Total</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        @forelse ($orders as $order)
            <tr>
                <td>{{ $order->user->name }}</td>
                <td>{{ $order->book->title }}</td>
                <td>{{ ucfirst($order->format) }}</td>
                <td>{{ strtoupper(str_replace('_', ' ', $order->payment_method)) }}</td>
                <td>${{ number_format($order->total_amount, 2) }}</td>
                <td>{{ ucfirst($order->status) }}</td>
                <td>
                    @if($order->status !== 'paid')
                        <form method="POST" action="{{ route('orders.mark-paid', $order) }}">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-sm btn-primary">Mark Paid</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="7">No orders yet.</td></tr>
        @endforelse
    </table>

@endsection
