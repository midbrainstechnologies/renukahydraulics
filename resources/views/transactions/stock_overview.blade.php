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
                        <a href="dashboard" class="btn btn-danger">Go to Dashboard</a>
                    </div>
                </div>
            </div>
        </section>



        <!-- List of Parts -->
        <section class="content">
            <div class="container-fluid">
                <div class="card">
                    <div class="input-group input-group mt-2 mb-2 mx-2" style="width: 250px;" bis_skin_checked="1">
                        <input type="text" id="bankDetailsSearchInput" name="table_search"
                            class="form-control float-right" placeholder="Search Bank Details..." fdprocessedid="rsvdw9">

                    </div>

                    <div class="container mt-4">
    <h4 class="mb-4">📊 Stock Overview</h4>

    <div class="row g-4">
        <!-- Total Parts -->
        <div class="col-md-3">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body text-center">
                    <h6 class="text-muted">Total Parts</h6>
                    <h3 class="fw-bold text-primary">{{ $totalParts }}</h3>
                </div>
            </div>
        </div>

        <!-- Total In -->
        <div class="col-md-3">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body text-center">
                    <h6 class="text-muted">Total Stock In</h6>
                    <h3 class="fw-bold text-success">{{ $totalIn }}</h3>
                </div>
            </div>
        </div>

        <!-- Total Out -->
        <div class="col-md-3">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body text-center">
                    <h6 class="text-muted">Total Stock Out</h6>
                    <h3 class="fw-bold text-danger">{{ $totalOut }}</h3>
                </div>
            </div>
        </div>

        <!-- Current Stock -->
        <div class="col-md-3">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body text-center">
                    <h6 class="text-muted">Current Stock (Balance)</h6>
                    <h3 class="fw-bold text-info">{{ $currentStock }}</h3>
                </div>
            </div>
        </div>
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
