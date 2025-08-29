<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Update - Yalong's Gown Creation</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: #f7f7f9;
            font-family: 'Inter', sans-serif;
            color: #1f2a44;
            line-height: 1.5;
            padding: 40px 16px;
        }

        .container {
            max-width: 640px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }

        .header {
            background: linear-gradient(90deg, #2563eb 0%, #3b82f6 100%);
            padding: 24px 32px;
            text-align: center;
        }

        .header h1 {
            color: #ffffff;
            font-size: 24px;
            font-weight: 600;
            margin: 0;
        }

        .content {
            padding: 32px;
        }

        .greeting {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 16px;
        }

        .message {
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 24px;
        }

        .order-details {
            background-color: #f9fafb;
            padding: 20px;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
            margin-bottom: 24px;
        }

        .order-details table {
            width: 100%;
            font-size: 15px;
            line-height: 1.6;
        }

        .order-details td {
            padding: 8px 0;
        }

        .order-details td:first-child {
            font-weight: 600;
            width: 40%;
            color: #374151;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 16px;
            font-size: 14px;
            font-weight: 500;
            border-radius: 9999px;
        }

        .cta-button {
            display: inline-block;
            padding: 12px 24px;
            background-color: #2563eb;
            color: #ffffff;
            text-decoration: none;
            font-weight: 500;
            border-radius: 8px;
            margin-top: 16px;
            transition: background-color 0.2s;
        }

        .cta-button:hover {
            background-color: #1d4ed8;
        }

        .footer-note {
            font-size: 14px;
            color: #6b7280;
            margin-top: 24px;
            padding-top: 24px;
            border-top: 1px solid #e5e7eb;
        }

        .footer-note a {
            color: #2563eb;
            text-decoration: none;
            font-weight: 500;
        }

        .footer {
            background-color: #f3f4f6;
            padding: 16px 32px;
            text-align: center;
            font-size: 13px;
            color: #6b7280;
        }

        .footer a {
            color: #2563eb;
            text-decoration: none;
            font-weight: 500;
        }
    </style>
</head>

@php
    $status = $order->status;
    $statusColor = ['bg' => '#f3f4f6', 'text' => '#6b7280'];
    $message = '';
    $ctaLabel = '';

    if ($status === 'in_progress') {
        $statusColor = ['bg' => '#fef9c3', 'text' => '#92400e'];
        $message =
            'Your order is currently <strong>In Progress</strong>. We will notify you once it is ready for pickup.';
        $ctaLabel = 'Track Your Order';
    } elseif ($status === 'ready_to_pick_up') {
        $statusColor = ['bg' => '#bbf7d0', 'text' => '#166534'];
        $message =
            'Your order is <strong>Ready for Pickup</strong>. Please visit our branch at your earliest convenience.';
        $ctaLabel = 'View Pickup Details';
    } elseif ($status === 'completed') {
        $statusColor = ['bg' => '#e0f2fe', 'text' => '#0369a1'];
        $message =
            'We are pleased to inform you that your order has been <strong>Completed</strong>. Thank you for choosing Yalong\'s Gown Creation.';
        $ctaLabel = 'View Order Details';
    }
@endphp


<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>Yalong's Gown Creation</h1>
        </div>

        <!-- Body -->
        <div class="content">
            <h2 class="greeting">
                Dear {{ $order->appointment->customer->name ?? 'Valued Customer' }},
            </h2>

            <p class="message">
                We are pleased to provide an update on your order
                <strong>#ORD-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</strong>.
            </p>

            <p class="message">
                {!! $message !!}
            </p>

            <!-- Order Details -->
            <div class="order-details">
                <table>
                    <tr>
                        <td>Event Date:</td>
                        <td>{{ \Carbon\Carbon::parse($order->event_date)->format('F j, Y') }}</td>
                    </tr>
                    <tr>
                        <td>Amount:</td>
                        <td>₱{{ number_format($order->amount, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Branch:</td>
                        <td>{{ ucfirst($order->appointment->branch) ?? 'Main Branch' }}</td>
                    </tr>
                    <tr>
                        <td>Status:</td>
                        <td>
                            <span class="status-badge"
                                style="background-color: {{ $statusColor['bg'] }}; color: {{ $statusColor['text'] }};">
                                {{ ucfirst(str_replace('_', ' ', $status)) }}
                            </span>
                        </td>
                    </tr>
                </table>
            </div>



            <div class="footer-note">
                <p>
                    Thank you for choosing <strong>Yalong's Gown Creation</strong>. It is our privilege to craft
                    elegance for your special moments.
                </p>
                <p>
                    For any inquiries, please contact us via
                    <a href="https://www.facebook.com/">Facebook</a> or visit our nearest branch.
                </p>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>Need assistance? <a href="{{ url('/contact') }}">Contact Our Support Team</a></p>
        </div>
    </div>
</body>

</html>
