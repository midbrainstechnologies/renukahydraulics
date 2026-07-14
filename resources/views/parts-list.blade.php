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



                        <h5 style="font-family: 'poppins'; color: red">Add New Part</h5>
                        <form action="{{ isset($part) ? route('parts.update', $part->id) : route('parts.store') }}"
                            method="POST" enctype="multipart/form-data" onkeydown="return event.key !== 'Enter';">
                            @csrf
                            @if (isset($part))
                                @method('PUT')
                            @endif

                            <div class="row">
                                <style>
                                    .dropdown-icon {
                                        position: absolute;
                                        right: 10px;
                                        top: 50%;
                                        transform: translateY(-50%);
                                        color: #6c757d;
                                        pointer-events: none;
                                        /* prevent blocking input clicks */
                                        font-size: 14px;
                                    }
                                </style>
                                <!-- Brand (Previously Size) -->
                                <div class="col-md-3 position-relative">
                                    <div class="mb-1 position-relative">
                                        <label for="size" class="form-label fw-bold">Brand Name</label>

                                        <div class="position-relative">
                                            <input type="text" name="size" id="size" class="form-control pe-4"
                                                placeholder="Brand" value="{{ $part->size ?? '' }}" autocomplete="off">
                                            <!-- Dropdown icon -->
                                            <span class="dropdown-icon">
                                                <i class="fas fa-chevron-down"></i>
                                            </span>
                                        </div>

                                        <!-- Suggestion list -->
                                        <div id="brandList" class="list-group position-absolute w-100"
                                            style="z-index: 1000; max-height: 150px; overflow-y: auto;">
                                        </div>
                                    </div>
                                </div>



                                <!-- Part Number -->
                                <div class="col-md-3">
                                    <div class="mb-1">
                                        <label for="number">Part Number</label>
                                        <input type="text" name="number" class="form-control" placeholder="Part Number"
                                            value="{{ $part->number ?? '' }}" required>
                                        <p id="number-error" style="display:none; font-size: 14px; color: red;">
                                            This part number already exists.
                                        </p>
                                    </div>
                                    <!-- Dropdown for part name suggestions -->
                                    <div id="part_add_suggestions" class="suggestions-list-2"
                                        style="display:none; border: 1px solid #ccc; position: absolute; max-height: 200px; overflow-y: auto; border-radius: 5px; pointer-events: none; user-select: none;">
                                        <table class="table table-suggestion"
                                            style="width: 100%; border-collapse: collapse;">
                                            <thead>

                                            </thead>
                                            <tbody id="suggestions-table-body">
                                                <!-- Suggestions here -->
                                            </tbody>
                                        </table>
                                    </div>
                                </div>


                                <!-- Part Name -->
                                <div class="col-md-3">
                                    <div class="mb-1">
                                        <label for="name">Part Name</label>
                                        <input type="text" name="name" class="form-control" placeholder="Part Name"
                                            value="{{ $part->name ?? '' }}" required>
                                    </div>
                                </div>

                                <!-- Part Type -->
                                <div class="col-md-3">
                                    <div class="mb-1">
                                        <label for="type">Part Type</label>
                                        <select name="type" class="form-control" required>
                                            <option value="">-- Select Type --</option>
                                            <option value="1" {{ isset($part) && $part->type == 1 ? 'selected' : '' }}>
                                                pcs</option>
                                            <option value="2" {{ isset($part) && $part->type == 2 ? 'selected' : '' }}>
                                                mtr</option>
                                            <option value="3" {{ isset($part) && $part->type == 3 ? 'selected' : '' }}>
                                                ltr</option>
                                        </select>
                                    </div>
                                </div>

                                {{-- Model Category --}}
                                <div class="col-md-3">
                                    <label style="margin-top: 5px"><strong>Model Categories</strong></label>

                                    <!-- Search Input -->
                                    <input type="text" id="modelCategorySearch" class="form-control mt-0"
                                        placeholder="Search model categories..."        onkeydown="event.stopPropagation(); if(event.key==='Enter'){event.preventDefault(); return false;}">


                                    <ul id="modelCategoryList" class="list-group mt-0"
                                        style="max-height: 200px; overflow-y: auto;">

                                        @foreach ($models as $model)
                                            @php
                                                $isChecked =
                                                    isset($selectedModelCategories) &&
                                                    in_array((string) $model->id, $selectedModelCategories);
                                            @endphp


                                            <li
                                                class="list-group-item align-items-center position-relative model-category-item" style="display:flex;">

                                                <!-- Checkbox -->
                                                <input type="checkbox" class="form-check-input me-2 model-cat-checkbox"
                                                    value="{{ $model->id }}" id="model-cat-{{ $model->id }}"
                                                    {{ $isChecked ? 'checked' : '' }}
                                                    style="height:calc(0.6rem + 2px); width: 14%;">

                                                <label for="model-cat-{{ $model->id }}"
                                                    class="mb-0 flex-grow-1 model-category-name" style="font-size: 10px;">
                                                    {{ $model->name }}
                                                </label>

                                            </li>
                                        @endforeach

                                    </ul>

                                    <!-- HIDDEN INPUT (comma-separated IDs) -->
                                    <input type="hidden" name="model_cat" id="selectedModelCatIds"
                                        value="{{ isset($selectedModelCategories) ? implode(',', $selectedModelCategories) : '' }}">
                                </div>



                                <script>
document.addEventListener("DOMContentLoaded", function() {

    const hiddenInput = document.getElementById("selectedModelCatIds");

    // Rebuild hidden input from REAL DOM state
    function updateSelectedModelCategories() {
        let ids = [];
        document.querySelectorAll(".model-cat-checkbox:checked").forEach(cb => {
            ids.push(cb.value);
        });
        hiddenInput.value = ids.join(",");
    }

    // Attach change listener
    document.querySelectorAll(".model-cat-checkbox").forEach(cb => {
        cb.addEventListener("change", updateSelectedModelCategories);
    });

    // Search filter (safe)
    document.getElementById("modelCategorySearch").addEventListener("input", function() {
        let txt = this.value.toLowerCase().trim();
        let items = document.querySelectorAll("#modelCategoryList .model-category-item");

        items.forEach(function(item) {
            let name = item.querySelector(".model-category-name").innerText.toLowerCase();
            item.style.display = name.includes(txt) ? "flex" : "none";
        });
    });

    // Initialize correctly on edit page load
    updateSelectedModelCategories();
});
</script>


                                <script>
document.getElementById("modelCategorySearch").addEventListener("keypress", function(e) {
    if (e.key === "Enter") {
        e.preventDefault();
        return false;
    }
});
</script>



                                <!-- Base Price -->
                                <div class="col-md-3">
                                    <div class="mb-1">
                                        <label for="base_price">Base Price</label>
                                        <input type="text" name="base_price" class="form-control"
                                            placeholder="Base Price" value="{{ $part->base_price ?? '' }}">
                                    </div>
                                </div>

                                <!-- Cost Price -->
                                <div class="col-md-3">
                                    <div class="mb-1">
                                        <label for="cost_price">Cost Price</label>
                                        <input type="text" name="cost_price" class="form-control"
                                            placeholder="Cost Price" value="{{ $part->cost_price ?? '' }}">
                                    </div>
                                </div>

                                <!-- Selling Price -->
                                <div class="col-md-3">
                                    <div class="mb-1">
                                        <label for="selling_price">Selling Price</label>
                                        <input type="text" name="selling_price" class="form-control"
                                            placeholder="Selling Price" value="{{ $part->selling_price ?? '' }}">
                                    </div>
                                </div>

                                <!-- MRP  -->
                                <div class="col-md-3 mt-2">
                                    <div class="mb-1">
                                        <label for="mrp">MRP</label>
                                        <input type="text" name="mrp" class="form-control"
                                            placeholder="MRP" value="{{ $part->mrp ?? '' }}">
                                    </div>
                                </div>

                                <!-- Availability -->
                                <div class="col-md-3" style="display: none">
                                    <div class="mb-1">
                                        <label for="availability">Availability</label>
                                        <input type="text" name="availability" class="form-control"
                                            placeholder="Availability" value="{{ $part->availability ?? '' }}">
                                    </div>
                                </div>

                                <!-- Supplied -->
                                <div class="col-md-3 mt-2" style="display: none">
                                    <div class="mb-1">
                                        <label for="supplied">Supplied</label>
                                        <input type="text" name="supplied" class="form-control"
                                            placeholder="Supplied" value="{{ $part->supplied ?? '' }}">
                                    </div>
                                </div>

                                <!-- HS Code -->
                                <div class="col-md-3 mt-2">
                                    <div class="mb-1">
                                        <label for="hs_code">HSN Code</label>
                                        <input type="text" name="hs_code" class="form-control" placeholder="HSN Code"
                                            value="{{ $part->hs_code ?? '' }}">
                                    </div>
                                </div>

                                <!-- GST Details -->
                                <div class="col-md-2 mt-2">
                                    <div class="mb-1">
                                        <label for="gst_details">GST Details</label>
                                        <input type="text" name="gst_details" class="form-control"
                                            placeholder="GST Details" value="{{ $part->gst_details ?? '' }}">
                                    </div>
                                </div>

                                <!-- Shelf Number -->
                                <div class="col-md-2 mt-2">
                                    <div class="mb-1">
                                        <label for="shelf_number">Shelf Number</label>
                                        <input type="text" name="shelf_number" class="form-control"
                                            placeholder="Shelf Number" value="{{ $part->shelf_number ?? '' }}">
                                    </div>
                                </div>

                                 <!-- Shelf Number -->
                                <div class="col-md-2 mt-2">
                                    <div class="mb-1">
                                        <label for="min_quantity">Minimum Stock</label>
                                        <input type="text" name="min_quantity" class="form-control"
                                            placeholder="Minimum Stock" value="{{ $part->min_quantity ?? '' }}">
                                    </div>
                                </div>

                                {{-- stock --}}
                                @if (isset($part))
                                    <div class="col-md-3">
                                        <div class="mb-1">
                                            <label for="stock" class="form-label fw-bold">Stock</label>
                                            <input type="number" name="stock" id="stock" class="form-control"
                                                placeholder="Enter stock quantity" value="{{ $part->stock ?? '' }}"
                                                min="0">
                                        </div>
                                    </div>
                                @endif


                                <!-- Measurements -->
                                <div class="col-md-6">
                                    <div class="mb-1">
                                        <label for="measurments">Measurements (comma-separated)</label>
                                        <input type="text" name="measurments" class="form-control"
                                            placeholder="measurement1, measurement2, measurment3..."
                                            value="{{ $part->measurments ?? '' }}">
                                    </div>
                                </div>

                                <!-- Remarks -->
                                <div class="col-md-6">
                                    <div class="mb-1">
                                        <label for="remarks">Remarks</label>
                                        <input type="text" name="remarks" class="form-control" placeholder="Remarks"
                                            value="{{ $part->remarks ?? '' }}">
                                    </div>
                                </div>



                                <!-- Part Images -->
                                <div class="col-md-6">
                                    <div class="mb-1">
                                        <label for="images">Part Images</label>
                                        <input type="file" name="images[]" class="form-control" id="images"
                                            accept="image/*" multiple>
                                    </div>
                                    <!-- Preview Section -->
                                    <div id="image-preview" class="d-flex flex-wrap">
    @if (isset($part) && $part->images)
        @foreach ($part->images as $image)
            <div class="image-box" data-id="{{ $image->id }}" style="position:relative; margin-right:10px;">

                <img src="{{ url($image->image_path) }}"
                     style="width:60px; height:60px; object-fit:cover; border-radius:5px;">

                <!-- ❌ Delete Button -->
                <button type="button"
                        class="delete-image-btn"
                        data-id="{{ $image->id }}"
                        style="position:absolute; top:-5px; right:-5px; background:red; color:white; border:none; border-radius:50%; width:20px; height:20px; font-size:12px; cursor:pointer;">
                    ×
                </button>
            </div>
        @endforeach
    @endif
</div>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <label style="margin-top: 5px"><strong>Models</strong></label>

                                <!-- Search Input for Models -->
                                <input type="text" id="partModelSearch" class="form-control mt-0"
                                    placeholder="Search models...">

                                <ul id="partModelsList" class="list-group mt-0"
                                    style="max-height: 300px; overflow-y: auto;">
                                    @foreach ($models as $model)
                                        @php
                                            $isChecked =
                                                isset($selectedModels) && array_key_exists($model->id, $selectedModels);
                                            $groupNumberValue = $isChecked
                                                ? $selectedModels[$model->id]['group_no'] ?? ''
                                                : '';
                                            $groupNameValue = $isChecked
                                                ? $selectedModels[$model->id]['group_name'] ?? ''
                                                : '';
                                        @endphp

                                        <li class="list-group-item d-flex align-items-center position-relative model-item">
                                            <!-- Model Checkbox -->
                                            <input type="checkbox" name="model_id[]" value="{{ $model->id }}"
                                                id="part-model-{{ $model->id }}"
                                                class="form-check-input me-2 part-model-checkbox"
                                                {{ $isChecked ? 'checked' : '' }}
                                                style="height:calc(0.85rem + 2px); width: 10%; position: relative">

                                            <label for="part-model-{{ $model->id }}"
                                                class="mb-0 flex-grow-1 model-name">
                                                {{ $model->name }}
                                            </label>

                                            <!-- Group No Input -->
                                            <input type="text" name="group_no[{{ $model->id }}]"
                                                id="partGroupNo-{{ $model->id }}"
                                                class="form-control ms-2 group-no-input" placeholder="Group No"
                                                style="display: {{ $isChecked ? 'inline-block' : 'none' }};
                                                height:calc(1.85rem + 2px); width: 20%; position: relative;margin: 5px;"
                                                value="{{ $groupNumberValue }}">

                                            <!-- Group Name Input -->
                                            <input type="text" name="group_name[{{ $model->id }}]"
                                                id="partGroupName-{{ $model->id }}"
                                                class="form-control ms-2 group-name-input" placeholder="Group Name"
                                                style="display: {{ $isChecked ? 'inline-block' : 'none' }};
                                                height:calc(1.85rem + 2px); width: 40%; position: relative"
                                                value="{{ $groupNameValue }}">
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <script>
                                document.addEventListener("DOMContentLoaded", function() {

                                    // Handle checkbox toggle for part models
                                    document.querySelectorAll(".part-model-checkbox").forEach(function(checkbox) {
                                        checkbox.addEventListener("change", function() {
                                            let modelId = this.value;
                                            let groupNoInput = document.getElementById("partGroupNo-" + modelId);
                                            let groupNameInput = document.getElementById("partGroupName-" + modelId);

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

                                    // Search functionality for part models
                                    document.getElementById("partModelSearch").addEventListener("input", function() {
                                        let searchText = this.value.toLowerCase().trim();
                                        let modelItems = document.querySelectorAll("#partModelsList .model-item");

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




                            <!-- Submit Button -->
                            <div class="pb-5 pt-5">
                                <button type="submit" class="btn btn-primary">
                                    {{ isset($part) ? 'Update Part' : 'Add Part' }}
                                </button>
                            </div>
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
                        <input type="text" id="searchInput" name="table_search" class="form-control float-right"
                            placeholder="Search..." fdprocessedid="rsvdw9">
                        <div class="input-group-append">
                            <button type="button" class="btn btn-default">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>

                    </div>
                    {{-- <input type="text" id="searchInput" class="form-control mb-3" placeholder="Search Parts..."> --}}
                    <div class="card-body table-responsive p-0" id="table-section"
                        style="max-height: 700px; overflow-y: auto;">
                        <table class="table table-hover text-nowrap table-parts-list table-striped">
                            <thead class="pl-thead" style="position: sticky; top:0px;">
                                <tr>
                                    <th width="10">No <br> &nbsp;</th>
                                    <th width="15">Brand <br> Name</th>
                                    <th >Part <br> Number</th>
                                    <th>Part <br> Name</th>
                                    <th style="text-align: center">Base <br> Price</th>
                                    <th style="text-align: center">Cost <br> Price</th>
                                    <th style="text-align: center">Selling <br> Price</th>
                                    <th style="text-align: center">MRP <br> &nbsp;</th>
                                    <th style="text-align: center">Available <br> &nbsp;</th>
                                    <th style="text-align: center">HSN <br> Code</th>
                                    <th style="text-align: center">GST <br> &nbsp;</th>
                                    <th style="text-align: center">Shelf <br> No</th>
                                    <th>Remarks <br> &nbsp;</th>
                                    <th>Measurements <br> &nbsp;</th>
                                    {{-- <th>Model Number</th>
                                    <th>Group Names</th> --}}
                                    {{-- <th>Images</th> --}}
                                    <th width="10">Action <br> &nbsp;</th>
                                </tr>
                            </thead>
                            <tbody id="partTable">
                                @foreach ($parts as $index => $part)
                                    <tr>
                                        <td>{{ $parts->total() - ($parts->firstItem() + $index) + 1 }}</td>
                                        <td class="measurment-show">
                                            <ul>
                                                @foreach (explode(',', $part->size) as $size)
                                                    <li>{{ trim($size) }}</li>
                                                @endforeach
                                            </ul>
                                        </td>
                                        <td class="measurment-show">
                                            <ul>
                                                @foreach (explode(',', $part->number) as $number)
                                                    <li>{{ trim($number) }}</li>
                                                @endforeach
                                            </ul>
                                        </td>
                                        <td>{{ $part->name }}</td>
                                        <td>{{ $part->base_price}}</td>
                                        <td>{{ $part->cost_price}}</td>
                                        <td>{{ $part->selling_price}}</td>
                                        <td>{{ $part->mrp}}</td>
                                       @php
    $stock = DB::table('store_stocks')
        ->where('item_id', $part->id)
        ->sum('quantity');
@endphp

<td style="text-align:center">{{ $stock }}</td>
                                        <td>{{ $part->hs_code }}</td>
                                        <td>{{ $part->gst_details }}</td>
                                        <td>{{ $part->shelf_number }}</td>
                                        <td>{{ $part->remarks}}</td>
                                        <td class="measurment-show">
                                            <ul>
                                                @foreach (explode(',', $part->measurments) as $measurment)
                                                    <li>{{ trim($measurment) }}</li>
                                                @endforeach
                                            </ul>
                                        </td>

                                        {{-- Model Names --}}
                                        {{-- <td class="model-group-show">
                                            <ul>
                                                @php
                                                    $modelGroupData = json_decode($part->model_id, true);
                                                @endphp

                                                @if (!empty($modelGroupData))
                                                    @foreach ($modelGroupData as $modelId => $groupName)
                                                        <li>{{ App\Models\Models::find($modelId)?->name ?? 'Unknown Model' }}
                                                        </li>
                                                    @endforeach
                                                @else
                                                    <li>No models available</li>
                                                @endif
                                            </ul>
                                        </td> --}}

                                        {{-- Group Names --}}
                                        {{-- <td class="model-group-show">
                                            <ul>
                                                @if (!empty($modelGroupData))
                                                    @foreach ($modelGroupData as $modelId => $groupData)
                                                        <li>
                                                            {{ $groupData['group_name'] ?? 'No Group Name' }}
                                                        </li>
                                                    @endforeach
                                                @else
                                                    <li>No groups available</li>
                                                @endif
                                            </ul>

                                        </td> --}}

                                        {{-- Images --}}
                                        {{-- <td class="measurment-show">
                                            <ul>
                                                @foreach ($part->images as $image)
                                                    <li>
                                                        <img src="{{ url($image->image_path) }}" alt="Part Image"
                                                            style="width: 50px; height: 50px; object-fit: cover;">
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </td> --}}

                                        {{-- Actions --}}
                                        <td>
                                            <a href="{{ route('parts.edit', $part->id) }}" class="text-blue-500">
                                                <svg class="filament-link-icon w-4 h-4 mr-1"
                                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                                    fill="currentColor" aria-hidden="true">
                                                    <path
                                                        d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z">
                                                    </path>
                                                </svg>
                                            </a>


                                            <form action="{{ route('parts.destroy', $part->id) }}" method="POST"
                                                style="display:inline;"
                                                onsubmit="return confirm('Are you sure you want to delete this part?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    style="background: none; border: none; padding: 0; cursor: pointer;">
                                                    <svg class="text-danger w-4 h-4 mr-1"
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
                        <div class="mt-3 d-flex justify-content-center">
                            <nav>
                                <ul class="pagination">
                                    {{-- First Page --}}
                                    @if ($parts->onFirstPage())
                                        <li class="page-item disabled"><span class="page-link">First</span></li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $parts->url(1) }}">First</a>
                                        </li>
                                    @endif

                                    {{-- Previous Page --}}
                                    @if ($parts->previousPageUrl())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $parts->previousPageUrl() }}">&laquo;</a>
                                        </li>
                                    @else
                                        <li class="page-item disabled"><span class="page-link">&laquo;</span></li>
                                    @endif

                                    {{-- Pagination Links --}}
                                    @foreach ($parts->getUrlRange(max(1, $parts->currentPage() - 2), min($parts->lastPage(), $parts->currentPage() + 2)) as $page => $url)
                                        <li class="page-item {{ $parts->currentPage() == $page ? 'active' : '' }}">
                                            <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                        </li>
                                    @endforeach

                                    {{-- Next Page --}}
                                    @if ($parts->nextPageUrl())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $parts->nextPageUrl() }}">&raquo;</a>
                                        </li>
                                    @else
                                        <li class="page-item disabled"><span class="page-link">&raquo;</span></li>
                                    @endif

                                    {{-- Last Page --}}
                                    @if ($parts->hasMorePages())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $parts->url($parts->lastPage()) }}">Last</a>
                                        </li>
                                    @else
                                        <li class="page-item disabled"><span class="page-link">Last</span></li>
                                    @endif
                                </ul>
                            </nav>
                        </div>
                    </div> <!-- End of card-body -->
                </div> <!-- End of card -->
            </div> <!-- End of container-fluid -->
        </section>

        <script>
            document.getElementById('searchInput').addEventListener('input', function() {
                const query = this.value;
                
                if (query === '') {
                    window.location.href = '?sort=desc';
                    return;
                }

                fetch(`/parts/search?q=${encodeURIComponent(query)}`)
                    .then(response => response.json())
                    .then(data => {
                        const tableBody = document.getElementById('partTable');
                        tableBody.innerHTML = '';

                        if (data.length === 0) {
                            tableBody.innerHTML =
                                '<tr><td colspan="8" class="text-center">No parts found</td></tr>';
                            document.querySelector('.pagination').style.display = 'none';
                            return;
                        }

                        data.forEach((part, index) => {
                            const row = document.createElement('tr');

                            const sizeList = (part.size ?? '').split(',').map(s => `<li>${s.trim()}</li>`)
                                .join('');
                            const numberList = (part.number ?? '').split(',').map(n =>
                                `<li>${n.trim()}</li>`).join('');
                            const measurmentsList = (part.measurments ?? '').split(',').map(m =>
                                `<li>${m.trim()}</li>`).join('');
                            const imageList = (part.images ?? []).map(img => `
                            <li><img src="${img}" style="width: 50px; height: 50px; object-fit: cover;"></li>
                        `).join('');

                            row.innerHTML = `
                            <td>${part.sr_no}</td>
                            <td><ul style="padding-left: 2px">${sizeList ?? ''}</ul></td>
                            <td><ul style="padding-left: 2px">${numberList ?? ''}</ul></td>
                            <td>${part.name ?? ''}</td>
                            <td>${part.base_price ?? ''}</td>
                            <td>${part.cost_price ?? ''}</td>
                            <td>${part.selling_price ?? ''}</td>
                            <td>${part.mrp ?? ''}</td>
                            <td style="text-align:center">${part.available_stock ?? 0}</td>
                            <td>${part.hs_code ?? ''}</td>
                            <td>${part.gst_details ?? ''}</td>
                            <td>${part.shelf_number ?? ''}</td>
                            <td>${part.remarks ?? ''}</td>
                            <td><ul style="padding-left: 2px">${measurmentsList ??''}</ul></td>
                            <td>
                            <a href="/parts-list/${part.id}/edit" class="text-blue-500">
                                <svg class="filament-link-icon w-4 h-4 mr-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"></path>
                                </svg>
                            </a>
                            <form action="/parts-list/${part.id}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" style="background:none; border:none; color:red;"><svg class="text-danger w-4 h-4 mr-1"
                                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                                        fill="currentColor" aria-hidden="true">
                                                        <path fill-rule="evenodd"
                                                            d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                                                            clip-rule="evenodd"></path>
                                                    </svg></button>
                            </form>
                        </td>

                        `;

                            tableBody.appendChild(row);
                        });

                        // Hide pagination during search
                        document.querySelector('.pagination').style.display = query ? 'none' : 'flex';
                    });
            });
        </script>


        <!-- jQuery -->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

        <!-- SweetAlert2 -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const numberInput = document.querySelector('input[name="number"]');
                const errorMessage = document.getElementById("number-error");
                const partId = "{{ $part->id ?? '' }}";

                numberInput.addEventListener("blur", function() {
                    const partNumber = numberInput.value.trim();
                    console.log("Blur triggered. Part number entered:", partNumber);

                    if (partNumber === "") {
                        errorMessage.classList.add("d-none");
                        numberInput.classList.remove("is-invalid");
                        return;
                    }

                    fetch("{{ route('parts.checkNumber') }}", {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json",
                                "X-CSRF-TOKEN": "{{ csrf_token() }}"
                            },
                            body: JSON.stringify({
                                number: partNumber,
                                id: partId
                            })
                        })

                        .then(response => response.json())
                        .then(data => {
                            console.log("Response from server:", data);

                            if (data.exists) {
                                errorMessage.textContent = "Part number already exists.";
                                errorMessage.style.display = "block";
                                numberInput.classList.add("is-invalid");
                                numberInput.scrollIntoView({
                                    behavior: "smooth",
                                    block: "center"
                                });
                            } else {
                                errorMessage.textContent = "";
                                errorMessage.style.display = "none";
                                numberInput.classList.remove("is-invalid");
                            }
                        })

                        .catch(error => {
                            console.error("Fetch error:", error);
                        });
                });
            });
        </script>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const input = document.querySelector('input[name="number"]');
                const suggestionsBox = document.getElementById('part_add_suggestions');
                const suggestionsTable = document.getElementById('suggestions-table-body');

                input.addEventListener('keyup', function() {
                    const query = this.value;

                    if (query.length > 1) {
                        fetch(`/parts/suggest?query=${encodeURIComponent(query)}`)
                            .then(res => res.json())
                            .then(data => {
                                suggestionsTable.innerHTML = '';
                                if (data.length) {
                                    data.forEach(part => {
                                        const row = document.createElement('tr');
                                        row.innerHTML =
                                            `<td style="padding: 5px; cursor: pointer;">${part.number}</td>`;
                                        row.addEventListener('click', () => {
                                            input.value = part.number;
                                            suggestionsBox.style.display = 'none';
                                        });
                                        suggestionsTable.appendChild(row);
                                    });
                                    suggestionsBox.style.display = 'block';
                                } else {
                                    suggestionsBox.style.display = 'none';
                                }
                            });
                    } else {
                        suggestionsBox.style.display = 'none';
                    }
                });

                // Optional: Hide suggestions on click outside
                document.addEventListener('click', (e) => {
                    if (!suggestionsBox.contains(e.target) && e.target !== input) {
                        suggestionsBox.style.display = 'none';
                    }
                });
            });
        </script>

        <!--<script>-->
        <!--    document.addEventListener('DOMContentLoaded', function() {-->
        <!--        const searchInput = document.getElementById('modelSearch');-->
        <!--        const dropdown = document.getElementById('modelDropdown');-->
        <!--        const dropdownBody = document.getElementById('modelDropdownBody');-->
        <!--        const hiddenInput = document.getElementById('selectedModelId');-->

                <!--// Show + filter table rows when typing-->
        <!--        searchInput.addEventListener('input', function() {-->
        <!--            const filter = this.value.toLowerCase();-->
        <!--            const rows = dropdownBody.querySelectorAll('tr');-->
        <!--            let anyVisible = false;-->

        <!--            rows.forEach(row => {-->
        <!--                const text = row.textContent.toLowerCase();-->
        <!--                if (text.includes(filter)) {-->
        <!--                    row.style.display = '';-->
        <!--                    anyVisible = true;-->
        <!--                } else {-->
        <!--                    row.style.display = 'none';-->
        <!--                }-->
        <!--            });-->

        <!--            dropdown.style.display = anyVisible ? 'block' : 'none';-->
        <!--        });-->

                <!--// Select a model-->
        <!--        dropdownBody.addEventListener('click', function(e) {-->
        <!--            const row = e.target.closest('tr');-->
        <!--            if (row) {-->
        <!--                const modelName = row.textContent.trim();-->
        <!--                const modelId = row.dataset.id;-->

        <!--                searchInput.value = modelName;-->
        <!--                hiddenInput.value = modelId;-->
        <!--                dropdown.style.display = 'none';-->
        <!--            }-->
        <!--        });-->

                <!--// Hide dropdown if clicked outside-->
        <!--        document.addEventListener('click', function(e) {-->
        <!--            if (!dropdown.contains(e.target) && e.target !== searchInput) {-->
        <!--                dropdown.style.display = 'none';-->
        <!--            }-->
        <!--        });-->
        <!--    });-->
        <!--</script>-->

        <script>
            $(document).ready(function() {
                $('#size').on('keyup', function() {
                    let query = $(this).val();
                    if (query.length > 1) {
                        $.ajax({
                            url: "{{ route('get.brand.suggestions') }}",
                            type: "GET",
                            data: {
                                query: query
                            },
                            success: function(data) {
                                $('#brandList').html('');
                                if (data.length > 0) {
                                    data.forEach(function(brand) {
                                        $('#brandList').append(
                                            `<a href="#" class="list-group-item list-group-item-action brand-item" style="font-size: 14px; padding: 25px 10px !important;">${brand}</a>`
                                        );
                                    });
                                } else {
                                    $('#brandList').html(
                                        '<div class="list-group-item disabled">No results</div>'
                                    );
                                }
                            }
                        });
                    } else {
                        $('#brandList').html('');
                    }
                });

                // When user clicks a suggestion
                $(document).on('click', '.brand-item', function(e) {
                    e.preventDefault();
                    $('#size').val($(this).text());
                    $('#brandList').html('');
                });

                // Hide suggestion box when clicking outside
                $(document).click(function(e) {
                    if (!$(e.target).closest('#size, #brandList').length) {
                        $('#brandList').html('');
                    }
                });
            });
        </script>

        <script>
document.addEventListener("DOMContentLoaded", function () {

    document.querySelectorAll(".delete-image-btn").forEach(btn => {

        btn.addEventListener("click", function () {

            if (!confirm("Delete this image?")) return;

            let imageId = this.dataset.id;
            let box = this.closest(".image-box");

            fetch(`/part-image/${imageId}`, {
                method: "DELETE",
                headers: {
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    box.remove(); // 🔥 remove from UI instantly
                }
            })
            .catch(err => console.error(err));

        });

    });

});


</script>

    @endsection
