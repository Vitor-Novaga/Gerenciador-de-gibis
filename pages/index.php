<?php
require_once '../includes/db_connection.php';
include '../includes/header.php';

// ===============================
// ADICIONAR GIBI
// ===============================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $personagem = trim($_POST['personagem']);
    $editora = trim($_POST['editora']);
    $numero = trim($_POST['numero']);

    // Campos obrigatórios
    if (!empty($personagem) && !empty($editora) && !empty($numero)) {
        $titulo = !empty($_POST['titulo']) ? trim($_POST['titulo']) : '';
        $ano = !empty($_POST['ano']) ? intval($_POST['ano']) : null;
        $observacoes = !empty($_POST['observacoes']) ? trim($_POST['observacoes']) : '';
        $possui = isset($_POST['possui']) ? 1 : 0;

        // 🔍 Verifica se já existe gibi igual
        $check_sql = "SELECT id FROM gibis 
                      WHERE personagem = '$personagem' 
                      AND editora = '$editora' 
                      AND numero = '$numero'";
        $check_result = $conn->query($check_sql);

        if ($check_result->num_rows > 0) {
            header("Location: index.php?msg=existe");
            exit;
        } else {
            $sql = "INSERT INTO gibis (personagem, titulo, editora, numero, ano, possui, observacoes)
                    VALUES ('$personagem', '$titulo', '$editora', '$numero', '$ano', '$possui', '$observacoes')";
            if ($conn->query($sql)) {
                header("Location: index.php?msg=sucesso");
                exit;
            } else {
                echo "<p style='color:red;'>Erro ao adicionar gibi: " . $conn->error . "</p>";
            }
        }
    } else {
        echo "<p style='color:red;'>Preencha os campos obrigatórios: personagem, editora e número.</p>";
    }
}

// ===============================
// LISTAR GIBIS
// ===============================
$sql = "SELECT * FROM gibis ORDER BY personagem ASC, numero ASC";
$result = $conn->query($sql);
?>

<div class="container">
    <h2>📚 Controle de Gibis</h2>

    <!-- Mensagens -->
    <?php if (isset($_GET['msg'])): ?>
        <?php if ($_GET['msg'] === 'sucesso'): ?>
            <div class="mensagem-sucesso" id="mensagem-sucesso">
                ✅ Gibi adicionado com sucesso!
            </div>
        <?php elseif ($_GET['msg'] === 'editado'): ?>
            <div class="mensagem-editado" id="mensagem-sucesso">
                ✏️ Gibi atualizado com sucesso!
            </div>
        <?php elseif ($_GET['msg'] === 'excluido'): ?>
            <div class="mensagem-excluido" id="mensagem-sucesso">
                🗑️ Gibi excluído com sucesso!
            </div>
        <?php elseif ($_GET['msg'] === 'existe'): ?>
            <div class="mensagem-aviso" id="mensagem-sucesso">
                ⚠️ Este gibi já está cadastrado!
            </div>
        <?php elseif ($_GET['msg'] === 'gerados'): ?>
            <div class="mensagem-sucesso" id="mensagem-sucesso">
                ⚙️ <?= $_GET['qt'] ?? 0 ?> edições foram geradas com sucesso!
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <!-- Formulário -->
    <form method="POST" class="formulario">
        <h3>➕ Adicionar Gibi</h3>

        <label>Personagem*:</label>
        <input type="text" name="personagem" required>

        <label>Editora*:</label>
        <input type="text" name="editora" required>

        <label>Número*:</label>
        <input type="number" name="numero" required>

        <label>Título:</label>
        <input type="text" name="titulo">

        <label>Ano:</label>
        <input type="number" name="ano">

        <label>Tenho?</label>
        <input type="checkbox" name="possui">

        <label>Observações:</label>
        <textarea name="observacoes"></textarea>

        <button type="submit">Adicionar</button>
        <a href="gerar_edicoes.php" class="botao">⚙️ Gerar Edições em Massa</a>
    </form>

    <!-- Tabela -->
    <h3>📖 Lista de Gibis</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Personagem</th>
                <th>Editora</th>
                <th>Número</th>
                <th>Título</th>
                <th>Ano</th>
                <th>Tenho?</th>
                <th>Observações</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['personagem']) ?></td>
                        <td><?= htmlspecialchars($row['editora']) ?></td>
                        <td><?= $row['numero'] ?></td>
                        <td><?= htmlspecialchars($row['titulo']) ?></td>
                        <td><?= $row['ano'] ?></td>
                        <td><?= $row['possui'] ? '✅' : '❌' ?></td>
                        <td><?= htmlspecialchars($row['observacoes']) ?></td>
                        <td>
                            <a href="editar.php?id=<?= $row['id'] ?>">✏️</a>
                            <a href="excluir.php?id=<?= $row['id'] ?>" onclick="return confirm('Tem certeza que deseja excluir este gibi?')">🗑️</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="9">Nenhum gibi cadastrado.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>
