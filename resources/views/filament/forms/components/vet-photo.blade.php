@php
    $record = $getRecord();
    $photoPath = $record?->profile_photo;
@endphp

@if($photoPath)
    <div class="flex items-center gap-4">
        <img
            src="{{ asset('storage/' . $photoPath) }}"
            alt="Vet Profile Photo"
            class="w-32 h-32 object-cover rounded-lg border border-gray-200 dark:border-gray-700"
        >
        <div class="text-sm text-gray-500 dark:text-gray-400">
            Current profile photo
        </div>
    </div>
@else
    <div class="text-sm text-gray-500 dark:text-gray-400">
        No profile photo uploaded
    </div>
@endif
