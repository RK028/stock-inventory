<x-mail::message>
# Thank you for your order, {{ $order->customer->name }}!

We have received your order **#{{ $order->id }}**, placed on {{ $order->created_at->format('d M Y, h:i A') }}.

<x-mail::table>
| Product | Qty | Unit Price | Tax | Line Total |
|:--------|:---:|-----------:|----:|-----------:|
@foreach ($order->items as $item)
| {{ $item->product->name }} ({{ $item->product->code }}) | {{ $item->quantity }} | {{ number_format($item->unit_price, 2) }} | {{ number_format($item->tax_amount, 2) }} | {{ number_format($item->line_total, 2) }} |
@endforeach
| | | | **Subtotal** | {{ number_format($order->subtotal, 2) }} |
| | | | **Tax** | {{ number_format($order->tax_amount, 2) }} |
| | | | **Grand Total** | **{{ number_format($order->grand_total, 2) }}** |
</x-mail::table>

Order status: **{{ ucfirst($order->status) }}**

<x-mail::button :url="route('orders.show', $order)">
View Order
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
