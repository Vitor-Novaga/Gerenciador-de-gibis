<?php
require_once '../includes/db_connection.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $sql = "DELETE FROM gibis WHERE id = $id";
    if ($conn->query($sql)) {
        header("Location: index.php?msg=excluido");
        exit;
    } else {
        echo "<p style='color:red;'>Erro ao excluir gibi: " . $conn->error . "</p>";
    }
} else {
    header("Location: index.php");
    exit;
}
