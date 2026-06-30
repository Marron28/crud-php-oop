<?php

session_start();

require_once __DIR__ . '/classes/RequestHandler.php';

$handler = new RequestHandler();
$handler->handle();
$alert = $handler->getFlash();
$students = $handler->getStudents();

$courses = ['BSIT', 'BSCS', 'BSIS', 'BSTM', 'BSBA', 'BSED', 'BSHM'];
$years = ['1st yr', '2nd yr', '3rd yr', '4th yr'];
$genders = ['Male', 'Female', 'Other'];

require_once __DIR__ . '/includes/header.php';
?>

<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1 class="h3 mb-1">Student Management</h1>
        <p class="text-muted mb-0">PHP OOP CRUD Application</p>
    </div>
    <div class="d-flex align-items-center gap-3">
        <span class="badge bg-primary fs-6" id="studentCount"><?= count($students) ?> student<?= count($students) !== 1 ? 's' : '' ?></span>
        <button type="button" class="btn btn-primary" id="addStudentBtn" data-bs-toggle="modal" data-bs-target="#studentModal">
            Add Student
        </button>
    </div>
</div>

<?php if ($alert['message'] !== ''): ?>
    <div class="alert alert-<?= htmlspecialchars($alert['type']) ?> alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($alert['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<!-- Search -->
<div class="search-bar mb-3">
    <input type="text" class="form-control" id="searchInput" placeholder="Search by name, course, year, or gender...">
</div>

<!-- Student Table -->
<div class="table-wrapper">
    <?php if (count($students) > 0): ?>
        <div class="table-responsive" id="tableContainer">
            <table class="table table-hover table-striped align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Student Name</th>
                        <th>Course</th>
                        <th>Year</th>
                        <th>Gender</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody id="studentsTableBody">
                    <?php foreach ($students as $student): ?>
                        <?php
                        $searchText = strtolower(implode(' ', [
                            $student['student_name'],
                            $student['course'],
                            $student['year'],
                            $student['gender'],
                        ]));
                        ?>
                        <tr class="student-row" data-search="<?= htmlspecialchars($searchText, ENT_QUOTES) ?>">
                            <td><?= (int) $student['id'] ?></td>
                            <td><?= htmlspecialchars($student['student_name']) ?></td>
                            <td><?= htmlspecialchars($student['course']) ?></td>
                            <td><?= htmlspecialchars($student['year']) ?></td>
                            <td><?= htmlspecialchars($student['gender']) ?></td>
                            <td class="text-center">
                                <button type="button"
                                        class="btn btn-sm btn-warning btn-action btn-edit"
                                        data-bs-toggle="modal"
                                        data-bs-target="#studentModal"
                                        data-id="<?= (int) $student['id'] ?>"
                                        data-student-name="<?= htmlspecialchars($student['student_name'], ENT_QUOTES) ?>"
                                        data-course="<?= htmlspecialchars($student['course'], ENT_QUOTES) ?>"
                                        data-year="<?= htmlspecialchars($student['year'], ENT_QUOTES) ?>"
                                        data-gender="<?= htmlspecialchars($student['gender'], ENT_QUOTES) ?>">
                                    Edit
                                </button>
                                <form method="POST" action="index.php" class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to delete this student?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= (int) $student['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-danger btn-action">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div id="noSearchResults" class="empty-state d-none">
            <p class="mb-0">No students found matching your search.</p>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <p class="mb-0">No students yet. Click Add Student to get started.</p>
        </div>
    <?php endif; ?>
</div>

<!-- Add / Edit Modal -->
<div class="modal fade" id="studentModal" tabindex="-1" aria-labelledby="studentModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="studentModalLabel">Add New Student</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="index.php" id="studentForm">
                <div class="modal-body">
                    <input type="hidden" name="action" id="formAction" value="create">
                    <input type="hidden" name="id" id="studentId" value="">

                    <div class="mb-3">
                        <label for="student_name" class="form-label">Student Name</label>
                        <input type="text" class="form-control" id="student_name" name="student_name" required>
                    </div>
                    <div class="mb-3">
                        <label for="course" class="form-label">Course</label>
                        <select class="form-select" id="course" name="course" required>
                            <option value="">Select course</option>
                            <?php foreach ($courses as $course): ?>
                                <option value="<?= $course ?>"><?= $course ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="year" class="form-label">Year</label>
                        <select class="form-select" id="year" name="year" required>
                            <option value="">Select year</option>
                            <?php foreach ($years as $year): ?>
                                <option value="<?= $year ?>"><?= $year ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="gender" class="form-label">Gender</label>
                        <select class="form-select" id="gender" name="gender" required>
                            <option value="">Select gender</option>
                            <?php foreach ($genders as $gender): ?>
                                <option value="<?= $gender ?>"><?= $gender ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="submitBtn">Add Student</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
