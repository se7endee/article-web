<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>OTP code for {{ $user->first_name . ' ' . $user->last_name }}</title>

    <style>
        body {
            margin: 0;
            padding: 24px;
            background: #ffffff;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 15px;
            line-height: 1.5;
            color: #222222;
        }

        .wrapper {
            max-width: 600px;
            margin: 0 auto;
        }

        .intro {
            margin: 0 0 16px;
        }

        .details {
            margin: 0 0 20px;
            font-size: 15px;
        }

        .details td {
            padding: 2px 0;
        }

        .details td.label {
            padding-right: 16px;
            color: #777777;
        }

        .details a {
            color: #1a56c4;
        }

        .message {
            border-left: 3px solid #dddddd;
            padding-left: 14px;
        }
    </style>
</head>

<body>

    <div class="wrapper">

        <p class="intro">
            <strong> Reset password request from {{ config('app.name') }}. </strong>
        </p>

        <table class="details" cellpadding="0" cellspacing="0">
            <tr>
                <td class="label">Name</td>
                <td>{{ $user->first_name . ' ' . $user->last_name }}</td>
            </tr>
            <tr>
                <td class="label">Email</td>
                <td>
                    {{ $user->email }}
                </td>
            </tr>
            <tr>
                <td class="label">Sent</td>
                <td>
                    {{ optional($user->otp_created_at)->format('M j, Y, g:i A') ?? now()->format('M j, Y, g:i A') }}
                </td>
            </tr>
        </table>

        <div class="message">
            Hi, &nbsp;{{ $user->first_name . ' ' . $user->last_name }} <br><br>
            <a href="#"> {{ $user->otp }}</a> is your one-time-password (OTP) for the {{ config('app.name') }}
        </div>

    </div>

</body>

</html>
