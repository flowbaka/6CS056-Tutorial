const modal = document.getElementById("student-modal");
const modalTitle = modal.querySelector(".modal-header h2");
const modalBody = modal.querySelector(".modal-body");
const searchInput = document.getElementById("search");
const tbody = document.getElementById("student-table-body");

let confirmation = null;

async function openDeleteModal(button) {
    const id = button.dataset.id;
    confirmation?.abort();
    confirmation = new AbortController();
    const { signal } = confirmation;
    modalTitle.textContent = "Confirm Deletion";
    modalBody.innerHTML = "<p>Loading...</p>";
    modal.classList.add("open");

    try {
        const response = await fetch(`/students/${id}/delete`, { signal });
        if (!response.ok || response.redirected) {
            throw new Error("Could not load content");
        }
        modalBody.innerHTML = await response.text();
    } catch {
        if (signal.aborted) return;
        modalBody.innerHTML = "<p class='error'>Failed to load delete confirmation.</p>";
    }
}

document.addEventListener("click", (e) => {
    if (e.target.closest(".modal-close, [data-modal-close]") || e.target === modal) {
        confirmation?.abort();
        modal.classList.remove("open");
    }
});

async function confirmDelete(button) {
    const id = button.dataset.id;
    const form = document.getElementById("delete-confirmation");
    const token =
        form?.querySelector('input[name="_token"]')?.value ||
        document.querySelector('meta[name="csrf-token"]')?.getAttribute("content");

    button.disabled = true;
    button.textContent = "Deleting...";

    try {
        const response = await fetch(`/students/${id}`, {
            method: "DELETE",
            headers: {
                "X-CSRF-TOKEN": token,
                "X-Requested-With": "XMLHttpRequest",
                Accept: "application/json",
            },
        });

        if (!response.ok || response.redirected) {
            throw new Error(`Request failed with status ${response.status}`);
        }

        confirmation?.abort();
        modal.classList.remove("open");
        await reload();
    } catch (error) {
        console.error(error);
        alert("Could not delete the student. Please try again.");
    } finally {
        button.disabled = false;
        button.textContent = "Yes, Delete";
    }
}

function renderStudents(students) {
    tbody.innerHTML = "";

    if (students.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5">No students found.</td></tr>';
        return;
    }

    students.forEach((student) => {
        const row = document.createElement("tr");
        row.innerHTML = `
            <td>${student.id}</td>
            <td>${escapeHtml(student.name)}</td>
            <td>${escapeHtml(student.email)}</td>
            <td>${escapeHtml(student.phone)}</td>
            <td>
                <a href="/students/${student.id}">View</a>
                <a href="/students/${student.id}/edit">Edit</a>
                <button type="button" class="btn-danger" data-id="${student.id}" onclick="openDeleteModal(this)">Delete</button>
            </td>
        `;
        tbody.appendChild(row);
    });
}

function escapeHtml(value) {
    const div = document.createElement("div");
    div.textContent = value ?? "";
    return div.innerHTML;
}

const reload = setupPager(searchInput, tbody, renderStudents);
