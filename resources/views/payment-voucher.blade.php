<!DOCTYPE html>
<html>

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Payment Voucher | Renuka Hydraulics</title>


    <link rel="stylesheet" href="{{ asset('assets/css/login-css/custom.css') }}">
    <link rel="icon" href="{{ url('assets/imgs/r-logo.png') }}">

    <link rel="icon" href="{{ url('assets/imgs/r-logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        /* ----------- GLOBAL ----------- */
        body {
            font-family: "Verdana", "Segoe UI", Arial, sans-serif;
            /* background: #f5f5f5; */
            background: #bcd9ff59;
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
            background: #fff;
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

        .center {
            position: relative;
        }

        #ledgerSearchBox {
            background: #ddd;
            border: 1px solid #c7c7c7;
            border-radius: 4px;
            min-height: 475px;
            max-height: 520px;
            overflow-y: auto;
            display: none;
            z-index: 3000;
            margin-right: 50px;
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
            background: #133e83 !important;
            color: #fff;
        }

        .ledger-row.active {
            background: #133e83;
            color: #fff;
        }

        .search-box {
            font-size: 12px !important;
        }

        input[type=number].no-spinner::-webkit-inner-spin-button,
        input[type=number].no-spinner::-webkit-outer-spin-button {
            -webkit-appearance: none !important;
            margin: 0;
        }

        .layout {
            display: flex;
            /* grid-template-columns: 260px 1fr 150px; */
            gap: 15px;
        }

        .center {
            background: #fff;
            padding: 15px;
            border-radius: 6px;
            border: 1px solid #dcdcdc;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.06);
            max-width: 80%;
            min-width: 80%;
        }

        .right {
            background: #fff;
            padding: 15px;
            border-radius: 6px;
            border: 1px solid #dcdcdc;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.06);
            max-width: 20%;
            min-width: 20%;
        }
    </style>
</head>

<body>
    <style>
        label {
            line-height: 1.5em !important;
        }

        .hidden-model {
            display: none !important;
        }
    </style>

    <div class="header">
        <strong>PAYMENT VOUCHER</strong>
        <strong>RENUKA HYDRAULICS</strong>
    </div>
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">

        <!-- Add New Part Form -->
        <section class="content">
            <div class="container-fluid layout">
                <div class="card-body center">


                    <div id="ledgerSearchBox" class="search-box ledger-box"></div>

                    @if ($errors->any())
                        <div id="errorAlert" class="alert alert-danger fade show" role="alert">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>

                        </div>

                        <script>
                            setTimeout(function() {
                                let alertBox = document.getElementById('errorAlert');
                                if (alertBox) {
                                    alertBox.classList.remove('show');
                                    alertBox.classList.add('fade');
                                    setTimeout(() => alertBox.remove(), 500);
                                }
                            }, 3000);
                        </script>
                    @endif

                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <form action="{{ route('payment.voucher.store') }}" method="POST" class="card p-4 mb-4">
                        @csrf
                        <div class="row mb-3">
                            @if (auth()->user()->user_role === 'admin')
                                <div class="col-md-2 field-row">
                                    <label class="form-label">Store</label>
                                    <select id="store_selector" class="form-control keynav"
                                        style="font-weight:600;font-size:12px;">
                                        <option value="">-- Select Store --</option>
                                        @foreach ($stores as $store)
                                            <option value="{{ $store->id }}"
                                                {{ session('store_id') == $store->id ? 'selected' : '' }}>
                                                {{ $store->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif

                            <div class="col-md-4 field-row ">
                                <label class="form-label">Party</label>

                                <input id="supplier_name" placeholder="Enter Party Name" class="ledger_input"
                                    data-ledger-id="">
                                <input type="hidden" name="ledger_id" id="ledger_id">

                            </div>

                            <div class="col-md-3 field-row">
                                <label class="form-label">Date</label>
                                <input type="date" id="date" name="date" class="keynav"
                                    value="{{ now()->toDateString() }}" style="font-weight: 600; font-size: 12px;">
                            </div>
                            
                            <div class="col-md-3 field-row">
                                <label class="form-label">Voucher #</label>
                                <input type="text" class="ledger_input" value="{{ $nextVoucherNo }}"
                                    style="background:#eee; font-weight: 600; font-size: 12px;" readonly>
                            </div>
                            
                            <div class="col-md-3 field-row position-relative">
                                <label class="form-label">Cash / Bank</label>
                                <input type="text" id="cashbank_input" class="form-control keynav dropdown_input"
                                    placeholder="Select Cash / Bank">

                                <input type="hidden" name="cash_bank" id="cashbank_value">

                                <div id="cashbankBox" class="dropdown-box"></div>
                            </div>

                            <div class="col-md-3 field-row position-relative">
                                <label class="form-label">Type</label>
                                <input type="text" id="type_input" class="form-control keynav dropdown_input"
                                    placeholder="Select Type">

                                <input type="hidden" name="entry_type" id="type_value">

                                <div id="typeBox" class="dropdown-box"></div>
                            </div>

                            <style>
                                .dropdown-box {
                                    position: absolute;
                                    top: 100%;
                                    left: 0;
                                    width: 100%;
                                    background: #2A3439;
                                    color: #fff;
                                    border: 1px solid #555;
                                    z-index: 3000;
                                    display: none;
                                    max-height: 160px;
                                    overflow-y: auto;
                                }

                                .dropdown-row {
                                    padding: 6px 10px;
                                    cursor: pointer;
                                    font-size: 12px;
                                }

                                .dropdown-row:hover,
                                .dropdown-row.active {
                                    background: #3d4b52;
                                }
                            </style>
                            <div class="col-md-3 field-row">
                                <label class="form-label">Paid Amount</label>
                                <input type="number" name="amount" id="amount" class="form-control keynav" placeholder="Enter Amount"
                                    step="0.01" required>
                            </div>
                            <div class="col-md-3 field-row">
                                <label class="form-label">Narration</label>
                                <input type="text" name="narration" id="narration" class="form-control keynav" placeholder="Type here..."
                                    >
                            </div>
                        </div>

                        <div class="col-md-12">
                            <button type="submit" class="btn btn-success form-button keynav"
                                style="font-weight: 500; font-size: 14px;">Add Entry</button>
                        </div>
                    </form>

                    <div class="card p-3">
                        <h5>Recent Payment History</h5>
                        <div class="table-responsive rounded" style="max-height: 700px">

                            <table class="table table-bordered table-striped">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Voucher #</th>
                                        <th>Date</th>
                                        <th>Party</th>
                                        <th>Debit</th>
                                        <th>Credit</th>
                                        <th>Cash/Bank</th>
                                        <th>Balance</th>
                                        <th>Narration</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($entries as $entry)
                                        <tr>
                                            <td>{{ $entry->voucher_no }}</td>
                                            <td>{{ \Carbon\Carbon::parse($entry->date)->format('d-m-Y') }}</td>
                                            <td>{{ $entry->ledger->name ?? '-' }}</td>

                                            {{-- Debit --}}
                                            <td class="text-end text-danger">
                                                {{ $entry->debit > 0 ? number_format($entry->debit, 2) : '-' }}
                                            </td>

                                            {{-- Credit --}}
                                            <td class="text-end text-success">
                                                {{ $entry->credit > 0 ? number_format($entry->credit, 2) : '-' }}
                                            </td>

                                            <td>{{ $entry->particular }}</td>
                                            <td class="text-end">{{ number_format($entry->balance, 2) }}</td>
                                            <td>{{ $entry->narration }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>

                            </table>
                        </div>
                    </div>

                </div>

                <div class="right">

                    <h5 style="color: #0c2664; font-family:'Verdana'">Quick Navigate</h5>
                    <hr>

                    <div id="exitBtn" style="margin-top:10px; font-size: 12px; cursor:pointer;">
                        F4: Exit
                    </div>

                    <div id="viewSale" style="margin-top:10px; font-size: 12px; cursor:pointer;">
                        F8: Sale
                    </div>

                    <div id="viewPurchase" style="margin-top:10px; font-size: 12px; cursor:pointer;">
                        F9: Purchase
                    </div>
                    
                    <div id="viewPayment" style="margin-top:10px; font-size: 12px; cursor:pointer; color: #0077cc; font-weight: 700;">
                        F10: Payment
                    </div>
        
                    <div id="viewStock" style="margin-top:10px; font-size: 12px; cursor:pointer;">
                        F11: Stock Transfer
                    </div>

                     <div id="viewPartAvailable" onClick="openPartsPage()" style="margin-top:10px; font-size: 12px; cursor:pointer;">
                Alt + S: Parts Availability
            </div>

                </div>
            </div>
        </section>


        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

        <script>
            document.addEventListener("keydown", function(e) {
                
                // ALT + S → open parts in new tab
            if (e.altKey && e.key.toLowerCase() === "s") {
                e.preventDefault();
                window.open("/parts-available", "_blank");
            }


                // F8 â†’ Sale
                if (e.key === "F8") {
                    e.preventDefault();
                    window.location.href = "/sales/create";
                }

                // F9 â†’ Purchase
                if (e.key === "F9") {
                    e.preventDefault();
                    window.location.href = "/purchases/create";
                }

                // F10 â†’ Payment
                if (e.key === "F10") {
                    e.preventDefault();
                    window.location.href = "/payment-voucher";
                }
                
                 // F10 → Payment
                    if (e.key === "F10") {
                        e.preventDefault();
                        window.location.href = "/payment-voucher";
                    }
        
                    // F11 → Stock
                    if (e.key === "F11") {
                        e.preventDefault();
                        window.location.href = "/stock-transfer";
                    }
                });
                function openPartsPage() {
            window.open("/parts-available", "_blank");
        }
        </script>

        <script>
            $(document).ready(function() {
                $("#date").focus();
            });

            // Handle Enter key navigation
            $(document).on(
                "keydown",
                ".keynav, #date, #supplier_name, #cashbank_input, #type_input, #amount, #narration",
                function(e) {
                    // ðŸ”¥ DROPDOWN CONTROL (MUST BE FIRST)
                    if ((this.id === "cashbank_input" || this.id === "type_input") &&
                        e.key === "Enter") {

                        // If dropdown is OPEN â†’ select
                        if (ddTarget && ddTarget.box && ddTarget.box.is(":visible")) {
                            e.preventDefault();
                            selectDD();
                            return;
                        }

                        // If dropdown is CLOSED â†’ open it
                        e.preventDefault();

                        if (this.id === "cashbank_input") {
                            openDropdown($("#cashbank_input"), $("#cashbankBox"), cashBankOptions);
                        } else {
                            openDropdown($("#type_input"), $("#typeBox"), typeOptions);
                        }
                        return;
                    }



                    const input = $(this);
                    const col = input.data("col");
                    const isGrid = col !== undefined;
                    const tr = input.closest("tr");
                    const rows = $("#itemsBody .item-row");
                    const rowIndex = rows.index(tr);
                    const totalCols = 5;

                    if (e.key === "Enter") {
                        e.preventDefault();

                        // If it's a select, open it and stop
                        if (input.is("select") && !input.data("opened")) {
                            input.focus().click(); // opens the dropdown
                            input.data("opened", true); // mark as opened
                            return;
                        }

                        // If not a select or select already opened, move to next field
                        if (!isGrid) {
                            const fields = formFields();
                            const idx = fields.index(this);

                            if (idx < fields.length - 1) {
                                fields.eq(idx + 1).focus();
                            } else {
                                $("#itemsBody .item-row:first [data-col='0']").focus();
                            }
                        } else {
                            if (col < totalCols - 1) {
                                tr.find(`[data-col="${col + 1}"]`).focus();
                            } else {
                                addRow();
                                $("#itemsBody .item-row:last [data-col='0']").focus();
                            }
                        }

                        // Reset opened state
                        if (input.is("select")) {
                            input.data("opened", false);
                        }
                    }
                });

            // When user changes a select value, move to next field automatically
            $(document).on("change", "select.keynav", function() {
                const fields = formFields();
                const idx = fields.index(this);

                if (idx < fields.length - 1) {
                    fields.eq(idx + 1).focus();
                } else {
                    $("#itemsBody .item-row:first [data-col='0']").focus();
                }
                $(this).data("opened", false); // reset opened flag
            });

            // Returns all main form fields in order
            function formFields() {
                return $("#date, #supplier_name, #cashbank_input, #type_input, #amount, #narration, .form-button");
            }
        </script>

        <script>
            $(document).on(
                "keydown",
                ".keynav, #date, #supplier_name, #cashbank_input, #type_input, #amount, #narration",
                function(e) {

                    // ðŸ”™ BACKSPACE = MOVE BACK
                    if (e.key === "Backspace") {

                        const input = $(this);

                        // if input has value â†’ normal backspace
                        if (input.val() && input.val().length > 0) {
                            return;
                        }

                        // otherwise move backward
                        e.preventDefault();

                        const fields = formFields();
                        const idx = fields.index(this);

                        if (idx > 0) {
                            fields.eq(idx - 1).focus();
                        }

                        // close dropdowns if open
                        $(".dropdown-box, #ledgerSearchBox").hide();
                        ddTarget = null;
                    }
                }
            );
        </script>


        <script>
            /* ---------- CONFIG ---------- */
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            let activeInput = null;
            let typeTimer;
            const TYPE_DELAY = 150;

            let searchResults = [];
            let searchIndex = -1;
            let typedBeforeNav = "";


            let ledSearch = [];
            let ledIndex = -1;
            let activeLedgerInput = null;

            $(document).on("input", ".ledger_input", function() {
                activeLedgerInput = $(this);
                let q = $(this).val().trim();

                if (q.length < 1) {
                    $("#ledgerSearchBox").hide();
                    return;
                }

                $.post("{{ route('purchases.ledger.search') }}", {
                    q: q
                }, function(res) {

                    ledSearch = res;
                    ledIndex = 0;

                    let html = `
                <div class="ledger-header" style="color: goldenrod; background: #2A3439; padding: 5px 0px;">
                    <strong style="padding: 5px 10px;">Ledger List</strong>
                </div>
                `;
                    res.forEach((l, i) => {
                        html += `
                <div class="ledger-row"
                     data-index="${i}"
                     data-id="${l.id}"
                     data-name="${l.name}"
                     data-whatsapp="${l.mobile_no ?? ''}"
                      data-balance="${l.balance ?? ''} cr">
                    ${l.name} â€” ${l.mobile_no ?? ''}
                </div>`;
                    });

                    const box = $("#ledgerSearchBox");

                    const BOX_WIDTH = 360;
                    const TOP_GAP = 8;

                    box.html(html).css({
                        position: "absolute",
                        top: "-5px",
                        right: "-50px",
                        width: "390px",
                        display: "block",
                        zIndex: 2000
                    });

                    highlightLedger();
                });
            });


            $(document).on("keydown", ".ledger_input", function(e) {

                const box = $("#ledgerSearchBox");
                if (!box.is(":visible")) return;

                if (e.key === "ArrowDown") {
                    e.preventDefault();
                    ledIndex = Math.min(ledSearch.length - 1, ledIndex + 1);
                    highlightLedger();
                }

                if (e.key === "ArrowUp") {
                    e.preventDefault();
                    ledIndex = Math.max(0, ledIndex - 1);
                    highlightLedger();
                }

                if (e.key === "Enter") {
                    e.preventDefault();
                    selectLedger();
                }

                if (e.key === "Escape") {
                    box.hide();
                }
            });


            function highlightLedger() {
                const rows = $("#ledgerSearchBox .ledger-row");

                if (rows.length === 0) return;

                if (ledIndex < 0) ledIndex = 0;
                if (ledIndex >= rows.length) ledIndex = rows.length - 1;

                rows.removeClass("active");

                let row = rows.eq(ledIndex);
                row.addClass("active");

                let box = $("#ledgerSearchBox");
                let pos = row.position();
                if (pos) {
                    box.scrollTop(pos.top + box.scrollTop() - 50);
                }
            }

            $(document).on("click", ".ledger-row", function() {
                ledIndex = $(this).data("index");
                selectLedger();
            });


            function selectLedger() {
                const row = $("#ledgerSearchBox .ledger-row").eq(ledIndex);

                $("#supplier_name").val(row.data("name"));
                $("#ledger_id").val(row.data("id"));

                $("#supplier_whatsapp").val(row.data("whatsapp"));
                $("#supplier_balance").text(row.data("balance"));

                $("#ledgerSearchBox").hide();

                $("#supplier_whatsapp").focus();
            }


            $(document).on('input', '.item_name', function() {
                activeInput = $(this);
                const q = activeInput.val().trim();

                clearTimeout(typeTimer);

                typeTimer = setTimeout(() => {

                    if (q.length < 1) {
                        hideSearch();
                        return;
                    }

                    typedBeforeNav = q;

                    $.post("{{ route('purchases.part.search') }}", {
                            q: q
                        })
                        .done(function(resp) {
                            searchResults = resp || [];
                            renderSearchBox(activeInput);
                        })
                        .fail(function() {
                            hideSearch();
                        });

                }, TYPE_DELAY);
            });

            const cashBankOptions = ["Cash", "Bank"];
            const typeOptions = ["Credit", "Debit"];

            let ddIndex = 0;
            let ddData = [];
            let ddTarget = null;

            function openDropdown(input, box, data) {
                ddTarget = {
                    input,
                    box
                };
                ddData = data;
                ddIndex = 0;

                let html = `
        <div class="ledger-header" style="color: goldenrod; padding:5px 10px;">
            Select Option
        </div>
    `;

                data.forEach((v, i) => {
                    html += `
            <div class="dropdown-row" data-index="${i}" data-value="${v}">
                ${v}
            </div>
        `;
                });

                box.html(html).show();
                highlightDD();
            }

            function highlightDD() {
                const rows = ddTarget.box.find(".dropdown-row");
                rows.removeClass("active");

                rows.eq(ddIndex).addClass("active");
            }

            function selectDD() {
                const row = ddTarget.box.find(".dropdown-row").eq(ddIndex);
                const value = row.data("value");

                ddTarget.input.val(value);

                if (ddTarget.input.attr("id") === "cashbank_input") {
                    $("#cashbank_value").val(value);
                    $("#type_input").focus();
                } else {
                    $("#type_value").val(value.toLowerCase());
                    $("#amount").focus();
                }

                $(".dropdown-box").hide();
                ddTarget = null;
            }



            $("#cashbank_input").on("focus click", function() {
                openDropdown(
                    $(this),
                    $("#cashbankBox"),
                    cashBankOptions
                );
            });

            $("#type_input").on("focus click", function() {
                openDropdown(
                    $(this),
                    $("#typeBox"),
                    typeOptions
                );
            });

            $(document).on("keydown", ".dropdown_input", function(e) {

                if (!ddTarget || !ddTarget.box.is(":visible")) return;

                if (e.key === "ArrowDown") {
                    e.preventDefault();
                    ddIndex = Math.min(ddData.length - 1, ddIndex + 1);
                    highlightDD();
                }

                if (e.key === "ArrowUp") {
                    e.preventDefault();
                    ddIndex = Math.max(0, ddIndex - 1);
                    highlightDD();
                }

                if (e.key === "Enter") {
                    e.preventDefault();
                    selectDD();
                }

                if (e.key === "Escape") {
                    ddTarget.box.hide();
                }
            });

            $(document).on("click", ".dropdown-row", function() {
                ddIndex = $(this).data("index");
                selectDD();
            });
        </script>

        <script>
            $(document).on("input", "#cashbank_input, #type_input", function() {
                let input = $(this);
                let val = input.val();

                if (this.id === "cashbank_input") {
                    ddData = cashBankOptions;
                    openDropdown(input, $("#cashbankBox"), cashBankOptions);
                } else {
                    ddData = typeOptions;
                    openDropdown(input, $("#typeBox"), typeOptions);
                }

                renderDropdown(val);
            });
        </script>


        <script>
            $(document).on("keydown", function(e) {
                if (e.key === "F4") {
                    e.preventDefault();

                    $(".dropdown-box, #ledgerSearchBox").hide();

                    ddTarget = null;
                    ddData = [];
                    ddIndex = 0;

                    window.location.href = "/payment-list";
                }
            });
        </script>

        <script>
            $(document).on("focus", "#type_input", function() {
                openDropdown(
                    $(this),
                    $("#typeBox"),
                    typeOptions
                );
            });
        </script>
        <script>
            $(document).on("keydown", "#type_input", function(e) {

                if ((e.key === "ArrowDown" || e.key === "ArrowUp") &&
                    (!ddTarget || !ddTarget.box.is(":visible"))) {

                    e.preventDefault();

                    openDropdown(
                        $(this),
                        $("#typeBox"),
                        typeOptions
                    );
                }
            });
        </script>

        <script>
            $(document).ready(function() {

                const isAdmin = "{{ auth()->user()->user_role }}" === "admin";
                const storeSelected = "{{ session('store_id') }}";

                if (!isAdmin) return;

                const $select = $('#store_selector');
                if (!$select.length) return;

                const options = $select.find('option');
                let idx = options.prop('selectedIndex') || 0;

                if (!storeSelected) {
                    setTimeout(() => $select.focus(), 100);
                }

                // Keyboard handling
                $select.on('keydown', function(e) {

                    if (['ArrowUp', 'ArrowDown', 'Tab'].includes(e.key)) {
                        e.preventDefault();
                        e.stopImmediatePropagation();
                    }

                    if (e.key === 'ArrowUp') {
                        idx = Math.max(1, idx - 1);
                        highlight();
                    }

                    if (e.key === 'ArrowDown') {
                        idx = Math.min(options.length - 1, idx + 1);
                        highlight();
                    }

                    if (e.key === 'Enter') {
                        e.preventDefault();
                        const storeId = options.eq(idx).val();
                        if (!storeId) return;

                        $.post("{{ route('admin.set.store') }}", {
                            store_id: storeId,
                            _token: "{{ csrf_token() }}"
                        }, () => location.reload());
                    }
                });

                function highlight() {
                    options.prop('selected', false);
                    options.eq(idx).prop('selected', true);
                }
            });
        </script>

        <script>
            $(document).ready(function() {

                const isAdmin = "{{ auth()->user()->user_role }}" === "admin";
                const storeSelected = "{{ session('store_id') }}";

                if (isAdmin && storeSelected) {
                    setTimeout(() => {
                        $('#store_selector').focus();
                    }, 150);
                }
            });
        </script>

        <script>
            $(document).ready(function() {

                const isAdmin = "{{ auth()->user()->user_role }}" === "admin";
                if (!isAdmin) return;

                const $select = $('#store_selector');
                if (!$select.length) return;

                $select.on('change', function() {
                    const storeId = $(this).val();
                    if (!storeId) return;

                    $.post("{{ route('admin.set.store') }}", {
                        store_id: storeId,
                        _token: "{{ csrf_token() }}"
                    }, function() {
                        location.reload();
                    });
                });

                $select.on('keydown', function(e) {

                    if (e.key === 'Enter') {
                        e.preventDefault();

                        const storeId = $(this).val();
                        if (!storeId) return;

                        $.post("{{ route('admin.set.store') }}", {
                            store_id: storeId,
                            _token: "{{ csrf_token() }}"
                        }, function() {
                            location.reload();
                        });
                    }
                });

            });
        </script>


</body>

</html>
