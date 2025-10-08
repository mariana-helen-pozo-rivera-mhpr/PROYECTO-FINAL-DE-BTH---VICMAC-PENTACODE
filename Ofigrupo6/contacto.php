<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CONTACTANOS</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Open+Sans:wght@400;600&display=swap');

        body {
            font-family: 'Open Sans', sans-serif;
            background-color: rgba(75, 0, 0, 1);
            margin: 0;
            padding: 0;
            color: #3d0000ff;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
        }

        .info-caja {
            background-color: white;
            border-radius: 16px;
            padding: 30px;
            max-width: 700px;
            width: 90%;
            margin: 40px 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            animation: slideIn 1s ease forwards;
        }

        .info-caja h2 {
            color: #551f16;
            font-size: 1.8rem;
            margin-bottom: 20px;
            text-align: center;
        }

        .info-caja p {
            font-size: 1.1rem;
            margin: 10px 0;
            line-height: 1.6;
        }

        .info-caja span {
            font-weight: bold;
            color: #702828;
        }

        .mapa {
            margin-top: 20px;
            width: 100%;
            height: 300px;
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>

    <?php include 'cabeceraprincipal.php'; ?>

    <section class="info-caja">
        <h2>Información de Contacto</h2>

        <p><span>Horario de Atención:</span>Lunes a Viernes de 08:00 a 12:30</p>
        <p><span>Teléfonos:</span>(4) 428-5610 — 70309818 — 68516690</p>
        <p><span>Correo:</span>  unidadeducativathiomoco@thiomoco.edu.bo</p>
        <p><span>Dirección:</span>Cantón Machajmarca, Distrito Escolar de Vinto, Cochabamba</p>
        <iframe class="mapa" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3807.3013987776503!2d-66.348385525065!3d-17.39731758349159!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x93e3094365bc6be5%3A0x82d234e21cecb7f4!2sU.E.%20Thiomoco!5e0!3m2!1ses!2sbo!4v1754184694332!5m2!1ses!2sbo" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </section>

    <?php include 'piedepagina.php'; ?>

    
</body>
</html>