@extends('layouts.customer')

@section('title', 'Register New Pet')

@section('content')
<!-- Header -->
<div class="flex flex-wrap items-start justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Register New Pet</h1>
        <p class="text-gray-600 mt-1">Add your furry friend to your profile</p>
    </div>
    <a href="{{ route('customer.pets.index') }}" class="inline-flex items-center text-gray-600 hover:text-gray-800 transition font-medium text-sm">
        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
        </svg>
        Back to My Pets
    </a>
</div>

@if(request('redirect_to_booking'))
<div class="mb-6 bg-secondary-50 border border-secondary-200 rounded-xl p-4">
    <div class="flex items-center gap-3">
        <svg class="w-5 h-5 text-secondary-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <p class="text-secondary-700 font-medium">Register your pet first, then you'll be redirected to book an appointment.</p>
    </div>
</div>
@endif

<form action="{{ route('customer.pets.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    @if(request('redirect_to_booking'))
        <input type="hidden" name="redirect_to_booking" value="1">
    @endif

    <!-- Photo Upload Section -->
    <div class="bg-white rounded-xl shadow-sm p-5 mb-6">
        <h2 class="text-base font-semibold text-gray-800 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-secondary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
            Pet Photo
        </h2>
        <div class="flex flex-col sm:flex-row items-center gap-6">
            <div class="relative group">
                <div class="h-24 w-24 rounded-xl bg-gray-100 flex items-center justify-center overflow-hidden" id="photoPreview">
                    <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                    </svg>
                </div>
                <label for="photo" class="absolute -bottom-1 -right-1 w-8 h-8 bg-primary-500 rounded-full flex items-center justify-center cursor-pointer hover:bg-primary-600 transition shadow-md">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                </label>
                <input type="file" name="photo" id="photo" accept="image/*" class="hidden" onchange="previewPhoto(this)">
            </div>
            <div class="text-center sm:text-left">
                <p class="text-gray-600 text-sm mb-1">Upload a photo of your pet</p>
                <p class="text-gray-400 text-xs">JPG, PNG or GIF (Max 2MB)</p>
            </div>
        </div>
        @error('photo')
            <p class="text-red-500 text-sm mt-3">{{ $message }}</p>
        @enderror
    </div>

    <!-- Basic Information -->
    <div class="bg-white rounded-xl shadow-sm p-5 mb-6">
        <h2 class="text-base font-semibold text-gray-800 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-secondary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            Basic Information
        </h2>

        <div class="space-y-4">
            <!-- Name -->
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1.5">
                    Pet Name <span class="text-red-500">*</span>
                </label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition text-sm"
                    placeholder="e.g., Max, Bella, Charlie">
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Species and Breed -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="species" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Species <span class="text-red-500">*</span>
                    </label>
                    <select name="species" id="species" required
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition text-sm bg-white">
                        <option value="">Select species</option>
                        <option value="dog" {{ old('species') === 'dog' ? 'selected' : '' }}>Dog</option>
                        <option value="cat" {{ old('species') === 'cat' ? 'selected' : '' }}>Cat</option>
                        <option value="bird" {{ old('species') === 'bird' ? 'selected' : '' }}>Bird</option>
                        <option value="rabbit" {{ old('species') === 'rabbit' ? 'selected' : '' }}>Rabbit</option>
                        <option value="hamster" {{ old('species') === 'hamster' ? 'selected' : '' }}>Hamster</option>
                        <option value="fish" {{ old('species') === 'fish' ? 'selected' : '' }}>Fish</option>
                        <option value="turtle" {{ old('species') === 'turtle' ? 'selected' : '' }}>Turtle</option>
                        <option value="other" {{ old('species') === 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('species')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="breed" class="block text-sm font-medium text-gray-700 mb-1.5">Breed</label>
                    <input type="text" name="breed" id="breed" value="{{ old('breed') }}"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition text-sm"
                        placeholder="e.g., Golden Retriever, Persian">
                    @error('breed')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Gender and Date of Birth -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="gender" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Gender <span class="text-red-500">*</span>
                    </label>
                    <select name="gender" id="gender" required
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition text-sm bg-white">
                        <option value="">Select gender</option>
                        <option value="male" {{ old('gender') === 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ old('gender') === 'female' ? 'selected' : '' }}>Female</option>
                        <option value="unknown" {{ old('gender') === 'unknown' ? 'selected' : '' }}>Unknown</option>
                    </select>
                    @error('gender')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="date_of_birth" class="block text-sm font-medium text-gray-700 mb-1.5">Date of Birth</label>
                    <input type="date" name="date_of_birth" id="date_of_birth" value="{{ old('date_of_birth') }}"
                        max="{{ date('Y-m-d') }}"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition text-sm">
                    @error('date_of_birth')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    <!-- Physical Characteristics -->
    <div class="bg-white rounded-xl shadow-sm p-5 mb-6">
        <h2 class="text-base font-semibold text-gray-800 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-secondary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
            </svg>
            Physical Characteristics
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="weight" class="block text-sm font-medium text-gray-700 mb-1.5">Weight (kg)</label>
                <div class="relative">
                    <input type="number" name="weight" id="weight" value="{{ old('weight') }}" step="0.01" min="0" max="999.99"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 pr-12 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition text-sm"
                        placeholder="e.g., 5.5">
                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm">kg</span>
                </div>
                @error('weight')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="color" class="block text-sm font-medium text-gray-700 mb-1.5">Color / Markings</label>
                <input type="text" name="color" id="color" value="{{ old('color') }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition text-sm"
                    placeholder="e.g., Brown, Black & White">
                @error('color')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>

    <!-- Additional Information -->
    <div class="bg-white rounded-xl shadow-sm p-5 mb-6">
        <h2 class="text-base font-semibold text-gray-800 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-secondary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            Additional Information
        </h2>

        <div class="space-y-4">
            <!-- Microchip Number -->
            <div>
                <label for="microchip_number" class="block text-sm font-medium text-gray-700 mb-1.5">
                    Microchip Number
                    <span class="text-gray-400 font-normal">(Optional)</span>
                </label>
                <div class="relative">
                    <div class="absolute left-3 top-1/2 -translate-y-1/2">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"></path>
                        </svg>
                    </div>
                    <input type="text" name="microchip_number" id="microchip_number" value="{{ old('microchip_number') }}"
                        class="w-full border border-gray-300 rounded-lg pl-10 pr-4 py-2.5 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition text-sm"
                        placeholder="Enter microchip ID if available">
                </div>
                @error('microchip_number')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Special Notes -->
            <div>
                <label for="special_notes" class="block text-sm font-medium text-gray-700 mb-1.5">
                    Special Notes
                    <span class="text-gray-400 font-normal">(Optional)</span>
                </label>
                <textarea name="special_notes" id="special_notes" rows="3"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition text-sm resize-none"
                    placeholder="Any allergies, medical conditions, dietary requirements, or special care instructions...">{{ old('special_notes') }}</textarea>
                <p class="text-gray-400 text-xs mt-1">This information will be shared with veterinarians during appointments.</p>
                @error('special_notes')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="flex flex-col sm:flex-row gap-3">
        <button type="submit" class="flex-1 bg-primary-500 text-white py-2.5 rounded-lg hover:bg-primary-600 transition font-medium flex items-center justify-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
            Register Pet
        </button>
        <a href="{{ route('customer.pets.index') }}" class="flex-1 text-center bg-gray-100 text-gray-700 py-2.5 rounded-lg hover:bg-gray-200 transition font-medium flex items-center justify-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
            Cancel
        </a>
    </div>
</form>

<script>
function previewPhoto(input) {
    const preview = document.getElementById('photoPreview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover">`;
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
