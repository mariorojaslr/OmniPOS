<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>📺 Pantalla de Sala de Espera — {{ $empresa->nombre_comercial }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    @php
        // Tiempos de animación del zócalo inferior (ticker)
        $tFade  = (int)($empresa->config_pasarelas['ticker_fade_time'] ?? 3);
        $tRead  = (int)($empresa->config_pasarelas['ticker_read_time'] ?? 10);
        $tPause = (int)($empresa->config_pasarelas['ticker_pause_time'] ?? 20);

        // Perfil de tamaño de televisor configurado por clínica (por defecto 32 pulgadas)
        // Prioridad: 1) Medida directa en la URL (/demo32, /demo42, /tv/cami50), 2) ?tv=XX, 3) Config de la clínica
        $tvParam = request()->query('tv');
        $tvSizeConfig = $empresa->config_pasarelas['tv_screen_size'] ?? '32';
        $tvForcedFromRoute = $tvSizeForced ?? null;
        $hasForcedSize = !empty($tvForcedFromRoute) || in_array($tvParam, ['32', '40', '50', '55']);

        $tvSize = $tvForcedFromRoute
            ?? (in_array($tvParam, ['32', '40', '50', '55'])
                ? $tvParam
                : (in_array($tvSizeConfig, ['32', '40', '50', '55']) ? $tvSizeConfig : '32'));

        $tvDisplayLabel = !empty($tvLabelCustom)
            ? $tvLabelCustom
            : ($tvSize == '55' ? '55"+' : $tvSize . '"');
    @endphp

    <style>
        /* =====================================================================
         * VARIABLES BASE CALIBRADAS PARA TELEVISOR DE 32 PULGADAS (POR DEFECTO)
         * Resolución habitual HD (1280x720 / 1366x768) con proporciones limpias
         * ===================================================================== */
        :root,
        body[data-tv-size="32"] {
            --header-h: 9vh;
            --main-h: 77vh;
            --ticker-h: 14vh;
            --ambient-w: 57%;
            --queue-w: 43%;
            --panel-pad: 12px;
            --header-pad-x: 20px;
            --header-title-size: clamp(1rem, 1.55vw, 1.4rem);
            --header-clock-size: clamp(1.05rem, 1.75vw, 1.55rem);
            --header-badge-size: clamp(0.68rem, 0.9vw, 0.85rem);
            --queue-heading-size: clamp(0.85rem, 1.15vw, 1.05rem);

            /* Tarjeta principal de llamado activo */
            --call-pad: 14px 16px;
            --call-badge-size: clamp(0.7rem, 0.92vw, 0.88rem);
            --call-name-size: clamp(1.3rem, 2.2vw, 2rem);
            --call-doc-size: clamp(0.82rem, 1.08vw, 1rem);
            --call-box-size: clamp(0.92rem, 1.3vw, 1.2rem);
            --call-icon-size: clamp(1.8rem, 2.6vw, 2.5rem);

            /* Tarjetas de historial reciente */
            --hist-pad: 8px 12px;
            --hist-name-size: clamp(0.88rem, 1.2vw, 1.1rem);
            --hist-doc-size: clamp(0.72rem, 0.92vw, 0.85rem);
            --hist-box-size: clamp(0.72rem, 0.92vw, 0.86rem);
            --hist-hour-size: clamp(0.72rem, 0.92vw, 0.86rem);

            /* Zócalo inferior (Ticker) */
            --ticker-badge-size: clamp(0.76rem, 1vw, 0.95rem);
            --ticker-badge-pad: 6px 14px;
            --ticker-text-size: clamp(0.92rem, 1.38vw, 1.32rem);
        }

        /* =====================================================================
         * PERFIL CALIBRADO PARA TELEVISOR DE 40" / 43" (FULL HD)
         * ===================================================================== */
        body[data-tv-size="40"] {
            --header-h: 9.5vh;
            --main-h: 75.5vh;
            --ticker-h: 15vh;
            --ambient-w: 60%;
            --queue-w: 40%;
            --panel-pad: 15px;
            --header-pad-x: 28px;
            --header-title-size: clamp(1.15rem, 1.75vw, 1.7rem);
            --header-clock-size: clamp(1.25rem, 1.95vw, 1.85rem);
            --header-badge-size: clamp(0.75rem, 0.98vw, 0.95rem);
            --queue-heading-size: clamp(0.95rem, 1.25vw, 1.2rem);

            --call-pad: 18px 20px;
            --call-badge-size: clamp(0.8rem, 1.02vw, 1rem);
            --call-name-size: clamp(1.6rem, 2.6vw, 2.5rem);
            --call-doc-size: clamp(0.95rem, 1.25vw, 1.2rem);
            --call-box-size: clamp(1.05rem, 1.5vw, 1.45rem);
            --call-icon-size: clamp(2.2rem, 3vw, 3rem);

            --hist-pad: 10px 14px;
            --hist-name-size: clamp(1rem, 1.4vw, 1.32rem);
            --hist-doc-size: clamp(0.82rem, 1.02vw, 0.98rem);
            --hist-box-size: clamp(0.82rem, 1.05vw, 1rem);
            --hist-hour-size: clamp(0.82rem, 1vw, 0.96rem);

            --ticker-badge-size: clamp(0.9rem, 1.15vw, 1.12rem);
            --ticker-badge-pad: 8px 18px;
            --ticker-text-size: clamp(1.1rem, 1.65vw, 1.62rem);
        }

        /* =====================================================================
         * PERFIL CALIBRADO PARA TELEVISOR DE 50" (FULL HD / 4K)
         * ===================================================================== */
        body[data-tv-size="50"] {
            --header-h: 10vh;
            --main-h: 74vh;
            --ticker-h: 16vh;
            --ambient-w: 62%;
            --queue-w: 38%;
            --panel-pad: 18px;
            --header-pad-x: 34px;
            --header-title-size: clamp(1.3rem, 1.95vw, 2rem);
            --header-clock-size: clamp(1.4rem, 2.15vw, 2.15rem);
            --header-badge-size: clamp(0.82rem, 1.08vw, 1.05rem);
            --queue-heading-size: clamp(1.05rem, 1.4vw, 1.35rem);

            --call-pad: 20px 24px;
            --call-badge-size: clamp(0.88rem, 1.12vw, 1.1rem);
            --call-name-size: clamp(1.9rem, 3vw, 3rem);
            --call-doc-size: clamp(1.08rem, 1.4vw, 1.38rem);
            --call-box-size: clamp(1.2rem, 1.7vw, 1.7rem);
            --call-icon-size: clamp(2.6rem, 3.4vw, 3.5rem);

            --hist-pad: 12px 16px;
            --hist-name-size: clamp(1.15rem, 1.6vw, 1.55rem);
            --hist-doc-size: clamp(0.9rem, 1.12vw, 1.08rem);
            --hist-box-size: clamp(0.9rem, 1.15vw, 1.12rem);
            --hist-hour-size: clamp(0.88rem, 1.1vw, 1.06rem);

            --ticker-badge-size: clamp(1.05rem, 1.3vw, 1.3rem);
            --ticker-badge-pad: 9px 20px;
            --ticker-text-size: clamp(1.3rem, 1.95vw, 1.95rem);
        }

        /* =====================================================================
         * PERFIL CALIBRADO PARA TELEVISOR DE 55" / 65"+ (HALL CENTRAL AMPLIO)
         * ===================================================================== */
        body[data-tv-size="55"] {
            --header-h: 10vh;
            --main-h: 73vh;
            --ticker-h: 17vh;
            --ambient-w: 64%;
            --queue-w: 36%;
            --panel-pad: 20px;
            --header-pad-x: 40px;
            --header-title-size: clamp(1.45rem, 2.2vw, 2.3rem);
            --header-clock-size: clamp(1.55rem, 2.4vw, 2.45rem);
            --header-badge-size: clamp(0.9rem, 1.15vw, 1.15rem);
            --queue-heading-size: clamp(1.15rem, 1.5vw, 1.5rem);

            --call-pad: 24px 26px;
            --call-badge-size: clamp(0.95rem, 1.2vw, 1.22rem);
            --call-name-size: clamp(2.2rem, 3.5vw, 3.5rem);
            --call-doc-size: clamp(1.2rem, 1.55vw, 1.55rem);
            --call-box-size: clamp(1.35rem, 1.9vw, 1.95rem);
            --call-icon-size: clamp(3rem, 3.8vw, 4rem);

            --hist-pad: 14px 18px;
            --hist-name-size: clamp(1.3rem, 1.85vw, 1.85rem);
            --hist-doc-size: clamp(1rem, 1.25vw, 1.22rem);
            --hist-box-size: clamp(1rem, 1.25vw, 1.25rem);
            --hist-hour-size: clamp(0.95rem, 1.2vw, 1.18rem);

            --ticker-badge-size: clamp(1.2rem, 1.45vw, 1.5rem);
            --ticker-badge-pad: 10px 24px;
            --ticker-text-size: clamp(1.5rem, 2.2vw, 2.25rem);
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #000000;
            color: #ffffff;
            height: 100vh;
            width: 100vw;
            overflow: hidden;
            margin: 0;
            padding: 0;
        }

        /* Cabecera Superior del Monitor */
        .header-tv {
            height: var(--header-h);
            border-bottom: 2px solid rgba(255, 255, 255, 0.08);
            background: #090d16;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 var(--header-pad-x);
            gap: 12px;
        }

        .header-clinic-title {
            font-size: var(--header-title-size);
            font-weight: 800;
            color: #ffffff;
            margin: 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 48vw;
        }

        .header-clock {
            font-size: var(--header-clock-size);
            font-weight: 800;
            color: #ffffff;
            margin: 0;
            white-space: nowrap;
        }

        .header-status-badge {
            font-size: var(--header-badge-size);
            padding: 6px 14px;
            white-space: nowrap;
        }

        .tv-size-btn {
            background: rgba(255, 255, 255, 0.08);
            color: #e2e8f0;
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 999px;
            padding: 4px 12px;
            font-size: var(--header-badge-size);
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s ease;
            white-space: nowrap;
        }
        .tv-size-btn:hover {
            background: rgba(56, 189, 248, 0.25);
            border-color: #38bdf8;
            color: #ffffff;
        }

        /* Contenedor Principal Dividido (Video Izquierda + Llamados Derecha) */
        .main-container-tv {
            height: var(--main-h);
            width: 100%;
            display: flex;
            flex-direction: row;
            overflow: hidden;
        }

        .ambient-panel {
            width: var(--ambient-w);
            height: 100%;
            padding: var(--panel-pad) calc(var(--panel-pad) * 0.5) var(--panel-pad) var(--panel-pad);
        }

        .video-container {
            height: 100%;
            width: 100%;
            overflow: hidden;
            border-radius: 18px;
            border: 2px solid rgba(255, 255, 255, 0.08);
            background-color: #000000;
        }

        .queue-panel {
            width: var(--queue-w);
            height: 100%;
            background-color: #000000;
            padding: var(--panel-pad) var(--panel-pad) var(--panel-pad) calc(var(--panel-pad) * 0.5);
            display: flex;
            flex-direction: column;
            min-width: 0;
            overflow: hidden;
        }

        .queue-heading {
            font-size: var(--queue-heading-size);
            font-weight: 800;
            letter-spacing: 0.5px;
            color: #f8fafc;
            border-bottom: 1px solid rgba(255, 255, 255, 0.14);
            padding-bottom: 8px;
            margin-bottom: 10px;
            text-align: center;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .scrollable-history {
            overflow-y: auto;
            overflow-x: hidden;
            scrollbar-width: thin;
            scrollbar-color: rgba(255, 255, 255, 0.12) transparent;
        }
        .scrollable-history::-webkit-scrollbar {
            width: 5px;
        }
        .scrollable-history::-webkit-scrollbar-track {
            background: transparent;
        }
        .scrollable-history::-webkit-scrollbar-thumb {
            background-color: rgba(255, 255, 255, 0.18);
            border-radius: 10px;
        }

        /* Zócalo Inferior de Mensajes (Ticker) */
        .full-width-ticker {
            height: var(--ticker-h);
            width: 100%;
            background: #000000; /* OLED Deep Black */
            border-top: 2px solid rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
            padding: 0 20px;
        }

        .ticker-message {
            position: absolute;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 94%;
            max-height: 92%;
            text-align: left;
            opacity: 0;
            transition: opacity {{ $tFade }}s ease-in-out;
            pointer-events: none;
            gap: 16px;
        }

        .ticker-message.state-active {
            opacity: 1;
            pointer-events: auto;
        }

        .ticker-badge {
            font-size: var(--ticker-badge-size);
            font-weight: 800;
            color: #ffc107;
            background: rgba(255, 193, 7, 0.12);
            border: 1px solid rgba(255, 193, 7, 0.35);
            text-transform: uppercase;
            padding: var(--ticker-badge-pad);
            border-radius: 12px;
            letter-spacing: 1px;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .ticker-text {
            font-size: var(--ticker-text-size);
            font-weight: 700;
            color: #ffffff;
            line-height: 1.22;
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }

        /* Tarjetas de Turnos y Llamados */
        .card-turno {
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 14px;
            transition: all 0.3s ease;
            min-width: 0;
        }

        .card-llamado-principal {
            padding: var(--call-pad);
            margin-bottom: 10px;
        }

        .card-llamado-grande {
            background: #0b1120;
            border: 3px solid #ffc107;
            border-radius: 18px;
            box-shadow: 0 0 28px rgba(255, 193, 7, 0.22);
            animation: alertGlow 1.8s infinite alternate ease-in-out;
        }

        .call-badge-top {
            font-size: var(--call-badge-size);
            padding: 4px 12px;
        }

        .call-patient-name {
            font-size: var(--call-name-size);
            font-weight: 800;
            line-height: 1.12;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            word-break: break-word;
            margin: 6px 0;
        }

        .call-doctor-line {
            font-size: var(--call-doc-size);
            color: #e2e8f0;
            margin-bottom: 8px;
        }

        .call-box-badge {
            font-size: var(--call-box-size);
            padding: 6px 16px;
            font-weight: 800;
        }

        .call-speaker-icon {
            font-size: var(--call-icon-size);
        }

        .card-historial-item {
            padding: var(--hist-pad);
            margin-bottom: 6px;
            background: rgba(15, 23, 42, 0.72);
            gap: 10px;
        }

        .hist-patient-name {
            font-size: var(--hist-name-size);
            font-weight: 800;
            color: #ffffff;
            text-transform: uppercase;
            margin: 0;
            line-height: 1.18;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .hist-doctor-name {
            font-size: var(--hist-doc-size);
            color: #cbd5e1;
            display: block;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .hist-box-badge {
            font-size: var(--hist-box-size);
            padding: 4px 10px;
            white-space: nowrap;
        }

        .hist-hour-text {
            font-size: var(--hist-hour-size);
            white-space: nowrap;
        }

        @keyframes alertGlow {
            from { border-color: #ffc107; box-shadow: 0 0 18px rgba(255, 193, 7, 0.12); }
            to { border-color: #10b981; box-shadow: 0 0 36px rgba(16, 185, 129, 0.3); }
        }

        /* ANIMACIONES */
        .animate-pulse {
            animation: pulse 1.8s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(255, 193, 7, 0.35); }
            70% { transform: scale(1.015); box-shadow: 0 0 0 12px rgba(255, 193, 7, 0); }
            100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(255, 193, 7, 0); }
        }

        .animate-bounce-custom {
            animation: bounceCustom 0.8s infinite alternate ease-in-out;
        }
        @keyframes bounceCustom {
            from { transform: translateY(0); }
            to { transform: translateY(-6px); }
        }

        /* Tarjeta de desbloqueo inicial calibrada para 32" y mayores */
        .glass-unlock-card {
            background: rgba(15, 23, 42, 0.92);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 24px;
            padding: clamp(22px, 3.5vw, 42px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.65);
            max-width: min(560px, 88vw);
            width: 90%;
        }
        .glass-unlock-card h2 {
            font-size: clamp(1.3rem, 2.2vw, 1.9rem);
        }
        .glass-unlock-card p {
            font-size: clamp(0.9rem, 1.2vw, 1.1rem);
            color: #cbd5e1 !important;
        }
    </style>
</head>
<body data-tv-size="{{ $tvSize }}">

    <!-- OVERLAY OBLIGATORIO DE DESBLOQUEO DE AUDIO (CUMPLIMIENTO AUTOPLAY BROWSER) -->
    <div id="audio_unlock_overlay" class="position-fixed top-0 start-0 w-100 h-100 d-flex flex-column align-items-center justify-content-center" style="background: #000000; z-index: 9999999; transition: opacity 0.5s ease;">
        <div class="glass-unlock-card text-center">
            <span class="mb-3 d-block animate-bounce-custom" style="font-size: clamp(2.5rem, 5vw, 4.2rem);">🔊</span>
            <h2 class="fw-extrabold text-white mb-2">Pantalla de Sala de Espera Activa</h2>
            <p class="mb-4">Presione el botón inferior (o la tecla <strong>OK / Enter</strong> del control remoto) para activar la música ambiental y los llamados por voz.</p>
            <button class="btn btn-warning btn-lg rounded-pill px-4 py-2 fw-bold text-dark shadow" style="font-size: clamp(0.95rem, 1.4vw, 1.25rem);" onclick="unlockAudioAndStart()">
                📺 INICIAR MONITOR DE SALA
            </button>
        </div>
    </div>

    <!-- CABECERA DEL TELEVISOR -->
    <div class="header-tv">
        <div class="d-flex align-items-center gap-2" style="min-width: 0;">
            <span style="font-size: var(--header-title-size);">🏥</span>
            <h2 class="header-clinic-title">{{ $empresa->nombre_comercial }}</h2>
        </div>
        <div class="d-flex align-items-center gap-2 gap-md-3 flex-shrink-0">
            <span class="badge bg-success rounded-pill fw-bold text-uppercase shadow-sm header-status-badge">
                ● Sala Activa
            </span>
            <button type="button" id="tv_size_toggle_btn" class="tv-size-btn" onclick="cycleTvSize()" title="Cambiar escala según pulgadas del televisor">
                📺 {{ $tvDisplayLabel }}
            </button>
            <h2 id="clock_tv" class="header-clock font-monospace">00:00:00</h2>
        </div>
    </div>

    <!-- CONTENEDOR PRINCIPAL DIVIDIDO (VIDEO AMBIENTAL + HISTORIAL DE LLAMADOS) -->
    <div class="main-container-tv">
        <!-- Panel Izquierdo: Reproductor Ambiental de YouTube -->
        <div class="ambient-panel">
            @php
                // Recopilar playlists no vacías
                $playlists = [];
                for($i=1; $i<=5; $i++) {
                    $pid = $empresa->config_pasarelas['youtube_playlist_id_'.$i] ?? '';
                    if(empty($pid) && $i == 1) {
                        $pid = $empresa->config_pasarelas['youtube_playlist_id'] ?? 'PLUw7Nsql2TwQrUwKitNw4OIoxYAzEWczn';
                    }
                    if(!empty($pid)) {
                        $playlists[] = $pid;
                    }
                }
                if(empty($playlists)) {
                    $playlists[] = 'PLUw7Nsql2TwQrUwKitNw4OIoxYAzEWczn';
                }
            @endphp
            <div class="video-container shadow-sm" id="tv_youtube_player"></div>
        </div>

        <!-- Panel Derecho: Cola y Llamados Recientes -->
        <div class="queue-panel">
            <h4 class="queue-heading">
                🔊 Llamados Recientes
            </h4>
            <div id="historics_tv_list" class="d-flex flex-column gap-1 flex-grow-1 scrollable-history pe-1">
                <!-- Se alimenta dinámicamente -->
                <div class="text-center py-4 text-white opacity-75" style="font-size: var(--call-doc-size);">
                    🛋️ Esperando llamados del día...
                </div>
            </div>
        </div>
    </div>

    <!-- BOTTOM FULL-WIDTH TICKER (18vh): Spans the whole screen width, underneath both panels -->
    @php
        $tTitle1 = $empresa->config_pasarelas['ticker_title_1'] ?? '📇 Tenga su DNI Listo';
        $tDesc1  = $empresa->config_pasarelas['ticker_desc_1'] ?? 'Entregue su documento nacional de identidad en recepción para registrar su ingreso.';
        $tTitle2 = $empresa->config_pasarelas['ticker_title_2'] ?? '📁 Digitalice sus Estudios';
        $tDesc2  = $empresa->config_pasarelas['ticker_desc_2'] ?? 'Presente radiografías, PDF o análisis previos a la secretaria para cargarlos de inmediato.';
        $tTitle3 = $empresa->config_pasarelas['ticker_title_3'] ?? '🧼 Cuidado e Higiene';
        $tDesc3  = $empresa->config_pasarelas['ticker_desc_3'] ?? 'Utilice el dispenser de alcohol en gel disponible en los pasillos al entrar y salir.';
    @endphp
    <div class="full-width-ticker">
        <div class="ticker-message">
            <span class="ticker-badge">{{ $tTitle1 }}</span>
            <span class="ticker-text">{{ $tDesc1 }}</span>
        </div>
        <div class="ticker-message">
            <span class="ticker-badge">{{ $tTitle2 }}</span>
            <span class="ticker-text">{{ $tDesc2 }}</span>
        </div>
        <div class="ticker-message">
            <span class="ticker-badge">{{ $tTitle3 }}</span>
            <span class="ticker-text">{{ $tDesc3 }}</span>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Cargar YouTube API Asíncronamente (forma oficial y segura)
        var tag = document.createElement('script');
        tag.src = "https://www.youtube.com/iframe_api";
        var firstScriptTag = document.getElementsByTagName('script')[0];
        firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);
        // Sistema de Playlists Aleatorias
        const playlistsArray = {!! json_encode($playlists) !!};
        let ytPlayer;

        function getRandomPlaylist() {
            return playlistsArray[Math.floor(Math.random() * playlistsArray.length)];
        }

        window.onYouTubeIframeAPIReady = function() {
            let initialPlaylist = getRandomPlaylist();
            if (!initialPlaylist) initialPlaylist = 'PLUw7Nsql2TwQrUwKitNw4OIoxYAzEWczn'; // Fallback
            
            const isPlaylist = initialPlaylist.length > 15 || initialPlaylist.startsWith('PL');
            
            let playerOptions = {
                height: '100%',
                width: '100%',
                playerVars: {
                    autoplay: 1,
                    mute: 1, // Require mute for autoplay rules on load
                    controls: 1, // Mostrar controles para la secretaria
                    modestbranding: 1,
                    rel: 0,
                    loop: 1,
                    origin: window.location.origin
                },
                events: {
                    'onReady': onPlayerReady,
                    'onStateChange': onPlayerStateChange
                }
            };

            if (isPlaylist) {
                playerOptions.playerVars.listType = 'playlist';
                playerOptions.playerVars.list = initialPlaylist;
            } else {
                playerOptions.videoId = initialPlaylist;
                playerOptions.playerVars.playlist = initialPlaylist;
            }

            ytPlayer = new YT.Player('tv_youtube_player', playerOptions);
        };

        function onPlayerReady(event) {
            event.target.playVideo();
        }

        function onPlayerStateChange(event) {
            if (event.data === 0) { // ENDED
                const nextPlaylist = getRandomPlaylist();
                const isPlaylist = nextPlaylist.length > 15 || nextPlaylist.startsWith('PL');
                if (isPlaylist) {
                    event.target.loadPlaylist({
                        list: nextPlaylist,
                        listType: 'playlist'
                    });
                } else {
                    event.target.loadVideoById(nextPlaylist);
                }
            }
        }

        // Reloj en Cabecera
        function updateClockTV() {
            const now = new Date();
            document.getElementById('clock_tv').innerText = now.toTimeString().split(' ')[0];
        }
        setInterval(updateClockTV, 1000);
        updateClockTV();

        // Variables de Control
        let audioActive = false;
        let lastCalledKey = null;
        let isAlertShowing = false;
        let pollInterval = null;
        let ambientVolumeTarget = 45; // Volumen ambiental por defecto para música/video de sala
        let fadeTimer = null;
        let restoreVolumeBackupTimer = null;

        /**
         * Fader suave de volumen para el reproductor ambiental de YouTube (Audio Ducking).
         * Permite bajar gradualmente la música al emitir un llamado y volver a subirla despacio al terminar.
         */
        function fadeAmbientVolume(targetVol, durationMs = 900) {
            if (typeof ytPlayer === 'undefined' || !ytPlayer || typeof ytPlayer.getVolume !== 'function' || typeof ytPlayer.setVolume !== 'function') {
                return;
            }
            if (fadeTimer) {
                clearInterval(fadeTimer);
                fadeTimer = null;
            }

            const startVol = ytPlayer.getVolume();
            const steps = Math.max(1, Math.round(durationMs / 50));
            const diff = targetVol - startVol;
            let currentStep = 0;

            fadeTimer = setInterval(() => {
                currentStep++;
                const nextVol = Math.round(startVol + (diff * (currentStep / steps)));
                try {
                    ytPlayer.setVolume(Math.max(0, Math.min(100, nextVol)));
                } catch (e) {}

                if (currentStep >= steps) {
                    clearInterval(fadeTimer);
                    fadeTimer = null;
                }
            }, 50);
        }

        /**
         * Atenúa suavemente la música/video de fondo antes del llamado de paciente.
         */
        function duckAmbientAudioForCall() {
            if (typeof ytPlayer !== 'undefined' && ytPlayer && typeof ytPlayer.getVolume === 'function') {
                const current = ytPlayer.getVolume();
                // Guardar el nivel ambiental real elegido por el usuario en el TV si es mayor al nivel atenuado
                if (current > 12) {
                    ambientVolumeTarget = current;
                }
                // Bajar progresivamente al 4% para que el llamado por voz sea 100% nítido
                fadeAmbientVolume(4, 700);
            }
        }

        /**
         * Sube lentamente el volumen de la música ambiental una vez finalizado el mensaje de voz.
         */
        function restoreAmbientAudioAfterCall() {
            if (restoreVolumeBackupTimer) {
                clearTimeout(restoreVolumeBackupTimer);
                restoreVolumeBackupTimer = null;
            }
            // Subida gradual de 1.8 segundos para una transición agradable en sala de espera
            fadeAmbientVolume(ambientVolumeTarget, 1800);
        }

        // Permitir iniciar el monitor con el botón OK / Enter del control remoto del Smart TV
        document.addEventListener('keydown', function(e) {
            if (!audioActive && (e.key === 'Enter' || e.key === ' ' || e.key === 'OK')) {
                unlockAudioAndStart();
            }
        });

        // Desbloquear Audio al primer clic del usuario
        function unlockAudioAndStart() {
            if (audioActive) return;
            try {
                // Crear y desbloquear AudioContext
                const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                if (audioCtx.state === 'suspended') {
                    audioCtx.resume();
                }
                
                // Inicializar síntesis de voz con texto vacío para activarla en el TV
                if ('speechSynthesis' in window) {
                    window.speechSynthesis.cancel();
                    const dummyUtterance = new SpeechSynthesisUtterance('');
                    window.speechSynthesis.speak(dummyUtterance);
                }

                audioActive = true;

                // Tono acústico corto de confirmación (desbloqueo exitoso)
                const osc = audioCtx.createOscillator();
                const gain = audioCtx.createGain();
                osc.type = 'sine';
                osc.frequency.value = 523.25; // C5
                gain.gain.setValueAtTime(0.01, audioCtx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.2, audioCtx.currentTime + 0.05);
                gain.gain.exponentialRampToValueAtTime(0.0001, audioCtx.currentTime + 0.4);
                osc.connect(gain);
                gain.connect(audioCtx.destination);
                osc.start();
                osc.stop(audioCtx.currentTime + 0.5);

            } catch (e) {
                console.warn('Fallo al desbloquear audio.', e);
            }

            // Ocultar Overlay con desvanecimiento
            const overlay = document.getElementById('audio_unlock_overlay');
            if (overlay) {
                overlay.style.opacity = '0';
                setTimeout(() => {
                    overlay.remove();
                }, 500);
            }

            // Intentar reproducir video y subir suavemente al volumen ambiental
            setTimeout(() => {
                if (typeof ytPlayer !== 'undefined' && ytPlayer && typeof ytPlayer.unMute === 'function') {
                    ytPlayer.unMute();
                    ytPlayer.setVolume(5);
                    fadeAmbientVolume(ambientVolumeTarget, 1200);
                }

                // Iniciar Polling de llamados si aún no corre
                if (!pollInterval) {
                    pollActiveCall();
                    pollInterval = setInterval(pollActiveCall, 3000);
                }
            }, 500);
        }

        // Emitir tono acústico de llamado clásico de hospital (A5 -> C6)
        function playSmartTVChime() {
            if (!audioActive) return;
            try {
                const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                const freqs = [880.00, 1046.50];
                freqs.forEach((freq, idx) => {
                    setTimeout(() => {
                        const osc = audioCtx.createOscillator();
                        const gain = audioCtx.createGain();
                        osc.type = 'triangle';
                        osc.frequency.value = freq;
                        
                        gain.gain.setValueAtTime(0.01, audioCtx.currentTime);
                        gain.gain.exponentialRampToValueAtTime(0.35, audioCtx.currentTime + 0.05);
                        gain.gain.exponentialRampToValueAtTime(0.0001, audioCtx.currentTime + 0.9);
                        
                        osc.connect(gain);
                        gain.connect(audioCtx.destination);
                        osc.start();
                        osc.stop(audioCtx.currentTime + 1.1);
                    }, idx * 220);
                });
            } catch(e) {
                console.warn('Web Audio no disponible.', e);
            }
        }

        // Síntesis de Voz en Español Nativa (Text-To-Speech)
        function speakLlamado(paciente, doctor, consultorio) {
            if (!audioActive || !('speechSynthesis' in window)) return;
            try {
                // Cancelar cualquier audio de voz previo
                window.speechSynthesis.cancel();
                
                // Limpiar prefijos redundantes de Dr./Dra. para evitar duplicación al hablar
                const cleanDoctor = doctor.trim();
                const cleanDocSpoken = cleanDoctor.replace(/^(dr\.|dr|dra\.|dra)\s+/i, '');
                
                let introDoctor = "del doctor";
                const docLower = cleanDoctor.toLowerCase();
                if (docLower.startsWith('dra.') || docLower.startsWith('dra') || docLower.includes('dra. ') || docLower.includes('dra ')) {
                    introDoctor = "de la doctora";
                }
                
                // Construir mensaje amigable y limpio de redundancia
                const textoLlamado = `Paciente: ${paciente}. Por favor, diríjase al ${consultorio} ${introDoctor} ${cleanDocSpoken}.`;
                
                const utterance = new SpeechSynthesisUtterance(textoLlamado);
                utterance.lang = 'es-ES'; // Idioma Español
                utterance.rate = 0.88;    // Velocidad ligeramente pausada para máxima claridad
                utterance.pitch = 1.0;    // Tono neutro natural
                
                // Intentar buscar una voz en español del dispositivo
                const voices = window.speechSynthesis.getVoices();
                const esVoice = voices.find(v => v.lang.startsWith('es'));
                if (esVoice) {
                    utterance.voice = esVoice;
                }
                
                // Al terminar de hablar la voz, subir suavemente el volumen ambiental
                utterance.onend = function() {
                    setTimeout(restoreAmbientAudioAfterCall, 450);
                };
                utterance.onerror = function() {
                    restoreAmbientAudioAfterCall();
                };

                // Reproducir llamado por voz
                window.speechSynthesis.speak(utterance);
            } catch(e) {
                console.warn('Error en la síntesis de voz.', e);
                restoreAmbientAudioAfterCall();
            }
        }

        // Consultar llamado activo vía API (Polling de 3 segundos)
        function pollActiveCall() {
            fetch('{{ url("/portal/api/turnero") }}/{{ $empresa->slug }}/activo')
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        
                        // 1. GESTIONAR EVENTO DE LLAMADO SONORO/DE VOZ (SI ES RECIENTE Y NO SE HA MOSTRADO)
                        if (data.called) {
                            const callKey = `${data.paciente}_${data.doctor}_${data.consultorio}_${data.called_at}`;
                            
                            if (callKey !== lastCalledKey && !isAlertShowing) {
                                lastCalledKey = callKey;
                                isAlertShowing = true;

                                // 1) Bajar suavemente la música/video ambiental (Audio Ducking / Fader)
                                duckAmbientAudioForCall();

                                // 2) Disparar campana sonora y luego la voz limpia sin interferencia
                                setTimeout(() => {
                                    playSmartTVChime();
                                }, 450);

                                setTimeout(() => {
                                    speakLlamado(data.paciente, data.doctor, data.consultorio || 'BOX 1');
                                }, 1500);

                                // Respaldo de seguridad: restaurar el volumen ambiental si el TV no disparó onend
                                if (restoreVolumeBackupTimer) clearTimeout(restoreVolumeBackupTimer);
                                restoreVolumeBackupTimer = setTimeout(() => {
                                    restoreAmbientAudioAfterCall();
                                }, 9500);

                                // Desactivar el estado animado de alerta llamando tras 15 segundos
                                setTimeout(() => {
                                    isAlertShowing = false;
                                    pollActiveCall(); // Refrescar renderizado inmediatamente
                                }, 15000);
                            }
                        }

                        // 2. RENDERIZAR LISTA UNIFICADA EN LA COLUMNA DERECHA
                        const list = document.getElementById('historics_tv_list');
                        list.innerHTML = '';

                        if (data.historicos && data.historicos.length > 0) {
                            data.historicos.forEach((h, idx) => {
                                const isFirst = (idx === 0);
                                const isCalling = (isFirst && isAlertShowing);
                                const cleanDoc = h.doctor.replace(/^(dr\.|dr|dra\.|dra)\s+/i, '');

                                if (isFirst) {
                                    // Tarjeta principal (último llamado / llamado activo) calibrada por pulgadas
                                    const item = `
                                        <div class="card-turno card-llamado-principal ${isCalling ? 'card-llamado-grande animate-pulse' : 'bg-dark bg-opacity-75 border border-success'} text-start d-flex align-items-center justify-content-between gap-2">
                                            <div class="flex-grow-1" style="min-width: 0;">
                                                <div class="d-flex align-items-center gap-2 mb-1">
                                                    <span class="badge call-badge-top ${isCalling ? 'bg-warning text-dark' : 'bg-success text-white'} rounded-pill font-monospace fw-bold ${isCalling ? 'animate-pulse' : ''}">
                                                        ${isCalling ? '📢 LLAMANDO EN BOX' : '📍 ÚLTIMO LLAMADO'}
                                                    </span>
                                                    <span class="text-success font-monospace fw-bold ms-auto call-badge-top p-0">${h.hora} hs</span>
                                                </div>
                                                
                                                <h1 class="${isCalling ? 'text-warning' : 'text-white'} call-patient-name">
                                                    ${h.paciente}
                                                </h1>
                                                
                                                <div class="call-doctor-line">
                                                    Médico: <strong class="text-info">Dr. ${cleanDoc}</strong>
                                                </div>
                                                
                                                <div class="badge bg-success rounded-pill call-box-badge border border-white border-opacity-10 d-inline-flex align-items-center gap-1">
                                                    📍 ${h.consultorio || 'Box 1'}
                                                </div>
                                            </div>
                                            ${isCalling ? `
                                            <div class="animate-bounce-custom flex-shrink-0 pe-1">
                                                <i class="bi bi-volume-up-fill text-warning call-speaker-icon"></i>
                                            </div>` : ''}
                                        </div>
                                    `;
                                    list.innerHTML += item;
                                } else {
                                    // Llamadas históricas compactas y prolijas sin desbordar
                                    const item = `
                                        <div class="card-turno card-historial-item border border-secondary border-opacity-25 d-flex align-items-center justify-content-between text-start">
                                            <div style="min-width: 0; flex: 1 1 auto;">
                                                <h5 class="hist-patient-name">${h.paciente}</h5>
                                                <span class="hist-doctor-name">Dr. ${cleanDoc}</span>
                                            </div>
                                            <div class="text-end d-flex align-items-center gap-2 flex-shrink-0">
                                                <span class="badge bg-success bg-opacity-25 border border-success border-opacity-50 text-white rounded-pill hist-box-badge fw-bold">📍 ${h.consultorio || 'Box 1'}</span>
                                                <span class="text-success font-monospace hist-hour-text fw-bold">${h.hora}</span>
                                            </div>
                                        </div>
                                    `;
                                    list.innerHTML += item;
                                }
                            });
                        } else {
                            list.innerHTML = `
                                <div class="text-center py-4 text-white opacity-75" style="font-size: var(--call-doc-size);">
                                    🛋️ Esperando llamados del día...
                                </div>
                            `;
                        }
                    }
                })
                .catch(err => console.error('Error al consultar llamados.', err));
        }

        // Selector rápido en vivo de tamaño de televisor (32", 40", 50", 55"+)
        const tvSizesOrder = ['32', '40', '50', '55'];
        const tvSizeStorageKey = 'omnipos_tv_size_{{ $empresa->id }}';
        const hasUrlTvOverride = {{ $hasForcedSize ? 'true' : 'false' }};

        /**
         * Aplica visualmente el perfil de pulgadas al documento y actualiza el indicador superior.
         */
        function applyTvSize(size) {
            const validSize = tvSizesOrder.includes(size) ? size : '32';
            document.body.setAttribute('data-tv-size', validSize);
            const btn = document.getElementById('tv_size_toggle_btn');
            if (btn) {
                btn.textContent = '📺 ' + (validSize === '55' ? '55"+' : validSize + '"');
            }
        }

        /**
         * Cicla el tamaño de TV desde el botón superior y guarda la preferencia local de ese televisor.
         */
        function cycleTvSize() {
            const current = document.body.getAttribute('data-tv-size') || '32';
            const nextIdx = (tvSizesOrder.indexOf(current) + 1) % tvSizesOrder.length;
            const nextSize = tvSizesOrder[nextIdx];
            applyTvSize(nextSize);
            try {
                localStorage.setItem(tvSizeStorageKey, nextSize);
            } catch (e) {}
        }

        // Si este televisor puntual guardó su propia calibración local (y no viene forzado por URL), aplicarla
        (function initSavedTvSize() {
            if (hasUrlTvOverride) return;
            try {
                const saved = localStorage.getItem(tvSizeStorageKey);
                if (saved && tvSizesOrder.includes(saved)) {
                    applyTvSize(saved);
                }
            } catch (e) {}
        })();

        // Cargar voces en segundo plano para asegurar que estén listas
        if ('speechSynthesis' in window) {
            window.speechSynthesis.getVoices();
            if (window.speechSynthesis.onvoiceschanged !== undefined) {
                window.speechSynthesis.onvoiceschanged = window.speechSynthesis.getVoices;
            }
        }

        // Ticker del pie de pantalla interactivo y secuencial (estilo premium con detención central)
        document.addEventListener('DOMContentLoaded', () => {
            const messages = document.querySelectorAll('.ticker-message');
            if (messages.length === 0) return;

            let currentIndex = 0;

            function showNextMessage() {
                const currentMsg = messages[currentIndex];
                
                // 1. Aparecer lentamente
                currentMsg.classList.add('state-active');

                // 2. Mostrarlo fijo (tiempo de lectura)
                setTimeout(() => {
                    // 3. Desvanecer lentamente
                    currentMsg.classList.remove('state-active');

                    // 4. Tras desvanecerse, esperar pausa en pantalla negra antes del próximo
                    setTimeout(() => {
                        currentIndex = (currentIndex + 1) % messages.length;
                        setTimeout(showNextMessage, {{ $tPause * 1000 }}); // Pausa de vacío total
                    }, {{ ($tFade * 1000) + 200 }}); // CSS fade out time + 200ms

                }, {{ $tRead * 1000 }}); // Tiempo de lectura
            }

            // Iniciar secuencia de mensajes
            showNextMessage();
        });
    </script>
</body>
</html>
