<?php

require_once __DIR__ . '/Model.php';

class Allocated extends Model
{
    // Default academic session
    private const SESSION_ID = 1;


    // Get allocated books for students in a particular class
    public function getAll($classId)
    {
        $sql = "SELECT
                    allocated.student_id,
                    allocated.book_id,
                    allocated.created_at
                FROM allocated
                INNER JOIN students
                    ON allocated.student_id = students.id
                WHERE allocated.session_id = :session_id
                AND students.class_id = :class_id
                ORDER BY allocated.student_id ASC";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(
            ':session_id',
            self::SESSION_ID,
            PDO::PARAM_INT
        );

        $stmt->bindValue(
            ':class_id',
            (int) $classId,
            PDO::PARAM_INT
        );

        $stmt->execute();

        return $stmt->fetchAll();
    }


    // Check whether a book is already allocated to a student
    public function exists($bookId, $studentId)
    {
        $sql = "SELECT id
                FROM allocated
                WHERE session_id = ?
                AND book_id = ?
                AND student_id = ?
                LIMIT 1";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            self::SESSION_ID,
            $bookId,
            $studentId
        ]);

        return (bool) $stmt->fetch();
    }


    // Allocate a book to a student
    public function create($data)
    {
        $sql = "INSERT INTO allocated
                (session_id, book_id, student_id)
                VALUES (?, ?, ?)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            self::SESSION_ID,
            $data['book_id'],
            $data['student_id']
        ]);
    }


    // Remove a book allocation
    public function delete($bookId, $studentId)
    {
        $sql = "DELETE FROM allocated
                WHERE session_id = ?
                AND book_id = ?
                AND student_id = ?";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            self::SESSION_ID,
            $bookId,
            $studentId
        ]);
    }
}