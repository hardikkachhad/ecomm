<?php

namespace App\Http\Controllers;

use App\Mail\NewOrderAdminMail;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Support\CartStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function buy(Request $request): RedirectResponse
    {
        $rawCart = CartStorage::get($request);

        if (empty($rawCart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty. Please add a product first.');
        }

        // Normalize card number before validation so spaced input like "4242 4242 4242 4242" validates cleanly
        $request->merge([
            'card_number' => preg_replace('/\D+/', '', (string) $request->input('card_number', '')),
        ]);

        $validated = $request->validate([
            'phone' => ['required', 'string', 'max:30'],
            'shipping_address' => ['required', 'string', 'max:1000'],
            'bank_name' => ['required', 'string', 'max:100'],
            'card_holder' => ['required', 'string', 'max:100'],
            'card_number' => ['required', 'digits:16'],
            'card_expiry' => [
                'required',
                'regex:/^(0[1-9]|1[0-2])\/\d{2}$/',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    [$month, $year] = explode('/', (string) $value);
                    $expYear = 2000 + (int) $year;
                    $expMonth = (int) $month;
                    $currentYear = (int) now()->format('Y');
                    $currentMonth = (int) now()->format('n');
                    if ($expYear < $currentYear || ($expYear === $currentYear && $expMonth < $currentMonth)) {
                        $fail('The card has expired.');
                    }
                },
            ],
            'card_cvv' => ['required', 'digits_between:3,4'],
        ]);

        $cardLast4 = substr($validated['card_number'], -4);

        $user = Auth::user();

        Category::ensureStatusColumnExists();

        $order = DB::transaction(function () use ($rawCart, $validated, $user, $cardLast4) {
            $products = Product::whereIn('id', array_keys($rawCart))
                ->where('is_active', true)
                ->whereHas('category', fn ($q) => $q->where('is_active', true))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $itemsToCreate = [];
            $totalAmount = 0;

            foreach ($rawCart as $productId => $cartRow) {
                $product = $products->get((int) $productId);
                if (! $product) {
                    continue;
                }

                $quantity = max(1, (int) ($cartRow['quantity'] ?? 1));
                if ($product->stock > 0 && $quantity > $product->stock) {
                    $quantity = $product->stock;
                }

                $price = (float) $product->price;
                $subtotal = $price * $quantity;
                $totalAmount += $subtotal;

                $itemsToCreate[] = [
                    'product' => $product,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_image' => $product->image,
                    'price' => $price,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                ];
            }

            if (empty($itemsToCreate)) {
                return null;
            }

            $order = Order::create([
                'user_id' => $user->id,
                'order_number' => 'ORD-' . strtoupper(Str::random(8)),
                'customer_name' => $user->name,
                'customer_email' => $user->email,
                'phone' => $validated['phone'],
                'shipping_address' => $validated['shipping_address'],
                'total_amount' => $totalAmount,
                'status' => 'pending',
                'bank_name' => $validated['bank_name'],
                'card_holder' => $validated['card_holder'],
                'card_last4' => $cardLast4,
            ]);

            foreach ($itemsToCreate as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'product_name' => $item['product_name'],
                    'product_image' => $item['product_image'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['subtotal'],
                ]);

                if ($item['product']->stock >= $item['quantity']) {
                    $item['product']->decrement('stock', $item['quantity']);
                }
            }

            return $order;
        });

        if (! $order) {
            return redirect()->route('cart.index')
                ->with('error', 'No valid products found in your cart.');
        }

        // Send email notification to the configured admin email and admin users
        $adminEmails = collect([config('mail.admin_email')])
            ->merge(User::role('admin')->pluck('email'))
            ->filter(fn ($email) => filled($email) && $email !== 'admin@example.com')
            ->unique()
            ->values()
            ->all();

        if (empty($adminEmails) && config('mail.from.address')) {
            $adminEmails = [config('mail.from.address')];
        }

        $mailWarning = null;
        $emailStatus = 'sent';
        $emailError = null;
        $mailable = new NewOrderAdminMail($order);

        if (! empty($adminEmails)) {
            try {
                Mail::to($adminEmails)->send($mailable);
            } catch (\Throwable $e) {
                $emailStatus = 'failed';
                $emailError = $e->getMessage();
                Log::error('Failed to send admin order email: ' . $e->getMessage(), [
                    'order_id' => $order->id,
                ]);
                $mailWarning = 'Order placed, but external SMTP email could not be delivered (view it in Admin -> Email Inbox).';
            }
        }

        // Save a viewable copy in storage/app/mail_inbox for the Admin Email Inbox
        try {
            $inboxDir = storage_path('app/mail_inbox');
            if (! File::isDirectory($inboxDir)) {
                File::makeDirectory($inboxDir, 0755, true);
            }
            $payload = [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'to' => $adminEmails,
                'from' => config('mail.from.address'),
                'subject' => "New Order from {$order->customer_name} ({$order->order_number})",
                'status' => config('mail.default') === 'log' ? 'logged (local inbox)' : $emailStatus,
                'error' => $emailError,
                'sent_at' => now()->format('d M Y, h:i:s A'),
                'html' => $mailable->render(),
            ];
            File::put(
                $inboxDir . DIRECTORY_SEPARATOR . now()->format('Ymd_His') . '_' . $order->order_number . '.json',
                json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
            );
        } catch (\Throwable $e) {
            Log::warning('Could not write local email inbox copy: ' . $e->getMessage());
        }

        $redirect = redirect()->route('orders.success', $order)
            ->with('success', "Order {$order->order_number} placed successfully! Admin has been notified.");

        if ($mailWarning) {
            $redirect->with('warning', $mailWarning);
        }

        return $redirect;
    }

    public function success(Order $order): View
    {
        abort_unless($order->user_id === Auth::id() || Auth::user()->hasRole('admin'), 403);

        $order->load('items.product');

        return view('frontend.order-success', compact('order'));
    }

    public function index(): View
    {
        $orders = Order::with('items.product')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('frontend.my-orders', compact('orders'));
    }

    public function showFromEmail(Order $order): View
    {
        $orders = Order::with('items.product')
            ->where('user_id', $order->user_id)
            ->latest()
            ->paginate(10);

        return view('frontend.my-orders', compact('orders'));
    }
}
