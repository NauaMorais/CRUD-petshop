<?php include "db.php"; include "header.php"; ?>

<div class="container">
<h2>Cadastrar Novo Pet</h2>

<form method="POST">
    <input type="text" name="nome" placeholder="Nome do Pet" required>
    <input type="text" name="especie" placeholder="Espécie (ex: Cachorro, Gato...)" required>
    <input type="number" name="idade" placeholder="Idade em anos" required>
    <input type="text" name="dono" placeholder="Nome do Dono" required>
    <button type="submit">Salvar Pet</button>
</form>
</div>

<?php
if($_POST){
    $sql = "INSERT INTO pets (nome, especie, idade, dono) VALUES (
        '{$_POST['nome']}',
        '{$_POST['especie']}',
        {$_POST['idade']},
        '{$_POST['dono']}'
    )";

    if ($conn->query($sql)) {
        echo "<script>alert('Pet cadastrado com sucesso!'); location.href='index.php';</script>";
    } else {
        echo "Erro: " . $conn->error;
    }
}
?>
