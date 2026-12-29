<?php

namespace App\Mail;

use App\Models\Order;
use App\Models\Site;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewOrderNotification extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public Site $site;
    public Order $order;

    public function __construct(Site $site, Order $order)
    {
        $this->site = $site;
        $this->order = $order;
    }

    public function envelope(): Envelope
    {
        $business = $this->site->business_name;
        return new Envelope(
            subject: "🛒 طلب سلة جديد ({$this->order->order_number}) بقيمة {$this->order->total} {$this->order->currency} — {$business}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.new_order',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
