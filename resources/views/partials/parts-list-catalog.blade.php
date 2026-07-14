@php
    $selectedParts = isset($catalogGroup) ? $catalogGroup->parts->pluck('id')->toArray() : [];
    $partQuantities = isset($catalogGroup) ? $catalogGroup->parts->pluck('pivot.quantity', 'id')->toArray() : [];
@endphp
@foreach ($parts as $part)
    <li class="list-group-item d-flex align-items-center position-relative" style="justify-content: space-between">
        <input type="checkbox" style="height:calc(0.85rem + 2px); width: 10%; position: relative" name="selected_parts[{{ $part->id }}][id]"
            value="{{ $part->id }}" id="part-{{ $part->id }}"
            class="form-check-input me-2 part-checkbox"
            {{ in_array($part->id, $selectedParts) ? 'checked' : '' }}>
        
        <label for="part-{{ $part->id }}" class="me-3 mb-0" style="width: 50%;">{{ $part->number }}</label>
        
        <input type="number" name="selected_parts[{{ $part->id }}][quantity]"
            class="form-control form-control-sm part-quantity"
            placeholder="Qty" min="1" value="{{ $partQuantities[$part->id] ?? 1 }}"
            style="width: 30%;" {{ in_array($part->id, $selectedParts) ? '' : 'disabled' }}>
    </li>
@endforeach

