@extends('admin.admin-common')
@section('content')
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid my-2">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Models List</h1>
                    </div>
                    <div class="col-sm-6 text-right">
                        <a href="dashboard" class="btn btn-danger">Go to Dashboard</a>
                    </div>
                </div>
            </div>
            <!-- /.container-fluid -->
        </section>
        <!-- Add Main parts content -->
        <section class="content">
            <div class="container-fluid">
                <div class="card">
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger" id="error-message">

                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach

                            </div>
                        @endif

                        @if (session('success'))
                            <div class="alert alert-success" id="success-message">
                                {{ session('success') }}
                            </div>
                        @endif

                        <!-- Add Main parts content -->
                        <form action="{{ route('models.store') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="name">Model Number</label>
                                        <input type="text" name="name" class="form-control" placeholder="Model Number"
                                            required>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="number">Model Name</label>
                                        <input type="text" name="number" class="form-control" placeholder="Model Name"
                                            required>
                                    </div>
                                </div>

                            </div>
                            <div class="pb-5 pt-3">
                                <button type="submit" class="btn btn-primary">Add Model</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- /.Add Main parts content -->



             <div class="container-fluid">
                <div class="card">
                    <div class="card-header">
                        <div class="card-tools">
                            <div class="input-group input-group" style="width: 250px;">
                                <input type="text" id="tableSearch" class="form-control float-right" placeholder="Search by Model No">
                                <div class="input-group-append">
                                    <button type="button" class="btn btn-default">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body table-responsive p-0">
                        <table class="table table-hover text-nowrap table-models-list">
                            <thead>
                                <tr>
                                    <th width="60">ID</th>
                                    <th>Model Number</th>
                                    <th>Model Name</th>
                                    <th width="100">Status</th>
                                    <th width="100">Action</th>
                                </tr>
                            </thead>
                            <tbody id="tableBody">
                                @foreach ($models as $index => $model)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td class="model-number">{{ $model->name }}</td>
                                        <td>{{ $model->number }}</td>
                                        <td>
                                            @if ($model->status)
                                                <svg class="text-success-500 h-6 w-6 text-success"
                                                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                    stroke-width="2" stroke="currentColor" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                            @else
                                                <svg class="text-danger h-6 w-6" xmlns="http://www.w3.org/2000/svg"
                                                    fill="none" viewBox="0 0 24 24" stroke-width="2"
                                                    stroke="currentColor" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z">
                                                    </path>
                                                </svg>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="javascript:void(0);" onclick="openEditModal({{ $model->id }})"
                                                class="text-blue-500"><svg class="filament-link-icon w-4 h-4 mr-1"
                                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                                    fill="currentColor" aria-hidden="true">
                                                    <path
                                                        d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z">
                                                    </path>
                                                </svg></a>
                                            <form action="{{ route('models.destroy', $model->id) }}" method="POST"
                                                style="display:inline;"
                                                onsubmit="return confirm('Are you sure you want to delete this model?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    style="background: none; border: none; padding: 0; cursor: pointer;">
                                                    <svg class="text-danger w-4 h-4 filament-link-icon w-4 h-4 mr-1"
                                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                                        fill="currentColor" aria-hidden="true">
                                                        <path fill-rule="evenodd"
                                                            d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                                                            clip-rule="evenodd"></path>
                                                    </svg>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer clearfix">
                        <ul class="pagination pagination m-0 float-right">
                            <li class="page-item"><a class="page-link" href="#">«</a></li>
                            <li class="page-item"><a class="page-link" href="#">1</a></li>
                            <li class="page-item"><a class="page-link" href="#">2</a></li>
                            <li class="page-item"><a class="page-link" href="#">3</a></li>
                            <li class="page-item"><a class="page-link" href="#">»</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <script>
                document.getElementById("tableSearch").addEventListener("keyup", function () {
                    let searchValue = this.value.toLowerCase();
                    let rows = document.querySelectorAll(".table-models-list tbody tr");

                    rows.forEach(row => {
                        let modelNumber = row.querySelector(".model-number").textContent.toLowerCase();
                        if (modelNumber.includes(searchValue)) {
                            row.style.display = "";
                        } else {
                            row.style.display = "none";
                        }
                    });
                });
            </script>
        </section>
        <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->
    <footer class="main-footer">

        <strong>Copyright &copy;2025 Renuka Hydraulics All rights reserved.
    </footer>

    </div>
    <!-- ./wrapper -->

    </div>
    </div>



    <!-- Edit Modal -->
    <!-- Modal Structure -->
    <div id="editModal" class="fixed inset-0 z-50 hidden bg-gray-500 bg-opacity-50 flex justify-center items-center">
        <div class="bg-white p-6 rounded-lg w-1/3 shadow-lg">
            <h3 class="text-xl font-semibold mb-4">Edit Part</h3>

            <!-- Edit Form -->
            <form action="" method="POST" id="editForm">
                @csrf
                @method('PUT')

                <!-- Hidden ID Field -->
                <input type="hidden" id="editModelId" name="id">


                <!-- Group Name -->
                <div class="mb-4">
                    <label for="editGroupName" class="block">Model Number</label>
                    <input type="text" id="editModelName" name="name" class="mt-1 p-2 border rounded w-full"
                        required>
                </div>
                
                <!-- Group Number -->
                <div class="mb-4">
                    <label for="editGroupNumber" class="block">Model Name</label>
                    <input type="text" id="editModelNumber" name="number" class="mt-1 p-2 border rounded w-full"
                        required>
                </div>

                <!-- Status -->
                <div class="mb-4">
                    <label for="editModelStatus" class="block">Status</label>
                    <select id="editModelStatus" name="status" class="mt-1 p-2 border rounded w-full">
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>

                <!-- Buttons -->
                <div class="flex justify-end">
                    <button type="button" class="px-4 py-2 bg-gray-300 rounded mr-2 btn-danger"
                        onclick="closeEditModal()">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>




    <script>
        function openEditModal(modelId) {
            fetch(`/models/${modelId}/edit`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('editModelId').value = data.id;
                    document.getElementById('editModelNumber').value = data.number;
                    document.getElementById('editModelName').value = data.name;
                    document.getElementById('editModelStatus').value = data.status;

                    const form = document.getElementById('editForm');
                    form.action = `/models/${data.id}`;

                    document.getElementById('editModal').classList.add('show');
                })
                .catch(error => console.error('Error fetching models data:', error));
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.remove('show');
        }
    </script>

    <script>
        window.onload = function() {
            const errorMessage = document.getElementById('error-message');
            if (errorMessage) {
                setTimeout(function() {
                    errorMessage.style.display = 'none';
                }, 2000);
            }
        };


        function showError(message) {
            let errorMessageDiv = document.createElement('div');
            errorMessageDiv.classList.add('alert', 'alert-danger');
            errorMessageDiv.innerHTML = `<ul><li>${message}</li></ul>`;


            document.body.prepend(errorMessageDiv);


            setTimeout(function() {
                errorMessageDiv.style.display = 'none';
            }, 2000);
        }

    </script>
    <script>
        window.onload = function() {
            const successMessage = document.getElementById('success-message');
            if (successMessage) {
                setTimeout(function() {
                    successMessage.style.display = 'none';
                }, 2000);
            }
        };
    </script>

@endsection
