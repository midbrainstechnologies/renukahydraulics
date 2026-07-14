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

    <style>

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
                        <a href="export-parts" class="btn btn-primary">Download Excel Parts</a>
                        <a href="{{ route('parts.import') }}" class="btn btn-primary">Import Excel</a>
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



                        <h5 style="font-family: 'poppins'; color: red">Add New User</h5>
                        <form action="{{ isset($editUser) ? route('update.user', $editUser->id) : route('store.user') }}"
                            method="POST" onkeydown="return event.key !== 'Enter';">
                            @csrf
                            @if (isset($editUser))
                                @method('PUT')
                            @endif

                            <div class="row">

                                <div class="col-md-3">
                                    <label>Name</label>
                                    <input type="text" name="name" class="form-control"
                                        value="{{ old('name', $editUser->name ?? '') }}">
                                </div>

                                <div class="col-md-3">
                                    <label>Email</label>
                                    <input type="email" name="email" class="form-control"
                                        value="{{ old('email', $editUser->email ?? '') }}">
                                </div>

                                <div class="col-md-3">
                                    <label>Mobile</label>
                                    <input type="text" name="mobile" class="form-control"
                                        value="{{ old('mobile', $editUser->mobile ?? '') }}">
                                </div>

                                <div class="col-md-3">
                                    <label>Password {{ isset($editUser) ? '(Blank to keep same)' : '' }}</label>
                                    <input type="text" name="password" class="form-control">
                                </div>

                                <div class="col-md-3">
                                    <label>Address</label>
                                    <input type="text" name="address1" class="form-control"
                                        value="{{ old('address1', $editUser->address1 ?? '') }}">
                                </div>

                                <div class="col-md-3">
                                    <label>Address 2</label>
                                    <input type="text" name="address2" class="form-control"
                                        value="{{ old('address2', $editUser->address2 ?? '') }}">
                                </div>

                                <div class="col-md-3">
                                    <label>Status</label>
                                    <select name="status" class="form-control">
                                        <option value="1"
                                            {{ old('status', $editUser->status ?? '') == 1 ? 'selected' : '' }}>Active
                                        </option>
                                        <option value="0"
                                            {{ old('status', $editUser->status ?? '') == 0 ? 'selected' : '' }}>Inactive
                                        </option>
                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <label>Select Store</label>
                                    <select name="store_id" class="form-control">
                                        <option value="">-- Select Store --</option>
                                        @foreach ($stores as $store)
                                            <option value="{{ $store->id }}"
                                                {{ old('store_id', $editUser->store_id ?? '') == $store->id ? 'selected' : '' }}>
                                                {{ $store->name }} - {{ $store->location }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                            </div>

                            <div class="pt-3">
                                <button type="submit" class="btn btn-primary">
                                    {{ isset($editUser) ? 'Update User' : 'Add User' }}
                                </button>

                                @if (isset($editUser))
                                    <a href="{{ route('create.user') }}" class="btn btn-secondary">Cancel</a>
                                @endif
                            </div>
                        </form>


                    </div>
                </div>
            </div>
        </section>


        <section class="content">
            <div class="container-fluid">
                <div class="card">
                    <div class="card-body">

                        <table class="table table-bordered">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Mobile</th>
                                    <th>Store</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $u)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $u->name }}</td>
                                        <td>{{ $u->email }}</td>
                                        <td>{{ $u->mobile }}</td>
                                        <td>{{ $u->store->name ?? '-' }}</td>
                                        <td class="bg-gray">{{ $u->role }}</td>
                                        <td>
                                            <span class="badge {{ $u->status ? 'bg-success' : 'bg-danger' }}">
                                                {{ $u->status ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('edit.user', $u->id) }}" class="text-primary"><i
                                                    class="fa fa-pen"></i></a>


                                            <form action="{{ route('delete.user', $u->id) }}" method="POST"
                                                class="d-inline">
                                                @csrf @method('DELETE')
                                                <a class="text-danger" onclick="return confirm('Delete user?')">
                                                    <i class="fa fa-trash"></i>
                                                </a>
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



        <!-- jQuery -->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

        <!-- SweetAlert2 -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>



    @endsection
