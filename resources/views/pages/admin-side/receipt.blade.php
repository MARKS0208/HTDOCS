<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Receipt #{{ $order->id }}</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto+Mono:wght@400;500;700&family=Playfair+Display:wght@700&display=swap"
        rel="stylesheet" />
    <style>
        body {
            font-family: 'Roboto Mono', monospace;
            font-size: 10px;
            color: #000;
            max-width: 80mm;
            margin: 0 auto;
            padding: 8px;
            line-height: 1.3;
        }

        @media print {
            body {
                width: 80mm;
                margin: 0;
                padding: 5mm;
            }

            .no-print {
                display: none;
            }
        }

        .brand-font {
            font-family: 'Playfair Display', serif;
        }

        .header {
            text-align: center;
            margin-bottom: 8px;
            border-bottom: 1px solid #333;
            padding-bottom: 8px;
        }

        .header h1 {
            font-size: 20px;
            margin: 0;
            line-height: 1.2;
        }

        .header h2 {
            font-size: 12px;
            font-weight: 500;
            margin: 4px 0;
        }

        .header p {
            font-size: 9px;
            margin: 2px 0;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        .table th,
        .table td {
            padding: 4px 2px;
            text-align: left;
        }

        .table th {
            font-weight: 700;
            font-size: 10px;
            border-bottom: 1px solid #333;
        }

        .table td {
            font-size: 9px;
            border-bottom: 1px dashed #666;
        }

        .table .text-center {
            text-align: center;
        }

        .table .text-right {
            text-align: right;
        }

        .table tfoot td {
            font-weight: 700;
            font-size: 11px;
            padding-top: 8px;
            border-top: 1px solid #333;
        }

        .barcode {
            text-align: center;
            margin: 10px 0;
        }

        .barcode img {
            width: 60mm;
            height: auto;
        }

        .footer {
            text-align: center;
            font-size: 9px;
            border-top: 1px solid #333;
            padding-top: 8px;
            margin-top: 12px;
        }

        .footer p {
            margin: 2px 0;
        }

        .contact-info {
            font-size: 8px;
            color: #444;
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
    <script>
        window.onload = function () {
            // Generate barcode
            JsBarcode("#barcode", "{{ $order->id }}", {
                format: "CODE128",
                width: 1.5,
                height: 40,
                displayValue: true,
                fontSize: 10,
                margin: 0
            });
            window.print();
        }
    </script>
</head>

<body>
    <header class="header">
        <h1 class="brand-font">Yalongs Gown Creation</h1>
        <h2>Official Receipt #{{ $order->id }}</h2>
        <p>Date: {{ $order->created_at->format('d M Y, H:i') }}</p>
        <p>Status: <span class="capitalize">{{ $order->status }}</span></p>
    </header>

    <table class="table">
        <thead>
            <tr>
                <th>Item</th>
                <th class="text-center">Qty/Unit</th>
                <th class="text-right">Price</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->materials as $item)
            <tr>
                <td>{{ Str::limit($item->material->material_name ?? 'N/A', 22) }}</td>
                <td class="text-center">{{ $item->quantity }} {{ $item->material->units }}</td>
                <td class="text-right">₱{{ number_format($item->price, 2) }}</td>
                <td class="text-right">₱{{ number_format($item->total, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" class="text-right">Total</td>
                <td class="text-right">₱{{ number_format($order->total_amount, 2) }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="barcode">
        <svg id="barcode"></svg>
    </div>
    <footer class="footer">
        <p>Thank you for your purchase!</p>
        <p>Please visit us again!</p>
        <p class="contact-info">Yalongs Gown Creation | 123 Fashion St, Style City</p>
        <p class="contact-info">Contact: (123) 456-7890 | yalongs@example.com</p>
    </footer>
</body>

</html>