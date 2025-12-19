<?php
try {
    $db_connect = new PDO('mysql:host=mysql;dbname=WORKSHOP', 'root', 'SoufyanBackendProject$');
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}

?>