<?php
// Configurações do Banco de Dados
$host = 'localhost';
$dbname = 'calendario_eventos';
$user = 'root'; // Usuário padrão do XAMPP/WAMP
$pass = 'alunolab';     // Deixe em branco se não tiver senha, ou coloque sua senha aqui

try {
    // Tenta criar a conexão
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    
    // Configura o PDO para mostrar os erros caso algo dê errado
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // A variável $erroBanco fica vazia se der tudo certo
    $erroBanco = ""; 
    
} catch (PDOException $e) {
    // Se der erro, captura a mensagem
    $erroBanco = "Erro ao conectar no banco: " . $e->getMessage();
    $pdo = null;
}
?>