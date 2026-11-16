
<?php

require_once __DIR__ . '/database.php';

try {
    $stmt = $pdo->query('SELECT current_database() AS database_name');

    $result = $stmt->fetch();

    echo "CampusPulse database connection successful!\n";
    echo "Connected database: " . $result['database_name'];

} catch (PDOException $e) {
    echo "Database test failed: " . $e->getMessage();
}
