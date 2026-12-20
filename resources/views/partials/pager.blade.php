<nav aria-label="Results">
    <button id="previous" type="button" @disabled($records->onFirstPage())>Previous</button>
    <span id="page-label" aria-live="polite" data-page="{{ $records->currentPage() }}" data-last="{{ $records->lastPage() }}">
        Page {{ $records->currentPage() }} of {{ $records->lastPage() }}
    </span>
    <button id="next" type="button" @disabled(!$records->hasMorePages())>Next</button>
</nav>

@push('scripts')
    <script src="{{ asset('js/pager.js') }}"></script>
@endpush
