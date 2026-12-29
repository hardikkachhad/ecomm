<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\URL;

class OrderSuccessUserMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $myOrdersUrl;

    public function __construct(public Order $order)
    {
        $this->order->loadMissing(['user', 'items.product']);
        $this->myOrdersUrl = URL::signedRoute('orders.email_view', ['order' => $this->order->id]);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Your Order is Dispatched! Tracking ID: {$this->order->tracking_id} ({$this->order->order_number})",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.user_order_success',
        );
    }
}
