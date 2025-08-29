<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Appointment Update</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>


<body style="margin: 0; padding: 40px; background-color: #f3f4f6; font-family: 'Segoe UI', sans-serif; color: #111827;">

    <div
        style="max-width: 600px; margin: auto; background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);">

        <!-- Header / Logo -->
        <div style="background-color: #10b981; padding: 20px 32px;">
            <h2 style="margin: 0; color: white; font-size: 22px;"><strong>Yalong's Gown Creation</strong>! ✨<br></h2>
        </div>

        <!-- Body -->
        <div style="padding: 24px 32px;">
            <h1 style="font-size: 22px; font-weight: bold; margin-bottom: 12px;">
                Hello {{ $appointment->customer->name ?? 'Valued Customer' }},
            </h1>

            @php
                $status = $appointment->status;
                $badge = [
                    'accepted' => ['text' => 'Accepted', 'bg' => '#dcfce7', 'color' => '#166534'],
                    'rejected' => ['text' => 'Rejected', 'bg' => '#fee2e2', 'color' => '#991b1b'],
                    'rescheduled' => ['text' => 'Rescheduled', 'bg' => '#fef9c3', 'color' => '#92400e'],
                ][$status];
            @endphp

            <p style="font-size: 16px; line-height: 1.6; margin-bottom: 20px;">
                @switch($status)
                    @case('accepted')
                        We're pleased to let you know that your appointment has been <strong>Accepted</strong>.
                        Below are the appointment details:
                    @break

                    @case('rejected')
                        Unfortunately, your appointment request was <strong>Rejected</strong>.
                        You may rebook at your convenience.
                    @break

                    @case('rescheduled')
                        Your appointment has been <strong>Rescheduled</strong>.
                        Please find the updated details below:
                    @break
                @endswitch
            </p>

            <!-- Details Table -->
            <div
                style="background-color: #f9fafb; padding: 16px 20px; border-radius: 8px; border: 1px solid #e5e7eb; margin-bottom: 24px;">
                <table style="width: 100%; font-size: 15px; line-height: 1.6;">
                    <tr>
                        <td style="font-weight: 600; width: 130px;">Date & Time:</td>
                        <td>
                            @if ($status === 'rescheduled' && $appointment->rescheduled_datetime)
                                {{ \Carbon\Carbon::parse($appointment->rescheduled_datetime)->format('F j, Y \a\t h:i A') }}
                                <br><small style="color: #6b7280;">(Rescheduled)</small>
                            @else
                                {{ \Carbon\Carbon::parse($appointment->datetime)->format('F j, Y \a\t h:i A') }}
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: 600;">Service:</td>
                        <td>{{ $appointment->types_of_service }}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: 600;">Branch:</td>
                        <td>{{ $appointment->branch }}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: 600;">Status:</td>
                        <td>
                            <span
                                style="display: inline-block; padding: 4px 12px; font-size: 14px; font-weight: 600; border-radius: 9999px; background-color: {{ $badge['bg'] }}; color: {{ $badge['color'] }};">
                                {{ $badge['text'] }}
                            </span>
                        </td>
                    </tr>
                </table>
            </div>

            <!-- Call to Action -->
            @if ($status === 'accepted' || $status === 'rescheduled')
                <div style="text-align: center; margin-bottom: 20px;">
                    <a href="{{ url('/appointments') }}"
                        style="background-color: #10b981; color: white; text-decoration: none; padding: 12px 24px; border-radius: 6px; font-weight: 600;">
                        View Your Appointment
                    </a>
                </div>
            @elseif ($status === 'rejected')
                <div style="text-align: center; margin-bottom: 20px;">
                    <a href="{{ url('/appointments/create') }}"
                        style="background-color: #ef4444; color: white; text-decoration: none; padding: 12px 24px; border-radius: 6px; font-weight: 600;">
                        Book New Appointment
                    </a>
                </div>
            @endif

            <!-- Footer -->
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

        <!-- Optional footer bar -->
        <div
            style="background-color: #f3f4f6; padding: 16px 32px; text-align: center; font-size: 12px; color: #6b7280;">
            Need help? <a href="{{ url('/contact') }}" style="color: #10b981; text-decoration: underline;">Contact
                Support</a>
        </div>
    </div>

</body>

</html>
