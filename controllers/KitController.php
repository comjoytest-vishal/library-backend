<?php

require_once __DIR__ . '/../models/Kit.php';

class KitController
{
    private $kit;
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
        $this->kit = new Kit();
    }

    public function index()
    {
        return [
            'status' => true,
            'message' => 'Kit stock fetched successfully',
            'data' => $this->kit->getStock()
        ];
    }

    public function store(array $data)
    {
        $validation = $this->validateItems($data);
        if ($validation['error'] !== null) {
            http_response_code(400);

            return [
                'status' => false,
                'message' => $validation['error']
            ];
        }
        $items = $validation['items'];

        if (!$this->kit->addStock($items)) {
            http_response_code(500);

            return [
                'status' => false,
                'message' => 'Kit stock could not be saved'
            ];
        }

        return [
            'status' => true,
            'message' => 'Kit stock received successfully',
            'data' => $this->kit->getStock()
        ];
    }

    public function update(array $data)
    {
        $validation = $this->validateItems($data);
        if ($validation['error'] !== null) {
            http_response_code(400);

            return [
                'status' => false,
                'message' => $validation['error']
            ];
        }
        $items = $validation['items'];

        if (!$this->kit->replaceStock($items)) {
            http_response_code(500);

            return [
                'status' => false,
                'message' => 'Kit stock could not be updated'
            ];
        }

        return [
            'status' => true,
            'message' => 'Kit stock corrected successfully',
            'data' => $this->kit->getStock()
        ];
    }

    private function validateItems(array $data): array
    {
        $items = [];

        foreach (self::ITEM_FIELDS as $field) {
            if (!array_key_exists($field, $data)) {
                return [
                    'items' => null,
                    'error' => "The {$field} quantity is required"
                ];
            }

            $value = filter_var($data[$field], FILTER_VALIDATE_INT, [
                'options' => ['min_range' => 0]
            ]);
            if ($value === false) {
                return [
                    'items' => null,
                    'error' => "The {$field} quantity must be a non-negative whole number"
                ];
            }

            $items[$field] = $value;
        }

        return [
            'items' => $items,
            'error' => null
        ];
    }
}
