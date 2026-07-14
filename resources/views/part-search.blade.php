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

                        <a href="{{ route('export.inventory') }}" class="btn btn-success">
                            <i class="fas fa-file-excel"></i> Export Inventory
                        </a>

                    </div>
                </div>
            </div>
        </section>

        <!--Product List -->
        <section class="content">
            <div class="container-fluid">
                <div class="card">
                    <div class="container mt-4">
                    <form method="GET" action="{{ route('part-search.index') }}" class="mb-3" id="">
                        <div class="input-group my-2 mx-2" style="width: 250px;">
                            <input type="text" name="search" id="searchInputList" class="form-control"
                                placeholder="Search Parts..." value="{{ request('search') }}">
                            <div class="input-group-append">
                                <button type="button" class="btn btn-default">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </form>



                    <div class="table-responsive rounded" style="max-height: 700px">

                        <table class="table table-bordered table-striped">
                            <thead class="table-dark" style="position: sticky; top: 0px;">
                                <tr>
                                    <th>Brand Name</th>
                                    <th>Part Number</th>
                                    <th>Part Name</th>
                                    <th>Base Price</th>
                                    <th>Cost Price</th>
                                    <th>Selling Price</th>
                                    <th>HSN Code</th>
                                    <th>GST Details</th>
                                    <th>Shelf Number</th>
                                    <th>Availability</th>
                                    <th>Remarks</th>
                                </tr>
                            </thead>
                            <tbody class="ps-tbody" id="partsListTable">
                                @foreach ($parts as $part)
                                    <tr>
                                        <td>{{ $part->size }}</td>
                                        <td>{{ $part->number }}</td>
                                        <td>{{ $part->name }}</td>
                                        <td>{{ number_format((float) $part->base_price, 2) }}</td>
                                        <td>{{ number_format((float) $part->cost_price, 2) }}</td>
                                        <td>{{ number_format((float) $part->selling_price, 2) }}</td>
                                        <td>{{ $part->hs_code }}</td>
                                        <td>{{ $part->gst_details }}</td>
                                        <td>{{ $part->shelf_number }}</td>
                                        <td>{{ $part->availability }}</td>
                                        <td>{{ $part->remarks }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <!-- Pagination Links -->
                        <div class="d-flex justify-content-center mt-3">
                            @if ($parts->lastPage() > 1)
                                <ul class="pagination">
                                    <!-- First Page Link -->
                                    <li class="page-item {{ $parts->currentPage() == 1 ? 'disabled' : '' }}">
                                        <a class="page-link" href="{{ $parts->url(1) }}">First</a>
                                    </li>

                                    <!-- Previous Page Link -->
                                    <li class="page-item {{ $parts->onFirstPage() ? 'disabled' : '' }}">
                                        <a class="page-link" href="{{ $parts->previousPageUrl() }}">«</a>
                                    </li>

                                    <!-- Page Numbers -->
                                    @for ($i = max(1, $parts->currentPage() - 2); $i <= min($parts->lastPage(), $parts->currentPage() + 2); $i++)
                                        <li class="page-item {{ $parts->currentPage() == $i ? 'active' : '' }}">
                                            <a class="page-link" href="{{ $parts->url($i) }}">{{ $i }}</a>
                                        </li>
                                    @endfor

                                    <!-- Next Page Link -->
                                    <li
                                        class="page-item {{ $parts->currentPage() == $parts->lastPage() ? 'disabled' : '' }}">
                                        <a class="page-link" href="{{ $parts->nextPageUrl() }}">»</a>
                                    </li>

                                    <!-- Last Page Link -->
                                    <li
                                        class="page-item {{ $parts->currentPage() == $parts->lastPage() ? 'disabled' : '' }}">
                                        <a class="page-link" href="{{ $parts->url($parts->lastPage()) }}">Last</a>
                                    </li>
                                </ul>
                            @endif
                        </div>
                    </div>
                </div>


                        <script>
                            document.addEventListener("DOMContentLoaded", function() {
                                const searchInput = document.getElementById("searchInputList");

                                searchInput.addEventListener("input", function() {
                                    const searchText = this.value.trim();

                                    fetch(`{{ route('part-search.index') }}?search=${encodeURIComponent(searchText)}`, {
                                            headers: {
                                                "X-Requested-With": "XMLHttpRequest"
                                            }
                                        })
                                        .then(response => response.json())
                                        .then(data => {
                                            if (data.html) {
                                                document.getElementById("partsListTable").innerHTML = data.html;
                                            }
                                        })
                                        .catch(error => console.error('Error fetching search results:', error));
                                });
                            });
                        </script>



                    @endsection
