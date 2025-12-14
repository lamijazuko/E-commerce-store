<?php
require_once 'backend/rest/config.php';

try {
    $connection = new PDO(
        "mysql:host=" . Config::DB_HOST() . ";dbname=" . Config::DB_NAME() . ";port=" . Config::DB_PORT(),
        Config::DB_USER(),
        Config::DB_PASSWORD(),
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
    
    // Check if table exists
    $stmt = $connection->query("SHOW TABLES LIKE 'Order_Items'");
    $tableExists = $stmt->rowCount() > 0;
    
    if ($tableExists) {
        echo "✅ Order_Items table exists!\n\n";
        
        // Show table structure
        $stmt = $connection->query("DESCRIBE Order_Items");
        $columns = $stmt->fetchAll();
        
        echo "Table Structure:\n";
        echo str_repeat("-", 60) . "\n";
        printf("%-20s %-20s %-10s %-10s\n", "Field", "Type", "Null", "Key");
        echo str_repeat("-", 60) . "\n";
        foreach ($columns as $col) {
            printf("%-20s %-20s %-10s %-10s\n", 
                $col['Field'], 
                $col['Type'], 
                $col['Null'], 
                $col['Key']
            );
        }
        echo str_repeat("-", 60) . "\n";
    } else {
        echo "❌ Order_Items table does NOT exist!\n";
        echo "Please run the SQL file manually.\n";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

