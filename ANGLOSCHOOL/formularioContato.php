<?php
$recipient = "fernandomartins8@outlook.com";
$subject = "Contato do Site Angloschool";
$msg = 
"\n\nNome: ".$_POST["nome"].
"\n\nTelefone:".$_POST["tel"].
"\n\nE-mail:".$_POST["email"].
"\n\nMensagem: ".$_POST["msg"].


$mailheaders = "Angloschool Website";

mail("$recipient", "$subject", "$msg", "$mailheaders");

// Exibe na tela a mensagem de sucesso, e depois redireciona devolta para a página de contato.
  
echo "<meta http-equiv='refresh' content='2;URL=sucesso.php'>";

?>
