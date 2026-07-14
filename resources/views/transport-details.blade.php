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

        <!-- Add New Part Form -->
        <section class="content">
            <div class="container-fluid">
                <div class="card">
                    <div class="card-body">
                        @if ($errors->any())
                            <div id="errorAlert" class="alert alert-danger fade show" role="alert">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>

                            </div>

                            <script>
                                setTimeout(function() {
                                    let alertBox = document.getElementById('errorAlert');
                                    if (alertBox) {
                                        alertBox.classList.remove('show');
                                        alertBox.classList.add('fade');
                                        setTimeout(() => alertBox.remove(), 500);
                                    }
                                }, 3000);
                            </script>
                        @endif



                        <h5 style="font-family: 'poppins'; color: red">Add New Transport</h5>
                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        <form
                            action="{{ isset($transport) ? route('transport.update', $transport->id) : route('transport.store') }}"
                            method="POST">
                            @csrf
                            @if (isset($transport))
                                @method('PUT')
                            @endif

                            <div class="row">

                                <div class="col-md-3 mb-3">
                                    <label>Vehicle Details</label>
                                    <input type="text" name="vehicle_details" class="form-control"
                                        placeholder="Vehicle Details..."
                                        value="{{ old('vehicle_details', $transport->vehicle_details ?? '') }}">
                                    <small id="vehicle-error"></small>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label>Transport Name</label>
                                    <input type="text" name="transport_name" class="form-control"
                                        placeholder="Transport Name..." value="{{ $transport->transport_name ?? '' }}">
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label>Party Name</label>
                                    <input type="text" name="party_name" placeholder="Party Name..." class="form-control"
                                        value="{{ $transport->party_name ?? '' }}">
                                </div>


                                <div class="col-md-3 mb-3">
                                    <label>Phone</label>
                                    <input type="text" name="phone" class="form-control" placeholder="Phone..."
                                        value="{{ old('phone', $transport->phone ?? '') }}">
                                    <small id="phone-error"></small>
                                </div>




                                <div class="col-md-3 mb-3">
                                    <label>Address</label>
                                    <input type="text" name="address" placeholder="Address..." class="form-control"
                                        value="{{ $transport->address ?? '' }}">
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label>State</label>
                                    <select name="state" id="state_id" class="form-control">

                                        <option value="">Select State</option>

                                        @foreach ($states as $state)
                                            <option value="{{ $state->name }}"
                                                {{ old('state', $transport->state ?? '') == $state->name ? 'selected' : '' }}>

                                                {{ $state->name }}

                                            </option>
                                        @endforeach

                                    </select>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label>City</label>
                                    <select name="city" id="city_id" class="form-control">

                                        <option value="">Select City</option>

                                        @foreach ($cities as $city)
                                            <option value="{{ $city->name }}"
                                                {{ old('city', $transport->city ?? '') == $city->name ? 'selected' : '' }}>

                                                {{ $city->name }}

                                            </option>
                                        @endforeach

                                    </select>
                                </div>



                                <div class="col-md-3 mb-3">
                                    <label>Pincode</label>
                                    <input type="text" name="pincode" placeholder="Pincode..." class="form-control"
                                        value="{{ $transport->pincode ?? '' }}">
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label>From/To</label>
                                    <input type="text" name="from_to" placeholder="From/To..." class="form-control"
                                        value="{{ $transport->from_to ?? '' }}">
                                </div>
                            </div>

                            <button type="submit" id="saveBtn"
                                class="btn btn-primary">{{ isset($transport) ? 'Update' : 'Save Details' }}</button>
                        </form>

                    </div>

                </div>
            </div>
        </section>

        <!-- List of Parts -->
        <section class="content">
            <div class="container-fluid">
                <div class="card">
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
                        <table class="table table-hover text-nowrap table-parts-list mt-4">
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
                                            <form action="{{ route('transport.destroy', $transport->id) }}"
                                                method="POST" style="display:inline-block;"
                                                onsubmit="return confirm('Are you sure?');">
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
                        const fromTo = tds[9]?.innerText.toLowerCase() || "";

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

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

        <script>
            $('#state_id').change(function() {

                let stateId = $(this).val();

                $.get('/get-cities/' + stateId, function(cities) {

                    let html = '<option value="">Select City</option>';

                    cities.forEach(function(city) {

                        html += `
                <option value="${city.name}">
                    ${city.name}
                </option>
            `;
                    });

                    $('#city_id').html(html);
                });
            });
        </script>

        <script>
            document.addEventListener("DOMContentLoaded", function() {

                let id = "{{ $transport->id ?? '' }}";
                let saveBtn = document.getElementById("saveBtn");

                let duplicatePhone = false;
                let duplicateVehicle = false;

                function toggleButton() {
                    if (duplicatePhone || duplicateVehicle) {
                        saveBtn.disabled = true;
                    } else {
                        saveBtn.disabled = false;
                    }
                }

                function checkUnique(fieldName, fieldValue, id = null) {
                    return fetch("{{ route('transport.checkUnique') }}", {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json",
                                "X-CSRF-TOKEN": "{{ csrf_token() }}"
                            },
                            body: JSON.stringify({
                                field: fieldName,
                                value: fieldValue,
                                id: id
                            })
                        })
                        .then(res => res.json());
                }

                // PHONE CHECK
                document.querySelector("input[name='phone']").addEventListener("blur", function() {
                    let value = this.value;

                    checkUnique("phone", value, id).then(result => {
                        let error = document.getElementById("phone-error");

                        if (result.exists) {
                            duplicatePhone = true;
                            error.innerHTML = "Phone already exists";
                            error.style.color = "red";
                        } else {
                            duplicatePhone = false;
                            error.innerHTML = "";
                        }
                        toggleButton();
                    });
                });

                // VEHICLE DETAILS CHECK
                document.querySelector("input[name='vehicle_details']").addEventListener("blur", function() {
                    let value = this.value;

                    checkUnique("vehicle_details", value, id).then(result => {
                        let error = document.getElementById("vehicle-error");

                        if (result.exists) {
                            duplicateVehicle = true;
                            error.innerHTML = "Vehicle details already exists";
                            error.style.color = "red";
                        } else {
                            duplicateVehicle = false;
                            error.innerHTML = "";
                        }
                        toggleButton();
                    });
                });

            });
        </script>




    @endsection
