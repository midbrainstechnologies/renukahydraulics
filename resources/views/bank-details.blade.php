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



                        <h5 style="font-family: 'poppins'; color: red">New Bank Details</h5>
                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        <form
                            action="{{ isset($bank_detail) ? route('bank-detail.update', $bank_detail->id) : route('bank-detail.store') }}"
                            method="POST">
                            @csrf
                            @if (isset($bank_detail))
                                @method('PUT')
                            @endif

                            <div class="row">
                                <div class="col-md-3 mb-3">
                                    <label>Acc Name</label>
                                    <input type="text" name="acc_name" class="form-control" placeholder="Acc Name..."
                                        value="{{ $bank_detail->acc_name ?? '' }}">
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label>Phone</label>
                                    <input type="text" name="phone" class="form-control" placeholder="Phone..."
                                        value="{{ $bank_detail->phone ?? '' }}">
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label>State</label>
                                    <select name="state" id="state_id" class="form-control">

                                        <option value="">Select State</option>

                                        @foreach ($states as $state)
                                            <option value="{{ $state->name }}"
                                                {{ old('state', $bank_detail->state ?? '') == $state->name ? 'selected' : '' }}>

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
                                                {{ old('city', $bank_detail->city ?? '') == $city->name ? 'selected' : '' }}>

                                                {{ $city->name }}

                                            </option>
                                        @endforeach

                                    </select>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label>Email</label>
                                    <input type="text" name="email" placeholder="Email..." class="form-control"
                                        value="{{ $bank_detail->email ?? '' }}">
                                </div>


                                <div class="col-md-3 mb-3">
                                    <label>Pincode</label>
                                    <input type="text" name="pincode" placeholder="Pincode..." class="form-control"
                                        value="{{ $bank_detail->pincode ?? '' }}">
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label>Address</label>
                                    <input type="text" name="address" placeholder="Address" class="form-control"
                                        value="{{ $bank_detail->address ?? '' }}">
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label>PAN/IT No.</label>
                                    <input type="text" name="pan_it_no" placeholder="PAN/IT No." class="form-control"
                                        value="{{ $bank_detail->pan_it_no ?? '' }}">
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label>GST/UIN No.</label>
                                    <input type="text" name="gstin_uin" placeholder="GST/UIN No." class="form-control"
                                        value="{{ $bank_detail->gstin_uin ?? '' }}">
                                </div>
                            </div>

                            <hr>

                            <div class="row">
                                <div class="col-md-3 mb-3">
                                    <label>Bank Name</label>
                                    <input type="text" name="bank_name" class="form-control" placeholder="Bank Name..."
                                        value="{{ $bank_detail->bank_name ?? '' }}">
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label>Account Number</label>
                                    <input type="text" name="account_no" class="form-control"
                                        placeholder="Account Number..." value="{{ $bank_detail->account_no ?? '' }}">
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label>IFSC Code</label>
                                    <input type="text" name="ifsc" class="form-control" placeholder="IFSC Code..."
                                        value="{{ $bank_detail->ifsc ?? '' }}">
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label>Bank State</label>
                                    <select name="bank_state" id="bank_state_id" class="form-control">

                                        <option value="">Select Bank State</option>

                                        @foreach ($states as $state)
                                            <option value="{{ $state->name }}"
                                                {{ old('bank_state', $bank_detail->bank_state ?? '') == $state->name ? 'selected' : '' }}>

                                                {{ $state->name }}

                                            </option>
                                        @endforeach

                                    </select>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label>Bank City</label>
                                    <select name="bank_city" id="bank_city_id" class="form-control">

                                        <option value="">Select Bank City</option>

                                        @if (isset($bank_cities))
                                            @foreach ($bank_cities as $city)
                                                <option value="{{ $city->name }}"
                                                    {{ old('bank_city', $bank_detail->bank_city ?? '') == $city->name ? 'selected' : '' }}>

                                                    {{ $city->name }}

                                                </option>
                                            @endforeach
                                        @endif

                                    </select>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label>Bank Pincode</label>
                                    <input type="text" name="bank_pincode" class="form-control"
                                        placeholder="Bank Pincode..." value="{{ $bank_detail->bank_pincode ?? '' }}">
                                </div>

                            </div>

                            <button type="submit"
                                class="btn btn-primary">{{ isset($bank_detail) ? 'Update' : 'Save Details' }}</button>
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
                        <input type="text" id="bankDetailsSearchInput" name="table_search"
                            class="form-control float-right" placeholder="Search Bank Details..." fdprocessedid="rsvdw9">
                        <div class="input-group-append">
                            <button type="button" class="btn btn-default">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>

                    </div>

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
                                    <th width="30">No</th>
                                    <th>Account Name</th>
                                    <th>Phone</th>
                                    <th>Bank Name</th>
                                    <th>Account No.</th>
                                    <th>IFSC</th>
                                    <th>City</th>
                                    <th>State</th>
                                    <th>Pincode</th>
                                    <th width="100">Action</th>
                                </tr>
                            </thead>

                            <tbody id="bankDetailsTable">
                                @forelse ($bank_details as $index => $bank_detail)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $bank_detail->acc_name }}</td>
                                        <td>{{ $bank_detail->phone }}</td>
                                        <td>{{ $bank_detail->bank_name }}</td>
                                        <td>{{ $bank_detail->account_no }}</td>
                                        <td>{{ $bank_detail->ifsc }}</td>
                                        <td>{{ $bank_detail->bank_city }}</td>
                                        <td>{{ $bank_detail->bank_state }}</td>
                                        <td>{{ $bank_detail->bank_pincode }}</td>
                                        <td>
                                            <a href="{{ route('bank-detail.edit', $bank_detail->id) }}"> <svg
                                                    class="filament-link-icon w-4 h-4 mr-1"
                                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                                    fill="currentColor" aria-hidden="true">
                                                    <path
                                                        d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z">
                                                    </path>
                                                </svg></a>
                                            <form action="{{ route('bank-detail.destroy', $bank_detail->id) }}"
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
                                        <td colspan="10" class="text-center">No bank details found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>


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

        <script>
            $('#state_id').change(function() {

                let stateName = $(this).val();

                $.get('/get-cities/' + encodeURIComponent(stateName), function(cities) {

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

            $('#bank_state_id').change(function() {

                let stateName = $(this).val();

                $.get('/get-cities/' + encodeURIComponent(stateName), function(cities) {

                    let html = '<option value="">Select Bank City</option>';

                    cities.forEach(function(city) {

                        html += `
                <option value="${city.name}">
                    ${city.name}
                </option>
            `;
                    });

                    $('#bank_city_id').html(html);
                });
            });
        </script>



    @endsection
