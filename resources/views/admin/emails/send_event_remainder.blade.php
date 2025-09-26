<!doctype html>
<html lang="en">
<head>

    <meta charset="text/html">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>

    <style type="text/css" rel="stylesheet" media="all">
        /* Media Queries */
        @media only screen and (max-width: 500px) {
            .button {
                width: 100% !important;
            }
        }
    </style>
</head>

<?php

$style = [
    /* Layout ------------------------------ */

    'body' => 'margin: 0; padding: 0; width: 100%; background-color: #FBF8F3;',
    'email-wrapper' => 'width: 100%; margin: 0; padding: 0; background-color: #FBF8F3;',

    /* Masthead ----------------------- */

    'email-masthead' => 'padding: 25px 0; text-align: center;',
    'email-masthead_name' => 'font-size: 16px; font-weight: bold; color: #2F3133; text-decoration: none; text-shadow: 0 1px 0 white;',

    'email-body' => 'width: 100%; margin: 0; padding: 0; border-top: 1px solid #FBF8F3; border-bottom: 1px solid #FBF8F3; background-color: #FFF;',
    'email-body_inner' => 'width: auto; max-width: 570px; margin: 0 auto; padding: 20px;',
    'email-body_cell' => 'padding: 35px;',

    'email-footer' => 'width: auto; max-width: 570px; margin: 0 auto; padding: 0; text-align: center;',
    'email-footer_cell' => 'color: #AEAEAE; padding: 10px; text-align: center;',

    /* Body ------------------------------ */

    'body_action' => 'width: 100%; margin: 30px auto; padding: 0; text-align: center;',
    'body_sub' => 'margin-top: 25px; padding-top: 25px; border-top: 1px solid #FBF8F3;',

    /* Type ------------------------------ */

    'anchor' => 'color: #3869D4;',
    'header-1' => 'margin-top: 0; color: #2F3133; font-size: 19px; font-weight: bold; text-align: left;',
    'paragraph' => 'margin-top: 0; color: #74645B; font-size: 16px; line-height: 1.5em;',
    'paragraph-sub' => 'margin-top: 0; color: #74645B; font-size: 12px; line-height: 1.5em;',
    'paragraph-center' => 'text-align: center;',

    /* Buttons ------------------------------ */

    'button' => 'display: block; display: inline-block; width: 200px; min-height: 20px; padding: 10px;
                 background-color: #74645B; border-radius: 3px; color: #ffffff; font-size: 15px; line-height: 25px;
                 text-align: center; text-decoration: none; -webkit-text-size-adjust: none;',

    'button--green' => 'background-color: #74645B;',
    'button--red' => 'background-color: #dc4d2f;',
    'button--blue' => 'background-color: #74645B;',
];
?>

<?php $fontFamily = 'font-family: Arial, \'Helvetica Neue\', Helvetica, sans-serif;'; ?>

<body style="{{ $style['body'] }}">
<table width="100%" cellpadding="0" cellspacing="0">
    <tr>
        <td style="{{ $style['email-masthead'] }}">
            <a style="{{ $fontFamily }} {{ $style['email-masthead_name'] }}" href="{{ url('/') }}" target="_blank">FotonVR CRM</a>
        </td>
    </tr>

    <tr>
        <td style="{{ $style['email-body'] }}" width="100%">
            <table style="{{ $style['email-body_inner'] }}" align="center" width="570" cellpadding="0" cellspacing="0">
                <tr>
                    <td>
                        <h1 style="{{ $style['header-1'] }}">
                            Announcement Notification,
                        </h1>
                        <p style="{{ $style['paragraph'] }}">
                           New things.
                        </p>
                        <div align="center">
                            <table>
                                <tr>
                                    <td>Remind Message : </td>
                                    <td>{{ $short_msg }}</td>
                                </tr>
                                <tr>
                                    <td>Description : </td>
                                    <td>{{ $message1 }}</td>
                                </tr>                               
                            </table>

                        </div>
                        <p style="{{ $style['paragraph'] }}">
                            Kind regards,
                            <br>{{ config('app.name') }}
                        </p>
                    </td>
                </tr>
            </table>
    </tr>
</table>
</td>
</tr>
<tr>
    <td>
        <table style="{{ $style['email-footer'] }}" align="center" width="570" cellpadding="0" cellspacing="0">
            <tr>
                <td style="{{ $fontFamily }} {{ $style['email-footer_cell'] }}">
                    <p style="{{ $style['paragraph-sub'] }}">
                        &copy; {{ date('Y') }}
                        <a style="{{ $style['anchor'] }}" href="{{ url('/') }}"
                           target="_blank">{{ config('app.name') }}</a>.
                        All rights reserved.
                    </p>
                </td>
            </tr>
        </table>
    </td>
</tr>

</table>
</body>

</html>