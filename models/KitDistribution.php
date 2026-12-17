<?php

require_once __DIR__ . '/Model.php';

class KitDistribution extends Model
{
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

    public function getByClass($classId)
    {
        $fields = implode(
            ",\n",
            array_map(
                function ($field) {
                    return "COALESCE(student_kits.{$field}, 0) AS {$field}";
                },
                self::ITEM_FIELDS
            )
        );

        $sql = "SELECT
                    students.id AS student_id,
                    students.name,
                    students.roll,
                    students.class_id,
                    {$fields}
                FROM students
                LEFT JOIN student_kits
                    ON student_kits.student_id = students.id
                WHERE students.class_id = :class_id
                ORDER BY CAST(students.roll AS UNSIGNED) ASC, students.name ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':class_id', (int) $classId, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function saveForStudent($studentId, array $items)
    {
        $this->db->beginTransaction();

        try {
            $this->db->exec("INSERT IGNORE INTO kit_stock (id) VALUES (1)");

            $stockFields = implode(', ', self::ITEM_FIELDS);
            $stockStatement = $this->db->query(
                "SELECT {$stockFields} FROM kit_stock WHERE id = 1 FOR UPDATE"
            );
            $stock = $stockStatement->fetch();

            $studentStatement = $this->db->prepare(
                "SELECT {$stockFields} FROM student_kits WHERE student_id = :student_id FOR UPDATE"
            );
            $studentStatement->execute([':student_id' => (int) $studentId]);
            $savedItems = $studentStatement->fetch() ?: array_fill_keys(self::ITEM_FIELDS, 0);

            $stockChanges = [];
            foreach (self::ITEM_FIELDS as $field) {
                $difference = $items[$field] - (int) $savedItems[$field];
                if ($difference > 0 && (int) $stock[$field] < $difference) {
                    $this->db->rollBack();

                    return [
                        'status' => false,
                        'message' => "Not enough {$field} stock available"
                    ];
                }

                $stockChanges[$field] = -$difference;
            }

            $setStock = implode(
                ', ',
                array_map(
                    function ($field) {
                        return "{$field} = {$field} + :{$field}";
                    },
                    self::ITEM_FIELDS
                )
            );
            $stockUpdate = $this->db->prepare(
                "UPDATE kit_stock SET {$setStock} WHERE id = 1"
            );
            foreach ($stockChanges as $field => $difference) {
                $stockUpdate->bindValue(':' . $field, $difference, PDO::PARAM_INT);
            }
            $stockUpdate->execute();

            $columns = implode(', ', self::ITEM_FIELDS);
            $placeholders = implode(
                ', ',
                array_map(
                    function ($field) {
                        return ':' . $field;
                    },
                    self::ITEM_FIELDS
                )
            );
            $updates = implode(
                ', ',
                array_map(
                    function ($field) {
                        return "{$field} = VALUES({$field})";
                    },
                    self::ITEM_FIELDS
                )
            );
            $saveStudent = $this->db->prepare(
                "INSERT INTO student_kits (student_id, {$columns})
                VALUES (:student_id, {$placeholders})
                ON DUPLICATE KEY UPDATE {$updates}"
            );
            $saveStudent->bindValue(':student_id', (int) $studentId, PDO::PARAM_INT);
            foreach ($items as $field => $value) {
                $saveStudent->bindValue(':' . $field, $value, PDO::PARAM_INT);
            }
            $saveStudent->execute();

            $this->db->commit();

            return ['status' => true];
        } catch (Throwable $error) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $error;
        }
    }
}
