@extends('admin.admin-common')
@section('content')
<style>
    #selectedPartsWrapper { margin-top: 10px; }

    #selectedPartsTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
        font-family: Verdana, sans-serif;
    }
    #selectedPartsTable thead tr { background: #d0e4f7; }
    #selectedPartsTable thead th {
        border: 1px solid #a0b4c8;
        padding: 5px 8px;
        text-align: left;
        font-weight: 700;
        color: #0c2664;
        white-space: nowrap;
    }
    #selectedPartsTable tbody tr { background: #fff; }
    #selectedPartsTable tbody tr:nth-child(even) { background: #f0f7ff; }
    #selectedPartsTable tbody tr:hover { background: #dceeff; }
    #selectedPartsTable tbody td {
        border: 1px solid #c0cfe0;
        padding: 4px 8px;
        vertical-align: middle;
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
    #selectedPartsTable .remove-btn:hover { background: #c53030; }
    #selectedCount { margin-top: 6px; font-weight: 600; color: #15803d; font-size: 12px; }
    .add-button-wrapper { display: inline-block; cursor: pointer; }
    .add-button {
        display: inline-flex;
        align-items: center;
        padding: 4px 8px;
        background: #10b981;
        color: white;
        border: none;
        border-radius: 6px;
        font-weight: 500;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .add-button:hover { background: #059669; }
    .add-button.disabled { background: #d1d5db; cursor: not-allowed; opacity: 0.6; }
</style>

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
                            method="POST" enctype="multipart/form-data">
                            @csrf
                            @if (isset($commonPart))
                                @method('PUT') <!-- Use PUT for updates -->
                            @endif

                            <div class="row">
                                <div class="col-md-6">
    <div class="mb-3">
        <label>Select Common Parts</label>

        {{-- Excel-style selected table --}}
        <div id="selectedPartsWrapper" style="display:none; margin-top:10px;">
            <label class="fw-bold text-success">Selected Parts</label>
            <div style="border: 1px solid #a0b4c8; border-radius: 6px; overflow: hidden;">
                <table id="selectedPartsTable">
                    <thead>
                        <tr>
                            <th style="width:40px;">#</th>
                            <th>Part No.</th>
                            <th style="width:40px;"></th>
                        </tr>
                    </thead>
                    <tbody id="selectedPartsList"></tbody>
                </table>
            </div>
            <div id="selectedCount" class="text-muted small mb-2">0 Parts Selected</div>
        </div>

        <input type="text" id="partSearch" class="form-control mt-2" placeholder="Search Part">

        <ul id="partsList" class="list-group mt-2" style="max-height: 300px; overflow-y: auto;">
            @php
                $selectedParts = isset($commonPart) ? $commonPart->parts_id : [];
                if (!is_array($selectedParts)) {
                    $selectedParts = json_decode($selectedParts, true) ?? [];
                }
                $usedPartIds = [];
                foreach ($commonParts as $cp) {
                    if (isset($commonPart) && $cp->id == $commonPart->id) continue;
                    $ids = is_array($cp->parts_id) ? $cp->parts_id : json_decode($cp->parts_id, true);
                    if (is_array($ids)) $usedPartIds = array_merge($usedPartIds, $ids);
                }
            @endphp

            @foreach ($parts as $part)
                @php
                    $alreadyAssigned = in_array($part->id, $usedPartIds);
                    $isSelected = in_array($part->id, $selectedParts);
                @endphp
                <li class="list-group-item"
                    data-id="{{ $part->id }}"
                    data-number="{{ $part->number }}"
                    data-assigned="{{ $alreadyAssigned && !$isSelected ? '1' : '0' }}"
                    data-preselected="{{ $isSelected ? '1' : '0' }}"
                    style="padding: 5px 15px !important; display: {{ $isSelected ? 'none' : '' }}; background: {{ $alreadyAssigned && !$isSelected ? '#f5f5f5' : 'lightgray' }};">
                    <div class="d-flex align-items-center justify-content-between">
                        <label class="add-button-wrapper">
                            <input type="checkbox" class="part-checkbox" style="display:none;"
                                {{ $alreadyAssigned && !$isSelected ? 'disabled' : '' }}>
                            <span class="add-button {{ $alreadyAssigned && !$isSelected ? 'disabled' : '' }}">+</span>
                        </label>
                        <div class="fw-semibold" style="{{ $alreadyAssigned && !$isSelected ? 'color:#999;' : '' }}">
                            {{ $part->number }}
                        </div>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
</div>
                                {{-- MODELS --}}
                                <div class="col-md-6">
                                    <div class="col-md-12">
                                        <label style="margin-top: 5px"><strong>Models</strong></label>
                                        @php
                                            $selectedModels = $selectedModels ?? [];
                                        @endphp

                                        <!-- Search Input -->
                                        <input type="text" id="modelSearch" class="form-control mt-0"
                                            placeholder="Search models...">

                                        <ul id="modelsList" class="list-group mt-0"
                                            style="max-height: 300px; overflow-y: auto;">
                                            @foreach ($models as $model)
                                                @php
                                                    $isChecked = array_key_exists($model->id, $selectedModels);
                                                    $groupNumberValue = $isChecked
                                                        ? $selectedModels[$model->id]['group_no'] ?? ''
                                                        : '';
                                                    $groupNameValue = $isChecked
                                                        ? $selectedModels[$model->id]['group_name'] ?? ''
                                                        : '';
                                                @endphp

                                                <li
                                                    class="list-group-item d-flex align-items-center position-relative model-item">
                                                    <!-- Model Checkbox -->
                                                    <input type="checkbox" name="model_id[]" value="{{ $model->id }}"
                                                        id="model-{{ $model->id }}"
                                                        class="form-check-input me-2 model-checkbox"
                                                        {{ $isChecked ? 'checked' : '' }}
                                                        style="height:calc(0.85rem + 2px); width: 10%; position: relative">

                                                    <label for="model-{{ $model->id }}"
                                                        class="mb-0 flex-grow-1 model-name">
                                                        {{ $model->name }}
                                                    </label>

                                                    <!-- Group No Input -->
                                                    <input type="text" name="group_no[{{ $model->id }}]"
                                                        id="groupNo-{{ $model->id }}"
                                                        class="form-control ms-2 group-no-input" placeholder="Group No"
                                                        style="display: {{ $isChecked ? 'inline-block' : 'none' }};
                                                        height:calc(1.85rem + 2px); width: 20%; position: relative;margin: 5px;"
                                                        value="{{ $groupNumberValue }}">

                                                    <!-- Group Name Input -->
                                                    <input type="text" name="group_name[{{ $model->id }}]"
                                                        id="groupName-{{ $model->id }}"
                                                        class="form-control ms-2 group-name-input" placeholder="Group Name"
                                                        style="display: {{ $isChecked ? 'inline-block' : 'none' }};
                                                        height:calc(1.85rem + 2px); width: 40%; position: relative"
                                                        value="{{ $groupNameValue }}">
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>

                                    <style>
                                        .model-item {
                                            display: flex !important;
                                        }

                                        .hidden-model {
                                            display: none !important;
                                        }
                                    </style>

                                    <script>
                                        document.addEventListener("DOMContentLoaded", function() {

                                            // Handle checkbox toggle
                                            document.querySelectorAll(".model-checkbox").forEach(function(checkbox) {
                                                checkbox.addEventListener("change", function() {
                                                    let modelId = this.value;
                                                    let groupNoInput = document.getElementById("groupNo-" + modelId);
                                                    let groupNameInput = document.getElementById("groupName-" + modelId);

                                                    if (this.checked) {
                                                        groupNoInput.style.display = "inline-block";
                                                        groupNameInput.style.display = "inline-block";
                                                    } else {
                                                        groupNoInput.style.display = "none";
                                                        groupNoInput.value = "";
                                                        groupNameInput.style.display = "none";
                                                        groupNameInput.value = "";
                                                    }
                                                });
                                            });

                                            // Search function
                                            document.getElementById("modelSearch").addEventListener("input", function() {
                                                let searchText = this.value.toLowerCase().trim();
                                                let modelItems = document.querySelectorAll(".model-item");

                                                modelItems.forEach(function(item) {
                                                    let modelName = item.querySelector(".model-name").innerText.toLowerCase();
                                                    if (modelName.includes(searchText)) {
                                                        item.classList.remove("hidden-model");
                                                    } else {
                                                        item.classList.add("hidden-model");
                                                    }
                                                });
                                            });
                                        });
                                    </script>
                                </div>
                                <!-- Optional fields for name and number -->
                                <div class="col-md-6" style="display: none">
                                    <div class="mb-3">
                                        <label for="name">Group Name</label>
                                        <input type="text" name="name" id="name" class="form-control"
                                            value="{{ $commonPart->name ?? '' }}">
                                    </div>

                                    {{-- <div class="mb-3">
                                        <label for="number">Group Number (optional)</label>
                                        <input type="text" name="number" id="number" class="form-control"
                                            value="{{ $commonPart->number ?? '' }}">
                                    </div> --}}
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-1">
                                    <label for="images">Common Part Images</label>
                                    <input type="file" name="images[]" class="form-control" id="images"
                                        accept="image/*" multiple>
                                </div>
                                <!-- Preview Section -->
                                <div id="image-preview" class="d-flex flex-wrap">
                                    @if (isset($commonPart) && $commonPart->images)
                                        @foreach ($commonPart->images as $image)
                                            <img src="{{ url($image->image_path) }}"
                                                style="width: 50px; height: 50px; object-fit: cover; margin-right: 5px;">
                                        @endforeach
                                    @endif
                                </div>
                            </div>


                            <div class="pb-5 pt-3">
                                <button type="submit" class="btn btn-primary">
                                    {{ isset($commonPart) ? 'Update Group' : 'Add New Group' }}
                                </button>
                            </div>
                        </form>

                        {{-- <form action="{{ route('commonParts.assignParts') }}" method="POST">
                            @csrf
                            <div class="row">
                                <!-- Select Parts -->
                                <div class="col-md-6">
                                    <label style="color: darkred">Select Parts</label>
                                    <select name="selected_parts[]" id="partsList" class="form-select" multiple>
                                        @foreach ($parts as $part)
                                            <option value="{{ $part->id }}">{{ $part->number }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Select Common Part Group -->
                                <div class="col-md-6">
                                    <label style="color: darkred">Assign to Common Part Group</label>
                                    <select name="common_part_id" id="commonPartsGroupsList" class="form-select">
                                        <option value="">Select Common Part Group</option>
                                        @foreach ($commonParts as $commonpart)
                                            <option value="{{ $commonpart->id }}">{{ $commonpart->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="pb-5 pt-3">
                                    <button type="submit" class="btn btn-primary">Assign Parts to Group</button>
                                </div>
                            </div>
                        </form> --}}

                    </div>
                </div>
            </div>

            <!-- /.Add Main parts content -->

            <div class="card">
                <div class="card-header">
                    <div class="card-tools" style="position: relative; float:none">
                        <div class="input-group input-group" style="width: 250px; float: left">
                            <input type="text" id="tableSearch" class="form-control" placeholder="Search by Part No">
                            <div class="input-group-append">
                                    <button type="button" class="btn btn-default">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                        </div>
                        <div class="input-group input-group" style="width: 250px; float: right;">
                            <input type="text" id="tableSearchModel" class="form-control float-right"
                                placeholder="Search by Model & Group">
                                <div class="input-group-append">
                                    <button type="button" class="btn btn-default">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                        </div>
                    </div>
                </div>

                @isset($commonParts)
                    <table class="table table-bordered table-striped" id="tableBody">
                        <thead class="table-dark">
                            <tr>
                                <th>No.</th>
                                <th>Brand</th>
                                <th>Common Part Number</th>
                                <th>Common Part Name</th>
                                <th>Image</th>
                                <th>No.</th>
                                <th>Model Number</th>
                                <th>Group Name</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="tableContent">
                            @foreach ($commonParts as $commonPart)
                                @php
                                    $selectedParts = is_array($commonPart->parts_id)
                                        ? $commonPart->parts_id
                                        : json_decode($commonPart->parts_id, true) ?? [];

                                    $parts = \App\Models\Part::whereIn('id', $selectedParts)->get();
                                @endphp

                                <tr>
                                    <td>
                                        <ul
                                            style="padding-left: 0px !important; list-style: none; margin: 0; padding-top: 10px; padding-bottom: 10px;">
                                            @foreach ($parts as $part)
                                                <li style="padding-left: 0px !important;">
                                                    {{ $loop->iteration }}
                                                </li>
                                            @endforeach
                                        </ul>
                                    </td>

                                    <td>
                                        <ul
                                            style="padding-left: 0px !important; list-style: none; margin: 0; padding-top: 10px; padding-bottom: 10px;">
                                            @foreach ($parts as $part)
                                                <li style="padding-left: 0px !important;">
                                                    {{ $part->size ? $part->size : '-' }}
                                                </li>
                                            @endforeach
                                        </ul>
                                    </td>


                                    {{-- Part Numbers --}}
                                    <td class="part-number">
                                        <div style="padding-top: 10px; padding-bottom: 10px;">
                                            @foreach ($parts as $part)
                                                <span>{{ $part->number }}</span><br>
                                            @endforeach
                                        </div>
                                    </td>


                                    {{-- Common Part Name --}}
                                    <td>
                                        <div style="padding-top: 10px; padding-bottom: 10px;">
                                            @foreach ($parts as $part)
                                                <span>{{ $part->name }}</span><br>
                                            @endforeach
                                        </div>
                                    </td>

                                    {{-- Image --}}
                                    <td>
                                        <div class="image-container" data-images='@json(json_decode($commonPart->image_path, true) ?? [])'>
                                            @php
                                                $images = json_decode($commonPart->image_path, true) ?? [];
                                            @endphp
                                            @foreach ($images as $index => $img)
                                                <img src="{{ url($img) }}" class="imagePreview"
                                                    data-index="{{ $index }}"
                                                    style="width: 150px; height: 150px; object-fit: cover; margin-right: 5px; cursor:pointer;">
                                            @endforeach
                                        </div>
                                    </td>


                                    <!-- Image Modal Section -->
                                    <div id="imageModal" class="modal"
                                        style="display:none; position:fixed; z-index:9999; left:0; top:0; width:100%; height:100%; background-color:rgba(0,0,0,0.8); text-align:center;">
                                        <span id="closeModal"
                                            style="color:white; position:absolute; top:20px; right:30px; font-size:35px; cursor:pointer;">&times;</span>
                                        <div style="position:relative; top:50%; transform:translateY(-50%);">
                                            <button id="prevBtn"
                                                style="position:absolute; left:10px; top:50%; transform:translateY(-50%); font-size:30px; color:white; background:none; border:none; cursor:pointer;">&#10094;</button>
                                            <img id="modalImage"
                                                style="max-width:90%; max-height:80vh; border-radius:8px; transition:transform 0.3s ease;">
                                            <button id="nextBtn"
                                                style="position:absolute; right:10px; top:50%; transform:translateY(-50%); font-size:30px; color:white; background:none; border:none; cursor:pointer;">&#10095;</button>
                                        </div>

                                        <div style="margin-top:15px;z-index: 9999;">
                                            <button id="zoomInBtn" class="btn btn-secondary btn-sm">Zoom +</button>
                                            <button id="zoomOutBtn" class="btn btn-secondary btn-sm">Zoom -</button>
                                            <button id="rotateLeftBtn" class="btn btn-secondary btn-sm">⟲ Rotate Left</button>
                                            <button id="rotateRightBtn" class="btn btn-secondary btn-sm">⟳ Rotate
                                                Right</button>
                                        </div>
                                    </div>




                                    {{-- Model Names --}}
                                    @php
                                        $modelGroupData = is_string($commonPart->model_id)
                                            ? json_decode($commonPart->model_id, true)
                                            : $commonPart->model_id ?? [];
                                    @endphp

                                    <td class="model-index">
                                        <ul
                                            style="padding-left: 0px; list-style: none; margin: 0; padding-top: 10px; padding-bottom: 10px;">
                                            @if (!empty($modelGroupData))
                                                @foreach ($modelGroupData as $modelId => $groupData)
                                                    <li style="padding-left: 0px;">{{ $loop->iteration }}</li>
                                                @endforeach
                                            @else
                                                <li style="padding-left: 0px;">-</li>
                                            @endif
                                        </ul>
                                    </td>

                                    <td class="model-list">
                                        <ul
                                            style="padding-left: 0px; list-style: none; margin: 0; padding-top: 10px; padding-bottom: 10px;">
                                            @if (!empty($modelGroupData))
                                                @foreach ($modelGroupData as $modelId => $groupData)
                                                    <li style="padding-left: 0px;">
                                                        {{ \App\Models\Models::find($modelId)?->name ?? 'Unknown Model' }}
                                                    </li>
                                                @endforeach
                                            @else
                                                <li style="padding-left: 0px;">No models available</li>
                                            @endif
                                        </ul>
                                    </td>


                                    <td class="group-list">
                                        <ul style="padding-left: 0px; padding-top: 10px; padding-bottom: 10px;">
                                            @if (!empty($modelGroupData))
                                                @foreach ($modelGroupData as $groupData)
                                                    <li style="padding-left: 0px;">
                                                        {{ $groupData['group_name'] ?? 'No Group Name' }}</li>
                                                @endforeach
                                            @else
                                                <li style="padding-left: 0px;">No groups available</li>
                                            @endif
                                        </ul>
                                    </td>


                                    {{-- Action Buttons --}}
                                    <td>
                                        <a href="{{ route('commonParts.edit', $commonPart->id) }}" class="text-blue-500"><svg
                                                class="filament-link-icon w-4 h-4 mr-1" xmlns="http://www.w3.org/2000/svg"
                                                viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                <path
                                                    d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z">
                                                </path>
                                            </svg></a>
                                        <form action="{{ route('commonParts.destroy', $commonPart->id) }}" method="POST"
                                            style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500"
                                                style="background: none; border: none; padding: 0; cursor: pointer;"
                                                onclick="return confirmDelete()"><svg
                                                    class="text-danger w-4 h-4 filament-link-icon w-4 h-4 mr-1"
                                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                                    fill="currentColor" aria-hidden="true">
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

                    {{-- <div class="mt-3 d-flex justify-content-center">
                            <nav>
                                <ul class="pagination">
                                    @if ($commonParts->onFirstPage())
                                        <li class="page-item disabled"><span class="page-link">First</span></li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $commonParts->url(1) }}">First</a>
                                        </li>
                                    @endif

                                    @if ($commonParts->previousPageUrl())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $commonParts->previousPageUrl() }}">&laquo;</a>
                                        </li>
                                    @else
                                        <li class="page-item disabled"><span class="page-link">&laquo;</span></li>
                                    @endif

                                    @foreach ($commonParts->getUrlRange(max(1, $commonParts->currentPage() - 2), min($commonParts->lastPage(), $commonParts->currentPage() + 2)) as $page => $url)
                                        <li class="page-item {{ $commonParts->currentPage() == $page ? 'active' : '' }}">
                                            <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                        </li>
                                    @endforeach

                                    @if ($commonParts->nextPageUrl())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $commonParts->nextPageUrl() }}">&raquo;</a>
                                        </li>
                                    @else
                                        <li class="page-item disabled"><span class="page-link">&raquo;</span></li>
                                    @endif

                                    @if ($commonParts->hasMorePages())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $commonParts->url($commonParts->lastPage()) }}">Last</a>
                                        </li>
                                    @else
                                        <li class="page-item disabled"><span class="page-link">Last</span></li>
                                    @endif
                                </ul>
                            </nav>
                        </div> --}}
                @endisset
            </div>

            <script>
                function confirmDelete() {
                    return confirm("Are you sure you want to delete this common parts group?");
                }

                function filterTable() {
                    let partFilter = document.getElementById("tableSearch").value.toLowerCase();
                    let modelFilter = document.getElementById("tableSearchModel").value.toLowerCase();
                    let rows = document.querySelectorAll("#tableContent tr");

                    rows.forEach(row => {
                        // Get part number text
                        let partText = row.querySelector(".part-number")?.innerText.toLowerCase() || "";

                        // Combine all <li> texts in the model <td>
                        let modelTd = row.querySelector(".model-list");
                        let modelText = modelTd ? [...modelTd.querySelectorAll("li")].map(li => li.innerText.toLowerCase())
                            .join(" ") : "";

                        // Combine all <li> texts in the group <td>
                        let groupTd = row.querySelector(".group-list");
                        let groupText = groupTd ? [...groupTd.querySelectorAll("li")].map(li => li.innerText.toLowerCase())
                            .join(" ") : "";

                        // Match both filters
                        let matchesPart = partText.includes(partFilter);
                        let matchesModel = modelText.includes(modelFilter) || groupText.includes(modelFilter);

                        row.style.display = (matchesPart && matchesModel) ? "" : "none";
                    });
                }

                document.getElementById("tableSearch").addEventListener("keyup", filterTable);
                document.getElementById("tableSearchModel").addEventListener("keyup", filterTable);
            </script>

        </section>
        <!-- /.content -->
    </div>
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

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const modal = document.getElementById('imageModal');
            const modalImage = document.getElementById('modalImage');
            const closeModal = document.getElementById('closeModal');
            const prevBtn = document.getElementById('prevBtn');
            const nextBtn = document.getElementById('nextBtn');
            const zoomInBtn = document.getElementById('zoomInBtn');
            const zoomOutBtn = document.getElementById('zoomOutBtn');
            const rotateLeftBtn = document.getElementById('rotateLeftBtn');
            const rotateRightBtn = document.getElementById('rotateRightBtn');

            let images = [];
            let currentImageIndex = 0;
            let zoomLevel = 1;
            let rotation = 0;

            const updateTransform = () => {
                modalImage.style.transform = `scale(${zoomLevel}) rotate(${rotation}deg)`;
            };

            const openModal = (index) => {
                currentImageIndex = index;
                modal.style.display = "block";
                modalImage.src = "{{ asset('') }}" + images[currentImageIndex];
                zoomLevel = 1;
                rotation = 0;
                updateTransform();
            };

            document.querySelectorAll('.imagePreview').forEach(img => {
                img.addEventListener('click', function() {
                    const container = this.closest('.image-container');
                    images = JSON.parse(container.dataset.images);
                    openModal(parseInt(this.dataset.index));
                });
            });

            // Close modal
            closeModal.addEventListener('click', () => modal.style.display = "none");
            modal.addEventListener('click', e => {
                if (e.target === modal) modal.style.display = "none";
            });

            // Prev / Next
            prevBtn.addEventListener('click', () => {
                currentImageIndex = (currentImageIndex === 0) ? images.length - 1 : currentImageIndex - 1;
                openModal(currentImageIndex);
            });
            nextBtn.addEventListener('click', () => {
                currentImageIndex = (currentImageIndex === images.length - 1) ? 0 : currentImageIndex + 1;
                openModal(currentImageIndex);
            });

            // Zoom & Rotate
            zoomInBtn.addEventListener('click', () => {
                zoomLevel = Math.min(zoomLevel + 0.2, 3);
                updateTransform();
            });
            zoomOutBtn.addEventListener('click', () => {
                zoomLevel = Math.max(zoomLevel - 0.2, 0.5);
                updateTransform();
            });
            rotateLeftBtn.addEventListener('click', () => {
                rotation -= 90;
                updateTransform();
            });
            rotateRightBtn.addEventListener('click', () => {
                rotation += 90;
                updateTransform();
            });

            // Mouse wheel zoom
            modalImage.addEventListener('wheel', (e) => {
                e.preventDefault();
                zoomLevel += (e.deltaY < 0 ? 0.1 : -0.1);
                zoomLevel = Math.min(Math.max(zoomLevel, 0.5), 3);
                updateTransform();
            });
        });
    </script>




    <!--<script>-->
    <!--    document.getElementById('partSearch').addEventListener('input', function() {-->
    <!--        let filter = this.value.toLowerCase();-->
    <!--        let items = document.querySelectorAll('#partsList .list-group-item');-->

    <!--        items.forEach(item => {-->
    <!--            let text = item.textContent.toLowerCase();-->
    <!--            if (text.includes(filter)) {-->
    <!--                item.style.display = 'flex';-->
    <!--            } else {-->
    <!--                item.style.display = 'none';-->
    <!--            }-->
    <!--        });-->
    <!--    });-->
    <!--</script>-->
    <script>
document.addEventListener('DOMContentLoaded', function () {

    const selectedPartsList  = document.getElementById('selectedPartsList');
    const selectedPartsWrapper = document.getElementById('selectedPartsWrapper');

    function updateCount() {
        document.getElementById('selectedCount').innerHTML =
            document.querySelectorAll('#selectedPartsList tr').length + ' Parts Selected';
    }

    function addRow(partId, partNo) {
        const rowCount = selectedPartsList.rows.length + 1;
        selectedPartsList.insertAdjacentHTML('beforeend', `
            <tr data-selected="${partId}">
                <td class="text-center text-muted" style="font-size:12px;">${rowCount}</td>
                <td>
                    <strong>${partNo}</strong>
                    <input type="hidden" name="selected_parts[]" value="${partId}">
                </td>
                <td class="text-center">
                    <button type="button" class="remove-btn remove-selected">✕</button>
                </td>
            </tr>
        `);
        selectedPartsWrapper.style.display = 'block';
        updateCount();
    }

    function bindCheckboxEvents() {
        document.querySelectorAll('.part-checkbox').forEach(cb => {
            cb.addEventListener('change', function () {
                const row = this.closest('li');
                const partId = row.dataset.id;
                const partNo = row.dataset.number;

                if (this.checked) {
                    addRow(partId, partNo);
                    row.style.display = 'none';
                } else {
                    const pinned = document.querySelector(`#selectedPartsList tr[data-selected="${partId}"]`);
                    if (pinned) pinned.remove();
                    renumber();
                    updateCount();
                    row.style.display = '';
                    if (!selectedPartsList.rows.length) selectedPartsWrapper.style.display = 'none';
                }
            });
        });
    }

    function renumber() {
        document.querySelectorAll('#selectedPartsList tr').forEach((r, i) => {
            r.cells[0].textContent = i + 1;
        });
    }

    // Remove button delegation
    selectedPartsList.addEventListener('click', function (e) {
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
        renumber();
        updateCount();
        if (!selectedPartsList.rows.length) selectedPartsWrapper.style.display = 'none';
    });

    // Preselect parts in edit mode
    document.querySelectorAll('#partsList li[data-preselected="1"]').forEach(li => {
        addRow(li.dataset.id, li.dataset.number);
        li.style.display = 'none';
    });
    updateCount();

    bindCheckboxEvents();

    // Search filter
    document.getElementById('partSearch').addEventListener('input', function () {
        const filter = this.value.toLowerCase();
        document.querySelectorAll('#partsList .list-group-item').forEach(item => {
            if (item.style.display === 'none' && item.dataset.preselected === '1') return;
            item.style.display = item.textContent.toLowerCase().includes(filter) ? '' : 'none';
        });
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
