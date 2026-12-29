<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Confirmed & Tracking ID</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f8fafc; padding: 24px; color: #0f172a;">
    <div style="max-width: 640px; margin: 0 auto; background: #ffffff; border-radius: 12px; padding: 24px; border: 1px solid #e2e8f0;">
        <h2 style="margin-top: 0; color: #059669;">Your Order Has Been Dispatched!</h2>
        <p>Hello <strong>{{ $order->customer_name }}</strong>,</p>
        <p>
            Good news! Your order <strong>{{ $order->order_number }}</strong> has been confirmed and
            <strong>dispatched</strong> from our warehouse. It is on its way to your delivery address.
        </p>

        <div style="background: #ecfdf5; border: 1px solid #a7f3d0; padding: 16px; border-radius: 10px; margin: 18px 0; text-align: center;">
            <span style="display: block; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; color: #047857; font-weight: bold;">
                Your Tracking ID
            </span>
            <span style="display: block; font-size: 24px; font-weight: bold; color: #065f46; margin-top: 6px; letter-spacing: 1px;">
                {{ $order->tracking_id }}
            </span>
            <span style="display: block; font-size: 12px; color: #065f46; margin-top: 8px;">
                Please keep this Tracking ID handy to track your shipment status.
            </span>
        </div>

        <div style="background: #f1f5f9; padding: 14px; border-radius: 8px; margin: 16px 0; font-size: 14px;">
            <p style="margin: 4px 0;"><strong>Order Number:</strong> {{ $order->order_number }}</p>
            <p style="margin: 4px 0;"><strong>Dispatch Status:</strong> Dispatched ({{ ucfirst($order->status) }})</p>
            <p style="margin: 4px 0;"><strong>Estimated Delivery:</strong> 3–5 business days</p>
            <p style="margin: 4px 0;"><strong>Phone:</strong> {{ $order->phone }}</p>
            <p style="margin: 4px 0;"><strong>Shipping Address:</strong> {{ $order->shipping_address }}</p>
        </div>

        <h3 style="margin-bottom: 8px;">Order Items</h3>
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

        <p style="text-align: right; font-size: 18px; font-weight: bold; margin-top: 16px; color: #059669;">
            Total Paid: ₹{{ number_format($order->total_amount, 2) }}
        </p>

        <p style="margin-top: 20px;">
            <a href="{{ $myOrdersUrl }}"
               style="display: inline-block; background: #4f46e5; color: #ffffff; text-decoration: none; padding: 10px 18px; border-radius: 8px; font-weight: bold;">
                View My Orders
            </a>
        </p>
    </div>
</body>
</html>
