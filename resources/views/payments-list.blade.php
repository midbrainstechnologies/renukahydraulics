@extends('admin.admin-common')
@section('title', 'Payment List | Renuka Hydraulics')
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
                        <a onclick="exportPayments()" class="btn btn-success">
                            <i class="fas fa-file-excel"></i> Export Payment Details
                        </a>
                        <script>
                            function exportPayments() {
                                const params = new URLSearchParams({
                                    from_date: $('#from_date').val(),
                                    to_date: $('#to_date').val(),
                                    customer_id: $('#customer_id').val(),
                                    invoice_no: $('#invoice_no').val(),
                                });

                                window.location.href = "{{ route('payments.export') }}?" + params.toString();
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

                            <div class="col-md-3">
                                <label>Customer</label>
                                <select class="form-control" id="customer_id">
                                    <option value="">All</option>
                                    @foreach ($ledgers as $c)
                                        <option value="{{ $c->id }}">{{ $c->name }} | {{ $c->mobile_no }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label>Voucher/Invoice No</label>
                                <input class="form-control" type="text" id="invoice_no" placeholder="Search Voucher">
                            </div>

                            <div class="col-md-1 mt-3">
                                <button class="btn btn-primary form-control" onclick="filterPayments()">Filter</button>
                            </div>
                        </div>

                        <hr>
                        <div class="table-responsive rounded" style="max-height: 700px">

                            <table class="table table-bordered table-striped">
                                <thead class="table-dark" style="position: sticky; top: 0px;">
                                    <tr>
                                        <th>Cash/Bank</th>
                                        <th>Voucher/Invoice #</th>
                                        <th>Date</th>
                                        <th>Party</th>
                                        <th>Debit</th>
                                        <th>Credit</th>
                                        <th>Balance</th>
                                        <th>Narration</th>
                                    </tr>
                                </thead>
                                <tbody id="paymentTableBody">
                                    @foreach ($entries as $entry)
                                        <tr>
                                            <td>{{ $entry->particular }}</td>

                                            <td>
                                                <a href="javascript:void(0)"
                                                    onclick="viewVoucher('{{ $entry->voucher_type }}','{{ $entry->voucher_no }}')"
                                                    class="text-primary fw-bold text-decoration-none">
                                                    {{ $entry->voucher_no }}
                                                </a>
                                            </td>

                                            <td>{{ \Carbon\Carbon::parse($entry->date)->format('d-m-Y') }}</td>
                                            <td>{{ $entry->ledger->name ?? '-' }}</td>

                                            <td class="text-end text-danger">
                                                {{ $entry->debit > 0 ? number_format($entry->debit, 2) : '-' }}
                                            </td>

                                            <td class="text-end text-success">
                                                {{ $entry->credit > 0 ? number_format($entry->credit, 2) : '-' }}
                                            </td>

                                            <td class="text-end">
                                                {{ number_format($entry->running_balance, 2) }}
                                            </td>

                                            <td>{{ $entry->narration }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>

                            </table>

                            <div id="closingBalanceBox" class="mt-3 text-end fw-bold" style="display:none;">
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
            function filterPayments() {

                $.ajax({
                    url: "{{ route('payment.filter') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        from_date: $('#from_date').val(),
                        to_date: $('#to_date').val(),
                        customer_id: $('#customer_id').val(),
                        invoice_no: $('#invoice_no').val(),
                    },
                    success: function(res) {

                        let entries = res.entries || [];
                        let totalDebit = res.total_debit ?? null;
                        let totalCredit = res.total_credit ?? null;
                        let closingBalance = res.closing_balance ?? null;

                        let html = "";

                        if (entries.length === 0) {
                            html = `
                    <tr>
                        <td colspan="8" class="text-center">No records found</td>
                    </tr>`;
                        }

                        entries.forEach(e => {

                            html += `
                <tr>
                    <td>${e.particular ?? ''}</td>
                    <td>
                        <a href="javascript:void(0)"
                           onclick="viewVoucher('${e.voucher_type}','${e.voucher_no}')"
                           class="text-primary fw-bold text-decoration-none">
                            ${e.voucher_no ?? ''}
                        </a>
                    </td>
                    <td>${formatDate(e.date)}</td>
                    <td>${e.ledger ? e.ledger.name : '-'}</td>

                    <td class="text-end text-danger">
                        ${e.debit > 0 ? parseFloat(e.debit).toFixed(2) : '-'}
                    </td>

                    <td class="text-end text-success">
                        ${e.credit > 0 ? parseFloat(e.credit).toFixed(2) : '-'}
                    </td>

                    <td class="text-end">
                        ${parseFloat(e.balance ?? 0).toFixed(2)}
                    </td>

                    <td>${e.narration ?? ''}</td>
                </tr>`;
                        });

                        $('#paymentTableBody').html(html);

                        /* ===============================
                           TOTALS + CLOSING BALANCE
                        =============================== */
                        if ($('#customer_id').val()) {

                            let summaryHtml = "";

                            if (totalDebit !== null) {
                                summaryHtml += `
                        <div><strong>Total Debit:</strong>
                            ₹ ${Number(totalDebit).toFixed(2)}
                        </div>`;
                            }

                            if (totalCredit !== null) {
                                summaryHtml += `
                        <div><strong>Total Credit:</strong>
                            ₹ ${Number(totalCredit).toFixed(2)}
                        </div>`;
                            }

                            if (closingBalance !== null) {
                                let bal = Number(closingBalance);
                                let type = bal >= 0 ? "Dr" : "Cr";

                                summaryHtml += `
                        <div><strong>Closing Balance:</strong>
                            ₹ ${Math.abs(bal).toFixed(2)} ${type}
                        </div>`;
                            }

                            $("#closingBalanceBox")
                                .html(summaryHtml)
                                .show();

                        } else {
                            $("#closingBalanceBox").hide();
                        }
                    }
                });
            }

            function formatDate(dateStr) {
                let d = new Date(dateStr);
                return d.toLocaleDateString('en-GB');
            }
        </script>


        <style>
            .modal-content {
                height: 98vh;
                border-radius: 8px;
            }
        </style>

        <div class="modal fade" id="voucherModal" tabindex="-1">
            <div class="modal-dialog" style="max-width:99vw;width:80vw;height:98vh;margin:5px auto;">

                <div class="modal-content" style="max-width: 100%;">

                    <div class="modal-header">
                        <h5 class="modal-title">Voucher Preview</h5>

                        <div>


                            <button type="button" class="btn btn-danger" onclick="closeVoucherModal()">
                                X
                            </button>
                        </div>
                    </div>

                    <div class="modal-body p-0" style="height:calc(100vh - 70px);">

                        <iframe id="voucherFrame" style="width:100%;height:100%;border:none;">
                        </iframe>

                    </div>

                </div>
            </div>
        </div>

        <script>
            let voucherModal = null;

            function viewVoucher(type, voucherNo) {
                let url = `/voucher/open/${type}/${voucherNo}`;

                $('#voucherFrame').attr('src', url);

                voucherModal = new bootstrap.Modal(
                    document.getElementById('voucherModal')
                );

                voucherModal.show();
            }

            function closeVoucherModal() {
                if (voucherModal) {
                    voucherModal.hide();
                }

                $('#voucherFrame').attr('src', 'about:blank');
            }

            function printVoucher() {
                document.getElementById('voucherFrame')
                    .contentWindow
                    .print();
            }
        </script>




    @endsection
