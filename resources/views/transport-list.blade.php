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
                        <a href="{{route('export-transport')}}" class="btn btn-success">
                            <i class="fas fa-file-excel"></i> Export Transport Details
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
                        <input type="text" id="transportSearchInput" name="table_search" class="form-control float-right"
                            placeholder="Search Transport Details..." fdprocessedid="rsvdw9">
                        <div class="input-group-append">
                                    <button type="button" class="btn btn-default">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                    </div>
                    {{-- <input type="text" id="searchInput" class="form-control mb-3" placeholder="Search Parts..."> --}}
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
                                    <th width="60">No</th>
                                    <th>Vehicle Details</th>
                                    <th>Transport Name</th>
                                    <th>Party Name</th>
                                    <th>Phone</th>
                                    <th>Address</th>
                                    <th>State</th>
                                    <th>City</th>
                                    <th>Pincode</th>
                                    <th>From-To</th>
                                    <th width="100">Action</th>
                                </tr>
                            </thead>

                            <tbody id="transportTable">
                                @forelse ($transports as $index => $transport)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $transport->vehicle_details }}</td>
                                        <td>{{ $transport->transport_name }}</td>
                                        <td>{{ $transport->party_name }}</td>
                                        <td>{{ $transport->phone }}</td>
                                        <td>{{ $transport->address }}</td>
                                        <td>{{ $transport->state }}</td>
                                        <td>{{ $transport->city }}</td>
                                        <td>{{ $transport->pincode }}</td>
                                        <td>{{ $transport->from_to }}</td>
                                        <td>
                                            <a href="{{ route('transport.edit', $transport->id) }}"> <svg
                                                    class="filament-link-icon w-4 h-4 mr-1"
                                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                                    fill="currentColor" aria-hidden="true">
                                                    <path
                                                        d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z">
                                                    </path>
                                                </svg></a>
                                            <form action="{{ route('transport.destroy', $transport->id) }}" method="POST"
                                                style="display:inline-block;" onsubmit="return confirm('Are you sure?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    style="background: none; border: none; padding: 0; cursor: pointer;"><svg
                                                        class="text-danger w-4 h-4 mr-1"
                                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                                        fill="currentColor" aria-hidden="true">
                                                        <path fill-rule="evenodd"
                                                            d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                                                            clip-rule="evenodd"></path>
                                                    </svg></button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="text-center">No transport records found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>


                    </div> <!-- End of card-body -->
                    </div>
                </div> <!-- End of card -->
            </div> <!-- End of container-fluid -->
        </section>



        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const searchInput = document.getElementById("transportSearchInput");
                const tableRows = document.querySelectorAll("#transportTable tr");

                function filterTable() {
                    const searchText = searchInput.value.toLowerCase().trim();

                    tableRows.forEach(row => {
                        const tds = row.querySelectorAll("td");

                        const vehicleDetails = tds[1]?.innerText.toLowerCase() || "";
                        const transportName = tds[2]?.innerText.toLowerCase() || "";
                        const partyName = tds[3]?.innerText.toLowerCase() || "";
                        const phone = tds[4]?.innerText.toLowerCase() || "";
                        const address = tds[5]?.innerText.toLowerCase() || "";
                        const state = tds[6]?.innerText.toLowerCase() || "";
                        const pincode = tds[7]?.innerText.toLowerCase() || "";
                        const fromTo = tds[8]?.innerText.toLowerCase() || "";

                        const matches =
                            vehicleDetails.includes(searchText) ||
                            transportName.includes(searchText) ||
                            partyName.includes(searchText) ||
                            phone.includes(searchText) ||
                            address.includes(searchText) ||
                            state.includes(searchText) ||
                            pincode.includes(searchText) ||
                            fromTo.includes(searchText);

                        row.style.display = matches ? "" : "none";
                    });
                }

                searchInput.addEventListener("input", filterTable);
            });
        </script>






    @endsection
