@foreach ($parts as $part)
    <tr>
        <td>{{ $part->size }}</td>
        <td>{{ $part->number }}</td>
        <td>{{ $part->name }}</td>
        <td>{{ $part->base_price }}</td>
        <td>{{ $part->cost_price }}</td>
        <td>{{ $part->selling_price }}</td>
        <td>{{ $part->hs_code }}</td>
        <td>{{ $part->gst_details }}</td>
        <td>{{ $part->shelf_number }}</td>
        <td>{{ $part->availability }}</td>
        <td>{{ $part->supplied }}</td>
        <td>{{ $part->remarks }}</td>
    </tr>
@endforeach
