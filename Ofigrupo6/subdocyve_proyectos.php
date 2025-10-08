<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proyectos</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600&family=Lora&display=swap" rel="stylesheet" />
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Lora', serif;
            background-color: #f5f5f5;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            opacity: 0;
        }
        
        .titulo-pagina {
            text-align: center; 
            font-size: 2.2rem; 
            margin-top: 20px;
            color: #7c0b0b;
            font-family: 'Cinzel', serif;
            margin-bottom: 20px;
        }

        .titulo-pagina::after {
            content: "";
            display: block;
            width: 0;
            height: 4px;
            background: #7c0b0b;
            margin: 8px auto 0;
            border-radius: 2px;
            animation: slideIn 1s ease forwards;
        }

        .main {
            display: grid;
            grid-template-columns: 2fr 1fr; 
            gap: 30px;
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
            flex-grow: 1; 
        }

        .tarjeta {
            background-color: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15); 
            transition: box-shadow 0.3s ease;
            opacity: 0;
            position: relative;
        }

        .tarjeta img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            display: block;
        }

        .datos {
            padding: 20px;
        }

        .titulo {
            color: #7c0b0b;
            font-size: 1.4rem;
            margin-bottom: 5px;
            font-weight: 600;
            font-family: 'Cinzel', serif;
        }

        .fecha {
            font-style: italic;
            color: #4a1414;
            font-size: 0.9rem;
            margin-top: 5px;
            margin-bottom: 10px;
        }

        .resumen {
            color: #555;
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
            background-color: #7c0b0b; 
            color: white; 
            border: none;
            border-radius: 25px;
            cursor: pointer;
            transition: transform 0.3s ease, background-color 0.3s ease;
        }

        .boton:hover {
            transform: scale(1.05); 
            background-color: #5d0909;
            box-shadow: 0 0 10px rgba(124, 11, 11, 0.5); 
        }

        footer {
            padding: 20px;
            font-size: 0.9rem;
            color: #555;
            text-align: center;
        }

        @keyframes slideIn {
            to {
                width: 60px;
            }
        }

        @media (max-width:768px){.main{grid-template-columns:1fr;gap:20px;margin:20px auto;}.columna{gap:20px;}.boton{margin:20px auto;font-size:0.9rem;padding:10px 20px;}}
    </style>
</head>

<body>
    <?php include 'cabeceraprincipal.php'; ?>

    <h1 class="titulo-pagina">PROYECTOS DEL COLEGIO THIOMOCO</h1>

    <div class="main">
        
        <div class="tarjeta">
            <img src="img/robotica.jpg" alt="Feria de Ciencias Thiomoco">
            <div class="datos">
                <div class="titulo">Feria de Robótica</div>
                <div class="fecha">Laboratorio Central | 28 de Octubre</div>
                <div class="resumen">Los estudiantes de 4º y 5º mostraron sus robots hechos con Arduino.</div>
            </div>
        </div>
        
        <div class="columna">
            <div class="tarjeta">
                <img src="img/huertaescolar.jpg" alt="Huerto Escolar">
                <div class="datos">
                    <div class="titulo">El Huerto Sostenible</div>
                    <div class="fecha">Zona Verde | 21 de Septiembre</div>
                    <div class="resumen">Proyecto de biología para cultivar lechugas y tomates. ¡Súper orgánico y eco-friendly!</div>
                </div>
            </div>
            <div class="tarjeta">
                <img src="img/programacion.jpg" alt="Torneo de Programación">
                <div class="datos">
                    <div class="titulo">Torneo de Programadores</div>
                    <div class="fecha">Sala de Computación | 10 de Noviembre</div>
                    <div class="resumen">Organizamos un campeonato para ver quién es el mejor programador del colegio usando Python.</div>
                </div>
            </div>
        </div>
    </div>
    
    <button class="boton" onclick="history.back()">VOLVER</button>
    
    <?php include 'piedepagina.php'; ?>
    
    <script>
        $(document).ready(function(){
            $('body').animate({ opacity: 1 }, 800, function() {
                $('.tarjeta').each(function(i) {
                    $(this).delay(i * 150).animate({ 
                        opacity: 1, 
                        top: 0 
                    }, 500);
                });
            });

            $('.tarjeta').hover(
                function() {
                    $(this).stop().animate({ 
                        top: -5,
                        'box-shadow': '0 10px 30px rgba(0, 0, 0, 0.3)'
                    }, 200);
                },
                function() {
                    $(this).stop().animate({ 
                        top: 0,
                        'box-shadow': '0 4px 15px rgba(0, 0, 0, 0.15)'
                    }, 200);
                }
            );
        });
    </script>
</body>

</html>