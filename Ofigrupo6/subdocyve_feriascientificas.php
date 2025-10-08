<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ferias Científicas</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel&family=Lora&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.3.min.js"></script>
    <style>
        body {
            margin: 0;
            font-family: 'Lora', serif;
            background-color:#420000;
            color: #ffffffff;
            animation: fadeIn 1000ms ease-in-out;
        }

        .titulo-feriascient {
            font-family: 'Cinzel', serif;
            text-align: center;
            font-size: 2rem;
            margin: 25px auto 20px auto;
            letter-spacing: 2px;
            color: #ffffffff;
            position: relative;
        }

        .titulo-feriascient::after {
            content: "";
            display: block;
            width: 60px;
            height: 4px;
            background: #ffffffff;
            margin: 8px auto 0;
            border-radius: 2px;
            animation: slideIn 1s ease forwards;
        }

        .caja-fotos {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .foto-linda {
            position: relative;
            overflow: hidden;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(255, 255, 255, 1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .foto-linda:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(170, 0, 0, 0.8);
        }

        .foto-linda img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            display: block;
            transition: transform 0.3s ease;
        }

        .foto-linda:hover img {
            transform: scale(1.05);
        }

        .info-proyecto {
            padding: 15px;
            background-color: white;
            color: #333;
        }

        .info-proyecto .titulo-proyecto {
            color: #7c0b0b;
            margin: 0 0 10px 0;
            font-family: 'Cinzel', serif;
        }

        .info-proyecto p {
            font-family: 'Lora', serif;
            font-size: 15px;
            margin: 0;
        }

        .boton-regresar {
            display: block;
            margin: 50px auto 20px auto;
            padding: 12px 28px;
            font-size: 1rem;
            background-color: #ffffffff;
            color: #7c0b0b;
            border: none;
            border-radius: 25px;
            font-family: 'Lora', serif;
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .boton-regresar:hover {
            transform: scale(1.05);
            background-color: #a30000ff;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0px);
            }
        }

        @keyframes slideIn {
            from {
                width: 0;
            }
            to {
                width: 60px;
            }
        }

        @media (max-width: 768px){body,.titulo-feriascient,.caja-fotos,.foto-linda,.info-proyecto,.info-proyecto .titulo-proyecto,.info-proyecto p,.boton-regresar{font-size:90%;margin:10px auto;padding:5px;max-width:95%;}.caja-fotos{grid-template-columns:1fr;gap:30px;margin:20px auto;padding:0 10px;}.titulo-feriascient{font-size:1.8rem;margin:15px auto;}.foto-linda{max-width:none;}.info-proyecto .titulo-proyecto{font-size:1.3rem;}.boton-regresar{margin:20px auto;padding:10px 20px;font-size:1rem;}}
    </style>
</head>

<body>

    <?php include 'cabeceraprincipal.php'; ?>
    <h1 class="titulo-feriascient">NUESTRAS FERIAS CIENTÍFICAS</h1>


    <div class="caja-fotos">
        <div class="foto-linda">
            <img src="img/IMG-20250729-WA0011.jpg" alt="Feria de Ciencia y Tecnología" />
            <div class="info-proyecto">
                <h3 class="titulo-proyecto">Proyecto: Bio-Plásticos</h3>
                <p>Nuestras científicas de 5to desarrollaron bioplásticos a partir de almidón de papa, demostrando un compromiso con el medio ambiente y la innovación.</p>
            </div>
        </div>
        <div class="foto-linda">
            <img src="img/IMG-20250729-WA0026.jpg" alt="Exposición de Robótica Escolar" />
            <div class="info-proyecto">
                <h3 class="titulo-proyecto">Robótica Divertida</h3>
                <p>Exposición de proyectos de robótica donde los estudiantes programaron pequeños robots para realizar tareas básicas. ¡La tecnología es lo máximo!</p>
            </div>
        </div>
    </div>

    <button class="boton-regresar" onclick="history.back()">VOLVER</button>

    <?php include 'piedepagina.php'; ?>

    <script>
        $(document).ready(function() {
            $('.foto-linda').css('opacity', 0).each(function(i) {
                $(this).delay(300 * i).animate({
                    opacity: 1
                }, 800);
            });
        });
    </script>

</body>
</html>