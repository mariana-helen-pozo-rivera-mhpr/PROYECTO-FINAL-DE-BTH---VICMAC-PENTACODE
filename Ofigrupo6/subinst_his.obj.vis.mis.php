<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Historia y objetivo de nuestra institución</title>
<link href="https://fonts.googleapis.com/css2?family=Cinzel&family=Lora&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body{
  margin:0;
  background-color:#420000;
  font-family:'Lora', serif;
  color:#0c0000;
}
.titulo-institucion{
  font-family:'Cinzel', serif;
  text-align:center;
  font-size:2rem;
  margin:25px 0 20px 0;
  letter-spacing:2px;
  color:#fff;
  position:relative;
}
.titulo-institucion::after{
  content:"";
  display:block;
  width:60px;
  height:4px;
  background:white;
  margin:8px auto 0;
  border-radius:2px;
  animation:slideIn 1s ease forwards;
}
@keyframes slideIn{
  from{width:0;opacity:0;}
  to{width:60px;opacity:1;}
}
.contenedor-principal{
  display:flex;
  flex-direction:column;
  gap:20px;
  padding:15px;
}
.fila-seccion{
  display:flex;
  flex-direction:column;
  gap:15px;
}
.seccion-contenido{
  background:#d1c8c1;
  border-radius:12px;
  padding:12px;
  box-shadow:4px 4px 10px rgba(0,0,0,0.5);
  transition:0.3s ease;
  animation:entradaSeccion 0.8s ease-in;
}
.seccion-contenido:hover{
  transform:scale(1.02);
  box-shadow:6px 6px 10px rgba(0,0,0,0.5);
  background:#d1c8c1d8;
  z-index:9;
}
.titulo-contenido{
  margin-top:0;
  margin-bottom:10px;
  font-size:22px;
  font-weight:600;
  text-align:center;
  font-family:'Cinzel', serif;
}
.texto-contenido{
  margin:0 0 8px 0;
  text-align:justify;
  font-size:15px;
  line-height:1.5;
}
.imagen-contenido{
  width:100%;
  height:200px;
  object-fit:cover;
  border-radius:10px;
  display:block;
  box-shadow:3px 3px 8px rgba(0,0,0,0.4);
}
@keyframes entradaSeccion{
  0%{opacity:0; transform:translateY(10px) scale(0.8);}
  50%{opacity:0.5; transform:translateY(5px) scale(1.02);}
  100%{opacity:1; transform:translateY(0) scale(1);}
}

@media (max-width:768px){
  .titulo-institucion{font-size:1.7rem;}
  .titulo-contenido{font-size:18px;}
  .texto-contenido{font-size:14px;}
  .seccion-contenido{padding:10px;}
  .fila-seccion{flex-direction:column;}
  .imagen-contenido{height:150px;}
  .contenedor-principal{
    padding:10px;
  } 
}
</style>
</head>

<body>
<?php include 'cabeceraprincipal.php'; ?>

<h1 class="titulo-institucion">NUESTRA INSTITUCIÓN</h1>

<main class="contenedor-principal">
  <div class="fila-seccion">
    <section class="seccion-contenido">
      <h2 class="titulo-contenido">Historia</h2>
      <p class="texto-contenido">El establecimiento fue creado y fundado el 23 de junio de 1972 a consecuencia del constante crecimiento escolar de niñas y niños en la región; fundación que se realizó bajo el cargo del Director Lucio García y el profesor Mario Rivera Soria, a la fecha cuenta con 53 años de servicio a la niñez y juventud de la región del Distrito Escolar de Vinto.</p>
      <p class="texto-contenido">Con el paso del tiempo surgió la necesidad de ampliar el nivel secundario, necesario para la continuidad de estudios de los estudiantes de primaria. En 2015, gracias al apoyo de las autoridades, se consolidó la ampliación del nivel secundario cuya resolución ministerial salió el 24 de agosto de 2015, permitiendo el funcionamiento de los niveles inicial, primario y secundario.</p>
      <p class="texto-contenido">Actualmente, la Unidad Educativa THIOMOCO cuenta con 720 estudiantes distribuidos en los tres niveles, 1 directora, 36 maestros, 1 secretaria y 1 portera. La creación de esta institución se debió específicamente a la necesidad de la población rural del Cantón Machajmarca, que cada año ve el crecimiento poblacional en sus diferentes niveles.</p>
    </section>
    <section class="seccion-contenido">
      <img src="img/IMG-20250729-WA0028.jpg" class="imagen-contenido" alt="Imagen Historia">
    </section>
  </div>
  <div class="fila-seccion">
    <section class="seccion-contenido">
      <h2 class="titulo-contenido">Objetivo</h2>
      <p class="texto-contenido">Desarrollar condiciones educativas de infraestructura y equipamiento accesibles, a los procesos educativos y gestión pedagógica institucional, acordes al Modelo Educativo Socio Comunitario Productivo, que contribuyan a una educación de calidad y desarrollo integral de las personas en toda la comunidad educativa.</p>
    </section>
    <section class="seccion-contenido">
      <img src="img/IMG-20250729-WA0020.jpg" class="imagen-contenido" alt="Imagen Objetivo">
    </section>
  </div>
  <div class="fila-seccion">
    <section class="seccion-contenido">
      <h2 class="titulo-contenido">Misión</h2>
      <p class="texto-contenido">Desarrollar el Modelo Socio Comunitario Productivo de la Nueva Ley Educativa 070 Avelino Siñani – Elizardo Pérez en los procesos de enseñanza y aprendizaje humanística, tecnológica y productiva, de acuerdo a los principios que propone el enfoque de descolonización, comunitaria, productiva, intercultural y plurilingüe, en complementariedad recíproca entre la sabiduría propia y los conocimientos universales, en estrecha relación con el proyecto Socio Comunitario Productivo en sus dimensiones del ser, saber, hacer y decidir.</p>
    </section>
    <section class="seccion-contenido">
      <h2 class="titulo-contenido">Visión</h2>
      <p class="texto-contenido">Lograr el desarrollo integral de los estudiantes con capacidades cognitivas (científicas y tecnológicas) y habilidades técnicas de vocación productiva, con actitudes socioafectivas y valores éticos de respeto, para mejorar las condiciones de vida personal, familiar y social, a través del desarrollo económico, cultural, social, científico y tecnológico, siguiendo los contenidos del currículo base, regionalizado y diversificado.</p>
    </section>
  </div>
</main>

<?php include 'piedepagina.php'; ?>

</body>
</html>