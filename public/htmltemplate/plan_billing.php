<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tax Invoice - Chalo Online</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* --- Base Reset & Typography --- */
        :root {
            --y: #F5C400;
            --yd: #C49A00;
            --yl: #FFF8D6;
            --k: #0A0A0A;
            --k2: #141414;
            --k3: #1E1E1E;
            --w: #ffffff;
            --g1: #F5F4F0;
            --g2: #E8E6DF;
            --text: #1A1A1A;
            --muted: #7A7672;
            --border: #E0DDD5;
            --green: #1A9E5C;
            --greenl: #E6F7EE;
            --red: #D93B3B;
            --redl: #FDEAEA;
            --blue: #2B5CE6;
            --bluel: #EBF0FF;
            --orange: #E07A00;
            --orangel: #FFF3E0;
            --teal: #0D9488;
            --teall: #E6FAFA;
            --sidebar-w: 240px;
            --pink: #DB2777;
            --pinkl: #FCE7F3;
            --radius: 10px;
            --shadow: 0 2px 16px rgba(0, 0, 0, 0.07);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        @page {
            size: A4;
            margin: 0;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            width: 100%;
        }

        .invoice-container {
            width: 100%;
            margin: 0;
            padding: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }


        .invoice-header {
            background: #f5c400;
            padding: 35px;
        }

        .company-name {
            font-size: 24px;
            font-weight: bold;
            color: #000;
        }

        .invoice-title {
            font-size: 20px;
            font-weight: bold;
            color: #000;
            text-transform: uppercase;
        }

        .invoice-number {
            margin-top: 6px;
            font-size: 12px;
            font-weight: 600;
            color: #000;
        }

        .logo-circle {
            width: 28px;
            height: 28px;
            border: 5px solid #000;
            border-right: 5px solid transparent;
            border-radius: 50%;
            transform: rotate(-45deg);
        }

        .billing-section {
            padding: 25px 30px;
            border-bottom: 1px solid #ececec;
        }

        .icon-box {
            width: 42px;
            height: 42px;
            background: #F5C400;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .icon-box img {
            width: 18px;
            height: 18px;
            display: block;
            margin: 0;
        }

        .icon-box img {
            position: relative;
            left: 10px;
            top: 10px;
        }

        .badge-paid {
            background-color: #e6f7ed;
            color: #15803d;
            font-size: 12px;
            font-weight: 600;
            padding: 4px 12px;
            border-radius: 20px;
            border: 1px solid #bbf7d0;
            display: inline-block;
            white-space: nowrap;
        }

        .badge-pending {
            background: var(--bluel);
            color: var(--blue);
            font-size: 12px;
            font-weight: 600;
            padding: 4px 12px;
            border-radius: 20px;
            border: 1px solid;
            display: inline-block;
            white-space: nowrap;
        }

        .badge-cancle {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
            background: var(--redl);
            color: var(--red);
            border: 1px solid #f5c0c0;
        }

        .heading {
            color: #f5c400;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 8px;
            letter-spacing: .5px;
        }

        .company {
            font-size: 16px;
            font-weight: bold;
            color: #13294b;
            margin-bottom: 6px;
        }

        .text {
            font-size: 14px;
            color: #555;
            line-height: 22px;
        }

        .plan-section {
            padding: 25px 35px;
            border-bottom: 1px solid #ececec;
        }

        .small-icon {
            width: 26px;
            height: 26px;
            text-align: center;
            line-height: 26px;
            font-size: 18px;
        }

        .plan-heading {
            color: #f5c400;
            font-size: 10px;
            font-weight: bold;
            margin-bottom: 6px;
            letter-spacing: .5px;
        }

        .plan-value {
            color: #13294b;
            font-size: 16px;
            font-weight: bold;
        }

        /* .invoice-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        } */

        .invoice-table th {
            background: #111111;
            color: #f5c400;
            padding: 14px 10px;
            font-size: 13px;
            font-weight: 700;
            /* border: 1px solid #111111; */
            text-transform: uppercase;
        }

        .invoice-table td {
            padding: 14px 10px;
            border-bottom: 1px solid #ececec;
            font-size: 13px;
            color: #333;
        }

        .invoice-table tbody tr:nth-child(even) {
            background: #fcfcfc;
        }

        .invoice-table tbody tr:hover {
            background: #fff8d6;
        }

        .total-payable-table {
            width: 92%;
            margin: 30px auto;
            border: 1px solid #F5C400;
            border-radius: 10px;
            border-collapse: separate;
            border-spacing: 0;
            overflow: hidden;
        }

        .total-left {
            width: 72%;
            background: #FFF9DC;
            padding: 18px 25px;
        }

        .ttl {
            font-size: 16px;
            font-weight: 700;
            color: #F5B400;
            margin-bottom: 5px;
        }

        .subttl {
            font-size: 13px;
            color: #666;
        }

        /* Slant */
        .slant {
            width: 55px;
            padding: 0;
            background: #FFF9DC;
            vertical-align: middle;
        }

        .slant svg {
            display: block;
        }

        .total-right {
            width: 220px;
            background: #F5C400;
            font-size: 28px;
            font-weight: 700;
            color: #000;
            text-align: center;
        }

        .invoice-footer {
            /* margin: 25px; */
            border-collapse: collapse;
        }

        .invoice-footer {
    margin-top: 10px;
    margin-left: 0;
    margin-right: 0;
}

        .invoice-footer td {
            padding-top: 10px;
            font-size: 13px;
            color: #333;
            vertical-align: middle;
        }

        .heart {
            color: #F5C400;
            font-size: 14px;
        }
    </style>
</head>

<body>

    <div class="invoice-container">
        <div class="invoice-header">
            <table width="100%" cellpadding="0" cellspacing="0">
                <tr>
                    <td width="50%" valign="middle" style="padding:0;">

                        <table cellpadding="0" cellspacing="0">
                            <tr>
                                <td>
                                    <img style="width: 180px;" src="<?= public_path('assets/images/logo2.png') ?>" alt="Chalo Online" width="65%">
                                </td>
                            </tr>
                        </table>

                    </td>

                    <td width="50%" align="right" valign="middle" style="padding:0;">

                        <div class="invoice-title">
                            TAX INVOICE
                        </div>

                        <div class="invoice-number">
                            INV-10021 |
                            <?= date('d M Y', strtotime($date)); ?>
                        </div>

                    </td>
                </tr>
            </table>
        </div>

        <div class="billing-section">
            <table width="100%" cellpadding="0" cellspacing="0">
                <tr>
                    <!-- LEFT -->
                    <td width="40%" valign="top">
                        <table cellpadding="0" cellspacing="0">
                            <tr>
                                <td width="40" valign="top">
                                    <div class="icon-box">
                                        <img src="<?= public_path() . '/images/invoice/icon-building.svg' ?>" width="18" height="18">
                                    </div>
                                </td>

                                <td valign="top">
                                    <div class="heading">
                                        BILLED FROM
                                    </div>
                                    <div class="company">
                                        Chalo Online
                                    </div>
                                    <div class="text">
                                        +918889520202
                                    </div>
                                    <div class="text">
                                        support@chaloonline.in
                                    </div>
                                    <div class="text">
                                        Indore, Madhya Pradesh, India
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </td>

                    <!-- RIGHT -->
                    <td width="60%" valign="top">
                        <table cellpadding="0" cellspacing="0">
                            <tr>
                                <td width="40" valign="top">
                                    <div class="icon-box">
                                        <img src="<?= public_path() . '/images/invoice/icon-person.svg' ?>" width="18" height="18">
                                    </div>
                                </td>

                                <td valign="top">
                                    <div class="heading">
                                        BILLED TO
                                    </div>
                                    <div class="company">
                                        <?= $client_name ?>
                                    </div>
                                    <div class="text">
                                        +91<?= $client_phone ?>
                                    </div>
                                    <div class="text">
                                        <?= $client_email ?>
                                    </div>
                                    <div class="text">
                                        <?= $client_address ?>
                                    </div>
                                    <div class="text">
                                        <?= $client_city ?>,
                                        <?= $client_state ?>
                                        <?= $client_pincode ?>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </div>

        <div class="plan-section">
            <table width="100%" cellpadding="0" cellspacing="0">
                <tr>
                    <!-- Plan Duration -->
                    <td width="48%" valign="top">

                        <table cellpadding="0" cellspacing="0">
                            <tr>

                                <td width="30">
                                    <div class="small-icon">
                                        <img src="<?= public_path() . '/images/invoice/icon-calendar.svg' ?>" width="18" height="18">
                                    </div>
                                </td>

                                <td>

                                    <div class="plan-heading">
                                        PLAN DURATION
                                    </div>

                                    <div class="plan-value">
                                        <?= date('d M Y', strtotime($plan_start_date)); ?>
                                        -
                                        <?= date('d M Y', strtotime($plan_end_date)); ?>
                                    </div>

                                </td>

                            </tr>
                        </table>

                    </td>

                    <!-- Plan Type -->
                    <td width="50%" valign="top">

                        <table cellpadding="0" cellspacing="0">
                            <tr>

                                <td width="30">
                                    <div class="small-icon">
                                        <img src="<?= public_path() . '/images/invoice/icon-document.svg' ?>" width="18" height="18">
                                    </div>
                                </td>

                                <td>

                                    <div class="plan-heading">
                                        PLAN Name
                                    </div>

                                    <div class="plan-value">
                                        <?= $plan_name ?>
                                    </div>

                                    <?php if (($plan_for ?? '') === 'pos' && !empty($validity_days)) { ?>
                                        (<?= $validity_days ?> + <?= $extra_days ?? 0 ?> Days)
                                    <?php } ?>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </div>

        <table class="invoice-table" width="100%" cellpadding="0" cellspacing="0">
            <thead>
                <tr>
                    <th width="8%">#</th>
                    <th width="25%">PLAN Name</th>
                    <th width="22%">PLAN FOR</th>
                    <th width="15%" align="right"> AMOUNT</th>
                    <th width="15%" align="right">PAYABLE</th>
                    <th width="15%" align="center">STATUS</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td align="center">01</td>

                    <td align="center"><?= $plan_name ?></td>

                    <td align="center"><?= $plan_for ?></td>

                    <td align="center">
                        <del>Rs. <?= $plan_amount ?></del>
                        &nbsp;
                        Rs. <?= $offer_amount ?>

                    </td>

                    <td align="center">
                        Rs. <?= $payable_amount ?>
                    </td>

                    <td align="center">
                        <?php if ($payment_status == 'paid') { ?>
                            <span class="badge-paid">
                                Paid
                            </span>

                        <?php } elseif ($payment_status == 'pending') { ?>
                            <span class="badge-pending">
                                Pending
                            </span>

                        <?php } else { ?>
                            <span class="badge-cancel">
                                Cancelled
                            </span>

                        <?php } ?>
                    </td>
                </tr>
            </tbody>
        </table>

        <table class="total-payable-table" cellspacing="0" cellpadding="0">
            <tr>

                <td class="total-left">
                    <div class="ttl">TOTAL PAYABLE</div>
                    <div class="subttl">Inclusive of all taxes</div>
                </td>

                <td class="slant">
                    <svg width="55" height="80" xmlns="http://www.w3.org/2000/svg">
                        <polygon points="0,0 55,80 0,80" fill="#FFF9DC" />
                    </svg>
                </td>

                <td class="total-right">
                    Rs. <?= $payable_amount ?>
                </td>

            </tr>
        </table>
        <div style="padding: 25px;">
            <table class="invoice-footer" width="100%" cellpadding="0" cellspacing="0">
                <tr>
                    <td align="left" width="50%">
                        Thank you for choosing Chalo Online
                        <span class="heart">
                            <img src="<?= public_path() . '/images/invoice/icon-heart.svg' ?>" width="12" height="12">
                        </span>
                    </td>

                    <td align="right" width="50%">
                        System generated invoice
                    </td>
                </tr>
            </table>
        </div>
    </div>
</body>

</html>