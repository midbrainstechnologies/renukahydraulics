<tbody id="partTable">
                                @foreach ($parts as $index => $part)
                                    <tr>
                                        <td>{{ ($parts->currentPage() - 1) * $parts->perPage() + $loop->iteration }}</td>
                                        <td class="measurment-show">
                                            <ul>
                                                @foreach (explode(',', $part->size) as $size)
                                                    <li>{{ trim($size) }}</li>
                                                @endforeach
                                            </ul>
                                        </td>
                                        <td class="measurment-show">
                                            <ul>
                                                @foreach (explode(',', $part->number) as $number)
                                                    <li>{{ trim($number) }}</li>
                                                @endforeach
                                            </ul>
                                        </td>
                                        <td>{{ $part->name }}</td>
                                        <td>{{ $part->hs_code }}</td>
                                        <td class="measurment-show">
                                            <ul>
                                                @foreach (explode(',', $part->measurments) as $measurment)
                                                    <li>{{ trim($measurment) }}</li>
                                                @endforeach
                                            </ul>
                                        </td>
        
                                        {{-- Model Names --}}
                                        <td class="model-group-show">
                                            <ul>
                                                @php
                                                    $modelGroupData = json_decode($part->model_id, true);
                                                @endphp
        
                                                @if (!empty($modelGroupData))
                                                    @foreach ($modelGroupData as $modelId => $groupName)
                                                        <li>{{ App\Models\Models::find($modelId)?->name ?? 'Unknown Model' }}</li>
                                                    @endforeach
                                                @else
                                                    <li>No models available</li>
                                                @endif
                                            </ul>
                                        </td>
        
                                        {{-- Group Names --}}
                                        <td class="model-group-show">
                                            <ul>
                                                @if (!empty($modelGroupData))
                                                    @foreach ($modelGroupData as $modelId => $groupData)
                                                        <li>
                                                            {{-- {{ $groupData['group_no'] ?? 'No Group No' }} -  --}}
                                                            {{ $groupData['group_name'] ?? 'No Group Name' }}
                                                        </li>
                                                    @endforeach
                                                @else
                                                    <li>No groups available</li>
                                                @endif
                                            </ul>
                                            
                                        </td>
        
                                        {{-- Images --}}
                                        <td class="measurment-show">
                                            <ul>
                                                @foreach ($part->images as $image)
                                                    <li>
                                                        <img src="{{ url($image->image_path) }}" alt="Part Image"
                                                            style="width: 50px; height: 50px; object-fit: cover;">
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </td>
        
                                        {{-- Actions --}}
                                        <td>
                                            <a href="{{ route('parts.edit', $part->id) }}" class="text-blue-500">
                                                <svg class="w-4 h-4 mr-1" xmlns="http://www.w3.org/2000/svg"
                                                    viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                    <path
                                                        d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z">
                                                    </path>
                                                </svg>
                                            </a>
        
                                            <form action="{{ route('parts.destroy', $part->id) }}" method="POST"
                                                style="display:inline;"
                                                onsubmit="return confirm('Are you sure you want to delete this part?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    style="background: none; border: none; padding: 0; cursor: pointer;">
                                                    <svg class="text-danger w-4 h-4 mr-1"
                                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                                        fill="currentColor" aria-hidden="true">
                                                        <path fill-rule="evenodd"
                                                            d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                                                            clip-rule="evenodd"></path>
                                                    </svg>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>