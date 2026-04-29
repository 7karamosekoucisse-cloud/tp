<?php
try {
    $pdo = new PDO('mysql:host=localhost;dbname=ism_iagea', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed : " . $e->getMessage());
}
?>