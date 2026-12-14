<form id="delete-confirmation" method="POST" data-mode="delete">
    @csrf
    @method('DELETE')
    <p>Are you sure you want to delete this student?</p>
    <div class="detail-label">Student</div>
    <div class="detail-value">{{ $student->name }} ({{ $student->email }})</div>
    <p>This action cannot be undone.</p>
    <div class="actions">
        <button id="delete-button" data-id="{{ $student->id }}" type="button" class="btn-danger" onclick="confirmDelete(this)">Yes, Delete</button>
        <button type="button" data-modal-close>Cancel</button>
    </div>
</form>
