@extends('admin.admin-common')
@section('content')
    <style>
        label {
            line-height: 1.5em !important;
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
                        <a href="dashboard" class="btn btn-danger">
                            <i class="nav-icon fas fa-tachometer-alt "></i>
                            Go to Dashboard
                        </a>
                        {{-- NEW --}}
                        <a href="{{ route('export-ledger') }}" class="btn btn-success">
                            <i class="fas fa-file-excel"></i> Export Ledger Details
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

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="fw-bold" style="font-family: Verdana, Geneva, Tahoma, sans-serif">Ledgers List</h4>

                        </div>

                        <div class="input-group input-group mt-2 mb-2 " style="width: 250px;" bis_skin_checked="1">
                            <input type="text" id="bankDetailsSearchInput" name="table_search"
                                class="form-control float-right" placeholder="Search Ledger..."
                                fdprocessedid="rsvdw9">
                            <div class="input-group-append">
                                <button type="button" class="btn btn-default">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>

                        </div>

                        <div class="card-body table-responsive p-0" id="table-section"
                            style="max-height: 700px; overflow-y: auto;">
                            <table class="table table-hover text-nowrap table-parts-list mt-4 table-striped">
                                <style>
                                    tr td {
                                        font-size: 12px !important;

                                    }

                                    tr th {
                                        font-size: 12px !important;
                                    }
                                </style>
                                <thead class="pl-thead" style="position: sticky; top:0px;">
                                    <tr>
                                        <th width="30">No</th>
                                        <th>Name</th>
                                        <th>Alias</th>
                                        <th>Category</th>
                                        <th>Group Name</th>
                                        <th>Address</th>
                                        <th>State</th>
                                        <th>City</th>
                                        <th>Pincode</th>
                                        <th>Mobile</th>
                                        <th>PAN/IT</th>
                                        <th>GSTIN/UIN</th>
                                    </tr>
                                </thead>

                                <tbody id="bankDetailsTable">
                                    @forelse ($ledgers as $index => $ledger)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>
                                                {{ $ledger->name }} <br>
                                                <span
                                                    style="font-style: italic; font-weight: 600;font-size: 12px; color: blue;">
                                                    ({{ number_format($ledger->running_balance, 2) }} Rs.)
                                                </span>

                                            </td>

                                            <td>{{ $ledger->alias }}</td>
                                            <td>{{ $ledger->category }}</td>
                                            <td>{{ $ledger->group_name }}</td>
                                            <td>{!! wordwrap($ledger->address, 20, '<br>') !!}</td>
                                            <td>{{ $ledger->state }}</td>
                                            <td>{{ $ledger->city }}</td>
                                            <td>{{ $ledger->pincode }}</td>
                                            <td>{{ $ledger->mobile_no }}</td>
                                            <td>{{ $ledger->pan_it_no }}</td>
                                            <td>{{ $ledger->gstin_uin }}</td>

                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="10" class="text-center">No ledger details found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>


                        </div>

                    </div>
                </div>
            </div>
        </section>



        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const searchInput = document.getElementById("bankDetailsSearchInput");
                const tableRows = document.querySelectorAll("#bankDetailsTable tr");

                function filterTable() {
                    const searchText = searchInput.value.toLowerCase().trim();

                    tableRows.forEach(row => {
                        const tds = row.querySelectorAll("td");

                        const name = tds[1]?.innerText.toLowerCase() || "";
                        const alias = tds[2]?.innerText.toLowerCase() || "";
                        const category = tds[3]?.innerText.toLowerCase() || "";
                        const group_name = tds[4]?.innerText.toLowerCase() || "";
                        const address = tds[5]?.innerText.toLowerCase() || "";
                        const state = tds[6]?.innerText.toLowerCase() || "";
                        const city = tds[7]?.innerText.toLowerCase() || "";
                        const pincode = tds[8]?.innerText.toLowerCase() || "";
                        const mobile_no = tds[9]?.innerText.toLowerCase() || "";
                        const pan_it_no = tds[10]?.innerText.toLowerCase() || "";
                        const gstin_uin = tds[11]?.innerText.toLowerCase() || "";

                        const matches =
                            name.includes(searchText) ||
                            alias.includes(searchText) ||
                            category.includes(searchText) ||
                            group_name.includes(searchText) ||
                            address.includes(searchText) ||
                            state.includes(searchText) ||
                            city.includes(searchText) ||
                            pincode.includes(searchText) ||
                            mobile_no.includes(searchText) ||
                            pan_it_no.includes(searchText) ||
                            gstin_uin.includes(searchText);

                        row.style.display = matches ? "" : "none";
                    });
                }

                searchInput.addEventListener("input", filterTable);
            });
        </script>
    @endsection
