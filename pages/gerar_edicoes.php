<?php
require_once '../includes/db_connection.php';
include '../includes/header.php';

// Quando o formulário for enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $personagem = trim($_POST['personagem']);
    $editora = trim($_POST['editora']);
    $quantidade = intval($_POST['quantidade']);

    if ($personagem && $editora && $quantidade > 0) {
        $inseridos = 0;
        for ($i = 1; $i <= $quantidade; $i++) {
            // Verifica se já existe essa edição
            $check = $conn->query("SELECT id FROM gibis 
                                   WHERE personagem='$personagem' 
                                   AND editora='$editora' 
                                   AND numero='$i'");

            if ($check->num_rows === 0) {
                $conn->query("INSERT INTO gibis (personagem, editora, numero, possui) 
                              VALUES ('$personagem', '$editora', '$i', 0)");
                $inseridos++;
            }
        }

        header("Location: index.php?msg=gerados&qt=$inseridos");
        exit;
    } else {
        echo "<p style='color:red;'>Preencha todos os campos corretamente!</p>";
    }
}
?>

<h2>Gerar Edições em Massa</h2>

<form method="POST" class="filtros">
    <label>Personagem:</label>
    <input type="text" name="personagem" required>

    <label>Editora:</label>
    <input type="text" name="editora" required>

    <label>Quantidade de edições:</label>
    <input type="number" name="quantidade" min="1" required>

    <button type="submit">⚙️ Gerar Edições</button>
    <a href="index.php" class="botao">Voltar</a>
</form>

<?php include '../includes/footer.php'; ?>
