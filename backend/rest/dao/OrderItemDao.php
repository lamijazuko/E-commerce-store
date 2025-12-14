<?php
require_once 'BaseDao.php';

class OrderItemDao extends BaseDao {
    public function __construct() {
        parent::__construct('order_items', 'item_id');
    }
    
    /**
     * Get all items for a specific order
     */
    public function getByOrderId($order_id) {
        $stmt = $this->connection->prepare("SELECT * FROM order_items WHERE order_id = :order_id");
        $stmt->bindParam(':order_id', $order_id);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Add multiple order items at once
     */
    public function addItems($items) {
        if (empty($items) || !is_array($items)) {
            return [];
        }
        
        $addedItems = [];
        foreach ($items as $item) {
            $addedItems[] = $this->add($item);
        }
        return $addedItems;
    }
}

