<?php
session_start();
if (empty($_SESSION['agenda_token'])) {
    $_SESSION['agenda_token'] = bin2hex(random_bytes(24));
}
$token = $_SESSION['agenda_token'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Agenda Premium | JJFUTBOL</title>
    <link rel="icon" type="image/png" href="https://jjfutbol2.lat/assets/logo.png">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, ::before, ::after { box-sizing: border-box; margin: 0; padding: 0; -webkit-tap-highlight-color: transparent; }
        html { scroll-behavior: smooth; }
        a { text-decoration: none; color: inherit; }
        :root {
            --bg: #05080f; --glass: rgba(255,255,255,.04); --glass2: rgba(255,255,255,.07);
            --gbrd: rgba(255,255,255,.10); --gbrd2: rgba(255,255,255,.06);
            --gold: #C9A84C; --gold2: #E5C97A; --golddim: rgba(201,168,76,.13);
            --goldbrd: rgba(201,168,76,.22); --red: #e05252; --green: #3ec97a;
            --text: #d4dae8; --muted: #4e5c72; --ft: 'Rajdhani', sans-serif; --fb: 'Inter', sans-serif;
        }
        body { font-family: var(--fb); background: var(--bg); background-image: radial-gradient(ellipse 140% 40% at 50% -4%, rgba(201,168,76,.06) 0%, transparent 52%), radial-gradient(ellipse 55% 30% at 95% 110%, rgba(20,44,110,.09) 0%, transparent 55%); color: var(--text); min-height: 100vh; padding-bottom: 64px; }
        .topbar { position: sticky; top: 0; z-index: 200; background: rgba(5,8,15,.80); backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px); border-bottom: 1px solid var(--gbrd2); }
        .topbar-inner { max-width: 820px; margin: 0 auto; height: 56px; padding: 0 18px; display: flex; align-items: center; justify-content: space-between; gap: 14px; }
        .brand { display: flex; align-items: center; gap: 10px; }
        .brand-logo { width: 34px; height: 34px; border-radius: 9px; border: 1px solid var(--goldbrd); background: var(--golddim); display: flex; align-items: center; justify-content: center; overflow: hidden; flex-shrink: 0; }
        .brand-logo img { width: 22px; height: 22px; object-fit: contain; }
        .brand-name { font-family: var(--ft); font-size: 19px; font-weight: 700; letter-spacing: 3px; color: var(--gold); text-transform: uppercase; line-height: 1; }
        .live-pill { display: inline-flex; align-items: center; gap: 6px; padding: 5px 12px; border-radius: 999px; background: rgba(224,82,82,.11); border: 1px solid rgba(224,82,82,.26); color: #f08080; font-size: 10px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; }
        .ldot { width: 6px; height: 6px; border-radius: 50%; background: var(--red); animation: blink 1.4s ease-in-out infinite; }
        @keyframes blink { 0%,100%{opacity:1;} 50%{opacity:.2;} }
        .hero { max-width: 820px; margin: 0 auto; padding: 28px 18px 14px; text-align: center; }
        .hero-title { font-family: var(--ft); font-size: clamp(22px,5vw,38px); font-weight: 700; color: #fff; line-height: 1.1; margin-bottom: 7px; }
        .hero-title .hl { color: var(--gold); }
        .hero-sub { font-size: 12.5px; color: var(--muted); }
        .stats-row { max-width: 820px; margin: 0 auto 18px; padding: 0 18px; display: none; gap: 8px; flex-wrap: wrap; }
        .stat-chip { display: inline-flex; align-items: center; gap: 7px; padding: 6px 13px; border-radius: 999px; background: var(--glass); border: 1px solid var(--goldbrd); font-size: 11.5px; font-weight: 600; color: var(--gold2); backdrop-filter: blur(8px); }
        .search-wrap { max-width: 820px; margin: 0 auto 18px; padding: 0 18px; }
        .search-box { display: flex; align-items: center; gap: 10px; background: var(--glass); border: 1px solid var(--gbrd); border-radius: 13px; padding: 11px 16px; backdrop-filter: blur(12px); transition: border-color .2s; }
        .search-box:focus-within { border-color: var(--gold); }
        .search-box svg { color: var(--muted); flex-shrink: 0; }
        .search-box input { flex: 1; background: none; border: 0; outline: none; color: #fff; font-size: 13.5px; font-family: var(--fb); }
        .search-box input::placeholder { color: var(--muted); }
        .agenda-wrap { max-width: 820px; margin: 0 auto; padding: 0 18px; display: flex; flex-direction: column; gap: 8px; }
        .match-card { position: relative; background: linear-gradient(135deg, rgba(255,255,255,.075), rgba(255,255,255,.025)); border: 1px solid rgba(255,255,255,.10); border-radius: 18px; overflow: hidden; backdrop-filter: blur(18px) saturate(145%); -webkit-backdrop-filter: blur(18px) saturate(145%); box-shadow: inset 0 1px 0 rgba(255,255,255,.08), 0 10px 35px rgba(0,0,0,.22); transition: border-color .2s, box-shadow .2s, transform .2s; }
        .match-card::before { content:""; position:absolute; inset:0; pointer-events:none; background: radial-gradient(circle at 18% 0%, rgba(201,168,76,.12), transparent 34%), linear-gradient(90deg, rgba(255,255,255,.045), transparent 42%); opacity:.85; }
        .match-card:hover { border-color: rgba(201,168,76,.26); box-shadow: inset 0 1px 0 rgba(255,255,255,.10), 0 14px 44px rgba(0,0,0,.34); transform: translateY(-1px); }
        .match-card.active { border-color: var(--goldbrd); box-shadow: inset 0 1px 0 rgba(255,255,255,.10), 0 18px 48px rgba(0,0,0,.42), 0 0 0 1px rgba(201,168,76,.08); }
        .match-header { padding: 13px 15px; display: flex; align-items: center; gap: 12px; cursor: pointer; user-select: none; transition: background .2s; }
        .match-card.active .match-header { background: rgba(201,168,76,.05); border-bottom: 1px solid var(--gbrd2); }
        .time-badge { display: flex; flex-direction: column; align-items: center; justify-content: center; min-width: 55px; padding: 7px 9px; border-radius: 10px; background: var(--golddim); border: 1px solid var(--goldbrd); flex-shrink: 0; }
        .time-val { font-family: var(--ft); font-size: 16px; font-weight: 700; color: var(--gold2); line-height: 1; }
        .time-val.is-live { color: var(--red); font-size: 13px; }
        .time-tz { font-size: 9px; font-weight: 600; color: var(--muted); letter-spacing: .5px; margin-top: 2px; }
        .flag-wrap { width: 42px; height: 42px; border-radius: 50%; overflow: hidden; flex-shrink: 0; background: linear-gradient(145deg, rgba(255,255,255,.12), rgba(255,255,255,.035)); border: 1px solid rgba(255,255,255,.16); display: flex; align-items: center; justify-content: center; box-shadow: inset 0 1px 0 rgba(255,255,255,.16), 0 8px 22px rgba(0,0,0,.28), 0 0 0 4px rgba(201,168,76,.045); }
        .flag-wrap img { width: 100%; height: 100%; object-fit: cover; display:block; }
        .match-info { flex: 1; min-width: 0; }
        .match-title-text { font-size: 13.5px; font-weight: 700; color: #fff; line-height: 1.3; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .match-sub { font-size: 11px; color: var(--muted); margin-top: 3px; }
        .chevron { width: 27px; height: 27px; border-radius: 8px; background: var(--glass2); border: 1px solid var(--gbrd2); display: flex; align-items: center; justify-content: center; flex-shrink: 0; transition: background .2s, transform .25s; }
        .match-card.active .chevron { background: var(--golddim); transform: rotate(180deg); }
        .chevron svg { color: var(--gold); }
        .submenu { display: none; padding: 8px 12px 12px; list-style: none; }
        .channel-item { margin-top: 6px; }
        .channel-item a { display: flex; align-items: center; gap: 11px; padding: 10px 13px; background: var(--glass2); border: 1px solid var(--gbrd2); border-radius: 10px; color: var(--text); font-size: 13px; font-weight: 600; backdrop-filter: blur(8px); transition: background .18s, border-color .18s, transform .18s, color .18s; }
        .channel-item a:hover { background: rgba(201,168,76,.13); border-color: var(--goldbrd); color: var(--gold2); transform: translateX(4px); }
        .ch-ico { width: 28px; height: 28px; border-radius: 8px; background: var(--golddim); border: 1px solid var(--goldbrd); display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .ch-ico svg { color: var(--gold); }
        .ch-lbl { flex: 1; }
        .ch-arr { color: var(--muted); flex-shrink: 0; }
        .loader-box { text-align: center; padding: 55px 20px; color: var(--muted); }
        .spin { width: 34px; height: 34px; border-radius: 50%; border: 3px solid var(--gbrd2); border-top-color: var(--gold); animation: spin .7s linear infinite; margin: 0 auto 14px; }
        @keyframes spin { to { transform: rotate(360deg); } }
        .loader-box p { font-size: 13px; font-weight: 600; }
        .empty-box { text-align: center; padding: 55px 20px; }
        .empty-ico { width: 56px; height: 56px; border-radius: 16px; background: var(--golddim); border: 1px solid var(--goldbrd); display: flex; align-items: center; justify-content: center; margin: 0 auto 14px; }
        .empty-ico svg { color: var(--gold); }
        .empty-box h3 { font-family: var(--ft); font-size: 19px; font-weight: 700; color: #fff; margin-bottom: 5px; }
        .empty-box p { font-size: 12.5px; color: var(--muted); }
        .foot { text-align: center; padding: 26px 18px 10px; font-size: 11px; color: var(--muted); }
        .foot span { color: var(--gold); font-weight: 600; }
        @media (max-width: 480px) { .match-title-text { font-size: 12.5px; } .time-val { font-size: 14px; } .match-header { padding: 11px 12px; gap: 9px; } }
    </style>
</head>
<body>

<script>
    document.addEventListener('contextmenu', function(e){ e.preventDefault(); });
    document.addEventListener('dragstart', function(e){ e.preventDefault(); });
    document.onkeydown = function(e) {
        if (e.key==='F12'||e.keyCode===123||(e.ctrlKey&&e.shiftKey&&['I','i','J','j','C','c'].indexOf(e.key)!==-1)||(e.ctrlKey&&['U','u','S','s','P','p'].indexOf(e.key)!==-1)){e.preventDefault();return false;}
    };
    setInterval(function(){var a=new Date().getTime();debugger;var b=new Date().getTime();if(b-a>100){document.body.innerHTML='<div style="background:#05080f;color:#fff;height:100vh;display:flex;align-items:center;justify-content:center;flex-direction:column;font-family:sans-serif;"><h1 style="color:#e05252;font-size:2.5rem;margin-bottom:12px">ACCESO DENEGADO</h1><p style="color:#526070">No se permite inspeccionar el codigo de JJFUTBOL.</p></div>';}},500);
</script>

<div class="topbar">
    <div class="topbar-inner">
        <div class="brand">
            <div class="brand-logo"><img src="https://jjfutbol2.lat/assets/logo.png" alt="JJFUTBOL"></div>
            <span class="brand-name">JJFUTBOL</span>
        </div>
        <span class="live-pill"><span class="ldot"></span>En Vivo</span>
    </div>
</div>

<div class="hero">
    <h1 class="hero-title">Agenda <span class="hl" id="fecha-hero">de Hoy</span></h1>
    <p class="hero-sub" id="sub-hero">Sincronizando agenda...</p>
</div>

<div class="stats-row" id="stats-row">
    <div class="stat-chip">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        <span id="stat-total">0 partidos</span>
    </div>
    <div class="stat-chip">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><rect x="2" y="7" width="20" height="15" rx="2"/><polyline points="17 2 12 7 7 2"/></svg>
        <span id="stat-canales">0 canales</span>
    </div>
</div>

<div class="search-wrap">
    <div class="search-box">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="text" id="search-input" placeholder="Buscar partido o canal...">
    </div>
</div>

<div class="agenda-wrap" id="menu">
    <div class="loader-box"><div class="spin"></div><p>Cargando partidos...</p></div>
</div>

<div class="foot">Actualizacion automatica cada 5 minutos &mdash; <span>JJFUTBOL</span></div>

<script>
    var AGENDA_TOKEN = "<?php echo $token; ?>";
    var IMG_BASE = "https://cdn.pltvhd.com";
    var allData = [];

    function limpiarUrlImg(valor) {
        if (!valor) return "";
        valor = String(valor).trim();
        if (!valor) return "";
        if (valor.indexOf("//") === 0) return "https:" + valor;
        if (/^https?:\/\//i.test(valor) || /^data:image\//i.test(valor)) return valor;
        if (valor.charAt(0) !== "/") valor = "/" + valor;
        return IMG_BASE.replace(/\/$/, "") + valor;
    }

    function logoEvento(evento) {
        return limpiarUrlImg(evento.logo || evento.bandera || evento.flag || evento.img || evento.imagen || evento.pais_logo) || "https://via.placeholder.com/42/08101e/E5C97A?text=F";
    }

    document.addEventListener("DOMContentLoaded", function() {
        setFechaHero();
        cargarAgenda();
        $(document).on("click", ".match-header", function() {
            var $card = $(this).closest(".match-card");
            var $submenu = $card.find(".submenu");
            $(".match-card").not($card).removeClass("active").find(".submenu").slideUp(180);
            $card.toggleClass("active");
            $submenu.slideToggle(180);
        });
        document.getElementById("search-input").addEventListener("input", function() {
            renderizarHTML(allData, this.value.trim().toLowerCase());
        });
        setInterval(cargarAgenda, 300000);
    });

    function setFechaHero() {
        var hoy = new Date().toLocaleDateString("es-ES", {weekday:"long",day:"numeric",month:"long"});
        document.getElementById("fecha-hero").textContent = hoy;
    }

    async function cargarAgenda() {
        try {
            var res = await fetch("agenda.php", {
                method: "POST",
                headers: {"Content-Type": "application/x-www-form-urlencoded"},
                body: "token=" + encodeURIComponent(AGENDA_TOKEN)
            });
            if (!res.ok) throw new Error("Error " + res.status);
            var datos = await res.json();
            if (datos.error) throw new Error(datos.error);
            allData = datos;
            renderizarHTML(datos, "");
        } catch(err) {
            document.getElementById("menu").innerHTML =
                '<div class="empty-box"><div class="empty-ico"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg></div><h3>Error al cargar</h3><p>No se pudieron cargar los datos.</p></div>';
        }
    }

    function renderizarHTML(datos, filtro) {
        var menu = document.getElementById("menu");
        var statsRow = document.getElementById("stats-row");
        if (!datos || datos.length === 0) {
            document.getElementById("sub-hero").textContent = "No hay eventos programados hoy";
            statsRow.style.display = "none";
            menu.innerHTML = '<div class="empty-box"><div class="empty-ico"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></div><h3>Sin partidos hoy</h3><p>No hay eventos programados en este momento.</p></div>';
            return;
        }
        var totalCh = datos.reduce(function(acc,ev){return acc+ev.canales.length;},0);
        document.getElementById("stat-total").textContent = datos.length + (datos.length===1?" partido":" partidos");
        document.getElementById("stat-canales").textContent = totalCh + (totalCh===1?" canal":" canales");
        document.getElementById("sub-hero").textContent = datos.length + " eventos disponibles en directo";
        statsRow.style.display = "flex";
        var list = filtro ? datos.filter(function(ev){return ev.titulo.toLowerCase().indexOf(filtro)!==-1||ev.canales.some(function(c){return c.canal.toLowerCase().indexOf(filtro)!==-1;});}) : datos;
        if (list.length === 0) {
            menu.innerHTML = '<div class="empty-box"><div class="empty-ico"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg></div><h3>Sin resultados</h3><p>No se encontraron partidos con ese termino.</p></div>';
            return;
        }
        var html = "";
        list.forEach(function(evento) {
            var imgSrc = logoEvento(evento);
            var canalesHtml = "";
            evento.canales.forEach(function(opcion) {
                // Solo se manda el canal_id — la URL real nunca sale al cliente
                var enlace = "evento.php?id=" + encodeURIComponent(opcion.canal_id)
                    + "&t=" + encodeURIComponent(evento.titulo)
                    + "&c=" + encodeURIComponent(opcion.canal);
                canalesHtml += '<li class="channel-item"><a href="'+enlace+'"><span class="ch-ico"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polygon points="5 3 19 12 5 21 5 3"/></svg></span><span class="ch-lbl">Ver en '+opcion.canal+'</span><svg class="ch-arr" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="9 18 15 12 9 6"/></svg></a></li>';
            });
            var hora = evento.hora || "LIVE";
            var esLive = (hora==="LIVE"||hora==="");
            html += '<div class="match-card"><div class="match-header"><div class="time-badge"><span class="time-val'+(esLive?' is-live':'')+'">'+hora+'</span>'+(esLive?'':'<span class="time-tz">LOCAL</span>')+'</div><div class="flag-wrap"><img src="'+imgSrc+'" alt="" onerror="this.src=\'https://via.placeholder.com/42/08101e/E5C97A?text=F\'"></div><div class="match-info"><div class="match-title-text">'+evento.titulo+'</div><div class="match-sub">'+evento.canales.length+(evento.canales.length===1?' canal':' canales')+' disponibles</div></div><div class="chevron"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="6 9 12 15 18 9"/></svg></div></div><ul class="submenu">'+canalesHtml+'</ul></div>';
        });
        menu.innerHTML = html;
    }
</script>
</body>
</html>
