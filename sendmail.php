<?php
// Configuração do e-mail do servidor
$to = "info@stick.ao"; // coloque aqui o e-mail que vai receber a mensagem

// Captura os dados do formulário
$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$message = $_POST['message'] ?? '';

// Validação simples
if(empty($name) || empty($email) || empty($message)){
    echo "Todos os campos são obrigatórios.";
    exit;
}

// Cabeçalhos do e-mail
$subject = "Nova mensagem do site de $name";
$headers = "From: $name <$email>\r\n";
$headers .= "Reply-To: $email\r\n";
$headers .= "Content-Type: text/html; charset=UTF-8\r\n";

// Corpo do e-mail
$body = "
<h3>Mensagem recebida do site</h3>
<p><strong>Nome:</strong> $name</p>
<p><strong>Email:</strong> $email</p>
<p><strong>Mensagem:</strong><br>$message</p>
";

// Enviar e-mail
if(mail($to, $subject, $body, $headers)){
    echo "success";
} else {
    echo "failed";
}
?>
