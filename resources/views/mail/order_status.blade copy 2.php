<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Update - Yalong's Gown Creation</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f3f4f6; margin: 0; padding: 20px;">

    <div style="max-width: 620px; margin: auto; background-color: #ffffff; border-radius: 12px; padding: 32px; box-shadow: 0 8px 20px rgba(0,0,0,0.05);">

        <!-- Header -->
        <h2 style="color: #046c4e; margin-top: 0; margin-bottom: 12px;">
            Hello, {{ $order->appointment->customer->name ?? 'Valued Customer' }},
        </h2>

        <!-- Status Message -->
        @if($order->status === 'in_progress')
            <p style="font-size: 16px; color: #374151; margin: 0 0 10px;">
                Your order <strong>#ORD-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</strong> is currently
                <strong style="color: #d97706;">In Progress</strong>.
            </p>
            <p style="font-size: 15px; color: #6b7280;">Our team is now working on your gown/suit. We’ll notify you again once it’s ready for pickup.</p>

        @elseif($order->status === 'ready_to_pick_up')
            <p style="font-size: 16px; color: #374151; margin: 0 0 10px;">
                Great news! Your order <strong>#ORD-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</strong> is now
                <strong style="color: #059669;">Ready to Pick Up</strong>.
            </p>
            <p style="font-size: 15px; color: #6b7280;">You can now visit our branch to claim your outfit.</p>

        @elseif($order->status === 'completed')
            <p style="font-size: 16px; color: #374151; margin: 0 0 10px;">
                Your order <strong>#ORD-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</strong> has been
                <strong style="color: #10b981;">Completed</strong>.
            </p>
            <p style="font-size: 15px; color: #6b7280;">Thank you for trusting us. We hope you loved your outfit!</p>
        @endif

        <!-- Order Summary -->
        <div style="margin-top: 24px; padding: 16px; background-color: #f9fafb; border-radius: 8px;">
            <p style="margin: 0 0 6px; font-size: 15px;">
                <strong>Total Amount:</strong> ₱{{ number_format($order->amount, 2) }}
            </p>
            <p style="margin: 0; font-size: 15px;">
                <strong>Branch:</strong> {{ ucfirst($order->appointment->branch) ?? 'Main Branch' }}
            </p>
        </div>

        <!-- Footer Message -->
        <div style="margin-top: 32px; border-top: 1px solid #e5e7eb; padding-top: 20px;">
            <p style="font-size: 15px; color: #4b5563; margin-bottom: 12px;">
                Thank you for trusting <strong>Yalong's Gown Creation</strong>! ✨<br>
                We’re honored to dress you beautifully for your special occasion.
            </p>

            <p style="font-size: 13px; color: #6b7280; line-height: 1.6;">
                This is an automated message. For any concerns, feel free to message us on
                <a href="https://www.facebook.com/" style="color: #046c4e; text-decoration: none;"><strong>Facebook</strong></a>
                or visit the nearest branch.
            </p>
        </div>
    </div>

</body>
</html>
