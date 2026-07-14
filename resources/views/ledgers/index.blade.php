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
                        <a href="{{ route('ledgers.list') }}" class="btn btn-primary">Ledgers List</a>
                        <a href="{{ route('transactions.create') }}" class="btn btn-warning">Part Transaction</a>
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


                        <h5 style="font-family: 'poppins'; color: red">Ledger Details</h5>
                        <form method="POST"
                            action="{{ isset($ledger) ? route('ledgers.update', $ledger->id) : route('ledgers.store') }}">
                            @csrf
                            @if (isset($ledger))
                                @method('PUT')
                            @endif

                            <div class="row">
                                <div class="col-md-3 mb-3">
                                    <label for="name">Name</label>
                                    <input type="text" name="name" class="form-control" placeholder="Name"
                                        value="{{ old('name', $ledger->name ?? '') }}" required>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label for="alias">Alias</label>
                                    <input type="text" name="alias" class="form-control" placeholder="Alias"
                                        value="{{ old('alias', $ledger->alias ?? '') }}">
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label for="category">Category</label>
                                    <select name="category" class="form-control">
                                        <option value="" disabled {{ !isset($ledger) ? 'selected' : '' }}>Select
                                            Category</option>
                                        <option value="Customer"
                                            {{ old('category', $ledger->category ?? '') == 'Customer' ? 'selected' : '' }}>
                                            Customer</option>
                                        <option value="Vendor"
                                            {{ old('category', $ledger->category ?? '') == 'Vendor' ? 'selected' : '' }}>
                                            Vendor</option>
                                        <option value="Engineer"
                                            {{ old('category', $ledger->category ?? '') == 'Engineer' ? 'selected' : '' }}>
                                            Engineer</option>
                                    </select>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label for="group_name">Group Name</label>
                                    <select name="group_name" class="form-control">
                                        <option value="" disabled {{ !isset($ledger) ? 'selected' : '' }}>Select
                                            Group
                                            Name</option>
                                        <option value="Sundry Creditors"
                                            {{ old('group_name', $ledger->group_name ?? '') == 'Sundry Creditors' ? 'selected' : '' }}>
                                            Sundry Creditors</option>
                                        <option value="Sundry Debtors"
                                            {{ old('group_name', $ledger->group_name ?? '') == 'Sundry Debtors' ? 'selected' : '' }}>
                                            Sundry Debtors</option>
                                    </select>
                                </div>

                                <!-- Other fields similar to above -->
                                <div class="col-md-3 mb-3">
                                    <label for="address">Address</label>
                                    <textarea type="textarea" row="2" name="address" class="form-control" placeholder="Address"
                                        value="{{ old('address', $ledger->address ?? '') }}"></textarea>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label>State</label>
                                    <select name="state" id="state_id" class="form-control">

                                        <option value="">Select State</option>

                                        @foreach ($states as $state)
                                            <option value="{{ $state->name }}"
                                                {{ old('state', $ledger->state ?? '') == $state->name ? 'selected' : '' }}>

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
                                                {{ old('city', $ledger->city ?? '') == $city->name ? 'selected' : '' }}>

                                                {{ $city->name }}

                                            </option>
                                        @endforeach

                                    </select>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label for="pincode">Pincode</label>
                                    <input type="text" name="pincode" class="form-control" placeholder="Pincode"
                                        value="{{ old('pincode', $ledger->pincode ?? '') }}">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="mobile_no">Mobile No.</label>
                                    <input type="text" name="mobile_no" id="ledger_mobile" class="form-control"
                                        placeholder="Mobile" value="{{ old('mobile_no', $ledger->mobile_no ?? '') }}">
                                    <div class="invalid-feedback">Mobile No already exists</div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="pan_it_no">PAN/IT No.</label>
                                    <input type="text" name="pan_it_no" class="form-control" placeholder="PAN/IT No"
                                        value="{{ old('pan_it_no', $ledger->pan_it_no ?? '') }}">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="gstin_uin">GSTIN/UIN</label>
                                    <input type="text" name="gstin_uin" class="form-control" placeholder="GSTIN/UIN"
                                        value="{{ old('gstin_uin', $ledger->gstin_uin ?? '') }}">
                                </div>

                                <div class="col-md-3 mb-3" style="display: none">
                                    <label for="opening_balance">Opening Balance</label>
                                    <input type="number" name="opening_balance" placeholder="Opening Balance"
                                        class="form-control"
                                        value="{{ old('opening_balance', $ledger->opening_balance ?? '') }}">
                                </div>

                                <div class="col-md-3 mb-3" style="display: none">
                                    <label for="balance_type">Balance Type</label>
                                    <select name="balance_type" class="form-control">
                                        <option value="debit"
                                            {{ old('balance_type', $ledger->balance_type ?? '') == 'debit' ? 'selected' : '' }}>
                                            Debit</option>
                                        <option value="credit"
                                            {{ old('balance_type', $ledger->balance_type ?? '') == 'credit' ? 'selected' : '' }}>
                                            Credit</option>
                                    </select>
                                </div>
                            </div>

                            <button class="btn btn-primary" id="saveBtnLedger" type="submit">
                                {{ isset($ledger) ? 'Update' : 'Save' }}
                            </button>
                        </form>

                    </div>

                </div>
            </div>
        </section>

        <hr>

        <section class="content">
            <div class="container-fluid">
                <div class="card">
                    <div class="input-group input-group mt-2 mb-2 mx-2" style="width: 250px;" bis_skin_checked="1">
                        <input type="text" id="ledgerSearchInput" name="table_search"
                            class="form-control float-right" placeholder="Search Ledger..." fdprocessedid="rsvdw9">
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
                                    <th width="40">No</th>
                                    <th>Category</th>
                                    <th>Name</th>
                                    <th>Alias</th>
                                    <th>Group</th>
                                    <th>Address</th>
                                    <th>Mobile</th>
                                    <th>City</th>
                                    <th>State</th>
                                    <th style="display: none">Current Balance</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="ledgerDetailsTable">
                            @foreach ($ledgers as $index => $ledger)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $ledger->category }}</td>
                                    <td>{{ $ledger->name }}</td>
                                    <td>{{ $ledger->alias }}</td>
                                    <td>{{ $ledger->group_name }}</td>
                                    <td>{!! wordwrap($ledger->address, 20, '<br>') !!}</td>

                                    <script>
                                        // Initialize Bootstrap tooltips
                                        const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]')
                                        const tooltipList = [...tooltipTriggerList].map(el => new bootstrap.Tooltip(el))
                                    </script>

                                    <td>{{ $ledger->mobile_no }}</td>
                                    <td>{{ $ledger->city }}</td>
                                    <td>{{ $ledger->state }}</td>
                                    <td style="display: none">{{ number_format($ledger->current_balance, 2) }}</td>
                                    <td>
                                        <a href="{{ route('ledgers.edit', $ledger->id) }}"> <svg
                                                class="filament-link-icon w-4 h-4 mr-1" xmlns="http://www.w3.org/2000/svg"
                                                viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                <path
                                                    d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z">
                                                </path>
                                            </svg></a>
                                        <form action="{{ route('ledgers.destroy', $ledger->id) }}" method="POST"
                                            style="display:inline-block;" onsubmit="return confirm('Are you sure?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                style="background: none; border: none; padding: 0; cursor: pointer;"><svg
                                                    class="text-danger w-4 h-4 mr-1" xmlns="http://www.w3.org/2000/svg"
                                                    viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                    <path fill-rule="evenodd"
                                                        d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                                                        clip-rule="evenodd"></path>
                                                </svg></button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </section>
        <script>
            document.addEventListener("DOMContentLoaded", function() {

                const mobileInput = document.getElementById("ledger_mobile");
                const saveBtn = document.querySelector("#saveBtnLedger");

                // Disable save initially
                if (saveBtn) saveBtn.disabled = false;

                mobileInput.addEventListener("keyup", function() {
                    let mobile = this.value.trim();

                    if (mobile.length === 0) {
                        mobileInput.classList.remove("is-invalid", "is-valid");
                        saveBtn.disabled = false;
                        return;
                    }

                    fetch(`/check-ledger-mobile?mobile=${mobile}`)
                        .then(res => res.json())
                        .then(data => {
                            if (data.exists) {
                                mobileInput.classList.add("is-invalid");
                                mobileInput.classList.remove("is-valid");
                                saveBtn.disabled = true;
                            } else {
                                mobileInput.classList.add("is-valid");
                                mobileInput.classList.remove("is-invalid");
                                saveBtn.disabled = false;
                            }
                        });
                });
            });
        </script>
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
                const searchInput = document.getElementById("ledgerSearchInput");
                const tableRows = document.querySelectorAll("#ledgerDetailsTable tr");

                function filterTable() {
                    const searchText = searchInput.value.toLowerCase().trim();

                    tableRows.forEach(row => {
                        const tds = row.querySelectorAll("td");

                        const category = tds[1]?.innerText.toLowerCase() || "";
                        const name = tds[2]?.innerText.toLowerCase() || "";
                        const alias = tds[3]?.innerText.toLowerCase() || "";
                        const group_name = tds[4]?.innerText.toLowerCase() || "";
                        const address = tds[5]?.innerText.toLowerCase() || "";
                        const mobile_no = tds[6]?.innerText.toLowerCase() || "";
                        const city = tds[7]?.innerText.toLowerCase() || "";
                        const state = tds[8]?.innerText.toLowerCase() || "";

                        const matches =
                            category.includes(searchText) ||
                            name.includes(searchText) ||
                            alias.includes(searchText) ||
                            group_name.includes(searchText) ||
                            address.includes(searchText) ||
                            mobile_no.includes(searchText) ||
                            city.includes(searchText) ||
                            state.includes(searchText);

                        row.style.display = matches ? "" : "none";
                    });
                }

                searchInput.addEventListener("input", filterTable);
            });
        </script>
        <script>
            ript>
            document.addEventListener("DOMContentLoaded", function() {

                let id = "{{ $ledger->id ?? '' }}";
                let saveBtn = document.getElementById("saveBtn");

                let duplicatePhone = false;

                function toggleButton() {
                    if (duplicatePhone) {
                        saveBtn.disabled = true;
                    } else {
                        saveBtn.disabled = false;
                    }
                }

                function checkUnique(fieldName, fieldValue, id = null) {
                    return fetch("{{ route('ledger.checkUnique') }}", {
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
                document.querySelector("input[name='mobile_no']").addEventListener("blur", function() {
                    let value = this.value;

                    checkUnique("phone", value, id).then(result => {
                        let error = document.getElementById("phone-error");

                        if (result.exists) {
                            duplicatePhone = true;
                            error.innerHTML = "Mobile Number already exists";
                            error.style.color = "red";
                        } else {
                            duplicatePhone = false;
                            error.innerHTML = "";
                        }
                        toggleButton();
                    });
                });
        </script>


    @endsection
