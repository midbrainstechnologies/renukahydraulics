@extends('admin.admin-common')

@section('title', 'Stock Transfer History')

@section('content')
<style>
    .suggestions-list{
    /* position:absolute; */
    z-index:9999;
    width:100%;
    background:#fff;
    border:1px solid #ddd;
    max-height:250px;
    overflow-y:auto;
}

.part-item{
    padding:8px;
    cursor:pointer;
}

.part-item:hover{
    background:#f5f5f5;
}
</style>

    <form method="POST" action="{{ route('opening.stock.store') }}">
        @csrf
        <div class="content-wrapper">
            <section class="content-header">
                <div class="container-fluid">
                    <h4>Inter Store Stock Transfer History</h4>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">

                                @if (auth()->user()->user_role == 'admin')
                                    <div class="col-md-3">
                                        <label>Store</label>
                                        <select name="store_id" class="form-control" required>
                                            @foreach ($stores as $store)
                                                <option value="{{ $store->id }}">
                                                    {{ $store->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                @endif

                                <div class="col-md-4">
                                    <label>Part</label>
                                    <input type="hidden" name="part_id" id="part_id">

                                    <input type="text" id="part_search" class="form-control"
                                        placeholder="Type part number or name" autocomplete="off">

                                    <div id="partSuggestions" class="suggestions-list" style="display:none;">
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <label>Qty</label>
                                    <input type="number" step="0.01" name="qty" class="form-control" required>
                                </div>

                                <div class="col-md-2">
                                    <label>&nbsp;</label>
                                    <button class="btn btn-success d-block">
                                        Save
                                    </button>
                                </div>

                            </div>
    </form>

    </div>
    </div>
    </div>
    </div>

    <script>
        $("#part_search").on("keyup", function() {

            let q = $(this).val();

            if (q.length < 1) {
                $("#partSuggestions").hide();
                return;
            }

            $.get(
                "/opening-stock/part-suggestions", {
                    q: q
                },
                function(parts) {

                    let html = '';

                    parts.forEach(function(part) {

                        html += `
                <div class="part-item"
                     data-id="${part.id}"
                     data-name="${part.number} - ${part.name}">
                     ${part.number} - ${part.name}
                </div>`;
                    });

                    $("#partSuggestions")
                        .html(html)
                        .show();
                }
            );

        });

        $(document).on(
            'click',
            '.part-item',
            function() {

                $("#part_id").val(
                    $(this).data('id')
                );

                $("#part_search").val(
                    $(this).data('name')
                );

                $("#partSuggestions").hide();

            });
    </script>
@endsection
