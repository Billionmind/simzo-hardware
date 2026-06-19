<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order {{ $quotation->order_number }} - SIMZO HARDWARE</title>
    <style>
        :root {
            --pmx-bg: #f4f6f8;
            --pmx-surface: #ffffff;
            --pmx-border: #dbe2ea;
            --pmx-text: #0f172a;
            --pmx-muted: #64748b;
            --pmx-accent: #d7a52f;
            --pmx-pill: #fef3c7;
            --pmx-pill-text: #92400e;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--pmx-bg);
            color: var(--pmx-text);
            font-family: Arial, Helvetica, sans-serif;
            line-height: 1.5;
        }

        .page {
            max-width: 1080px;
            margin: 0 auto;
            padding: 24px;
        }

        .stack {
            display: grid;
            gap: 20px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            padding: 0 18px;
            border: 1px solid var(--pmx-border);
            border-radius: 999px;
            background: var(--pmx-surface);
            color: var(--pmx-text);
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
        }

        .card {
            border: 1px solid var(--pmx-border);
            border-radius: 20px;
            background: var(--pmx-surface);
            padding: 24px;
        }

        h1,
        h2,
        h3,
        p {
            margin: 0;
        }

        .hero-title {
            font-size: 30px;
            font-weight: 800;
            letter-spacing: -0.03em;
        }

        .hero-copy {
            margin-top: 8px;
            color: var(--pmx-muted);
            font-size: 15px;
        }

        .section-title {
            font-size: 21px;
            font-weight: 800;
        }

        .section-note {
            margin-top: 8px;
            color: var(--pmx-muted);
            font-size: 14px;
            font-weight: 700;
        }

        .grid-four,
        .grid-two {
            display: grid;
            gap: 14px;
            margin-top: 18px;
        }

        .grid-four {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }

        .grid-two {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .mini-card,
        .field {
            border: 1px solid var(--pmx-border);
            border-radius: 18px;
            background: #fff;
            padding: 16px;
        }

        .mini-card {
            background: #f8fafc;
        }

        .label {
            color: var(--pmx-muted);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .value {
            margin-top: 10px;
            font-size: 17px;
            font-weight: 700;
            color: var(--pmx-text);
            word-break: break-word;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            margin-top: 10px;
            padding: 8px 12px;
            border-radius: 999px;
            background: var(--pmx-pill);
            color: var(--pmx-pill-text);
            font-size: 13px;
            font-weight: 800;
        }

        .table-wrap {
            margin-top: 18px;
            overflow-x: auto;
            border: 1px solid var(--pmx-border);
            border-radius: 18px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 640px;
            background: #fff;
        }

        th,
        td {
            padding: 14px 16px;
            border-bottom: 1px solid var(--pmx-border);
            text-align: left;
        }

        th {
            color: var(--pmx-muted);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            background: #f8fafc;
        }

        td {
            font-size: 14px;
            color: var(--pmx-text);
        }

        td strong {
            font-weight: 800;
        }

        tfoot td {
            background: #f8fafc;
            font-weight: 800;
        }

        tfoot td:first-child {
            text-align: right;
            color: var(--pmx-muted);
            font-size: 12px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        @media (max-width: 900px) {
            .grid-four {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 640px) {
            .page {
                padding: 16px;
            }

            .card {
                padding: 18px;
                border-radius: 18px;
            }

            .grid-two,
            .grid-four {
                grid-template-columns: 1fr;
            }

            .hero-title {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    @php
        $items = $quotation->items;
        $grandTotal = number_format((float) $items->sum('total_price'), 2);
        $fulfilment = filled($quotation->fulfillment_method) ? str($quotation->fulfillment_method)->replace('_', ' ')->title() : '-';
        $paymentMethod = filled($quotation->payment_method) ? str($quotation->payment_method)->replace('_', ' ')->title() : '-';
        $paymentStatus = filled($quotation->payment_status) ? str($quotation->payment_status)->replace('_', ' ')->title() : '-';
    @endphp

    <main class="page">
        <div class="stack">
            <section class="card">
                <h1 class="hero-title">Order {{ $quotation->order_number }}</h1>
                <p class="hero-copy">Customer: {{ $quotation->customer_name }} | Total: ${{ number_format((float) $quotation->total, 2) }}</p>
            </section>

            <div>
                <a href="{{ route('admin.dashboard') }}" class="back-link">Back</a>
            </div>

            <section class="card">
                <h2 class="hero-title">Order {{ $quotation->order_number }}</h2>
                <p class="hero-copy">Customer: {{ $quotation->customer_name }} | Total: ${{ number_format((float) $quotation->total, 2) }}</p>
            </section>

            <section class="card">
                <h2 class="section-title">Order overview</h2>
                <p class="section-note">Customer order snapshot</p>

                <div class="grid-four">
                    <div class="mini-card">
                        <div class="label">Customer</div>
                        <div class="value">{{ $quotation->customer_name }}</div>
                    </div>
                    <div class="mini-card">
                        <div class="label">Order Total</div>
                        <div class="value">$ {{ number_format((float) $quotation->total, 2) }}</div>
                    </div>
                    <div class="mini-card">
                        <div class="label">Payment</div>
                        <div class="value">{{ $paymentMethod }}</div>
                        <div class="value" style="margin-top:4px;font-size:14px;font-weight:600;color:#475569;">{{ $paymentStatus }}</div>
                    </div>
                    <div class="mini-card">
                        <div class="label">Fulfilment</div>
                        <div class="value">{{ $fulfilment }}</div>
                    </div>
                </div>

                <div class="grid-two">
                    <div class="field">
                        <div class="label">Order number</div>
                        <div class="value">{{ $quotation->order_number }}</div>
                    </div>
                    <div class="field">
                        <div class="label">Reference</div>
                        <div class="value">{{ $quotation->order_reference }}</div>
                    </div>
                    <div class="field">
                        <div class="label">Total</div>
                        <div class="value">${{ number_format((float) $quotation->total, 2) }}</div>
                    </div>
                    <div class="field">
                        <div class="label">Source</div>
                        <div class="value">{{ $quotation->source }}</div>
                    </div>
                    <div class="field">
                        <div class="label">Order status</div>
                        <div class="status-pill">{{ str($quotation->status)->title() }}</div>
                    </div>
                    <div class="field">
                        <div class="label">Submitted</div>
                        <div class="value">{{ $quotation->created_at?->format('M d, Y H:i') }}</div>
                    </div>
                </div>
            </section>

            <section class="card">
                <h2 class="section-title">Customer details</h2>

                <div class="grid-two">
                    <div class="field">
                        <div class="label">Customer name</div>
                        <div class="value">{{ $quotation->customer_name }}</div>
                    </div>
                    <div class="field">
                        <div class="label">Company</div>
                        <div class="value">{{ $quotation->company ?: 'Direct customer' }}</div>
                    </div>
                    <div class="field">
                        <div class="label">Email address</div>
                        <div class="value">{{ $quotation->email }}</div>
                    </div>
                    <div class="field">
                        <div class="label">Phone number</div>
                        <div class="value">{{ $quotation->phone }}</div>
                    </div>
                    <div class="field" style="grid-column: 1 / -1;">
                        <div class="label">Quick action</div>
                        <div class="value">{{ $quotation->phone }}</div>
                    </div>
                </div>
            </section>

            <section class="card">
                <h2 class="section-title">Payment and fulfilment</h2>

                <div class="grid-two">
                    <div class="field">
                        <div class="label">Fulfilment method</div>
                        <div class="value">{{ $fulfilment }}</div>
                    </div>
                    <div class="field">
                        <div class="label">Payment method</div>
                        <div class="value">{{ $paymentMethod }}</div>
                    </div>
                    <div class="field">
                        <div class="label">Payment status</div>
                        <div class="value">{{ $paymentStatus }}</div>
                    </div>
                    <div class="field">
                        <div class="label">Payment phone</div>
                        <div class="value">{{ $quotation->payment_phone ?: 'Not provided' }}</div>
                    </div>
                    <div class="field">
                        <div class="label">Payment reference</div>
                        <div class="value">{{ $quotation->payment_reference ?: 'Not assigned' }}</div>
                    </div>
                    <div class="field">
                        <div class="label">Proof of payment</div>
                        <div class="value">{{ $quotation->proof_of_payment ? 'Uploaded' : 'No proof uploaded' }}</div>
                    </div>
                    <div class="field" style="grid-column: 1 / -1;">
                        <div class="label">Delivery address</div>
                        <div class="value">{{ $quotation->delivery_address ?: 'No delivery address provided.' }}</div>
                    </div>
                    <div class="field" style="grid-column: 1 / -1;">
                        <div class="label">Customer notes</div>
                        <div class="value">{{ $quotation->message ?: 'No customer notes provided.' }}</div>
                    </div>
                </div>
            </section>

            <section class="card">
                <h2 class="section-title">Ordered items</h2>
                <p class="section-note">Items in this order</p>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Qty</th>
                                <th>Unit Price</th>
                                <th>Line Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($items as $item)
                                <tr>
                                    <td><strong>{{ $item->product?->name ?? 'Deleted product' }}</strong></td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>$ {{ number_format((float) $item->unit_price, 2) }}</td>
                                    <td><strong>$ {{ number_format((float) $item->total_price, 2) }}</strong></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4">No items found for this order.</td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3">Grand Total</td>
                                <td>$ {{ $grandTotal }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </section>
        </div>
    </main>
</body>
</html>
