<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function create(Book $book)
    {
        return view('orders.create', compact('book'));
    }

    public function store(Request $request, Book $book)
    {
        $request->validate([
            'format' => 'required|in:pdf,hardcopy,cd',
            'shipping_address' => 'nullable|string|max:255',
            'payment_method' => 'required|in:credit_card,dd,cheque,vpp',
        ]);

        $bookPrice = $book->is_free ? 0 : $book->price;
        $shipping = $request->format === 'pdf' ? 0 : $book->shipping_charge;
        $total = $bookPrice + $shipping;

        Order::create([
            'user_id' => auth()->id(),
            'book_id' => $book->id,
            'format' => $request->format,
            'book_price' => $bookPrice,
            'shipping_charge' => $shipping,
            'total_amount' => $total,
            'shipping_address' => $request->shipping_address,
            'payment_method' => $request->payment_method,
            'status' => 'pending',
        ]);

        return redirect()->route('orders.index')->with('success', 'Order placed! Awaiting payment confirmation.');
    }

    public function index()
    {
        $orders = Order::where('user_id', auth()->id())
            ->with('book')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('orders.index', compact('orders'));
    }

    public function adminIndex()
    {
        $orders = Order::with(['book', 'user'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('orders.admin-index', compact('orders'));
    }

    public function markPaid(Order $order)
    {
        $order->status = 'paid';
        $order->save();

        return redirect()->route('orders.admin-index')->with('success', 'Order marked as paid.');
    }
}