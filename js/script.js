document.addEventListener("DOMContentLoaded", () => {
    let deleteTargetId = null;

    // DOM Elements - Upload Form
    const uploadForm = document.getElementById("uploadForm");
    const inputTitle = document.getElementById("title");
    const inputSubject = document.getElementById("subject");
    const inputSemester = document.getElementById("semester");
    const inputType = document.getElementById("material_type");
    const inputUploadedBy = document.getElementById("uploaded_by");
    const inputFile = document.getElementById("file_upload");
    const btnSubmit = document.getElementById("btn-submit");

    // DOM Elements - Edit Form & Modal
    const editModal = document.getElementById("editModal");
    const editForm = document.getElementById("editForm");
    const editId = document.getElementById("edit_id");
    const editTitle = document.getElementById("edit_title");
    const editSubject = document.getElementById("edit_subject");
    const editSemester = document.getElementById("edit_semester");
    const editType = document.getElementById("edit_material_type");
    const editUploadedBy = document.getElementById("edit_uploaded_by");
    const editFile = document.getElementById("edit_file_upload");
    const btnSaveEdit = document.getElementById("btn-save-edit");
    const btnCancelEdit = document.getElementById("btn-cancel-edit");

    // DOM Elements - Search, Delete Modal & Table
    const searchInput = document.getElementById("search-input");
    const deleteModal = document.getElementById("deleteModal");
    const btnConfirmDelete = document.getElementById("btn-confirm-delete");
    const btnCancelDelete = document.getElementById("btn-cancel-delete");
    const tbody = document.getElementById("materials-tbody");
    const statusMessage = document.getElementById("status-message");

    // Local cached copy of data retrieved from server
    let loadedMaterials = [];

    // Flash Feedback Message Banner
    function showStatus(message, isError = false) {
        statusMessage.textContent = message;
        statusMessage.style.backgroundColor = isError ? "#f8d7da" : "#d4edda";
        statusMessage.style.color = isError ? "#721c24" : "#155724";
        statusMessage.style.borderColor = isError ? "#f5c6cb" : "#c3e6cb";
        statusMessage.removeAttribute("hidden");
        setTimeout(() => {
            statusMessage.setAttribute("hidden", "true");
        }, 4000);
    }

    // PDF Check
    function isPdfFile(file) {
        if (!file) return false;
        return file.type === "application/pdf" || file.name.toLowerCase().endsWith(".pdf");
    }

    // Error Message Rendering Helper
    function setError(elementId, message) {
        const errSpan = document.getElementById(`err-${elementId}`);
        const inputField = document.getElementById(elementId);
        if (errSpan) errSpan.textContent = message;
        if (inputField) {
            if (message) {
                inputField.classList.add("invalid");
            } else {
                inputField.classList.remove("invalid");
            }
        }
    }

    // Validate Upload Form
    function validateUploadForm() {
        let isValid = true;

        if (!inputTitle.value.trim()) {
            setError("title", "Title cannot be left empty.");
            isValid = false;
        } else {
            setError("title", "");
        }

        if (!inputSubject.value.trim()) {
            setError("subject", "Subject name cannot be left empty.");
            isValid = false;
        } else {
            setError("subject", "");
        }

        if (!inputSemester.value) {
            setError("semester", "Semester must be selected.");
            isValid = false;
        } else {
            setError("semester", "");
        }

        if (!inputType.value) {
            setError("material_type", "Material type must be selected.");
            isValid = false;
        } else {
            setError("material_type", "");
        }

        if (!inputUploadedBy.value.trim()) {
            setError("uploaded_by", "Uploaded by cannot be left empty.");
            isValid = false;
        } else {
            setError("uploaded_by", "");
        }

        const file = inputFile.files[0];
        if (!file) {
            setError("file_upload", "Please select a file.");
            isValid = false;
        } else if (!isPdfFile(file)) {
            setError("file_upload", "File must be a PDF document.");
            isValid = false;
        } else {
            setError("file_upload", "");
        }

        btnSubmit.disabled = !isValid;
        return isValid;
    }

    // Validate Edit Form
    function validateEditForm() {
        let isValid = true;

        if (!editTitle.value.trim()) {
            setError("edit_title", "Title cannot be left empty.");
            isValid = false;
        } else {
            setError("edit_title", "");
        }

        if (!editSubject.value.trim()) {
            setError("edit_subject", "Subject name cannot be left empty.");
            isValid = false;
        } else {
            setError("edit_subject", "");
        }

        if (!editSemester.value) {
            setError("edit_semester", "Semester must be selected.");
            isValid = false;
        } else {
            setError("edit_semester", "");
        }

        if (!editType.value) {
            setError("edit_material_type", "Material type must be selected.");
            isValid = false;
        } else {
            setError("edit_material_type", "");
        }

        if (!editUploadedBy.value.trim()) {
            setError("edit_uploaded_by", "Uploaded by cannot be left empty.");
            isValid = false;
        } else {
            setError("edit_uploaded_by", "");
        }

        const file = editFile.files[0];
        if (file && !isPdfFile(file)) {
            setError("edit_file_upload", "File must be a PDF document.");
            isValid = false;
        } else {
            setError("edit_file_upload", "");
        }

        btnSaveEdit.disabled = !isValid;
        return isValid;
    }

    // Dynamic Event Handlers for Validation
    [inputTitle, inputSubject, inputUploadedBy].forEach(el => el.addEventListener("input", validateUploadForm));
    [inputSemester, inputType, inputFile].forEach(el => el.addEventListener("change", validateUploadForm));

    [editTitle, editSubject, editUploadedBy].forEach(el => el.addEventListener("input", validateEditForm));
    [editSemester, editType, editFile].forEach(el => el.addEventListener("change", validateEditForm));

    // READ: Fetch Table Data from Database
    function fetchMaterials() {
        fetch("php/api.php?action=read")
            .then(res => res.json())
            .then(res => {
                if (res.success) {
                    loadedMaterials = res.data;
                    applySearchFilter();
                } else {
                    showStatus(res.message, true);
                }
            })
            .catch(() => showStatus("Error connecting to server.", true));
    }

    // Live Instant Search Filter
    function applySearchFilter() {
        const query = searchInput.value.toLowerCase().trim();
        if (!query) {
            renderTable(loadedMaterials);
            return;
        }

        const filtered = loadedMaterials.filter(item => {
            const subjectMatch = item.subject_name.toLowerCase().includes(query);
            const titleMatch = item.title.toLowerCase().includes(query);
            return subjectMatch || titleMatch;
        });

        renderTable(filtered);
    }

    searchInput.addEventListener("input", applySearchFilter);

    // Render Table Content
    function renderTable(data) {
        tbody.innerHTML = "";

        if (data.length === 0) {
            const row = document.createElement("tr");
            row.innerHTML = `<td colspan="7" style="text-align: center; color: #777;">No matching study materials found.</td>`;
            tbody.appendChild(row);
            return;
        }

        data.forEach(item => {
            const tr = document.createElement("tr");
            tr.innerHTML = `
                <td>${escapeHtml(item.title)}</td>
                <td>${escapeHtml(item.subject_name)}</td>
                <td>Semester ${escapeHtml(item.semester)}</td>
                <td>${escapeHtml(item.material_type)}</td>
                <td>${escapeHtml(item.uploaded_by)}</td>
                <td><a href="php/download.php?file=${encodeURIComponent(item.file_path)}" target="_blank">View File</a></td>
                <td>
                    <button type="button" class="btn-edit" data-id="${item.id}">Edit</button>
                    <button type="button" class="btn-delete" data-id="${item.id}">Delete</button>
                </td>
            `;
            tbody.appendChild(tr);
        });
    }

    function escapeHtml(str) {
        return String(str)
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    // CREATE: Submit Form to Backend
    uploadForm.addEventListener("submit", (e) => {
        e.preventDefault();
        if (!validateUploadForm()) return;

        const formData = new FormData(uploadForm);
        formData.append("action", "create");

        fetch("php/api.php", {
            method: "POST",
            body: formData
        })
        .then(res => res.json())
        .then(res => {
            if (res.success) {
                uploadForm.reset();
                validateUploadForm();
                fetchMaterials();
                showStatus(res.message);
            } else {
                showStatus(res.message, true);
            }
        })
        .catch(() => showStatus("Error submitting form to server.", true));
    });

    // Table Actions Handler
    tbody.addEventListener("click", (e) => {
        const editBtn = e.target.closest(".btn-edit");
        const deleteBtn = e.target.closest(".btn-delete");

        if (editBtn) {
            const id = parseInt(editBtn.getAttribute("data-id"), 10);
            openEditModal(id);
        } else if (deleteBtn) {
            deleteTargetId = parseInt(deleteBtn.getAttribute("data-id"), 10);
            openDeleteModal();
        }
    });

    // OPEN EDIT POPUP
    function openEditModal(id) {
        const item = loadedMaterials.find(m => parseInt(m.id, 10) === id);
        if (!item) return;

        editId.value = item.id;
        editTitle.value = item.title;
        editSubject.value = item.subject_name;
        editSemester.value = item.semester;
        editType.value = item.material_type;
        editUploadedBy.value = item.uploaded_by;
        editFile.value = "";

        ["edit_title", "edit_subject", "edit_semester", "edit_material_type", "edit_uploaded_by", "edit_file_upload"].forEach(field => setError(field, ""));

        editModal.removeAttribute("hidden");
        validateEditForm();
    }

    btnCancelEdit.addEventListener("click", () => {
        editModal.setAttribute("hidden", "true");
        editForm.reset();
    });

    // UPDATE: Submit Changes to Backend
    editForm.addEventListener("submit", (e) => {
        e.preventDefault();
        if (!validateEditForm()) return;

        const formData = new FormData(editForm);
        formData.append("action", "update");

        fetch("php/api.php", {
            method: "POST",
            body: formData
        })
        .then(res => res.json())
        .then(res => {
            if (res.success) {
                editModal.setAttribute("hidden", "true");
                fetchMaterials();
                showStatus(res.message);
            } else {
                showStatus(res.message, true);
            }
        })
        .catch(() => showStatus("Error updating record.", true));
    });

    // DELETE CONFIRMATION MODAL
    function openDeleteModal() {
        deleteModal.removeAttribute("hidden");
    }

    btnCancelDelete.addEventListener("click", () => {
        deleteModal.setAttribute("hidden", "true");
        deleteTargetId = null;
    });

    // DELETE: Confirm & Delete from Backend
    btnConfirmDelete.addEventListener("click", () => {
        if (deleteTargetId !== null) {
            const formData = new FormData();
            formData.append("action", "delete");
            formData.append("id", deleteTargetId);

            fetch("php/api.php", {
                method: "POST",
                body: formData
            })
            .then(res => res.json())
            .then(res => {
                if (res.success) {
                    deleteModal.setAttribute("hidden", "true");
                    deleteTargetId = null;
                    fetchMaterials();
                    showStatus(res.message);
                } else {
                    showStatus(res.message, true);
                }
            })
            .catch(() => showStatus("Error deleting record from server.", true));
        }
    });

    // Initial Load from Database
    fetchMaterials();
    validateUploadForm();
});