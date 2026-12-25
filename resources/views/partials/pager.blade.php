<nav aria-label="Results" class="mt-6 flex items-center justify-between gap-4">
    <button id="previous" type="button" @disabled($records->onFirstPage())
            class="px-4 py-2 text-sm font-medium rounded-md border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer">
        Previous
    </button>
    <span id="page-label" aria-live="polite" data-page="{{ $records->currentPage() }}" data-last="{{ $records->lastPage() }}"
          class="text-sm text-gray-600">
        Page {{ $records->currentPage() }} of {{ $records->lastPage() }}
    </span>
    <button id="next" type="button" @disabled(!$records->hasMorePages())
            class="px-4 py-2 text-sm font-medium rounded-md border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer">
        Next
    </button>
</nav>

@push('scripts')
    <script src="{{ asset('js/pager.js') }}"></script>
@endpush
