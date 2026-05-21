<?php
$senha_pura = '123456';

// Gera a senha criptografada de forma segura
$senha_criptografada = password_hash($senha_pura, PASSWORD_DEFAULT);

echo "Copie este código para salvar no banco de dados:<br>";
echo $senha_criptografada;
