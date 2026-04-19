function validar(){
	var valido=false;
	
	with(document.form1){
		if (nome.value.length ==0){
			valido = false;
			nome.focus();
			alert ('Preenchimento do campo NOME é obrigatório');
			
		}else if(email.value.length ==0){
			valido = false;
			email.focus();
			alert('Preenchimento do campo Email é obrigatório');
			
			
		}else if(tel.value.length ==0){
			valido = false;
			tel.focus();
			alert('Preenchimento do campo TELEFONE é obrigatório');
			
		}else if(msg.value.length ==0){
			valido = false;
			msg.focus();
			alert('Escreva sua mensagem corretamente!');
			
		}else{
			valido = true;
			submit();
		}
		return valido;
	}
}