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
                        <a id="exportBtn" class="btn btn-success ">
                            <i class="fas fa-file-excel"></i> Export to Excel
                        </a>

                    </div>

                </div>
            </div>
        </section>

        <!--Product List -->
        <section class="content">
            <div class="container-fluid">
                <div class="card" style="min-height: 80vh">
                    <div class="card-body">

                        <!-- Search Inputs -->
                        <div class="row" style="justify-content: space-between">
                            <div class="col-sm-3 text-left mb-3">
                                <h6 style="text-decoration: underline; text-transform:uppercase; margin-top: 0.5rem;">Model
                                    Category List</h6>
                            </div>
                            <div class="input-group input-group mb-3 float-right" style="width: 250px;" bis_skin_checked="1">
                                <input type="text" id="tableSearch" class="form-control col-md-12"
                                    placeholder="Search by Part Number...">
                                <div class="input-group-append">
                                    <button type="button" class="btn btn-default">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div> 

                        </div>

                        <style>
                            /* Main filter container */
                            .brand-filter-box {
                                background: #ffffff;
                                /* white background */
                                border: 1px solid #dee2e6;
                                /* subtle border */
                                border-radius: 10px;
                                /* smooth rounded corners */
                                box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
                                /* light shadow for depth */
                                padding: 15px 20px;
                                max-height: 250px;
                                /* limit total height */
                                overflow-y: auto;
                                /* scroll if content too long */
                            }

                            /* Title */
                            .brand-filter-title {
                                font-size: 14px;
                                font-weight: 400;
                                color: #333;
                                margin-bottom: 10px;
                                border-bottom: 1px solid #eee;
                                padding-bottom: 5px;
                            }

                            /* Scrollbar styling (optional, looks clean) */
                            .brand-filter-box::-webkit-scrollbar {
                                width: 6px;
                            }

                            .brand-filter-box::-webkit-scrollbar-thumb {
                                background: #ccc;
                                border-radius: 3px;
                            }

                            .brand-filter-box::-webkit-scrollbar-thumb:hover {
                                background: #999;
                            }

                            /* List of items */
                            .brand-filter-list {
                                display: flex;
                                flex-wrap: wrap;
                                gap: 8px 20px;
                                /* vertical, horizontal spacing */
                            }

                            /* Each checkbox + label pair */
                            .brand-filter-item {
                                display: flex;
                                align-items: center;
                                gap: 2px;
                            }

                            /* Checkbox styling */
                            .brand-filter-checkbox {
                                width: 15px;
                                height: 15px;
                                accent-color: #007bff;
                                /* blue tick color */
                                cursor: pointer;
                            }

                            /* Label */
                            .brand-filter-label {
                                font-size: 12px;
                                color: #333;
                                font-weight: 400;
                                cursor: pointer;
                            }

                            /* Optional hover highlight */
                            .brand-filter-item:hover .brand-filter-label {
                                color: #007bff;
                            }
                        </style>

                        <div class="row">
                            {{-- <div class="col-md-3">
                                <label class="form-label fw-bold">Filter by Brand</label>
                                <div class="brand-filter-box mb-3">

                                    <div id="brandFilters" class="">
                                        @foreach ($brands as $brand)
                                            <div class="brand-filter-item">
                                                <input type="checkbox" class="brand-filter-checkbox brandCheckbox"
                                                    value="{{ $brand }}" id="brand_{{ Str::slug($brand) }}">
                                                <label for="brand_{{ Str::slug($brand) }}" class="brand-filter-label">
                                                    {{ $brand }}
                                                </label>
                                            </div>
                                        @endforeach

                                    </div>
                                </div>
                            </div> --}}

                            <div class="col-md-12">
                                <div class="table-responsive rounded" style="max-height: 700px">

                                    @isset($parts)
                                        {{-- model category comes from partials/parts_table_body.php --}}
                                        <table class="table table-bordered table-striped">
                                            <thead class="table-dark" style="position: sticky; top:0px;">
                                                <tr>
                                                    <th>No.</th>
                                                    <th>Brand</th>
                                                    <th>Com. Part Number</th>
                                                    <th>Com. Part Name</th>
                                                    <th>Model Category</th>
                                                    <th>Image</th>
                                                </tr>
                                            </thead>
                                            <tbody class="ps-tbody" id="partsTable">

                                                @php
                                                    $srr = 1;

                                                @endphp
                                                @foreach ($parts as $index => $part)
                                                    <tr>
                                                        <td>
                                                            <div style="padding: 10px 5px;">

                                                                <span>{{ $index + 1 }}</span><br>
                                                            </div>
                                                        </td>

                                                        <td>
                                                            <div style="padding: 10px 5px;">
                                                                <span>{{ $part->size }}</span><br>
                                                            </div>
                                                        </td>

                                                        <td>
                                                            <div style="padding: 10px 5px;">
                                                                <span>{{ $part->number }}</span><br>
                                                            </div>
                                                        </td>

                                                        <td>
                                                            <div style="padding: 10px 5px;">
                                                                <span>{{ $part->name }}</span><br>
                                                            </div>
                                                        </td>

                                                        <td>

                                                          {{-- Check partials table --}}

                                                @endforeach
                                            </tbody>
                                        </table>
                                    @endisset

                                </div>
                            </div>

                        </div>

                        <!-- Modal -->
                        <style>
                            .img-mc {
                                max-height: 200px;
                                max-width: 200px;
                            }

                            .image-modal {
                                display: none;
                                position: fixed;
                                z-index: 9999;
                                inset: 0;
                                background: rgba(70, 70, 70, 0.8);
                                justify-content: center;
                                align-items: center;
                                width: auto;
                            }

                            .modal-content {
                                position: relative;
                                background: transparent;
                                border-radius: 10px;
                                display: inline-block;
                                overflow: hidden;
                                height: auto;
                                width: auto
                            }

                            .close {
                                position: absolute;
                                top: 10px;
                                right: 20px;
                                color: white;
                                font-size: 35px;
                                cursor: pointer;
                                z-index: 10;
                            }

                            .zoom-container {
                                position: relative;
                                overflow: hidden;
                                display: inline-block;
                            }

                            .zoom-container img {
                                display: block;
                                max-width: 100%;
                                height: 70vh;
                                transition: transform 0.2s ease;
                                cursor: zoom-in;
                            }
                        </style>

                        <div id="imageModal" class="image-modal">
                            <span class="close" onclick="closeImageModal()">&times;</span>
                            <div class="modal-content">
                                <div class="zoom-container">
                                    <img id="zoomedImage" src="" alt="Zoomable Image">
                                </div>
                            </div>
                        </div>

                        <script>
                            function openImageModal(imgSrc) {
                                const modal = document.getElementById('imageModal');
                                const zoomedImage = document.getElementById('zoomedImage');

                                modal.style.display = 'flex';
                                zoomedImage.src = imgSrc;

                                // Reset zoom
                                zoomedImage.style.transform = 'scale(1)';
                            }

                            function closeImageModal() {
                                document.getElementById('imageModal').style.display = 'none';
                            }

                            // Hover zoom inside modal
                            const zoomContainer = document.querySelector('.zoom-container');
                            const zoomedImage = document.getElementById('zoomedImage');

                            if (zoomContainer) {
                                zoomContainer.addEventListener('mousemove', (e) => {
                                    const rect = zoomContainer.getBoundingClientRect();
                                    const x = ((e.clientX - rect.left) / rect.width) * 100;
                                    const y = ((e.clientY - rect.top) / rect.height) * 100;
                                    zoomedImage.style.transformOrigin = `${x}% ${y}%`;
                                    zoomedImage.style.transform = 'scale(2)'; // zoom factor
                                });

                                zoomContainer.addEventListener('mouseleave', () => {
                                    zoomedImage.style.transform = 'scale(1)';
                                });
                            }
                        </script>





                        <script>
                        let selectedBrands = [];

                            document.addEventListener('DOMContentLoaded', function() {
    const checkboxes = document.querySelectorAll('.brandCheckbox');
    const tableBody = document.getElementById('partsTable');

    // 🔹 Global variable to remember selected brands
    window.selectedBrands = [];

    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            
            // 🔹 Update global selected brands
            window.selectedBrands = Array.from(checkboxes)
                .filter(cb => cb.checked)
                .map(cb => cb.value);

            // If no brand selected, clear table
            if (window.selectedBrands.length === 0) {
                tableBody.innerHTML = '';
                return;
            }

            fetch(`{{ route('parts.filter') }}?brands[]=` + 
                    window.selectedBrands.join('&brands[]='), {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    tableBody.innerHTML = data.html;
                })
                .catch(err => console.error(err));
        });
    });
});

                        </script>
                        
                        <script>
                            document.getElementById('exportBtn').addEventListener('click', function() {

    if (!window.selectedBrands || window.selectedBrands.length === 0) {
        alert("Please select at least one brand before exporting!");
        return;
    }

    // Build export URL with exact same filters
    let url = "{{ route('export.model.category') }}" + 
              "?brands[]=" + window.selectedBrands.join("&brands[]=");

    window.location.href = url;
});

                        </script>
                        
                        <script>
document.getElementById("tableSearch").addEventListener("keyup", function () {
    let value = this.value.toLowerCase();
    let rows = document.querySelectorAll("#partsTable tr");

    rows.forEach(row => {
        let text = row.textContent.toLowerCase();
        row.style.display = text.includes(value) ? "" : "none";
    });
});
</script>


                    </div>
                </div>
            </div>
        </section>

    @endsection
