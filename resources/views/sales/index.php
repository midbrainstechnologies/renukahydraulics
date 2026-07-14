<!DOCTYPE html>
<html>
<head>
    <title>Tally Prime Style - Sales</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        body {
            margin: 0;
            font-family: 'Courier New', monospace;
            background: #f2f6ff;
        }

        .header {
            background: #3b5998;
            color: white;
            padding: 10px 20px;
            font-size: 22px;
            display: flex;
            justify-content: space-between;
        }

        .main {
            display: flex;
            height: calc(100vh - 50px);
        }

        /* LEFT PANEL */
        .left-panel {
            width: 35%;
            background: #f9fbff;
            padding: 20px;
            border-right: 2px solid #d0d7e3;
        }

        .left-panel input {
            width: 100%;
            font-size: 17px;
            padding: 5px;
            margin-bottom: 10px;
        }

        label {
            font-size: 14px;
            color: #555;
        }

        /* CENTER TABLE */
        .center-panel {
            flex: 1;
            padding: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 15px;
        }

        th, td {
            border: 1px solid #c1cad4;
            padding: 6px;
        }

        input.table-input {
            width: 100%;
            border: none;
            background: transparent;
            font-size: 15px;
        }

        /* RIGHT SIDEBAR BUTTONS */
        .right-panel {
            width: 150px;
            background: #eaf0ff;
            border-left: 1px solid #c1cad4;
            padding: 10px;
        }

        .right-panel button {
            width: 100%;
            margin-bottom: 5px;
            padding: 10px;
            background: white;
            border: 1px solid #a5b3cc;
            cursor: pointer;
            font-size: 14px;
        }

        /* BOTTOM BAR */
        .bottom-bar {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: #dce3f4;
            padding: 10px;
            font-size: 16px;
            display: flex;
            justify-content: space-between;
        }

        /* SEARCH BOX */
        .search-box {
            position: absolute;
            background: white;
            border: 1px solid #aaa;
            width: 350px;
            max-height: 200px;
            overflow-y: auto;
            display: none;
            z-index: 999;
        }

        .search-box div {
            padding: 6px;
            cursor: pointer;
        }

        .search-box div:hover {
            background: #e5ebff;
        }
    </style>
</head>

<body>

<!-- HEADER -->
<div class="header">
    <div>Tally Prime Silver (Sales)</div>
    <div>{{ date('d-M-y') }}</div>
</div>

<div class="main">

    <!-- LEFT PANEL -->
    <div class="left-panel">
        <label>Party A/c Name</label>
        <input type="text" id="party_name" class="keynav">

        <label>WhatsApp No</label>
        <input type="text" id="party_phone" class="keynav">

        <label>Reference No</label>
        <input type="text" id="ref_no" class="keynav">

        <label>Date</label>
        <input type="date" id="bill_date" class="keynav" value="{{ date('Y-m-d') }}">

        <label>Current Balance</label>
        <input type="text" value="96,000 Dr" disabled>

        <label>Sales Ledger</label>
        <input type="text" value="Sales Account" disabled>
    </div>

    <!-- CENTER PANEL -->
    <div class="center-panel">

        <table id="entryTable">
            <thead>
                <tr>
                    <th style="width:40%">Item Description</th>
                    <th style="width:10%">Qty</th>
                    <th style="width:15%">Rate</th>
                    <th style="width:15%">Disc%</th>
                    <th style="width:20%">Amount</th>
                </tr>
            </thead>

            <tbody id="tbody">
                <tr>
                    <td><input class="table-input item_name keynav"></td>
                    <td><input class="table-input qty keynav" value="1"></td>
                    <td><input class="table-input rate keynav"></td>
                    <td><input class="table-input disc keynav" value="0"></td>
                    <td><input class="table-input amount" readonly></td>
                </tr>
            </tbody>
        </table>

        <div style="margin-top: 20px; font-size: 16px;">
            CGST @ 9% | SGST @ 9% <br>
            <strong>Total Amount: ₹ <span id="grandTotal">0</span></strong>
        </div>

        <br>

        <label>Narration:</label>
        <textarea style="width:100%;height:60px;font-size:15px;"></textarea>
    </div>

    <!-- RIGHT BUTTONS -->
    <div class="right-panel">
        <button>F2: Date</button>
        <button>F4: Contra</button>
        <button>F5: Payment</button>
        <button>F6: Receipt</button>
        <button>F7: Journal</button>
        <button>F8: Sales</button>
        <button>F9: Purchase</button>
        <button>Alt+F5: Inventory</button>
        <button>WhatsApp</button>
    </div>

</div>

<!-- BOTTOM BAR -->
<div class="bottom-bar">
    <span>Quit</span>
    <span>F12: Configure</span>
    <span style="font-weight:bold;cursor:pointer;">✔ Accept</span>
</div>

<div id="searchResults" class="search-box"></div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
let activeInput;

$(document).on("keydown", ".keynav", function(e) {

    let current = $(this);

    /* ================= ENTER ================= */
    if (e.key === "Enter") {
        e.preventDefault();

        let allInputs = $(".keynav:visible");
        let index = allInputs.index(this);

        if (index === allInputs.length - 1) {
            addNewRow();
        } else {
            allInputs.eq(index + 1).focus();
        }
    }

    /* ================= BACKSPACE ================= */
    if (e.key === "Backspace") {

        let value = current.val();
        let cursorPos = this.selectionStart;

        // Only act when empty AND cursor at start
        if (value === "" && cursorPos === 0) {

            e.preventDefault();

            // If inside table
            if (current.closest("#entryTable").length) {

                let row = current.closest("tr");
                let rowInputs = row.find("input.keynav");
                let colIndex = rowInputs.index(current);

                // Move left inside same row
                if (colIndex > 0) {
                    let prev = rowInputs.eq(colIndex - 1);
                    prev.focus();
                    moveCursorToEnd(prev);
                }
                else {
                    // Move to previous row last column
                    let prevRow = row.prev("tr");

                    if (prevRow.length) {
                        let prevInputs = prevRow.find("input.keynav");
                        let last = prevInputs.last();
                        last.focus();
                        moveCursorToEnd(last);
                    }
                    else {
                        // First row → go to last left panel field
                        $("#bill_date").focus();
                    }
                }
            }
            else {
                // Left panel simple navigation
                let allInputs = $(".keynav:visible");
                let index = allInputs.index(this);

                if (index > 0) {
                    let prev = allInputs.eq(index - 1);
                    prev.focus();
                    moveCursorToEnd(prev);
                }
            }
        }
    }
});


function moveCursorToEnd(input) {
    let val = input.val();
    input[0].setSelectionRange(val.length, val.length);
}

// ITEM SEARCH
$(document).on("input", ".item_name", function () {
    activeInput = $(this);
    let q = $(this).val();

    if (q.length < 1) {
        $("#searchResults").hide();
        return;
    }

    $.post("/search-part", { q }, function (data) {
        let html = "";

        data.forEach(function (item) {
            html += `<div data-name="${item.part_name}" data-price="${item.price}">
                        ${item.part_name} — ${item.part_no}
                     </div>`;
        });

        $("#searchResults").html(html).show().css({
            top: activeInput.offset().top + activeInput.outerHeight(),
            left: activeInput.offset().left
        });
    });
});

// CLICK SELECT
$(document).on("click", "#searchResults div", function () {
    let row = activeInput.closest("tr");

    row.find(".item_name").val($(this).data("name"));
    row.find(".rate").val($(this).data("price"));

    calculateRow(row);
    calculateGrandTotal();

    $("#searchResults").hide();
    row.find(".qty").focus();
});

// ROW CALCULATIONS
$(document).on("input", ".qty, .rate, .disc", function () {
    let row = $(this).closest("tr");
    calculateRow(row);
    calculateGrandTotal();
});

function calculateRow(row) {
    let qty = parseFloat(row.find(".qty").val()) || 0;
    let rate = parseFloat(row.find(".rate").val()) || 0;
    let disc = parseFloat(row.find(".disc").val()) || 0;

    let amount = qty * rate;
    amount = amount - (amount * disc / 100);

    row.find(".amount").val(amount.toFixed(2));
}

function calculateGrandTotal() {
    let total = 0;

    $(".amount").each(function () {
        total += parseFloat($(this).val()) || 0;
    });

    $("#grandTotal").text(total.toFixed(2));
}

function addNewRow() {
    $("#tbody").append(`
        <tr>
            <td><input class="table-input item_name keynav"></td>
            <td><input class="table-input qty keynav" value="1"></td>
            <td><input class="table-input rate keynav"></td>
            <td><input class="table-input disc keynav" value="0"></td>
            <td><input class="table-input amount" readonly></td>
        </tr>
    `);

    $(".item_name").last().focus();
}
</script>

</body>
</html>
