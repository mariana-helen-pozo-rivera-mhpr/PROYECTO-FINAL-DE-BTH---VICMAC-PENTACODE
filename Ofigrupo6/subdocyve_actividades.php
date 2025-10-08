<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actividades Complementarias</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel&family=Lora&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            font-family: 'Lora', serif;
            background: #f9f5f7;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            color: #3a0e28;
            animation: fadeIn 1000ms ease-in-out;
        }
        
        .titulo-activcomp {
            font-family: 'Cinzel', serif;
            text-align: center;
            font-size: 2rem;
            margin: 25px auto 20px auto;
            letter-spacing: 2px;
            color: #491028;
            position: relative;
        }
        .titulo-activcomp::after {
            content: "";
            display: block;
            width: 60px;
            height: 4px;
            background: #5d1918e4;
            margin: 8px auto 0;
            border-radius: 2px;
            animation: slideIn 1s ease forwards;
        }
        
        main {
            flex-grow: 1;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 15px;
        }
        .caja-actividad {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(170, 0, 0, 0.5);
            display: flex;
            flex-direction: column;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .caja-actividad:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(170, 0, 0, 0.8);
        }
        .caja-actividad img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            transition: transform 0.4s ease;
        }
        .caja-actividad:hover img {
            transform: scale(1.05);
        }
        .caja-contenido {
            padding: 20px;
            color: #4a0b0b;
        }
        .caja-titulo {
            font-family: 'Cinzel', serif;
            font-size: 1.5rem;
            margin: 0 0 10px 0;
            color: #4a0b0b;
            text-shadow: 1px 1px 2px rgba(214, 166, 189, 0.4);
        }
        .caja-fecha {
            font-weight: 600;
            color: #4a0b0b;
            margin-bottom: 15px;
        }
        .caja-desc {
            font-size: 1rem;
            line-height: 1.4;
        }
        .boton-volver {
            display: block;
            margin: 20px auto 40px auto;
            padding: 12px 28px;
            font-size: 1rem;
            background-color: #7c0b0b;
            color: white;
            border: none;
            border-radius: 25px;
            font-family: 'Lora', serif;
            cursor: pointer;
            transition: transform 0.3s ease;
        }
        .boton-volver:hover {
            transform: scale(1.05);
            background-color: #5d0909;
        }
        
        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(10px);}
            to {opacity: 1; transform: translateY(0);}
        }
        @keyframes slideIn {
            from {width: 0;}
            to {width: 60px;}
        }

        @media (max-width: 768px) {
            body, main, .titulo-activcomp, .caja-actividad, .caja-contenido, .caja-titulo, .caja-fecha, .caja-desc, .boton-volver {font-size: 90%; margin: 10px auto; padding: 5px; max-width: 95%;}
            main {grid-template-columns: 1fr; gap: 30px; margin: 20px auto;}
            .titulo-activcomp {font-size: 1.8rem; margin: 15px auto;}
            .caja-actividad {max-width: none;}
            .caja-titulo {font-size: 1.3rem;}
            .boton-volver {margin: 20px auto; padding: 10px 20px;}
        }
    </style>
</head>

<body>

    <?php include 'cabeceraprincipal.php'; ?>

    <h1 class="titulo-activcomp">ACTIVIDADES COMPLEMENTARIAS</h1>

    <main>
        <article class="caja-actividad" aria-label="Concurso de Bandas">
            <img src="img/IMG-20250729-WA0009.jpg" alt="Concurso de Bandas" />
            <div class="caja-contenido">
                <h2 class="caja-titulo">Concurso de Bandas</h2>
                <p class="caja-fecha">14 Septiembre 2025</p>
                <p class="caja-desc">Nuestra banda de música demostró su disciplina y talento en el concurso intercolegial. Esta actividad fortalece el patriotismo y la coordinación artística de los estudiantes.</p>
            </div>
        </article>

        <article class="caja-actividad" aria-label="Dia del maestro">
            <img src="img/IMG-20250729-WA0013.jpg" alt="Dia del maestro" />
            <div class="caja-contenido">
                <h2 class="caja-titulo">Día del Maestro</h2>
                <p class="caja-fecha">06 Junio 2025</p>
                <p class="caja-desc">Un emotivo homenaje realizado por los estudiantes y padres de familia para agradecer la dedicación y el esfuerzo de nuestros docentes, pilares de la educación Thiomoco.</p>
            </div>
        </article>

        <article class="caja-actividad" aria-label="Campeonato de futbol mujeres">
            <img src="img/IMG-20250729-WA0014.jpg" alt="Campeonato " />
            <div class="caja-contenido">
                <h2 class="caja-titulo">Campeonato de Fútbol Femenino</h2>
                <p class="caja-fecha">23 al 30 de Agosto 2025</p>
                <p class="caja-desc">El torneo promueve la equidad de género y la vida sana. Nuestras estudiantes demostraron gran espíritu deportivo y habilidades técnicas en la cancha.</p>
            </div>
        </article>

    </main>

    <button id="btn-volver" class="boton-volver" onclick="history.back()">VOLVER</button>

    <?php include 'piedepagina.php'; ?>

</body>
</html>