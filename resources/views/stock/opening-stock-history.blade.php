@extends('admin.admin-common')

@section('content')
<style>
    .wrapper{
        z-index: 99999;
    }
</style>
    <div class="content-wrapper">

        <div class="container-fluid">

            <div class="card">

                <div class="card-header">
                    <h4>Opening Stock History</h4>
                </div>

                <div class="card-body">
                    <div class="table-responsive rounded" style="max-height: 700px">

                    <table class="table table-bordered table-striped">

                        <thead class="table-dark" style="position: sticky; top: 0px;">
                            <tr>
                                <th>Date</th>
                                <th>Store</th>
                                <th>Part No</th>
                                <th>Part Name</th>
                                <th>Qty</th>
                                <th>Closing Stock</th>
                                <th width="150">Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($history as $row)
                                <tr>

                                    <td>
                                        {{ $row->created_at->format('d-m-Y H:i') }}
                                    </td>

                                    <td>
                                        {{ $row->store->name ?? '' }}
                                    </td>

                                    <td>
                                        {{ $row->part->number ?? '' }}
                                    </td>

                                    <td>
                                        {{ $row->part->name ?? '' }}
                                    </td>

                                    <td>
                                        {{ $row->qty_in > 0 ? '+' . $row->qty_in : '-' . $row->qty_out }}
                                    </td>

                                    <td>
                                        {{ $row->closing_stock }}
                                    </td>

                                    <td style="display: flex; gap: 3px;">

                                        <button class="edit-btn btn btn-primary btn-sm" data-id="{{ $row->id }}"
                                            data-qty="{{ $row->qty_in > 0 ? $row->qty_in : -$row->qty_out }}" style=" margin: 5px;">
                                            <i class="fa fa-pen"></i>
                                        </button>

                                        <form action="{{ route('opening.stock.delete', $row->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Delete this record?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-danger btn-sm" style="margin: 5px;">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>

                                    </td>

                                </tr>
                            @endforeach

                        </tbody>

                    </table>

                    </div>

                    <div class="modal fade" id="editModal">

                        <div class="modal-dialog">

                            <div class="modal-content" >

                                <form id="editForm" method="POST">

                                    @csrf

                                    <div class="modal-header">
                                        <h5>Edit Opening Stock</h5>
                                    </div>

                                    <div class="modal-body">

                                        <input type="number" step="0.01" name="qty" id="edit_qty"
                                            class="form-control" required>

                                    </div>

                                    <div class="modal-footer">

                                        <button type="submit" class="btn btn-success">
                                            Update
                                        </button>

                                    </div>

                                </form>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <script>
        $(document).on(
            'click',
            '.edit-btn',
            function() {

                let id =
                    $(this).data('id');

                let qty =
                    $(this).data('qty');

                $('#edit_qty').val(qty);

                $('#editForm').attr(
                    'action',
                    '/opening-stock/update/' + id
                );

                $('#editModal').modal('show');

            });
    </script>
@endsection
