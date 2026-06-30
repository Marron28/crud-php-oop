<?php

require_once __DIR__ . '/Database.php';

class Student
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getAll(string $search = ''): array
    {
        $sql = 'SELECT * FROM student';
        $params = [];

        if ($search !== '') {
            $sql .= ' WHERE student_name LIKE :search_name
                      OR course LIKE :search_course
                      OR year LIKE :search_year
                      OR gender LIKE :search_gender';
            $like = '%' . $search . '%';
            $params = [
                'search_name'   => $like,
                'search_course' => $like,
                'search_year'   => $like,
                'search_gender' => $like,
            ];
        }

        $sql .= ' ORDER BY id DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM student WHERE id = :id');
        $stmt->execute(['id' => $id]);

        $student = $stmt->fetch();

        return $student ?: null;
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO student (student_name, course, year, gender)
             VALUES (:student_name, :course, :year, :gender)'
        );

        return $stmt->execute([
            'student_name' => $data['student_name'],
            'course'       => $data['course'],
            'year'         => $data['year'],
            'gender'       => $data['gender'],
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE student
             SET student_name = :student_name,
                 course = :course,
                 year = :year,
                 gender = :gender,
                 updated_at = CURRENT_TIMESTAMP
             WHERE id = :id'
        );

        return $stmt->execute([
            'id'           => $id,
            'student_name' => $data['student_name'],
            'course'       => $data['course'],
            'year'         => $data['year'],
            'gender'       => $data['gender'],
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM student WHERE id = :id');

        return $stmt->execute(['id' => $id]);
    }
}
