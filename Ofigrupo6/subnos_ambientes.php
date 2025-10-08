<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ambientes</title>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel&family=Lora&display=swap" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.3.min.js"></script>
  <style>
    body{
      font-family: 'Lora', serif;
      background: beige;
      margin: 0;
    }
    h1.titulo-ambientes{
      font-family: 'Cinzel', serif;
      text-align: center;
      font-size: 2.5rem;
      margin: 40px 0 30px 0;
      letter-spacing: 2px;
      color: #570a0a;
      position: relative;
    }
    h1.titulo-ambientes::after{
      content: "";
      display: block;
      width: 60px;
      height: 4px;
      background: #8B0000;
      margin: 10px auto 0;
      border-radius: 2px;
      animation: slideIn 1s ease forwards;
    }
    @keyframes slideIn{
      from {width: 0; opacity: 0;}
      to {width: 60px; opacity: 1;}
    }
    .galeria{
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      max-width: 1200px;
      margin: 0 auto 40px auto;
      padding: 0 15px;
      opacity: 0;
    }
    .cajita{
      position: relative;
      overflow: hidden;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(170, 0, 0, 1);
      background: #570a0a;
      transform: scale(0.95);
      transition: all 0.4s ease;
    }
    .cajita img{
      width: 100%;
      height: 250px;
      object-fit: cover;
      display: block;
      transition: transform 0.4s ease;
    }
    .cajita:hover{
      transform: scale(1.02);
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.4);
    }
    .cajita:hover img{
      transform: scale(1.1);
      filter: brightness(0.6);
    }
    .texto-hover{
      position: absolute;
      bottom: 0;
      left: 0;
      right: 0;
      padding: 15px;
      color: white;
      font-weight: 600;
      font-size: 1.1rem;
      background: rgba(0, 0, 0, 0.4);
      opacity: 0;
      transition: opacity 0.4s ease;
      pointer-events: none;
      font-family: 'Cinzel', serif;
    }
    .cajita:hover .texto-hover{
      opacity: 1;
      pointer-events: auto;
    }
    .boton-volver{
      display: block;
      margin: 30px auto;
      padding: 12px 28px;
      font-size: 1rem;
      background-color: #570a0a;
      color: beige;
      border: none;
      border-radius: 25px;
      cursor: pointer;
      font-family: 'Lora', serif;
      transition: all 0.3s ease;
    }
    .boton-volver:hover{
      transform: scale(1.05);
      box-shadow: 0 8px 20px rgba(255, 247, 179, 1);
    }
    @media screen and (max-width: 768px){
      body {font-size: 14px; padding: 0;}
      h1.titulo-ambientes {font-size: 1.8rem; margin: 20px 0;}
      .galeria {grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 10px;}
      .cajita img {height: 180px;}
      .boton-volver {width: 80%; font-size: 0.9rem; padding: 10px 20px;}
    }
  </style>
</head>

<body>
  <?php include 'cabeceraprincipal.php'; ?>

  <h1 class="titulo-ambientes">AMBIENTES DE NUESTRA INSTITUCIÓN</h1>

  <div class="galeria">
    <div class="cajita">
      <img src="img/IMG-20250729-WA0012.jpg" alt="Aulas">
      <div class="texto-hover">Aulas</div>
    </div>
    <div class="cajita">
      <img src="img/IMG-20250729-WA0027.jpg" alt="Entrada">
      <div class="texto-hover">Entrada</div>
    </div>
    <div class="cajita">
      <img src="img/IMG-20250729-WA0010.jpg" alt="Cancha">
      <div class="texto-hover">Cancha</div>
    </div>
    <div class="cajita">
      <img src="img/IMG-20250729-WA0028.jpg" alt="Cancha">
      <div class="texto-hover">Cancha</div>
    </div>
  </div>

  <button class="boton-volver" onclick="history.back()">VOLVER</button>

  <?php include 'piedepagina.php'; ?>

  <script>
    $(document).ready(function(){
      $(".galeria").animate({opacity: 1}, 1000);
      $(".cajita").hide().each(function(i){
        $(this).delay(200 * i).fadeIn(600);
      });
    });
  </script>
</body>
</html>