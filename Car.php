<?php
class Car {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Получение списка авто с учетом фильтров
public function getCars($brand = '', $min_price = 0, $max_price = 99999999) {
    // Используем MIN(i.file_path), чтобы выбрать одну картинку для превью
    $query = "SELECT c.*, MIN(i.file_path) as file_path 
              FROM cars c 
              LEFT JOIN images i ON c.id = i.car_id 
              WHERE c.price >= :min_price AND c.price <= :max_price";
    
    if (!empty($brand)) {
        $query .= " AND c.brand = :brand";
    }
    
    // Группируем по ID машины, чтобы не было дублей
    $query .= " GROUP BY c.id ORDER BY c.created_at DESC";

    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(":min_price", $min_price);
    $stmt->bindParam(":max_price", $max_price);
    
    if (!empty($brand)) {
        $stmt->bindParam(":brand", $brand);
    }

    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
}
?>