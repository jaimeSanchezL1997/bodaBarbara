<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <link rel="shortcut icon" href="{{ asset('img/FINAL 8.jpg') }}" />
    <link rel="canonical" href="{{ asset('img/FINAL 8.jpg') }}">
    <meta property="og:image" content="{{ asset('img/FINAL 8.jpg') }}">
    <link rel="icon" href="favicon.ico" type="image/x-icon">
    <title>BARBARA & RODRIGO Wedding</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Montserrat&display=swap"
        rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background-color: #ffffff;
            color: #333;
            line-height: 1.6;
            overflow-x: hidden;
        }

        section {
            padding: 40px 20px;
            text-align: center;
        }

        .hero {
            background: url('{{ asset('img/INICIO.jpg') }}') no-repeat center center/cover;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            color: white;
            font-family: 'Playfair Display', serif;
            text-shadow: 1px 1px 10px rgba(0, 0, 0, 0.6);
            animation: fadeIn 2s ease;
        }

        .hero h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }

        .hero p {
            font-size: 1.2em;
            letter-spacing: 2px;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.8em;
            margin-bottom: 20px;
            animation: fadeUp 1.2s ease;
        }

        .save-the-date {
            background-color: #ffffff;
            padding: 60px 20px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 40px;
            text-align: left;
        }

        .save-the-date img {
            width: 100%;
            max-width: 400px;
            border-radius: 10px;
            animation: fadeIn 1.5s ease;
        }

        .save-the-date .text {
            max-width: 400px;
        }

        .save-the-date .text h2 {
            font-size: 1.8em;
            font-family: 'Playfair Display', serif;
            margin-bottom: 10px;
        }

        .save-the-date .text p {
            font-size: 1em;
        }

        .fade {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease;
        }

        .fade.show {
            opacity: 1;
            transform: translateY(0);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes fadeUp {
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

    <style>
        .location {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 40px;
            text-align: left;
            padding: 60px 20px;
        }

        .location img {
            width: 100%;
            max-width: 400px;
            border-radius: 10px;
        }

        .location .text {
            max-width: 500px;
        }

        .location .btn {
            padding: 10px 20px;
            background-color: #888;
            /* Gris */
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 15px 0;
            display: inline-block;
            transition: background-color 0.3s ease;
        }

        .location .btn:hover {
            background-color: #666;
        }
    </style>
    <style>
        @media (min-width: 768px) {
            .timeline {
                flex-direction: row;
                justify-content: center;
                flex-wrap: wrap;
            }

            .timeline .item {
                display: flex;
                flex-direction: column;
                align-items: center;
                margin: 0 20px;
            }
        }

        .timeline .item p {
            margin-top: 10px;
        }
    </style>
    <style>
        .parents-section {
            background: #faf8f6;
            border-radius: 16px;
            box-shadow: 0 2px 16px rgba(0, 0, 0, 0.04);
            max-width: 600px;
            margin: 0 auto 40px auto;
            padding: 40px 30px 30px 30px;
        }

        .parents-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.5em;
            margin-bottom: 10px;
            color: #222;
        }

        .parents-subtitle {
            font-size: 1.1em;
            color: #888;
            margin-bottom: 25px;
            letter-spacing: 1px;
        }

        .parents-list {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .parents-block {
            background: #fff;
            border-radius: 10px;
            padding: 18px 15px;
            box-shadow: 0 1px 8px rgba(0, 0, 0, 0.03);
        }

        .parents-label {
            font-weight: bold;
            color: #444;
            margin-bottom: 5px;
            font-size: 1em;
            letter-spacing: 1px;
        }

        .parents-names {
            font-size: 1.05em;
            color: #222;
        }

        .location {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 2px 16px rgba(0, 0, 0, 0.04);
            margin-bottom: 40px;
            padding: 50px 20px;
        }

        .location .btn {
            background-color: #111 !important;
            color: #fff !important;
            margin: 25px auto 0 auto !important;
            display: block !important;
            font-family: 'Montserrat', sans-serif;
            font-size: 1em;
            letter-spacing: 1px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        }

        .location .btn:hover {
            background-color: #333 !important;
        }

        .location .text {
            max-width: 500px;
        }

        @media (max-width: 900px) {
            .location {
                flex-direction: column !important;
                gap: 30px !important;
            }
        }
    </style>

</head>

<body>
    <section class="hero">
        <h1>BARBARA & RODRIGO </h1>
        <p>WEDDING DAY</p>
    </section>

    <section class="message fade">
        <div class="parents-section">
            <div class="parents-title">Gracias por siempre estar en los momentos importantes</div>
            <div class="parents-subtitle">Padres</div>
            <div class="parents-list">
                <div class="parents-block">
                    <div class="parents-label">De la Novia</div>
                    <div class="parents-names">
                        Juan Antonio Acevedo Solís & María Ana González Navarro
                    </div>
                </div>
                <div class="parents-block">
                    <div class="parents-label">Del Novio</div>
                    <div class="parents-names">
                        José Rodolfo Victoria Navarro & Patricia Berber Huitzacua
                    </div>
                </div>
            </div>
        </div>
    </section>
    <hr style="border: none; height: 1px; background-color: #333; opacity: 0.2; margin: 60px 0;">
    <section class="intro fade">
        <h2 class="section-title">¡NOS CASAMOS!</h2>
        <p>“Porque ninguna medida de tiempo contigo será suficiente,
            empecemos con un para siempre.”</p>
    </section>

    <section class="save-the-date fade">
        <img src="{{ asset('img/SAVE THE DATE.jpg') }}" alt="save the date">
        <div class="text">
            <h2>SAVE THE DATE</h2>
            <p style="text-align: center">29 - NOV - 2025</p>
        </div>
    </section>
    <section class="countdown fade"
        style="background: url('{{ asset('img/TEMPORIZADOR.jpg') }}') center/cover no-repeat; color: white; text-align: center; padding: 80px 20px;">
        <h2 class="section-title">TEMPORIZADOR</h2>
        <div id="countdown"
            style="display: flex; justify-content: center; gap: 20px; font-size: 2em; font-weight: bold; margin-top: 20px;">
        </div>
    </section>
    <section class="location fade"
        style="display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 40px; text-align: left;">
        <div class="text">
            <h2 class="section-title">CEREMONIA RELIGIOSA</h2>
            <p>
                <strong>LUGAR:</strong> Parroquia San Pedro Apóstol <br />
                <strong>HORA:</strong> 18:00 hrs<br />
                <strong>UBICACIÓN:</strong> Av. Hidalgo 75, 45100 Zapopan, Jal. &nbsp; &nbsp; &nbsp;
            </p>
            <a class="btn" href="https://maps.app.goo.gl/SbrWguGJnTyW9JQN6" target="_blank">Abrir en Maps</a>
        </div>
        <img src="{{ asset('img/iglesia.jpg') }}" alt="wedding location"
            style="width: 100%; max-width: 400px; border-radius: 10px;">
    </section>
    <section class="location fade"
        style="display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 40px; text-align: left;">
        <img src="{{ asset('img/cacino.jpg') }}" alt="wedding location"
            style="width: 100%; max-width: 400px; border-radius: 10px;">
        <div class="text">
            <h2 class="section-title">RECEPCIÓN</h2>
            <p>
                <strong>LUGAR:</strong> Quinta Carolina <br />
                <strong>HORA:</strong> 20:00 hrs<br />
                <strong>UBICACIÓN:</strong> Calle 1° de Enero Ote, Col. Nuevo México, 45138 Jal.
            </p>
            <a class="btn" href="https://maps.app.goo.gl/dq8T7rsUdnLrJbUh6" target="_blank">Abrir en Maps</a>
        </div>
    </section>
    <!--
    <section class="transport-info fade" style="padding: 40px 20px; text-align: center;">
        <p style="max-width: 600px; margin: 0 auto 20px;">
            Дорогие гости, чтобы сделать ваше прибытие на торжество ещё более комфортным, мы организуем удобный трансфер
            для всех приглашённых.
        </p>
        <p style="margin-bottom: 20px;">Любые вопросы пишите нам: Pavel & Alina</p>
        <a class="btn" href="#"
            style="padding: 10px 20px; background-color: #888; color: white; text-decoration: none; border-radius: 5px; display: inline-block; transition: background-color 0.3s ease;">Связаться
            с нами</a>
    </section>-->
    <section class="program fade" style="padding: 60px 20px; text-align: center;">
        <h2 class="section-title">MINUTO A MINUTO </h2>

        <div class="timeline" style="display: flex; flex-direction: column; align-items: center; gap: 30px;">
            <div class="item">
                <img src="{{ asset('img/copas.png') }}" alt="clock" style="width: 100px;">
                <p>20:00<br>Coctel de bienvenida</p>
            </div>
            <div class="item">
                <img src="{{ asset('img/plato.png') }}" alt="toast" style="width: 100px;">
                <p>20:40<br>Cena</p>
            </div>
            <div class="item">
                <img src="{{ asset('img/dance.png') }}" alt="rings" style="width: 100px;">
                <p>22:00<br>¡A bailar!</p>
            </div>
        </div>
    </section>

    <hr style="border: none; height: 1px; background-color: #333; opacity: 0.2; margin: 60px 0;">

    <section class="dress-code fade" style="text-align: center; padding: 40px 20px;">
        <h2 class="section-title">DRESS-CODE</h2>
        <p style="max-width: 500px; margin: 0 auto 20px;">Formal “Favor de guardar los tonos blancos y sus derivados
            para la novia”</p>
        <img src="{{ asset('img/code.png') }}" alt="rings" style="width: 100px;">
        <!--
        <div style="display: flex; justify-content: center; gap: 15px; margin-top: 20px;">
            <div style="width: 30px; height: 30px; background-color: #000;"></div>
            <div style="width: 30px; height: 30px; background-color: #fff; border: 1px solid #ccc;"></div>
            <div style="width: 30px; height: 30px; background-color: #e6dada;"></div>
            <div style="width: 30px; height: 30px; background-color: #fdf3f3;"></div>
            <div style="width: 30px; height: 30px; background-color: #f9e4e4;"></div>-->
        </div>
    </section>
    <hr style="border: none; height: 1px; background-color: #333; opacity: 0.2; margin: 60px 0;">
    <section class="gifts fade" style="text-align: center; padding: 60px 20px;">
        <h2 class="section-title">LLUVIA DE SOBRES</h2>
        <img src="{{ asset('img/sobre.png') }}" alt="rings" style="width: 100px;">
        <h2 class="section-title">MESA DE REGALOS</h2>
        <p class="footer-frase">
            Contar con ustedes en nuestra boda es el mejor regalo.<br>
            Pero si tu deseo es hacernos un detalle,<br>
            puedes hacerlo de la siguiente manera…

        </p>
        <p class="footer-frase">
            Liverpool: <br>
            No. de evento 51641707


        </p>

        <a class="btn" href="https://mesaderegalos.liverpool.com.mx/milistaderegalos/51641707" target="_blank"
            style="padding: 10px 20px;margin-top:10px; background-color: #111; color: white; text-decoration: none; border-radius: 5px; display: inline-block; ">Ir
            a la mesa</a>
    </section>


    <hr style="border: none; height: 1px; background-color: #333; opacity: 0.2; margin: 60px 0;">

    <section class="photo-gallery fade" style="text-align: center; padding: 40px 20px;">
        <h2 class="section-title">PHOTO</h2>
        <p style="margin-bottom: 30px;">Nuestra historia</p>
        <div class="carousel" style="max-width: 400px; margin: 0 auto 30px; position: relative; overflow: hidden;">
            <img id="carousel-image" src="{{ asset('img/FINAL 1.jpg') }}" alt="photo1"
                style="width: 100%; border-radius: 10px; transition: opacity 0.5s ease;">
            <button onclick="prevImage()"
                style="position: absolute; left: 0; top: 50%; transform: translateY(-50%); background: rgba(0,0,0,0.3); color: white; border: none; font-size: 20px; padding: 10px; cursor: pointer;">❮</button>
            <button onclick="nextImage()"
                style="position: absolute; right: 0; top: 50%; transform: translateY(-50%); background: rgba(0,0,0,0.3); color: white; border: none; font-size: 20px; padding: 10px; cursor: pointer;">❯</button>
        </div>

    </section>
    <hr style="border: none; height: 1px; background-color: #333; opacity: 0.2; margin: 10px 0;">

    <section class="rsvp fade" style="text-align: center; padding: 60px 20px;">
        <h2 class="section-title">CONFIRMA TU ASISTENCIA</h2>
        <p style="margin-bottom: 30px; max-width: 500px; margin-left: auto; margin-right: auto;">Una vez que confirmes
            tu asistencia, podrás descargar tu boleto.</p>
        <form style="max-width: 400px; margin: 0 auto; text-align: left;" name="formularioboletos"
            id="formularioboletos">
            <label for="name">Número de teléfono</label><br>
            <input type="text" id="name" name="name" placeholder="Nombre o Número de teléfono" required
                style="width: 100%; padding: 10px; margin: 10px 0 20px; border: 1px solid #ccc; border-radius: 5px;">
            <div id="invitados-container"></div>
            <div id="rsvp-msg" style="margin-bottom:10px;"></div>
            <button type="button" class="btn" id="confirmarBtn"
                style="width: 100%;margin-top:10px;padding: 15px; background-color: #111; color: white; text-decoration: none; border-radius: 5px; display: inline-block; ">Confirmar</button>
        </form>

    </section>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            fetch("{{ route('invitados.buscar') }}")
                .then(res => res.json())
                .then(data => {
                    if (data.length >= 0) {
                        const container = document.getElementById('invitados-container');
                        container.innerHTML = `
                    <label for="invitado">Invitado</label><br>
                    <input type="text" id="invitado" name="invitado" placeholder="Nombre del invitado"
                        style="width: 100%; padding: 10px; margin: 10px 0 20px; border: 1px solid #ccc; border-radius: 5px;">
                    <button type="button" class="btn" id="guardarInvitadoBtn"
                        style="width: 100%;margin-bottom:10px;padding: 15px; background-color: #111; color: white; text-decoration: none; border-radius: 5px; display: inline-block;">Guardar invitado</button>
                    <div id="invitado-msg" style="margin-bottom:10px;"></div>
                `;

                        document.getElementById('guardarInvitadoBtn').onclick = function() {
                            const nombre = document.getElementById('invitado').value;

                            fetch("{{ route('invitados.guardar') }}", {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                    },
                                    body: JSON.stringify({
                                        nombre: nombre
                                    })
                                })
                                .then(res => res.json())
                                .then(resp => {
                                    document.getElementById('invitado-msg').innerText =
                                        resp.message || 'Guardado';
                                })
                                .catch(err => {
                                    document.getElementById('invitado-msg').innerText =
                                        'Error al guardar';
                                    console.error(err);
                                });
                        }
                    }
                });
        });
    </script>

    <script>
        const images = [
            "{{ asset('img/FINAL 2.jpg') }}",
            "{{ asset('img/FINAL 3.jpg') }}",
            "{{ asset('img/FINAL 4.jpg') }}",
            "{{ asset('img/FINAL 5.jpg') }}",
            "{{ asset('img/FINAL 6.jpg') }}",
            "{{ asset('img/FINAL 7.jpg') }}",
            "{{ asset('img/FINAL 8.jpg') }}",
            "{{ asset('img/FINAL 9.jpg') }}"
        ];
        let currentIndex = 0;
        const imgEl = document.getElementById('carousel-image');

        function showImage(index) {
            imgEl.style.opacity = 0;
            setTimeout(() => {
                imgEl.src = images[index];
                imgEl.style.opacity = 1;
            }, 300);
        }

        function nextImage() {
            currentIndex = (currentIndex + 1) % images.length;
            showImage(currentIndex);
        }

        function prevImage() {
            currentIndex = (currentIndex - 1 + images.length) % images.length;
            showImage(currentIndex);
        }

        // Countdown timer
        const weddingDate = new Date('2025-11-23T00:00:00');
        const countdownEl = document.getElementById('countdown');

        function updateCountdown() {
            const now = new Date();
            const diff = weddingDate - now;
            if (diff < 0) {
                countdownEl.innerHTML = "Свадьба состоялась!";
                return;
            }
            const days = Math.floor(diff / (1000 * 60 * 60 * 24));
            const hours = Math.floor((diff / (1000 * 60 * 60)) % 24);
            const minutes = Math.floor((diff / (1000 * 60)) % 60);
            const seconds = Math.floor((diff / 1000) % 60);
            countdownEl.innerHTML = `
      <div>${days}<br><span style="font-size: 0.5em">Dias</span></div>
      <div>${hours}<br><span style="font-size: 0.5em">Horas</span></div>
      <div>${minutes}<br><span style="font-size: 0.5em">Min</span></div>
      <div>${seconds}<br><span style="font-size: 0.5em">Seg</span></div>
    `;
        }
        setInterval(updateCountdown, 1000);
        updateCountdown();
    </script>

    <script>
        // Animación al hacer scroll
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('show');
                }
            });
        });

        document.querySelectorAll('.fade').forEach(el => observer.observe(el));
    </script>


    <script>
        const images = [
            'https://i.ibb.co/zPNLTSS/photo1.jpg',
            'https://i.ibb.co/SJZLf1g/photo2.jpg',
            'https://i.ibb.co/9Zs3r2n/photo3.jpg'
        ];
        let currentIndex = 0;
        const imgEl = document.getElementById('carousel-image');

        function showImage(index) {
            imgEl.style.opacity = 0;
            setTimeout(() => {
                imgEl.src = images[index];
                imgEl.style.opacity = 1;
            }, 300);
        }

        function nextImage() {
            currentIndex = (currentIndex + 1) % images.length;
            showImage(currentIndex);
        }

        function prevImage() {
            currentIndex = (currentIndex - 1 + images.length) % images.length;
            showImage(currentIndex);
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/izitoast/dist/js/iziToast.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/izitoast/dist/css/iziToast.min.css">

    <script>
        document.getElementById('confirmarBtn').onclick = function() {
            const name = document.getElementById('name').value;
            const msgDiv = document.getElementById('rsvp-msg');
            const invitadosContainer = document.getElementById('invitados-container');
            msgDiv.innerText = '';
            invitadosContainer.innerHTML = '';

            function renderInvitados(data) {
                invitadosContainer.innerHTML = '';
                let boletosConfirmados = [];

                if (!data.existe) {
                    msgDiv.innerText = data.message;
                    return;
                }
                data.invitados.forEach(inv => {
                    // Asegura que confirmado sea string y compara correctamente
                    let confirmado = inv.confirmado === 1 || inv.confirmado === '1';
                    let noConfirmado = inv.confirmado === 0 || inv.confirmado === '0';

                    let html = `
<div class="invitado" id="invitado-${inv.id}" style="border:1px solid #ccc; padding:10px; margin:10px 0; border-radius:5px;">
    <strong>${inv.nombre ? inv.nombre : ''}</strong><br>
    ${inv.telefono && inv.telefono !== 'undefined' && inv.telefono !== null && inv.telefono !== '' ? 'Tel: ' + inv.telefono + '<br>' : ''}
`;

                    if (inv.nombre && inv.nombre.toLowerCase() === 'acompañante') {
                        html += `
    <input type="text" id="nuevo-nombre-${inv.id}" placeholder="Escribe tu nombre real"
        style="width:100%; padding:8px; margin:8px 0; border:1px solid #ccc; border-radius:5px;">
    <button type="button" class="guardar-btn btn-minimal" data-id="${inv.id}">Guardar nombre</button>
`;
                    } else {
                        let siActivo = confirmado ? "btn-active" : "";
                        let noActivo = noConfirmado ? "btn-active" : "";

                        html += `
    <button type="button" class="confirmar-si btn-minimal ${siActivo}" data-id="${inv.id}" data-nombre="${inv.nombre ? inv.nombre : ''}">Sí</button>
    <button type="button" class="confirmar-no btn-minimal ${noActivo}" data-id="${inv.id}" data-nombre="${inv.nombre ? inv.nombre : ''}">No</button>
`;

                        // Mostrar estado textual y botón de boleto si está confirmado
                        if (confirmado) {
                            
                            html += `
        
        <a href="{{ url('/invitados/boleto') }}/${inv.id}" target="_blank" class="btn-minimal">🎟 Descargar boleto</a>
    `;
                            boletosConfirmados.push(inv.id);
                        } else if (noConfirmado) {
                            
                        }
                    }

                    html += `</div>`;
                    invitadosContainer.innerHTML += html;
                });

                // Botón para descargar todos los boletos si hay al menos uno confirmado
                if (boletosConfirmados.length > 0) {
                    let ids = boletosConfirmados.join(',');
                    invitadosContainer.innerHTML =
                        `<button type="button" class="btn" style="width: 100%;margin-top:10px;padding: 15px; background-color: #111; color: white; text-decoration: none; border-radius: 5px; display: inline-block; " onclick="window.open('{{ url('/invitados/boletos') }}?ids=${ids}', '_blank')">🎟 Descargar todos los boletos</button><br><br>`
                        + invitadosContainer.innerHTML;
                }

                // Evento para confirmar "Sí"
                document.querySelectorAll('.confirmar-si').forEach(btn => {
                    btn.addEventListener('click', function() {
                        let id = this.dataset.id;
                        let nombre = this.dataset.nombre;

                        fetch("{{ route('invitados.confirmar') }}", {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: JSON.stringify({
                                    id: id,
                                    confirmado: 1
                                })
                            })
                            .then(res => res.json())
                            .then(resp => {
                                iziToast.success({
                                    title: 'Confirmado',
                                    message: nombre +
                                        ' ha confirmado asistencia 🎉',
                                    position: 'topRight'
                                });
                                // Volver a consultar para actualizar el estado visual
                                fetch("{{ route('invitados.buscar') }}?name=" + encodeURIComponent(name), {
                                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                                })
                                .then(res => res.json())
                                .then(renderInvitados);
                            })
                            .catch(() => {
                                iziToast.error({
                                    title: 'Error',
                                    message: 'No se pudo guardar la confirmación',
                                    position: 'topRight'
                                });
                            });
                    });
                });

                // Evento para confirmar "No"
                document.querySelectorAll('.confirmar-no').forEach(btn => {
                    btn.addEventListener('click', function() {
                        let id = this.dataset.id;
                        let nombre = this.dataset.nombre;

                        fetch("{{ route('invitados.confirmar') }}", {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: JSON.stringify({
                                    id: id,
                                    confirmado: 0
                                })
                            })
                            .then(res => res.json())
                            .then(resp => {
                                iziToast.info({
                                    title: 'Cancelado',
                                    message: nombre + ' no asistirá 😔',
                                    position: 'topRight'
                                });
                                // después abrimos WhatsApp
                                let numeroWhatsApp = "5213330000000";
                                let mensaje = encodeURIComponent("Hola, soy " + nombre + ". No podré asistir 😔");
                                window.open("https://wa.me/" + numeroWhatsApp + "?text=" + mensaje, "_blank");
                                // Volver a consultar para actualizar el estado visual
                                fetch("{{ route('invitados.buscar') }}?name=" + encodeURIComponent(name), {
                                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                                })
                                .then(res => res.json())
                                .then(renderInvitados);
                            })
                            .catch(() => {
                                iziToast.error({
                                    title: 'Error',
                                    message: 'No se pudo registrar la cancelación',
                                    position: 'topRight'
                                });
                            });
                    });
                });
                // Evento para guardar acompañante
                document.querySelectorAll('.guardar-btn').forEach(btn => {
                    btn.addEventListener('click', function() {
                        let id = this.dataset.id;
                        let nuevoNombre = document.getElementById('nuevo-nombre-' + id).value;

                        fetch("{{ route('invitados.guardar') }}", {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: JSON.stringify({
                                    id: id,
                                    nombre: nuevoNombre
                                })
                            })
                            .then(res => res.json())
                            .then(resp => {
                                iziToast.success({
                                    title: 'Guardado',
                                    message: resp.message || 'Nombre actualizado',
                                    position: 'topRight'
                                });
                                // Volver a consultar para actualizar el estado visual
                                fetch("{{ route('invitados.buscar') }}?name=" + encodeURIComponent(name), {
                                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                                })
                                .then(res => res.json())
                                .then(renderInvitados);
                            })
                            .catch(() => {
                                iziToast.error({
                                    title: 'Error',
                                    message: 'No se pudo guardar el nombre',
                                    position: 'topRight'
                                });
                            });
                    });
                });

               
            }

            fetch("{{ route('invitados.buscar') }}?name=" + encodeURIComponent(name), {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(res => res.json())
                .then(renderInvitados)
                .catch(() => {
                    msgDiv.innerText = 'Error al buscar invitado';
                });
        };
    </script>

    <style>
        .btn-minimal {
            padding: 8px 16px;
            margin: 5px;
            border: 1px solid #000;
            background: transparent;
            color: #000;
            font-size: 14px;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-minimal:hover {
            background: #000;
            color: #fff;
        }

        .btn-active {
            background: #000 !important;
            color: #fff !important;
        }
    </style>
</body>



</html>
