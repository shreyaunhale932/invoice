<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Subscription Tax Invoice</title>

    <style>
        @page {
            margin: 35px 35px 70px 35px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .header td {
            border: none;
            vertical-align: top;
            padding: 5px 0 18px;
        }

        .company-name {
            font-size: 18px;
            font-weight: bold;
            color: #263b64;
            margin-bottom: 8px;
        }

        .invoice-title {
            font-size: 25px;
            font-weight: bold;
            color: #263b64;
            text-align: right;
        }

        .paid {
            display: inline-block;
            background: #e4f5e9;
            color: #238348;
            padding: 6px 16px;
            font-weight: bold;
            margin-top: 8px;
        }

        .meta {
            background: #f4f6fa;
            margin-bottom: 18px;
        }

        .meta td {
            border: none;
            padding: 11px;
        }

        .label {
            color: #777;
            font-size: 9px;
            margin-bottom: 5px;
        }

        .value {
            font-weight: bold;
            font-size: 11px;
        }

        .parties {
            margin-bottom: 20px;
        }

        .parties td {
            width: 50%;
            padding: 12px;
            vertical-align: top;
            border: 1px solid #e3e6ed;
            background: #f8f9fc;
        }

        .section-title {
            color: #263b64;
            font-weight: bold;
            font-size: 11px;
            margin-bottom: 10px;
        }

        .details {
            line-height: 1.8;
        }

        .items th {
            background: #263b64;
            color: #fff;
            padding: 11px 8px;
            text-align: left;
            border: 1px solid #263b64;
        }

        .items td {
            padding: 12px 8px;
            border: 1px solid #e1e4ea;
        }

        .right {
            text-align: right;
        }

        .center {
            text-align: center;
        }

        .totals {
            width: 55%;
            margin-left: auto;
            margin-top: 18px;
        }

        .totals td {
            padding: 8px;
            border-bottom: 1px solid #e5e5e5;
        }

        .grand-total td {
            background: #263b64;
            color: #fff;
            font-weight: bold;
            font-size: 12px;
            padding: 12px 8px;
        }

        .footer {
            position: fixed;
            bottom: -45px;
            left: 0;
            right: 0;
            width: 100%;
            border-top: 1px solid #ddd;
            padding-top: 12px;
            text-align: center;
            color: #777;
            font-size: 9px;
        }

        .footer a {
            color: #263b64;
            text-decoration: none;
        }
    </style>
</head>

<body>

    <!-- Header -->
    <table class="header">
        <tr>
            <td width="60%">
                <div class="invoice-title" style="text-align:left;">
                    TAX INVOICE
                </div>

                <div class="paid">PAID</div>
            </td>

            <td width="40%" align="right">
                <img src="{{ public_path('front_assetsshreya/img/logo_old.png') }}" style="width:150px; height:auto;">
            </td>
        </tr>
    </table>

    <!-- Invoice Information -->
    <table class="meta">
        <tr>
            <td width="50%">
                <div class="label">INVOICE NUMBER</div>
                <div class="value">{{ $invoice->invoice_number }}</div>
            </td>

            <td width="50%">
                <div class="label">INVOICE DATE</div>
                <div class="value">
                    {{ $invoice->issued_at?->format('d-m-Y') }}
                </div>
            </td>
        </tr>
    </table>

    <!-- Billing Details -->
    <table class="parties">
        <tr>
            <td>
                <div class="section-title">BILLED BY</div>

                <div class="details">
                    <strong>{{ config('subscription.supplier.name') }}</strong><br>

                    {{ config('subscription.supplier.address') }}<br>

                    <strong>State:</strong> {{ config('subscription.supplier.state') }}
                    ({{ config('subscription.supplier.state_code') }})<br>

                    @if (config('subscription.supplier.contact_number'))
                        <strong>Contact:</strong> {{ config('subscription.supplier.contact_number') }}<br>
                    @endif

                    @if (config('subscription.supplier.email'))
                        <strong>Email:</strong> {{ config('subscription.supplier.email') }}<br>
                    @endif

                    @if (config('subscription.supplier.gstin'))
                        <strong>GSTIN:</strong> {{ config('subscription.supplier.gstin') }}<br>
                    @endif

                    @if (config('subscription.supplier.pan'))
                        <strong>PAN:</strong> {{ config('subscription.supplier.pan') }}<br>
                    @endif

                    @if (config('subscription.supplier.website'))
                        <strong>Website:</strong> {{ config('subscription.supplier.website') }}
                    @endif
                </div>
            </td>

            <td>
                <div class="section-title">BILLED TO</div>

                <div class="details">
                    <strong>{{ $invoice->customer_name }}</strong><br>
                    <strong>{{ $invoice->subscription->admin->name }}</strong><br>

                    {{ $invoice->subscription->admin->address }}<br>

                    {{ $invoice->subscription->admin->city }},
                    {{ $invoice->subscription->admin->state }}
                    - {{ $invoice->subscription->admin->pincode }}<br>

                    @if ($invoice->subscription->admin->phone)
                        <strong>Mobile:</strong> {{ $invoice->subscription->admin->phone }}<br>
                    @endif

                    <strong>Email:</strong> {{ $invoice->customer_email }}<br>

                    @if ($invoice->customer_gstin)
                        <strong>GSTIN:</strong> {{ $invoice->customer_gstin }}<br>
                    @endif


                </div>
            </td>
        </tr>
    </table>
    <!-- Supply Details -->
    <table style="margin-bottom: 12px;">
        <tr>
            <td width="50%" style="border: none; padding: 5px 0;">
                <strong>Country of Supply:</strong> India
            </td>

            <td width="50%" class="right" style="border: none; padding: 5px 0;">
                <strong>Place of Supply:</strong>
                {{ $invoice->place_of_supply }}
                ({{ $invoice->subscription->admin->state_code }})
            </td>
        </tr>
    </table>

    <!-- Invoice Items -->
    <table class="items">
        <thead>
            <tr>
                <th width="40%">DESCRIPTION</th>
                <th width="20%" class="right">TAXABLE AMOUNT</th>
                <th width="20%" class="right">GST ({{ number_format($invoice->gst_rate, 2) }}%)</th>
                <th width="20%" class="right">TOTAL</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>
                    <strong>
                        JewelERP {{ $invoice->subscription->plan_name }} Subscription
                    </strong>
                    <br>
                    <span style="font-size: 9px; color: #777;">
                        HSN/SAC: 998313
                    </span>
                </td>

                <td class="right">
                    ₹{{ number_format($invoice->taxable_amount, 2) }}
                </td>

                <td class="right">
                    ₹{{ number_format($invoice->cgst_amount + $invoice->sgst_amount + $invoice->igst_amount, 2) }}
                </td>

                <td class="right">
                    ₹{{ number_format($invoice->total_amount, 2) }}
                </td>
            </tr>
        </tbody>
    </table>

    <!-- GST Summary -->
    <table class="totals">
        <tr>
            <td>Taxable Amount</td>
            <td class="right">
                ₹{{ number_format($invoice->taxable_amount, 2) }}
            </td>
        </tr>

        @if ($invoice->igst_amount > 0)
            <tr>
                <td>IGST ({{ number_format($invoice->gst_rate, 2) }}%)</td>
                <td class="right">
                    ₹{{ number_format($invoice->igst_amount, 2) }}
                </td>
            </tr>
        @else
            <tr>
                <td>CGST ({{ number_format($invoice->gst_rate / 2, 2) }}%)</td>
                <td class="right">
                    ₹{{ number_format($invoice->cgst_amount, 2) }}
                </td>
            </tr>

            <tr>
                <td>SGST ({{ number_format($invoice->gst_rate / 2, 2) }}%)</td>
                <td class="right">
                    ₹{{ number_format($invoice->sgst_amount, 2) }}
                </td>
            </tr>
        @endif

        <tr class="grand-total">
            <td>GRAND TOTAL</td>
            <td class="right">
                ₹{{ number_format($invoice->total_amount, 2) }}
            </td>
        </tr>
    </table>
      @php
    $amount = (int) $invoice->total_amount;

    $words = new \NumberFormatter('en_IN', \NumberFormatter::SPELLOUT);
@endphp

<div style="margin-top: 15px; text-align: right; font-size: 10px;">
    <strong>Amount in Words:</strong>
    Indian Rupees {{ ucfirst($words->format($amount)) }} Only
</div>
    <!-- Footer -->
  <div class="footer">
    <table style="width: 100%; border: none;">
        <tr>
          <td style="text-align: left; border: none; vertical-align: middle;">
                Powered by
                <strong>
                    <a href="https://sirsonite.com/">
                        Sirsonite Solutions Pvt. Ltd.
                    </a>
                </strong>
            </td>

            <td style="width: 100px; text-align: right; border: none; vertical-align: middle;">
                <img src="{{ public_path('front_assets/img/favicon.jpg') }}"
                     style="width: 65px; height: auto;">
            </td>
        </tr>
    </table>
</div>

</body>

</html>
