<!-- ###################################################################################### -->
<!-- inicio popup jquery -->
<script type="text/javascript">
$(document).ready(function() {
var id = "#dialog";
var maskHeight = $(document).height();
var maskWidth = $(window).width();
$('#mask').css({'width':maskWidth,'height':maskHeight});
$('#mask').fadeIn(500);	
$('#mask').fadeTo("slow",0.8);	
//Get the window height and width
var winH = $(window).height();
var winW = $(window).width();
$(id).css('top',  winH/2-$(id).height()/2);
$(id).css('left', winW/2-$(id).width()/2);
$(id).fadeIn(500);
$('.window .close').click(function (e) {
e.preventDefault();
$('#mask').hide();
$('.window').hide();
});
$('#mask').click(function () {
$(this).hide();
$('.window').hide();
});
});
</script>
<style type="text/css">
#mask {position:absolute;left:0;top:0;z-index:9000;background-color:#000;display:none;}
#boxes .window {position:absolute;left:0;top:0;width:440px;height:200px;display:none;
z-index:9999;padding:20px;}
#boxes #dialog {width:400px;height:650px;padding:10px;background-color: #FFC;}
.close{display:block;text-align:right; color:#000;}
.popup_preto{ color:#000;}
.popup_vermelho{
	color:#F00;
}
.popup_azul{
	color: #00009C;
}
.centralizar-text {
	text-align: center;
}
.corbrancatextocusos {
	color: #FFF;
}
body,td,th {
	font-style: normal;
}
</style>
<!-- fim popup jquery -->
</head>
<body>
<div id="geral">

<!-- ###################################################################################### -->

<div id="boxes">
<div id="dialog" class="window">
<label class="close">Fechar [X]</label><br /><br/>
<img src="img/logo.png" width="130" height="130" />
<label class="close"><center><b>Angloschool 2018 - Cursos técnicos e preparatórios!</b> Professores universitários e especialistas!<br>Profissionais Qualificados e referencia de mercado!<br/></center></label><br />
<label class="popup_preto">ESTAMOS ABRINDO NOVAS TURMAS CRC 19/10/2018!</br> 
<br/>PREPARATÓRIOS: <b> CRC - OAB & CRECI <br/><b> PREPARATÓRIO PARA <b>PERITO CONTÁBIL</b><br /><br>
</b><b>SUPLETIVO ENSINO FUNDAMENTAL E MÉDIO</b></br>
</b><b>CERTIFICAÇÃO BANCÁRIA ANBIMA CPA 10/20</b></br>
<br/></b> CURSO DE <b>JAVA & PHP - temos: ADMINISTRAÇÃO</b></br>
</b> CURSO DE <b>PHOTOSHOP & COREL DRAW</b></br>
<br/></b>Descontos exclusivos aqui no centro de Osasco agora! 
<br><b>Atrás do shopping Osasco Plazza!</b></br>
</label>
<br /><br />

<label class="popup_vermelho">
MÁTRICULE-SE JÁ E GARANTA SUA VAGA</br>
ÁS VAGAS SÃO LIMITADAS!!
</label>
<br /><br />
<label class="popup_azul">
Ligue agora: 3447-1569 / whatsApp: 98209-9023
</label>
<br /><br />
<label class="popup_vermelho">
falar com diretora Lúcia - Agende sua visita! tks</br>
</label>
</div>
<div id="mask">
</div>
</div>

<!-- ###################################################################################### -->
<!-- ###################################################################################### -->
