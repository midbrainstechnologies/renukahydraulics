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

<div class="content-wrapper">
<section class="content">
<div class="container-fluid">

<div class="card mt-3">
<div class="card-body">

<h5 class="mb-3 text-danger">
    {{ isset($editStore) ? 'Edit Store' : 'Select Store to Edit' }}
</h5>

@if(isset($editStore))
<form action="{{ route('updatestore', $editStore->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="row">
        <div class="col-md-4">
            <label>Store Name</label>
            <input type="text" name="name" class="form-control"
                   value="{{ old('name', $editStore->name) }}">
        </div>

        <div class="col-md-4">
            <label>Location</label>
            <input type="text" name="location" class="form-control"
                   value="{{ old('location', $editStore->location) }}">
        </div>

        {{-- <div class="col-md-2">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="1" {{ $editStore->status == 1 ? 'selected' : '' }}>Active</option>
                <option value="0" {{ $editStore->status == 0 ? 'selected' : '' }}>Inactive</option>
            </select>
        </div> --}}

        <div class="col-md-2 d-flex align-items-end">
            <button class="btn btn-primary w-100">Update Store</button>
        </div>
    </div>
</form>

<hr>
@endif


<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>#</th>
            <th>Store Name</th>
            <th>Location</th>
            {{-- <th>Status</th> --}}
            <th width="120">Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($stores as $index => $store)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $store->name }}</td>
                <td>{{ $store->location }}</td>
                {{-- <td>
                    <span class="badge {{ $store->status ? 'bg-success' : 'bg-danger' }}">
                        {{ $store->status ? 'Active' : 'Inactive' }}
                    </span>
                </td> --}}
                <td>
                    <a href="{{ route('editstore.open', $store->id) }}"
                       class="text-primary">
                        <i class="fa fa-pen"></i>
                    </a>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

</div>
</section>
</div>
    @endsection
