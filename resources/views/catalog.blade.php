@extends('admin.admin-common')
@section('content')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-md-10">
                        <h2 style="color: rgb(255, 64, 0); font-weight:600" class="mx-5 text-center">CATALOG</h2>
                    </div>
                    <div class="col-md-2" style="display: flex; align-items:center; text-align:end;">
                        <ul class="navbar-nav ml-auto">

                            <li class="nav-item dropdown">
                                <a class="nav-link" data-toggle="dropdown" href="#"
                                    style="color:white;background: #333;
                                        border-radius: 50%;
                                        padding: 9px 14px !important">
                                    <i class="fa fa-user"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right p-3">
                                    <h4 class="h4 mb-0"><strong>{{ Auth::user()->name }}</strong></h4>
                                    <div class="mb-3">{{ Auth::user()->email }}</div>
                                    <div class="dropdown-divider"></div>
                                    <a href="profile" class="dropdown-item protected-link" data-href="profile">
                                        <i class="fas fa-user-cog mr-2"></i> Edit Profile
                                    </a>
                                    <div class="dropdown-divider"></div>

                                    <a href="logout" class="dropdown-item text-danger">
                                        <i class="fas fa-sign-out-alt mr-2"></i> Logout
                                    </a>
                                </div>
                            </li>
                        </ul>
                    </div>

                </div>
            </div>
            <!-- /.container-fluid -->
        </section>
        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <!-- Search Catalog Group -->
                    <div class="col-12 mb-3">
                        <form method="GET" action="{{ route('catalog.index') }}">

                            <div class="col-12 mb-3">
                                <input type="text" id="catalogSearch" name="catalog" class="form-control"
                                    placeholder="Search Catalog Group..." autocomplete="off"
                                    value="{{ request('catalog') }}">

                                <div id="catalogSuggestions" class="list-group mt-1"
                                    style="position:absolute; z-index:1000; width: 95%; display:none;">
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary mt-2">Search</button>
                        </form>

                        <script>
                            $(document).ready(function() {
                                $('#catalogSearch').on('keyup', function() {
                                    let query = $(this).val();

                                    if (query.length < 1) {
                                        $('#catalogSuggestions').hide().html('');
                                        return;
                                    }

                                    $.ajax({
                                        url: "{{ route('catalog.suggestions') }}",
                                        type: "GET",
                                        data: {
                                            q: query
                                        },
                                        success: function(data) {
                                            let html = "";

                                            if (data.length > 0) {
                                                data.forEach(item => {
                                                   html += `<a href="#" class="list-group-item list-group-item-action catalog-item" data-name="${item.name}">
    <strong>${item.number}</strong> — ${item.name}
 </a>`;
                                                });
                                            } else {
                                                html = `<div class="list-group-item">No results found</div>`;
                                            }

                                            $('#catalogSuggestions').html(html).show();
                                        }
                                    });
                                });

                                // When user clicks a suggestion
                               $(document).on('click', '.catalog-item', function() {
    $('#catalogSearch').val($(this).data('name'));
    $('#catalogSuggestions').hide();
});
                            });
                        </script>

                    </div>

                    @php
                        $searchQuery = request('catalog');
                        $showDefaultImage = empty($searchQuery) || !isset($catalogGroup);
                    @endphp

                    <!-- Catalog Image Section -->
                    <div class="col-lg-6 col-6">
                        <style>
                            .zoom-wrapper {
                                width: 100%;
                                max-width: auto;
                                height: 350px;
                                overflow: hidden;
                                position: relative;
                                border-radius: 8px;
                                cursor: zoom-in;
                                border: 1px solid #ddd;
                            }

                            .zoom-image {
                                width: 100%;
                                height: 100%;
                                object-fit: cover;
                                transition: transform 0.2s ease, transform-origin 0.2s ease;
                            }
                        </style>
                        <div class="small-box card">
                            @if (isset($message))
                                <div class="col-12">
                                    <p>{{ $message }}</p>
                                </div>
                            @endif

                            @if (!$showDefaultImage && !empty($imagePath))
                                <!-- IMAGE WITH HOVER ZOOM -->
                                <div class="zoom-wrapper">
                                    <img src="{{ url($imagePath) }}" id="catalogImage" class="zoom-image">
                                </div>
                            @else
                                <img src="{{ asset('assets/imgs/no-image.jpg') }}" style="max-width: 40%"
                                    alt="Default Catalog Image">
                            @endif
                        </div>
                        <script>
                            document.addEventListener("DOMContentLoaded", function() {
                                const img = document.getElementById("catalogImage");
                                const wrapper = document.querySelector(".zoom-wrapper");
                                const zoomFactor = 2; // how much to zoom

                                wrapper.addEventListener("mousemove", function(e) {
                                    const rect = wrapper.getBoundingClientRect();
                                    const x = ((e.clientX - rect.left) / rect.width) * 100;
                                    const y = ((e.clientY - rect.top) / rect.height) * 100;

                                    img.style.transformOrigin = `${x}% ${y}%`;
                                    img.style.transform = `scale(${zoomFactor})`;
                                });

                                wrapper.addEventListener("mouseleave", function() {
                                    img.style.transform = "scale(1)";
                                });
                            });
                        </script>


                    </div>

                    <!-- Parts Table -->
                    <div class="col-lg-6 col-6">
                        <div class="small-box card">
                            <div class="table-responsive tcp" bis_skin_checked="1">
                                <table class="table table-bordered catalog-table table-striped">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Part Number</th>
                                            <th>Description</th>
                                            <th>Quantity</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (!empty($searchQuery) && isset($catalogGroup) && $catalogGroup->parts->isNotEmpty())
                                            @foreach ($catalogGroup->parts as $key => $part)
                                                <tr>
                                                    <td>{{ $key + 1 }}</td>
                                                    <td>{{ $part->number }}</td>
                                                    <td>{{ $part->name }}</td>
                                                    <td>{{ $part->pivot->quantity ?? 'N/A' }}</td>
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
        </section>





        <!-- /.content -->
    </div>

    <script>
        document.querySelector('form').addEventListener('submit', function () {
    let input = document.querySelector('[name="catalog"]');
    input.value = input.value.trim();
});
    </script>

@endsection
