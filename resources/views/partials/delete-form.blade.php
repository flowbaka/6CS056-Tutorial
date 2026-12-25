<form method="POST" action="{{ $action }}" class="inline" data-confirm="{{ $confirmation }}">
    @csrf
    @method('DELETE')
    <button type="submit" aria-label="{{ $label }}"
            class="px-3 py-1.5 text-sm font-medium rounded-md bg-red-600 text-white hover:bg-red-700 transition cursor-pointer">
        Delete
    </button>
</form>
