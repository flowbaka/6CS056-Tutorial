@include('partials.errors')

<div class="space-y-4">
    <div>
        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Name *</label>
        <input id="name" name="name" type="text" value="{{ old('name', $course->name) }}" required maxlength="255"
               class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
        @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description (optional)</label>
        <textarea id="description" name="description" rows="4" maxlength="10000"
                  class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">{{ old('description', $course->description) }}</textarea>
        @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="duration" class="block text-sm font-medium text-gray-700 mb-1">Duration in weeks *</label>
            <input id="duration" name="duration" type="number" value="{{ old('duration', $course->duration) }}" min="1" max="65535" step="1" required
                   class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
            @error('duration') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="fee" class="block text-sm font-medium text-gray-700 mb-1">Fee *</label>
            <input id="fee" name="fee" type="number" value="{{ old('fee', $course->fee) }}" min="0" max="99999999.99" step="0.01" required
                   class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
            @error('fee') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label for="difficulty" class="block text-sm font-medium text-gray-700 mb-1">Difficulty *</label>
        <select id="difficulty" name="difficulty" required
                class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
            <option value="">Select difficulty</option>
            @foreach (\App\Models\Course::DIFFICULTIES as $difficulty)
                <option value="{{ $difficulty }}" @selected(old('difficulty', $course->difficulty) === $difficulty)>{{ $difficulty }}</option>
            @endforeach
        </select>
        @error('difficulty') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <input type="hidden" name="is_active" value="0">
        <label for="is_active" class="inline-flex items-center gap-2 text-sm text-gray-700">
            <input id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $course->is_active))
                   class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
            Active
        </label>
        @error('is_active') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="flex flex-wrap items-center gap-3 pt-2">
        <button type="submit"
                class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 transition cursor-pointer">
            {{ $submitLabel }}
        </button>
        <a href="{{ $course->exists ? route('courses.show', $course) : route('courses.index') }}"
           class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
            Cancel
        </a>
    </div>
</div>
