<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Order Update</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

@php
    $status = $order->status;

    $statusColor = match ($status) {
        'in_progress' => ['bg' => '#fef9c3', 'text' => '#92400e'],
        'ready_to_pick_up' => ['bg' => '#bbf7d0', 'text' => '#166534'],
        'completed' => ['bg' => '#e0f2fe', 'text' => '#0369a1'],
        default => ['bg' => '#f3f4f6', 'text' => '#6b7280'],
    };

    $statusMessages = [
        'in_progress' =>
            'Your order is now <strong>In Progress</strong>. We’ll notify you again once it’s ready to pick up!',
        'ready_to_pick_up' =>
            'Your order is now <strong>Ready to Pick Up</strong>. Kindly proceed to the branch at your convenience.',
        'completed' =>
            'We’re happy to inform you that your order has been <strong>Completed</strong>. Thank you for trusting us!',
    ];

    $ctaLabels = [
        'in_progress' => 'Track Order',
        'ready_to_pick_up' => 'View Pickup Info',
        'completed' => 'View Completed Order',
    ];
@endphp
@php
    $downpayment = $order->appointment->measurement->downpayment;
    $total = $order->amount;
    $balance = $total - $downpayment;
@endphp

<body style="margin: 0; padding: 40px; background-color: #f3f4f6; font-family: 'Segoe UI', sans-serif; color: #111827;">
    <div
        style="max-width: 600px; margin: auto; background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);">

        <!-- Header -->
        <div style="background-color: #3b82f6; padding: 20px 32px;">
            <h2 style="margin: 0; color: white; font-size: 22px;"><strong>Yalong's Gown Creation</strong>! ✨<br></h2>
        </div>

        <!-- Body -->
        <div style="padding: 24px 32px;">
            <h2 style="font-size: 20px; font-weight: 700; color: #333333; margin-bottom: 12px;">
                Hello {{ $order->appointment->customer->name }},
            </h2>

            {{-- Place the status message here --}}
            @if ($status === 'in_progress')
                <p
                    style="background-color: #fef9c3; padding: 12px 16px; border-radius: 8px; color: #92400e; font-weight: 500; font-size: 15px; margin-bottom: 20px;">
                    {!! $statusMessages[$status] !!}
                </p>
            @else
                <p style="font-size: 16px; line-height: 1.6; margin-bottom: 20px;">
                    {!! $statusMessages[$status] !!}
                </p>
            @endif

            <!-- Order Details -->
            <div
                style="background-color: #f9fafb; padding: 16px 20px; border-radius: 8px; border: 1px solid #e5e7eb; margin-bottom: 24px;">
                <table style="width: 100%; font-size: 15px; line-height: 1.6;">
                    <tr>
                        <td style="font-weight: 600;">Appointment Date:</td>
                        <td>{{ \Carbon\Carbon::parse($order->appointment->datetime)->format('F j, Y \a\t g:i A') }}</td>
                    </tr>

                    @if ($status !== 'in_progress')
                        <tr>
                            <td style="font-weight: 600;">Total Amount:</td>
                            <td>₱{{ number_format($total) }}</td>
                        </tr>
                        <tr>
                            <td style="font-weight: 600;">Downpayment:</td>
                            <td>₱{{ number_format($downpayment) }}</td>
                        </tr>
                        <tr>
                            <td>Remaining Balance:</td>
                            <td style="color: #b91c1c;">₱{{ number_format($balance) }}</td>
                        </tr>
                    @endif

                    <tr>
                        <td style="font-weight: 600;">Branch:</td>
                        <td>{{ ucfirst($order->appointment->branch) ?? 'Main Branch' }}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: 600;">Status:</td>
                        <td>
                            <span
                                style="display: inline-block; padding: 4px 12px; font-size: 14px; font-weight: 600; border-radius: 9999px; background-color: {{ $statusColor['bg'] }}; color: {{ $statusColor['text'] }};">
                                {{ ucfirst(str_replace('_', ' ', $status)) }}
                            </span>
                        </td>
                    </tr>
                </table>
            </div>

            <div style="margin-top: 32px; border-top: 1px solid #e5e7eb; padding-top: 20px;">
                <p style="font-size: 15px; color: #4b5563; margin-bottom: 12px;">
                    Thank you for trusting <strong>Yalong's Gown Creation</strong>! ✨<br>
                    We’re honored to dress you beautifully for your special occasion.
                </p>

                <p style="font-size: 13px; color: #6b7280; line-height: 1.6;">
                    This is an automated message. For any concerns, feel free to message us on
                    <a href="https://www.facebook.com/search/top?q=yalong%27s%20bridal%20%26%20gown%20creation"
                        style="color: #046c4e; text-decoration: none;"><strong>Facebook</strong></a>
                    or visit the nearest branch.
                </p>
            </div>
        </div>

        <!-- Bottom -->
        <div
            style="background-color: #f3f4f6; padding: 16px 32px; text-align: center; font-size: 12px; color: #6b7280;">
            Questions? <a href="{{ url('/contact') }}" style="color: #3b82f6; text-decoration: underline;">Contact
                Support</a>
        </div>
    </div>
</body>

</html>
