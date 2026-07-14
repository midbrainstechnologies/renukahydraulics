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
                        <a href="{{route('export-bank-details')}}" class="btn btn-success">
                            <i class="fas fa-file-excel"></i> Export Bank Details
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
                    <div class="input-group input-group mt-2 mb-2 mx-2" style="width: 250px;" bis_skin_checked="1">
                        <input type="text" id="bankDetailsSearchInput" name="table_search" class="form-control float-right"
                            placeholder="Search Bank Details..." fdprocessedid="rsvdw9">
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
                                    <th>Account Name</th>
                                    <th>Phone</th>
                                    <th>Pan/IT No.</th>
                                    <th>GST/UIN No.</th>
                                    <th>Bank Name</th>
                                    <th>Account No.</th>
                                    <th>IFSC</th>
                                    <th>City</th>
                                    <th>State</th>
                                    <th>Pincode</th>
                                </tr>
                            </thead>

                            <tbody id="bankDetailsTable">
                                @forelse ($bank_details as $index => $bank_detail)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $bank_detail->acc_name }}</td>
                                        <td>{{ $bank_detail->phone }}</td>
                                        <td>{{ $bank_detail->pan_it_no }}</td>
                                        <td>{{ $bank_detail->gstin_uin }}</td>
                                        <td>{{ $bank_detail->bank_name }}</td>
                                        <td>{{ $bank_detail->account_no }}</td>
                                        <td>{{ $bank_detail->ifsc }}</td>
                                        <td>{{ $bank_detail->bank_city }}</td>
                                        <td>{{ $bank_detail->bank_state }}</td>
                                        <td>{{ $bank_detail->bank_pincode }}</td>

                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="text-center">No bank details found.</td>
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

                        const accName = tds[1]?.innerText.toLowerCase() || "";
                        const phone = tds[2]?.innerText.toLowerCase() || "";
                        const bankName = tds[3]?.innerText.toLowerCase() || "";
                        const accountNo = tds[4]?.innerText.toLowerCase() || "";
                        const ifsc = tds[5]?.innerText.toLowerCase() || "";
                        const bankCity = tds[6]?.innerText.toLowerCase() || "";
                        const bankState = tds[7]?.innerText.toLowerCase() || "";
                        const bankPincode = tds[8]?.innerText.toLowerCase() || "";

                        const matches =
                            accName.includes(searchText) ||
                            phone.includes(searchText) ||
                            bankName.includes(searchText) ||
                            accountNo.includes(searchText) ||
                            ifsc.includes(searchText) ||
                            bankCity.includes(searchText) ||
                            bankState.includes(searchText) ||
                            bankPincode.includes(searchText);

                        row.style.display = matches ? "" : "none";
                    });
                }

                searchInput.addEventListener("input", filterTable);
            });
        </script>

    @endsection
