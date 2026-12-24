<?php

namespace App\Jobs;

use App\Mail\OrderConfirmationMail;
use App\Models\Order;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Emails the order confirmation to the customer, in the background via the queue.
 *
 * Dispatched by OrderService after the order's transaction has committed.
 * Run a worker to process it: php artisan queue:work
 */
class SendOrderConfirmation implements ShouldQueue
{
    use Queueable;

    /** Try up to 3 times (e.g. if the mail server is briefly unavailable). */
    public int $tries = 3;

    /** Seconds to wait before the 2nd and 3rd attempts. */
    public array $backoff = [10, 60];

    /**
     * Only the order's id is stored in the queue; the order is reloaded fresh when the job runs.
     * If the order has been deleted by then, the job is dropped quietly.
     */
    public bool $deleteWhenMissingModels = true;

    public function __construct(public Order $order)
    {
    }

    public function handle(): void
    {
        $this->order->loadMissing(['customer', 'items.product']);

        $context = [
            'order_id' => $this->order->id,
            'customer_id' => $this->order->customer->id,
            'email' => $this->order->customer->email,
            'attempt' => $this->attempts(),
        ];

        Log::info('Sending order confirmation email.', $context);

        Mail::to($this->order->customer->email, $this->order->customer->name)
            ->send(new OrderConfirmationMail($this->order));

        Log::info('Order confirmation email sent.', $context + [
            'grand_total' => (float) $this->order->grand_total,
        ]);
    }

    /**
     * Called once all attempts have failed. The order itself is unaffected;
     * the failed job stays in the failed_jobs table and can be retried with queue:retry.
     */
    public function failed(?Throwable $exception): void
    {
        Log::error('Order confirmation email could not be sent.', [
            'order_id' => $this->order->id,
            'error' => $exception?->getMessage(),
        ]);
    }
}
