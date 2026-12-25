const modal = document.getElementById("course-modal");
const modalTitle = modal.querySelector(".modal-header h2");
const modalBody = modal.querySelector(".modal-body");
const searchInput = document.getElementById("search");
const grid = document.getElementById("course-grid");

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
        const response = await fetch(`/courses/${id}/delete`, { signal });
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
        const response = await fetch(`/courses/${id}`, {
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
        alert("Could not delete the course. Please try again.");
    } finally {
        button.disabled = false;
        button.textContent = "Yes, Delete";
    }
}

function difficultyBadgeClass(difficulty) {
    if (difficulty === "Easy") return "bg-emerald-100 text-emerald-800";
    if (difficulty === "Medium") return "bg-amber-100 text-amber-800";
    if (difficulty === "Hard") return "bg-red-100 text-red-800";
    return "bg-gray-100 text-gray-700";
}

function renderCourses(courses) {
    grid.innerHTML = "";

    if (courses.length === 0) {
        grid.innerHTML = `
            <div class="col-span-full rounded-lg border border-gray-200 bg-white p-8 text-center text-sm text-gray-500">
                No courses found.
            </div>
        `;
        return;
    }

    courses.forEach((course) => {
        const durationLabel = course.duration === 1 ? "week" : "weeks";
        const feeText = Number(course.fee).toLocaleString("en-US", {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2,
        });
        const statusText = course.is_active ? "Active" : "Inactive";
        const statusClass = course.is_active
            ? "bg-green-100 text-green-800"
            : "bg-gray-100 text-gray-700";

        const card = document.createElement("article");
        card.className = "bg-white border border-gray-200 rounded-lg shadow-sm p-5 flex flex-col justify-between";
        card.innerHTML = `
            <div>
                <div class="flex items-start justify-between gap-2">
                    <h3 class="text-base font-semibold text-gray-900">${escapeHtml(course.name)}</h3>
                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium shrink-0 ${statusClass}">
                        ${statusText}
                    </span>
                </div>
                <div class="mt-2">
                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ${difficultyBadgeClass(course.difficulty)}">
                        ${escapeHtml(course.difficulty)}
                    </span>
                </div>
                <div class="mt-3 space-y-1 text-sm text-gray-600">
                    <p><span class="font-medium text-gray-700">Duration:</span> ${course.duration} ${durationLabel}</p>
                    <p><span class="font-medium text-gray-700">Fee:</span> ${feeText}</p>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-gray-100 flex flex-wrap items-center gap-2">
                <a href="/courses/${course.id}" class="px-3 py-1.5 text-xs font-medium rounded-md border border-gray-300 text-gray-700 hover:bg-gray-50">View</a>
                <a href="/courses/${course.id}/edit" class="px-3 py-1.5 text-xs font-medium rounded-md bg-blue-600 text-white hover:bg-blue-700">Edit</a>
                <button type="button" data-id="${course.id}" onclick="openDeleteModal(this)" class="px-3 py-1.5 text-xs font-medium rounded-md bg-red-600 text-white hover:bg-red-700 cursor-pointer">Delete</button>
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

const reload = setupPager(searchInput, grid, renderCourses);
