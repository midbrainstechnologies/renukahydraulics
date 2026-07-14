@extends('admin.admin-common')
@section('content')
    <style>
        label {
            line-height: 1.5em !important;
        }

        .hidden-model {
            display: none !important;
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid my-2">
                <div class="row mb-2">
                    <div class="col-sm-6 d-flex align-items-center">

                        <img src="{{ url('assets/imgs/r-logo.png') }}" style="width: 5%; margin-rigth" alt="RH Logo"
                            class="brand-image" style="opacity: 1">
                        <h1 class="">RENUKA HYDRAULICS</h1>
                    </div>
                    <div class="col-sm-6 text-right">
                        <a href="#" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addPartModal">
                            Add Part
                        </a>
                        <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addLedgerModal">
                            Add Ledger
                        </a>
                        <a href="{{ route('stock.report') }}" class="btn btn-warning">Parts Transaction</a>
                        <a href="dashboard" class="btn btn-danger">Go to Dashboard</a>
                    </div>
                </div>
            </div>
        </section>



        <!-- List of Parts -->
        <section class="content">
            <div class="container-fluid">
                <div class="card">

                    <div class="container my-4">
                        <h4 class="mb-4" style="font-family: 'verdana' !important; font-size: 25px;">Parts Credit/Debit
                        </h4>

                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @elseif(session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif

                        <form action="{{ route('transactions.store') }}" method="POST" id="transactionForm">
                            @csrf
                            <div class="row">
                                <!-- Ledger Type -->
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Select Type</label>
                                    <select name="ledger_type" id="ledger_type" class="form-control" required>
                                        <option value="">-- Choose Type --</option>
                                        <option value="creditor">Creditor (Add Stock)</option>
                                        <option value="debtor">Debtor (Reduce Stock)</option>
                                    </select>
                                </div>

                                <!-- Ledger -->
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Select Ledger</label>
                                    <select name="ledger_id" id="ledger_id" class="form-control" required>
                                        <option value="">-- Choose Ledger --</option>
                                    </select>
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label class="form-label fw-bold">Parts & Quantity</label>

                                    <!-- Container for all part rows -->
                                    <div id="partsContainer"></div>

                                    <!-- Add button -->
                                    <button type="button" id="addPartRow" class="btn btn-sm btn-secondary mt-2">
                                        + Add Part
                                    </button>
                                </div>

                                <script>
                                    document.addEventListener("DOMContentLoaded", function() {
                                        const parts = @json($parts);
                                        const container = document.getElementById("partsContainer");
                                        const addBtn = document.getElementById("addPartRow");
                                        const summarySection = document.getElementById("summarySection");
                                        const summaryTable = document.getElementById("partsSummaryTable");
                                        const summaryBody = summaryTable.querySelector("tbody");
                                        const grandTotalCell = document.getElementById("grandTotal");
                                        const printBtn = document.getElementById("printSummaryBtn");

                                        let index = 0;

                                        function updateSummaryTable() {
                                            summaryBody.innerHTML = '';
                                            let grandTotal = 0;

                                            document.querySelectorAll('.part-row').forEach(row => {
                                                const select = row.querySelector('.partSelect');
                                                const qtyInput = row.querySelector('input[name*="[quantity]"]');
                                                const partId = select.value;
                                                const qty = parseFloat(qtyInput.value) || 0;

                                                if (!partId || qty <= 0) return;

                                                const part = parts.find(p => p.id == partId);
                                                const price = parseFloat(part?.selling_price || 0);
                                                const subtotal = price * qty;
                                                grandTotal += subtotal;

                                                const tr = document.createElement('tr');
                                                tr.innerHTML = `
                                                    <td>${part.number}</td>
                                                    <td>${qty}</td>
                                                    <td>${price.toFixed(2)}</td>
                                                    <td>${subtotal.toFixed(2)}</td>
                                                    <td><button type="button" class="btn btn-danger btn-sm removeRowBtn">&times;</button></td>
                                                `;

                                                tr.querySelector('.removeRowBtn').addEventListener('click', () => {
                                                    row.remove();
                                                    tr.remove();
                                                    updateSummaryTable();
                                                });

                                                summaryBody.appendChild(tr);
                                            });

                                            grandTotalCell.textContent = grandTotal.toFixed(2);
                                            // summarySection.style.display = summaryBody.children.length > 0 ? 'block' : 'none';
                                            summarySection.style.display = summaryBody.children.length > 0 ? 'none' : 'none';
                                        }

                                        function createPartRow(index) {
                                            const row = document.createElement("div");
                                            row.className = "row g-2 align-items-center mb-2 part-row";

                                            row.innerHTML = `
                                                <div class="col-md-4">
                                                    <input type="text" class="form-control partSearch" placeholder="Search part...">
                                                    <select name="parts[${index}][part_id]" class="form-control mt-1 partSelect" style="display:none;" required>
                                                        <option value="">-- Choose Part --</option>
                                                        ${parts.map(p => `<option value="${p.id}">${p.number} (Stock: ${p.stock})</option>`).join('')}
                                                    </select>
                                                </div>

                                                <div class="col-md-4">
                                                    <input type="number" name="parts[${index}][quantity]" class="form-control" min="1" placeholder="Qty" required>
                                                </div>

                                                <div class="col-md-2 text-end">
                                                    <button type="button" class="btn btn-danger btn-sm removeRow">&times;</button>
                                                </div>
                                            `;

                                            const searchInput = row.querySelector(".partSearch");
                                            const select = row.querySelector(".partSelect");
                                            const qtyInput = row.querySelector("input[name*='quantity']");
                                            const allOptions = Array.from(select.options);

                                            searchInput.addEventListener("input", () => {
                                                const filter = searchInput.value.toLowerCase().trim();
                                                select.innerHTML = "";
                                                const filtered = allOptions.filter(opt => opt.textContent.toLowerCase().includes(
                                                    filter));
                                                if (filter && filtered.length > 0) {
                                                    filtered.forEach(opt => select.appendChild(opt));
                                                    select.style.display = "block";
                                                    select.size = Math.min(5, filtered.length);
                                                } else {
                                                    select.style.display = "none";
                                                }
                                            });

                                            select.addEventListener("change", () => {
                                                const selected = select.options[select.selectedIndex];
                                                if (selected && selected.value) {
                                                    searchInput.value = selected.textContent.trim();
                                                    select.style.display = "none";
                                                    updateSummaryTable();
                                                }
                                            });

                                            qtyInput.addEventListener("input", updateSummaryTable);

                                            document.addEventListener("click", e => {
                                                if (!select.contains(e.target) && e.target !== searchInput) {
                                                    select.style.display = "none";
                                                }
                                            });

                                            row.querySelector(".removeRow").addEventListener("click", () => {
                                                row.remove();
                                                updateSummaryTable();
                                            });

                                            return row;
                                        }

                                        addBtn.addEventListener("click", () => {
                                            container.appendChild(createPartRow(index++));
                                        });

                                        // Start with one row
                                        addBtn.click();

                                        // Print function
                                        printBtn.addEventListener("click", function() {
                                            const printWindow = window.open('', '', 'width=900,height=700');
                                            const html = `
                                                <html>
                                                <head>
                                                    <title>Parts Summary</title>
                                                    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
                                                    <style>
                                                        body { padding: 20px; }
                                                        h4 { margin-bottom: 20px; }
                                                        table { font-size: 13px; }
                                                        th, td { text-align: center; }
                                                    </style>
                                                </head>
                                                <body>
                                                    <h4>Parts Summary</h4>
                                                    ${summaryTable.outerHTML}
                                                </body>
                                                </html>
                                            `;
                                            printWindow.document.write(html);
                                            printWindow.document.close();
                                            printWindow.print();
                                        });
                                    });
                                </script>




                                <!-- Remarks -->
                                <div class="col-md-8 mb-3">
                                    <label class="form-label">Remarks (optional)</label>
                                    <textarea name="remarks" id="remarks" class="form-control" rows="1"></textarea>
                                </div>

                                <div class="col-md-12">
                                    <button type="submit" class="btn btn-primary">Record Transaction</button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- 🧾 Live Summary Table -->
                    <div class="col-md-12 mt-3" id="summarySection" style="display:none;">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="fw-bold mb-0">Parts Summary</h6>
                            <button type="button" id="printSummaryBtn" class="btn btn-outline-secondary btn-sm">
                                <i class="bi bi-printer"></i> Print
                            </button>
                        </div>

                        <table class="table table-bordered table-sm" id="partsSummaryTable">
                            <thead class="table-light">
                                <tr>
                                    <th style="width:40%">Part</th>
                                    <th style="width:10%">Qty</th>
                                    <th style="width:15%">Price</th>
                                    <th style="width:15%">Subtotal</th>
                                    <th style="width:10%">Action</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="3" class="text-end">Total</th>
                                    <th id="grandTotal">0</th>
                                    <th></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <script>
                        document.addEventListener("DOMContentLoaded", function() {
                            const ledgerTypeSelect = document.getElementById('ledger_type');
                            const ledgerSelect = document.getElementById('ledger_id');

                            ledgerTypeSelect.addEventListener('change', function() {
                                const type = this.value;
                                ledgerSelect.innerHTML = '<option value="">Loading...</option>';

                                if (type) {
                                    fetch(`/transactions/get-ledgers/${type}`)
                                        .then(response => response.json())
                                        .then(data => {
                                            ledgerSelect.innerHTML = '<option value="">-- Choose Ledger --</option>';
                                            data.forEach(ledger => {
                                                ledgerSelect.innerHTML +=
                                                    `<option value="${ledger.id}">${ledger.name} | ${ledger.mobile_no} | ${ledger.group_name} </option>`;
                                            });
                                        })
                                        .catch(() => {
                                            ledgerSelect.innerHTML = '<option value="">Error loading ledgers</option>';
                                        });
                                } else {
                                    ledgerSelect.innerHTML = '<option value="">-- Choose Ledger --</option>';
                                }
                            });
                        });
                    </script>
                </div>
            </div>
        </section>

        <!-- Add Ledger Modal -->
        <div class="modal fade" id="addLedgerModal" tabindex="-1" aria-labelledby="addLedgerModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title" id="addLedgerModalLabel">Add New Ledger</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <form action="{{ route('transaction.ledgers.store') }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" name="name" id="name" class="form-control"
                                        placeholder="Ledger Name" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="mobile" class="form-label">Mobile Number</label>
                                    <input type="text" name="mobile" id="mobile" class="form-control"
                                        placeholder="Mobile Number">

                                    <div class="invalid-feedback">
                                        Mobile number already exists!
                                    </div>
                                </div>


                                <div class="col-md-6 mb-3">
                                    <label for="category" class="form-label">Category</label>
                                    <select name="category" id="category" class="form-control" required>
                                        <option value="">Select Category</option>
                                        <option value="Customer">Customer</option>
                                        <option value="Vendor">Vendor</option>
                                        <option value="Engineer">Engineer</option>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="group_name" class="form-label">Group Name</label>
                                    <select name="group_name" id="group_name" class="form-control" required>
                                        <option value="">Select Group Name</option>
                                        <option value="Sundry Creditors">Sundry Creditors</option>
                                        <option value="Sundry Debtors">Sundry Debtors</option>
                                    </select>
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

                    <form action="{{ route('transaction.parts.store') }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="part_number" class="form-label">Part Number</label>
                                <input type="text" name="part_number" id="part_number" class="form-control" required>

                                <div class="invalid-feedback">
                                    Part number already exists!
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="part_number" class="form-label">Part Name</label>
                                <input type="text" name="part_name" id="part_name" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label for="selling_price" class="form-label">Selling Price</label>
                                <input type="number" step="0.01" name="selling_price" id="selling_price"
                                    class="form-control">
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-success" id="saveBtn">Save</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>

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

                const mobileInput = document.getElementById("mobile");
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

                    fetch(`/check-ledger-mobile?mobile=${mobile}`)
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
    @endsection
