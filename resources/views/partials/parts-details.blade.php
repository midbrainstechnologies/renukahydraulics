<table class="table table-striped table-hover text-nowrap table-parts-list my-4">
    <thead style="position: sticky; top:0px;">
        <tr>
            <th>Sl No.</th>
            <th>Description</th>
            <th>Part No.</th>
            <th>Quantity</th>
            <th>Rate</th>
            <th>Per</th>
            <th>HSN Code</th>
            <th>GST</th>
            <th>Amount</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($parts as $index => $part)
            <tr>
                <td>{{ $parts->total() - ($parts->firstItem() + $index) + 1 }}</td>
                <td>{{ $part->name }}</td>
                <td>{{ $part->number }}</td>
                <td>
                    @if ($part->stock)
                        {{ number_format((float) $part->stock,2) }}
                        @switch($part->type)
                            @case(1) pcs @break
                            @case(2) mtr @break
                            @case(3) ltr @break
                        @endswitch
                    @else - @endif
                </td>
                <td>{{ number_format((float) $part->selling_price,2) }}</td>
                <td>
                    @switch($part->type)
                        @case(1) pcs @break
                        @case(2) mtr @break
                        @case(3) ltr @break
                    @endswitch
                </td>
                <td>{{ $part->hs_code }}</td>
                <td>{{ $part->gst }}</td>
                <td>
                    @if ($part->stock && $part->selling_price)
                        {{ number_format($part->stock * $part->selling_price, 2) }}
                    @else - @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="9" class="text-center">No parts found.</td></tr>
        @endforelse
    </tbody>
</table>

<div class="mt-3 d-flex justify-content-center">
    {{ $parts->links() }}
</div>
