<!DOCTYPE html>
<html>

<head>

    <style>
        @page {
            size: 80mm auto;
            margin: 0;
        }

        body {
            width: 68mm;
            font-family: monospace;
            font-size: 12px;
            margin: 0;
            font-family: 'CS Gordon', sans-serif;
            color: #000 !important;
            margin-left: 10px;
            margin-right: 10px;

        }

        .center {
            text-align: center;
        }

        .right {
            text-align: right;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td,
        th {
            padding: 2px;
        }

        .thermal-table thead tr {
            border-bottom: 1px solid #333;
        }

        /* Row bottom lines */

        .thermal-table tbody tr:last-child {
            border-bottom: 1px solid #333;
        }

        .thermal-table tbody tr:first-child {
            border-bottom: 1px solid #333;
        }

        /* Vertical internal lines only */
        .thermal-table th:last-child,
        .thermal-table td:last-child {
            border-top: 1px solid #333;
        }
        
        .thermal-table th:not(:last-child),
        .thermal-table td:not(:last-child) {
            border-right: 1px solid #333;
            border-top: 1px solid #333;
        }

        /* Remove outer borders */
        .thermal-table {
            border-left: none;
            border-right: none;
        }

        /* Alignments */

        .thermal-table td:nth-child(2) {
            text-align: left;
        }

        .thermal-table th:nth-child(2) {
            text-align: center;
        }

        .thermal-table td:last-child {
            text-align: right;
        }

        .rw {
            padding-left: 5px;
        }

        .thermal-summary {
            width: 100%;
            border-collapse: collapse;
        }

        .thermal-summary td {
            padding: 2px 0;
            /* reduce row spacing */
        }

        .thermal-summary hr {
            margin: 3px 0;
            /* reduce space above & below hr */
            border: none;
            border-top: 1px solid #000;
        }

        .center {
            text-align: center;
            margin-top: 3px;
        }

        .right {
            text-align: right;
        }

        hr {
            margin: 3px 0;
            /* reduce space above & below hr */
            border: none;
            border-top: 1px solid #000;
        }
    </style>

</head>

<body>

    <div class="thermal-invoice">

        <div class="center details" style="font-weight:bold; padding-top: 50px;">
            SHREE RENUKA HYDRAULICS AND AUTO PARTS
        </div>

        <div class="center details" style="font-weight:bold;">
            NAVGAN PLAZA, PLAT NO.3, JALNA ROAD, BEED, 431122
        </div>

        <div class="center details" style="font-weight:bold;">
            MOB: 9049669444, 9822762555
        </div>

        <hr style="margin-top: 5px">

        <div class="center" style="font-weight:bold;">
            ESTIMATE
        </div>

        <hr style="margin-bottom: 2px">

        <div style="padding-bottom: 8px;">
            <strong>BILL : {{ $sale->invoice_no }}</strong>
            <span style="float:right;">
                <strong>{{ $sale->sale_date }}</strong>
            </span>
        </div>

        <div style="padding-bottom: 8px;">
            <strong>CUST : {{ $sale->customer->name ?? '' }}</strong>
        </div>

        <div style="padding-bottom: 5px;">
            <strong>PH. No. :</strong> {{ $sale->customer->mobile_no ?? '' }}
        </div>

        <div style="padding-bottom: 8px;">
            <strong>ADD :</strong> {{ $sale->customer->address ?? '' }}
        </div>

        <table class="thermal-table mt-2" style="padding-bottom: 5px;">
    <tr>
        <th class="rw" center style="padding-left: 5px; padding-right: 5px;">SR</th>
        <th class="rw" style="padding-left: 5px; padding-right: 5px;">PART NO <br> PRODUCT</th>
        <th class="rw" style="padding-left: 5px; padding-right: 5px;">QTY</th>
        <th class="rw" style="padding-left: 5px; padding-right: 5px;">RATE</th>
        <th class="rw right" style="padding-left: 5px; padding-right: 5px; border-top: 1px solid #333;">AMT</th>
    </tr>
    @php $i=1; @endphp
    @foreach ($sale->items as $it)
        <tr style="padding-bottom: 10px;">
            <td class="rw py-1" style="padding-left: 5px; padding-right: 5px; margin-bottom: 25px;">
                {{ $i++ }}</td>
            <td class="rw py-1" style="font-weight:bold; padding-left: 5px; padding-right: 5px; max-width: 140px; width: 140px; white-space: normal; word-wrap: break-word; word-break: break-word; overflow-wrap: break-word;">
                @if ($it->part_number)
                    <span style="display:block;">{{ $it->part_number }}</span>
                @endif
                <span style="display:block;">{{ $it->part_name }}</span>
            </td>
            <td class="rw py-1" style="font-weight:bold;padding-left: 5px; padding-right: 5px;">
                {{ number_format($it->qty, 0) }}</td>
            <td class="rw py-1" style="padding-left: 5px; padding-right: 5px;">{{ number_format($it->rate, 2) }}
            </td>
            <td class="rw right py-1" style="font-weight:bold; padding-left: 5px; padding-right: 5px;">
                {{ number_format($it->line_total, 2) }}</td>
        </tr>
    @endforeach
</table>


        <table class="thermal-summary mt-3">
            <tr>
                <td><strong>Amount</strong></td>
                <td class="right">
                    {{ number_format(
                        $sale->items->sum(function ($item) {
                            return $item->qty * $item->rate;
                        }),
                        2,
                    ) }}
                </td>
            </tr>


            @php
                $totalDiscount = 0;
            @endphp

            @foreach ($sale->items as $it)
                @php
                    $lineAmount = $it->qty * $it->rate;
                    $itemDiscount = ($lineAmount * $it->discount_percent) / 100;
                    $totalDiscount += $itemDiscount;
                @endphp
            @endforeach

            <tr>
                <td><strong>Discount</strong></td>
                <td class="right">{{ number_format($totalDiscount, 2) }}</td>
            </tr>

            <tr>
                <td><strong>CD Amount</strong></td>
                <td class="right">{{ number_format($sale->cash_discount, 2) }}</td>
            </tr>

            <tr>
                <td colspan="2">
                    <hr>
                </td>
            </tr>

            @php
                $billAmount = $sale->subtotal - $sale->cash_discount;
            @endphp

            <tr>
                <td><strong>BILL AMOUNT</strong></td>
                <td class="right">
                    <strong>{{ number_format($billAmount) }}</strong>
                </td>
            </tr>

            <tr>
                <td colspan="2">
                    <hr>
                </td>
            </tr>
        </table>

        <div class="center" style="font-weight:bold;">
            !! THANK YOU VISIT AGAIN !!
        </div>

    </div>

</body>

</html>
