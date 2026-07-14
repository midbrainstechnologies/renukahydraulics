<!DOCTYPE html>
<html>
<style>
    .dd-box {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: #fff;
        border: 1px solid #ccc;
        z-index: 5000;
        display: none;
        max-height: 180px;
        overflow-y: auto;
        font-size: 13px;
        margin: 0px 12px;
        border-radius: 5px;
    }

    .dd-box-inner {
        /* position: relative !important; */
        top: 60%;
        width: 93%;
        margin: 0px 10px !important;
    }

    .dd-item {
        padding: 6px 10px;
        cursor: pointer;
    }

    .dd-item.active,
    .dd-item:hover {
        background: #133e83;
        color: #fff;
    }

    /* ========== TALLY-STYLE GRID INPUTS ========== */

    .table-input {
        border: none !important;
        background: transparent;
        outline: none !important;
        box-shadow: none !important;
        border-radius: 0;
    }

    /* Remove border even on focus */
    .table-input:focus {
        outline: none !important;
        box-shadow: none !important;
        border: none !important;
    }

    /* 🔥 ACTIVE FIELD HIGHLIGHT (Tally style) */
    .table-input.keynav:focus {
        background: #e9f2ff;
        /* very light blue */
        border-left: 3px solid #133e83 !important;
        /* Tally accent bar */
    }
</style>

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>New Purchase | Renuka Hydraulics</title>

    <link rel="icon" href="{{ url('assets/imgs/r-logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        /* ----------- GLOBAL ----------- */
        body {
            font-family: "Verdana", "Segoe UI", Arial, sans-serif;
            /* background: #f5f5f5; */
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
            gap: 5px;
        }

        /* ----------- LEFT PANEL ----------- */
        .left {
            background: #ffb9b9;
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
            background: #ffb9b9;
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
            padding: 2px;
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
            background: #ffb9b9;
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
    </style>
</head>

<body>

    <script>
        window.IS_PURCHASE_EDIT = {{ isset($editMode) && $editMode ? 'true' : 'false' }};
        window.EDIT_PURCHASE_DATA = @json($purchase ?? null);
    </script>


    <div class="header">
        <strong>PARTS PURCHASE TRANSACTION</strong>
        <strong>RENUKA HYDRAULICS</strong>
    </div>

    <div class="layout" style="height: 80vh;">
        <div class="left">

            @if (auth()->user()->user_role === 'admin')
                <div class="field-row position-relative">
                    <label>Select Store</label>

                    <input type="text" id="store_selector_input" class="table-input keynav" autocomplete="off"
                        readonly value="{{ session('store_name') ?? '' }}" style="font-weight:600;font-size:12px;">

                    <div id="storeBox" class="dd-box"></div>

                    <input type="hidden" id="store_selector" value="{{ session('store_id') }}">
                </div>
                <hr>
            @endif

            <div class="field-row">
                <label>No.</label>
                <input id="invoice_no" class="table-input" readonly style=" font-weight: 600; font-size: 12px;">
            </div>

            <div class="field-row">
                <label>Reference No</label>
                <input class="table-input keynav" id="reference_no">
            </div>

            <div class="field-row" style="text-align:right">
                <label style="float:left">Date</label>
                <input type="text" id="purchase_date" value="{{ date('Y-m-d') }}" style="width:140px">
            </div>

            <hr>

            <div class="field-row">
                <label>Party A/c Name</label>
                <input id="supplier_name" class="ledger_input table-input" data-ledger-id="">
            </div>

            <div class="field-row">
                <label>WhatsApp No</label>
                <input id="supplier_whatsapp" class="keynav table-input">

            </div>

            <div class="field-row">
                <label>Purchase Ledger</label>
                <input value="Purchase Account" readonly style="background:#eee; font-weight: 600; font-size: 12px;">
            </div>

            <div class="field-row position-relative">
                <label>Cash/Credit</label>

                <input type="text" id="cash_credit_input" class="table-input keynav" autocomplete="off" readonly
                    value="Cash">

                <div id="cashCreditBox" class="dd-box"></div>

                <input type="hidden" name="cash_credit" id="cash_credit" value="cash">
            </div>

            <br>

            <div class="row d-flex">
                <div class="combine">
                    <div class="subtext">Current balance:</div>
                    <div class="balance-value" id="supplier_balance">0.00 Cr</div>
                </div>
            </div>

        </div>

        <div class="center">

            {{-- part & ledger suggestion list --}}
            <div id="ledgerSearchBox" class="search-box ledger-box"></div>
            <div class="search-box ledger-box" id="partSearchBox"></div>

            <div class="table-scroll" style="min-height: 55vh;">
                <table>
                    <thead>
                        <tr>
                            <th style="width:40%">Name of the Item</th>
                            <th style="width:10%">Qty</th>
                            <th style="width:15%">Rate</th>
                            <th style="width:10%">Unit</th>
                            <th style="width:10%">Disc %</th>
                            <th style="width:25%">Amount</th>
                            <th style="width:5%">✖</th>
                        </tr>
                    </thead>
                    <tbody id="itemsBody">
                        <tr class="item-row">
                            <td><input class="table-input item_name keynav" data-id="" data-col="0"></td>
                            <td><input class="table-input qty keynav" type="text" step="1.00" data-col="1"></td>
                            <td><input class="table-input rate keynav" type="text" step="0.01" data-col="2">
                            </td>
                            <td>
                                <input class="table-input type keynav" type="text" data-col="3" readonly>
                            </td>
                            <td><input class="table-input disc keynav" type="text" step="0.01" data-col="4">
                            </td>
                            <td><input class="table-input amount keynav" readonly data-col="5"></td>
                            <td><button class="del-row"
                                    style="border:none;background:red;color:white;padding:2px 6px;cursor:pointer">X</button>
                            </td>

                        </tr>
                    </tbody>
                </table>
            </div>

            <div style="margin-top:10px; text-align:right">
                <label>Cash Discount:</label>
                <input type="text" class="cash_discount keynav table-input" id="cash_discount" step="0.01"
                    value="0" min="0" style="width:70px; text-align:center;">
            </div>




            <div style="margin-top:10px;text-align:right; font-size: 14px;">
                Subtotal: <strong id="subtotal">0.00</strong><br>
                Cash Discount: <strong id="discount_total">0.00</strong><br>
                GST: <strong id="gst_total">0.00</strong><br>
                Round off: <strong id="roundoff_total">0.00</strong><br><br>
                <h5>Total: ₹ <span id="grand_total">0.00</span></h4>
            </div>

            <script>
                document.addEventListener("DOMContentLoaded", function() {

                    if (!window.IS_PURCHASE_EDIT || !window.EDIT_PURCHASE_DATA) return;

                    const cgst = Number(window.EDIT_PURCHASE_DATA.cgst) || 0;
                    const sgst = Number(window.EDIT_PURCHASE_DATA.sgst) || 0;

                    $("#gst_total").text((cgst + sgst).toFixed(2));
                });
            </script>


            <div class="form-check mt-2">
                <input class="form-check-input keynav" type="checkbox" id="apply_gst">
                <label class="form-check-label" for="apply_gst">
                    Apply GST
                </label>
            </div>


        </div>

        <div class="right">
            <button id="btnSave" class="keynav" style="width:100%;padding:10px; cursor: pointer;">F3: Save</button>
            <hr>
            <div id="addLedgerBtn" style="margin-top:10px; font-size: 12px; cursor: pointer">F1: Add Ledger</div>
            <div id="addPartBtn" style="margin-top:10px; font-size: 12px; cursor: pointer">F2: Add Part</div>
            <div id="exitBtn" style="margin-top:10px; font-size: 12px; cursor:pointer;">
                F4: Exit
            </div>

            <div id="viewModeBtn" style="margin-top:10px; font-size: 12px; cursor:pointer;">
                F6: View Mode
            </div>

            <div id="viewSale" style="margin-top:10px; font-size: 12px; cursor:pointer;">
                F8: Sale
            </div>

            <div id="viewPurchase"
                style="margin-top:10px; font-size: 12px; cursor:pointer; color: #0077cc; font-weight: 700;">
                F9: Purchase
            </div>

            <div id="viewPayment" style="margin-top:10px; font-size: 12px; cursor:pointer;">
                F10: Payment
            </div>

            <div id="viewStock" style="margin-top:10px; font-size: 12px; cursor:pointer;">
                F11: Stock Transfer
            </div>

            <div id="viewModeBtn" style="margin-top:10px; font-size: 12px; cursor:pointer;">
                Alt + G: GST
            </div>

            <div id="viewPurchasePreview" style="margin-top:10px; font-size: 12px; cursor:pointer;">
                Alt + P: Preview Invoice
            </div>

            <div id="viewPartAvailable" onClick="openPartsPage()"
                style="margin-top:10px; font-size: 12px; cursor:pointer;">
                Alt + S: Parts Availability
            </div>

        </div>
    </div>

    <div class="layout center mt-3">
        <small>
            Selling Price :
            <strong id="sellingPriceDisplay">0.00</strong>
        </small>

        <small>
            MRP :
            <strong id="mrpDisplay">0.00</strong>
        </small>
    </div>

    {{-- modals --}}
    <div class="modal fade" id="addLedgerModal" tabindex="-1" aria-labelledby="addLedgerModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="addLedgerModalLabel">Add New Ledger</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form id="ledgerForm">
                    @csrf
                    <div class="modal-body">
                        <div class="row">

                            <!-- Customer Name -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Customer Name *</label>
                                <input type="text" name="name" id="ledger_name" class="form-control" required>
                            </div>

                            <!-- Mobile -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Mobile No *</label>
                                <input type="text" name="mobile_no" id="ledger_mobile" class="form-control"
                                    required>
                                <div class="invalid-feedback">Mobile No already exists</div>
                            </div>

                            <!-- Category -->
                            <div class="col-md-6 mb-3 position-relative">
                                <label class="form-label">Category *</label>
                                <input type="text" name="category" id="category_input" class="form-control"
                                    autocomplete="off" required>
                                <div id="categoryBox" class="dd-box"></div>
                            </div>


                            <!-- Group -->
                            <div class="col-md-6 mb-3 position-relative">
                                <label class="form-label">Group Name *</label>
                                <input type="text" name="group_name" id="group_input" class="form-control"
                                    autocomplete="off" required>
                                <div id="groupBox" class="dd-box"></div>
                            </div>


                            <!-- Address -->
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Address</label>
                                <input type="text" name="address" class="form-control" rows="2"></input>
                            </div>

                            <!-- State -->
                            <div class="col-md-6 mb-3 position-relative">
                                <label class="form-label">State *</label>
                                <input type="text" name="state" id="state_input" class="form-control"
                                    autocomplete="off" required>
                                <div id="stateBox" class="dd-box"></div>
                            </div>


                            <!-- City -->
                            <div class="col-md-6 mb-3 position-relative">
                                <label class="form-label">City *</label>
                                <input type="text" name="city" id="city_input" class="form-control"
                                    autocomplete="off" required>
                                <div id="cityBox" class="dd-box"></div>
                            </div>


                            <!-- Pincode -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Pincode</label>
                                <input type="text" name="pincode" id="pincode" class="form-control">
                            </div>

                            <!-- PAN -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">PAN No.</label>
                                <input type="text" name="pan_it_no" class="form-control">
                            </div>

                            <!-- GST -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">GST No.</label>
                                <input type="text" name="gstin_uin" class="form-control">
                            </div>

                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success" id="saveBtnLedger">Save Ledger</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <!-- Add Part Modal -->
    <div class="modal fade" id="addPartModal" tabindex="-1" aria-labelledby="addPartModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="addPartModalLabel">Add New Part</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form id="partForm">
                    @csrf

                    <div class="modal-body">
                        <div class="row">

                            <div class="mb-3 col-md-6 position-relative">
                                <label class="form-label">Brand Name</label>

                                <style>
                                    .dropdown-icon {
                                        position: absolute;
                                        right: 8px;
                                        /* tighter */
                                        top: 50%;
                                        transform: translateY(-50%);
                                        font-size: 12px;
                                        color: #666;
                                        cursor: pointer;
                                    }
                                </style>
                                <div class="position-relative">
                                    <input type="text" name="brand_name" id="size" class="form-control"
                                        style="padding-right: 28px;" placeholder="Brand" autocomplete="off">

                                    <span class="dropdown-icon">
                                        <i class="fas fa-chevron-down"></i>
                                    </span>
                                </div>


                                <!-- Brand Suggestions -->
                                <div id="brandList" class="list-group position-absolute w-100 shadow-sm"
                                    style="z-index:1055; max-height:200px; overflow-y:auto; display:none;">
                                </div>
                            </div>


                            <div class="mb-3 col-md-6">
                                <label class="form-label">Part Number</label>
                                <input type="text" name="part_number" id="number" class="form-control"
                                    required>
                                <!-- Dropdown for part name suggestions -->
                                <div id="part_add_suggestions" class="suggestions-list-2"
                                    style="display:none; border: 1px solid #ccc; position: absolute; max-height: 200px; overflow-y: auto; border-radius: 5px; pointer-events: none; user-select: none; width: 44.5%; z-index:999;">
                                    <table class="table table-suggestion"
                                        style="width: 100%; border-collapse: collapse; font-size: 12px !important;">
                                        <thead>

                                        </thead>
                                        <tbody id="suggestions-table-body">
                                            <!-- Suggestions here -->
                                        </tbody>
                                    </table>
                                </div>
                                <div class="invalid-feedback mt-5">Part number already exists</div>
                            </div>



                            <div class="mb-3 col-md-6">
                                <label class="form-label">Part Name</label>
                                <input type="text" name="part_name" id="name" class="form-control" required>
                            </div>

                            <div class="mb-3 col-md-6 position-relative">
                                <label class="form-label">Unit</label>

                                <input type="text" name="part_unit" id="unit_input" class="form-control"
                                    autocomplete="off" required>

                                <div id="unitBox" class="dd-box dd-box-inner"></div>
                            </div>


                            <div class="mb-3 col-md-6">
                                <label class="form-label">Base Price</label>
                                <input type="text" name="base_price" class="form-control">
                            </div>

                            <div class="mb-3 col-md-6">
                                <label class="form-label">Cost Price</label>
                                <input type="text" name="cost_price" class="form-control">
                            </div>

                            <div class="mb-3 col-md-6">
                                <label class="form-label">Selling Price</label>
                                <input type="text" name="selling_price" class="form-control">
                            </div>

                            <div class="mb-3 col-md-6">
                                <label class="form-label">MRP Price</label>
                                <input type="text" name="mrp" class="form-control">
                            </div>

                            <div class="mb-3 col-md-6">
                                <label class="form-label">HSN Code</label>
                                <input type="text" name="hsn_code" class="form-control">
                            </div>

                            <div class="mb-3 col-md-6">
                                <label class="form-label">GST %</label>
                                <input type="text" name="gst_details" class="form-control">
                            </div>

                            <div class="mb-3 col-md-6">
                                <label class="form-label">Shelf No</label>
                                <input type="text" name="shelf_no" class="form-control">
                            </div>

                            <div class="mb-3 col-md-6">
                                <label class="form-label">Minimum Stock</label>
                                <input type="text" name="stock" class="form-control">
                            </div>

                            @if (auth()->user()->user_role == 'admin')
                                <div class="mb-3 col-md-6 position-relative" id="openingStockStoreWrap">
                                    <label class="form-label">Store</label>
                                    <input type="text" name="opening_store_name" id="opening_store_input"
                                        class="form-control" autocomplete="off" placeholder="Select store">
                                    <input type="hidden" name="opening_store_id" id="opening_store_id">
                                    <div id="openingStoreBox" class="dd-box dd-box-inner"></div>
                                </div>
                            @endif

                            <div class="mb-3 col-md-6" id="openingStockQtyWrap">
                                <label class="form-label">Add Stock Qty</label>
                                <input type="text" name="opening_stock" id="opening_stock" class="form-control"
                                    placeholder="Enter qty to add">
                                <small class="text-muted">Current stock: <span id="currentStockDisplay">0</span>.
                                    Entered value will be added on save.</small>
                            </div>

                            @if (auth()->user()->user_role != 'admin')
                                <input type="hidden" name="opening_store_id" id="opening_store_id"
                                    value="{{ session('store_id') }}">
                            @endif


                            <input type="hidden" name="opening_stock_old" id="opening_stock_old">

                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success" id="savePartBtn">Save</button>
                    </div>
                </form>



            </div>
        </div>
    </div>

    {{-- preview modal --}}

    <div class="modal fade" id="invoicePreviewModal" tabindex="-1">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">

                <div class="modal-header py-2">
                    <h6 class="modal-title">Invoice Preview</h6>

                    <button type="button" class="btn btn-primary btn-sm me-2" onclick="printPurchasePreviewA4()">
                        <i class="fas fa-print"></i> Print A4
                    </button>

                    <button type="button" class="btn btn-warning btn-sm me-2"
                        onclick="printPurchasePreviewThermal()">
                        <i class="fas fa-receipt"></i> Print Thermal
                    </button>

                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body p-0" style="height:90vh;">
                    <div class="nav" style="position: fixed; top: 40%; padding: 20px; font-size: small;">
                        pg up : &#8593; <br>
                        pg down : &#8595;
                    </div>
                    <iframe id="invoicePreviewFrame" style="width:100%; height:100%; border:none;"></iframe>
                </div>

            </div>
        </div>
    </div>


    {{-- success modal --}}
    <style>
        .success-modal {
            border-radius: 18px;
            backdrop-filter: blur(12px);
            background: rgba(255, 255, 255, 0.75);
            border: 1px solid rgba(255, 255, 255, 0.35);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
            animation: popUp 0.35s ease-out;
        }

        @keyframes popUp {
            from {
                transform: scale(0.9);
                opacity: 0;
            }

            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        .custom-modal-header {
            background: linear-gradient(135deg, #28a745, #2ecc71);
            color: white;
            padding: 25px;
            border-bottom: none;
            text-align: center;
            border-top-left-radius: 20px;
            border-top-right-radius: 20px;
        }

        .big-icon {
            font-size: 70px;
            color: white;
            text-shadow: 0 3px 8px rgba(0, 0, 0, 0.3);
        }

        .invoice-display {
            font-size: 18px;
            background: #ffffff;
            padding: 12px 25px;
            border-radius: 12px;
            border: 1px solid #e3e3e3;
            font-weight: 700;
            display: inline-block;
            color: #333;
            margin-top: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
        }

        .action-btn {
            min-width: 100px;
            padding: 12px 15px;
            font-size: 16px;
            border-radius: 10px;
            transition: 0.25s ease-in-out;
        }

        .action-btn:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
        }

        #btnPreview {
            background: #3498db;
            border: none;
            color: white;
        }

        #btnPreview:hover {
            background: #2980b9;
        }

        #btnPrint {
            background: #6c757d;
            border: none;
            color: white;
        }

        #btnPrint:hover {
            background: #5a6268;
        }

        #btnWhatsApp {
            background: #25d366;
            border: none;
            color: white;
        }

        #btnWhatsApp:hover {
            background: #1ebe57;
        }
    </style>


    <div class="modal fade" id="purchaseSuccessModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content success-modal">

                <div class="custom-modal-header">

                    <button type="button" class="btn-close position-absolute top-0 end-0 m-3"
                        data-bs-dismiss="modal" aria-label="Close"></button>

                    <i class="fas fa-check-circle big-icon"></i>
                    <h3 class="mt-2 mb-1">Purchase Saved Successfully</h3>
                </div>

                <div class="modal-body text-center">

                    <div>
                        <span class="invoice-display">Invoice: <span id="modalInvoiceNo"></span></span>
                    </div>

                    <div class="mt-4 d-flex justify-content-center flex-wrap gap-2">

                        <button class="btn action-btn" id="btnPreview">
                            <i class="fas fa-eye"></i> Preview
                        </button>

                        <button class="btn action-btn" id="btnPrint">
                            <i class="fas fa-print"></i> Print
                        </button>

                        <button class="btn action-btn" id="btnWhatsApp">
                            <i class="fab fa-whatsapp"></i> WhatsApp
                        </button>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        if (window.IS_PURCHASE_EDIT) {
            document.addEventListener("DOMContentLoaded", function() {
                const store = document.getElementById("store_selector");
                if (store) {
                    store.blur();
                    store.setAttribute("disabled", "disabled");
                }

                setTimeout(() => {
                    const ref = document.getElementById("reference_no");
                    if (ref) ref.focus();
                }, 150);
            });
        }

        // gst update
        let gstDirty = false;
    </script>




    {{-- part num check and save btn --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const partInput = document.getElementById("part_number");
            const saveBtn = document.getElementById("saveBtn");

            saveBtn.disabled = true;

            partInput.addEventListener("keyup", function() {

                let partNumber = this.value.trim();

                if (partNumber.length === 0) {
                    partInput.classList.remove("is-invalid", "is-valid");
                    saveBtn.disabled = true;
                    return;
                }

                fetch(`/check-part-number?part_number=${partNumber}`)
                    .then(res => res.json())
                    .then(data => {
                        if (data.exists) {
                            partInput.classList.add("is-invalid");
                            partInput.classList.remove("is-valid");
                            saveBtn.disabled = true;
                        } else {
                            partInput.classList.add("is-valid");
                            partInput.classList.remove("is-invalid");
                            saveBtn.disabled = false;
                        }
                    });
            });

        });
    </script>

    {{-- ledger mobile num check and save btn --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const mobileInput = document.getElementById("ledger_mobile");
            const saveBtn = document.querySelector("#saveBtnLedger");

            // Disable save initially
            if (saveBtn) saveBtn.disabled = false;

            mobileInput.addEventListener("keyup", function() {
                let mobile = this.value.trim();

                if (mobile.length === 0) {
                    mobileInput.classList.remove("is-invalid", "is-valid");
                    saveBtn.disabled = false;
                    return;
                }

                fetch(`/check-ledger-mobile?mobile=${mobile}&id=${EDIT_LEDGER_ID || ''}`)
                    .then(res => res.json())
                    .then(data => {
                        if (data.exists) {
                            mobileInput.classList.add("is-invalid");
                            mobileInput.classList.remove("is-valid");
                            saveBtn.disabled = true;
                        } else {
                            mobileInput.classList.add("is-valid");
                            mobileInput.classList.remove("is-invalid");
                            saveBtn.disabled = false;
                        }
                    });
            });
        });
    </script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        let FOCUS_BY_MOUSE = false;
        $(document).ready(function() {

            const stores = @json($stores);
            let storeIndex = -1;

            function renderStores() {
                const box = $("#storeBox");
                box.empty();
                storeIndex = -1;

                stores.forEach((store, i) => {
                    box.append(`
                <div class="dd-item"
                     data-index="${i}"
                     data-id="${store.id}">
                     ${store.name}
                </div>
            `);
                });

                box.show();
            }

            function selectStore(store) {

                $("#store_selector_input").val(store.name);
                $("#store_selector").val(store.id);
                $("#storeBox").hide();

                // 🔥 Save to session (NO reload)
                $.post("{{ route('admin.set.store') }}", {
                    store_id: store.id,
                    _token: "{{ csrf_token() }}"
                });

                // Move to reference number
                focusAtStart($("#reference_no")[0]);
            }

            // Show dropdown
            $("#store_selector_input").on("keydown", function(e) {

                const items = $("#storeBox .dd-item");

                // 🔹 ENTER KEY
                if (e.key === "Enter") {
                    e.preventDefault();
                    e.stopImmediatePropagation();

                    // 👉 If CLOSED → OPEN only
                    if ($("#storeBox").is(":hidden")) {

                        renderStores();

                        const newItems = $("#storeBox .dd-item");

                        if (newItems.length) {
                            storeIndex = 0;
                            newItems.removeClass("active");
                            newItems.eq(0).addClass("active");
                        }

                        return;
                    }

                    // 👉 If OPEN → SELECT
                    if (storeIndex >= 0) {
                        const store = stores[storeIndex];
                        selectStore(store);
                    }

                    return;
                }

                // 🔽 DOWN
                if (e.key === "ArrowDown") {
                    e.preventDefault();

                    if ($("#storeBox").is(":hidden")) {
                        renderStores();
                    }

                    const items = $("#storeBox .dd-item");

                    storeIndex = Math.min(items.length - 1, storeIndex + 1);
                }

                // 🔼 UP
                if (e.key === "ArrowUp") {
                    e.preventDefault();

                    const items = $("#storeBox .dd-item");
                    storeIndex = Math.max(0, storeIndex - 1);
                }

                // 🔥 Highlight
                const itemsUpdated = $("#storeBox .dd-item");
                itemsUpdated.removeClass("active");

                if (storeIndex >= 0) {
                    itemsUpdated.eq(storeIndex).addClass("active");
                }

            });

            // Mouse select
            $(document).on("mousedown", "#storeBox .dd-item", function() {
                const index = $(this).data("index");
                selectStore(stores[index]);
            });

            // Close outside
            $(document).on("click", function(e) {
                if (!$(e.target).closest("#store_selector_input, #storeBox").length) {
                    $("#storeBox").hide();
                }
            });

        });

        // 🔥 AUTO OPEN STORE DROPDOWN ON PAGE LOAD
        $(window).on("load", function() {

            const isAdmin = "{{ auth()->user()->user_role }}" === "admin";
            if (!isAdmin) return;

            const input = $("#store_selector_input");
            if (!input.length) return;

            setTimeout(() => {

                input.focus();

                // Open dropdown
                renderStores();

                const items = $("#storeBox .dd-item");
                if (!items.length) return;

                // 🔥 Highlight first store automatically
                storeIndex = 0;
                items.removeClass("active");
                items.eq(0).addClass("active");

            }, 200);

        });
    </script>

    <script>
        $(document).ready(function() {

            const options = ["Cash", "Credit"];
            let index = -1;

            function render() {
                const box = $("#cashCreditBox");
                box.empty();
                index = -1;

                options.forEach((opt, i) => {
                    box.append(`<div class="dd-item" data-index="${i}">${opt}</div>`);
                });

                box.show();
            }

            function selectValue(value) {
                $("#cash_credit_input").val(value);
                $("#cash_credit").val(value.toLowerCase());
                $("#cashCreditBox").hide();

                focusAtStart(
                    $("#itemsBody .item-row:first .item_name")[0]
                );
            }

            // Show on focus
            $("#cash_credit_input").on("focus", function() {
                render();
            });

            // Keyboard control
            $("#cash_credit_input").on("keydown", function(e) {

                const items = $("#cashCreditBox .dd-item");
                if (!items.length) return;

                if (e.key === "ArrowDown") {
                    e.preventDefault();
                    index = Math.min(items.length - 1, index + 1);
                }

                if (e.key === "ArrowUp") {
                    e.preventDefault();
                    index = Math.max(0, index - 1);
                }

                if (e.key === "Enter") {
                    e.preventDefault();
                    if (index >= 0) {
                        selectValue(items.eq(index).text());
                    }
                    return;
                }

                items.removeClass("active");
                if (index >= 0) {
                    items.eq(index).addClass("active");
                }
            });

            // Mouse select
            $(document).on("mousedown", "#cashCreditBox .dd-item", function() {
                selectValue($(this).text());
            });

            // Close outside
            $(document).on("click", function(e) {
                if (!$(e.target).closest("#cash_credit_input, #cashCreditBox").length) {
                    $("#cashCreditBox").hide();
                }
            });

        });
    </script>

    <script>
        function focusAtStart(el) {
            if (!el) return;

            el.focus();

            // Only apply to text-like inputs
            if (el.tagName === "INPUT" || el.tagName === "TEXTAREA") {
                setTimeout(() => {
                    el.setSelectionRange(0, 0);
                }, 0);
            }
        }
    </script>

    <script>
        let manualEditField = null;

        $(document).on("mousedown", ".keynav", function() {
            manualEditField = this;
        });
    </script>

    <script>
        // If user clicks → allow normal delete
        $(document).on("mousedown", "input, textarea", function() {
            FOCUS_BY_MOUSE = true;
        });

        // Reset after focus stabilizes
        $(document).on("focus", "input, textarea", function() {
            setTimeout(() => {
                FOCUS_BY_MOUSE = false;
            }, 50);
        });


        function focusAtStart(el) {
            if (!el) return;

            el.focus();

            // Only apply to text-like inputs
            if (el.tagName === "INPUT" || el.tagName === "TEXTAREA") {
                setTimeout(() => {
                    el.setSelectionRange(0, 0);
                }, 0);
            }
        }
    </script>

    {{-- preview invoice --}}
    <script>
        window.purchaseIds = @json($purchase->pluck('id'));
        window.currentPurchaseIndex = 0;

        function loadInvoiceByIndex() {

            if (!window.purchaseIds || window.purchaseIds.length === 0) return;

            const purchaseId = window.purchaseIds[window.currentPurchaseIndex];
            if (!purchaseId) return;

            $("#invoicePreviewFrame").attr(
                "src",
                `/purchase/${purchaseId}/preview`
            );
        }

        $("#viewPurchasePreview").on("click", function() {

            if (!window.purchaseIds || !purchaseIds.length) return;

            window.currentPurchaseIndex = 0;

            loadInvoiceByIndex();
            $("#invoicePreviewModal").modal("show");
        });

        document.addEventListener("keydown", function(e) {

            if (!$("#invoicePreviewModal").hasClass("show")) return;

            // PAGE DOWN → OLDER Purchase
            if (e.key === "PageDown") {
                e.preventDefault();

                if (currentPurchaseIndex < purchaseIds.length - 1) {
                    currentPurchaseIndex++;
                    loadInvoiceByIndex();
                }
            }

            // PAGE UP → NEWER Purchase
            if (e.key === "PageUp") {
                e.preventDefault();

                if (currentPurchaseIndex > 0) {
                    currentPurchaseIndex--;
                    loadInvoiceByIndex();
                }
            }
        });

        document.addEventListener("keydown", function(e) {

            // ALT + P → Open Invoice Preview
            if (e.altKey && !e.shiftKey && !e.ctrlKey && e.key.toLowerCase() === "p") {

                // prevent browser / OS shortcuts
                e.preventDefault();
                e.stopPropagation();

                // if modal already open, do nothing
                if ($("#invoicePreviewModal").hasClass("show")) return;

                if (!window.purchaseIds || !window.purchaseIds.length) return;

                // always start from most recent
                window.currentPurchaseIndex = 0;
                loadInvoiceByIndex();

                $("#invoicePreviewModal").modal("show");
            }
        });
    </script>

    <script>
        let UI_LOCK = false;
    </script>

    <script>
        function advancedDropdown(input, box, list, nextFocusSelector = null) {
            let index = -1;

            function render(q = '') {
                let html = '';
                list
                    .filter(v => v.toLowerCase().includes(q.toLowerCase()))
                    .forEach((v, i) => {
                        html += `<div class="dd-item" data-index="${i}">${v}</div>`;
                    });

                box.html(html).show();
                index = -1;
            }

            // SHOW ALL ON FOCUS
            input.on('focus', function() {
                render('');
            });

            // FILTER ON TYPE
            input.on('input', function() {
                render(this.value);
            });

            input.on('keydown', function(e) {

                if (!['ArrowDown', 'ArrowUp', 'Enter'].includes(e.key)) return;

                e.preventDefault();
                e.stopPropagation();

                const items = box.find('.dd-item');
                if (!items.length) return;

                if (e.key === 'ArrowDown') {
                    index = (index + 1) % items.length;
                }

                if (e.key === 'ArrowUp') {
                    index = (index - 1 + items.length) % items.length;
                }

                if (e.key === 'Enter') {

                    e.preventDefault();

                    // ✅ IF ITEM SELECTED → use it
                    if (index >= 0) {
                        input.val(items.eq(index).text());
                    }

                    // 🔥 ALWAYS CLOSE DROPDOWN
                    box.hide();

                    // 🔥 ALWAYS MOVE NEXT
                    if (nextFocusSelector) {
                        setTimeout(() => {
                            const el = $(nextFocusSelector)[0];
                            if (!el) return;

                            el.focus();

                            if (el.tagName === "INPUT" || el.tagName === "TEXTAREA") {
                                el.setSelectionRange(0, 0);
                            }
                        }, 0);
                    }

                    return;
                }

                items.removeClass('active');
                if (index >= 0) {
                    items.eq(index).addClass('active');
                }
            });

            // MOUSE SELECT
            box.on('mousedown', '.dd-item', function() {
                input.val($(this).text());
                box.hide();

                if (nextFocusSelector) {
                    setTimeout(() => {
                        $(nextFocusSelector).focus();
                    }, 0);
                }
            });

            // CLICK OUTSIDE CLOSE
            $(document).on('click', function(e) {
                if (!$(e.target).closest(input, box).length) {
                    box.hide();
                }
            });

        }

        $(document).ready(function() {

            advancedDropdown(
                $('#category_input'),
                $('#categoryBox'),
                ['Customer', 'Vendor', 'Engineer'],
                '#group_input'
            );

            advancedDropdown(
                $('#group_input'),
                $('#groupBox'),
                ['Sundry Debtors', 'Sundry Creditors'],
                'input[name="address"]'
            );

            advancedDropdown(
                $('#unit_input'),
                $('#unitBox'),
                ['PCS', 'MTR', 'LTR'],
                'input[name="base_price"]'
            );

            const storeListForOpening = @json($stores);

            advancedDropdown(
                $('#opening_store_input'),
                $('#openingStoreBox'),
                storeListForOpening.map(s => s.name),
                '#opening_stock'
            );

            $('#openingStoreBox').on('mousedown', '.dd-item', function() {
                const name = $(this).text();
                const match = storeListForOpening.find(s => s.name === name);
                if (match) {
                    $('#opening_store_id').val(match.id);
                    if (PART_EDIT_MODE && EDIT_PART_ID) {
                        loadOpeningStock(EDIT_PART_ID, match.id);
                    }
                }
            });

            $('#opening_store_input').on('keydown', function(e) {
                if (e.key === 'Enter') {
                    setTimeout(() => {
                        const name = $(this).val();
                        const match = storeListForOpening.find(s => s.name === name);
                        if (match) {
                            $('#opening_store_id').val(match.id);
                            if (PART_EDIT_MODE && EDIT_PART_ID) {
                                loadOpeningStock(EDIT_PART_ID, match.id);
                            }
                        }
                    }, 0);
                }
            });

        });
    </script>

    <script>
        let MODAL_OPEN = false;

        $(document).on('shown.bs.modal', '.modal', function() {
            MODAL_OPEN = true;
            $('#partSearchBox, #ledgerSearchBox').hide();
        });

        $(document).on('hidden.bs.modal', '.modal', function() {
            MODAL_OPEN = false;
        });

        $('#customer_name').on('input focus', function() {

            if (MODAL_OPEN) return;

            $('#ledgersearchbox').show();
        });

        $(document).on('keydown keyup', '.modal input, .modal textarea', function(e) {
            if (e.altKey) {
                e.preventDefault();
                e.stopPropagation();
                $('#partSearchBox, #ledgerSearchBox').hide();
            }
        });
    </script>

    <script>
        window.STORE_LOCKED = true;

        document.addEventListener("DOMContentLoaded", function() {

            if (!window.IS_EDIT_MODE || !window.EDIT_SALE_DATA) return;

            const cgst = Number(window.EDIT_SALE_DATA.cgst) || 0;
            const sgst = Number(window.EDIT_SALE_DATA.sgst) || 0;

            $("#gst_total").text((cgst + sgst).toFixed(2));
        });
    </script>

    <script>
        $('#addLedgerModal').on('shown.bs.modal', function() {

            const el = $('#ledger_name')[0];
            if (!el) return;

            el.focus();

            // Force cursor to START
            if (el.tagName === "INPUT" || el.tagName === "TEXTAREA") {
                el.setSelectionRange(0, 0);
            }
        });
    </script>

    <script>
        let stateIndex = -1;
        let stateList = @json($states);

        function renderStates(filter = "") {

            const box = $("#stateBox");
            box.empty();

            stateIndex = -1;

            const matches = stateList.filter(s =>
                s.name.toLowerCase().includes(filter.toLowerCase())
            );

            if (!matches.length) {
                box.hide();
                return;
            }

            matches.forEach((s, i) => {

                box.append(`<div class="dd-item" data-index="${i}" data-name="${s.name}">${s.name}</div>`);

            });

            box.show();
        }

        //  SHOW ALL ON FOCUS
        $("#state_input").on("focus", function() {
            renderStates("");
        });

        // 🔍 FILTER ON TYPE
        $("#state_input").on("input", function() {
            renderStates(this.value);
        });



        // KEYBOARD
        $("#state_input").on("keydown", function(e) {

            //  STOP GLOBAL HANDLERS (CRITICAL)
            if (
                e.key === "ArrowDown" ||
                e.key === "ArrowUp" ||
                e.key === "Enter"
            ) {
                e.stopImmediatePropagation();
            }

            const items = $("#stateBox .dd-item");
            if (!items.length) return;

            // DOWN
            if (e.key === "ArrowDown") {
                e.preventDefault();
                stateIndex = Math.min(items.length - 1, stateIndex + 1);
            }

            // UP
            if (e.key === "ArrowUp") {
                e.preventDefault();
                stateIndex = Math.max(0, stateIndex - 1);
            }

            // ENTER
            if (e.key === "Enter") {

                e.preventDefault();

                const items = $("#stateBox .dd-item");

                // ✅ IF HIGHLIGHTED ITEM EXISTS
                if (items.length && stateIndex >= 0) {

                    const selectedText = $(items[stateIndex]).text().trim();

                    $("#state_input").val(selectedText);

                    $("#stateBox").hide();

                    loadCities(selectedText);

                    setTimeout(() => {

                        const el = $("#city_input")[0];

                        if (!el) return;

                        el.focus();
                        el.setSelectionRange(0, 0);

                    }, 0);

                    return;
                }

                // ✅ NO ITEM SELECTED
                $("#stateBox").hide();

                setTimeout(() => {

                    const el = $("#city_input")[0];

                    if (!el) return;

                    el.focus();
                    el.setSelectionRange(0, 0);

                }, 0);
            }

            // HIGHLIGHT
            items.removeClass("active");
            if (stateIndex >= 0) {
                const active = items.eq(stateIndex);
                active.addClass("active");

                //  keep item visible
                active[0].scrollIntoView({
                    block: "nearest"
                });
            }
        });


        // SELECT STATE
        $(document).on("click", "#stateBox .dd-item", function() {
            $("#state_input").val($(this).text());
            $("#stateBox").hide();

            loadCities($(this).text());
            setTimeout(() => {
                const el = $("#city_input")[0];
                if (!el) return;

                el.focus();
                el.setSelectionRange(0, 0); // 🔥 force cursor to START
            }, 0);
        });

        // HIDE ON OUTSIDE CLICK
        $(document).on("click", function(e) {
            if (!$(e.target).closest("#state_input, #stateBox").length) {
                $("#stateBox").hide();
            }
        });
    </script>


    <script>
        function renderCities(filter = "") {

            const box = $("#cityBox");
            box.empty();

            cityIndex = -1;

            const matches = cityList.filter(c => {

                const cityName =
                    typeof c === "string" ?
                    c :
                    (c.name || "");

                return cityName.toLowerCase().includes(filter.toLowerCase());
            });

            if (!matches.length) {
                box.hide();
                return;
            }

            matches.forEach((c, i) => {

                const cityName =
                    typeof c === "string" ?
                    c :
                    (c.name || "");

                box.append(`
            <div class="dd-item"
                 data-index="${i}">
                 ${cityName}
            </div>
        `);
            });

            box.show();
        }

        /* ===============================
           CITY SEARCH DROPDOWN
        ================================ */
        $("#city_input").on("focus", function(e) {
            e.stopImmediatePropagation();

            if (cityList.length) {
                cityIndex = -1; //  reset index
                renderCities(""); //  show ALL cities
            }
        });


        let cityIndex = -1;
        let cityList = [];

        function loadCities(state, selectedCity = "") {

            $.get(
                "/get-cities?state=" + encodeURIComponent(state),

                function(data) {

                    console.log("Cities:", data);

                    cityList = data || [];

                    renderCities("");

                    $("#city_input").val(selectedCity);
                }
            );
        }


        $("#city_input").on("input", function() {
            renderCities(this.value);
        });


        $("#city_input").on("keydown", function(e) {

            if (
                e.key === "ArrowDown" ||
                e.key === "ArrowUp" ||
                e.key === "Enter"
            ) {
                e.stopPropagation();
            }

            const items = $("#cityBox .dd-item");

            // DOWN
            if (e.key === "ArrowDown") {
                e.preventDefault();

                if (!items.length) return;

                cityIndex = Math.min(items.length - 1, cityIndex + 1);
            }

            // UP
            if (e.key === "ArrowUp") {
                e.preventDefault();

                if (!items.length) return;

                cityIndex = Math.max(0, cityIndex - 1);
            }

            // ENTER
            if (e.key === "Enter") {

                e.preventDefault();

                if (items.length && cityIndex >= 0) {

                    const selectedText = $(items[cityIndex]).text().trim();

                    $("#city_input").val(selectedText);
                }

                $("#cityBox").hide();

                setTimeout(() => {

                    const el = $("#pincode")[0];

                    if (!el) return;

                    el.focus();
                    el.setSelectionRange(0, 0);

                }, 0);

                return;
            }

            // HIGHLIGHT
            items.removeClass("active");

            if (cityIndex >= 0) {

                const active = items.eq(cityIndex);

                active.addClass("active");

                active[0].scrollIntoView({
                    block: "nearest"
                });
            }
        });

        $(document).on("click", "#cityBox .dd-item", function() {
            $("#city_input").val($(this).text());
            $("#cityBox").hide();

            //  MOVE TO NEXT FIELD
            setTimeout(() => {
                const el = $("#pincode")[0];
                if (!el) return;

                el.focus();
                el.setSelectionRange(0, 0); // 🔥 force cursor to START
            }, 0);
        });
    </script>

    <script>
        $('#addLedgerModal').on('hidden.bs.modal', function() {

            const modal = $(this);

            // 1️⃣ Clear all inputs & textareas
            modal.find('input[type="text"], input[type="number"], textarea').val('');

            // 2️⃣ Clear selects (state / city / category / group)
            modal.find('select').prop('selectedIndex', 0);

            // 3️⃣ Clear custom dropdown boxes
            $("#stateBox").hide().empty();
            $("#cityBox").hide().empty();

            // 4️⃣ Reset indexes
            stateIndex = -1;
            cityIndex = -1;
            cityList = [];

            // 5️⃣ Remove validation states
            modal.find('.is-invalid, .is-valid').removeClass('is-invalid is-valid');

            // 6️⃣ Re-focus first field when reopened
            setTimeout(() => {
                const el = $("#ledger_name")[0];
                if (!el) return;

                el.focus();
                el.setSelectionRange(0, 0); // 🔥 force cursor to START
            }, 0);
        });
    </script>



    <script>
        $(document).on(
            "keydown",
            "#addPartModal input, #addPartModal select, #savePartBtn",
            function(e) {

                if (!$("#addPartModal").hasClass("show")) return;
                if (e.key !== "Backspace") return;



                const fields = $("#addPartModal input:not([type=hidden]), #addPartModal select, #savePartBtn");
                const index = fields.index(this);

                // Save button → go to last field
                if (this.id === "savePartBtn") {
                    e.preventDefault();
                    fields.eq(fields.length - 2).focus(); // last input
                    return;
                }

                // INPUT / SELECT
                const value =
                    this.tagName === "SELECT" ?
                    this.value :
                    $(this).val();

                // If field has value → normal backspace
                // If field has value AND cursor is not at position 0 → normal delete
                if (value && value.length > 0 && el.selectionStart > 0) {
                    return;
                }

                // First field → do nothing
                if (index <= 0) return;

                // Move to previous field
                e.preventDefault();
                const prev = fields.eq(index - 1)[0];
                if (prev) {
                    prev.focus();

                    if (prev.tagName === "INPUT" || prev.tagName === "TEXTAREA") {
                        prev.setSelectionRange(0, 0); // 🔥 cursor at START
                    }
                }
            });
    </script>

    <script>
        $(document).ready(function() {
            const selectedState = "{{ $transport->state ?? '' }}";
            const selectedCity = "{{ $transport->city ?? '' }}";

            // Load cities dynamically on state change
            $('#state').on('change', function() {
                const state = $(this).val();
                $('#city').empty().append('<option value="">-- Select City --</option>');
                if (state) {
                    $.get('/get-cities?state=' + state, function(data) {
                        data.forEach(function(city) {
                            $('#city').append('<option value="' + city + '">' + city +
                                '</option>');
                        });
                    });
                }
            });

            // When editing, pre-load the correct city list once
            if (selectedState && selectedCity) {
                $.get('/get-cities?state=' + selectedState, function(data) {
                    $('#city').empty().append('<option value="">-- Select City --</option>');
                    data.forEach(function(city) {
                        $('#city').append('<option value="' + city + '"' +
                            (city === selectedCity ? ' selected' : '') + '>' + city +
                            '</option>');
                    });
                });
            }
        });
    </script>

    <script>
        /* ================================
                                                                                                           ADD PART MODAL – FINAL FIX
                                                                                                        ================================ */

        $(document).on(
            "keydown",
            "#addPartModal input, #addPartModal select, #savePartBtn",
            function(e) {

                if (!$("#addPartModal").hasClass("show")) return;

                const fields = $("#addPartModal input:not([type=hidden]), #addPartModal select, #savePartBtn");
                const index = fields.index(this);

                // ---------- SELECT (UNIT) ----------
                if (this.tagName === "SELECT") {

                    if (e.key === " " || e.key === "ArrowDown") return;

                    if (e.key === "ArrowUp" || e.key === "ArrowDown") return;

                    if (e.key === "Enter") {
                        e.preventDefault();
                        fields.eq(index + 1).focus();
                        return;
                    }
                }

                // ---------- ENTER ----------
                if (e.key === "Enter") {
                    e.preventDefault();

                    // SAVE
                    if (this.id === "savePartBtn") {
                        $("#savePartBtn").trigger("click");
                        return;
                    }

                    if (index < fields.length - 1) {
                        fields.eq(index + 1).focus();
                    } else {
                        $("#savePartBtn").focus().trigger("click");
                    }
                }

                // ---------- ARROWS ----------
                if (e.key === "ArrowDown") {
                    e.preventDefault();

                    if (index < fields.length - 1) {
                        const el = fields.eq(index + 1)[0];
                        if (el) {
                            el.focus();
                            if (el.tagName === "INPUT" || el.tagName === "TEXTAREA") {
                                el.setSelectionRange(0, 0); // 🔥 cursor at START
                            }
                        }
                    }
                }

                if (e.key === "ArrowUp") {
                    e.preventDefault();

                    if (index > 0) {
                        const el = fields.eq(index - 1)[0];
                        if (el) {
                            el.focus();
                            if (el.tagName === "INPUT" || el.tagName === "TEXTAREA") {
                                el.setSelectionRange(0, 0); // 🔥 cursor at START
                            }
                        }
                    }
                }
            });
    </script>
    <script>
        /* ================================
                                                                                                           ADD PART MODAL – BACKSPACE FIX
                                                                                                        ================================ */

        $(document).on(
            "keydown",
            "#addPartModal input, #addPartModal select, #savePartBtn",
            function(e) {

                if (!$("#addPartModal").hasClass("show")) return;
                if (e.key !== "Backspace") return;

                const fields = $("#addPartModal input:not([type=hidden]), #addPartModal select, #savePartBtn");
                const index = fields.index(this);

                // Save button → go to last field
                if (this.id === "savePartBtn") {
                    e.preventDefault();
                    fields.eq(fields.length - 2).focus(); // last input
                    return;
                }

                // INPUT / SELECT
                const value =
                    this.tagName === "SELECT" ?
                    this.value :
                    $(this).val();

                // If field has value → normal backspace
                if (value && value.length > 0) return;

                // First field → do nothing
                if (index <= 0) return;

                // Move to previous field
                e.preventDefault();
                fields.eq(index - 1).focus();
            });
    </script>

    <script>
        let LEDGER_EDIT_MODE = false;
        let EDIT_LEDGER_ID = null;


        function openLedgerEdit(ledgerId) {

            if (!ledgerId) return;

            // mark edit mode
            LEDGER_EDIT_MODE = true;
            EDIT_LEDGER_ID = ledgerId;

            // close any open search boxes
            $("#ledgerSearchBox, #partSearchBox").hide();

            // fetch ledger data
            $.get(`/ledgers/${ledgerId}/json`, function(data) {


                    // fill modal fields
                    $("#ledger_name").val(data.name);
                    $("#ledger_mobile").val(data.mobile_no);
                    $("#category_input").val(data.category);
                    $("#group_input").val(data.group_name);
                    $('input[name="address"]').val(data.address);
                    $("#state_input").val(data.state);
                    $("#city_input").val(data.city);
                    $("#pincode").val(data.pincode);
                    $('input[name="pan_it_no"]').val(data.pan_it_no);
                    $('input[name="gstin_uin"]').val(data.gstin_uin);

                    // switch UI to edit mode
                    $("#addLedgerModalLabel").text("Edit Ledger");
                    $("#saveBtnLedger").text("Update Ledger");

                    // open modal
                    $("#addLedgerModal").modal("show");
                })
                .fail(function(xhr) {
                    console.error(xhr);
                    alert("Failed to load ledger details");
                });
        }
    </script>

    <script>
        let lastActiveInput = null;
        let returnFocusTarget = null;


        $(document).on("focus", "input, select, textarea", function() {
            lastActiveInput = this;

        });

        // part
        let partReturnContext = {
            input: null,
            row: null,
        };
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
                            <div class="ledger-row d-flex justify-content-between align-items-center"
                                data-index="${i}"
                                data-id="${l.id}"
                                data-name="${l.name}"
                                data-whatsapp="${l.mobile_no ?? ''}"
                                data-balance="${l.balance ?? ''} cr">

                                <span>
                                    ${l.name} ${l.mobile_no ?? ''}
                                </span>

                                <a type="button" style="text-decoration: none; display: none;"
                                    class="text-secondary edit-ledger-btn"
                                    data-id="${l.id}">
                                    ctrl + enter
                                </a>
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

        $(document).on("mousedown", ".edit-ledger-btn", function(e) {
            e.preventDefault();
            e.stopImmediatePropagation();

            const ledgerId = $(this).data("id");
            if (!ledgerId) return;

            $("#ledgerSearchBox").hide();
            openLedgerEdit(ledgerId);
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

            // ENTER → select ledger
            if (e.key === "Enter" && !e.ctrlKey && !e.metaKey) {
                e.preventDefault();
                selectLedger();
            }

            // CTRL + ENTER → edit ledger
            if ((e.ctrlKey || e.metaKey) && e.key === "Enter") {
                e.preventDefault();
                e.stopImmediatePropagation();

                if (ledIndex < 0 || !ledSearch[ledIndex]) return;

                const ledgerId = ledSearch[ledIndex].id;
                if (!ledgerId) return;

                $("#ledgerSearchBox").hide();
                openLedgerEdit(ledgerId);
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

            $("#supplier_name")
                .val(row.data("name"))
                .attr("data-ledger-id", row.data("id"));

            $("#supplier_whatsapp").val(row.data("whatsapp"));

            $("#supplier_balance").text(row.data("balance"));

            $("#ledgerSearchBox").hide();

            const el = $("#supplier_whatsapp")[0];
            if (el) {
                el.focus();
                el.setSelectionRange(0, 0); // 🔥 cursor at START
            }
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


        function renderSearchBox(inputEl) {
            const box = $('#partSearchBox');
            if (!searchResults.length) {
                hideSearch();
                return;
            }

            let html = `
                        <div class="ledger-header" style="color: goldenrod; background: #2A3439; padding: 5px 0px;">
                            <strong style="padding: 5px 10px;">Part List</strong>
                        </div>
                    `;

            const q = typedBeforeNav || "";

            html += searchResults.map((p, i) => {

                const leftText = `${p.part_no} ${p.part_name}`;
                const highlightedText = highlightMatch(leftText, q);

                return `
                        <div class="sr-item d-flex justify-content-between align-items-center"
                            data-index="${i}"
                            data-id="${p.id}"
                            data-name="${p.part_name}"
                            data-price="${p.price}"
                            data-part-no="${p.part_no}"
                            data-hs-code="${p.hs_code}"
                            data-gst="${p.gst_percent}">

                            <span>${highlightedText}</span>

                            <div class="d-flex align-items-center gap-2">
                                <span class="text-end" style="min-width:70px; font-weight:600;">
                                    ${Number(p.stock ?? 0).toFixed(0)} Nos
                                </span>

                                <a type="button" style="text-decoration: none; font-size: 8px; display: none;"
                            class="text-secondary edit-part-btn"
                                    data-id="${p.id}">
                                    ctrl + enter
                                </a>
                            </div>
                        </div>
                    `;

            }).join('');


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


            searchIndex = 0;
            highlightSearch();
        }

        function highlightMatch(text, query) {
            if (!query) return text;

            const escaped = query.replace(/[.*+?^${}()|[\]\\]/g, "\\$&");
            const regex = new RegExp(`(${escaped})`, "ig");

            return text.replace(regex, `<span class="match">$1</span>`);
        }

        function highlightSearch() {
            const items = $('#partSearchBox .sr-item');
            items.removeClass('active');

            if (searchIndex >= 0 && items.length > 0) {
                const sel = items.eq(searchIndex);
                sel.addClass('active');

                sel[0].scrollIntoView({
                    block: "nearest",
                    behavior: "smooth"
                });
            }
        }

        let PART_EDIT_MODE = false;
        let EDIT_PART_ID = null;

        $(document).on("mousedown", ".edit-part-btn", function(e) {
            e.preventDefault();
            e.stopImmediatePropagation();

            const partId = $(this).data("id");
            if (!partId) return;

            $("#partSearchBox, #ledgerSearchBox").hide();

            openPartEdit(partId);
        });

        let CURRENT_STOCK_DISPLAY = 0;

        function loadOpeningStock(partId, storeId) {
            if (!partId || !storeId) {
                $("#opening_stock").val('');
                CURRENT_STOCK_DISPLAY = 0;
                $("#currentStockDisplay").text('0');
                return;
            }

            $.ajax({
                url: `/transaction/parts/${partId}/stock/${storeId}`,
                method: "GET",
                dataType: "json",
                success: function(data) {
                    CURRENT_STOCK_DISPLAY = data.quantity ?? 0;
                    $("#opening_stock").val('');
                    $("#currentStockDisplay").text(CURRENT_STOCK_DISPLAY);
                },
                error: function() {
                    CURRENT_STOCK_DISPLAY = 0;
                    $("#opening_stock").val('');
                    $("#currentStockDisplay").text('0');
                }
            });
        }

        $("#opening_store_id").on("change", function() {
            if (PART_EDIT_MODE && EDIT_PART_ID) {
                loadOpeningStock(EDIT_PART_ID, $(this).val());
            }
        });

        function openPartEdit(partId) {

            PART_EDIT_MODE = true;
            EDIT_PART_ID = partId;

            window.__PART_EDIT_LOCK = true;

            $.ajax({
                url: `/parts-list/${partId}/json`,
                method: "GET",
                dataType: "json",

                success: function(data) {

                    // MATCH CONTROLLER JSON KEYS
                    $("#size").val(data.brand_name);
                    $("#number").val(data.part_number);
                    $('input[name="part_name"]').val(data.part_name);

                    const unitMap = {
                        1: 'PCS',
                        2: 'MTR',
                        3: 'LTR'
                    };

                    $("#unit_input").val(unitMap[data.part_unit]);

                    $('input[name="base_price"]').val(data.base_price);
                    $('input[name="cost_price"]').val(data.cost_price);
                    $('input[name="selling_price"]').val(data.selling_price);
                    $('input[name="mrp"]').val(data.mrp);

                    $('input[name="hsn_code"]').val(data.hsn_code);
                    $('input[name="gst_details"]').val(data.gst_percent);
                    $('input[name="shelf_no"]').val(data.shelf_no);
                    $('input[name="stock"]').val(data.min_stock);

                    $("#addPartModalLabel").text("Edit Part");
                    $("#savePartBtn").text("Update");

                    $("#addPartModal").modal("show");

                    const storeId = $("#opening_store_id").val();
                    if (storeId) {
                        loadOpeningStock(partId, storeId);
                    } else {
                        $("#opening_stock").val('');
                        $("#currentStockDisplay").text('0');
                    }
                },


                error: function(xhr) {
                    console.error(xhr.responseText);
                    alert("Failed to load part details");
                }
            });
        }


        $(document).on('keydown', '.item_name', function(e) {
            const box = $('#partSearchBox');
            if (!box.is(':visible')) return;

            // UP
            if (e.key === 'ArrowUp') {
                e.preventDefault();
                if (searchResults.length === 0) return;
                searchIndex = Math.max(0, searchIndex - 1);
                highlightSearch();
                return;
            }

            if (e.key === 'ArrowDown') {
                e.preventDefault();
                if (searchResults.length === 0) return;
                searchIndex = Math.min(searchResults.length - 1, searchIndex + 1);
                highlightSearch();
                return;
            }

            if (e.key === 'Enter' && !e.ctrlKey && !e.metaKey) {
                e.preventDefault();
                if (searchResults.length === 0) {
                    hideSearch();
                    return;
                }
                selectHighlighted();
                return;
            }

            if (e.key === 'F4') {
                e.preventDefault();
                hideSearch();
                activeInput.val(typedBeforeNav);
                return;
            }
        });

        $(document).on('click', '#partSearchBox .sr-item', function() {
            const idx = $(this).data('index');
            searchIndex = idx;
            selectHighlighted();
        });

        function selectHighlighted() {

            if (searchIndex < 0 || !searchResults[searchIndex]) return;

            const item = searchResults[searchIndex];
            const tr = activeInput.closest('tr');

            const supplierId = $("#supplier_name").attr("data-ledger-id");

            tr.find('.item_name')
                .val(`${item.part_no} ${item.part_name}`)
                .data('id', item.id)
                .data('part-no', item.part_no)
                .data('hs-code', item.hs_code)
                .data('gst', item.gst_percent);

            if (item.price && parseFloat(item.price) > 0) {
                tr.find('.rate').val(item.price);
            } else {
                tr.find('.rate').val("");
            }

            tr.find('.type').val(item.type || '');


            const stock = Number(item.stock ?? 0);
            const minQty = Number(item.min_quantity ?? 0);

            if (stock <= minQty) {
                alert(
                    `⚠️ LOW STOCK WARNING\n\n` +
                    `Part: ${item.part_no}\n` +
                    `Current Stock: ${stock}\n` +
                    `Minimum Stock Warning: ${minQty}`
                );
            }

            $("#sellingPriceDisplay").text("₹ " + Number(item.price).toFixed(2));

            $("#mrpDisplay").text("₹ " + Number(item.mrp || 0).toFixed(2));

            if (supplierId) {
                $.post("{{ route('purchases.last.rate') }}", {
                    supplier_id: supplierId,
                    part_id: item.id
                }, function(res) {

                    if (res.rate !== null) {
                        tr.find('.rate').val(res.rate);
                    }
                    if (res.discount !== null) {
                        tr.find('.disc').val(res.discount);
                    }


                    calculateRow(tr);
                    calculateTotals();
                });
            } else {
                calculateRow(tr);
                calculateTotals();
            }

            hideSearch();
            tr.find('.qty').focus();
        }


        function hideSearch() {
            $('#partSearchBox').hide().empty();
            searchResults = [];
            searchIndex = -1;
            typedBeforeNav = "";
        }

        $(document).on('click', function(e) {
            if (!$(e.target).closest('#partSearchBox, .item_name').length) {
                hideSearch();
            }
        });

        $(document).on('blur', '.item_name', function() {
            setTimeout(() => {
                if (!$('#partSearchBox').is(':hover')) hideSearch();
            }, 150);
        });
    </script>

    <script>
        document.getElementById("viewSale").addEventListener("click", function() {
            window.location.href = "/sales/create";
        });

        document.getElementById("viewPurchase").addEventListener("click", function() {
            window.location.href = "/purchases/create";
        });

        document.addEventListener("keydown", function(e) {

            if (e.key === "F8") {
                e.preventDefault();
                window.location.href = "/sales/create";
            }

            if (e.key === "F9") {
                e.preventDefault();
                window.location.href = "/purchases/create";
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
    </script>

    <style>
        #partSearchBox {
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

        #partSearchBox .match {
            color: goldenrod;
            font-weight: 700;
        }

        #partSearchBox .sr-item {
            padding: 8px;
            cursor: pointer;
        }

        #partSearchBox .sr-item.active,
        #partSearchBox .sr-item:hover {
            background: #133e83 !important;
            color: #ddd;
        }
    </style>

    <script>
        $(document).on("input", ".qty, .rate, .disc", function() {
            let tr = $(this).closest("tr");
            calculateRow(tr);
            calculateTotals();
        });

        $(document).on(
            "input change",
            ".qty, .rate, .disc, .item_name, #apply_gst",
            function() {
                gstDirty = true;
            }
        );


        $(document).on("input change", "#cash_discount, #apply_gst", function() {
            calculateTotals();
        });

        $(document).on("blur", ".disc", function() {
            let val = $(this).val().replace("%", "").trim();

            if (val === "") return;

            let num = parseFloat(val);
            if (!isNaN(num)) {
                $(this).val(num + "%");
            }
        });

        $(document).on("focus", ".disc", function() {
            let val = $(this).val().replace("%", "");
            $(this).val(val);
        });


        function calculateRow(tr) {
            let qty = parseFloat(tr.find('.qty').val()) || 0;
            let rate = parseFloat(tr.find('.rate').val()) || 0;

            let discRaw = tr.find('.disc').val();
            let disc = parseFloat((discRaw || "").replace("%", "")) || 0;

            let amount = qty * rate;
            if (disc) amount = amount - (amount * disc / 100);

            tr.find('.amount').val(amount.toFixed(2));
        }

        function calculateTotals() {
            let subtotal = 0;
            let totalGst = 0;

            $('#itemsBody .item-row').each(function() {

                let rate = parseFloat($(this).find('.rate').val()) || 0;
                let amount = parseFloat($(this).find('.amount').val()) || 0;

                let rawGst = parseFloat(
                    $(this).find('.item_name').data('gst')
                ) || 0;

                let gstPercent = rawGst <= 1 ? rawGst * 100 : rawGst;

                subtotal += amount;

                if ($("#apply_gst").is(":checked") && gstPercent > 0) {
                    totalGst += (rate * gstPercent / 100);
                }
            });

            let cashDiscount = parseFloat($("#cash_discount").val()) || 0;

            let grand = $("#apply_gst").is(":checked") ?
                subtotal + totalGst - cashDiscount :
                subtotal - cashDiscount;

            if (grand < 0) grand = 0;

            let rounded = Math.round(grand);
            let roundoff = rounded - grand;

            // ---------- DISPLAY ----------
            $("#subtotal").text(subtotal.toFixed(2));
            $("#discount_total").text(cashDiscount.toFixed(2));
            $("#roundoff_total").text(roundoff.toFixed(2));
            $("#grand_total").text(rounded.toFixed(2));

            /* 🔥 GST DISPLAY LOGIC */
            if (window.IS_PURCHASE_EDIT && window.EDIT_PURCHASE_DATA && !gstDirty) {

                // First load → DB GST
                const cgst = Number(window.EDIT_PURCHASE_DATA.cgst) || 0;
                const sgst = Number(window.EDIT_PURCHASE_DATA.sgst) || 0;
                $("#gst_total").text((cgst + sgst).toFixed(2));

            } else {
                // After ANY edit → dynamic GST
                $("#gst_total").text(totalGst.toFixed(2));
            }
        }


        $(document).on("change", "#apply_gst", function() {
            calculateTotals();
        });
    </script>

    <script>
        function addRow() {
            $("#itemsBody").append(`
        <tr class="item-row">
            <td><input class="table-input item_name keynav" data-id="" data-col="0"></td>
            <td><input class="table-input qty keynav" type="text" data-col="1"></td>
            <td><input class="table-input rate keynav" type="text"  data-col="2"></td>
            <td>
    <input class="table-input type keynav" type="text" data-col="3" readonly>
</td>
            <td><input class="table-input disc keynav" type="text"  data-col="4"></td>
            <td><input class="table-input amount keynav" style="background: lightgray" readonly data-col="5"></td>
            <td><button class="del-row" style="border:none;background:red;color:white;padding:2px 6px;cursor:pointer">X</button></td>
        </tr>
    `);
            $("#itemsBody .item-row:last [data-col='0']").focus();
        }



        function deleteRow(tr) {
            let rows = $("#itemsBody .item-row");
            let rowIndex = rows.index(tr);
            let col = tr.find(".keynav:focus").data("col") ?? 0;

            tr.remove();
            calculateTotals();

            let remainingRows = $("#itemsBody .item-row");

            if (remainingRows.length === 0) {
                addRow();
                $("#itemsBody .item-row:first [data-col='0']").focus();
                return;
            }

            // Focus previous row (same column)
            if (rowIndex > 0) {
                $(remainingRows[rowIndex - 1]).find(`[data-col="${col}"]`).focus();
            } else {
                $(remainingRows[0]).find(`[data-col="${col}"]`).focus();
            }
        }


        // DELETE USING DELETE KEY
        $(document).on("keydown", ".keynav", function(e) {
            if (e.key === "Delete") {
                e.preventDefault();
                deleteRow($(this).closest("tr"));
            }
        });

        // DELETE USING X BUTTON
        $(document).on("click", ".del-row", function() {
            deleteRow($(this).closest("tr"));
        });
    </script>

    <script>
        $(document).on("keydown", ".keynav", function(e) {

            if (this.disabled) return;
            if ($("#ledgerSearchBox").is(":visible")) return;
            if ($("#partSearchBox").is(":visible")) return;
            if (e.key !== "Backspace") return;

            const el = this;

            const value = el.value || "";
            const cursorStart = el.selectionStart ?? 0;
            const cursorEnd = el.selectionEnd ?? 0;

            // ✅ NORMAL DELETE CONDITIONS
            // If text selected → allow delete
            if (cursorStart !== cursorEnd) return;

            // If cursor not at start → allow delete
            if (cursorStart > 0) return;

            // 🔥 ONLY when cursor at START and no selection
            e.preventDefault();

            const col = parseInt($(el).data("col"));
            const tr = $(el).closest("tr");
            const rows = $("#itemsBody .item-row");
            const rowIndex = rows.index(tr);

            // Move left inside row
            if (!isNaN(col) && col > 0) {
                const prev = tr.find(`[data-col="${col - 1}"]`)[0];
                if (prev) focusAtStart(prev);
                return;
            }

            // Move to previous row
            if (!isNaN(col) && col === 0 && rowIndex > 0) {
                const prevRow = $(rows[rowIndex - 1]);
                const prev = prevRow.find(`[data-col="3"]`)[0];
                if (prev) focusAtStart(prev);
                return;
            }

        });
    </script>


    <script>
        (function() {

            const isAdmin = "{{ auth()->user()->user_role }}" === "admin";
            const storeSelected = "{{ session('store_id') }}";

            if (!isAdmin || storeSelected) return;

            const store = document.getElementById("store_selector");
            if (!store) return;

            // Force focus initially
            setTimeout(() => {
                store.focus();
            }, 0);

            // Lock focus to store selector
            document.addEventListener(
                "focusin",
                function(e) {

                    if (e.target !== store) {
                        e.stopImmediatePropagation();

                        setTimeout(() => {
                            store.focus();
                        }, 0);
                    }

                },
                true
            );

        })();


        $(document).on("keydown",
            ".keynav,#store_selector, #reference_no, #supplier_name, #purchase_date, #cash_credit,  #cash_discount, #btnSave, #narration",
            function(e) {

                if (e.key === "Backspace") {



                    if ($("#ledgerSearchBox").is(":visible")) return;
                    if ($("#partSearchBox").is(":visible")) return;
                    if ($(".modal.show").length) return;

                    const el = this;

                    if (el.id === "btnSave") {
                        e.preventDefault();
                        focusAtStart($("#cash_discount")[0]);
                        return;
                    }


                    // If focused by mouse → allow normal delete
                    if (FOCUS_BY_MOUSE) return;

                    // If text selected → allow normal delete
                    if (el.selectionStart !== el.selectionEnd) return;

                    const value = el.value;

                    // ✅ IMPORTANT FIX:
                    // If cursor NOT at start → normal backspace
                    if (value && el.selectionStart > 0) {
                        return;
                    }

                    // Only when cursor is at START
                    if (el.selectionStart === 0) {

                        e.preventDefault();

                        // 🔥 If backspacing from item_name (col 0) on an EMPTY row → delete that row first
                        const $el = $(el);
                        if ($el.hasClass("item_name") && $el.val().trim() === "") {
                            const $tr = $el.closest(".item-row");
                            const $rows = $("#itemsBody .item-row");

                            if ($rows.length > 1) {
                                const rowIndex = $rows.index($tr);
                                $tr.remove();
                                calculateTotals();

                                const $remaining = $("#itemsBody .item-row");
                                const targetRow = $remaining.eq(Math.max(0, rowIndex - 1));
                                const target = targetRow.find('[data-col="5"]')[0];
                                if (target) {
                                    target.focus();
                                    target.setSelectionRange(0, 0);
                                }
                                return;
                            }
                        }

                        const fields = formFields().toArray();

                        $("#itemsBody .item-row").each(function() {
                            $(this).find(".keynav").each(function() {
                                fields.push(this);
                            });
                        });

                        fields.push(document.querySelector("#cash_discount"));

                        const index = fields.indexOf(el);

                        if (index > 0) {
                            focusAtStart(fields[index - 1]);
                        }
                    }

                    return;
                }


                if ($("#ledgerSearchBox").is(":visible") && $(this).attr("id") === "supplier_name") {
                    return;
                }

                if ($("#partSearchBox").is(":visible") && $(this).hasClass("item_name")) return;

                const input = $(this);
                const col = input.data("col");
                const isGrid = col !== undefined;
                const tr = input.closest("tr");
                const rows = $("#itemsBody .item-row");
                const rowIndex = rows.index(tr);
                const totalCols = 5;



                if (e.key === "Enter" && !e.ctrlKey && !e.metaKey) {
                    e.preventDefault();

                    if ($("#partSearchBox").is(":visible") && $(this).hasClass("item_name")) return;

                    if (!isGrid) {

                        if (this.id === "cash_discount") {
                            $("#btnSave").focus();
                            return;
                        }

                        const fields = formFields();
                        const idx = fields.index(this);

                        if (idx < fields.length - 1) {
                            fields.eq(idx + 1).focus();
                        } else {
                            $("#itemsBody .item-row:first [data-col='0']").focus();
                        }
                    } else {

                        const rows = $("#itemsBody .item-row");
                        const rowIndex = rows.index(tr);
                        const isLastRow = rowIndex === rows.length - 1;

                        const itemInput = tr.find(".item_name");
                        const partId = itemInput.data("id");
                        const typedText = itemInput.val().trim();

                        if (
                            isLastRow &&
                            col === 0 &&
                            !partId &&
                            typedText === ""
                        ) {
                            tr.remove();

                            if ($("#itemsBody .item-row").length === 0) {
                                addRow();
                            }

                            calculateTotals();

                            $("#cash_discount").focus();
                            return;
                        }


                        if ($(this).hasClass("item_name")) {

                            if (typedText === "") {
                                focusAtStart(itemInput[0]);
                                return;
                            }

                            // Manual entry allowed
                            if (!partId && typedText !== "") {
                                itemInput.data("id", null);
                            }
                        }

                        if (col < totalCols - 1) {

                            focusAtStart(
                                tr.find(`[data-col="${col + 1}"]`)[0]
                            );

                        } else {

                            addRow();

                            focusAtStart(
                                $("#itemsBody .item-row:last [data-col='0']")[0]
                            );
                        }
                    }
                }

            });

        function formFields() {
            return $(
                "#store_selector_input, #reference_no, #purchase_date, #supplier_name, #supplier_whatsapp, #cash_credit_input"
            );
        }
    </script>

    <script>
        $(document).on("keydown", "#cash_credit", function(e) {

            const select = this;
            const options = select.options;
            let index = select.selectedIndex;

            // 🔽 OPEN + MOVE DOWN
            if (e.key === "ArrowDown") {
                e.preventDefault();
                index = Math.min(options.length - 1, index + 1);
                select.selectedIndex = index;
                return;
            }

            // 🔼 MOVE UP
            if (e.key === "ArrowUp") {
                e.preventDefault();
                index = Math.max(0, index - 1);
                select.selectedIndex = index;
                return;
            }

            // ✅ CONFIRM & GO TO ITEMS
            if (e.key === "Enter") {
                e.preventDefault();

                // jump to first item row
                setTimeout(() => {
                    $("#itemsBody .item-row:first .item_name").focus();
                }, 0);

                return;
            }

            // ⛔ BLOCK SPACE opening browser dropdown
            if (e.key === " ") {
                e.preventDefault();
            }
        });
    </script>


    <script>
        function savePurchase() {

            let items = [];

            $("#itemsBody .item-row").each(function() {

                const itemName = $(this).find(".item_name").val().trim();
                if (itemName === "") return;

                items.push({
                    part_id: $(this).find(".item_name").data("id") ?? null,
                    part_name: $(this).find(".item_name").val(),
                    part_no: $(this).find(".item_name").data("part-no") || null,
                    hs_code: $(this).find(".item_name").data("hs-code") || null,
                    qty: $(this).find(".qty").val(),
                    rate: $(this).find(".rate").val(),
                    type: $(this).find('.type').val(),
                    disc_percent: parseFloat($(this).find(".disc").val()) || 0,
                });
            });

            if (items.length === 0) {
                alert("Add at least one item");
                return;
            }

            let payload = {
                supplier_id: $("#supplier_name").data("ledger-id") || null,
                supplier_name: $("#supplier_name").val(),
                purchase_date: $("#purchase_date").val(),
                reference_no: $("#reference_no").val(),
                narration: $("#narration").val(),
                cash_credit: $("#cash_credit").val(),
                cash_discount: parseFloat($("#cash_discount").val()) || 0,
                apply_gst: $("#apply_gst").is(":checked") ? 1 : 0,
                items: items
            };

            $.ajax({
                url: "{{ route('purchases.save') }}",
                type: "POST",
                data: payload,

                success: function(res) {

                    if (!res.success) {
                        alert(res.message || "Save failed");
                        return;
                    }

                    /* ---------- SUCCESS MODAL ---------- */
                    $("#modalInvoiceNo").text(res.invoice_no);
                    $("#btnPreview").data("id", res.purchase_id);
                    $("#btnPrint").data("id", res.purchase_id);
                    $("#btnWhatsApp").data("id", res.purchase_id);

                    new bootstrap.Modal(
                        document.getElementById("purchaseSuccessModal")
                    ).show();

                    /* ---------- RESET FORM (NO RELOAD) ---------- */

                    // reference & discounts
                    $("#reference_no").val("");
                    $("#cash_discount").val(0);
                    $("#apply_gst").prop("checked", false);

                    // supplier
                    $("#supplier_name").val("").removeAttr("data-ledger-id");
                    $("#supplier_whatsapp").val("");
                    $("#supplier_balance").text("0.00 Cr");

                    // items table (fresh row)
                    $("#itemsBody").html(`
                <tr class="item-row">
                    <td><input class="table-input item_name keynav" data-id="" data-col="0"></td>
                    <td><input class="table-input qty keynav" type="text" data-col="1"></td>
                    <td><input class="table-input rate keynav" type="text" data-col="2"></td>
                    <td><input class="table-input disc keynav" type="text" data-col="3"></td>
                    <td><input class="table-input amount keynav" style="background: lightgray" readonly data-col="4"></td>
                    <td>
                        <button class="del-row"
                            style="border:none;background:red;color:white;padding:2px 6px;cursor:pointer">
                            X
                        </button>
                    </td>
                </tr>
            `);

                    // totals
                    $("#subtotal, #gst_total, #discount_total, #roundoff_total").text("0.00");
                    $("#grand_total").text("0.00");

                    // next invoice number
                    $.get("{{ route('purchases.next.invoice') }}", function(res) {
                        $("#invoice_no").val(res.invoice_no);
                    });

                    // focus (Tally style)
                    $("#supplier_name").focus();
                },

                error: function(err) {
                    console.error(err);
                    alert("ERROR ▶ " + (err.responseJSON?.message || "Something went wrong"));
                }
            });
        }


        let skipPurchaseReloadOnClose = false;

        $(document).ready(function() {
            $("#purchaseSuccessModal").on("hidden.bs.modal", function() {
                if (window.IS_PURCHASE_EDIT && !skipPurchaseReloadOnClose) {
                    location.reload();
                }
                skipPurchaseReloadOnClose = false;
            });
        });

        $(document).on("click", "#btnPreview", function() {
            let id = $(this).data("id");
            skipPurchaseReloadOnClose = true;
            bootstrap.Modal.getInstance(document.getElementById("purchaseSuccessModal"))?.hide();
            $("#invoicePreviewFrame").attr("src", `/purchases/${id}`);
            new bootstrap.Modal(document.getElementById("invoicePreviewModal")).show();
        });

        $(document).on("click", "#btnPrint", function() {
            let id = $(this).data("id");
            skipPurchaseReloadOnClose = true;
            bootstrap.Modal.getInstance(document.getElementById("purchaseSuccessModal"))?.hide();
            $("#invoicePreviewFrame").attr("src", `/purchases/${id}`);
            new bootstrap.Modal(document.getElementById("invoicePreviewModal")).show();
        });

        // print
        function printPurchasePreviewA4() {
            const frame = document.getElementById('invoicePreviewFrame');
            frame.contentWindow.focus();
            frame.contentWindow.print();
        }

        function printPurchasePreviewThermal() {
            const frame = document.getElementById('invoicePreviewFrame');
            const src = frame.src;
            const id = src.match(/\/purchases\/(\d+)/)?.[1];
            if (!id) return;

            frame.src = '/purchase-invoice/' + id + '/thermal';

            frame.onload = function() {
                frame.contentWindow.focus();
                frame.contentWindow.print();
                frame.onload = null;

                frame.contentWindow.onafterprint = function() {
                    frame.src = '/purchases/' + id;
                };
            };
        }

        // WHATSAPP
        $(document).on("click", "#btnWhatsApp", function() {
            let id = $(this).data("id");

            $.get(`/purchases/${id}/whatsapp-url`, function(res) {
                window.open(res.url, "_blank");
            });
        });


        $(document).on("click", "#btnSave", function() {
            savePurchase();
        });

        $(document).on("keydown", "#btnSave", function(e) {
            if (e.key === "Enter" || e.key === " ") {
                e.preventDefault();
                savePurchase();
            }
        });
    </script>

    <script>
        $(document).ready(function() {

            if (window.IS_PURCHASE_EDIT) return;

            $.get("{{ route('purchases.next.invoice') }}", function(res) {
                $("#invoice_no").val(res.invoice_no);
            });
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

                window.location.href = "/purchases";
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

                window.location.href = "/purchases/view";
            }

        });

        function safeRedirect(url) {
            if ($("#ledgerSearchBox").is(":visible") || $("#partSearchBox").is(":visible")) {
                $("#ledgerSearchBox").hide();
                $("#partSearchBox").hide();
                return;
            }

            window.location.href = url;
        }

        // CLICK: Open Add Ledger (same as F1)
        $(document).on("click", "#addLedgerBtn", function() {
            $("#addLedgerModal").modal("show");
        });

        // CLICK: Open Add Part (same as F2)
        $(document).on("click", "#addPartBtn", function() {
            $("#addPartModal").modal("show");
        });

        // CLICK: Save (same as F3)
        $(document).on("keydown", function(e) {
            if (e.key === "F3") {
                e.preventDefault();
                $("#btnSave").trigger("click");
            }
        });


        $(document).on("click", "#exitBtn", function() {
            safeRedirect("/purchases");
        });

        $(document).on("click", "#viewModeBtn", function() {
            safeRedirect("/purchases/view");
        });

        $(document).on("click", "#viewPayment", function() {
            safeRedirect("/payment-voucher");
        });

        $(document).on("click", "#viewStock", function() {
            safeRedirect("/stock-transfer");
        });
    </script>

    {{-- js reset --}}
    <script>
        $(document).ready(function() {

            if (window.IS_PURCHASE_EDIT) return;

            $("#itemsBody .item-row:first .item_name").val("").removeData();
            $("#itemsBody .item-row:first .qty").val("");
            $("#itemsBody .item-row:first .rate").val("");
            $("#itemsBody .item-row:first .disc").val("");
            $("#itemsBody .item-row:first .amount").val("");
            $(" .cash_discount").val("");

            // Clear customer fields
            $("#supplier_name").val("").removeAttr("data-ledger-id");
            $("#supplier_whatsapp").val("");
        });
    </script>

    <script>
        $(document).ready(function() {

            $('#addPartModal').on('shown.bs.modal', function() {

                // 🔥 DO NOT RESET WHEN EDITING
                if (PART_EDIT_MODE) {
                    $("#size").focus();
                    return;
                }

                const form = $('#partForm');

                form[0].reset();
                form.find('.is-invalid').removeClass('is-invalid');

                $('#part_add_suggestions').hide();
                $('#suggestions-table-body').empty();

                $("#opening_stock").val('');
                $("#currentStockDisplay").text('0');
                $("#opening_store_input").val('');
                if ($("#opening_store_id").attr("type") === "hidden" &&
                    "{{ auth()->user()->user_role }}" === "admin") {
                    $("#opening_store_id").val('');
                }

                $("#size").focus();
            });

            $('#addPartModal').on('hidden.bs.modal', function() {

                PART_EDIT_MODE = false;
                EDIT_PART_ID = null;

                $("#addPartModalLabel").text("Add New Part");
                $("#savePartBtn").text("Save");
            });


        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>

    <script>
        document.addEventListener("keydown", function(e) {

            if (e.key === "F1") {
                e.preventDefault();

                $("#ledgerSearchBox").hide();
                $("#partSearchBox").hide();

                //  Purchase always returns to supplier_name
                returnFocusTarget = document.getElementById("supplier_name");

                $("#addLedgerModal").modal("show");
                return;
            }


            if (e.key === "F2") {
                e.preventDefault();

                $("#ledgerSearchBox").hide();
                $("#partSearchBox").hide();

                const active = document.activeElement;

                if (active && $(active).closest(".item-row").length) {
                    const tr = $(active).closest(".item-row")[0];

                    partReturnContext.input = tr.querySelector(".item_name");
                    partReturnContext.row = tr;
                } else {
                    partReturnContext.input =
                        document.querySelector("#itemsBody .item-row:last .item_name");
                    partReturnContext.row = partReturnContext.input?.closest("tr");
                }

                returnFocusTarget = partReturnContext.input;

                $("#addPartModal").modal("show");
                return;
            }


            // Alt + C shortcut
            if (e.altKey && e.key.toLowerCase() === "c") {
                e.preventDefault();

                let active = document.activeElement;
                if (!active) return;

                if (
                    active.classList.contains("ledger_input") ||
                    active.id === "supplier_name" ||
                    active.id === "supplier_whatsapp"
                ) {
                    $("#addLedgerModal").modal("show");
                    return;
                }

                if (
                    active.classList.contains("item_name") ||
                    active.classList.contains("qty") ||
                    active.classList.contains("rate") ||
                    active.classList.contains("disc") ||
                    active.classList.contains("amount")
                ) {
                    $("#addPartModal").modal("show");
                    return;
                }
            }

            // Alt + g gst toggle
            if (e.altKey && e.key.toLowerCase() === "g") {
                e.preventDefault();

                const gstBox = $("#apply_gst");

                if (gstBox.length === 0) return;

                gstBox.prop("checked", !gstBox.prop("checked")).trigger("change");
            }

        });

        // Auto-focus when modals open
        $('#addLedgerModal').on('shown.bs.modal', function() {
            $('#ledger_name').focus();
        });

        $('#addPartModal').on('shown.bs.modal', function() {
            $('#brand_name').focus();
        });
    </script>

    <script>
        // ledger modal close
        $('#addLedgerModal').on('hidden.bs.modal', function() {

            $("#ledgerSearchBox").hide();

            if (returnFocusTarget) {
                returnFocusTarget.focus();
                returnFocusTarget = null;
                return;
            }

            $("#supplier_name").focus();
        });

        // part modal close
        $('#addPartModal').on('hidden.bs.modal', function() {

            $("#partSearchBox").hide();

            if (returnFocusTarget) {
                returnFocusTarget.focus();
                returnFocusTarget = null;
                partReturnContext = {
                    input: null,
                    row: null
                };
                return;
            }

            $("#itemsBody .item-row:last .item_name").focus();
        });
    </script>

    {{-- part model keyboard navigation --}}
    <script>
        $(document).on("keydown", "#addLedgerModal input, #addLedgerModal select", function(e) {

            let inputs = $("#addLedgerModal input, #addLedgerModal select");
            let index = inputs.index(this);

            // ✅ FORCE: GST → SAVE
            if (e.key === "Enter" && this.name === "gstin_uin") {
                e.preventDefault();
                $("#saveBtnLedger").focus(); // move cursor to Save
                return;
            }

            // ENTER → next field
            if (e.key === "Enter") {
                e.preventDefault();

                if (index < inputs.length - 1) {
                    inputs.eq(index + 1).focus();
                } else {
                    $("#saveBtnLedger").focus(); // last field → Save
                }
            }

            // ARROW DOWN → next field
            if (e.key === "ArrowDown") {
                e.preventDefault();
                if (index < inputs.length - 1) {
                    focusAtStart(inputs.eq(index + 1)[0]);
                }
            }

            // ARROW UP → previous field
            if (e.key === "ArrowUp") {
                e.preventDefault();
                if (index > 0) {
                    focusAtStart(inputs.eq(index - 1)[0]);
                }
            }
        });


        $(document).on("keydown", function(e) {
            if (e.key === "Escape") {
                if ($("#addLedgerModal").hasClass("show")) {
                    $("#addLedgerModal").modal("hide");
                }
            }
        });
    </script>

    <script>
        function closeAllDropdowns() {
            $("#categoryBox, #groupBox, #stateBox, #cityBox").hide();
        }
        $(document).on(
            "keydown",
            "#addLedgerModal input, #addLedgerModal select, #saveBtnLedger",
            function(e) {

                if (!$("#addLedgerModal").hasClass("show")) return;
                if (e.key !== "Backspace") return;

                const el = this;

                const fields = $("#addLedgerModal input, #addLedgerModal select, #saveBtnLedger");
                const index = fields.index(this);

                // If on Save button → go back to last field
                if (this.id === "saveBtnLedger") {
                    e.preventDefault();
                    fields.eq(fields.length - 2).focus();
                    return;
                }

                const value =
                    this.tagName === "SELECT" ?
                    this.value :
                    $(this).val();

                // If typing inside field (not at start) → normal backspace
                if (value && value.length > 0 && el.selectionStart > 0) {
                    return;
                }

                if (index <= 0) return;

                e.preventDefault();

                const prev = fields.eq(index - 1)[0];
                if (prev) {
                    prev.focus();

                    if (prev.tagName === "INPUT" || prev.tagName === "TEXTAREA") {
                        prev.setSelectionRange(0, 0);
                    }
                }
            }
        );

        $(document).on("focus", "#addLedgerModal input, #addLedgerModal select", function() {
            closeAllDropdowns();
        });
    </script>


    <script>
        // cursor placement end helper function
        function focusAtEnd(el) {
            el.focus();

            if (el.type === "number") {
                const val = el.value;
                el.value = "";
                el.value = val;
                return;
            }

            const len = el.value.length;
            el.setSelectionRange(len, len);
        }
    </script>

    <script></script>

    <script>
        // ledger form submit handler

        // 🔥 STOP ENTER SUBMIT FROM STATE & CITY (IMPORTANT FIX)
        $(document).on("keydown", "#ledgerForm input", function(e) {
            if (e.key === "Enter") {
                e.preventDefault(); // ❌ stop accidental submit
            }
        });

        $("#ledgerForm").on("submit", function(e) {

            // 🔥 CRITICAL FIX (same as sales)
            if (
                document.activeElement &&
                (
                    document.activeElement.id === "state_input" ||
                    document.activeElement.id === "city_input"
                )
            ) {
                e.preventDefault();
                return false;
            }

            e.preventDefault();

            const isEdit = LEDGER_EDIT_MODE && EDIT_LEDGER_ID;

            const url = isEdit ?
                `/ledgers/${EDIT_LEDGER_ID}` :
                "{{ route('transaction.ledgers.store') }}";

            let formData = $(this).serialize();

            // METHOD SPOOFING FOR UPDATE
            if (isEdit) {
                formData += "&_method=PUT";
            }

            $.ajax({
                url: url,
                method: "POST",
                data: formData,
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },

                success: function() {

                    $("#addLedgerModal").modal("hide");

                    const ledgerName = $("#ledger_name").val().trim();
                    if (!ledgerName) return;

                    $.post("{{ route('purchases.ledger.search') }}", {
                        q: ledgerName
                    }, function(res) {

                        if (!res || !res.length) return;

                        const ledger = res[0];

                        // ===== PURCHASE CONTEXT =====
                        if ($("#supplier_name").length) {

                            $("#supplier_name")
                                .val(ledger.name)
                                .attr("data-ledger-id", ledger.id);

                            $("#supplier_whatsapp").val(ledger.mobile_no ?? "");
                            $("#supplier_balance").text(ledger.balance ?? "0.00 Cr");

                            setTimeout(() => {
                                const el = $("#supplier_whatsapp")[0];
                                if (el) {
                                    el.focus();
                                    el.setSelectionRange(0, 0);
                                }
                            }, 0);
                        }

                        // ===== SALES SAFE FALLBACK =====
                        if ($("#customer_name").length) {

                            $("#customer_name")
                                .val(ledger.name)
                                .attr("data-ledger-id", ledger.id);

                            $("#customer_whatsapp").val(ledger.mobile_no ?? "");
                            $("#customer_balance").text(ledger.balance ?? "0.00 Dr");
                        }

                    });

                    // RESET EDIT MODE
                    LEDGER_EDIT_MODE = false;
                    EDIT_LEDGER_ID = null;

                    $("#addLedgerModalLabel").text("Add New Ledger");
                    $("#saveBtnLedger").text("Save Ledger");
                },

                error: function(xhr) {
                    console.error(xhr);
                    alert(
                        xhr.responseJSON?.message ||
                        JSON.stringify(xhr.responseJSON?.errors) ||
                        "Ledger save failed"
                    );
                }
            });
        });

        // ctrl + enter
        // ctrl + enter
        document.addEventListener("keydown", function(e) {

            if ((e.ctrlKey || e.metaKey) && e.key === "Enter") {
                e.preventDefault();
                e.stopImmediatePropagation();

                /* PART SEARCH BOX ACTIVE */
                if ($("#partSearchBox").is(":visible")) {

                    if (searchIndex < 0 || !searchResults[searchIndex]) return;

                    const partId = searchResults[searchIndex].id;
                    if (!partId) return;

                    const active = document.activeElement;
                    if (active && $(active).closest(".item-row").length) {
                        const tr = $(active).closest(".item-row")[0];
                        partReturnContext.input = tr.querySelector(".item_name");
                        partReturnContext.row = tr;
                    }

                    $("#partSearchBox").hide();
                    openPartEdit(partId);
                    return;
                }

                /* LEDGER SEARCH BOX ACTIVE */
                if ($("#ledgerSearchBox").is(":visible")) {

                    if (ledIndex < 0 || !ledSearch[ledIndex]) return;

                    const ledgerId = ledSearch[ledIndex].id;
                    if (!ledgerId) return;

                    $("#ledgerSearchBox").hide();
                    openLedgerEdit(ledgerId);
                    return;
                }

                /* EDIT PART (GRID, ALREADY SELECTED) */
                const active = document.activeElement;
                if (active && $(active).hasClass("item_name")) {

                    const partId = $(active).data("id");
                    if (!partId) return;

                    const tr = $(active).closest(".item-row")[0];
                    partReturnContext.input = tr.querySelector(".item_name");
                    partReturnContext.row = tr;

                    $("#partSearchBox").hide();
                    openPartEdit(partId);
                    return;
                }

                /* EDIT LEDGER (CUSTOMER/SUPPLIER FIELD) */
                if (active && (active.id === "supplier_name" || $(active).hasClass("ledger_input"))) {

                    const ledgerId = $("#supplier_name").attr("data-ledger-id");
                    if (!ledgerId) return;

                    openLedgerEdit(ledgerId);
                    return;
                }
            }

        });


        // part form submit handler
        $("#partForm").on("submit", function(e) {
            e.preventDefault();

            const isEdit = PART_EDIT_MODE && EDIT_PART_ID;

            const url = isEdit ?
                `/transaction/parts/update/${EDIT_PART_ID}` :
                "{{ route('transaction.parts.store') }}";


            let formData = $(this).serialize();



            $.ajax({
                url: url,
                type: "POST",
                data: formData,
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },

                success: function(res) {

                    const part = res;

                    $("#addPartModal").modal("hide");

                    if (part && partReturnContext.input) {

                        const $input = $(partReturnContext.input);
                        const $tr = $(partReturnContext.row);

                        // Fill item row
                        $input
                            .val(part.part_no + " " + part.part_name)
                            .data("id", part.id)
                            .data("part-no", part.part_number)
                            .data("hs-code", part.hsn_code)
                            .data("gst", part.gst_percent);

                        // Fill rate
                        $tr.find(".rate").val(part.price || 0);

                        // ✅ UNIT FIX (ADD THIS)
                        const unitMap = {
                            1: 'PCS',
                            2: 'MTR',
                            3: 'LTR'
                        };

                        $tr.find(".type").val(unitMap[part.type]);

                        // Update selling & mrp display
                        $("#sellingPriceDisplay").text("₹ " + Number(part.selling_price || 0).toFixed(
                            2));
                        $("#mrpDisplay").text("₹ " + Number(part.mrp || 0).toFixed(2));

                        calculateRow($tr);
                        calculateTotals();

                        // Move to qty
                        setTimeout(() => {
                            $tr.find(".qty").focus();
                        }, 100);
                    }

                    // Reset edit mode
                    PART_EDIT_MODE = false;
                    EDIT_PART_ID = null;

                    $("#addPartModalLabel").text("Add New Part");
                    $("#savePartBtn").text("Save");

                    // Clear return context
                    partReturnContext = {
                        input: null,
                        row: null
                    };
                },

                error: function(xhr) {
                    alert(
                        xhr.responseJSON?.message ||
                        JSON.stringify(xhr.responseJSON?.errors) ||
                        "Part update failed"
                    );
                }
            });
        });
    </script>


    <script>
        function resetTransactionForm(type = "purchase") {

            // ---- COMMON ----
            $("#reference_no").val("");
            $("#cash_discount").val(0);
            $("#apply_gst").prop("checked", false);

            // ---- LEDGER / PARTY ----
            if (type === "purchase") {
                $("#supplier_name").val("").removeAttr("data-ledger-id");
                $("#supplier_whatsapp").val("");
                $("#supplier_balance").text("0.00 Cr");
            } else {
                $("#customer_name").val("").removeAttr("data-ledger-id");
                $("#customer_whatsapp").val("");
                $("#customer_balance").text("0.00 Cr");
            }

            // ---- ITEMS ----
            $("#itemsBody").html(`
                <tr class="item-row">
                    <td><input class="table-input item_name keynav" data-id="" data-col="0"></td>
                    <td><input class="table-input qty keynav" type="number" data-col="1"></td>
                    <td><input class="table-input rate keynav" type="number" data-col="2"></td>
                    <td><input class="table-input disc keynav" type="number" data-col="3"></td>
                    <td><input class="table-input amount keynav" readonly data-col="4"></td>
                    <td><button class="del-row">X</button></td>
                </tr>
            `);

            // ---- TOTALS ----
            $("#subtotal, #gst_total, #discount_total, #roundoff_total").text("0.00");
            $("#grand_total").text("0.00");

            // ---- FOCUS ----
            if (type === "purchase") {
                $("#supplier_name").focus();
            } else {
                $("#customer_name").focus();
            }
        }
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const numberInput = document.querySelector('input[name="number"]');
            const errorMessage = document.getElementById("number-error");
            const partId = "{{ $part->id ?? '' }}";

            numberInput.addEventListener("blur", function() {
                const partNumber = numberInput.value.trim();
                console.log("Blur triggered. Part number entered:", partNumber);

                if (partNumber === "") {
                    errorMessage.classList.add("d-none");
                    numberInput.classList.remove("is-invalid");
                    return;
                }

                fetch("{{ route('parts.checkNumber') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        body: JSON.stringify({
                            number: partNumber,
                            id: partId
                        })
                    })

                    .then(response => response.json())
                    .then(data => {
                        console.log("Response from server:", data);

                        if (data.exists) {
                            errorMessage.textContent = "Part number already exists.";
                            errorMessage.style.display = "block";
                            numberInput.classList.add("is-invalid");
                            numberInput.scrollIntoView({
                                behavior: "smooth",
                                block: "center"
                            });
                        } else {
                            errorMessage.textContent = "";
                            errorMessage.style.display = "none";
                            numberInput.classList.remove("is-invalid");
                        }
                    })

                    .catch(error => {
                        console.error("Fetch error:", error);
                    });
            });
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const input = document.getElementById("number");
            const saveBtn = document.getElementById("savePartBtn");
            const feedback = input.closest(".mb-3").querySelector(".invalid-feedback");

            let timer;

            input.addEventListener("input", function() {

                const value = this.value.trim();
                clearTimeout(timer);

                if (value.length < 2) {
                    input.classList.remove("is-invalid");
                    feedback.style.display = "none";
                    saveBtn.disabled = false;
                    return;
                }

                timer = setTimeout(() => {

                    fetch(`/check-part-number?part_number=${encodeURIComponent(value)}`)
                        .then(res => res.json())
                        .then(data => {

                            if (data.exists) {
                                input.classList.add("is-invalid");
                                feedback.style.display = "block"; // 🔥 FORCE SHOW
                                saveBtn.disabled = true;
                            } else {
                                input.classList.remove("is-invalid");
                                feedback.style.display = "none";
                                saveBtn.disabled = false;
                            }

                        })
                        .catch(err => console.error(err));

                }, 300);

            });

        });
    </script>





    <script>
        $(document).ready(function() {

            let brandIndex = -1;

            function loadBrands(query = "") {
                $.ajax({
                    url: "{{ route('get.brand.suggestions') }}",
                    type: "GET",
                    data: {
                        query: query
                    },
                    success: function(data) {

                        const box = $("#brandList");
                        box.empty();
                        brandIndex = -1;

                        if (!data.length) {
                            box.hide();
                            return;
                        }

                        data.forEach((brand, i) => {
                            box.append(
                                `<a href="#" class="list-group-item list-group-item-action brand-item" data-index="${i}">${brand}</a>`
                            );

                        });

                        box.show();
                    }
                });
            }

            function highlightBrand() {
                const items = $("#brandList .brand-item");
                items.removeClass("active");

                if (brandIndex >= 0) {
                    const active = items.eq(brandIndex);
                    active.addClass("active");
                    active[0].scrollIntoView({
                        block: "nearest"
                    });
                }
            }

            // 🔹 Typing
            $("#size").on("keyup", function(e) {

                if (["ArrowDown", "ArrowUp", "Enter"].includes(e.key)) return;

                const query = $(this).val();
                if (query.length > 0) {
                    loadBrands(query);
                } else {
                    $("#brandList").hide();
                }
            });

            // 🔹 KEYBOARD CONTROL
            $("#size").on("keydown", function(e) {

                const box = $("#brandList");
                if (!box.is(":visible")) return;

                // 🚫 STOP GLOBAL NAVIGATION
                e.stopImmediatePropagation();

                const items = box.find(".brand-item");
                if (!items.length) return;

                if (e.key === "ArrowDown") {
                    e.preventDefault();
                    brandIndex = Math.min(items.length - 1, brandIndex + 1);
                    highlightBrand();
                }

                if (e.key === "ArrowUp") {
                    e.preventDefault();
                    brandIndex = Math.max(0, brandIndex - 1);
                    highlightBrand();
                }

                if (e.key === "Enter") {
                    e.preventDefault();

                    if (brandIndex >= 0) {
                        $("#size").val(items.eq(brandIndex).text().trim());
                        box.hide();

                        // move to next field
                        setTimeout(() => {
                            $("#number").focus();
                        }, 0);
                    }
                }
            });

            // 🔹 Click icon
            $(".dropdown-icon").on("click", function(e) {
                e.stopPropagation();
                loadBrands("");
            });

            // 🔹 Click select
            $(document).on("click", ".brand-item", function(e) {
                e.preventDefault();
                $("#size").val($(this).text().trim());
                $("#brandList").hide();
                $("#number").focus();
            });


            // 🔹 Click outside close
            $(document).on("click", function(e) {
                if (!$(e.target).closest("#size, #brandList, .dropdown-icon").length) {
                    $("#brandList").hide();
                }
            });

        });
    </script>

    <script>
        // Part number suggestion list
        document.addEventListener('DOMContentLoaded', function() {
            const input = document.getElementById('number');
            const suggestionsBox = document.getElementById('part_add_suggestions');
            const suggestionsTable = document.getElementById('suggestions-table-body');

            if (!input || !suggestionsBox) return;

            input.addEventListener('keyup', function() {
                const query = this.value;

                if (query.length > 1) {
                    fetch(`/parts/suggest?query=${encodeURIComponent(query)}`)
                        .then(res => res.json())
                        .then(data => {
                            suggestionsTable.innerHTML = '';
                            if (data.length) {
                                data.forEach(part => {
                                    const row = document.createElement('tr');
                                    row.innerHTML =
                                        `<td style="padding: 5px; cursor: pointer;">${part.number}</td>`;
                                    row.addEventListener('click', () => {
                                        input.value = part.number;
                                        suggestionsBox.style.display = 'none';
                                    });
                                    suggestionsTable.appendChild(row);
                                });
                                suggestionsBox.style.display = 'block';
                            } else {
                                suggestionsBox.style.display = 'none';
                            }
                        });
                } else {
                    suggestionsBox.style.display = 'none';
                }
            });

            input.addEventListener('blur', function() {
                setTimeout(() => {
                    suggestionsBox.style.display = 'none';
                }, 150);
            });

            document.addEventListener('click', (e) => {
                if (!suggestionsBox.contains(e.target) && e.target !== input) {
                    suggestionsBox.style.display = 'none';
                }
            });
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {

            if (!window.IS_PURCHASE_EDIT || !window.EDIT_PURCHASE_DATA) return;

            const p = window.EDIT_PURCHASE_DATA;

            const stores = @json($stores);

            const store = stores.find(
                s => Number(s.id) === Number(p.store_id)
            );

            if (store) {

                $("#store_selector").val(store.id);
                $("#store_selector_input").val(store.name);

            }

            /* ---------- BASIC HEADER ---------- */
            $("#invoice_no").val(p.invoice_no);
            $("#reference_no").val(p.reference_no);
            $("#purchase_date").val(p.purchase_date);

            if (p.supplier) {
                $("#supplier_name")
                    .val(p.supplier.name)
                    .attr("data-ledger-id", p.supplier.id);

                $("#supplier_whatsapp").val(p.supplier.mobile_no ?? "");
                $("#supplier_balance").text((p.supplier.balance ?? 0) + " Cr");
            }

            /* ---------- ITEMS ---------- */
            let rows = "";

            p.items.forEach(item => {
                rows += `
    <tr class="item-row">
        <td>
            <input class="table-input item_name keynav"
                value="${item.part_number ? item.part_number + ' ' : ''}${item.part_name}"
                data-id="${item.part_id}"
                data-part-no="${item.part_number ?? ''}"
                data-hs-code="${item.hs_code ?? ''}"
                data-gst="${item.gst_percent ?? ''}"
                data-col="0">
        </td>
        <td><input class="table-input qty keynav" value="${item.qty}" data-col="1"></td>
        <td><input class="table-input rate keynav" value="${item.rate}" data-col="2"></td>
        <td><input class="table-input disc keynav" value="${item.type ?? 0}" data-col="3"></td>
        <td><input class="table-input disc keynav" value="${item.discount_percent ?? 0}" data-col="3"></td>
        <td><input class="table-input amount keynav" value="${item.line_total}" data-col="4" readonly></td>
        <td>
            <button class="del-row"
                style="border:none;background:red;color:white;padding:2px 6px">X</button>
        </td>
    </tr>`;
            });


            $("#itemsBody").html(rows);

            /* ---------- TOTALS (FROM DB ONLY) ---------- */
            $("#subtotal").text(Number(p.subtotal).toFixed(2));
            $("#discount_total").text(Number(p.cash_discount ?? 0).toFixed(2));

            const cgst = Number(p.cgst ?? 0);
            const sgst = Number(p.sgst ?? 0);

            $("#gst_total").text((cgst + sgst).toFixed(2));
            $("#roundoff_total").text(Number(p.roundoff ?? 0).toFixed(2));
            $("#grand_total").text(Number(p.rounded_total ?? p.total).toFixed(2));

            /* ---------- LOCK GST ---------- */
            $("#apply_gst")
                .prop("checked", true)
                .prop("disabled", true);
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

            const $select = $("#store_selector");
            if (!$select.length) return;

            let isSubmitting = false;

            // 🔒 ENTER + ARROWS CONTROL
            $select.on("keydown", function(e) {

                if (["ArrowUp", "ArrowDown"].includes(e.key)) {
                    e.preventDefault();
                    return;
                }

                // 🚫 BLOCK DEFAULT ENTER (THIS STOPS REFRESH)
                if (e.key === "Enter") {
                    e.preventDefault();
                    e.stopImmediatePropagation();

                    if (isSubmitting) return;

                    const storeId = $(this).val();
                    if (!storeId) return;

                    isSubmitting = true;

                    $.post("{{ route('admin.set.store') }}", {
                        store_id: storeId,
                        _token: "{{ csrf_token() }}"
                    }).done(() => {
                        $("#reference_no").focus();

                    });

                }
            });

            // ❌ REMOVE AUTO CHANGE SUBMIT
            $select.off("change");

        });
    </script>

    {{-- close ledger --}}
    <script>
        // CLOSE LEDGER BOX WHEN CLICKING OUTSIDE
        $(document).on("click", function(e) {
            if (!$(e.target).closest("#ledgerSearchBox, .ledger_input").length) {
                $("#ledgerSearchBox").hide();
            }
        });

        // CLOSE LEDGER BOX ON BLUR (IF NOT HOVERING)
        $(document).on("blur", ".ledger_input", function() {
            setTimeout(() => {
                if (!$("#ledgerSearchBox").is(":hover")) {
                    $("#ledgerSearchBox").hide();
                }
            }, 150);
        });

        if ($("#ledgerSearchBox").is(":visible")) {
            $("#ledgerSearchBox").hide();
            return;
        }
    </script>

</body>

</html>
