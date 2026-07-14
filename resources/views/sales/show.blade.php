<!DOCTYPE html>
<html>

<head>
    <title>Invoice {{ $sale->invoice_no }} - Sales | Renuka Hydraulics</title>

    <link rel="icon" href="{{ url('assets/imgs/r-logo.png') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://fonts.cdnfonts.com/css/cs-gordon" rel="stylesheet">


    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 0;
            background: #fff;
        }

        /* A4 CONTAINER */
        .invoice-container {
            width: 200mm;
            min-height: 277mm;
            margin: 0 auto;
            padding: 0;
            background: #fff;
        }

        /* TABLE */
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
        }

        /* ALIGN */
        .right {
            text-align: right;
        }

        .center {
            text-align: center;
        }

        .left {
            text-align: left;
        }

        /* PRODUCT TABLE SPACING */
        .product-table td {
            padding: 3px 6px;
        }

        /* BUTTON HIDE IN PRINT */
        button {
            margin-top: 15px;
        }


        /* =========================
   A4 PRINT FIX
========================= */

        @media print {

            button {
                display: none;
            }

            html,
            body {
                width: 210mm;
                height: 297mm;
                margin: 0;
                padding: 0;
            }

            @page {
                size: A4;
                margin: 8mm;
            }

            .invoice-container {
                width: 190mm;
                margin: 0 auto;
                padding: 0;
            }

        }

        .product-table {
            font-size: 12px;
        }

        .product-table tr td {
            border-top: none;
            border-bottom: none;
            padding: 5px 3px 3px 3px;
        }

        .pr-5 {
            padding-right: 5px !important;
        }

        .pl-5 {
            padding-left: 5px !important;
        }
    </style>

</head>

<body>

    <div class="a4-invoice">
        <div class="invoice-container">


            <h4 class="center subtitle py-3">Tax Invoice</h4>
            <!-- ================= INVOICE HEADER BLOCK ================= -->
            <table class="bordered invoice-header" style="border-bottom: none;">
                <tr>
                    <!-- LEFT SIDE -->
                    <td
                        style="width:60%; vertical-align:top; padding:6px; border-right: none !important; border-bottom: none;">

                        <!-- Fixed Company Info -->
                        <div style="font-weight:bold;">
                            SHREE RENUKA HYDRAULICS AND AUTO PARTS
                        </div>
                        <div style="font-size:11px;">
                            <small>NAVGAN PLAZA, FLAT NO. 3, JALNA ROAD, BEED-431122</small>
                        </div>
                        <div style="font-size:11px;">
                            <small>
                                GSTIN/UIN : 27BCQPM8137D1ZA
                                State Name : Maharashtra, Code: 27
                            </small>

                        </div>

                        <div style="font-size:11px;"><small>
                                Contact person : MAHADEV DAIWAN MUNDE
                                <br>
                                Contact : 9049669444, 9970302555</small>
                        </div>

                        <hr style="margin:6px 0">

                        <!-- C

                        <hr style="margin:6px 0">

                        <!-- Customer Address -->
                        <div style="min-height:60px;">
                            <span>Buyer (Bill to)</span><br>
                            <span style="font-weight:bold;">{{ $sale->customer->name ?? '' }}</span><br>
                            <small>
                            {{$sale->customer->address ?? ''}}<br>
                            Contact: {{$sale->customer->mobile_no ?? ''}}
                            </small>
                        </div>

                    </td>

                    <!-- RIGHT SIDE -->
                    <td class="invoice-right" style="width:40%; padding:0; border: none">

                        <table class="bordered invoice-right-table" style="width:100%; border:none !important;">
                            <tr>
                                <td><strong>Invoice No.</strong></td>
                                <td><strong>{{ $sale->invoice_no }}</strong></td>
                            </tr>
                            <tr>
                                <td><strong>Dated</strong></td>
                                <td><strong>{{ $sale->sale_date }}</strong></td>
                            </tr>
                            <tr>
                                <td><strong>Delivery Note</strong></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td><strong>Mode / Terms of Payment</strong></td>
                                <td>{{ $sale->cash_credit }}</td>
                            </tr>
                            <tr>
                                <td style="border-bottom: none;"><strong>Reference No</strong></td>
                                <td style="border-bottom: none;">{{ $sale->reference_no ?? '' }}</td>
                            </tr>

                            <tr>
                                <td style="border-bottom: none; border-right: none; padding-bottom: 35px;"><strong>Terms
                                        of Delivery</strong></td>
                                <td style="border-bottom: none; border-left: none;"></td>
                            </tr>

                        </table>

                    </td>
                </tr>
            </table>

            <!-- ================ PRODUCT TABLE ================= -->

            <table class="bordered product-table">

                <thead>

                    <tr>

                        <th class="center" width="3%" style="border-bottom: 1px solid black;">Sr</th>

                        <th class="center" width="35%">Description of Goods</th>

                        <th class="center" width="10%">HSN/SAC</th>

                        <th class="center">GST<br> Rate</th>

                        <th class="center" width="10%">Quantity</th>

                        <th class="center" width="10%">Rate Incl Tax</th>

                        <th class="center" width="10%">Rate</th>

                        <th class="center" width="5%">per</th>

                        <th class="center" width="6%">Disc.%</th>

                        <th class="center" width="15%">Amount</th>

                    </tr>

                </thead>

                <tbody>

                    @php
                        $i = 1;
                        $totalQty = 0;
                        $totalAmount = 0;
                        $maxRows = 10;
                    @endphp

                    @foreach ($sale->items as $it)
                        @php
                        
                        $unitMap = [1 => 'PCS', 2 => 'MTR', 3 => 'LTR'];
                        $unit = $unitMap[(int)($it->part->type ?? 0)] ?? '';

                            $gst = $it->part->gst_details ?? null;

                            if ($gst !== null) {
                                $gst = floatval(str_replace('%', '', $gst));

                                if ($gst <= 1) {
                                    $gst = $gst * 100;
                                }

                                $gst = number_format($gst, 0) . '%';
                            }

                            $qty = $it->qty ?: 1;

                            $cgstPerUnit = ($it->cgst_val ?? 0) / $qty;
                            $sgstPerUnit = ($it->sgst_val ?? 0) / $qty;

                            if (!$cgstPerUnit && !$sgstPerUnit && $sale->apply_gst) {
                                $cgstPerUnit = $sale->cgst / max($totalQty, 1);
                                $sgstPerUnit = $sale->sgst / max($totalQty, 1);
                            }

                            $rateInclTax = $it->rate + $cgstPerUnit + $sgstPerUnit;

                            $totalQty += $it->qty;

                            $gst = $it->part->gst_details ?? null;

                            $gstPercent = 0;

                            if ($gst !== null) {
                                $rawGst = floatval(str_replace('%', '', $gst));

                                if ($rawGst <= 1) {
                                    $rawGst = $rawGst * 100;
                                }

                                $gstPercent = $rawGst;

                                $gst = number_format($gstPercent, 0) . '%';
                            }

                            $qty = $it->qty ?: 1;

                            // RATE INCL TAX (PER UNIT)
                            // RATE INCL TAX (PER UNIT) — always show with GST added
                            if ($gstPercent > 0) {
                                $rateInclTax = $it->rate + ($it->rate * $gstPercent) / 100;
                            } else {
                                $rateInclTax = $it->rate;
                            }

                            // âœ… AMOUNT
                            if ($sale->apply_gst) {
                                // DISPLAY AMOUNT (WITH DISCOUNT)
                                $rowAmount =
                                    $qty * $rateInclTax - ($qty * $rateInclTax * ($it->discount_percent ?? 0)) / 100;

                                // TOTAL AMOUNT (WITHOUT DISCOUNT)
                                $totalAmount += $qty * $rateInclTax;
                            } else {
                                // DISPLAY AMOUNT
                                $rowAmount = $it->line_total;

                                // TOTAL OF NORMAL RATES
                                $totalAmount += $qty * $it->rate;
                            }
                        @endphp

                        <tr>
                            <td class="center">{{ $i }}</td>
                            <td class="left pl-5"><strong>{{ strtoupper($it->part_name) }}</strong></td>
                            <td class="left pl-5">{{ $it->hs_code }}</td>
                            <td class="right pl-5">{{ $gst }}</td>
                            <td class="right pl-5"><strong>{{ $it->qty }} {{ $unit }}</strong></td>
                            <td class="right pr-5">
                                {{ number_format($rateInclTax, 2) }}
                            </td>
                            <td class="right pr-5">{{ number_format($it->rate, 2) }}</td>
                            <td class="right">{{ $unit }}</td>
                            <td class="right pr-5">
                                {{ $it->discount_percent > 0 ? intval($it->discount_percent) . '%' : '' }}
                            </td>
                            <td class="right pr-5"><strong>
                                    @if ($sale->apply_gst)
                                        {{ number_format($it->qty * $rateInclTax - ($it->qty * $rateInclTax * ($it->discount_percent ?? 0)) / 100, 2) }}
                                    @else
                                        {{ number_format($it->line_total, 2) }}
                                    @endif
                                </strong></td>

                        </tr>

                        @php $i++; @endphp
                    @endforeach

                    {{-- AUTO EMPTY ROWS --}}
                    @for ($j = $i; $j <= $maxRows; $j++)
                        <tr>
                            <td class="center">&nbsp;</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                    @endfor
                </tbody>

                <tbody>

                    <!-- EMPTY ROWS (optional, for spacing like Tally) -->
                    <tr>
                        <td>&nbsp;</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td style="border-bottom: 1px solid #000 !important;"></td>
                    </tr>

                    <!-- CGST ROW -->
                    <tr>
                        <td>&nbsp;</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td class="right pr-5"><strong>{{ number_format($totalAmount, 2) }}</strong></td>
                    </tr>
                    <tr>

                        <td></td>



                        <td class="right pr-5"><strong><i>CGST</i></strong></td>

                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>

                        <td class="right pr-5"><strong>{{ number_format($sale->cgst, 2) }}</strong></td>

                    </tr>

                    <!-- SGST ROW -->
                    <tr>

                        <td></td>

                        <td class="right pr-5"><strong><i>SGST</i></strong></td>

                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>

                        <td class="right pr-5"><strong>{{ number_format($sale->sgst, 2) }}</strong></td>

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

                        <td></td>

                        <td class="right pr-5"><strong><i>DISCOUNT</i></strong></td>

                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>

                        <td class="right pr-5"><strong>{{ number_format($totalDiscount, 2) }}</strong></td>

                    </tr>

                    <!-- CASH DISCOUNT -->
                    <tr>

                        <td></td>

                        <td class="right pr-5"><strong><i>CASH DISCOUNT</i></strong></td>

                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>

                        <td class="right pr-5"><strong>{{ number_format($sale->cash_discount, 2) }}</strong></td>

                    </tr>

                    @php

                        $finalWithoutRound =
                            $totalAmount + $sale->cgst + $sale->sgst - $totalDiscount - $sale->cash_discount;

                        $roundedTotal = round($finalWithoutRound);

                        $roundOff = $roundedTotal - $finalWithoutRound;

                    @endphp
                    <!-- ROUND OFF ROW -->
                    <tr>

                        <td></td>

                        <td class="right pr-5"><strong><i>ROUND OFF</i></strong></td>

                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>

                        <td class="right pr-5"><strong>{{ number_format($roundOff, 2) }}</strong></td>

                    </tr>

                    <tr>
                        <td>&nbsp;</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>

                    <tr>
                        <td>&nbsp;</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>

                    <tr>
                        <td>&nbsp;</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>

                    <!-- TOTAL ROW -->
                    <tr>

                        <td colspan="2" class="center" style="border: 1px solid #000;"><strong>Total</strong></td>

                        <td style="border: 1px solid #000;"></td>
                        <td style="border: 1px solid #000;"></td>

                        <td class="center" style="border: 1px solid #000;"><strong>{{ $totalQty }} NOS</strong>
                        </td>

                        <td style="border: 1px solid #000;"></td>
                        <td style="border: 1px solid #000;"></td>
                        <td style="border: 1px solid #000;"></td>
                        <td style="border: 1px solid #000;"></td>

                        <td class="right pr-5" style="border: 1px solid #000;">
                            <strong>&#8377; {{ number_format($sale->rounded_total, 2) }}</strong>
                        </td>

                    </tr>

                </tbody>
            </table>

            <table class="bordered">

                <tbody>
                    <!-- =========== AMOUNT IN WORDS =========== -->
                    <tr>
                        <td style="border-top: none; border-bottom: none;"><strong>Amount Chargeable (in
                                words):</strong><br>
                            <span style="font-size: 14px; font-weight: 600; font-style:italic;">INR
                                {{ $sale->amount_words }}</span>
                        </td>
                    </tr>
                </tbody>

                <table>

                    <!-- =========== TAX BREAKUP TABLE (BOTTOM) =========== -->
                    {{-- <table class="bordered">

                        <thead>

                            <tr>
                                <th rowspan="2" style="width:18%">HSN/SAC</th>
                                <th rowspan="2" style="width:20%">Taxable Value</th>

                                <th colspan="2" style="width:20%">CGST</th>
                                <th colspan="2" style="width:20%">SGST</th>

                                <th rowspan="2" style="width:22%">Total Tax</th>
                            </tr>

                            <tr>
                                <th>Rate</th>
                                <th>Amount</th>

                                <th>Rate</th>
                                <th>Amount</th>
                            </tr>

                        </thead>

                        <tbody>

                            @php
                                $totalTaxable = 0;
                                $totalCgst = 0;
                                $totalSgst = 0;
                                $hasGst = false;
                            @endphp

                            @foreach ($sale->items as $it)
                                @php
                                    $totalTaxable += $it->line_total;
                                    $totalCgst += $it->cgst_val;
                                    $totalSgst += $it->sgst_val;

                                    if ($it->cgst_val > 0 || $it->sgst_val > 0) {
                                        $hasGst = true;
                                    }

                                    /* GST % calculation */
                                    $cgstPercent = '';
                                    $sgstPercent = '';

                                    if ($it->cgst_val > 0 || $it->sgst_val > 0) {
                                        $rawGst = $it->part->gst_details ?? 0;

                                        $gstPercent = floatval(str_replace('%', '', $rawGst));

                                        if ($gstPercent <= 1) {
                                            $gstPercent = $gstPercent * 100;
                                        }

                                        $cgstPercent = number_format($gstPercent / 2, 0) . '%';
                                        $sgstPercent = number_format($gstPercent / 2, 0) . '%';
                                    }
                                @endphp

                                @if ($it->cgst_val > 0 || $it->sgst_val > 0)
                                    <tr>
                                        <td>{{ $it->hs_code }}</td>

                                        <td class="right">{{ number_format($it->line_total, 2) }}</td>

                                        <td class="right">{{ $cgstPercent }}</td>
                                        <td class="right">{{ number_format($it->cgst_val, 2) }}</td>

                                        <td class="right">{{ $sgstPercent }}</td>
                                        <td class="right">{{ number_format($it->sgst_val, 2) }}</td>

                                        <td class="right">
                                            {{ number_format($it->cgst_val + $it->sgst_val, 2) }}
                                        </td>
                                    </tr>
                                @endif
                            @endforeach


                            @if (!$hasGst)
                                <tr>

                                    <td></td>

                                    <td class="right">0.00</td>

                                    <td class="right">0%</td>
                                    <td class="right">0.00</td>

                                    <td class="right">0%</td>
                                    <td class="right">0.00</td>

                                    <td class="right">0.00</td>

                                </tr>
                            @endif

                        </tbody>

                        <tfoot>

                            <tr>

                                <th>Total</th>

                                <th class="right">{{ number_format($hasGst ? $totalTaxable : 0, 2) }}</th>

                                <th></th>
                                <th class="right">{{ number_format($hasGst ? $totalCgst : 0, 2) }}</th>

                                <th></th>
                                <th class="right">{{ number_format($hasGst ? $totalSgst : 0, 2) }}</th>

                                <th class="right">
                                    {{ number_format($hasGst ? $totalCgst + $totalSgst : 0, 2) }}
                                </th>

                            </tr>

                        </tfoot>

                    </table> --}}

                    {{-- <table class="bordered" style="border-bottom: none; border-top: none;">
                        <tbody>
                            @if ($hasGst)
                                <tr>

                                    <td style="border-bottom: none; border-top: none; padding-bottom: 35px;">
                                        <strong>Amount Chargeable (in words):</strong><br>
                                        <span style="font-size: 14px; font-weight: 600; font-style:italic;">
                                            INR {{ convertNumberToWords($totalTaxable) }}
                                        </span>

                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table> --}}

                    <table class="no-border" style="width:100%;">
                        <tr>
                            <!-- Declaration Box -->
                            <td
                                style="width:60%; vertical-align:top; border-left:1px solid #000;border-right:1px solid #000;border-bottom:1px solid #000; padding: 25px 8px 8px 8px; font-size:11px;">
                                <strong>Declaration</strong><br>
                                We declare that this invoice shows the actual price of the goods described and that all
                                particulars are true and correct.
                            </td>

                            <!-- Authorised Signatory Box -->
                            <td
                                style="width:40%; vertical-align:top; border:1px solid #000; padding:8px; text-align:center; font-size:11px;">
                                <div style="height:50px;"></div> <!-- space for signature -->
                                <strong>Authorised Signatory</strong>
                            </td>
                        </tr>
                    </table>

                    <div class="center footer">
                        SUBJECT TO BEED JURISDICTION<br>
                        THANK YOU... VISIT AGAIN...
                    </div>

                    <div class="center">

                        <button onclick="window.print()">Print A4</button>

                        <a href="{{ url('invoice/' . $sale->id . '/thermal') }}" target="_blank">
                            <button> Print Thermal</button>
                        </a>

                    </div>


        </div>
    </div>

    <script>
        // restore view after print
        window.onafterprint = function() {
            document.body.style.width = "auto";

            document.querySelector('.a4-invoice').style.display = 'block';
            document.querySelector('.thermal-invoice').style.display = 'none';
        };
    </script>

    <script>
        window.onload = function() {
            const params = new URLSearchParams(window.location.search);
            const type = params.get("print");

            if (type === "thermal")
                printThermal();

            if (type === "a4")
                printA4();
        }
    </script>

</body>

</html>
