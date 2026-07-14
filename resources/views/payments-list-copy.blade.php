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
                        <a href="#" class="btn btn-success">
                            <i class="fas fa-file-excel"></i> Export Payment Details
                        </a>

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
                                <label>Voucher No</label>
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
                                 <tbody id="paymentTableBody">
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
                    success: function(entries) {

                        let html = '';

                        if (entries.length === 0) {
                            html = `
                                <tr>
                                    <td colspan="8" class="text-center">No records found</td>
                                </tr>`;
                        }

                        entries.forEach(e => {
                            html += `
                            <tr>
                                <td>${e.voucher_no ?? ''}</td>
                                <td>${formatDate(e.date)}</td>
                                <td>${e.ledger ? e.ledger.name : '-'}</td>

                                <td class="text-end text-danger">
                                    ${e.debit > 0 ? parseFloat(e.debit).toFixed(2) : '-'}
                                </td>

                                <td class="text-end text-success">
                                    ${e.credit > 0 ? parseFloat(e.credit).toFixed(2) : '-'}
                                </td>

                                <td>${e.particular ?? ''}</td>

                                <td class="text-end">
                                    ${parseFloat(e.balance).toFixed(2)}
                                </td>

                                <td>${e.narration ?? ''}</td>
                            </tr>`;
                        });

                        $('#paymentTableBody').html(html);
                    }
                });
            }

            function formatDate(dateStr) {
                let d = new Date(dateStr);
                return d.toLocaleDateString('en-GB');
            }
        </script>

    @endsection
