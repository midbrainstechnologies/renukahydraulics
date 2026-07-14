{{-- <pre>{{ print_r($commonParts, true) }}</pre> --}}
@extends('admin.admin-common')
@section('content')
<style>
.suggestion-item.active{
background:#007bff;
color:white;
cursor:pointer;
}

.suggestion-item:hover{
background:#f1f1f1;
cursor:pointer;
}

</style>
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid my-2">
                <div class="row mb-2">
                    <div class="col-sm-6 d-flex align-items-center">
                        <img src="{{ url('assets/imgs/r-logo.png') }}" style="width: 5%; margin-rigth" alt="AdminLTE Logo"
                            class="brand-image" style="opacity: 1">
                        <h1 class="">RENUKA HYDRAULICS</h1>
                    </div>
                    <div class="col-sm-6 text-right">
                        <a href="{{ route('parts.index') }}" class="btn btn-primary mx-2 protected-link"
                            data-href="add-part-1">Add Part</a>
                        <a href="dashboard" class="btn btn-danger">Dashboard</a>
                    </div>
                </div>
            </div>
            <!-- /.container-fluid -->
        </section>
        <!-- Main content -->
        <section class="content">
            <!-- Default box -->
            <div class="container-fluid">
                <div class="card" style="margin-bottom: 0px;">
                    <div class="card-header">
                        <p class="text-danger fw-600 ml-1" style="margin-bottom: 0px">Parts Availability</p>
                        <div class="d-flex">
                            <form method="POST" action="{{ route('searchPart') }}" class="d-flex align-items-center"
                                id="searchForm">
                                @csrf
                                <div class="input-group align-items-center md-block" style="gap: 20px">
                                    <p class="first-inp">Part No</p>
                                    <div class="tog">

                                        <input type="text" name="part_name" id="part_name"
                                            class="form-control float-left br-025" required
                                            style="height: calc(2rem + 2px); padding: 0rem .75rem;"
                                            value="{{ $part->number ?? '' }}">
                                    </div>
                                    <p class="first-inp  mob-t-2">Quantity</p>
                                    <div class="tog">
                                       <input type="text"
                                            name="quantity"
                                            id="quantity"
                                            class="form-control float-left br-025 mw-100 fw-bold
                                                @if (($part->stock_main ?? 0) > 0)
                                                    text-success
                                                @elseif (($part->stock_main ?? 0) == 0)
                                                    text-muted
                                                @else
                                                    text-danger
                                                @endif"
                                            style="width: 50px;"
                                            readonly
                                            value="{{ $part->stock_main ?? 0 }}">

                                    </div>

                                </div>
                                <button type="submit" class="btn btn-primary ml-4" name="action" value="search">
                                    <i class="fas fa-search"></i>
                                </button>
                                <button type="button" class="btn btn-danger ml-2" id="redoButton">
                                    <i class="fa fa-redo"></i>
                                </button>
                            </form>


                            <!-- Dropdown for part name suggestions -->
                                <div id="part_suggestions" class="suggestions-list"
                                    style="
                                    display:none;
                                    border:1px solid #ccc;
                                    position:absolute;
                                    max-height:200px;
                                    overflow-y:auto;
                                    background:#fff;
                                    width:250px;
                                    z-index:9999;
                                    border-radius:5px;
                                    ">
                                <table class="table table-suggestion" style="width: 100%; border-collapse: collapse;">
                                    <thead>
                                        {{-- <tr>
                                            <th>Part Name</th>
                                            <th>Part Number</th>
                                        </tr> --}}
                                    </thead>
                                    <tbody id="suggestions-table-body">
                                        <!-- Suggestions here -->
                                    </tbody>
                                </table>
                            </div>

                        </div>
                        <div class="" id="message"></div>
                        @if (session('error'))
                            <p id="message" style="color:red;">
                                {{ session('error') }}
                            </p>
                        @endif
                        <!-- first section -->
                        <div class="enclose d-flex mt-2 mob-d-column">
                            <div class="card-body table-responsive p-0 d-flex mob-d-column">

                                <div class="col-md-6 col-sm-12">
                                    <div class="row mx-auto">
                                        <div class="col-md-6 d-flex px-0">
                                            <div class="part_name p-label">
                                                Part Name
                                            </div>
                                            <div class="part_name p-vary"
                                                style="overflow-x: hidden; max-height: 100px; white-space: nowrap;">
                                                @if (isset($part))
                                                    {{ $part->name }}
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-6 d-flex px-0">
                                            <div class="part_name p-label">
                                                Base Price
                                            </div>
                                            <div class="part_name p-vary">
                                                @if (isset($part))
                                                    {{ number_format((float) $part->base_price, 2) }} (INR)
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mx-auto">
                                        
                                       @php
                                        $totalStock = 0;
                                        
                                        if (!empty($part) && !empty($part->common_parts)) {
                                        
                                            foreach ($part->common_parts as $commonPart) {
                                        
                                                $partIds = is_array($commonPart->parts_id)
                                            ? $commonPart->parts_id
                                            : json_decode($commonPart->parts_id, true) ?? [];
                                        
                                                $storeParts = $parts->whereIn('id', $partIds);
                                        
                                                foreach ($storeParts as $p) {
                                                    $totalStock +=
                                                        (int) ($p->stock_main ?? 0) +
                                                        (int) ($p->stock_store2 ?? 0) +
                                                        (int) ($p->stock_store3 ?? 0);
                                                }
                                            }
                                        
                                        } elseif (!empty($part)) {
                                        
                                            $totalStock =
                                                (int) ($part->stock_main ?? 0) +
                                                (int) ($part->stock_store2 ?? 0) +
                                                (int) ($part->stock_store3 ?? 0);
                                        
                                        }
                                        @endphp

                                        <div class="col-md-6 d-flex px-0">
                                            <div class="part_name p-label">Available</div>
                                            <div class="part_name p-vary alt-info">

                                                <span>{{ $totalStock }}</span>

                                            </div>
                                        </div>
                                        <!-- Net Price -->
                                        <div class="col-md-6 d-flex px-0">
                                            <div class="part_name p-label">Cost Price</div>
                                            <div class="part_name p-vary">
                                                @if (isset($part))
                                                    {{ number_format((float) $part->cost_price, 2) }} (INR)
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mx-auto">
                                        <!-- Remarks -->
                                        <div class="col-md-6 d-flex px-0">
                                            <div class="part_name p-label">HSN Code</div>
                                            <div class="part_name p-vary">
                                                @if (isset($part))
                                                    {{ $part->hs_code }}
                                                @endif
                                            </div>
                                        </div>
                                        <!-- Net Weight -->
                                        <div class="col-md-6 d-flex px-0">
                                            <div class="part_name p-label">Selling Price</div>
                                            <div class="part_name p-vary">
                                                @if (isset($part))
                                                    {{ number_format((float) $part->selling_price, 2) }} (INR)
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mx-auto">
                                        <!-- Availability -->
                                        <div class="col-md-6 d-flex px-0">
                                            <div class="part_name p-label">GST Details</div>
                                            <div class="part_name p-vary"
                                                >
                                                @if (isset($part))
                                                    {{ $part->gst_details }}
                                                @endif
                                            </div>
                                        </div>
                                       <div class="col-md-6 d-flex px-0">
                                            <div class="part_name p-label">
                                                MRP Price
                                            </div>
                                            <div class="part_name p-vary">
                                                @if (isset($part))
                                                    {{ number_format((float) $part->mrp, 2) }} (INR)
                                                @endif
                                            </div>
                                        </div>

                                    </div>
                                    <div class="row mx-auto">
                                        <!-- Remarks -->
                                        <div class="col-md-12 d-flex px-0">
                                            <div class="part_name p-label" style="width:24.5%">Measurment</div>
                                            <div class="part_name p-vary"
                                                style="overflow-x: auto; max-height: 100px; width: 100%; white-space: nowrap;">

                                                @if (isset($part))
                                                    @foreach (explode(',', $part->measurments) as $index => $measurment)
                                                        @if ($index == 0)
                                                            {{ trim($measurment) }}
                                                            @break

                                                            <!-- Break the loop after the first iteration -->
                                                        @endif
                                                    @endforeach
                                                @endif
                                            </div>
                                        </div>
                                        <!-- HS Code -->
                                        <div class="col-md-12 d-flex px-0">
                                            <div class="part_name p-label" style="width:24.5%">Remarks</div>
                                            <div class="part_name p-vary"
                                                style="overflow-x: auto; max-height: 100px; width: 100%; white-space: nowrap;">
                                                @if (isset($part))
                                                    {{ $part->remarks }}
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-12">
                                    <div class="row mx-auto">
                                        <div class="col-md-12 d-flex px-0" style="flex-direction: column">
                                            {{-- <div
                                                class="">
                                                Measurements
                                            </div> --}}
                                            <div class="part_name p-vary scrollable-list"
                                                style="width: 100%; padding: 0; max-height: 350px; overflow-y: auto; border: 1px solid #ddd;">

                                                <table class="table table-bordered table-common-parts"
                                                    style="margin-bottom: 0;">
                                                    <thead style="position: sticky; top: 0; background: #fff; z-index: 2;">
                                                        <tr>
                                                            <th class="text-center" style="width: 60px;">No</th>
                                                            <th class="text-center" style="padding-left: 15px;">
                                                                Measurements</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @if (isset($part))
                                                            @foreach (explode(',', $part->measurments) as $index => $measurment)
                                                                <tr>
                                                                    <td class="text-center">{{ $index + 1 }}</td>
                                                                    <td class=" text-primary">{{ trim($measurment) }}</td>
                                                                </tr>
                                                            @endforeach
                                                        @endif
                                                    </tbody>
                                                </table>

                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2 d-flex px-0 justify-content-center mob-t-2">
                                @if (!empty($part))
                                    @if ($part->images->isNotEmpty())
                                        <img src="{{ url($part->images->first()->image_path) }}" class="part-img"
                                            alt="Part Image" id="imagePreview">
                                    @else
                                        <img src="{{ url('assets/imgs/no-image.jpg') }}" class="part-img"
                                            alt="Default Image">
                                    @endif
                                @else
                                    <img src="{{ url('assets/imgs/no-image.jpg') }}" class="part-img"
                                        alt="Default Image">
                                @endif
                            </div>

                            <style>
                                /* Fade-in animation */
                                @keyframes modalFadeIn {
                                    from {
                                        opacity: 0;
                                        transform: scale(0.95);
                                    }

                                    to {
                                        opacity: 1;
                                        transform: scale(1);
                                    }
                                }

                                /* Modal backdrop */
                                .image-modal {
                                    display: none;
                                    position: fixed;
                                    inset: 0;
                                    z-index: 2000;
                                    backdrop-filter: blur(6px);
                                    background: rgba(0, 0, 0, 0.85);
                                    justify-content: center;
                                    align-items: center;
                                    animation: modalFadeIn 0.25s ease;
                                }

                                /* Close button */
                                .image-modal .close {
                                    position: absolute;
                                    top: 25px;
                                    right: 35px;
                                    font-size: 40px;
                                    color: #fff;
                                    cursor: pointer;
                                    z-index: 10;
                                    transition: transform 0.2s, color 0.2s;
                                }

                                .image-modal .close:hover {
                                    color: #ff5252;
                                    transform: scale(1.2);
                                }

                                /* Image container */
                                .zoom-container {
                                    position: relative;
                                    display: flex;
                                    justify-content: center;
                                    align-items: center;
                                    border-radius: 14px;
                                    overflow: hidden;
                                    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.6);
                                    background: rgba(255, 255, 255, 0.05);
                                    padding: 10px;
                                    animation: modalFadeIn 0.3s ease;
                                }

                                /* The image itself */
                                .zoom-container img {
                                    display: block;
                                    max-width: 90vw;
                                    max-height: 85vh;
                                    border-radius: 10px;
                                    transition: transform 0.25s ease, transform-origin 0.1s ease;
                                    cursor: zoom-in;
                                }
                            </style>


                            <!-- Modal -->
                            <div id="imageModal" class="image-modal" onclick="closeImageModal(event)">
                                <span class="close">&times;</span>
                                <div class="zoom-container">
                                    <img id="zoomedImage" src="" alt="Zoomable Image">
                                </div>
                            </div>


                            <script>
                                document.addEventListener("DOMContentLoaded", function() {
                                    const imagePreview = document.getElementById('imagePreview');
                                    const modal = document.getElementById('imageModal');
                                    const zoomedImage = document.getElementById('zoomedImage');
                                    const closeBtn = document.querySelector('#imageModal .close');

                                    // --- Open modal ---
                                    function openImageModal(src) {
                                        zoomedImage.src = src;
                                        modal.style.display = 'flex';
                                        document.body.style.overflow = 'hidden'; // prevent scroll while open
                                    }

                                    // --- Close modal ---
                                    function closeImageModal() {
                                        modal.style.display = 'none';
                                        zoomedImage.style.transform = 'scale(1)';
                                        document.body.style.overflow = ''; // restore scroll
                                    }

                                    // Open when preview clicked
                                    if (imagePreview) {
                                        imagePreview.addEventListener('click', function() {
                                            openImageModal(this.src);
                                        });
                                    }

                                    // Close when click on close button
                                    if (closeBtn) {
                                        closeBtn.addEventListener('click', function(e) {
                                            e.stopPropagation(); // prevent event bubbling
                                            closeImageModal();
                                        });
                                    }

                                    // Close when click outside the image (background)
                                    modal.addEventListener('click', function(e) {
                                        if (e.target === modal) {
                                            closeImageModal();
                                        }
                                    });

                                    // --- Smooth zoom follow ---
                                    const zoomFactor = 2;
                                    zoomedImage.addEventListener('mousemove', (e) => {
                                        const rect = zoomedImage.getBoundingClientRect();
                                        const x = ((e.clientX - rect.left) / rect.width) * 100;
                                        const y = ((e.clientY - rect.top) / rect.height) * 100;
                                        zoomedImage.style.transformOrigin = `${x}% ${y}%`;
                                        zoomedImage.style.transform = `scale(${zoomFactor})`;
                                    });

                                    zoomedImage.addEventListener('mouseleave', () => {
                                        zoomedImage.style.transform = 'scale(1)';
                                    });
                                });
                            </script>

                        </div>

                        <!-- second section -->
                        <div class="card-body table-responsive p-0 my-3">
                            <div class="row mx-auto">
                                <!-- common parts left -->
                                <div class="col-md-6">
                                    <div class="common-parts-section">
                                        <div class="c_heading sec-h5">
                                            <h5>COMMON PARTS - MAIN STORE</h5>
                                        </div>

                                        <div class="table-responsive tcp">
                                            
                                            <div style="max-height: 180px;">
                                                <table class="table table-bordered table-main">
                                                    <thead>
                                                        <tr>
                                                            <th class="sticky text-center">No.</th>
                                                            <th class="sticky text-center">Brand</th>
                                                            <th class="sticky text-center">Com. Part No</th>
                                                            <th class="sticky text-center">Com. Part Name</th>
                                                            <th class="sticky text-center">Shelf No.</th>
                                                            <th class="sticky text-center">Qty</th>
                                                        </tr>
                                                    </thead>

                                                    <tbody>
                                                        @php $row = 1; @endphp

                                                        @if (!empty($part) && !empty($commonParts) && count($commonParts) > 0)
                                                            @foreach ($commonParts as $commonPart)
                                                                @php
    $partIds = is_array($commonPart->parts_id)
    ? $commonPart->parts_id
    : json_decode($commonPart->parts_id, true) ?? [];

                                                                    $searchedPart = $parts->firstWhere('id', $part->id);
                                                                    $otherParts = $parts
                                                                        ->whereIn('id', $partIds)
                                                                        ->where('id', '!=', $part->id);
                                                                @endphp

                                                                {{-- SEARCHED PART --}}
                                                                @if ($searchedPart)
                                                                    <tr>
                                                                        <td class="text-center">{{ $row++ }}</td>
                                                                        <td>{{ $searchedPart->size ?? 'N/A' }}</td>
                                                                        <td class="text-primary">
                                                                            {{ $searchedPart->number ?? 'N/A' }}</td>
                                                                        <td>{{ $searchedPart->name ?? 'N/A' }}</td>
                                                                        <td class="text-center">
                                                                            {{ $searchedPart->shelf_number ?? 'N/A' }}</td>
                                                                        <td
                                                                            class="text-center fw-bold
                                            @if ($searchedPart->stock_main > 0) text-success
                                            @elseif ($searchedPart->stock_main == 0) text-muted
                                            @else text-danger @endif">
                                                                            {{ $searchedPart->stock_main }}
                                                                        </td>
                                                                    </tr>
                                                                @endif

                                                                {{-- RELATED COMMON PARTS --}}
                                                                @foreach ($otherParts as $relatedPart)
                                                                    <tr>
                                                                        <td class="text-center">{{ $row++ }}</td>
                                                                        <td>{{ $relatedPart->size ?? 'N/A' }}</td>
                                                                        <td class="text-primary">
                                                                            {{ $relatedPart->number ?? 'N/A' }}</td>
                                                                        <td>{{ $relatedPart->name ?? 'N/A' }}</td>
                                                                        <td class="text-center">
                                                                            {{ $relatedPart->shelf_number ?? 'N/A' }}</td>
                                                                        <td
                                                                            class="text-center fw-bold
                                            @if ($relatedPart->stock_main > 0) text-success
                                            @elseif ($relatedPart->stock_main == 0) text-muted
                                            @else text-danger @endif">
                                                                            {{ $relatedPart->stock_main }}
                                                                        </td>
                                                                    </tr>
                                                                @endforeach
                                                            @endforeach
                                                        @elseif (!empty($part))
                                                            {{-- NO COMMON PARTS --}}
                                                            <tr>
                                                                <td class="text-center">1</td>
                                                                <td>{{ $part->size ?? 'N/A' }}</td>
                                                                <td class="text-primary">{{ $part->number ?? 'N/A' }}</td>
                                                                <td>{{ $part->name ?? 'N/A' }}</td>
                                                                <td class="text-center">{{ $part->shelf_number ?? 'N/A' }}
                                                                </td>
                                                                <td
                                                                    class="text-center fw-bold
                                    @if ($part->stock_main > 0) text-success
                                    @elseif ($part->stock_main == 0) text-muted
                                    @else text-danger @endif">
                                                                    {{ $part->stock_main }}
                                                                </td>
                                                            </tr>
                                                        @endif
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <!-- Model & Catalog right -->
                                <div class="col-md-6">
                                    <div class="model-catalog-section">
                                        <div class="mc_heading sec-h5">
                                            <h5>MODEL & CATALOG</h5>
                                        </div>
                                        <div id="modelCatalogRows">
                                            <div class="table-responsive tcp">
                                                <div style="max-height: 180px; overflow-y: auto;">
                                                    <table class="table table-bordered table-main">
                                                        <thead>
                                                            <tr>
                                                                <th class="sticky">No</th>
                                                                <th class="sticky">Model No</th>
                                                                <th class="sticky">Group No</th>
                                                                <th class="sticky">Group Name</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @if (isset($part))
                                                                @php
                                                                    // First try to get model data from CommonPart
                                                                  $commonPart = $commonParts->first();
                                                                    $modelGroupData = $commonPart
                                                                        ? $commonPart->model_id
                                                                        : $part->model_id;

                                                                    // decode only if it's JSON string
                                                                    $modelGroupData = is_string($modelGroupData)
                                                                        ? json_decode($modelGroupData, true)
                                                                        : $modelGroupData;
                                                                @endphp

                                                                @if (!empty($modelGroupData))
                                                                    @foreach ($modelGroupData as $modelId => $groupData)
                                                                        @php
                                                                            $groupNo =
                                                                                is_array($groupData) &&
                                                                                isset($groupData['group_no'])
                                                                                    ? $groupData['group_no']
                                                                                    : 'No Group No';
                                                                            $groupName =
                                                                                is_array($groupData) &&
                                                                                isset($groupData['group_name'])
                                                                                    ? $groupData['group_name']
                                                                                    : 'No Group Name';
                                                                        @endphp
                                                                        <tr>
                                                                            <td>{{ $loop->iteration }}</td>
                                                                            <td>{{ \App\Models\Models::find($modelId)?->name ?? 'Unknown Model' }}
                                                                            </td>
                                                                            <td>{{ $groupNo }}</td>
                                                                            <td class="text-primary">{{ $groupName }}
                                                                            </td>
                                                                        </tr>
                                                                    @endforeach
                                                                @else
                                                                    <tr>
                                                                        <td colspan="4" class="text-center">No Model
                                                                            Group Data Available</td>
                                                                    </tr>
                                                                @endif
                                                            @else
                                                                <tr>
                                                                    <td colspan="4" class="text-center">No Part
                                                                        Selected</td>
                                                                </tr>
                                                            @endif
                                                        </tbody>

                                                    </table>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                            </div>


                            <!-- second section -->
                            <div class="card-body table-responsive p-0 my-3">
                                <div class="row mx-auto">
                                    <!-- common parts left -->
                                    <div class="col-md-6">
                                        <div class="common-parts-section">
                                            <div class="c_heading sec-h5">
                                                <h5>Renuka Hydraulics KAIJ</h5>
                                            </div>

                                            <div class="table-responsive tcp">
                                                <div style="max-height: 180px;">
                                                    <table class="table table-bordered table-main">
                                                        <thead>
                                                            <tr>
                                                                <th class="sticky text-center">No.</th>
                                                                <th class="sticky text-center">Brand</th>
                                                                <th class="sticky text-center">Com. Part No</th>
                                                                <th class="sticky text-center">Com. Part Name</th>
                                                                <th class="sticky text-center">Shelf No.</th>
                                                                <th class="sticky text-center">Qty</th>
                                                            </tr>
                                                        </thead>

                                                        <tbody>
                                                            @php $row = 1; @endphp

                                                            @if (!empty($part) && !empty($commonParts) && count($commonParts) > 0)
                                                                @foreach ($commonParts as $commonPart)
                                                                   @php
    $partIds = is_array($commonPart->parts_id)
    ? $commonPart->parts_id
    : json_decode($commonPart->parts_id, true) ?? [];
                                                                        $searchedPart = $parts->firstWhere(
                                                                            'id',
                                                                            $part->id,
                                                                        );
                                                                        $otherParts = $parts
                                                                            ->whereIn('id', $partIds)
                                                                            ->where('id', '!=', $part->id);
                                                                    @endphp

                                                                    {{-- SEARCHED PART --}}
                                                                    @if ($searchedPart)
                                                                        <tr>
                                                                            <td class="text-center">{{ $row++ }}
                                                                            </td>
                                                                            <td>{{ $searchedPart->size ?? 'N/A' }}</td>
                                                                            <td class="text-primary">
                                                                                {{ $searchedPart->number ?? 'N/A' }}</td>
                                                                            <td>{{ $searchedPart->name ?? 'N/A' }}</td>
                                                                            <td class="text-center">
                                                                                {{ $searchedPart->shelf_number ?? 'N/A' }}
                                                                            </td>
                                                                            <td
                                                                                class="text-center fw-bold
    @if ($searchedPart->stock_store2 > 0) text-success
    @elseif ($searchedPart->stock_store2 == 0) text-muted
    @else text-danger @endif">
                                                                                {{ $searchedPart->stock_store2 }}
                                                                            </td>

                                                                        </tr>
                                                                    @endif

                                                                    {{-- RELATED COMMON PARTS --}}
                                                                    @foreach ($otherParts as $relatedPart)
                                                                        <tr>
                                                                            <td class="text-center">{{ $row++ }}
                                                                            </td>
                                                                            <td>{{ $relatedPart->size ?? 'N/A' }}</td>
                                                                            <td class="text-primary">
                                                                                {{ $relatedPart->number ?? 'N/A' }}</td>
                                                                            <td>{{ $relatedPart->name ?? 'N/A' }}</td>
                                                                            <td class="text-center">
                                                                                {{ $relatedPart->shelf_number ?? 'N/A' }}
                                                                            </td>
                                                                            <td
                                                                                class="text-center fw-bold
@if ($relatedPart->stock_store2 > 0) text-success
@elseif ($relatedPart->stock_store2 == 0) text-muted
@else text-danger @endif">
                                                                                {{ $relatedPart->stock_store2 }}
                                                                            </td>


                                                                        </tr>
                                                                    @endforeach
                                                                @endforeach
                                                            @elseif (!empty($part))
                                                                {{-- NO COMMON PARTS --}}
                                                                <tr>
                                                                    <td class="text-center">1</td>
                                                                    <td>{{ $part->size ?? 'N/A' }}</td>
                                                                    <td class="text-primary">{{ $part->number ?? 'N/A' }}
                                                                    </td>
                                                                    <td>{{ $part->name ?? 'N/A' }}</td>
                                                                    <td class="text-center">
                                                                        {{ $part->shelf_number ?? 'N/A' }}
                                                                    </td>
                                                                    <td
                                                                        class="text-center fw-bold
@if ($part->stock_store2 > 0) text-success
@elseif ($part->stock_store2 == 0) text-muted
@else text-danger @endif">
                                                                        {{ $part->stock_store2 }}
                                                                    </td>



                                                                </tr>
                                                            @endif
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="common-parts-section">
                                            <div class="c_heading sec-h5">
                                                <h5>Warehouse (Godown)</h5>
                                            </div>

                                            <div class="table-responsive tcp">
                                                <div style="max-height: 180px;">
                                                    <table class="table table-bordered table-main">
                                                        <thead>
                                                            <tr>
                                                                <th class="sticky text-center">No.</th>
                                                                <th class="sticky text-center">Brand</th>
                                                                <th class="sticky text-center">Com. Part No</th>
                                                                <th class="sticky text-center">Com. Part Name</th>
                                                                <th class="sticky text-center">Shelf No.</th>
                                                                <th class="sticky text-center">Qty</th>
                                                            </tr>
                                                        </thead>

                                                        <tbody>
                                                            @php $row = 1; @endphp

                                                            @if (!empty($part) && !empty($commonParts) && count($commonParts) > 0)
                                                                @foreach ($commonParts as $commonPart)
                                                                  @php
   $partIds = is_array($commonPart->parts_id)
    ? $commonPart->parts_id
    : json_decode($commonPart->parts_id, true) ?? [];
                                                                        $searchedPart = $parts->firstWhere(
                                                                            'id',
                                                                            $part->id,
                                                                        );
                                                                        $otherParts = $parts
                                                                            ->whereIn('id', $partIds)
                                                                            ->where('id', '!=', $part->id);
                                                                    @endphp

                                                                    {{-- SEARCHED PART --}}
                                                                    @if ($searchedPart)
                                                                        <tr>
                                                                            <td class="text-center">{{ $row++ }}
                                                                            </td>
                                                                            <td>{{ $searchedPart->size ?? 'N/A' }}</td>
                                                                            <td class="text-primary">
                                                                                {{ $searchedPart->number ?? 'N/A' }}</td>
                                                                            <td>{{ $searchedPart->name ?? 'N/A' }}</td>
                                                                            <td class="text-center">
                                                                                {{ $searchedPart->shelf_number ?? 'N/A' }}
                                                                            </td>
                                                                            <td
                                                                                class="text-center fw-bold
                                            @if ($searchedPart->stock_store3 > 0) text-success
                                            @elseif ($searchedPart->stock_store3 == 0) text-muted
                                            @else text-danger @endif">
                                                                                {{ $searchedPart->stock_store3 }}
                                                                            </td>
                                                                        </tr>
                                                                    @endif

                                                                    {{-- RELATED COMMON PARTS --}}
                                                                    @foreach ($otherParts as $relatedPart)
                                                                        <tr>
                                                                            <td class="text-center">{{ $row++ }}
                                                                            </td>
                                                                            <td>{{ $relatedPart->size ?? 'N/A' }}</td>
                                                                            <td class="text-primary">
                                                                                {{ $relatedPart->number ?? 'N/A' }}</td>
                                                                            <td>{{ $relatedPart->name ?? 'N/A' }}</td>
                                                                            <td class="text-center">
                                                                                {{ $relatedPart->shelf_number ?? 'N/A' }}
                                                                            </td>
                                                                            <td
                                                                                class="text-center fw-bold
                                            @if ($relatedPart->stock_store3 > 0) text-success
                                            @elseif ($relatedPart->stock_store3 == 0) text-muted
                                            @else text-danger @endif">
                                                                                {{ $relatedPart->stock_store3 }}
                                                                            </td>
                                                                        </tr>
                                                                    @endforeach
                                                                @endforeach
                                                            @elseif (!empty($part))
                                                                {{-- NO COMMON PARTS --}}
                                                                <tr>
                                                                    <td class="text-center">1</td>
                                                                    <td>{{ $part->size ?? 'N/A' }}</td>
                                                                    <td class="text-primary">{{ $part->number ?? 'N/A' }}
                                                                    </td>
                                                                    <td>{{ $part->name ?? 'N/A' }}</td>
                                                                    <td class="text-center">
                                                                        {{ $part->shelf_number ?? 'N/A' }}</td>
                                                                    <td
                                                                        class="text-center fw-bold
                                    @if ($part->stock_store3 > 0) text-success
                                    @elseif ($part->stock_store3 == 0) text-muted
                                    @else text-danger @endif">
                                                                        {{ $part->stock_store3 }}
                                                                    </td>
                                                                </tr>
                                                            @endif

                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>



                                </div>


                            </div>
                            <!-- /.card -->
        </section>
        <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->
    <footer class="main-footer">
        <strong>Copyright &copy;2025 Renuka Hydraulics All rights reserved.
    </footer>

    </div>
    <!-- ./wrapper -->

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
       $(document).ready(function() {

    let selectedIndex = -1;

    $('#part_name').on('input', function() {
        var query = $(this).val().trim();

        if (query.length >= 2) {
            $.ajax({
                url: '{{ route('autocompletePart') }}',
                method: 'GET',
                data: { query: query },

                success: function(data) {

                    var query = $('#part_name').val().trim().toLowerCase();
                    var suggestions = data.suggestions;
                    var suggestionsHtml = '';

                    if (suggestions.length > 0) {

                        suggestions.forEach(function(part) {

                            var partNumbers = part.number.split(',').map(num => num.trim());

                            var filteredPartNumbers = partNumbers.filter(num =>
                                num.toLowerCase().includes(query)
                            );

                            filteredPartNumbers.forEach(function(num) {

                                suggestionsHtml +=
                                '<tr class="suggestion-item" data-part-name="'+part.name+'" data-part-numbers="'+num+'">'+
                                '<td>'+num+'</td>'+
                                '</tr>';

                            });

                        });

                        if (suggestionsHtml !== '') {

                            $('#suggestions-table-body').html(suggestionsHtml);
                            $('#part_suggestions').show();
                            selectedIndex = -1;

                        } else {
                            $('#part_suggestions').hide();
                        }

                    } else {
                        $('#part_suggestions').hide();
                    }

                }

            });

        } else {
            $('#part_suggestions').hide();
        }

    });


    // KEYBOARD NAVIGATION
 $('#part_name').on('keydown', function(e) {

    if (!["ArrowDown","ArrowUp","Enter"].includes(e.key)) return;

    let items = $('#suggestions-table-body .suggestion-item');
    if (!items.length) return;

    if (e.key === "ArrowDown") {
        e.preventDefault();
        selectedIndex++;
        if (selectedIndex >= items.length) selectedIndex = 0;
    }

    if (e.key === "ArrowUp") {
        e.preventDefault();
        selectedIndex--;
        if (selectedIndex < 0) selectedIndex = items.length - 1;
    }

    items.removeClass('active');

    let activeItem = $(items[selectedIndex]).addClass('active');

    // reliable scroll
    activeItem[0].scrollIntoView({
        block: "nearest"
    });

    if (e.key === "Enter" && selectedIndex > -1) {
        e.preventDefault();

        let row = $(items[selectedIndex]);
        $('#part_name').val(row.data('part-numbers'));

        $('#part_suggestions').hide();
        $('#searchForm').submit();
    }

});

    // CLICK SELECT
    $(document).on('click', '.suggestion-item', function() {

        var partName = $(this).data('part-name');
        var partNumbers = $(this).data('part-numbers');

        $('#part_number').val(partName);
        $('#part_name').val(partNumbers);

        $('#part_suggestions').hide();

        $('#searchForm').submit();

    });


    // CLOSE IF CLICK OUTSIDE
    $(document).on('click', function(e) {
        if (!$(e.target).closest('#part_name').length) {
            $('#part_suggestions').hide();
        }
    });

});
    </script>

    <script>
        document.getElementById('redoButton').addEventListener('click', function() {

            const partVaryElements = document.querySelectorAll('.p-vary');
            partVaryElements.forEach(function(element) {
                element.innerHTML = '';
            });

            const tableRows = document.querySelectorAll('.table-common-parts tbody tr, .table-main tbody tr');
            tableRows.forEach(function(row) {
                const cells = row.querySelectorAll('td');
                cells.forEach(function(cell) {
                    cell.innerHTML = '';
                });
            });

            const partDetails = document.getElementById('partDetails');
            if (partDetails) {
                partDetails.style.display = 'none';
            }

            const searchForm = document.getElementById('searchForm');
            if (searchForm) {
                searchForm.reset();
            }

            const formFields = searchForm.querySelectorAll('input, select, textarea');
            formFields.forEach(function(field) {
                field.value = '';
            });

            const imagePreview = document.getElementById('imagePreview');
            if (imagePreview) {
                imagePreview.src = "{{ url('assets/imgs/no-image.jpg') }}";
            }
        });
    </script>

    <script>
        document.getElementById('quantity').addEventListener('input', function() {
            localStorage.setItem('quantity', this.value);
        });

        window.addEventListener('load', function() {
            let savedQuantity = localStorage.getItem('quantity');
            if (savedQuantity) {
                document.getElementById('quantity').value = savedQuantity;
            }
        });
    </script>
    
    <script>
 
    </script>
    

@endsection
