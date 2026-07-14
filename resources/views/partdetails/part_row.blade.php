<tr>
    <td>{{ $index + 1 }}</td>
    <td>{{ $part->name }}</td>
    <td>{{ $part->number }}</td>
    <td>
        @if (!empty($part->stock))
            {{ number_format((float) $part->stock, 2, '.', '') }}
            @switch($part->type)
                @case(1) pcs @break
                @case(2) mtr @break
                @case(3) ltr @break
            @endswitch
        @else
            -
        @endif
    </td>
    <td>{{ number_format((float) $part->selling_price, 2, '.', '') }}</td>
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
        @if (!empty($part->stock) && !empty($part->selling_price))
            {{ number_format((float) $part->stock * (float) $part->selling_price, 2, '.', '') }}
        @else
            -
        @endif
    </td>
</tr>
