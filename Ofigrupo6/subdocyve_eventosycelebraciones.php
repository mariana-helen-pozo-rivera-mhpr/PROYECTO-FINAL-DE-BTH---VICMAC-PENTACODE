<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eventos</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600&family=Lora&display=swap" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Lora', serif;
            background-color: #420000;
            color: #ffffff;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            opacity: 0;
            animation: fadeIn 1000ms ease-in-out forwards;
        }

        .titulo-pagina {
            font-family: 'Cinzel', serif;
            text-align: center;
            font-size: 2.2rem;
            margin: 25px auto 30px auto;
            letter-spacing: 2px;
            color: #ffffff;
            position: relative;
        }

        .titulo-pagina::after {
            content: "";
            display: block;
            width: 0;
            height: 4px;
            background: #ffffff;
            margin: 8px auto 0;
            border-radius: 2px;
            animation: slideIn 1s ease forwards;
        }

        .principal {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            flex-grow: 1;
        }

        .caja {
            background-color: #5d0909;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.4);
            opacity: 0;
            position: relative;
        }

        .caja img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            display: block;
            transition: transform 0.3s ease;
        }
        
        .caja:hover img {
            transform: scale(1.05);
        }

        .cuerpo {
            padding: 20px;
            color: #ffffff;
        }

        .titulo {
            color: #ffcc00;
            font-size: 1.4rem;
            margin-bottom: 5px;
            font-weight: 600;
            font-family: 'Cinzel', serif;
        }

        .info {
            font-style: italic;
            color: #ccc;
            font-size: 0.9rem;
            margin-top: 5px;
            margin-bottom: 10px;
        }

        .desc {
            color: #ffffff;
            font-size: 0.95rem;
        }

        .columna {
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        .boton {
            display: block;
            margin: 50px auto 20px auto;
            padding: 12px 28px;
            font-size: 1rem;
            background-color: #ffffff;
            color: #7c0b0b;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            transition: transform 0.3s ease, background-color 0.3s ease;
        }

        .boton:hover {
            transform: scale(1.05);
            background-color: #ffcc00;
            color: #420000;
            box-shadow: 0 0 10px rgba(255, 204, 0, 0.5);
        }

        footer {
            padding: 20px;
            font-size: 0.9rem;
            color: #ccc;
            text-align: center;
        }

        @keyframes fadeIn {
             from { opacity: 0; }
             to { opacity: 1; }
        }

        @keyframes slideIn {
            from { width: 0; }
            to { width: 60px; }
        }

        @media (max-width:768px){.principal{grid-template-columns:1fr;gap:20px;margin:20px auto;}.columna{gap:20px;}.boton{margin:20px auto;font-size:0.9rem;padding:10px 20px;}.titulo-pagina{font-size:1.8rem;}}
    </style>
</head>

<body>
    <?php include 'cabeceraprincipal.php'; ?>

    <h1 class="titulo-pagina">NUESTROS EVENTOS</h1>

    <div class="principal">
        <div class="caja">
            <img src="img/cena.jpg" alt="Imagen evento principal">
            <div class="cuerpo">
                <div class="titulo">Cena de Gala Anual</div>
                <div class="info">Salón Principal | 20 de Diciembre</div>
                <div class="desc">¡La fiesta del año! Ven a ver los mejores momentos y logros.</div>
            </div>
        </div>

        <div class="columna">
            <div class="caja">
                <img src="img/familia.jpg" alt="Imagen evento secundario 1">
                <div class="cuerpo">
                    <div class="titulo">Día de la Familia</div>
                    <div class="info">Patio Central | 15 de Mayo</div>
                    <div class="desc">Convivencia con juegos, comida y actividades para todos.</div>
                </div>
            </div>
            <div class="caja">
                <img src="img/IMG-20250729-WA0021.jpg" alt="Imagen evento secundario 2">
                <div class="cuerpo">
                    <div class="titulo">Excursión</div>
                    <div class="info">Parque Ecológico | 10 de Marzo</div>
                    <div class="desc">Viaje a la naturaleza para desconectar y hacer fotos increíbles.</div>
                </div>
            </div>
        </div>
    </div>

    <button class="boton" onclick="history.back()">VOLVER</button>

    <?php include 'piedepagina.php'; ?>

    <script>
        $(document).ready(function(){
            $('.caja').each(function(i) {
                $(this).delay(i * 150).animate({
                    opacity: 1,
                    top: 0
                }, 500);
            });

            $('.caja').hover(
                function() {
                    $(this).stop().animate({
                        top: -5,
                        'box-shadow': '0 15px 35px rgba(255, 255, 255, 0.4)'
                    }, 200);
                },
                function() {
                    $(this).stop().animate({
                        top: 0,
                        'box-shadow': '0 4px 15px rgba(0, 0, 0, 0.4)'
                    }, 200);
                }
            );
        });
    </script>
</body>

</html>