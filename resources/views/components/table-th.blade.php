@props([
    'sortable' => false,
    'field' => '',
    'align' => 'left'
])

@php
$currentSort = request('sort');
$currentDir = request('direction', 'asc');
$isSorted = $currentSort === $field;
$nextDir = $isSorted && $currentDir === 'asc' ? 'desc' : 'asc';
$alignClass = $align === 'center' ? 'text-center' : ($align === 'right' ? 'text-right' : 'text-left');
@endphp

<th scope="col" class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider {{ $alignClass }}">
    @if($sortable && $field)
        <a href="{{ request()->fullUrlWithQuery(['sort' => $field, 'direction' => $nextDir]) }}" class="group inline-flex items-center space-x-1 hover:text-gray-900 transition">
            <span>{{ $slot }}</span>
            <span class="relative flex items-center ml-1">
                @if($isSorted)
                    @if($currentDir === 'asc')
                        <i class="fas fa-sort-up text-blue-600 font-bold"></i>
                    @else
                        <i class="fas fa-sort-down text-blue-600 font-bold"></i>
                    @endif
                @else
                    <i class="fas fa-sort text-gray-300 hover:text-gray-500 transition"></i>
                @endif
            </span>
        </a>
    @else
        <span>{{ $slot }}</span>
    @endif
</th>
