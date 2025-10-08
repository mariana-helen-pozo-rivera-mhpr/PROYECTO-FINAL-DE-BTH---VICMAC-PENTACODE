<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reglamento interno</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel&family=Lora&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.3.min.js"></script> 
    
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    body{
        margin:0;
        font-family:'Lora',serif;
        background:beige; 
        color:#2c0a0a;
        min-height:100vh;
        display:flex;
        flex-direction:column;
        align-items:center;
    }
    h1,h2,h3,h4,h5,h6,.tituloPrincipal,u,b{
        font-family:'Cinzel',serif;
        text-transform:uppercase;
        font-weight:bold;
    }
    p,li{
        font-family:'Lora',serif;
        line-height:1.6;
        font-weight:normal;
    }
    .contenedorGeneral{
        max-width:1300px;
        width:95%;
        margin:40px auto 60px;
        display:flex;
        gap:30px;
        flex-wrap:wrap;
        justify-content:center;
    }
    .columnaTablero{
        flex:1;
        display:flex;
        flex-direction:column;
        gap:20px;
        align-items:center;
        min-width: 300px;
    }
    .tarjetaContenido{
        background:#570a0a;
        border-radius:25px;
        padding:1.25em;
        box-shadow:6px 6px 12px rgba(50,0,0,0.6),-6px -6px 12px rgba(255,200,200,0.3);
        color:#ffffff;
        display:flex;
        flex-direction:column;
        align-items:center;
        transition:transform 0.3s ease,box-shadow 0.3s ease;
        cursor:default;
        user-select:none;
        width:100%;
        max-width:600px;
        margin-bottom:30px;
        opacity: 0; 
        position: relative;
        top: 20px; 
    }
    .tarjetaContenido:hover{
        transform:translateY(-8px);
        box-shadow:12px 12px 24px rgba(50,0,0,0.7),
                    -12px -12px 24px rgba(255,220,220,0.4),
                    0 0 20px 4px rgba(255,210,180,0.6);
    }
    .tituloPrincipal{
        font-size:1.9rem;
        margin-bottom:10px;
        text-align:center;
        color:#fff;
    }
    .detallesReglamento u,
    .detallesReglamento b{
        color:#fff;
    }
    .detallesReglamento p,
    .detallesReglamento li{
        color:#fff;
    }
    .carruselImagen{
        background-image:url("img/IMG-20250729-WA0008.jpg");
        background-size:cover;
        background-position:center;
        height:250px;
        width:100%;
        border-radius:12px;
        animation:slide 10s infinite;
        margin-top:20px;
        box-shadow:0 4px 15px rgba(53,1,1,0.8);
        opacity: 0; 
    }
    @keyframes slide{
        25%{
            background-image:url("img/IMG-20250729-WA0019.jpg");
        }
        50%{
            background-image:url("img/IMG-20250729-WA0011.jpg");
        }
        75%{
            background-image:url("img/IMG-20250729-WA0025.jpg");
        }
    }
    ul li{
        margin-bottom:0.5em;
    }

    @media(max-width:768px){
        .contenedorGeneral{gap: 20px; margin: 20px auto 40px;}
        .columnaTablero{width:100%; min-width: unset;}
        .tarjetaContenido{width:100%; max-width:none; padding: 1em;}
        .tituloPrincipal{font-size:1.5rem;}
        .carruselImagen{height: 180px; margin-top: 10px;}
    }
    </style>
</head>

<body>

    <?php include 'cabeceraprincipal.php'; ?>

    <main class="contenedorGeneral">
        <section class="columnaTablero">
            <article class="tarjetaContenido">
                <div class="tituloPrincipal">Reglamento Interno</div>
                <div class="detallesReglamento">
                    <u>Nuestra Misión</u>
                    <p>En el Colegio Thiomoco trabajamos para formar estudiantes íntegros, responsables y solidarios...</p>

                    <u>Principios que Nos Guían</u>
                    <ul>
                        <li>Respeto mutuo</li>
                        <li>Puntualidad y responsabilidad</li>
                        <li>Inclusión y no discriminación</li>
                        <li>Cuidado de los bienes y espacios comunes</li>
                        <li>Trabajo en equipo y solidaridad</li>
                    </ul>

                    <u>Derechos y Deberes de la Comunidad Educativa</u><br>
                    <b>Estudiantes</b>
                    <ul>
                        <li>✔ Derecho a una educación de calidad.</li>
                        <li>✔ Participar en actividades.</li>
                        <li>✔ Ser escuchados con respeto.</li>
                        <li>💡 Deberes: Asistir puntualmente.</li>
                    </ul>

                    <b>Docentes</b>
                    <ul>
                        <li>✔ Derecho a ejercer su labor con respeto.</li>
                        <li>💡 Deberes: Cumplir horarios, planificar.</li>
                    </ul>

                    <b>Padres de Familia</b>
                    <ul>
                        <li>✔ Derecho a recibir información.</li>
                        <li>💡 Deberes: Garantizar asistencia puntual.</li>
                    </ul>

                    <u>Normas de Convivencia</u>
                    <ul>
                        <li>Prohibido el lenguaje ofensivo.</li>
                        <li>No se permite portar objetos peligrosos.</li>
                        <li>El uso de dispositivos electrónicos.</li>
                        <li>Mantener la limpieza y cuidado.</li>
                        <li>Las salidas durante el horario escolar.</li>
                    </ul>

                    <u>Faltas y Sanciones</u>
                    <b>Faltas Leves</b>
                    <ul>
                        <li>✔ Llegadas tarde reiteradas</li>
                        <li>✔ Incumplimiento de tareas</li>
                    </ul>

                    <b>Faltas Graves</b>
                    <ul>
                        <li>✔ Agresiones físicas o verbales</li>
                        <li>✔ Daño intencional a bienes del colegio</li>
                        <li>✔ Porte o consumo de sustancias prohibidas</li>
                    </ul>

                    <u>Posibles Sanciones</u>
                    <ul>
                        <li>✔ Amonestación verbal o escrita</li>
                        <li>✔ Citación a padres</li>
                        <li>✔ Suspensión temporal</li>
                        <li>✔ Expulsión en casos graves</li>
                    </ul>
                </div>
            </article>
        </section>
        <section class="columnaTablero">
            <div class="carruselImagen"></div>
            <div class="carruselImagen"></div>
        </section>
    </main>

    <?php include 'piedepagina.php'; ?>
    
    <script>
        $(document).ready(function() {
            $('.tarjetaContenido').animate({
                opacity: 1,
                top: '0px'
            }, 1000); 

            $('.carruselImagen').each(function(i) {
                $(this).delay(i * 300 + 400).animate({ 
                    opacity: 1
                }, 800); 
            });
        });
    </script>
</body>
</html>