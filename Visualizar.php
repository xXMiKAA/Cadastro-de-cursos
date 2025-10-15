<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Visualizar Cursos</title>
</head>
<body>
    
  <?php 
    require 'conexao.php';

    $resultado = mysqli_query($conexao, "SELECT id_curso, nm_curso, nm_professor, qtde_horas, qtde_vagas, dt_inicio, dt_fim FROM tb_curso");
    $num_rows = mysqli_num_rows($resultado);

    
    if ($num_rows > 0) {

        echo "<table>
                <thead>
                   <tr>
                     <th>Curso</th>
                     <th>Professor</th>
                     <th>Horas</th>
                     <th>Vagas</th>
                     <th>Data de Início</th>
                     <th>Data de Fim</th>
                     <th>💜</th>
                  </tr>
               </thead>";
        
        echo "<tbody>";

        // MYSQLI_ASSOC: Ela indica que mysqli_fetch_array() deve retornar apenas um array associativo
        // mysqli_fetch_array() pode retornar arrays associativos e numéricos. MYSQLI_BOTH (padrão)
        while ($linha = mysqli_fetch_array($resultado, MYSQLI_ASSOC)) {
            echo "<tr>
                    <td>{$linha['nm_curso']}</td>
                    <td>{$linha['nm_professor']}</td>
                    <td>{$linha['qtde_horas']}</td>
                    <td>{$linha['qtde_vagas']}</td>
                    <td>{$linha['dt_inicio']}</td>
                    <td>{$linha['dt_fim']}</td>
                    <td> 
                        <form action='excluir.php' method='post'>
                           <input type='hidden' name='id_curso' value='{$linha['id_curso']}'>
                           <button type='submit' class='excluir'>EXCLUIR</button>
                        </form>    
                    </td>
                 </tr>";
        }

       echo "</tbody>";
       echo "</table>";

       echo "<div class='img-wrapper-2'>
               <button class='visualizar_cursos' type='button' onclick=\"window.location.href='cadastro de curso.html'\">VOLTAR</button>
            </div>
            
            <img class='I-wanna-die' src='yu ishigami.webp'>";
    } else {
      echo "<div class='img-wrapper-2'>
                <h1>Não há cursos cadastrados!</h1>
               <img src='ishigami-5.gif'>
               <button class='visualizar_cursos' type='button' onclick=\"window.location.href='cadastro de curso.html'\">VOLTAR</button>
            </div>";
    }
  
  ?>

</body>
</html>


