@extends('admin.admin-common')

@section('content')

<div class="container">
    {{-- Display success or error messages --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" enctype="multipart/form-data" action="{{ route('import-parts') }}">
        @csrf
        <div class="mb-3">
            <label for="file" class="form-label">Upload Excel File</label>
            <input name="file" class="form-control" type="file">
        </div>
        <button type="submit" class="btn btn-primary">Upload</button>
    </form>
</div>

@endsection

