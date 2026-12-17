<?php

require_once __DIR__ . '/../models/KitDistribution.php';
require_once __DIR__ . '/../models/Kit.php';
require_once __DIR__ . '/../models/Student.php';

class KitDistributionController
{
    private $distribution;
    private $kit;
    private $student;

    private const ITEM_FIELDS = [
        'tupi_hijab',
        'id_card',
        'dairy',
        'socks',
        'dress',
        'bag',
        'notebook',
        'karate_dress'
    ];

    public function __construct()
    {
        $this->distribution = new KitDistribution();
        $this->kit = new Kit();
        $this->student = new Student();
    }

    public function index()
    {
        $classId = filter_input(INPUT_GET, 'class_id', FILTER_VALIDATE_INT);
        if ($classId === false || $classId === null || $classId < 1) {
            http_response_code(400);

            return [
                'status' => false,
                'message' => 'Valid class_id is required'
            ];
        }

        return [
            'status' => true,
            'message' => 'Kit distribution records fetched successfully',
            'data' => $this->distribution->getByClass($classId),
            'stock' => $this->kit->getStock()
        ];
    }

    public function store(array $data)
    {
        $studentId = filter_var($data['student_id'] ?? null, FILTER_VALIDATE_INT);
        if ($studentId === false || $studentId === null || $studentId < 1) {
            http_response_code(400);

            return [
                'status' => false,
                'message' => 'Valid student_id is required'
            ];
        }

        if (!$this->student->getById($studentId)) {
            http_response_code(404);

            return [
                'status' => false,
                'message' => 'Student not found'
            ];
        }

        $items = [];
        foreach (self::ITEM_FIELDS as $field) {
            if (!array_key_exists($field, $data)) {
                http_response_code(400);

                return [
                    'status' => false,
                    'message' => "The {$field} field is required"
                ];
            }

            $value = $data[$field];
            if (!is_bool($value) && !in_array($value, [0, 1, '0', '1'], true)) {
                http_response_code(400);

                return [
                    'status' => false,
                    'message' => "The {$field} field must be true or false"
                ];
            }

            $items[$field] = (int) (bool) $value;
        }

        $result = $this->distribution->saveForStudent($studentId, $items);
        if (!$result['status']) {
            http_response_code(409);

            return $result;
        }

        return [
            'status' => true,
            'message' => 'Kit distribution saved successfully',
            'data' => [
                'student_id' => $studentId,
                'items' => $items,
                'stock' => $this->kit->getStock()
            ]
        ];
    }
}
