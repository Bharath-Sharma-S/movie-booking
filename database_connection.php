<?php 
try {
    $connect = new PDO("mysql:host=localhost;port=3307;dbname=moviebook", "root", "");
    echo "Connected successfully";
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>
