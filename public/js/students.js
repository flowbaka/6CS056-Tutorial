const modal = document.getElementById("student-modal");
const modalTitle = modal.querySelector(".modal-header h2");
const modalBody = modal.querySelector(".modal-body");
const searchInput = document.getElementById("search");
const grid = document.getElementById("student-grid");

let confirmation = null;

function showModal() {
    modal.classList.remove("hidden");
    modal.classList.add("flex");
}

function hideModal() {
    modal.classList.add("hidden");
    modal.classList.remove("flex");
}

async function openDeleteModal(button) {
    const id = button.dataset.id;
    confirmation?.abort();
    confirmation = new AbortController();
    const { signal } = confirmation;
    modalTitle.textContent = "Confirm Deletion";
    modalBody.innerHTML = '<p class="text-gray-600">Loading...</p>';
    showModal();

    try {
        const response = await fetch(`/students/${id}/delete`, { signal });
        if (!response.ok || response.redirected) {
            throw new Error("Could not load content");
        }
        modalBody.innerHTML = await response.text();
    } catch {
        if (signal.aborted) return;
        modalBody.innerHTML = '<p class="text-red-600">Failed to load delete confirmation.</p>';
    }
}

document.addEventListener("click", (e) => {
    if (e.target.closest(".modal-close, [data-modal-close]") || e.target === modal) {
        confirmation?.abort();
        hideModal();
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
        hideModal();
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
    grid.innerHTML = "";

    if (students.length === 0) {
        grid.innerHTML = `
            <div class="col-span-full rounded-lg border border-gray-200 bg-white p-8 text-center text-sm text-gray-500">
                No students found.
            </div>
        `;
        return;
    }

    students.forEach((student) => {
        const card = document.createElement("article");
        card.className = "bg-white border border-gray-200 rounded-lg shadow-sm p-5 flex flex-col justify-between";
        card.innerHTML = `
            <div>
                <div class="flex items-start justify-between gap-2">
                    <h3 class="text-base font-semibold text-gray-900">${escapeHtml(student.name)}</h3>
                    <span class="inline-flex items-center rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-medium text-blue-700 shrink-0">
                        #${student.id}
                    </span>
                </div>
                <div class="mt-3 space-y-1 text-sm text-gray-600">
                    <p class="break-all"><span class="font-medium text-gray-700">Email:</span> ${escapeHtml(student.email)}</p>
                    <p><span class="font-medium text-gray-700">Phone:</span> ${escapeHtml(student.phone)}</p>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-gray-100 flex flex-wrap items-center gap-2">
                <a href="/students/${student.id}" class="px-3 py-1.5 text-xs font-medium rounded-md border border-gray-300 text-gray-700 hover:bg-gray-50">View</a>
                <a href="/students/${student.id}/edit" class="px-3 py-1.5 text-xs font-medium rounded-md bg-blue-600 text-white hover:bg-blue-700">Edit</a>
                <button type="button" data-id="${student.id}" onclick="openDeleteModal(this)" class="px-3 py-1.5 text-xs font-medium rounded-md bg-red-600 text-white hover:bg-red-700 cursor-pointer">Delete</button>
            </div>
        `;
        grid.appendChild(card);
    });
}

function escapeHtml(value) {
    const div = document.createElement("div");
    div.textContent = value ?? "";
    return div.innerHTML;
}

const reload = setupPager(searchInput, grid, renderStudents);
