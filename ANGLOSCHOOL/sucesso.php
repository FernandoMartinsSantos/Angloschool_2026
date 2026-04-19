<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">

<head>

<link rel="shortcut icon" href="img/icon.png" type="image/png" />

<meta name="description" content="Angloschool Osasco - Cursos Técnicos Profissionalizantes é aqui na Angloschool!" />
<meta name="keywords" content="curso de informática, inglês, administração, crédito e cobrança, certificação Anbima Cpa 10 e Cpa 20, AutoCAD, Hardware, Office, Inglês infantil, Espanhol, Concurso Público, Web Design, Windows 7, técnicos, profissionalizantes, Osasco" />
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

<title>Angloschool Osasco - Cursos Técnicos e Profissionalizantes - A sua evolução!</title>

<link href="estilos.css" rel="stylesheet" type="text/css" media="screen"/>
<link href="estilosAUX.css" rel="stylesheet" type="text/css" media="screen"/>
<link rel="stylesheet" href="css/nivo_slider/default.css" type="text/css" media="screen" />
<link rel="stylesheet" href="css/nivo_slider/style.css" type="text/css" media="screen" />
<link rel="stylesheet" href="css/nivo_slider/nivo-slider.css" type="text/css" media="screen" />

<link rel="alternate" media="only screen and (max-width: 6400px)" href="http://http://m.localhost/projetos/ANGLOSCHOOL/mobile/index.html" >
<link rel = href "canonical" = "http://www.angloschool.com/mobile/index.html">

<script src="Scripts/swfobject_modified.js" type="text/javascript"></script>
<script type="text/javascript">var _siteRoot='sucesso.html',_root='sucesso.html';</script>
<script type="text/javascript" src="js/jquery.js"></script>
<script type="text/javascript" src="js/scripts.js"></script>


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
<label class="close"><center><b>Angloschool - Cursos técnicos e profissionalizantes!</b> Professores universitários e especialistas!<br>
</center></label><br /><br/>
<label class="popup_preto">
<b>Mensagem enviada com sucesso!</b></br> 
</b> <b>Em breve entraremos em contato! 2018</b></br></br></br>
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
falar com diretora Lúcia - Agende sua visita!</br>
</label>
</div>
<div id="mask">
</div>
</div>

<!-- ###################################################################################### -->
<!-- ###################################################################################### -->



<?php include("header.php"); ?>


<!-- ###################################################################### -->



<div id="conteudo">
<div id="boxInterno">
<div id="header">

  <?php include("banner-home.php"); ?>

<div id="destaque">
<!--
<p><img src="img/triangulo.png" width="10" height="10" alt="Triangulo Anglo" /> <span class="cursosDestaque">Conheça os cursos que estão em destaque na Angloschool:</span></p>
-->
<img src="img/index_a.jpg" />
</div>

<!-- ################################################################################################# -->
<div id="destaqueConteudo">
<!-- ################################################################################################# -->

<div id="box1"><img src="img/Winbg.png" width="250" height="240" /></div>
<div id="box2">
<div id="cursoDe">Curso de</div>
<div id="CursoTitulo"><a href="windows.php">Windows</a></div>
<div id="CursoDesc">
  <p><span class="corbrancatextocusos"><strong>Aprenda a usar o windows 10, o sistema operacional mais utilizado e torne-se gerente do seu micro!</strong></span></p>
</div>
</div>
<div id="box3">
<div id="cursoDe">Curso de</div>
<div id="CursoTitulo"><a href="hardware.php">Hardware</a></div>
<div id="CursoDesc">
<p class="corbrancatextocusos"><strong>Torne-se um técnico especialista em Montagem e Manutenção de computadores!</strong></p>
</div>
</div>
<div id="destaque">
<!--
<p><img src="img/triangulo.png" width="10" height="10" alt="Triangulo Anglo" /> <span class="cursosDestaque">Escolha o melhor curso para sua capacitação:</span></p>
-->
<img src="img/index_b.jpg" />
</div>
<div id="destaqueConteudo2">
<div id="Menorbox1">
<div id="CursoTitulo"><a href="ingles.php" class="titulos-studio">Inglês</a></div>
<div id="CursoDesc">
<p class="corbrancatextocusos">Aprenda a falar inglês e conquiste o grande sucesso e lideranças!</p>
<p class="corbrancatextocusos">Estamos preparando aulas especiais!</p>
</div>
</div>
<div id="Menorbox2">
<div id="CursoTitulo"><a href="espanhol.php" class="titulos-studio">Espanhol</a></div>
<div id="CursoDesc">
  <p class="corbrancatextocusos">Aprenda na Angloschool a segunda língua mais falada do mundo!</p>
  <p class="corbrancatextocusos">Aprenda espanhol para grandes cargos e maiores conquistas!</p>
</div>
</div>
<div id="Menorbox3">
  <div id="CursoTitulo"><a href="anbima.php" class="titulos-studio">Anbima</a></div>
<div class="corbrancatextocusos" id="CursoDesc">Curso de Certificação bancária CPA 10 e CPA 20 da Anbima com professor universitário especialista financeiro.<br />
Matricule-se já!</div>
</div>
</div>
<div id="destaqueConteudo2">
<div id="Menorbox4"> 
<div id="CursoTitulo"> <a href="publico.php" class="titulos-studio">Concurso Público</a></div>
<div id="CursoDesc">
  <p class="corbrancatextocusos">Prepare-se para os maiores concursos CRC, OAB, CRECI, P.Contábil</p>
  <p class="corbrancatextocusos">Seja um profissional qualificado e aprovado, para garantir o seu futuro!</p>
</div></div>
<div id="Menorbox5">
<div id="CursoTitulo"><a href="webdesign.php" class="titulos-studio">JAVA </a></div>
<div id="CursoDesc">
  <p class="corbrancatextocusos">Aprenda a criar sistemas java, programe com orientação a objeto e crie sistemas desktop com java, a linguagem mais popular do mundo!</p>
</div></div>
<div id="Menorbox6">
  <div id="CursoTitulo"><a href="webdesign.php" class="titulos-studio">Web Design</a></div>
<div class="salario" id="CursoDesc">
  <p>Aprenda a desenvolver websites com grande poder de interatividade em HTML5 e CSS3!</p>
  <p><a href="webdesign.html">T</a>rabalhe a sua criatividade com Photoshop e Corel Draw!</p>
</div>
</div>
</div>

<!-- ################################################################################################# -->
</div>
<marquee>
  ::.......Agende agora sua visita com a Angloschool pelo whatsApp! ::......Veja os melhores cursos para você!!......:: Novas turmas!!......:: 
  </marquee>
<!-- ################################################################################################# -->

<div class="centralizar-text" id="redesSociais">
<img src="img/index_c.jpg" />
</div>
<div class="cursosDestaque" id="viste">
 
 <?php include("likebox-facebook.php"); ?>
   
  <object id="FlashID" classid="clsid:D27CDB6E-AE6D-11cf-96B8-444553540000" width="450" height="400">
    <param name="movie" value="Flash/banner-HOME.swf" />
    <param name="quality" value="high" />
    <param name="wmode" value="opaque" />
    <param name="swfversion" value="6.0.65.0" />
  
    <param name="expressinstall" value="Scripts/expressInstall.swf" />
  
    <object type="application/x-shockwave-flash" data="Flash/banner-HOME.swf" width="450" height="400">
      <!--<![endif]-->
      <param name="quality" value="high" />
      <param name="wmode" value="opaque" />
      <param name="swfversion" value="6.0.65.0" />
      <param name="expressinstall" value="Scripts/expressInstall.swf" />
           <div>
          <p><a href="http://www.adobe.com/go/getflashplayer"><img src="http://www.adobe.com/images/shared/download_buttons/get_flash_player.gif" alt="Obter Adobe Flash player" width="112" height="33" /></a></p>
      </div>
      <!--[if !IE]>-->
    </object>
    <!--<![endif]-->
  </object>
</div>
  <div id="propag">
    <div id="titulopropg"><img src="img/index_c.jpg" width="900" height="38" /></div>
    <br/><br/><br/>
<div id="boxpropg">
  <img src="Flash/BANNER CONCURSO PUBLICO (3).gif" width="730" height="230" /> </div>
</div>
</div>
</div>


<?php include("footer.php"); ?>