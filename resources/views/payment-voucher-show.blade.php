@php
    if ($entry->debit > 0) {
        $previousBalance = $entry->balance + $entry->debit;
    } else {
        $previousBalance = $entry->balance - $entry->credit;
    }
@endphp

<!DOCTYPE html>
<html>

<head>
    <title>Payment Voucher {{ $entry->voucher_no }} | Renuka Hydraulics</title>

    <link rel="icon" href="{{ url('assets/imgs/r-logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            margin: 0;
            padding: 0;
        }

        /* MAIN WRAPPER – AUTO WIDTH FOR ALL PAPERS */
        .invoice-container {
            width: 100%;
            max-width: 700px;
            /* For A4, A3 */
            margin: 0 auto;
            padding: 40px 10px 10px 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .bordered td,
        .bordered th {
            border: 1px solid #000;
            padding: 4px;
        }

        .no-border td {
            border: none;
            padding: 3px 0;
        }

        .header-table td {
            padding: 1px 0;
        }

        .title {
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .subtitle {
            text-align: center;
            font-size: 11px;
            margin-bottom: 10px;
        }

        .right {
            text-align: right;
        }

        .center {
            text-align: center;
        }

        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 10px;
        }

        button {
            margin-top: 15px;
            padding: 6px 16px;
            cursor: pointer;
        }

        /* -------------------------------
           UNIVERSAL RESPONSIVE PRINT
        -------------------------------- */

        @media print {

            button {
                display: none;
            }

            @page {
                margin: 8mm;
            }

            body {
                margin: 0;
                padding: 0;
            }

            .invoice-container {
                width: 95%;
                max-width: 100%;
                transform-origin: top left;
            }

            /* ----------------------
       POS PRINTER (58–80mm)
       SHOW BORDERS
    -----------------------*/
            @media print and (max-width: 80mm) {
                .invoice-container {
                    transform: scale(1);
                    width: 80mm;
                }

                table,
                td,
                th {
                    font-size: 9px !important;
                    padding: 2px !important;
                }

                .bordered td,
                .bordered th {
                    border: 0px solid #000 !important;
                }
            }

            /* ----------------------
       ENVELOPE MODE (90–120mm)
       HIDE ALL TABLE BORDERS
    -----------------------*/
            @media print and (min-width: 81mm) and (max-width: 120mm) {

                .invoice-container {
                    width: 111mm;
                    transform: scale(0.9);
                }

                .bordered td,
                .bordered th,
                .bordered,
                table.bordered {
                    border: none !important;
                }

                .bordered td,
                .bordered th {
                    border: none !important;
                    padding: 3px 2px !important;
                }

                table {
                    border: none !important;
                }
            }

            /* ----------------------
       A4 / A5 / A3
       SHOW BORDERS
    -----------------------*/
            @media print and (min-width: 210mm) {
                .invoice-container {
                    width: 500mm;
                    transform: scale(0.8)
                }

                .bordered td,
                .bordered th {
                    border: 1px solid #000 !important;
                }
            }
        }
    </style>

    <style>
        .bordered th,
        .bordered td {
            font-size: 11px;
        }

        .no-border td {
            font-size: 11px;
        }

        .title {
            font-size: 15px;
            font-weight: bold;
        }

        .subtitle {
            font-size: 12px;
        }

        .center {
            text-align: center;
        }

        .right {
            text-align: right;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
        }

        .voucher-container {
            width: 100%;
            max-width: 700px;
            margin: 0 auto;
            padding: 40px 10px 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .bordered td,
        .bordered th {
            border: 1px solid #000;
            padding: 5px;
        }

        .no-border td {
            border: none;
            padding: 3px 0;
        }

        .center {
            text-align: center;
        }

        .right {
            text-align: right;
        }

        @media print {
            button {
                display: none;
            }

            @page {
                margin: 8mm;
            }
        }
    </style>
</head>

<body>

    <div class="voucher-container">

        <h3 class="center subtitle">
            {{ strtoupper($entry->voucher_type) }} VOUCHER
        </h3>

        <h2 class="center title">Renuka Hydraulics & Autoparts</h2>

        <!-- ================= HEADER ================= -->
        <table class="no-border mt-3">
            <tr>
                <td width="50%">
                    <strong>Voucher No:</strong> {{ $entry->voucher_no }}<br>
                    <strong>Date:</strong> {{ \Carbon\Carbon::parse($entry->date)->format('d-m-Y') }}<br>
                    <strong>Mode:</strong> {{ $entry->particular }}
                </td>

                <td width="50%" class="right">
                    <strong>Party:</strong> {{ $entry->ledger->name ?? '-' }}<br>
                    <strong>Mobile:</strong> {{ $entry->ledger->mobile_no ?? '' }}<br>
                </td>
            </tr>
        </table>

        <br>

        <!-- ================= AMOUNT TABLE ================= -->
        <table class="bordered">
            <thead>
                <tr>
                    <th>Description</th>
                    <th class="right">Debit</th>
                    <th class="right">Credit</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>{{ $entry->narration ?? 'Payment Entry' }}</td>

                    <td class="right">
                        {{ $entry->debit > 0 ? number_format($entry->debit, 2) : '-' }}
                    </td>

                    <td class="right">
                        {{ $entry->credit > 0 ? number_format($entry->credit, 2) : '-' }}
                    </td>
                </tr>
            </tbody>

            <tfoot>
                <tr>
                    <th class="right">Total</th>
                    <th class="right">
                        {{ $entry->debit > 0 ? number_format($entry->debit, 2) : '-' }}
                    </th>
                    <th class="right">
                        {{ $entry->credit > 0 ? number_format($entry->credit, 2) : '-' }}
                    </th>
                </tr>
            </tfoot>
        </table>

        <br>

        <!-- ================= BALANCE INFO ================= -->
        <table class="no-border">
            <tr>
                <th width="50%">Previous Balance</th>
                <td class="right">
                    {{ number_format($previousBalance, 2) }}
                </td>
            </tr>

            <tr>
                <th>Transaction Amount</th>
                <td class="right">
                    @if ($entry->debit > 0)
                        - {{ number_format($entry->debit, 2) }}
                    @else
                        + {{ number_format($entry->credit, 2) }}
                    @endif
                </td>
            </tr>

            <tr>
                <th>Balance After Entry</th>
                <td class="right fw-bold">
                    {{ number_format($entry->balance, 2) }}
                </td>
            </tr>
        </table>

        <br>

        <!-- ================= DECLARATION ================= -->
        <table class="bordered">
            <tr>
                <td width="60%" style="vertical-align: top;">
                    <strong>Declaration</strong><br>
                    We declare that this payment voucher reflects the true and correct
                    transaction made with the party mentioned above.
                </td>

                <td width="40%" class="center" style="vertical-align: bottom;">
                    <div style="height:60px;"></div>
                    <strong>Authorised Signatory</strong>
                </td>
            </tr>
        </table>

        <div class="center footer">
            SUBJECT TO BEED JURISDICTION<br>
            THANK YOU... VISIT AGAIN...
        </div>

        <div class="center mt-3">
            <button onclick="window.print()"><svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                    fill="currentColor" class="bi bi-printer" viewBox="0 0 16 16">
                    <path d="M2.5 8a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1" />
                    <path
                        d="M5 1a2 2 0 0 0-2 2v2H2a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h1v1a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2v-1h1a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-1V3a2 2 0 0 0-2-2zM4 3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2H4zm1 5a2 2 0 0 0-2 2v1H2a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-1v-1a2 2 0 0 0-2-2zm7 2v3a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1" />
                </svg> Print Invoice</button>
        </div>

    </div>

</body>

</html>
