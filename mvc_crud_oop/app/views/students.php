<?php require_once __DIR__ . '/../../app/core/autoload.php'; ?>
<!doctype html>
<html lang="en" data-bs-theme="dark">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Student Management System</title>

  <!-- ✅ Bootstrap CSS + Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <!-- ✅ Correct path to your CSS -->
  <link rel="stylesheet" href="/mvc_crud_oop/public/assets/css/style.css">
</head>

<body class="bg-body-secondary">
  <!-- ✅ NAVBAR -->
  <nav class="navbar navbar-dark bg-dark border-bottom border-secondary sticky-top">
    <div class="container-fluid d-flex justify-content-between align-items-center">
      <h5 class="text-light m-0 d-flex align-items-center gap-2">
        <i class="bi bi-mortarboard-fill text-primary"></i>
        <span>Student Manager</span>
      </h5>

      <div class="d-flex gap-2 align-items-center">
        <input id="global-search" class="form-control form-control-sm" style="width:220px" placeholder="Search...">
        <select id="per-page" class="form-select form-select-sm" style="width:90px">
          <option value="5">5</option>
          <option value="10" selected>10</option>
          <option value="25">25</option>
        </select>
        <button id="add-row-btn" class="btn btn-primary btn-sm">
          <i class="bi bi-plus-lg me-1"></i>Add
        </button>
      </div>
    </div>
  </nav>

  <!-- ✅ MAIN TABLE -->
  <main class="container py-4">
    <div class="card shadow border-0">
      <div class="table-responsive">
        <table id="data-table" class="table table-hover align-middle mb-0">
          <thead class="table-dark-subtle">
            <tr>
              <th data-sort="student_id">Student ID</th>
              <th data-sort="fullname">Full Name</th>
              <th data-sort="phone">Phone</th>
              <th data-sort="course_code">Course</th>
              <th class="text-center">Actions</th>
            </tr>
          </thead>
          <tbody></tbody>
        </table>
      </div>

      <div class="card-footer d-flex justify-content-between align-items-center">
        <small id="table-info" class="text-secondary"></small>
        <nav id="pagination" class="d-flex gap-1"></nav>
      </div>
    </div>
  </main>

  <!-- ✅ MODAL FORM (Add/Edit) -->
  <div class="modal fade" id="studentModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content border-0">
        <div class="modal-header">
          <h5 class="modal-title" id="modalTitle">Add Student</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <form id="studentForm" novalidate>
            <div class="mb-3">
              <label class="form-label">Student ID</label>
              <input type="text" class="form-control" id="student_code" placeholder="ABC-2025-001" required>
              <div class="invalid-feedback">Format: ABC-2025-001</div>
            </div>
            <div class="mb-3">
              <label class="form-label">Full Name</label>
              <input type="text" class="form-control" id="student_name" placeholder="Juan Dela Cruz" required>
              <div class="invalid-feedback">Required field</div>
            </div>
            <div class="row g-2">
              <div class="col-md-6">
                <label class="form-label">Phone</label>
                <input type="text" class="form-control" id="student_phone" placeholder="09xxxxxxxxx">
              </div>
              <div class="col-md-6">
                <label class="form-label">Course</label>
                <input type="text" class="form-control" id="student_course" placeholder="BSIT">
              </div>
            </div>
          </form>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" id="saveStudent" class="btn btn-primary">
            <i class="bi bi-check2-circle me-1"></i>Save
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- ✅ TOASTS -->
  <div class="toast-container position-fixed top-0 end-0 p-3" id="toastArea"></div>

  <!-- ✅ JS (Bootstrap + custom) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="/mvc_crud_oop/public/assets/js/table-component.js"></script>
</body>
</html>
