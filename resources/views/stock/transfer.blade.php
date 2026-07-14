<!DOCTYPE html>
<html>

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Stock Transfer | Renuka Hydraulics</title>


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
        .part-hidden {
            display: none !important;
        }
    </style>
    <style>
        .add-button-wrapper {
            display: inline-block;
            cursor: pointer;
        }

        .add-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 4px 8px;
            background: #10b981;
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .add-button:hover:not(.disabled) {
            background: #059669;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }

        .add-button:active:not(.disabled) {
            transform: translateY(0);
        }

        .add-button.disabled {
            background: #d1d5db;
            cursor: not-allowed;
            opacity: 0.6;
        }

        .add-button i {
            font-size: 16px;
        }
    </style>

    <style>
        #partsList {
            max-height: 500px;
            overflow-y: auto;
            border: 1px solid #d8e3f0;
            border-radius: 12px;
            background: #f8fbff;
            padding: 8px;
        }

        #partsList li {
            border: none !important;
            border-radius: 10px;
            margin-bottom: 6px;
            background: #fff !important;
            transition: .2s;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .05);
            display: flex;
            justify-content: space-between;
        }

        #partsList li:hover {
            transform: translateY(-1px);
            box-shadow: 0 3px 10px rgba(0, 0, 0, .08);
            background: #eef6ff !important;
        }

        #partsList .fw-semibold:first-child {
            min-width: 120px;
            color: #0c2664;
            font-weight: 700;
        }

        /* ---- EXCEL-STYLE SELECTED TABLE ---- */
#selectedPartsWrapper {
    margin-top: 10px;
}

#selectedPartsTable {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
    font-family: Verdana, sans-serif;
}

#selectedPartsTable thead tr {
    background: #d0e4f7;
}

#selectedPartsTable thead th {
    border: 1px solid #a0b4c8;
    padding: 5px 8px;
    text-align: left;
    font-weight: 700;
    color: #0c2664;
    white-space: nowrap;
}

#selectedPartsTable tbody tr {
    background: #fff;
}

#selectedPartsTable tbody tr:nth-child(even) {
    background: #f0f7ff;
}

#selectedPartsTable tbody tr:hover {
    background: #dceeff;
}

#selectedPartsTable tbody td {
    border: 1px solid #c0cfe0;
    padding: 4px 8px;
    vertical-align: middle;
}

#selectedPartsTable tbody td input[type="number"] {
    width: 70px !important;
    height: 28px;
    text-align: center;
    border: 1px solid #aac;
    border-radius: 3px;
    font-size: 13px;
    padding: 2px 4px;
}

#selectedPartsTable .remove-btn {
    background: #e53e3e;
    color: white;
    border: none;
    border-radius: 3px;
    width: 26px;
    height: 26px;
    font-size: 14px;
    cursor: pointer;
    line-height: 1;
}

#selectedPartsTable .remove-btn:hover {
    background: #c53030;
}

#selectedCount {
    margin-top: 6px;
    font-weight: 600;
    color: #15803d;
    font-size: 12px;
}

        .remove-selected {
            width: 34px;
            height: 34px;
            padding: 0;
            border-radius: 50%;
            font-size: 16px;
            font-weight: bold;
        }

        .selected-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .qty-box {
            width: 60px !important;
            height: 34px;
            text-align: center;
        }

        .remove-selected {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .part-row {
            display: grid;
            grid-template-columns: 40px 180px 1fr 100px;
            align-items: center;
            gap: 12px;
        }

        .part-name {
            color: #334155;
            font-weight: 600;
        }

        .part-no {
            color: #0c2664;
            font-weight: 700;
        }

        fieldset textarea,
        input {
            width: auto !important;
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
        <strong>STOCK TRANSFER</strong>
        <strong>RENUKA HYDRAULICS</strong>
    </div>
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">

        <!-- Add New Part Form -->
        <section class="content">
            <div class="container-fluid layout">
                <div class="card-body center">

                    @if (session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    @if (isset($transfer))
                        <form method="POST" action="{{ route('stock.transfer.update', $transfer->id) }}">
                            @method('PUT')
                        @else
                            <form method="POST" action="{{ route('stock.transfer.store') }}">
                    @endif

                    @csrf

                    <!-- HEADER -->
                    <div class="container">
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <label>From Store</label>
                            @if ($isAdmin)
                                <select name="from_store_id" class="form-control" required>
                                    <option value="">-- Select --</option>
                                    @foreach ($stores as $s)
                                        <option value="{{ $s->id }}">{{ $s->name }}</option>
                                    @endforeach
                                </select>
                            @else
                                <input type="hidden" name="from_store_id" id="from_store_id_hidden"
                                    value="{{ $currentStoreId }}">

                                <input type="text" class="form-control"
                                    value="{{ $stores->firstWhere('id', $currentStoreId)?->name }}" readonly>
                            @endif

                        </div>

                        <div class="col-md-3">
                            <label>To Store</label>
                            <select name="to_store_id" class="form-control" required>
                                <option value="">-- Select --</option>
                                @foreach ($stores as $s)
                                    <option value="{{ $s->id }}">{{ $s->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label>Transfer Date</label>
                            <input type="date" name="transfer_date" class="form-control" required>
                        </div>

                        <div class="col-md-3">
                            <label>Remarks</label>
                            <input type="text" name="narration" class="form-control">
                        </div>
                    </div>
                    </div>

                    <!-- ITEMS TABLE -->
                    <div class="mb-3">
                        <label class="fw-bold">Select Parts & Quantity</label>

                        
                        <!-- Search -->
                        <input type="text" id="partSearch" class="form-control"
                            placeholder="Search Part number / name">

                        <small class="text-danger">Only parts with quantity more than 1 can be selected</small>

                        <!-- Parts list -->
                        <div class="col-md-12">
                            <ul id="partsList" class="list-group mt-2" style="max-height: 320px; overflow-y: auto; ">
                            </ul>
                        </div>
                        
                        <div id="selectedPartsWrapper" style="display:none; margin-top:10px;">
                        <label class="fw-bold text-success">Selected Parts</label>
                        <div style="border: 1px solid #a0b4c8; border-radius: 6px; overflow: hidden;">
                            <table id="selectedPartsTable">
                                <thead>
                                    <tr>
                                        <th style="width:40px;">#</th>
                                        <th>Part No.</th>
                                        <th>Part Name</th>
                                        <th style="width:90px;">Quantity</th>
                                        <th style="width:40px;"></th>
                                    </tr>
                                </thead>
                                <tbody id="selectedPartsList"></tbody>
                            </table>
                        </div>
                        <div id="selectedCount" class="text-muted small mb-2">0 Parts Selected</div>
                    </div>

                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">
                            Transfer Stock
                        </button>
                    </div>
                    </form>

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

                    <div id="viewPayment" style="margin-top:10px; font-size: 12px; cursor:pointer;">
                        F10: Payment Vouchers
                    </div>

                    <div id="viewStock"
                        style="margin-top:10px; font-size: 12px; cursor:pointer; color: #0077cc; font-weight: 700;">
                        F11: Stock Transfer
                    </div>

                    <div id="viewPartAvailable" onClick="openPartsPage()"
                        style="margin-top:10px; font-size: 12px; cursor:pointer;">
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
            const toStoreSelect = document.querySelector('select[name="to_store_id"]') || null;
            document.addEventListener('DOMContentLoaded', function() {

                const partsList = document.getElementById('partsList');
                const partSearch = document.getElementById('partSearch');
                const fromStoreSelect = document.querySelector('select[name="from_store_id"]');
                const hiddenStore = document.getElementById('from_store_id_hidden');

                // Disable search initially (no parts)
                partSearch.disabled = true;

                // load parts by store
                function loadParts(storeId) {

                    partsList.innerHTML = '';
                    partSearch.value = '';

                     clearSelectedParts();
                    partSearch.disabled = true;

                    if (!storeId) return;

                    fetch(`/stock-transfer/parts?from_store_id=${storeId}`)
                        .then(res => res.json())
                        .then(parts => {

                            partsList.innerHTML = '';

                            if (!parts.length) {
                                partsList.innerHTML = `
                        <li class="list-group-item text-muted text-center">
                            No parts available
                        </li>`;
                                return;
                            }

                            parts.forEach(part => {
                                partsList.insertAdjacentHTML('beforeend', `
                        <li class="list-group-item ..."
                            data-stock="${part.stock}"
                            data-id="${part.id}"
                            data-number="${part.number}"
                            data-name="${part.name}" style="padding: 5px 15px !important; background: lightgray;">
                                                    <div class="d-flex align-items-center" style="gap: 15px;">
                                                        <label class="add-button-wrapper">
                        <input type="checkbox"
                                class="part-checkbox"
                                ${part.stock <= 0 ? 'disabled' : ''}
                                style="display: none;">
                        <span class="add-button ${part.stock <= 0 ? 'disabled' : ''}">
                            +
                        </span>
                        </label>

                                <div >
                                    <div class="fw-semibold p-name">${part.number}</div>
                                    <div class="p-number">${part.name}</div>
                                </div>
                            </div>

                            <div class="d-flex align-items-center gap-2">
                                <span class=" ${part.stock > 0 ? 'text-success' : 'text-danger'}">
                                    Stock: ${part.stock}
                                </span>


                            </div>
                        </li>
                    `);
                            });

                            if (toStoreSelect) {
    toStoreSelect.addEventListener('change', function() {
        clearSelectedParts(); // ← CLEARS WHEN TO STORE CHANGES
    });
}

                            bindCheckboxEvents();
                            partSearch.disabled = false; // enable search after load
                        })
                        .catch(err => {
                            console.error('Error loading parts', err);
                        });
                }

                // checkbox & qty toggle
                function bindCheckboxEvents() {
    document.querySelectorAll('.part-checkbox').forEach(cb => {
        cb.addEventListener('change', function() {
            const row = this.closest('li');
            const partId = row.dataset.id;
            const partNo = row.dataset.number;
            const partName = row.dataset.name;
            const stock = row.dataset.stock;

            if (this.checked) {
                const tbody = document.getElementById('selectedPartsList');
                const rowCount = tbody.rows.length + 1;

                tbody.insertAdjacentHTML('beforeend', `
                    <tr data-selected="${partId}">
                        <td class="text-center text-muted" style="font-size:12px;">${rowCount}</td>
                        <td><strong>${partNo}</strong></td>
                        <td>${partName}</td>
                        <td>
                            <input
                                type="number"
                                name="items[${partId}][qty]"
                                value="1"
                                min="1"
                                max="${stock}"
                                class="form-control">
                        </td>
                        <td class="text-center">
                            <button type="button" class="remove-btn remove-selected">✕</button>
                        </td>
                    </tr>
                `);

                updateCount();
                document.getElementById('selectedPartsWrapper').style.display = 'block';
                row.style.display = 'none';

            } else {
                const pinned = document.querySelector(
                    `#selectedPartsList tr[data-selected="${partId}"]`
                );
                if (pinned) pinned.remove();

                // Re-number remaining rows
                document.querySelectorAll('#selectedPartsList tr').forEach((r, i) => {
                    r.cells[0].textContent = i + 1;
                });

                updateCount();
                row.style.display = '';

                if (!document.getElementById('selectedPartsList').rows.length) {
                    document.getElementById('selectedPartsWrapper').style.display = 'none';
                }
            }
        });
    });
}
                // search
                partSearch.addEventListener('input', function () {
                    const val = this.value.toLowerCase().trim();

                    document.querySelectorAll('#partsList > li').forEach(li => {
                        // Skip rows that are already hidden because the part was selected
                        if (li.style.display === 'none') return;

                        const text = li.textContent.toLowerCase();

                        if (!val || text.includes(val)) {
                            li.classList.remove('part-hidden');
                        } else {
                            li.classList.add('part-hidden');
                        }
                    });
                });


                // admin store change
                if (fromStoreSelect) {
                    fromStoreSelect.addEventListener('change', function() {
                        loadParts(this.value);
                    });
                }

                // non admin load
                if (hiddenStore && hiddenStore.value) {
                    loadParts(hiddenStore.value);
                }

            });
        </script>

        <script>
            function safeRedirect(url) {
                if ($("#ledgerSearchBox").is(":visible") || $("#partSearchBox").is(":visible")) {
                    $("#ledgerSearchBox").hide();
                    $("#partSearchBox").hide();
                    return;
                }

                window.location.href = url;
            }
            $(document).on("click", "#exitBtn", function() {
                safeRedirect("/stock-transfer-history");
            });

            document.getElementById("viewSale").addEventListener("click", function() {
                window.location.href = "/sales/create";
            });

            document.getElementById("viewPurchase").addEventListener("click", function() {
                window.location.href = "/purchases/create";
            });

            document.getElementById("viewPayment").addEventListener("click", function() {
                window.location.href = "/payment-voucher";
            });

            document.getElementById("viewStock").addEventListener("click", function() {
                window.location.href = "/stock-transfer";
            });
            
            
            document.getElementById('selectedPartsList').addEventListener('click', function(e) {
    const btn = e.target.closest('.remove-selected');
    if (!btn) return;

    const tableRow = btn.closest('tr');
    const partId = tableRow.dataset.selected;

    // Restore the part row in the parts list
    const partsRow = document.querySelector(`#partsList li[data-id="${partId}"]`);
    if (partsRow) {
        partsRow.querySelector('.part-checkbox').checked = false;
        partsRow.style.display = '';
    }

    tableRow.remove();

    // Re-number remaining rows
    document.querySelectorAll('#selectedPartsList tr').forEach((r, i) => {
        r.cells[0].textContent = i + 1;
    });

    updateCount();

    if (!document.getElementById('selectedPartsList').rows.length) {
        document.getElementById('selectedPartsWrapper').style.display = 'none';
    }
});
        </script>
        <script>
           function updateCount() {
    document.getElementById('selectedCount').innerHTML =
        document.querySelectorAll('#selectedPartsList tr').length +
        ' Parts Selected';
}
            updateCount();

            function clearSelectedParts() {
    document.getElementById('selectedPartsList').innerHTML = '';
    document.getElementById('selectedPartsWrapper').style.display = 'none';
    document.querySelectorAll('.part-checkbox').forEach(cb => cb.checked = false);
    document.querySelectorAll('#partsList > li').forEach(li => {
        li.classList.remove('part-hidden');
    });
    updateCount();
}
        </script>

</body>

</html>
