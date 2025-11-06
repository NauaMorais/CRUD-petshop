<?php include "db.php"; include "header.php"; ?>

<?php
$id = $_GET['id'];
$pet = $conn->query("SELECT * FROM pets WHERE id=$id")->fetch_assoc();
?>

<div class="container">
<h2>Editar Pet</h2>

<form method="POST">
    <input type="text" name="nome" value="<?= $pet['nome'] ?>" required>
    <input type="text" name="especie" value="<?= $pet['especie'] ?>" required>
    <input type="number" name="idade" value="<?= $pet['idade'] ?>" required>
    <input type="text" name="dono" value="<?= $pet['dono'] ?>" required>
    <button type="submit">Salvar Alterações</button>
</form>
</div>

<?php
if($_POST){
    $sql = "UPDATE pets SET 
        nome='{$_POST['nome']}',
        especie='{$_POST['especie']}',
        idade={$_POST['idade']},
        dono='{$_POST['dono']}'
        WHERE id=$id";

    if($conn->query($sql)){
        echo "<script>alert('Pet atualizado!'); location.href='index.php';</script>";
    } else {
        echo "Erro: ".$conn->error;
    }
}
?>
