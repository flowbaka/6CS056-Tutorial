const modal = document.getElementById("course-modal");
const modalTitle = modal.querySelector(".modal-header h2");
const modalBody = modal.querySelector(".modal-body");
const searchInput = document.getElementById("search");
const tbody = document.getElementById("course-table-body");

let controller = null;
let timeoutId = null;

async function openDeleteModal(button) {
    const id = button.dataset.id;
    modalTitle.textContent = "Confirm Deletion";
    modalBody.innerHTML = "<p>Loading...</p>";
    modal.classList.add("open");

    try {
        const response = await fetch(`/courses/${id}/delete`);
        if (!response.ok) {
            throw new Error("Could not load content");
        }
        modalBody.innerHTML = await response.text();
    } catch {
        modalBody.innerHTML = "<p class='error'>Failed to load delete confirmation.</p>";
    }
}

document.addEventListener("click", (e) => {
    if (e.target.closest(".modal-close, [data-modal-close]") || e.target === modal) {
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
        const response = await fetch(`/courses/${id}`, {
            method: "DELETE",
            headers: {
                "X-CSRF-TOKEN": token,
                "X-Requested-With": "XMLHttpRequest",
                Accept: "application/json",
            },
        });

        if (!response.ok) {
            throw new Error(`Request failed with status ${response.status}`);
        }

        modal.classList.remove("open");
        await searchCourses();
    } catch (error) {
        console.error(error);
        alert("Could not delete the course. Please try again.");
    } finally {
        button.disabled = false;
        button.textContent = "Yes, Delete";
    }
}

async function searchCourses() {
    if (controller) {
        controller.abort();
    }
    controller = new AbortController();

    const params = new URLSearchParams({ search: searchInput.value.trim() });

    try {
        const response = await fetch(`/courses?${params}`, {
            headers: {
                Accept: "application/json",
                "X-Requested-With": "XMLHttpRequest",
            },
            signal: controller.signal,
        });

        if (!response.ok) {
            throw new Error(`Server responded with ${response.status}`);
        }

        const courses = await response.json();
        renderCourses(courses);
    } catch (error) {
        if (error.name === "AbortError") {
            return;
        }
        console.error(error);
        tbody.innerHTML = '<tr><td colspan="6" class="error">Failed to load courses.</td></tr>';
    }
}

function renderCourses(courses) {
    tbody.innerHTML = "";

    if (courses.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6">No courses found.</td></tr>';
        return;
    }

    courses.forEach((course) => {
        const durationLabel = course.duration === 1 ? "week" : "weeks";
        const feeText = Number(course.fee).toLocaleString("en-US", {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2,
        });
        const statusText = course.is_active ? "Active" : "Inactive";

        const row = document.createElement("tr");
        row.innerHTML = `
            <td>${escapeHtml(course.name)}</td>
            <td>${course.duration} ${durationLabel}</td>
            <td>${feeText}</td>
            <td>${escapeHtml(course.difficulty)}</td>
            <td>${statusText}</td>
            <td>
                <a href="/courses/${course.id}">View</a>
                <a href="/courses/${course.id}/edit">Edit</a>
                <button type="button" class="btn-danger" data-id="${course.id}" onclick="openDeleteModal(this)">Delete</button>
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

searchInput.addEventListener("input", () => {
    clearTimeout(timeoutId);
    timeoutId = setTimeout(searchCourses, 300);
});
