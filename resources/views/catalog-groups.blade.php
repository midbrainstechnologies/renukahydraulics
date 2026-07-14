@extends('admin.admin-common')
@section('content')
    <style>
        #selectedPartsWrapper {
            margin-top: 10px;
        }

        #selectedPartsTable {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            font-family: Verdana, sans-serif;
        }

        #selectedPartsTable thead tr {
            background: #d0e4f7;
        }

        #selectedPartsTable thead th {
            border: 1px solid #a0b4c8;
            padding: 5px 8px;
            text-align: left;
            font-weight: 700;
            color: #0c2664;
            white-space: nowrap;
        }

        #selectedPartsTable tbody tr {
            background: #fff;
        }

        #selectedPartsTable tbody tr:nth-child(even) {
            background: #f0f7ff;
        }

        #selectedPartsTable tbody tr:hover {
            background: #dceeff;
        }

        #selectedPartsTable tbody td {
            border: 1px solid #c0cfe0;
            padding: 4px 8px;
            vertical-align: middle;
        }

        #selectedPartsTable tbody td input[type="number"] {
            width: 70px !important;
            height: 28px;
            text-align: center;
            border: 1px solid #aac;
            border-radius: 3px;
            font-size: 13px;
            padding: 2px 4px;
        }

        #selectedPartsTable .remove-btn {
            background: #e53e3e;
            color: white;
            border: none;
            border-radius: 3px;
            width: 26px;
            height: 26px;
            font-size: 14px;
            cursor: pointer;
            line-height: 1;
        }

        #selectedPartsTable .remove-btn:hover {
            background: #c53030;
        }

        #selectedCount {
            margin-top: 6px;
            font-weight: 600;
            color: #15803d;
            font-size: 12px;
        }

        .part-hidden {
            display: none !important;
        }

        .add-button-wrapper {
            display: inline-block;
            cursor: pointer;
            line-height: 14px;
        }

        .add-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 4px 8px;
            background: #10b981;
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .add-button:hover {
            background: #059669;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }

        label {
            margin-bottom: 0px !important;
        }
    </style>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid my-2">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Catalog Groups List</h1>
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
                            action="{{ isset($catalogGroup) ? route('catalog-groups.update', $catalogGroup->id) : route('catalog-groups.store') }}"
                            method="POST" enctype="multipart/form-data">
                            @csrf
                            @if (isset($catalogGroup))
                                @method('PUT')
                            @endif

                            <div class="row">
                                <!-- Select Parts -->
                                <div class="col-md-6">

                                    <div id="selectedPartsWrapper" style="display:none; margin-top:10px;">
                                        <label class="fw-bold text-success">Selected Parts</label>
                                        <div
                                            style="border: 1px solid #a0b4c8; border-radius: 6px; overflow-y: scroll; max-height: 250px;">
                                            <table id="selectedPartsTable">
                                                <thead>
                                                    <tr>
                                                        <th style="width:40px;">#</th>
                                                        <th>Part No.</th>
                                                        <th style="width:90px;">Quantity</th>
                                                        <th style="width:40px;"></th>
                                                    </tr>
                                                </thead>
                                                <tbody id="selectedPartsList"></tbody>
                                            </table>
                                        </div>
                                        <div id="selectedCount" class="text-muted small mb-2">0 Parts Selected</div>
                                    </div>

                                    <input type="text" id="partSearch" class="form-control mt-2"
                                        placeholder="Search Part">

                                    <ul id="partsList" class="list-group mt-1" style="max-height: 200px; overflow-y: auto;">
                                        @php
                                            $selectedParts = isset($catalogGroup)
                                                ? $catalogGroup->parts->pluck('id')->toArray()
                                                : [];
                                            $partQuantities = isset($catalogGroup)
                                                ? $catalogGroup->parts->pluck('pivot.quantity', 'id')->toArray()
                                                : [];
                                        @endphp
                                        @foreach ($parts as $part)
                                            <li class="list-group-item" data-id="{{ $part->id }}"
                                                data-number="{{ $part->number }}"
                                                data-qty="{{ $partQuantities[$part->id] ?? 1 }}"
                                                style="padding: 5px 15px !important; background: #eee; display: {{ in_array($part->id, $selectedParts) ? 'none' : '' }};">
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <label class="add-button-wrapper">
                                                        <input type="checkbox" class="part-checkbox"
                                                            data-preselected="{{ in_array($part->id, $selectedParts) ? '1' : '0' }}"
                                                            style="display: none;"
                                                            {{ in_array($part->id, $selectedParts) ? 'checked' : '' }}>
                                                        <span class="add-button">+</span>
                                                    </label>
                                                    <div class="fw-semibold">{{ $part->number }}</div>
                                                </div>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>

                                <!-- Name & Number -->
                                <div class="col-md-6">

                                    <label>Group Number</label>
                                    <input type="text" name="number" class="form-control"
                                        value="{{ $catalogGroup->number ?? '' }}">

                                    <label>Group Name</label>
                                    <input type="text" name="name" class="form-control"
                                        value="{{ $catalogGroup->name ?? '' }}">

                                    <label>Model</label>
                                    <!-- Search box -->
                                    <input type="text" id="modelSearch" class="form-control"
                                        placeholder="Search model..." value="{{ $selectedModelName ?? '' }}">


                                    <!-- Dropdown Table -->
                                    <div id="modelDropdown"
                                        style="display:none; position:absolute; width:100%; background:white; border:1px solid #ccc; max-height:200px; overflow-y:auto; z-index:1000; border-radius:5px;">

                                        <table class="table table-hover mb-0">
                                            <tbody id="modelDropdownBody">
                                                @foreach ($models as $model)
                                                    <tr class="dropdown-row" data-id="{{ $model->id }}"
                                                        style="cursor:pointer;">
                                                        <td style="padding:5px !important;">{{ $model->name }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>

                                    <!-- Hidden input to store selected model ID -->
                                    <input type="hidden" name="model_cat" id="selectedModelId"
                                        value="{{ $part->model_catagory ?? '' }}">


                                    <label>Upload Image</label>
                                    <input type="file" name="images[]" class="form-control" multiple>

                                    @if (isset($catalogGroup->image) && $catalogGroup->image)
                                        <div style="position:relative; display:inline-block;" id="imagePreviewWrapper">

                                            <img src="{{ asset($catalogGroup->image) }}" alt="Group Image"
                                                style="width:120px;height:120px;object-fit:cover;border:1px solid #ddd;padding:3px;">

                                            <button type="button" id="removeImageBtn"
                                                style="
                    position:absolute;
                    top:-8px;
                    right:-8px;
                    width:24px;
                    height:24px;
                    border:none;
                    border-radius:50%;
                    background:#dc3545;
                    color:#fff;
                    font-weight:bold;
                    cursor:pointer;
                    line-height:24px;
                    padding:0;">
                                                ✕
                                            </button>

                                            <input type="hidden" name="delete_image" id="deleteImageInput" value="0">
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="pt-3">
                                <button type="submit"
                                    class="btn btn-primary">{{ isset($catalogGroup) ? 'Update Group' : 'Add New Group' }}</button>
                            </div>
                        </form>
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {

                                const partsList = document.getElementById('partsList');
                                const partSearch = document.getElementById('partSearch');
                                const selectedPartsList = document.getElementById('selectedPartsList');
                                const selectedPartsWrapper = document.getElementById('selectedPartsWrapper');

                                function updateCount() {
                                    document.getElementById('selectedCount').innerHTML =
                                        document.querySelectorAll('#selectedPartsList tr').length +
                                        ' Parts Selected';
                                }

                                function addRow(partId, partNo, qty) {
                                    const rowCount = selectedPartsList.rows.length + 1;

                                    selectedPartsList.insertAdjacentHTML('beforeend', `
            <tr data-selected="${partId}">
                <td class="text-center text-muted" style="font-size:12px;">${rowCount}</td>
                <td><strong>${partNo}</strong></td>
                <td>
                    <input
                        type="number"
                        name="selected_parts[${partId}][quantity]"
                        value="${qty}"
                        min="1"
                        class="form-control part-quantity">
                </td>
                <td class="text-center">
                    <button type="button" class="remove-btn remove-selected">✕</button>
                </td>
            </tr>
        `);

                                    // Hidden field so the checked id is still submitted
                                    const hidden = document.createElement('input');
                                    hidden.type = 'hidden';
                                    hidden.name = `selected_parts[${partId}][id]`;
                                    hidden.value = partId;
                                    hidden.className = 'hidden-part-id';
                                    hidden.dataset.partId = partId;
                                    selectedPartsList.lastElementChild.appendChild(hidden);

                                    selectedPartsWrapper.style.display = 'block';
                                    updateCount();
                                }

                                function bindCheckboxEvents() {
                                    document.querySelectorAll('.part-checkbox').forEach(cb => {
                                        cb.addEventListener('change', function() {
                                            const row = this.closest('li');
                                            const partId = row.dataset.id;
                                            const partNo = row.dataset.number;
                                            const qty = row.dataset.qty || 1;

                                            if (this.checked) {
                                                addRow(partId, partNo, qty);
                                                row.style.display = 'none';
                                            } else {
                                                const pinned = document.querySelector(
                                                    `#selectedPartsList tr[data-selected="${partId}"]`);
                                                if (pinned) pinned.remove();

                                                document.querySelectorAll('#selectedPartsList tr').forEach((r, i) => {
                                                    r.cells[0].textContent = i + 1;
                                                });

                                                updateCount();
                                                row.style.display = '';

                                                if (!selectedPartsList.rows.length) {
                                                    selectedPartsWrapper.style.display = 'none';
                                                }
                                            }
                                        });
                                    });
                                }

                                // Remove button delegation
                                selectedPartsList.addEventListener('click', function(e) {
                                    const btn = e.target.closest('.remove-selected');
                                    if (!btn) return;

                                    const tr = btn.closest('tr');
                                    const partId = tr.dataset.selected;

                                    const partsRow = document.querySelector(`#partsList li[data-id="${partId}"]`);
                                    if (partsRow) {
                                        partsRow.querySelector('.part-checkbox').checked = false;
                                        partsRow.style.display = '';
                                    }

                                    tr.remove();

                                    document.querySelectorAll('#selectedPartsList tr').forEach((r, i) => {
                                        r.cells[0].textContent = i + 1;
                                    });

                                    updateCount();

                                    if (!selectedPartsList.rows.length) {
                                        selectedPartsWrapper.style.display = 'none';
                                    }
                                });

                                // Initial setup for preselected parts (edit mode)
                                bindCheckboxEvents();
                                document.querySelectorAll('.part-checkbox[data-preselected="1"]').forEach(cb => {
                                    const row = cb.closest('li');
                                    addRow(row.dataset.id, row.dataset.number, row.dataset.qty);
                                    row.style.display = 'none';
                                });
                                updateCount();

                                // AJAX search
                                partSearch.addEventListener('input', function() {
                                    const searchQuery = this.value.trim();

                                    if (searchQuery.length < 1) {
                                        partsList.innerHTML = '';
                                        return;
                                    }

                                    fetch(`/catalog-groups/search-parts?part_search=${encodeURIComponent(searchQuery)}`, {
                                            method: 'GET',
                                            headers: {
                                                'X-Requested-With': 'XMLHttpRequest'
                                            }
                                        })
                                        .then(response => response.json())
                                        .then(data => {
                                            let html = '';

                                            data.parts.forEach(part => {
                                                const alreadySelected = document.querySelector(
                                                    `#selectedPartsList tr[data-selected="${part.id}"]`);
                                                html += `
                        <li class="list-group-item"
                            data-id="${part.id}"
                            data-number="${part.number}"
                            data-qty="1"
                            style="padding: 5px 15px !important; background: lightgray; display: ${alreadySelected ? 'none' : ''};">
                            <div class="d-flex align-items-center justify-content-between">
                                <label class="add-button-wrapper">
                                    <input type="checkbox" class="part-checkbox" style="display:none;" ${alreadySelected ? 'checked' : ''}>
                                    <span class="add-button">+</span>
                                </label>
                                <div class="fw-semibold">${part.number}</div>
                            </div>
                        </li>`;
                                            });

                                            partsList.innerHTML = html;
                                            bindCheckboxEvents();
                                        })
                                        .catch(error => console.error('Error fetching parts:', error));
                                });

                            });
                        </script>

                        <div class="container-fluid mt-5">
                            <div class="card">
                                <div class="card-header">
                                    <div class="">

                                        <form method="GET" action="{{ route('catalog-groups.index') }}">
                                            <div class="row" style="justify-content: space-between">
                                                <div class="input-group" style="width: 250px;">
                                                    <input type="text" name="group_number_search" class="form-control"
                                                        placeholder="Search by Group Number"
                                                        value="{{ request('group_number_search') }}"
                                                        onkeyup="this.form.submit()">
                                                    <div class="input-group-append">
                                                        <button type="button" class="btn btn-default">
                                                            <i class="fas fa-search"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                                <div class="input-group mb-2" style="width: 250px;">
                                                    <input type="text" name="table_search" class="form-control"
                                                        placeholder="Search by Part Number"
                                                        value="{{ request('table_search') }}"
                                                        onkeyup="this.form.submit()">
                                                    <div class="input-group-append">
                                                        <button type="button" class="btn btn-default">
                                                            <i class="fas fa-search"></i>
                                                        </button>
                                                    </div>
                                                </div>

                                            </div>
                                        </form>

                                    </div>
                                </div>
                                <div class="card-body table-responsive p-0">
                                    <table class="table table-hover text-nowrap table-groups-list">
                                        <thead>
                                            <tr>
                                                <th width="60">ID</th>
                                                <th>Group Name</th>
                                                <th>Group Number</th>
                                                <th>Parts</th>
                                                <th width="100">Image</th>
                                                <th width="100">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($catalogGroups as $index => $catalogGroup)
                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>{{ $catalogGroup->name }}</td>
                                                    <td>{{ $catalogGroup->number }}</td>
                                                    <td>
                                                        @if ($catalogGroup->parts->isNotEmpty())
                                                            <table class="table table-sm table-bordered">
                                                                <thead>
                                                                    <tr>
                                                                        <th>Part Number</th>
                                                                        <th>Quantity</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @foreach ($catalogGroup->parts as $part)
                                                                        <tr>
                                                                            <td>{{ $part->number }}</td>
                                                                            <td>{{ $part->pivot->quantity }}</td>
                                                                        </tr>
                                                                    @endforeach
                                                                </tbody>
                                                            </table>
                                                        @else
                                                            <p>No Parts</p>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($catalogGroup->image)
                                                            <img src="{{ asset($catalogGroup->image) }}"
                                                                alt="Catalog Image"
                                                                style="width: 100px; height: 100px; object-fit: cover;">
                                                        @else
                                                            <p>No Image</p>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('catalog-groups.edit', $catalogGroup->id) }}"
                                                            class="text-blue-500">
                                                            <svg class="filament-link-icon w-4 h-4 mr-1"
                                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                                                fill="currentColor" aria-hidden="true">
                                                                <path
                                                                    d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793z">
                                                                </path>
                                                                <path
                                                                    d="M11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z">
                                                                </path>
                                                            </svg>
                                                        </a>
                                                        <form
                                                            action="{{ route('catalog-groups.destroy', $catalogGroup->id) }}"
                                                            method="POST" style="display:inline;"
                                                            onsubmit="return confirm('Are you sure you want to delete this catalog group?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit"
                                                                style="background: none; border: none; padding: 0; cursor: pointer;">
                                                                <svg class="text-danger w-4 h-4"
                                                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                                                    fill="currentColor">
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
                            </div>
                        </div>


        </section>
        <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->


    </div>
    <!-- ./wrapper -->

    </div>
    </div>

    <!-- Edit Modal -->
    <!-- Modal Structure -->
    <!-- Edit Modal -->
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
    <script>
        function openEditModal(groupId) {
            fetch(`/catalog-groups/${groupId}/edit`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('editGroupId').value = data.id;
                    document.getElementById('editGroupNumber').value = data.number;
                    document.getElementById('editGroupName').value = data.name;

                    // Update image preview
                    let imagePreview = document.getElementById('editGroupImagePreview');
                    if (data.image) {
                        imagePreview.src = `/${data.image}`; // Ensure correct path
                        imagePreview.style.display = 'block';
                    } else {
                        imagePreview.style.display = 'none';
                    }

                    // Set form action
                    const form = document.getElementById('editForm');
                    form.action = `/catalog-groups/${data.id}`;

                    // Show modal
                    document.getElementById('editModal').classList.add('show');
                })
                .catch(error => console.error('Error fetching group data:', error));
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

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('modelSearch');
            const dropdown = document.getElementById('modelDropdown');
            const dropdownBody = document.getElementById('modelDropdownBody');
            const hiddenInput = document.getElementById('selectedModelId');

            // Show + filter table rows when typing
            searchInput.addEventListener('input', function() {
                const filter = this.value.toLowerCase();
                const rows = dropdownBody.querySelectorAll('tr');
                let anyVisible = false;

                rows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    if (text.includes(filter)) {
                        row.style.display = '';
                        anyVisible = true;
                    } else {
                        row.style.display = 'none';
                    }
                });

                dropdown.style.display = anyVisible ? 'block' : 'none';
            });

            // Select a model
            dropdownBody.addEventListener('click', function(e) {
                const row = e.target.closest('tr');
                if (row) {
                    const modelName = row.textContent.trim();
                    const modelId = row.dataset.id;

                    searchInput.value = modelName;
                    hiddenInput.value = modelId;
                    dropdown.style.display = 'none';
                }
            });

            // Hide dropdown if clicked outside
            document.addEventListener('click', function(e) {
                if (!dropdown.contains(e.target) && e.target !== searchInput) {
                    dropdown.style.display = 'none';
                }
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const removeBtn = document.getElementById('removeImageBtn');

            if (removeBtn) {
                removeBtn.addEventListener('click', function() {

                    if (confirm('Delete this image?')) {

                        document.getElementById('deleteImageInput').value = 1;

                        document.getElementById('imagePreviewWrapper').style.display = 'none';
                    }
                });
            }

        });
    </script>


@endsection
