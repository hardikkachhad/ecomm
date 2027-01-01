<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\OrderSuccessUserMail;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $allowedSorts = ['id', 'order_number', 'customer_name', 'total_amount', 'status', 'created_at'];
        $sort = in_array($request->query('sort'), $allowedSorts, true) ? $request->query('sort') : 'id';
        $dir = $request->query('dir') === 'asc' ? 'asc' : 'desc';
        $perPage = in_array((int) $request->query('per_page'), [5, 10, 25, 50], true) ? (int) $request->query('per_page') : 5;

        $orders = Order::with(['user', 'items.product'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('order_number', 'like', "%{$search}%")
                        ->orWhere('tracking_id', 'like', "%{$search}%")
                        ->orWhere('customer_name', 'like', "%{$search}%")
                        ->orWhere('customer_email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhereHas('items', fn ($iq) => $iq->where('product_name', 'like', "%{$search}%"));
                });
            })
            ->orderBy($sort, $dir)
            ->paginate($perPage)
            ->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        $order->load(['user', 'items.product']);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,processing,completed,cancelled'],
            'tracking_id' => ['nullable', 'string', 'max:100'],
        ]);

        $newStatus = $validated['status'];
        $inputTrackingId = trim((string) ($validated['tracking_id'] ?? ''));
        $trackingId = $inputTrackingId !== '' ? $inputTrackingId : $order->tracking_id;

        if ($newStatus === 'completed' && blank($trackingId)) {
            $trackingId = 'TRK-' . strtoupper(Str::random(10));
        }

        $order->update([
            'status' => $newStatus,
            'tracking_id' => $trackingId,
        ]);

        // When Admin marks the order as completed/success, send Tracking ID email to the customer
        if ($newStatus === 'completed' && filled($order->customer_email)) {
            $mailable = new OrderSuccessUserMail($order);
            $emailStatus = 'sent';
            $emailError = null;

            try {
                Mail::to($order->customer_email)->send($mailable);
            } catch (\Throwable $e) {
                $emailStatus = 'failed';
                $emailError = $e->getMessage();
                Log::error('Failed to send user tracking email: ' . $e->getMessage(), [
                    'order_id' => $order->id,
                ]);
            }

            // Save copy to local Admin Email Inbox for visibility
            try {
                $inboxDir = storage_path('app/mail_inbox');
                if (! File::isDirectory($inboxDir)) {
                    File::makeDirectory($inboxDir, 0755, true);
                }
                $payload = [
                    'order_id' => $order->id,
                    'order_number' => $order->order_number,
                    'to' => [$order->customer_email],
                    'from' => config('mail.from.address'),
                    'subject' => "Your Order is Dispatched! Tracking ID: {$order->tracking_id} ({$order->order_number})",
                    'status' => config('mail.default') === 'log' ? 'logged (local inbox)' : $emailStatus,
                    'error' => $emailError,
                    'sent_at' => now()->format('d M Y, h:i:s A'),
                    'html' => $mailable->render(),
                ];
                File::put(
                    $inboxDir . DIRECTORY_SEPARATOR . now()->format('Ymd_His') . '_' . $order->order_number . '_tracking.json',
                    json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
                );
            } catch (\Throwable $e) {
                Log::warning('Could not write local tracking email copy: ' . $e->getMessage());
            }

            if ($emailError) {
                return back()->with('warning', "Order {$order->order_number} marked Success (Tracking ID: {$trackingId}), but SMTP email failed (check Email Inbox / Mailtrap).");
            }

            return back()->with('success', "Order {$order->order_number} marked Success! Tracking ID ({$trackingId}) sent to {$order->customer_email}.");
        }

        return back()->with('success', "Order {$order->order_number} status updated to {$newStatus}.");
    }
}
