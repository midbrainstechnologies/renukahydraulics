<!-- resources/views/partials/part-list-item.blade.php -->
<li class="list-group-item" style="position: relative; display: flex;">
    <input type="checkbox" style="height:calc(0.85rem + 2px); width: 10%; position: relative" name="selected_parts[]" value="{{ $part->id }}" id="part-{{ $part->id }}" class="form-check-input me-2" {{ in_array($part->id, old('selected_parts', [])) ? 'checked' : '' }}>
    <label for="part-{{ $part->id }}" style="margin-bottom: 0px;">{{ $part->number }} - {{ $part->name }}</label>
</li>
