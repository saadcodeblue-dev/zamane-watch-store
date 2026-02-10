<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'firstName' => 'required|string',
            'lastName' => 'required|string',
            'email' => 'required|email',
            'address' => 'required|string',
            'city' => 'required|string',
            'country' => 'nullable|string',
            'zip' => 'required|string',
            'paymentMethod' => 'required|string',
            'selectedBank' => 'nullable|string',
            'accountName' => 'nullable|string',
            'accountNumber' => 'nullable|string',
            'transactionId' => 'nullable|string',
            'cartItems' => 'required|array',
            'cartItems.*.model' => 'required|string',
            'cartItems.*.price' => 'required|numeric',
            'cartItems.*.quantity' => 'required|integer|min:1',
            'total' => 'required|numeric',
        ]);

        try {
            DB::beginTransaction();

            $subtotal = 0;
            foreach ($request->cartItems as $item) {
                $subtotal += $item['price'] * $item['quantity'];
            }
            
            $tax = $subtotal * 0.08;
            $shipping = $subtotal > 50000 ? 0 : 250;
            $total = $subtotal + $tax + $shipping;

            $paymentDetails = null;
            if ($validated['paymentMethod'] === 'bank' || in_array($validated['selectedBank'], ['jazzcash', 'easypaisa', 'payoneer', 'nayapay', 'sadapay'])) {
                $paymentDetails = [
                    'provider' => $validated['selectedBank'],
                    'account_name' => $validated['accountName'] ?? null,
                    'account_number' => $validated['accountNumber'] ?? null,
                    'transaction_id' => $validated['transactionId'] ?? null,
                ];
            }

            $order = Order::create([
                'order_reference' => 'ORD-' . strtoupper(Str::random(10)),
                'customer_name' => $validated['firstName'] . ' ' . $validated['lastName'],
                'customer_email' => $validated['email'],
                'customer_address' => $validated['address'],
                'customer_city' => $validated['city'],
                'customer_country' => $validated['country'] ?? 'Unknown',
                'customer_zip' => $validated['zip'],
                'subtotal' => $subtotal,
                'tax' => $tax,
                'shipping' => $shipping,
                'total' => $total,
                'payment_method' => $validated['paymentMethod'] === 'bank' ? $validated['selectedBank'] : $validated['paymentMethod'],
                'payment_details' => $paymentDetails,
                'payment_status' => 'pending', 
                'status' => 'processing',
                'transaction_id' => $validated['transactionId'] ?? null,
                'estimated_delivery' => now()->addDays(5),
            ]);

            foreach ($request->cartItems as $item) {
                $details = [
                    'brand' => $item['brand'] ?? null,
                    'caseSize' => $item['specs']['caseSize'] ?? null,
                    'material' => $item['specs']['material'] ?? null,
                ];

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_name' => $item['model'],
                    'product_details' => json_encode($details),
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Order placed successfully',
                'order_reference' => $order->order_reference
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Order processing failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function adminIndex()
    {
        $orders = Order::with('items')->orderBy('created_at', 'desc')->get();
        return response()->json($orders);
    }

    public function updatePaymentStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|string|in:pending,paid,failed,approved,rejected']);
        $order = Order::findOrFail($id);
        $order->payment_status = $request->status;
        if ($request->status === 'approved' || $request->status === 'paid') {
            $order->status = 'shipped'; // Simple flow to move it forward
        } else if ($request->status === 'rejected' || $request->status === 'failed') {
            $order->status = 'cancelled';
        }
        $order->save();
        return response()->json(['success' => true, 'order' => $order]);
    }
}
