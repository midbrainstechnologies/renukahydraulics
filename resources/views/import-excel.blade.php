@extends('admin.admin-common')
@section('content')
    <div class="content-wrapper d-flex justify-content-center align-items-center"
        style="min-height: 200vh; background-color: #f8f9fa;">
        <div class="container">

            <div class="card shadow-lg border-0 rounded-lg p-4" style="max-width: 500px; margin: auto;">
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

                @if (session('success'))
                    <div id="successAlert" class="alert alert-success fade show" role="alert">
                        {{ session('success') }}
                    </div>

                    <script>
                        setTimeout(function() {
                            let alertBox = document.getElementById('successAlert');
                            if (alertBox) {
                                alertBox.classList.remove('show');
                                alertBox.classList.add('fade');
                                setTimeout(() => alertBox.remove(), 500);
                            }
                        }, 3000);
                    </script>
                @endif

                <div class="card-header bg-success text-white text-center">
                    <h4 class="mb-0">Import Parts Data</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('parts.import.data') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="import_file" class="form-label fw-bold">Select Excel File</label>
                            <input type="file" name="import_file" id="import_file" class="form-control">
                        </div>
                        <div class="row" style="justify-content: space-between;">
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-file-import"></i> Import Data
                            </button>
                        </div>
                         <div class="grid">
                            <a href="{{ route('download.import.format') }}" download="Custom_Filename.pdf" class="btn btn-warning">
                                <i class="fas fa-file"></i> Import Format File
                            </a>
                        </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- FontAwesome for Icons -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>

@endsection
