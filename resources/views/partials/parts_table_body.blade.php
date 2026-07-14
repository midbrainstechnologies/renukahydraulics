@foreach ($parts as $index => $part)
    <tr>
        <td>{{ ($parts->currentPage() - 1) * $parts->perPage() + $loop->iteration }}</td>
        <td>{{ $part->size }}</td>
        <td>{{ $part->number }}</td>
        <td>{{ $part->name }}</td>
        <td>


            @php
                $modelNames = '';
                if (isset($part) && !empty($part->model_catagory)) {
                    $ids = array_filter(explode(',', $part->model_catagory));
                    if (!empty($ids)) {
                        $modelNames = \App\Models\Models::whereIn('id', $ids)->pluck('name')->implode(', ');
                    }
                }
            @endphp

            <div style="padding: 10px 5px;">
                <span>{{ $modelNames ?: '—' }}</span>
            </div>

        </td>

        <td>
            @if ($part->images->isNotEmpty())
                @php $imagePath = asset($part->images->first()->image_path); @endphp

                <img src="{{ $imagePath }}" alt="Part Image" class="thumb-img img-mc"
                    onclick="openImageModal('{{ $imagePath }}')">
            @else
                <span style="color:#999;">No Image</span>
            @endif
        </td>

    </tr>
@endforeach
