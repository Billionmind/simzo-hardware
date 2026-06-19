<x-filament-panels::page>
    @php
        $record = $this->record;
        $items = $record->items()->with('product')->get();
        $grandTotal = number_format((float) $items->sum('total_price'), 2);
        $proofUrl = $record->proof_of_payment ? \Illuminate\Support\Facades\Storage::disk('public')->url($record->proof_of_payment) : null;
        $fulfilment = filled($record->fulfillment_method) ? str($record->fulfillment_method)->replace('_', ' ')->title() : '-';
        $paymentMethod = filled($record->payment_method) ? str($record->payment_method)->replace('_', ' ')->title() : '-';
        $paymentStatus = filled($record->payment_status) ? str($record->payment_status)->replace('_', ' ')->title() : '-';
    @endphp

    <div class="space-y-6">
        <div>
            <a
                href="{{ url('/backoffice/quotations') }}"
                style="display:inline-flex;align-items:center;gap:8px;padding:10px 16px;border:1px solid #d1d5db;border-radius:999px;background:#fff;color:#0f172a;font-size:14px;font-weight:700;text-decoration:none;"
            >
                Back
            </a>
        </div>

        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-2xl font-bold text-slate-950">Order {{ $record->order_number }}</h2>
            <p class="mt-2 text-sm text-slate-600">Customer: {{ $record->customer_name }} | Total: ${{ number_format((float) $record->total, 2) }}</p>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-bold text-slate-950">Order overview</h3>
            <div class="mt-5">
                <p class="text-sm font-semibold uppercase tracking-[0.14em] text-slate-500">Customer order snapshot</p>
                <div class="mt-3 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Customer</p>
                        <p class="mt-2 text-lg font-bold text-slate-950">{{ $record->customer_name }}</p>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Order Total</p>
                        <p class="mt-2 text-lg font-bold text-slate-950">$ {{ number_format((float) $record->total, 2) }}</p>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Payment</p>
                        <p class="mt-2 text-lg font-bold text-slate-950">{{ $paymentMethod }}</p>
                        <p class="mt-1 text-sm text-slate-600">{{ $paymentStatus }}</p>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Fulfilment</p>
                        <p class="mt-2 text-lg font-bold text-slate-950">{{ $fulfilment }}</p>
                    </div>
                </div>
            </div>

            <div class="mt-6 grid gap-4 md:grid-cols-2">
                <div class="rounded-2xl border border-slate-200 p-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Order number</p>
                    <p class="mt-2 text-base font-semibold text-slate-950">{{ $record->order_number }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 p-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Reference</p>
                    <p class="mt-2 text-base font-semibold text-slate-950">{{ $record->order_reference }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 p-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Total</p>
                    <p class="mt-2 text-base font-semibold text-slate-950">${{ number_format((float) $record->total, 2) }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 p-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Source</p>
                    <p class="mt-2 text-base font-semibold text-slate-950">{{ $record->source }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 p-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Order status</p>
                    <p class="mt-2 inline-flex rounded-full bg-amber-100 px-3 py-1 text-sm font-bold text-amber-800">{{ str($record->status)->title() }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 p-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Submitted</p>
                    <p class="mt-2 text-base font-semibold text-slate-950">{{ $record->created_at?->format('M d, Y H:i') }}</p>
                </div>
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-bold text-slate-950">Customer details</h3>
            <div class="mt-5 grid gap-4 md:grid-cols-2">
                <div class="rounded-2xl border border-slate-200 p-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Customer name</p>
                    <p class="mt-2 text-base font-semibold text-slate-950">{{ $record->customer_name }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 p-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Company</p>
                    <p class="mt-2 text-base font-semibold text-slate-950">{{ $record->company ?: 'Direct customer' }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 p-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Email address</p>
                    <p class="mt-2 text-base font-semibold text-slate-950">{{ $record->email }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 p-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Phone number</p>
                    <p class="mt-2 text-base font-semibold text-slate-950">{{ $record->phone }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 p-4 md:col-span-2">
                    <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Quick action</p>
                    <p class="mt-2 text-base font-semibold text-slate-950">{{ $record->phone }}</p>
                </div>
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-bold text-slate-950">Payment and fulfilment</h3>
            <div class="mt-5 grid gap-4 md:grid-cols-2">
                <div class="rounded-2xl border border-slate-200 p-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Fulfilment method</p>
                    <p class="mt-2 text-base font-semibold text-slate-950">{{ $fulfilment }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 p-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Payment method</p>
                    <p class="mt-2 text-base font-semibold text-slate-950">{{ $paymentMethod }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 p-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Payment status</p>
                    <p class="mt-2 text-base font-semibold text-slate-950">{{ $paymentStatus }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 p-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Payment phone</p>
                    <p class="mt-2 text-base font-semibold text-slate-950">{{ $record->payment_phone ?: 'Not provided' }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 p-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Payment reference</p>
                    <p class="mt-2 text-base font-semibold text-slate-950">{{ $record->payment_reference ?: 'Not assigned' }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 p-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Proof of payment</p>
                    <p class="mt-2 text-base font-semibold text-slate-950">
                        @if ($proofUrl)
                            <a href="{{ $proofUrl }}" target="_blank" class="text-primary-600">View uploaded proof</a>
                        @else
                            No proof uploaded
                        @endif
                    </p>
                </div>
                <div class="rounded-2xl border border-slate-200 p-4 md:col-span-2">
                    <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Delivery address</p>
                    <p class="mt-2 text-base font-semibold text-slate-950">{{ $record->delivery_address ?: 'No delivery address provided.' }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 p-4 md:col-span-2">
                    <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Customer notes</p>
                    <p class="mt-2 text-base font-semibold text-slate-950">{{ $record->message ?: 'No customer notes provided.' }}</p>
                </div>
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-bold text-slate-950">Ordered items</h3>
            <div class="mt-5 overflow-hidden rounded-2xl border border-slate-200">
                <div class="border-b border-slate-200 bg-slate-50 px-4 py-3">
                    <p class="text-sm font-semibold text-slate-700">Items in this order</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-white">
                            <tr class="text-left text-xs uppercase tracking-[0.12em] text-slate-500">
                                <th class="px-4 py-3">Product</th>
                                <th class="px-4 py-3">Qty</th>
                                <th class="px-4 py-3">Unit Price</th>
                                <th class="px-4 py-3">Line Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 bg-white">
                            @foreach ($items as $item)
                                <tr>
                                    <td class="px-4 py-3 font-semibold text-slate-950">{{ $item->product?->name ?? 'Deleted product' }}</td>
                                    <td class="px-4 py-3 text-slate-700">{{ $item->quantity }}</td>
                                    <td class="px-4 py-3 text-slate-700">$ {{ number_format((float) $item->unit_price, 2) }}</td>
                                    <td class="px-4 py-3 font-semibold text-slate-950">$ {{ number_format((float) $item->total_price, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-slate-50">
                            <tr>
                                <td colspan="3" class="px-4 py-3 text-right text-xs font-bold uppercase tracking-[0.12em] text-slate-500">Grand Total</td>
                                <td class="px-4 py-3 text-base font-bold text-slate-950">$ {{ $grandTotal }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </section>
    </div>
</x-filament-panels::page>
