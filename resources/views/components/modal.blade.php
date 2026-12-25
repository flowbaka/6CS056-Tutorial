@props(['id' => 'app-modal'])

<div id="{{ $id }}" class="modal hidden fixed inset-0 z-50 items-center justify-center bg-black/50 p-4" role="dialog" aria-modal="true">
    <div class="w-full max-w-md rounded-lg bg-white border border-gray-200 shadow-lg p-6">
        <div class="modal-header flex items-center justify-between pb-3 border-b border-gray-200 mb-4">
            <h2 class="text-lg font-semibold text-gray-900"></h2>
            <button type="button" class="modal-close text-gray-400 hover:text-gray-600 text-2xl leading-none cursor-pointer" aria-label="Close">&times;</button>
        </div>
        <div class="modal-body text-sm text-gray-700"></div>
    </div>
</div>
