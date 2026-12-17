<?php

require_once __DIR__ . '/Model.php';

class Kit extends Model
{
    public function getStock()
    {
        $sql = "SELECT
                    tupi_hijab,
                    id_card,
                    dairy,
                    socks,
                    dress,
                    bag,
                    notebook,
                    karate_dress,
                    updated_at
                FROM kit_stock
                WHERE id = 1";

        $stmt = $this->db->query($sql);
        $stock = $stmt->fetch();

        if (!$stock) {
            $this->db->exec("INSERT IGNORE INTO kit_stock (id) VALUES (1)");
            $stmt = $this->db->query($sql);
            $stock = $stmt->fetch();
        }

        return $stock ?: [
            'tupi_hijab' => 0,
            'id_card' => 0,
            'dairy' => 0,
            'socks' => 0,
            'dress' => 0,
            'bag' => 0,
            'notebook' => 0,
            'karate_dress' => 0,
            'updated_at' => null
        ];
    }

    public function addStock(array $items)
    {
        $sql = "INSERT INTO kit_stock
                    (id, tupi_hijab, id_card, dairy, socks, dress, bag, notebook, karate_dress)
                VALUES
                    (1, :tupi_hijab, :id_card, :dairy, :socks, :dress, :bag, :notebook, :karate_dress)
                ON DUPLICATE KEY UPDATE
                    tupi_hijab = tupi_hijab + VALUES(tupi_hijab),
                    id_card = id_card + VALUES(id_card),
                    dairy = dairy + VALUES(dairy),
                    socks = socks + VALUES(socks),
                    dress = dress + VALUES(dress),
                    bag = bag + VALUES(bag),
                    notebook = notebook + VALUES(notebook),
                    karate_dress = karate_dress + VALUES(karate_dress)";

        $stmt = $this->db->prepare($sql);

        foreach ($items as $field => $value) {
            $stmt->bindValue(':' . $field, $value, PDO::PARAM_INT);
        }

        return $stmt->execute();
    }

    public function replaceStock(array $items)
    {
        $sql = "INSERT INTO kit_stock
                    (id, tupi_hijab, id_card, dairy, socks, dress, bag, notebook, karate_dress)
                VALUES
                    (1, :tupi_hijab, :id_card, :dairy, :socks, :dress, :bag, :notebook, :karate_dress)
                ON DUPLICATE KEY UPDATE
                    tupi_hijab = VALUES(tupi_hijab),
                    id_card = VALUES(id_card),
                    dairy = VALUES(dairy),
                    socks = VALUES(socks),
                    dress = VALUES(dress),
                    bag = VALUES(bag),
                    notebook = VALUES(notebook),
                    karate_dress = VALUES(karate_dress)";

        $stmt = $this->db->prepare($sql);

        foreach ($items as $field => $value) {
            $stmt->bindValue(':' . $field, $value, PDO::PARAM_INT);
        }

        return $stmt->execute();
    }
}
