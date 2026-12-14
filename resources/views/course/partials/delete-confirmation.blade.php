<form id="delete-confirmation" method="POST" data-mode="delete">
    @csrf
    @method('DELETE')
    <p>Are you sure you want to delete this course?</p>
    <div class="detail-label">Course</div>
    <div class="detail-value">{{ $course->name }}</div>
    <p>This action cannot be undone.</p>
    <div class="actions">
        <button id="delete-button" data-id="{{ $course->id }}" type="button" class="btn-danger" onclick="confirmDelete(this)">Yes, Delete</button>
        <button type="button" data-modal-close>Cancel</button>
    </div>
</form>
