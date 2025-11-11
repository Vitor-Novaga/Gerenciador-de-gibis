<?php
require_once '../includes/db_connection.php';
include '../includes/header.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id']);

// Se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $personagem = $_POST['personagem'];
    $editora = $_POST['editora'];
    $numero = $_POST['numero'];
    $titulo = !empty($_POST['titulo']) ? $_POST['titulo'] : '';
    $ano = !empty($_POST['ano']) ? $_POST['ano'] : null;
    $observacoes = !empty($_POST['observacoes']) ? $_POST['observacoes'] : '';
    $possui = isset($_POST['possui']) ? 1 : 0;

    $sql = "UPDATE gibis 
            SET personagem='$personagem', editora='$editora', numero='$numero',
                titulo='$titulo', ano='$ano', possui='$possui', observacoes='$observacoes'
            WHERE id=$id";

    if ($conn->query($sql)) {
        header("Location: index.php?msg=editado");
        exit;
    } else {
        echo "<p style='color:red;'>Erro ao atualizar gibi: " . $conn->error . "</p>";
    }
}

// Buscar os dados atuais do gibi
$result = $conn->query("SELECT * FROM gibis WHERE id=$id");
if ($result->num_rows === 0) {
    echo "<p>Gibi não encontrado.</p>";
    include '../includes/footer.php';
    exit;
}

$gibi = $result->fetch_assoc();
?>

<h2>Editar Gibi</h2>

<form method="POST">
    <label>Personagem: *</label>
    <input type="text" name="personagem" value="<?= htmlspecialchars($gibi['personagem']) ?>" required>

    <label>Editora: *</label>
    <input type="text" name="editora" value="<?= htmlspecialchars($gibi['editora']) ?>" required>

    <label>Número: *</label>
    <input type="number" name="numero" value="<?= $gibi['numero'] ?>" required>

    <label>Título (opcional):</label>
    <input type="text" name="titulo" value="<?= htmlspecialchars($gibi['titulo']) ?>">

    <label>Ano (opcional):</label>
    <input type="number" name="ano" value="<?= $gibi['ano'] ?>">

    <label><input type="checkbox" name="possui" <?= $gibi['possui'] ? 'checked' : '' ?>> Já tenho este gibi</label>

    <label>Observações (opcional):</label>
    <textarea name="observacoes"><?= htmlspecialchars($gibi['observacoes']) ?></textarea>

    <button type="submit">Salvar Alterações</button>
    <a href="index.php" class="botao">Cancelar</a>
</form>

<?php include '../includes/footer.php'; ?>
    