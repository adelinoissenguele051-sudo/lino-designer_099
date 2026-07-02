<?php

$destino = "linodesign.ao@gmail.com";

$nome = isset($_POST['nome']) ? strip_tags(trim($_POST['nome'])) : '';
$empresa = isset($_POST['empresa']) ? strip_tags(trim($_POST['empresa'])) : '';
$telefone = isset($_POST['telefone']) ? strip_tags(trim($_POST['telefone'])) : '';
$email = isset($_POST['email']) ? filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL) : '';
$whatsapp = isset($_POST['whatsapp']) ? strip_tags(trim($_POST['whatsapp'])) : '';
$servico = isset($_POST['servico']) ? strip_tags(trim($_POST['servico'])) : '';
$descricao = isset($_POST['descricao']) ? strip_tags(trim($_POST['descricao'])) : '';

$assunto = "Novo Pedido - LINO Design";

$mensagem = "Novo pedido recebido.\n\n";
$mensagem .= "Nome: $nome\n";
$mensagem .= "Empresa: $empresa\n";
$mensagem .= "Telefone: $telefone\n";
$mensagem .= "Email: $email\n";
$mensagem .= "WhatsApp: $whatsapp\n";
$mensagem .= "Serviço: $servico\n\n";
$mensagem .= "Descrição:\n$descricao\n";

$cabecalho = "From: $email";

if (mail($destino, $assunto, $mensagem, $cabecalho)) {
    echo "<script>alert('Pedido enviado com sucesso!'); window.location='index.html';</script>";
} else {
    echo "<script>alert('Erro ao enviar.'); history.back();</script>";
}

?>