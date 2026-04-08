<?php
session_start();
require '../config/db.php';

$id = $_GET['id'];

// Obtener libro
$stmt = $conn->prepare("SELECT book_id FROM transactions WHERE id=?");
$stmt->execute([$id]);
$book = $stmt->fetchColumn();

// Actualizar transacción
$conn->prepare("
    UPDATE transactions 
    SET status='devuelto', date_of_return=CURDATE()
    WHERE id=?
")->execute([$id]);

// Aumentar stock
$conn->prepare("UPDATE books SET quantity = quantity + 1 WHERE id=?")
     ->execute([$book]);

header("Location: transactions.php");