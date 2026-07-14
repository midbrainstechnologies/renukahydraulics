@extends('admin.admin-common')
@section('content')


    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid my-2">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>{{ isset($commonPart) ? 'Update Common Parts' : 'Common Parts List' }}</h1>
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
                        <form
                            action="{{ isset($commonPart) ? route('commonParts.update', $commonPart->id) : route('commonParts.store') }}"
                            method="POST">
                            @csrf
                            @if (isset($commonPart))
                                @method('PUT') <!-- Use PUT for updates -->
                            @endif

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="name">Select Common Parts</label>
                                        <input type="text" id="partSearch" class="form-control"
                                            placeholder="Search Part">
                                        <ul id="partsList" class="list-group mt-2"
                                            style="max-height: 200px; overflow-y: auto;">
                                            @php
                                                $selectedParts = isset($commonPart) ? $commonPart->parts_id : [];

                                                // Ensure it's always an array
                                                if (!is_array($selectedParts)) {
                                                    $selectedParts = json_decode($selectedParts, true) ?? [];
                                                }
                                            @endphp


                                            @foreach ($parts as $part)
                                                <li class="list-group-item d-flex align-items-center">
                                                    <input type="checkbox" name="selected_parts[]"
                                                        value="{{ $part->id }}" id="part-{{ $part->id }}"
                                                        class="form-check-input me-2"
                                                        {{ in_array($part->id, $selectedParts ?? []) ? 'checked' : '' }}>
                                                    <label for="part-{{ $part->id }}">{{ $part->number }}</label>
                                                </li>
                                            @endforeach

                                        </ul>

                                    </div>
                                </div>
                                <!-- Optional fields for name and number -->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="name">Group Name (optional)</label>
                                        <input type="text" name="name" id="name" class="form-control"
                                            value="{{ $commonPart->name ?? '' }}">
                                    </div>

                                    <div class="mb-3">
                                        <label for="number">Group Number (optional)</label>
                                        <input type="text" name="number" id="number" class="form-control"
                                            value="{{ $commonPart->number ?? '' }}">
                                    </div>
                                </div>
                            </div>


                            <div class="pb-5 pt-3">
                                <button type="submit" class="btn btn-primary">
                                    {{ isset($commonPart) ? 'Update Group' : 'Add New Group' }}
                                </button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>

            <!-- /.Add Main parts content -->

            {{-- @isset($commonParts)
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Common Part Name</th>
                            <th>Number</th>
                            <th>Selected Parts</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($commonParts as $commonPart)
                            <tr>
                                <td>{{ $commonPart->name }}</td>
                                <td>{{ $commonPart->number }}</td>
                                <td>
                                    @php
                                        // Ensure parts_id is an array
                                        $selectedParts = is_array($commonPart->parts_id)
                                            ? $commonPart->parts_id
                                            : json_decode($commonPart->parts_id, true);
                                        $partsNames = \App\Models\Part::whereIn('id', $selectedParts)
                                            ->pluck('number')
                                            ->toArray();
                                    @endphp
                                    @foreach ($partsNames as $partName)
                                        <span>{{ $partName }}</span><br>
                                    @endforeach
                                </td>
                                <td>
                                    <a href="{{ route('commonParts.edit', $commonPart->id) }}" class="btn btn-primary">Edit</a>
                                    <form action="{{ route('commonParts.destroy', $commonPart->id) }}" method="POST"
                                        style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger"
                                            onclick="return confirmDelete()">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endisset --}}

            <script>
                function confirmDelete() {
                    return confirm("Are you sure you want to delete this common parts group?");
                }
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
            <h3 class="text-xl font-semibold mb-4">Edit Group</h3>

            <!-- Edit Form -->
            <form action="" method="POST" id="editForm">
                @csrf
                @method('PUT')

                <!-- Hidden ID Field -->
                <input type="hidden" id="editGroupId" name="id">

                <!-- Group Number -->
                <div class="mb-4">
                    <label for="editGroupNumber" class="block">Group Number</label>
                    <input type="text" id="editGroupNumber" name="number" class="mt-1 p-2 border rounded w-full"
                        required>
                </div>

                <!-- Group Name -->
                <div class="mb-4">
                    <label for="editGroupName" class="block">Group Name</label>
                    <input type="text" id="editGroupName" name="name" class="form-select" required>
                </div>

                <!-- Status -->
                <div class="mb-4">
                    <label for="editGroupStatus" class="block">Status</label>
                    <select id="editGroupStatus" name="status" class="form-select">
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




    <!-- JavaScript -->
    {{-- <script>
        document.getElementById('partSearch').addEventListener('input', function() {
            let filter = this.value.toLowerCase();
            let items = document.querySelectorAll('#partsList .list-group-item');

            items.forEach(item => {
                let text = item.textContent.toLowerCase();
                if (text.includes(filter)) {
                    item.style.display = 'flex';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    </script>
    <script>
        function openEditModal(groupId) {

            fetch(`/groups/${groupId}/edit`)
                .then(response => response.json())
                .then(data => {

                    document.getElementById('editGroupId').value = data.id;
                    document.getElementById('editGroupNumber').value = data.number;
                    document.getElementById('editGroupName').value = data.name;
                    document.getElementById('editGroupStatus').value = data.status;

                    const form = document.getElementById('editForm');
                    form.action = `/groups/${data.id}`;


                    document.getElementById('editModal').classList.add('show');
                })
                .catch(error => console.error('Error fetching group data:', error));
        }


        function closeEditModal() {
            document.getElementById('editModal').classList.remove('show');
        }
    </script> --}}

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
