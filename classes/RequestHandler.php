<?php

require_once __DIR__ . '/Student.php';

class RequestHandler
{
    private Student $student;

    public function __construct()
    {
        $this->student = new Student();
    }

    public function handle(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        $action = $_POST['action'] ?? '';

        $alert = match ($action) {
            'create' => $this->handleCreate(),
            'update' => $this->handleUpdate(),
            'delete' => $this->handleDelete(),
            default  => ['type' => 'danger', 'message' => 'Invalid action.'],
        };

        $_SESSION['flash'] = $alert;
        $this->redirect();
    }

    public function getFlash(): array
    {
        $flash = $_SESSION['flash'] ?? ['type' => '', 'message' => ''];
        unset($_SESSION['flash']);

        return $flash;
    }

    public function getStudents(): array
    {
        $search = trim($_GET['search'] ?? '');

        return $this->student->getAll($search);
    }

    public function getStudentForEdit(): ?array
    {
        $id = (int) ($_GET['edit'] ?? 0);

        if ($id <= 0) {
            return null;
        }

        return $this->student->getById($id);
    }

    private function handleCreate(): array
    {
        $data = $this->getFormData();

        if (!$this->validate($data)) {
            return ['type' => 'danger', 'message' => 'All fields are required.'];
        }

        if ($this->student->create($data)) {
            return ['type' => 'success', 'message' => 'Student added successfully.'];
        }

        return ['type' => 'danger', 'message' => 'Failed to add student.'];
    }

    private function handleUpdate(): array
    {
        $id = (int) ($_POST['id'] ?? 0);
        $data = $this->getFormData();

        if ($id <= 0 || !$this->validate($data)) {
            return ['type' => 'danger', 'message' => 'Invalid student data.'];
        }

        if ($this->student->update($id, $data)) {
            return ['type' => 'success', 'message' => 'Student updated successfully.'];
        }

        return ['type' => 'danger', 'message' => 'Failed to update student.'];
    }

    private function handleDelete(): array
    {
        $id = (int) ($_POST['id'] ?? 0);

        if ($id <= 0) {
            return ['type' => 'danger', 'message' => 'Invalid student ID.'];
        }

        if ($this->student->delete($id)) {
            return ['type' => 'success', 'message' => 'Student deleted successfully.'];
        }

        return ['type' => 'danger', 'message' => 'Failed to delete student.'];
    }

    private function getFormData(): array
    {
        return [
            'student_name' => trim($_POST['student_name'] ?? ''),
            'course'       => trim($_POST['course'] ?? ''),
            'year'         => trim($_POST['year'] ?? ''),
            'gender'       => trim($_POST['gender'] ?? ''),
        ];
    }

    private function validate(array $data): bool
    {
        return $data['student_name'] !== ''
            && $data['course'] !== ''
            && $data['year'] !== ''
            && $data['gender'] !== '';
    }

    private function redirect(): void
    {
        $search = trim($_GET['search'] ?? '');
        $url = 'index.php';

        if ($search !== '') {
            $url .= '?search=' . urlencode($search);
        }

        header('Location: ' . $url);
        exit;
    }
}
