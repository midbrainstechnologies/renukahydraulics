@extends('admin.admin-common')

@section('title', 'Stock Transfer History')

@section('content')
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

                    <form method="GET" class="row g-2 mb-3">

    <div class="col-md-2">
        <label>From Date</label>
        <input type="date" name="from_date" class="form-control"
               value="{{ request('from_date') }}">
    </div>

    <div class="col-md-2">
        <label>To Date</label>
        <input type="date" name="to_date" class="form-control"
               value="{{ request('to_date') }}">
    </div>

    <div class="col-md-2">
        <label>Part No</label>
        <input type="text" name="part_no" class="form-control"
               placeholder="Part Number"
               value="{{ request('part_no') }}">
    </div>

    {{-- ADMIN ONLY --}}
    @if(auth()->user()->role === 'admin')
        <div class="col-md-2">
            <label>From Store</label>
            <select name="from_store_id" class="form-control">
                <option value="">All</option>
                @foreach($stores as $store)
                    <option value="{{ $store->id }}"
                        {{ request('from_store_id') == $store->id ? 'selected' : '' }}>
                        {{ $store->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <label>To Store</label>
            <select name="to_store_id" class="form-control">
                <option value="">All</option>
                @foreach($stores as $store)
                    <option value="{{ $store->id }}"
                        {{ request('to_store_id') == $store->id ? 'selected' : '' }}>
                        {{ $store->name }}
                    </option>
                @endforeach
            </select>
        </div>
    @endif

    <div class="col-md-2 d-flex align-items-end">
        <button class="btn btn-primary w-100">Filter</button>
    </div>

</form>


                    <table class="table table-bordered table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Transfer No</th>
                                <th>Date</th>
                                <th>From Store</th>
                                <th>To Store</th>
                                <th>Item</th>
                                <th>Qty</th>
                                <th>Remarks</th>
                                <!--<th>Actions</th>-->
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transfers as $t)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $t->transfer_no }}</td>
                                    <td>{{ $t->transfer_date }}</td>
                                    <td>{{ $t->fromStore->name ?? '-' }}</td>
                                    <td>{{ $t->toStore->name ?? '-' }}</td>
                                    <td>
                                        @foreach($t->items as $i)
                                            <div>
                                               {{ $i->part->number ?? '' }} - {{ $i->part->name ?? '' }}
                                            </div>
                                        @endforeach
                                    </td>
                                    <td>
                                        @foreach($t->items as $i)
                                        <div><strong>{{ $i->qty }}</strong></div>
                                        @endforeach
                                    </td>
                                    <td>{{ $t->narration }}</td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </section>
</div>
@endsection
