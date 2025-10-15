<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Cadastrar Cursos</title>
</head>
<body>

    <?php

require 'conexao.php';

if (isset($_POST["enviar"]) && $_SERVER["REQUEST_METHOD"] == "POST") {

    // htmlspecialchars() para evitar inserção de código e trim() para retirar espaços em branco nas laterais
    $curso =  htmlspecialchars(trim($_POST['nomeCurso']));
    $professor =  htmlspecialchars(trim($_POST['professor'])); 
    $horas = htmlspecialchars(trim($_POST['cargaHoraria']));
    $vagas = htmlspecialchars(trim($_POST['vagas']));
    $dt_inicio = htmlspecialchars(trim($_POST['dataInicio']));
    $dt_fim = htmlspecialchars(trim($_POST['dataFim']));


$stmt = mysqli_prepare($conexao, "INSERT INTO tb_curso (nm_curso, nm_professor, qtde_horas, qtde_vagas, dt_inicio, dt_fim) VALUES (?, ?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "ssiiss", $curso, $professor, $horas, $vagas, $dt_inicio, $dt_fim);

// executa a função dentro do if, e testa se ela foi executada com sucesso
if (mysqli_stmt_execute($stmt)) {
    echo "<div class='img-wrapper-2'>
                <h1>Sucesso!</h1>
               <img src='ishigami-5.gif'>
               <button class='visualizar_cursos' type='button' onclick=\"window.location.href='cadastro de curso.html'\">VOLTAR</button>
            </div>";
} else {
    echo "<div class='img-wrapper-2'>
                <h1>Ocorreu um erro!</h1>
               <img src='ishigami-5.gif'>
               <button class='visualizar_cursos' type='button' onclick=\"window.location.href='cadastro de curso.html'\">VOLTAR</button>
            </div>";
}


mysqli_stmt_close($stmt);
mysqli_close($conexao);

}


?>

</body>
</html>
