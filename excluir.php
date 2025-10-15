<?php

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["id_curso"])) {

    require 'conexao.php';
    $id = $_POST["id_curso"];

    $stmt = mysqli_prepare($conexao, "DELETE FROM tb_curso WHERE id_curso = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
    echo "Curso excluído com sucesso!";
} else {
    echo "Erro ao excluir curso: " . mysqli_stmt_error($stmt); // Se ocorreu um erro, mysqli_stmt_error() retorna uma mensagem descritiva do erro
}

mysqli_stmt_close($stmt);
mysqli_close($conexao);

header("Location: visualizar.php");
}

?>