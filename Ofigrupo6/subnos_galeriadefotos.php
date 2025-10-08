<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Galería de Fotos</title>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel&display=swap" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.3.min.js"></script>
  <style>
    body {
      margin: 0;
      font-family: "Cinzel", sans-serif;
      background: linear-gradient(to bottom, #570a0a, #a02222);
      color: #000;
    }
    .galeria {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 10px;
      padding: 20px;
      opacity: 0;
    }
    .galeria img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      border-radius: 8px;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .galeria img:hover {
      transform: translateY(-8px) scale(1.03);
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
    }
    .btn-volver {
      display: block;
      margin: 30px auto;
      padding: 12px 28px;
      font-size: 1rem;
      background: beige;
      color: #570a0a;
      border: none;
      border-radius: 25px;
      cursor: pointer;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .btn-volver:hover {
      transform: scale(1.05);
      box-shadow: 0 8px 20px rgba(255, 247, 179, 1);
    }
    @media screen and (max-width: 768px){
      body {font-size: 14px; padding: 0;}
      .galeria{grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); padding: 10px; gap: 5px;}
      .galeria img {height: 150px;}
      .btn-volver {width: 80%; font-size: 0.9rem; padding: 10px 20px;}
    }
  </style>
</head>
<body>
  <?php include 'cabeceraprincipal.php'; ?>

  <section class="galeria">
    <img src="img/IMG-20250729-WA0007.jpg" alt="Imagen 1">
    <img src="img/IMG-20250729-WA0008.jpg" alt="Imagen 2">
    <img src="img/IMG-20250729-WA0009.jpg" alt="Imagen 3">
    <img src="img/IMG-20250729-WA0010.jpg" alt="Imagen 4">
    <img src="img/IMG-20250729-WA0011.jpg" alt="Imagen 5">
    <img src="img/IMG-20250729-WA0012.jpg" alt="Imagen 6">
    <img src="img/IMG-20250729-WA0013.jpg" alt="Imagen 7">
    <img src="img/IMG-20250729-WA0014.jpg" alt="Imagen 8">
    <img src="img/IMG-20250729-WA0015.jpg" alt="Imagen 9">
    <img src="img/IMG-20250729-WA0016.jpg" alt="Imagen 10">
    <img src="img/IMG-20250729-WA0017.jpg" alt="Imagen 11">
    <img src="img/IMG-20250729-WA0019.jpg" alt="Imagen 12">
    <img src="img/IMG-20250729-WA0020.jpg" alt="Imagen 13">
    <img src="img/IMG-20250729-WA0021.jpg" alt="Imagen 14">
    <img src="img/IMG-20250729-WA0022.jpg" alt="Imagen 15">
    <img src="img/IMG-20250729-WA0023.jpg" alt="Imagen 16">
    <img src="img/IMG-20250729-WA0024.jpg" alt="Imagen 17">
    <img src="img/IMG-20250729-WA0025.jpg" alt="Imagen 18">
    <img src="img/IMG-20250729-WA0026.jpg" alt="Imagen 19">
    <img src="img/IMG-20250729-WA0027.jpg" alt="Imagen 20">
    <img src="img/IMG-20250729-WA0028.jpg" alt="Imagen 21">
    <img src="img/IMG-20250729-WA0029.jpg" alt="Imagen 22">
  </section>

  <button class="btn-volver" onclick="history.back()">Volver</button>

  <?php include 'piedepagina.php'; ?>

  <script>
    $(document).ready(function(){
      $(".galeria").animate({opacity: 1}, 1000);
      $(".galeria img").each(function(i){
        $(this).delay(100 * i).fadeIn(400);
      });
    });
  </script>
</body>
</html>