<?php include "db.php"; ?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Cadastro de Animais</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: #f6f7fb;
        margin: 0;
        padding: 20px;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    h2 {
        margin-bottom: 20px;
        color: #333;
    }

    .top-bar {
        display: flex;
        gap: 10px;
        margin-bottom: 25px;
    }

    input[type="text"] {
        height: 40px;
        width: 250px;
        padding: 0 10px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 15px;
    }

    button, a.button {
        height: 40px;
        background: #007bff;
        border: none;
        color: white;
        padding: 0 20px;
        border-radius: 6px;
        font-size: 15px;
        cursor: pointer;
        transition: 0.3s;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    button:hover, a.button:hover {
        background: #0056b3;
    }

    table {
        border-collapse: collapse;
        width: 90%;
        max-width: 700px;
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 0 8px rgba(0,0,0,0.1);
    }

    th, td {
        text-align: left;
        padding: 12px;
        border-bottom: 1px solid #eee;
    }

    th {
        background: #007bff;
        color: white;
    }

    tr:hover {
        background: #f1f1f1;
    }

    .actions a {
        margin-right: 8px;
        text-decoration: none;
        color: #007bff;
    }

    .actions a:hover {
        text-decoration: underline;
    }
</style>
</head>
<body>

<h2>Animais Cadastrados</h2>

<div class="top-bar">
    <form method="GET" style="display:flex; gap:10px;">
        <input type="text" name="busca" placeholder="Buscar por nome..." value="<?= isset($_GET['busca']) ? $_GET['busca'] : '' ?>">
        <button type="submit">Buscar</button>
    </form>
    <a href="create.php" class="button">Cadastrar Novo</a>
</div>

<table>
<tr>
<th>ID</th>
<th>Nome</th>
<th>Espécie</th>
<th>Idade</th>
<th>Dono</th>
<th>Ações</th>
</tr>

<?php
$busca = isset($_GET['busca']) ? $_GET['busca'] : '';
$sql = "SELECT * FROM pets";

if(!empty($busca)){
    $sql .= " WHERE nome LIKE '%$busca%'";
}

$result = $conn->query($sql);

if ($result->num_rows > 0):
    while($row = $result->fetch_assoc()):
?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= htmlspecialchars($row['nome']) ?></td>
<td><?= htmlspecialchars($row['especie']) ?></td>
<td><?= htmlspecialchars($row['idade']) ?></td>
<td><?= htmlspecialchars($row['dono']) ?></td>

<td class="actions">
    <a href="edit.php?id=<?= $row['id'] ?>">Editar</a> |
    <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</a>
</td>
</tr>
<?php
    endwhile;
else:
?>
<tr><td colspan="5" style="text-align:center; color:#999;">Nenhum registro encontrado.</td></tr>
<?php endif; ?>
</table>

<?php
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $conn->query("DELETE FROM pets WHERE id=$id");
    header("Location: index.php");
}
?>

</body>
</html>
