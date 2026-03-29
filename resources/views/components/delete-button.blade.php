@props([
    'action', // The URL to POST to with @method('DELETE')
    'itemName' => 'item ini', // Label for SweetAlert confirm text
    'id' => null, // Optional custom form ID
])

@php
    // Generate a unique ID if none is provided
    $formId = $id ?? 'delete-form-' . uniqid();
@endphp

<form id="{{ $formId }}" action="{{ $action }}" method="POST" class="inline">
    @csrf
    @method('DELETE')
    <button type="button" 
            onclick="confirmDelete('{{ $formId }}', '{{ addslashes($itemName) }}')" 
            {{ $attributes->merge(['class' => 'text-red-500 hover:text-red-700 transition font-bold', 'title' => 'Delete']) }}>
        <i class="fas fa-trash {{ $slot->isEmpty() ? '' : 'mr-1' }}"></i>
        {{ $slot }}
    </button>
</form>
