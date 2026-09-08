<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Study Material Management System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <!-- Top Bar Header -->
    <header>
        <h1>Study Material Management System</h1>
    </header>

    <main>
        <!-- Global Feedback Notification Banner -->
        <div id="status-message" class="status-message" hidden></div>

        <!-- Upload Material Form Section -->
        <section id="upload-section">
            <h2>Upload Study Material</h2>
            <form action="#" method="post" enctype="multipart/form-data" id="uploadForm" novalidate>
                <div class="form-group">
                    <label for="title">Title:</label>
                    <input type="text" id="title" name="title" placeholder="e.g., Data Structures Chapter 1">
                    <span class="error-msg" id="err-title"></span>
                </div>

                <div class="form-group">
                    <label for="subject">Subject Name:</label>
                    <input type="text" id="subject" name="subject" placeholder="e.g., Computer Science">
                    <span class="error-msg" id="err-subject"></span>
                </div>

                <div class="form-group">
                    <label for="semester">Semester:</label>
                    <select id="semester" name="semester">
                        <option value="">Select Semester</option>
                        <option value="1">Semester 1</option>
                        <option value="2">Semester 2</option>
                        <option value="3">Semester 3</option>
                        <option value="4">Semester 4</option>
                        <option value="5">Semester 5</option>
                        <option value="6">Semester 6</option>
                        <option value="7">Semester 7</option>
                        <option value="8">Semester 8</option>
                    </select>
                    <span class="error-msg" id="err-semester"></span>
                </div>

                <div class="form-group">
                    <label for="material_type">Material Type:</label>
                    <select id="material_type" name="material_type">
                        <option value="">Select Type</option>
                        <option value="Lecture Notes">Lecture Notes</option>
                        <option value="Syllabus">Syllabus</option>
                        <option value="Assignment">Assignment</option>
                        <option value="Question Paper">Question Paper</option>
                        <option value="Reference Book">Reference Book</option>
                    </select>
                    <span class="error-msg" id="err-material_type"></span>
                </div>

                <div class="form-group">
                    <label for="uploaded_by">Uploaded By:</label>
                    <input type="text" id="uploaded_by" name="uploaded_by" placeholder="Your name or ID">
                    <span class="error-msg" id="err-uploaded_by"></span>
                </div>

                <div class="form-group">
                    <label for="file_upload">File (PDF only):</label>
                    <input type="file" id="file_upload" name="file_upload" accept=".pdf,application/pdf">
                    <span class="error-msg" id="err-file_upload"></span>
                </div>

                <button type="submit" id="btn-submit" disabled>Submit Material</button>
            </form>
        </section>

        <!-- List Table Section -->
        <section id="list-section">
            <div class="table-header-container">
                <h2>Uploaded Materials</h2>
                <!-- Search Box Bar -->
                <div class="search-box">
                    <label for="search-input" class="visually-hidden">Search Materials:</label>
                    <input type="text" id="search-input" placeholder="🔍 Search by Subject or Title...">
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Subject</th>
                        <th>Semester</th>
                        <th>Type</th>
                        <th>Uploaded By</th>
                        <th>File</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="materials-tbody">
                    <!-- Populated dynamically via JS API fetch -->
                </tbody>
            </table>
        </section>
    </main>

    <!-- Edit Popup Modal -->
    <div id="editModal" hidden>
        <div class="modal-content">
            <h2>Edit Material</h2>
            <form action="#" method="post" enctype="multipart/form-data" id="editForm" novalidate>
                <input type="hidden" id="edit_id" name="edit_id">

                <div class="form-group">
                    <label for="edit_title">Title:</label>
                    <input type="text" id="edit_title" name="edit_title">
                    <span class="error-msg" id="err-edit_title"></span>
                </div>

                <div class="form-group">
                    <label for="edit_subject">Subject Name:</label>
                    <input type="text" id="edit_subject" name="edit_subject">
                    <span class="error-msg" id="err-edit_subject"></span>
                </div>

                <div class="form-group">
                    <label for="edit_semester">Semester:</label>
                    <select id="edit_semester" name="edit_semester">
                        <option value="">Select Semester</option>
                        <option value="1">Semester 1</option>
                        <option value="2">Semester 2</option>
                        <option value="3">Semester 3</option>
                        <option value="4">Semester 4</option>
                        <option value="5">Semester 5</option>
                        <option value="6">Semester 6</option>
                        <option value="7">Semester 7</option>
                        <option value="8">Semester 8</option>
                    </select>
                    <span class="error-msg" id="err-edit_semester"></span>
                </div>

                <div class="form-group">
                    <label for="edit_material_type">Material Type:</label>
                    <select id="edit_material_type" name="edit_material_type">
                        <option value="">Select Type</option>
                        <option value="Lecture Notes">Lecture Notes</option>
                        <option value="Syllabus">Syllabus</option>
                        <option value="Assignment">Assignment</option>
                        <option value="Question Paper">Question Paper</option>
                        <option value="Reference Book">Reference Book</option>
                    </select>
                    <span class="error-msg" id="err-edit_material_type"></span>
                </div>

                <div class="form-group">
                    <label for="edit_uploaded_by">Uploaded By:</label>
                    <input type="text" id="edit_uploaded_by" name="edit_uploaded_by">
                    <span class="error-msg" id="err-edit_uploaded_by"></span>
                </div>

                <div class="form-group">
                    <label for="edit_file_upload">File (PDF only, optional during edit):</label>
                    <input type="file" id="edit_file_upload" name="edit_file_upload" accept=".pdf,application/pdf">
                    <span class="error-msg" id="err-edit_file_upload"></span>
                </div>

                <button type="submit" id="btn-save-edit" disabled>Save Changes</button>
                <button type="button" id="btn-cancel-edit">Cancel</button>
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Popup Modal -->
    <div id="deleteModal" hidden>
        <div class="modal-content">
            <h2>Confirm Deletion</h2>
            <p>Are you sure ?</p>
            <button type="button" id="btn-confirm-delete">Yes, Delete</button>
            <button type="button" id="btn-cancel-delete">Cancel</button>
        </div>
    </div>

    <script src="js/script.js"></script>
</body>
</html>