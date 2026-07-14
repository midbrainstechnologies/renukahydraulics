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

                        <a href="#" id="exportBtn" class="btn btn-success">
                            <i class="fas fa-file-excel"></i> Export Part Details
                        </a>

                        <script>
                            document.getElementById('exportBtn').addEventListener('click', function() {
                                const params = new URLSearchParams({
                                    model_id: document.getElementById('modelFilter')?.value || '',
                                    group_id: document.getElementById('groupFilter')?.value || '',
                                    search: document.getElementById('searchInput')?.value || ''
                                });
                                window.location.href = "{{ route('export-parts-table') }}?" + params.toString();
                            });
                        </script>


                    </div>
                </div>
            </div>
        </section>

        <!--Product List -->
        <section class="content">
            <div class="container-fluid">
                <div class="card">

                    <div class="container mt-4">

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="fw-bold" style="font-family: Verdana, Geneva, Tahoma, sans-serif">Part Details</h4>

                        </div>



                        <div class="card-body table-responsive p-0">
                            <div class="input-group input-group" style="width: 250px;" bis_skin_checked="1">
                                <input type="text" id="partsSearchInput" class="form-control "
                                    placeholder="Search parts...">
                                <div class="input-group-append">
                                    <button type="button" class="btn btn-default">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>

                            <div id="partsContainer" style="max-height: 700px; overflow-y: auto;">
                                <table class="table table-striped table-hover text-nowrap table-parts-list my-4">
                                    <thead class="pl-thead" style="position: sticky; top:0px;">
                                        <tr>
                                            <th>Sl No.</th>
                                            <th>Part No.</th>
                                            <th>Description</th>
                                            <th>Quantity</th>
                                            <th>Rate</th>
                                            <th>Per</th>
                                            <th>HSN Code</th>
                                            <th>GST</th>
                                            <th>Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody id="partsTable">
                                        {{-- Rows loaded via AJAX --}}
                                    </tbody>
                                </table>
                                <div id="loadingMessage" class="text-center py-2">Loading...</div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
    </div>
    </section>


    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const partsTable = document.getElementById("partsTable");
            const container = document.getElementById("partsContainer");
            const searchInput = document.getElementById("partsSearchInput");
            const loadingMessage = document.getElementById("loadingMessage");

            let offset = 0;
            let loading = false;
            let finished = false;
            let searchTerm = '';

            function loadParts(reset = false) {
                if (loading || finished) return;
                loading = true;
                loadingMessage.style.display = 'block';

                if (reset) {
                    offset = 0;
                    partsTable.innerHTML = '';
                    finished = false;
                }

                fetch(`{{ route('partdetails.index') }}?offset=${offset}&search=${encodeURIComponent(searchTerm)}`, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(res => res.json())
                    .then(parts => {
                        if (parts.length === 0) {
                            finished = true;
                            loadingMessage.innerText = 'No more parts';
                            loading = false;
                            return;
                        }
                        if (!Array.isArray(parts)) return;

                        parts.forEach((part, index) => {
                            const typeLabel = part.type == 1 ? 'pcs' :
                                part.type == 2 ? 'mtr' :
                                part.type == 3 ? 'ltr' : '';

                            const qty = part.stock ? parseFloat(part.stock).toFixed(2) + ' ' +
                                typeLabel : '-';
                            const rate = part.selling_price ? parseFloat(part.selling_price).toFixed(
                                2) : '-';
                            const amount = (part.stock && part.selling_price) ?
                                (parseFloat(part.stock) * parseFloat(part.selling_price)).toFixed(2) :
                                '-';

                            const row = `
                        <tr>
                            <td>${offset + index + 1}</td>
                            <td>${part.number ?? '-'}</td>
                            <td>${part.name ?? '-'}</td>
                            <td>${qty}</td>
                            <td>${rate}</td>
                            <td>${typeLabel}</td>
                            <td>${part.hs_code ?? '-'}</td>
                            <td>${part.gst ?? '-'}</td>
                            <td class="bg-danger text-right" style="font-weight: 600 !important; padding-right: 10px !important;">${amount}</td>
                        </tr>
                    `;
                            partsTable.insertAdjacentHTML('beforeend', row);
                        });

                        offset += parts.length;
                        loading = false;
                        loadingMessage.style.display = 'none';
                    })
                    .catch(err => {
                        console.error(err);
                        loadingMessage.innerText = 'Error loading parts';
                        loading = false;
                    });
            }

            // Initial load
            loadParts();

            // Infinite scroll
            container.addEventListener('scroll', function() {
                if (container.scrollTop + container.clientHeight >= container.scrollHeight - 50) {
                    loadParts();
                }
            });

            // Live search
            let debounceTimeout = null;
            searchInput.addEventListener('input', function() {
                clearTimeout(debounceTimeout);
                debounceTimeout = setTimeout(() => {
                    searchTerm = searchInput.value.trim();
                    finished = false;
                    loadParts(true); // reset table
                }, 300);
            });
        });
    </script>
@endsection
