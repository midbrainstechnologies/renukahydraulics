@extends('admin.admin-common')
@section('title', 'Sales Entries | Renuka Hydraulics')
@section('content')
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
                        <a href="dashboard" class="btn btn-danger">
                            <i class="nav-icon fas fa-tachometer-alt "></i>
                            Go to Dashboard
                        </a>
                        <a onclick="exportSales()" class="btn btn-success" >
                            <i class="fas fa-file-excel"></i> Export Sales History
                        </a>
                        <script>
                            function exportSales() {
                                let params = new URLSearchParams({
                                    from_date: $('#from_date').val(),
                                    to_date: $('#to_date').val(),
                                    customer_id: $('#customer_id').val(),
                                    invoice_no: $('#invoice_no').val(),
                                });
                            
                                window.location.href = `/sales/export?` + params.toString();
                            }
                        </script>

                    </div>
                </div>
            </div>
        </section>

        <!--Product List -->
        <section class="content">
            <div class="container-fluid">
                <div class="card">

                    <div class="container my-4">

                        <div class="row">
                            <div class="col-md-3">
                                <label>From Date</label>
                                <input class="form-control" type="date" id="from_date">
                            </div>

                            <div class="col-md-3">
                                <label>To Date</label>
                                <input class="form-control" type="date" id="to_date">
                            </div>

                             @if(auth()->user()->user_role === 'admin')
                            <div class="col-md-3">
                                <label>Store</label>
                                <select class="form-control" id="store_id">
                                    <option value="">All Stores</option>
                                    @foreach($stores as $store)
                                        <option value="{{ $store->id }}">
                                            {{ $store->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @endif

                            <div class="col-md-3">
                                <label>Customer</label>
                                <select class="form-control" id="customer_id">
                                    <option value="">All</option>
                                    @foreach ($customers as $c)
                                        <option value="{{ $c->id }}">{{ $c->name }} | {{ $c->mobile_no }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label>Invoice No</label>
                                <input class="form-control" type="text" id="invoice_no" placeholder="Search invoice">
                            </div>


                        </div>

                        <div class="col-md-1 mt-3">
                                <button class="btn btn-primary form-control" onclick="filterSales()">Filter</button>
                            </div>

                        <hr>
                        <div class="table-responsive rounded" style="max-height: 700px">

                            <table class="table table-bordered table-striped">
                                <thead class="table-dark" style="position: sticky; top: 0px;">
                                    <tr>
                                        <th>Date</th>
                                        <th>Day</th>
                                        <th>Time</th>
                                        <th>Invoice</th>
                                        <th>Customer</th>
                                        <th>Mobile</th>
                                        <th>Total</th>
                                        <th>View</th>
                                        @if(auth()->user()->role === 'admin')
                                        <th>Actions</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody id="salesTable"></tbody>
                            </table>

                            <div id="closingBalanceBox"
                                 class="mt-3 text-end fw-bold"
                                 style="display:none; font-size:15px;">
                            </div>


                        </div>
                    </div>
                </div>
            </div>
        </section>

        <script>
            $(document).ready(function() {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
            });
        </script>

        <script>
                function filterSales() {
                
                    let from_date   = $("#from_date").val();
                    let to_date     = $("#to_date").val();
                    let customer_id = $("#customer_id").val();
                    let invoice_no  = $("#invoice_no").val();
                    let store_id    = $("#store_id").val();
                
                    let noFilter = (!from_date && !to_date && !customer_id && !invoice_no);
                
                    $.post("{{ route('sales.filter') }}", {
                        _token: "{{ csrf_token() }}",
                        from_date,
                        to_date,
                        customer_id,
                        invoice_no,
                        store_id,
                        show_all: noFilter ? 1 : 0
                    }, function (res) {
                
                        /* ===============================
                           RESPONSE SAFE READ
                        =============================== */
                        let sales          = res.sales || [];
                        let closingBalance = res.closing_balance ?? null;
                        let totalSales     = res.total_sales ?? null;
                
                        /* ===============================
                           SALES TABLE
                        =============================== */
                        let html = "";
                
                        sales.forEach(s => {
                
                            let dt = new Date(s.sale_date);
                            let ct = new Date(s.created_at);
                
                            let date = dt.toISOString().slice(0, 10);
                            let day  = dt.toLocaleDateString('en-US', { weekday: 'short' });
                            let time = ct.toLocaleTimeString('en-US', {
                                hour: '2-digit',
                                minute: '2-digit'
                            });
                
                            html += `
                                <tr>
                                    <td>${date}</td>
                                    <td>${day}</td>
                                    <td>${time}</td>
                                    <td>
                                        <a href="javascript:void(0)"
                                           onclick="viewInvoice(${s.id})">
                                           ${s.invoice_no}
                                        </a>
                                    </td>
                                    <td>${s.customer ? s.customer.name : ''}</td>
                                    <td>${s.customer ? (s.customer.mobile_no ?? '') : ''}</td>
                                    <td>${Number(s.total).toFixed(2)}</td>
                                    
                                    <td>
                                        <a href="javascript:void(0)"
                                           onclick="viewInvoice(${s.id})">
                                           View <i class="fa fa-eye"></i>
                                        </a>
                                    </td>
                                    
                                    @if(auth()->user()->role === 'admin')
                    <td>
                    
                            <!-- Edit -->
                            <a href="/sales/${s.id}/edit" title="Edit Sale" class="text-primary me-2">
                                <i class="fa fa-pen"></i>
                            </a>
                    
                            <!-- Delete -->
                            <form action="/sales/${s.id}" method="POST"
                                  style="display:inline-block;"
                                  onsubmit="return confirm('Are you sure you want to delete this sale?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        style="border:none; background:none; color:red;"
                                        title="Delete Sale">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>
                    
                    </td>
                    @endif
                                </tr>
                            `;
                        });
                
                        $("#salesTable").html(html);
                
                        /* ===============================
                           TOTAL + CLOSING BALANCE
                        =============================== */
                        if (customer_id) {
                
                            let summaryHtml = "";
                
                            if (totalSales !== null) {
                                summaryHtml += `
                                    <div><strong>Total Sales:</strong>
                                        ₹ ${Number(totalSales).toFixed(2)}
                                    </div>
                                `;
                            }
                
                            if (closingBalance !== null) {
    let bal = Number(closingBalance);

    summaryHtml += `
        <div><strong>Closing Balance:</strong>
            ₹ ${bal.toFixed(2)}
        </div>
    `;
}

                
                            $("#closingBalanceBox")
                                .html(summaryHtml)
                                .show();
                
                        } else {
                            $("#closingBalanceBox"  ).hide();
                        }
                    });
                }
                
                document.addEventListener("DOMContentLoaded", function () {
                    filterSales();
                });
                </script>
                <style>
                    .modal{
                        padding-top: 20px;
                    }
                    .invoice-container {
    width: 100%;
    max-width: 1600px;
    min-height: auto;
    margin: 0 auto;
    background: #fff;
}
.modal-content{
    height:100vh;
    border-radius:0;
}
@media print {

    .invoice-container {
        width: 190mm !important;
        min-height: 277mm !important;
    }

}
                </style>
                <!-- Invoice Modal -->
<!-- Invoice Modal -->
<div class="modal fade" id="invoiceModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered"
         style="max-width:98vw; width:80vw; margin:10px auto;">
        <div class="modal-content" style="height:100vh; max-width: 100%; border-radius:0;">

            <div class="modal-header">
                <h5 class="modal-title">Sales Invoice Preview</h5>
                
                <div>

                <!-- A4 Print Button -->
                <button type="button"
                        class="btn btn-primary me-2"
                        onclick="printIframe()">
                    <i class="fas fa-print"></i> Print A4
                </button>

                <!-- Thermal Print Button -->
                <button type="button"
                        class="btn btn-warning me-2"
                        onclick="switchToThermal()">
                    <i class="fas fa-receipt"></i> Print Thermal
                </button>
                
                </div>

                <button type="button"
                        class="btn btn-danger"
                        onclick="closeInvoiceModal()">
                    X
                </button>
            </div>

            <div class="modal-body p-0" style="height:calc(100vh - 70px);">
                <iframe id="invoiceFrame"
                        style="width:100%;height:100%;border:none;">
                </iframe>
            </div>

        </div>
    </div>
</div>

<script>
let invoiceModal = null;
let currentSaleId = null;

function viewInvoice(id) {
    currentSaleId = id;
    // Load A4 view by default
    $('#invoiceFrame').attr('src', '/sales/' + id);

    invoiceModal = new bootstrap.Modal(
        document.getElementById('invoiceModal')
    );
    invoiceModal.show();
}

function closeInvoiceModal() {
    if (invoiceModal) invoiceModal.hide();
    $('#invoiceFrame').attr('src', '');
    currentSaleId = null;
}

// Print whatever is currently loaded in the iframe
function printIframe() {
    const frame = document.getElementById('invoiceFrame');
    frame.contentWindow.focus();
    frame.contentWindow.print();
}

// Switch iframe to thermal view, then print it
function switchToThermal() {
    const frame = document.getElementById('invoiceFrame');

    // Load thermal URL (adjust the route to match your Laravel route)
    frame.src = '/invoice/' + currentSaleId + '/thermal';

    // Wait for it to load, then print
    frame.onload = function () {
        frame.contentWindow.focus();
        frame.contentWindow.print();
        // After thermal print, reload A4 view for preview
        frame.onload = null;
    };
}
</script>

    @endsection
