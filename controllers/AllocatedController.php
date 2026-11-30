
<?php

require_once __DIR__ . '/../models/Allocated.php';
require_once __DIR__ . '/../models/Book.php';
require_once __DIR__ . '/../models/Student.php';

class AllocatedController
{
    private $allocated;
    private $book;
    private $student;

    public function __construct()
    {
        $this->allocated = new Allocated();
        $this->book = new Book();
        $this->student = new Student();
    }


    // GET: Get allocated books for students in a class
    public function index()
    {
        // Get class_id parameter
        $classId = filter_input(INPUT_GET, 'class_id', FILTER_VALIDATE_INT);

        // Validate class_id
        if ($classId === false || $classId === null || $classId < 1) {
            return [
                'status' => false,
                'message' => 'Valid class_id is required'
            ];
        }

        // Fetch allocations
        $allocations = $this->allocated->getAll($classId);

        return [
            'status' => true,
            'message' => 'Allocation records fetched successfully',
            'data' => $allocations
        ];
    }


    // POST: Allocate a book to a student
    public function store($data)
    {
        // Validate book_id
        $bookId = filter_var(
            $data['book_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($bookId === false || $bookId === null || $bookId < 1) {
            return [
                'status' => false,
                'message' => 'Valid book_id is required'
            ];
        }

        // Validate student_id
        $studentId = filter_var(
            $data['student_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($studentId === false || $studentId === null || $studentId < 1) {
            return [
                'status' => false,
                'message' => 'Valid student_id is required'
            ];
        }

        // Check whether book exists
        $existingBook = $this->book->getById($bookId);

        if (!$existingBook) {
            return [
                'status' => false,
                'message' => 'Book not found'
            ];
        }

        // Check whether student exists
        $existingStudent = $this->student->getById($studentId);

        if (!$existingStudent) {
            return [
                'status' => false,
                'message' => 'Student not found'
            ];
        }

        // Check whether book and student belong to the same class
        if ($existingBook['class_id'] != $existingStudent['class_id']) {
            return [
                'status' => false,
                'message' => 'This book does not belong to the student\'s class'
            ];
        }

        // Check whether allocation already exists
        if ($this->allocated->exists($bookId, $studentId)) {
            return [
                'status' => false,
                'message' => 'This book is already allocated to this student'
            ];
        }

        // Create allocation
        $created = $this->allocated->create([
            'book_id' => $bookId,
            'student_id' => $studentId
        ]);

        if (!$created) {
            return [
                'status' => false,
                'message' => 'Book allocation failed'
            ];
        }

        return [
            'status' => true,
            'message' => 'Book allocated successfully',
            'data' => [
                'book_id' => $bookId,
                'student_id' => $studentId
            ]
        ];
    }


    // DELETE: Remove a book allocation
    public function destroy($data)
    {
        // Validate book_id
        $bookId = filter_var(
            $data['book_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($bookId === false || $bookId === null || $bookId < 1) {
            return [
                'status' => false,
                'message' => 'Valid book_id is required'
            ];
        }

        // Validate student_id
        $studentId = filter_var(
            $data['student_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($studentId === false || $studentId === null || $studentId < 1) {
            return [
                'status' => false,
                'message' => 'Valid student_id is required'
            ];
        }

        // Check whether allocation exists
        if (!$this->allocated->exists($bookId, $studentId)) {
            return [
                'status' => false,
                'message' => 'Book allocation not found'
            ];
        }

        // Delete allocation
        $deleted = $this->allocated->delete($bookId, $studentId);

        if (!$deleted) {
            return [
                'status' => false,
                'message' => 'Book allocation deletion failed'
            ];
        }

        return [
            'status' => true,
            'message' => 'Book allocation removed successfully',
            'data' => [
                'book_id' => $bookId,
                'student_id' => $studentId
            ]
        ];
    }
}
