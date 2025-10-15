<?php

// ordem: host, usuário, senha, nome do banco de dados (esquema).
// root é o usuário administrador padrão do MySQL, criado automaticamente quando o MySQL é instalado
// a senha padrão é vazia
$conexao = mysqli_connect("localhost", "root", "", "cursos");

// retorna uma mensagem de erro caso a conexão tenha falhado
if (mysqli_connect_error()) {
    echo "Falha na conexão: " . mysqli_connect_error();
}

?>