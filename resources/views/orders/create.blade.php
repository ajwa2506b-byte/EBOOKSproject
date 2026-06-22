@extends('layout')

@section('content')

    <h2>Order: {{ $book->title }}</h2>
    <p class="text-muted">by {{ $book->author }}</p>

    <div class="card p-4" style="max-width: 500px;">
        <p><strong>Price:</strong> {{ $book->is_free ? 'Free' : '$' . number_format($book->price, 2) }}</p>

        <form method="POST" action="{{ route('orders.store', $book) }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Format</label>
                <select name="format" class="form-select" id="formatSelect">
                    <option value="pdf">PDF Document</option>
                    <option value="hardcopy">Hard Copy</option>
                    <option value="cd">CD</option>
                </select>
            </div>

            <div class="mb-3" id="addressField">
                <label class="form-label">Shipping Address</label>
                <input type="text" name="shipping_address" class="form-control" placeholder="Required for Hard Copy / CD">
            </div>

            <div class="mb-3">
                <label class="form-label">Payment Method</label>
                <select name="payment_method" class="form-select">
                    <option value="credit_card">Credit Card</option>
                    <option value="dd">Demand Draft (DD)</option>
                    <option value="cheque">Cheque</option>
                    <option value="vpp">VPP</option>
                </select>
            </div>

            <button type="submit" class="btn btn-success">Place Order</button>
        </form>
    </div>

    <script>
        document.getElementById('formatSelect').addEventListener('change', function () {
            document.getElementById('addressField').style.display =
                this.value === 'pdf' ? 'none' : 'block';
        });
    </script>

@endsection
