<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Order Update</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body style="margin: 0; padding: 40px; background-color: #f3f4f6; font-family: 'Segoe UI', sans-serif; color: #111827;">

    <div style="max-width: 600px; margin: auto; background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);">

        <!-- Header -->
        <div style="background-color: #3b82f6; padding: 20px 32px;">
            <h2 style="margin: 0; color: white; font-size: 22px;">{{ config('app.name') }}</h2>
        </div>

        <!-- Body -->
        <div style="padding: 24px 32px;">
            <h1 style="font-size: 22px; font-weight: bold; margin-bottom: 12px;">
                Hello {{ $order->appointment->customer->name ?? 'Valued Customer' }},
            </h1>

            <p style="font-size: 16px; line-height: 1.6; margin-bottom: 20px;">
                We're reaching out to update you about your recent <strong>Order #{{ $order->id }}</strong>.
                Below are the latest details regarding your order:
            </p>

            <!-- Order Details -->
            <div style="background-color: #f9fafb; padding: 16px 20px; border-radius: 8px; border: 1px solid #e5e7eb; margin-bottom: 24px;">
                <table style="width: 100%; font-size: 15px; line-height: 1.6;">
                    <tr>
                        <td style="font-weight: 600; width: 130px;">Order Type:</td>
                        <td>{{ $order->order_type }}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: 600;">Event Date:</td>
                        <td>{{ \Carbon\Carbon::parse($order->event_date)->format('F j, Y') }}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: 600;">Price:</td>
                        <td>₱{{ number_format($order->price, 2) }}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: 600;">Downpayment:</td>
                        <td>₱{{ number_format($order->downpayment, 2) }}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: 600;">Status:</td>
                        <td>
                            <span style="display: inline-block; padding: 4px 12px; font-size: 14px; font-weight: 600; border-radius: 9999px; background-color: #e0f2fe; color: #0369a1;">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                    </tr>
                </table>
            </div>

            <!-- Call to Action -->
            <div style="text-align: center; margin-bottom: 20px;">
                <a href="{{ url('/orders') }}"
                    style="background-color: #3b82f6; color: white; text-decoration: none; padding: 12px 24px; border-radius: 6px; font-weight: 600;">
                    View Your Order
                </a>
            </div>

            <!-- Footer -->
            <p style="font-size: 14px; color: #6b7280;">
                Thank you for choosing us!<br>
                <strong>The {{ config('app.name') }} Team</strong>
            </p>
        </div>

        <!-- Optional footer bar -->
        <div style="background-color: #f3f4f6; padding: 16px 32px; text-align: center; font-size: 12px; color: #6b7280;">
            Questions? <a href="{{ url('/contact') }}" style="color: #3b82f6; text-decoration: underline;">Contact Support</a>
        </div>
    </div>

</body>
</html>
