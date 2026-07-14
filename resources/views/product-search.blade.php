@extends('admin.admin-common')
@section('content')
    <style>
        label {
            line-height: 1.5em !important;
        }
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
                        <a href="dashboard" class="btn btn-danger">
                            <i class="nav-icon fas fa-tachometer-alt "></i> Go to Dashboard
                        </a>
                        <a href="{{ route('export-common-parts') }}" class="btn btn-success">
                            <i class="fas fa-file-excel"></i> Product Search Export
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!--Product List -->
        <section class="content">
            <div class="container-fluid">
                <div class="card">
                    <div class="card-body">
                        <!-- Search Inputs -->
                        <div class="row" style="justify-content: space-between">
                            <input type="text" id="partSearchInput" class="form-control mb-3 col-md-3"
                                placeholder="Search by Part Number...">

                            <input type="text" id="modelGroupSearchInput" class="form-control mb-3 col-md-3"
                                placeholder="Search by Model or Group...">
                        </div>

                        <div class="table-responsive rounded" style="max-height: 700px">
                            @isset($commonParts)
                                <table class="table table-bordered table-striped">
                                    <thead class="table-dark" style="position: sticky; top:0px;">
                                        <tr>
                                            <th>No.</th>
                                            <th>Brand</th>
                                            <th>Com. Part Number</th>
                                            <th>Com. Part Name</th>
                                            <th>Image</th>
                                            <th>No.</th>
                                            <th>Model Number</th>
                                            <th>Group Name</th>
                                        </tr>
                                    </thead>
                                    <tbody class="ps-tbody" id="partsTable">
                                        @foreach ($commonParts as $commonPart)
                                            <tr>
                                                <td>
                                                    <div style="padding: 10px 5px;">
                                                        @php
                                                            $selectedParts = is_array($commonPart->parts_id)
                                                                ? $commonPart->parts_id
                                                                : json_decode($commonPart->parts_id, true) ?? [];

                                                            $partsBrands = \App\Models\Part::whereIn(
                                                                'id',
                                                                $selectedParts,
                                                            )
                                                                ->pluck('size')
                                                                ->toArray();
                                                        @endphp

                                                        @foreach ($partsBrands as $index => $partBrand)
                                                            <span>{{ $index + 1 }}</span><br>
                                                        @endforeach
                                                    </div>
                                                </td>

                                                <td>
                                                    <div style="padding: 10px 5px;">
                                                        @php
                                                            $selectedParts = is_array($commonPart->parts_id)
                                                                ? $commonPart->parts_id
                                                                : json_decode($commonPart->parts_id, true) ?? [];

                                                            $partsBrands = \App\Models\Part::whereIn(
                                                                'id',
                                                                $selectedParts,
                                                            )
                                                                ->pluck('size')
                                                                ->toArray();
                                                        @endphp
                                                        @foreach ($partsBrands as $partBrand)
                                                            <span>{{ $partBrand }}</span><br>
                                                        @endforeach
                                                    </div>
                                                </td>

                                                <td>
                                                    <div style="padding: 10px 5px;">
                                                        @php
                                                            $partsNumbers = \App\Models\Part::whereIn(
                                                                'id',
                                                                $selectedParts,
                                                            )
                                                                ->pluck('number')
                                                                ->toArray();
                                                        @endphp
                                                        @foreach ($partsNumbers as $partNumber)
                                                            <span class="part-number">{{ $partNumber }}</span><br>
                                                        @endforeach
                                                    </div>
                                                </td>

                                                <td>
                                                    <div style="padding: 10px 5px;">
                                                        @php
                                                            $partsNames = \App\Models\Part::whereIn(
                                                                'id',
                                                                $selectedParts,
                                                            )
                                                                ->pluck('name')
                                                                ->toArray();
                                                        @endphp
                                                        @foreach ($partsNames as $partName)
                                                            <span class="part-name">{{ $partName }}</span><br>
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
                                                        <button id="rotateLeftBtn" class="btn btn-secondary btn-sm">⟲ Rotate
                                                            Left</button>
                                                        <button id="rotateRightBtn" class="btn btn-secondary btn-sm">⟳ Rotate
                                                            Right</button>
                                                    </div>
                                                </div>


                                                @php
                                                    $modelGroupData = is_string($commonPart->model_id)
                                                        ? json_decode($commonPart->model_id, true)
                                                        : $commonPart->model_id ?? [];
                                                @endphp

                                                <td class="model-index">
                                                    <ul
                                                        style="padding-left: 5px; padding-right: 5px; list-style: none; margin: 0; padding-top: 10px; padding-bottom: 10px;">
                                                        @if (!empty($modelGroupData))
                                                            @foreach ($modelGroupData as $modelId => $groupData)
                                                                <li style="padding-left: 0px;">{{ $loop->iteration }}</li>
                                                            @endforeach
                                                        @else
                                                            <li style="padding-left: 0px;">-</li>
                                                        @endif
                                                    </ul>
                                                </td>


                                                <td>
                                                    <ul style="padding-left: 0px; !important; padding: 10px 5px;">
                                                        @if (!empty($modelGroupData))
                                                            @foreach ($modelGroupData as $modelId => $groupData)
                                                                <li class="model" style="padding-left: 0px;">
                                                                    {{ \App\Models\Models::find($modelId)?->name ?? 'Unknown Model' }}
                                                                </li>
                                                            @endforeach
                                                        @else
                                                            <li style="padding-left: 0px;">No models available</li>
                                                        @endif
                                                    </ul>
                                                </td>

                                                <td>
                                                    <ul style="padding-left: 0px; padding: 10px 5px;">
                                                        @if (!empty($modelGroupData))
                                                            @foreach ($modelGroupData as $groupData)
                                                                <li class="group" style="padding-left: 0px;">
                                                                    {{ $groupData['group_name'] ?? 'No Group Name' }}</li>
                                                            @endforeach
                                                        @else
                                                            <li style="padding-left: 0px;">No groups available</li>
                                                        @endif
                                                    </ul>
                                                </td>

                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @endisset
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <script>
            document.addEventListener("DOMContentLoaded", function() {
                let partSearchInput = document.getElementById("partSearchInput");
                let modelGroupSearchInput = document.getElementById("modelGroupSearchInput");

                function filterTable() {
                    let partSearchText = partSearchInput.value.toLowerCase().trim();
                    let modelGroupText = modelGroupSearchInput.value.toLowerCase().trim();
                    let rows = document.querySelectorAll("#partsTable tr");

                    rows.forEach(row => {
                        let partNumbers = Array.from(row.querySelectorAll(".part-number")).map(e => e.innerText
                            .toLowerCase()).join(" ");
                        let modelNumbers = Array.from(row.querySelectorAll(".model")).map(e => e.innerText
                            .toLowerCase()).join(" ");
                        let groupNames = Array.from(row.querySelectorAll(".group")).map(e => e.innerText
                            .toLowerCase()).join(" ");
                        let combinedModelGroupText = modelNumbers + " " + groupNames;

                        let matchesPartSearch = partNumbers.includes(partSearchText);
                        let matchesModelGroupSearch = combinedModelGroupText.includes(modelGroupText) ||
                            modelGroupText.split(" ").every(term => combinedModelGroupText.includes(term));

                        row.style.display = (matchesPartSearch && matchesModelGroupSearch) ? "" : "none";
                    });
                }

                partSearchInput.addEventListener("input", filterTable);
                modelGroupSearchInput.addEventListener("input", filterTable);
            });
        </script>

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





    @endsection
