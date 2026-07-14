<!DOCTYPE html>
<html>

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Renuka Hydraulics</title>

    <link rel="icon" href="{{ url('assets/imgs/r-logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        /* ----------- GLOBAL ----------- */
        body {
            font-family: "Verdana", "Segoe UI", Arial, sans-serif;
            background: #fff;
            margin: 0;
            padding: 0px 20px;
        }

        .header {
            background: #0c2664;
            color: white;
            padding: 5px 0px;
            margin: 20px 0px;
            display: flex;
            justify-content: space-between;
        }

        .header strong {
            margin-left: 20px;
            margin-right: 20px;
            font-family: Verdana, Geneva, Tahoma, sans-serif
        }

        .layout {
            display: grid;
            grid-template-columns: 260px 1fr 150px;
            gap: 15px;
        }

        /* ----------- LEFT PANEL ----------- */
        .left {
            background: #d7ffd7;
            padding: 15px;
            border-radius: 6px;
            border: 1px solid #dcdcdc;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.06);
        }

        .field-row {
            margin-bottom: 12px;
        }

        .field-row label {
            font-size: 12px;
            font-weight: 600;
            color: #444;
        }

        .field-row input {
            width: 100%;
            margin-top: 3px;
            padding: 3px 8px;
            font-size: 13px;
            border: 1px solid #cfcfcf;
            border-radius: 4px;
        }

        /* ledger search dropdown */
        .search-box {
            border: 1px solid #ccc;
            background: white;
            margin-top: 5px;
            max-height: 160px;
            overflow-y: auto;
            border-radius: 4px;
            display: none;
        }

        .search-box .ledger-row {
            padding: 7px 10px;
            font-size: 13px;
            cursor: pointer;
        }

        .search-box .ledger-row:hover {
            background: #eef5ff;
        }

        /* Balance box */
        .combine {
            margin-top: 10px;
            display: flex;
            gap: 5px;
            align-items: center;
        }

        .subtext {
            font-size: 12px;
            color: #666;
        }

        .balance-value {
            font-weight: 700;
            font-size: 13px;
            color: #00763f;
            /* green tally style */
        }

        /* ----------- CENTER TABLE ----------- */
        .center {
            background: #d7ffd7;
            padding: 15px;
            border-radius: 6px;
            border: 1px solid #dcdcdc;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.06);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        table th {
            background: #f2f6ff;
            padding: 7px;
            font-size: 12px;
            font-weight: 600;
            border-bottom: 1px solid #ccc;
        }

        table td {
            padding: 6px;
        }

        .table-input {
            width: 100%;
            padding: 3px 7px;
            border: 1px solid #cfcfcf;
            border-radius: 4px;
            font-size: 13px;
        }

        .del-row {
            border: none;
            background: #e04646;
            color: white;
            border-radius: 4px;
            cursor: pointer;
        }

        /* Total Section */
        #grand_total {
            font-size: 20px;
            font-weight: 700;
        }

        /* ----------- RIGHT PANEL ----------- */
        .right {
            background: #d7ffd7;
            padding: 15px;
            border-radius: 6px;
            border: 1px solid #dcdcdc;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.06);
        }

        #btnSave {
            background: #0077cc;
            color: white;
            border: none;
            font-size: 15px;
            font-weight: 600;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.15s;
        }

        #btnSave:hover {
            background: #0062a5;
        }

        /* Footer shortcuts */
        .right div {
            color: #666;
            padding: 3px 0;
        }

        /* ---------- RESPONSIVE ---------- */
        @media (max-width: 900px) {
            .layout {
                grid-template-columns: 1fr;
            }
        }


        #ledgerSearchBox {
            position: absolute;
            background: #ffffff;
            border: 1px solid #c7c7c7;
            border-radius: 4px;
            max-height: 220px;
            overflow-y: auto;
            display: none;
            z-index: 3000;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        }

        .ledger-row {
            padding: 7px 10px;
            font-size: 12px;
            cursor: pointer;
            border-bottom: 1px solid #eee;
        }

        .ledger-row:last-child {
            border-bottom: none;
        }

        .ledger-row:hover {
            background: #eaf2ff;
        }

        .ledger-row.active {
            background: #0b69ff;
            color: #fff;
        }

        .search-box {
            font-size: 12px !important;
        }
    </style>
</head>

<body>

    <div class="header">
        <strong>PARTS SALES TRANSACTION</strong>
        <strong>RENUKA HYDRAULICS</strong>
    </div>

    <div class="layout">

        <div class="left">

            <div class="field-row">
                <label>No.</label>
                <input id="invoice_no" readonly style="background:#eee; font-weight: 600; font-size: 12px;">
            </div>

            <div class="field-row">
                <label>Reference No</label>
                <input id="reference_no" style="background:#eee;" readonly>
            </div>

            <div class="field-row" style="text-align:right">
                <label style="float:left">Date</label>
                <input type="date" id="sale_date" readonly style="background:#eee; width:140px">
            </div>

            <hr>

            <div class="field-row">
                <label>Party A/c Name</label>
                <input id="customer_name" readonly style="background:#eee; font-weight: 600; font-size: 12px;">
            </div>

            <div class="field-row">
                <label>WhatsApp No</label>
                <input id="customer_whatsapp" readonly style="background:#eee;font-weight: 600; font-size: 12px;">
            </div>

            <div class="field-row">
                <label>Sales ledger</label>
                <input value="Sale Account" readonly style="background:#eee; font-weight: 600; font-size: 12px;">
            </div>

            <div class="field-row">
                <label>Cash/Credit</label>
                <input id="cash_credit" readonly style="background:#eee; font-weight: 600; font-size: 12px;">
            </div>

            <br>

            <div class="row d-flex">
                <div class="combine">
                    <div class="subtext">Current balance:</div>
                    <div class="balance-value" id="customer_balance">0.00 Cr</div>
                </div>
            </div>

        </div>

        <div class="center">

            <table>
                <thead>
                    <tr>
                        <th style="width:40%">Name of the Item</th>
                        <th style="width:10%">Qty</th>
                        <th style="width:15%">Rate</th>
                        <th style="width:10%">Unit</th>
                        <th style="width:10%">Disc %</th>
                        <th style="width:25%">Amount</th>
                        <th style="width:5%"></th>
                    </tr>
                </thead>
                <tbody id="itemsBody"></tbody>
            </table>

            <div style="margin-top:10px; text-align:right">
                <label>Cash Discount:</label>
                <input class="table_input" type="number" id="cash_discount" readonly
                    style="width:70px; text-align:center; background: #eee;">
            </div>

            <div style="margin-top:10px;text-align:right; font-size: 14px;">
                Subtotal: <strong id="subtotal">0.00</strong><br>
                Cash Discount: <strong id="discount_total">0.00</strong><br><br>
                <h5>Total: ₹ <span id="grand_total">0.00</span></h5>
            </div>

        </div>

        <div class="right">
            <div id="pgUpBtn" style="margin-top:10px; font-size: 12px; cursor: pointer;">
                PG UP: Previous Invoice
            </div>

            <div id="pgDownBtn" style="margin-top:10px; font-size: 12px; cursor: pointer;">
                PG DOWN: Next Invoice
            </div>

            <div id="entryModeBtn" style="margin-top:10px; font-size: 12px; cursor: pointer; color: #0077cc; font-weight: 700;">
                F6: Entry Mode
            </div>

            <div id="editEntry" style="margin-top:10px; font-size: 12px; cursor: pointer;">
                <a id="editLink" href="#" style="pointer-events:none; color:#666; text-decoration: none;">
                    Ctrl + e: Edit Entry
                </a>
            </div>


            <div id="exitBtn" style="margin-top:10px; font-size: 12px; cursor: pointer;">
                F4: Exit
            </div>

             <div id="viewPartAvailable" onClick="openPartsPage()" style="margin-top:10px; font-size: 12px; cursor:pointer;">
                Alt + S: Parts Availability
            </div>

        </div>

    </div>


    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


    <script>
        document.addEventListener("DOMContentLoaded", function() {
            $.get("/sales/latest", function(lastInvoiceNo) {
                if (lastInvoiceNo) fetchInvoice(lastInvoiceNo);
            });
        });

        function fetchInvoice(invoiceNo) {

            $.get(`/sales/fetch/${invoiceNo}`, function(res) {

                let inv = res.invoice;

                $("#invoice_no").val(inv.invoice_no);
                $("#reference_no").val(inv.reference_no);
                $("#sale_date").val(inv.sale_date);
                $("#customer_name").val(inv.customer ? inv.customer.name : "");
                $("#customer_whatsapp").val(inv.customer ? inv.customer.mobile_no : "");
                $("#cash_credit").val(inv.cash_credit);
                $("#customer_balance").text(inv.customer ? inv.customer.balance : "0.00");

                let rows = "";
                inv.items.forEach(item => {
                    rows += `
                <tr>
                    <td><input class="table-input" value="${item.part_name}" readonly style="background:#eee;"></td>
                    <td><input class="table-input" value="${item.qty}" readonly style="background:#eee;"></td>
                    <td><input class="table-input" value="${item.rate}" readonly style="background:#eee;"></td> 
                    <td><input class="table-input" value="${item.type}" readonly style="background:#eee;"></td>
                    <td><input class="table-input" value="${item.discount_percent}" readonly style="background:#eee;"></td>
                    <td><input class="table-input" value="${item.line_total}" readonly style="background:#eee;"></td>
                    <td></td>
                </tr>
            `;
                });

                $("#itemsBody").html(rows);

                $("#subtotal").text(inv.subtotal);
                $("#discount_total").text(inv.cash_discount);
                $("#grand_total").text(inv.total);

                if (inv.id) {
                    $("#editLink")
                        .attr("href", `/sales/${inv.id}/edit`)
                        .css({
                            "pointer-events": "auto"
                        });
                }

                window.prevInvoice = res.prev;
                window.nextInvoice = res.next;
            });
        }


        // Navigate with PGUP / PGDOWN
        document.addEventListener("keydown", function(e) {

            if (e.key === "PageUp") {
                e.preventDefault();
                if (window.prevInvoice) {
                    fetchInvoice(window.prevInvoice);
                }
            }

            if (e.key === "PageDown") {
                e.preventDefault();
                if (window.nextInvoice) {
                    fetchInvoice(window.nextInvoice);
                }
            }

        });
    </script>

    <script>
        $(document).on("keydown", function(e) {

            if (e.key === "F4") {
                e.preventDefault();

                if ($("#ledgerSearchBox").is(":visible") || $("#partSearchBox").is(":visible")) {
                    $("#ledgerSearchBox").hide();
                    $("#partSearchBox").hide();
                    return;
                }

                window.location.href = "/sales";
            }

            // ALT + S → open parts in new tab
            if (e.altKey && e.key.toLowerCase() === "s") {
                e.preventDefault();
                window.open("/parts-available", "_blank");
            }

        });

        function openPartsPage() {
            window.open("/parts-available", "_blank");
        }

        $(document).on("keydown", function(e) {

            if (e.key === "F6") {
                e.preventDefault();

                if ($("#ledgerSearchBox").is(":visible") || $("#partSearchBox").is(":visible")) {
                    $("#ledgerSearchBox").hide();
                    $("#partSearchBox").hide();
                    return;
                }

                window.location.href = "/sales/create";
            }

        });
    </script>

    <script>
        // CLICK: Previous Invoice (PG UP)
        $(document).on("click", "#pgUpBtn", function() {
            if (window.prevInvoice) {
                fetchInvoice(window.prevInvoice);
            }
        });

        // CLICK: Next Invoice (PG DOWN)
        $(document).on("click", "#pgDownBtn", function() {
            if (window.nextInvoice) {
                fetchInvoice(window.nextInvoice);
            }
        });

        // CLICK: Entry Mode (same as F6)
        $(document).on("click", "#entryModeBtn", function() {
            window.location.href = "/sales";
        });

        // CLICK: Exit (same as F4)
        $(document).on("click", "#exitBtn", function() {
            window.location.href = "/sales";
        });
    </script>

    <script>
document.addEventListener("keydown", function (e) {

    // Ctrl + E → Edit current invoice
    if (e.ctrlKey && e.key.toLowerCase() === "e") {
        e.preventDefault();

        const editLink = document.getElementById("editLink");

        if (!editLink) return;

        const href = editLink.getAttribute("href");

        // safety: only redirect if invoice is loaded
        if (href && href !== "#") {
            window.location.href = href;
        }
    }

});
</script>

</body>

</html>
