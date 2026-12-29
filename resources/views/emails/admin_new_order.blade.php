<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Order Notification</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f8fafc; padding: 24px; color: #0f172a;">
    <div style="max-width: 640px; margin: 0 auto; background: #ffffff; border-radius: 12px; padding: 24px; border: 1px solid #e2e8f0;">
        <h2 style="margin-top: 0; color: #4f46e5;">New Order Received from {{ $order->customer_name }}</h2>
        <p>Hello Admin,</p>
        <p>User <strong>{{ $order->customer_name }}</strong> ({{ $order->customer_email }}) has placed a new order on <strong>{{ config('app.name', 'EcommShop') }}</strong>.</p>

        <div style="background: #f1f5f9; padding: 14px; border-radius: 8px; margin: 16px 0; font-size: 14px;">
            <p style="margin: 4px 0;"><strong>Order Number:</strong> {{ $order->order_number }}</p>
            <p style="margin: 4px 0;"><strong>Customer Name:</strong> {{ $order->customer_name }}</p>
            <p style="margin: 4px 0;"><strong>Customer Email:</strong> {{ $order->customer_email }}</p>
            <p style="margin: 4px 0;"><strong>Phone:</strong> {{ $order->phone }}</p>
            <p style="margin: 4px 0;"><strong>Shipping Address:</strong> {{ $order->shipping_address }}</p>
            @if($order->bank_name || $order->card_last4)
                <p style="margin: 4px 0;"><strong>Payment:</strong> {{ $order->bank_name ?: 'Bank Card' }} ({{ $order->card_last4 ? '•••• ' . $order->card_last4 : 'Paid' }})</p>
            @endif
        </div>

        <h3 style="margin-bottom: 8px;">Purchased Products</h3>
        <table width="100%" cellpadding="10" cellspacing="0" style="border-collapse: collapse; font-size: 14px;">
            <thead>
                <tr style="background: #e2e8f0; text-align: left;">
                    <th>Product</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr style="border-bottom: 1px solid #e2e8f0;">
                        <td>{{ $item->product_name }}</td>
                        <td>₹{{ number_format($item->price, 2) }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>₹{{ number_format($item->subtotal, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <p style="text-align: right; font-size: 18px; font-weight: bold; margin-top: 16px; color: #4f46e5;">
            Total Amount: ₹{{ number_format($order->total_amount, 2) }}
        </p>

        <p style="margin-top: 20px;">
            <a href="{{ route('admin.orders.show', $order) }}"
               style="display: inline-block; background: #4f46e5; color: #ffffff; text-decoration: none; padding: 10px 18px; border-radius: 8px; font-weight: bold;">
                View Order in Admin Panel
            </a>
        </p>
    </div>
</body>
</html>
