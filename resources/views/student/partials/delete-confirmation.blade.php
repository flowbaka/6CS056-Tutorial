<form id="delete-confirmation" method="POST" data-mode="delete" class="space-y-4">
    @csrf
    @method('DELETE')
    <p class="text-gray-700">Are you sure you want to delete this student?</p>
    <div class="rounded-md bg-gray-50 border border-gray-200 p-3">
        <div class="text-xs font-medium uppercase tracking-wide text-gray-500">Student</div>
        <div class="mt-1 font-medium text-gray-900">{{ $student->name }} ({{ $student->email }})</div>
    </div>
    <p class="text-xs text-red-600">This action cannot be undone.</p>
    <div class="flex items-center justify-end gap-2 pt-2">
        <button type="button" data-modal-close
                class="px-4 py-2 text-sm font-medium rounded-md border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 cursor-pointer">
            Cancel
        </button>
        <button id="delete-button" data-id="{{ $student->id }}" type="button" onclick="confirmDelete(this)"
                class="px-4 py-2 text-sm font-medium rounded-md bg-red-600 text-white hover:bg-red-700 cursor-pointer">
            Yes, Delete
        </button>
    </div>
</form>
