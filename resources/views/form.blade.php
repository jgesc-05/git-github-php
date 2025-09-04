<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Contacto</title>
  <style>
    :root{
      --bg: #0f172a;          /* slate-900 */
      --card: #111827;        /* gray-900 */
      --muted: #94a3b8;       /* slate-400 */
      --text: #e5e7eb;        /* gray-200 */
      --accent: #22d3ee;      /* cyan-400 */
      --accent-strong: #06b6d4; /* cyan-500 */
      --error: #ef4444;       /* red-500 */
      --ring: rgba(34, 211, 238, .35);
      --radius: 16px;
    }

    * { box-sizing: border-box; }
    html, body { height: 100%; }
    body{
      margin: 0;
      font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, "Helvetica Neue", Arial, "Noto Sans", "Liberation Sans", sans-serif;
      background: radial-gradient(1200px 800px at 80% -10%, rgba(34,211,238,.08), transparent),
                  radial-gradient(800px 600px at -10% 110%, rgba(99,102,241,.08), transparent),
                  var(--bg);
      color: var(--text);
      display: grid;
      place-items: center;
      padding: 24px;
    }

    .card{
      width: 100%;
      max-width: 560px;
      background: linear-gradient(180deg, rgba(255,255,255,0.04), rgba(255,255,255,0.02));
      backdrop-filter: blur(8px);
      border: 1px solid rgba(148, 163, 184, 0.18);
      border-radius: var(--radius);
      box-shadow: 0 20px 40px rgba(0,0,0,.35);
      padding: 28px;
    }

    h1{
      margin: 0 0 6px 0;
      font-size: clamp(1.35rem, 1.1rem + 1.2vw, 2rem);
      letter-spacing: .3px;
    }
    p.desc{
      margin: 0 0 20px 0;
      color: var(--muted);
      font-size: .975rem;
    }

    form{ display: grid; gap: 14px; }

    .field{ display: grid; gap: 6px; }
    label{ font-weight: 600; }

    input, textarea, button{
      font: inherit;
    }

    input, textarea{
      width: 100%;
      padding: 12px 14px;
      border-radius: 12px;
      border: 1px solid rgba(148, 163, 184, 0.35);
      background: rgba(2,6,23, 0.35);
      color: var(--text);
      outline: none;
      transition: border-color .2s, box-shadow .2s, background .2s;
    }
    input::placeholder, textarea::placeholder{ color: #94a3b880; }

    input:focus, textarea:focus{
      border-color: var(--accent);
      box-shadow: 0 0 0 4px var(--ring);
      background: rgba(2,6,23, 0.55);
    }

    .hint{ color: var(--muted); font-size: .85rem; }

    button{
      cursor: pointer;
      border: none;
      padding: 12px 16px;
      border-radius: 999px;
      background: linear-gradient(90deg, var(--accent), var(--accent-strong));
      color: #001419;
      font-weight: 700;
      letter-spacing: .2px;
      transition: transform .1s ease, filter .2s ease;
    }
    button:hover{ filter: brightness(1.06); }
    button:active{ transform: translateY(1px); }

    /* A11y prefers-reduced-motion */
    @media (prefers-reduced-motion: reduce){
      *{ transition: none !important; }
    }
  </style>
</head>
<body>
  <main class="card" role="main" aria-labelledby="title-contacto">
    <h1 id="title-contacto">Contáctanos</h1>
    <p class="desc">Completa el formulario y te responderemos lo antes posible.</p>

    <form action="{{ route('contacto.store') }}" method="GET" novalidate>
      <div class="field">
        <label for="nombre">Nombre</label>
        <input id="nombre" name="nombre" type="text" placeholder="Tu nombre" required autocomplete="name" />
      </div>

      <div class="field">
        <label for="correo">Correo electrónico</label>
        <input id="correo" name="correo" type="email" placeholder="tucorreo@ejemplo.com" required autocomplete="email" />
        <span class="hint" id="correo-hint">Usa un correo válido para poder contactarte.</span>
      </div>

      <div class="field">
        <label for="mensaje">Mensaje</label>
        <textarea id="mensaje" name="mensaje" rows="6" placeholder="Escribe tu mensaje aquí..." required></textarea>
      </div>

      <button type="submit">Enviar</button>
    </form>
  </main>
</body>
</html>
