@extends('admin.admin-common')
@section('content')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        label {
            line-height: 1.5em !important;
        }

        .hidden-model {
            display: none !important;
        }

        tr {
            line-height: 25px;
        }

        tr td {
            font-size: 0.8rem !important;
        }
    </style>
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
                        <a href="{{ route('transactions.create') }}" class="btn btn-primary ">+ New Transaction</a>
                        <a href="dashboard" class="btn btn-danger">
                            <i class="nav-icon fas fa-tachometer-alt "></i>
                            Go to Dashboard
                        </a>
                        <a href="{{ route('export-stock-report') }}" class="btn btn-success">
                            <i class="fas fa-file-excel"></i> Stock In/Out Export
                        </a>
                    </div>
                </div>
            </div>
        </section>



        <!-- List of Parts -->
        <section class="content">
            <div class="container-fluid">
                <div class="card">

                    <div class="container my-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="fw-bold" style="font-family: Verdana, Geneva, Tahoma, sans-serif">Stock Movement
                                Report</h4>

                        </div>

                        <div class="card shadow-sm border-0">


                            {{-- 🔍 Filters --}}
                            <div class="card-body pb-0">
                                <form method="GET" action="{{ route('stock.report') }}" class="row">
                                    <div class="col-md-3" style="display: flex; flex-direction:column;">
                                        <label class="form-label fw-semibold">Ledger Name</label>
                                        <select name="ledger_id" class="form-select">
                                            <option value="">All Ledgers</option>
                                            @foreach ($ledgers as $l)
                                                <option value="{{ $l->id }}"
                                                    {{ request('ledger_id') == $l->id ? 'selected' : '' }}>
                                                    {{ $l->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-3" style="display: flex; flex-direction:column;">
                                        <label class="form-label fw-semibold">Group Type</label>
                                        <select name="group_name" class="form-select">
                                            <option value="">All Groups</option>
                                            <option value="Sundry Creditors"
                                                {{ request('group_name') == 'Sundry Creditors' ? 'selected' : '' }}>Sundry
                                                Creditors</option>
                                            <option value="Sundry Debtors"
                                                {{ request('group_name') == 'Sundry Debtors' ? 'selected' : '' }}>Sundry
                                                Debtors</option>
                                        </select>
                                    </div>

                                    <div class="col-md-3">
                                        <label class="form-label fw-semibold">From Date</label>
                                        <input type="date" name="from_date" class="form-control"
                                            value="{{ request('from_date') }}">
                                    </div>

                                    <div class="col-md-3">
                                        <label class="form-label fw-semibold">To Date</label>
                                        <input type="date" name="to_date" class="form-control"
                                            value="{{ request('to_date') }}">
                                    </div>

                                    <div class="col-md-12 d-flex justify-content-end mt-3">
                                        <button type="submit" class="btn btn-primary me-2 mx-1">
                                            <i class="bi bi-search"></i> Filter
                                        </button>
                                        <a href="{{ route('stock.report') }}" class="btn btn-secondary">
                                            <i class="bi bi-x-circle"></i> Reset
                                        </a>
                                    </div>
                                </form>
                            </div>

                            {{-- 📊 Table --}}
                            <div class="card-body p-0 mt-3">
                                <table class="table table-hover align-middle mb-0 table-striped">
                                    <thead class="pl-head">
                                        <tr>
                                            <th width="5%">#</th>
                                            <th width="15%">Date</th>
                                            <th width="25%">Ledger</th>
                                            <th width="15%">Group</th>
                                            <th width="15%" class="text-end">Total Qty</th>
                                            <th width="10%" class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $i = 1; @endphp
                                        @forelse ($transactions as $groupKey => $group)
                                            @php
                                                $first = $group->first();
                                                $ledger = $first->ledger;
                                                $groupName = $ledger->group_name ?? '-';
                                                $date = $first->created_at->format('d-M-Y');
                                                $totalIn = $group->where('type', 'in')->sum('quantity');
                                                $totalOut = $group->where('type', 'out')->sum('quantity');
                                                $modalId = 'modal-' . $loop->index;
                                            @endphp

                                            <tr>
                                                <td>{{ $i++ }}</td>
                                                <td>{{ $date }}</td>
                                                <td>{{ $ledger->name ?? '-' }}</td>
                                                <td>
                                                    @if ($groupName === 'Sundry Debtors')
                                                        <span
                                                            class="badge bg-danger-subtle text-danger">{{ $groupName }}</span>
                                                    @elseif ($groupName === 'Sundry Creditors')
                                                        <span
                                                            class="badge bg-success-subtle text-success">{{ $groupName }}</span>
                                                    @else
                                                        <span
                                                            class="badge bg-secondary-subtle text-dark">{{ $groupName }}</span>
                                                    @endif
                                                </td>
                                                <td class="text-end fw-semibold">
                                                    <span class="text-success">+{{ $totalIn }}</span> /
                                                    <span class="text-danger">-{{ $totalOut }}</span>
                                                </td>
                                                <td class="text-center">
                                                    <button class="btn btn-sm btn-outline-primary rounded-pill px-3"
                                                        data-bs-toggle="modal" data-bs-target="#{{ $modalId }}">
                                                        <i class="bi bi-eye"></i> View
                                                    </button>
                                                </td>
                                            </tr>

                                            {{-- Push modal for each ledger/date --}}
                                            @push('transaction-modals')
                                                <div class="modal fade" id="{{ $modalId }}" tabindex="-1"
                                                    aria-labelledby="{{ $modalId }}Label" aria-hidden="true">
                                                    <div class="modal-dialog modal-lg modal-dialog-centered">
                                                        <div class="modal-content border-0 shadow">
                                                            <div class="modal-header bg-primary text-white">
                                                                <h6 class="modal-title fw-semibold">
                                                                    <i class="bi bi-receipt-cutoff me-2"></i>
                                                                    {{ $ledger->name ?? '-' }} ({{ $date }})
                                                                </h6>
                                                                <button type="button" class="btn-close btn-close-white"
                                                                    data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-body p-0">
                                                                <table class="table table-bordered mb-0">
                                                                    <thead class="table-light text-center">
                                                                        <tr>
                                                                            <th>Part Number</th>
                                                                            <th>Type</th>
                                                                            <th>Quantity</th>
                                                                            <th>Time</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody class="text-center">
                                                                        @foreach ($group as $t)
                                                                            <tr>
                                                                                <td>{{ $t->part->number ?? '-' }}</td>
                                                                                <td>
                                                                                    @if ($t->type === 'in')
                                                                                        <span
                                                                                            class="badge bg-success">IN</span>
                                                                                    @else
                                                                                        <span
                                                                                            class="badge bg-danger">OUT</span>
                                                                                    @endif
                                                                                </td>
                                                                                <td>{{ number_format($t->quantity, 2) }}</td>
                                                                                <td>{{ $t->created_at->format('h:i A') }}</td>
                                                                            </tr>
                                                                        @endforeach
                                                                    </tbody>
                                                                    <tfoot class="table-secondary fw-semibold">
                                                                        <tr>
                                                                            <td colspan="2" class="text-end">Total IN:</td>
                                                                            <td colspan="2" class="text-success">
                                                                                +{{ number_format($totalIn, 2) }}
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td colspan="2" class="text-end">Total OUT:
                                                                            </td>
                                                                            <td colspan="2" class="text-danger">
                                                                                -{{ number_format($totalOut, 2) }}
                                                                            </td>
                                                                        </tr>
                                                                        <tr class="bg-light">
                                                                            <td colspan="2" class="text-end">Net Movement:
                                                                            </td>
                                                                            <td colspan="2" class="fw-bold">
                                                                                {{ number_format($totalIn - $totalOut, 2) }}
                                                                            </td>
                                                                        </tr>
                                                                    </tfoot>
                                                                </table>
                                                            </div>
                                                            <div class="modal-footer bg-light">
                                                                <button type="button" class="btn btn-secondary"
                                                                    data-bs-dismiss="modal">Close</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endpush
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center text-muted py-4">No Transactions
                                                    Found</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- Render modals outside the table --}}
                        @stack('transaction-modals')


                    </div>

                </div>
            </div>
        </section>



        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const searchInput = document.getElementById("stockReportSearchInput");
                const tableRows = document.querySelectorAll("#stockReportTable tr");

                function filterTable() {
                    const searchText = searchInput.value.toLowerCase().trim();

                    tableRows.forEach(row => {
                        const tds = row.querySelectorAll("td");

                        // Extract values from the columns you want to search
                        const Date = tds[1]?.innerText.toLowerCase() || "";
                        const Ledger = tds[2]?.innerText.toLowerCase() || "";
                        const Group = tds[3]?.innerText.toLowerCase() || "";
                        const Part = tds[4]?.innerText.toLowerCase() || "";
                        const Type = tds[5]?.innerText.toLowerCase() || "";
                        const Quantity = tds[6]?.innerText.toLowerCase() || "";

                        // Check if any of the columns match the search text
                        const matches =
                            Date.includes(searchText) ||
                            Ledger.includes(searchText) ||
                            Group.includes(searchText) ||
                            Part.includes(searchText) ||
                            Type.includes(searchText) ||
                            Quantity.includes(searchText);

                        // Show or hide the row based on whether it matches the search text
                        row.style.display = matches ? "" : "none";
                    });
                }

                searchInput.addEventListener("input", filterTable);
            });
        </script>
    @endsection
    @push('scripts')
        <script>
            document.addEventListener("DOMContentLoaded", () => {
                // Optional: simple live search filter
                const table = document.querySelector("#stockReportTable");
            });
        </script>
    @endpush
