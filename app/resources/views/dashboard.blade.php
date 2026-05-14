<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GastonTech · Content Dashboard</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:        #f2f2f7;
            --card:      #ffffff;
            --border:    #e5e5ea;
            --text:      #1c1c1e;
            --muted:     #8e8e93;
            --blue:      #0071e3;
            --blue-soft: #e8f3ff;
            --green:     #30d158;
            --green-soft:#e9faf0;
            --orange:    #ff9f0a;
            --red:       #ff453a;
            --purple:    #bf5af2;
            --purple-soft:#f5eeff;
            --radius:    14px;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Text', 'Segoe UI', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        /* ── Topbar ─────────────────────────────────────── */
        .topbar {
            background: rgba(255,255,255,0.85);
            backdrop-filter: saturate(180%) blur(20px);
            border-bottom: 1px solid var(--border);
            padding: 0 28px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .topbar-brand {
            font-size: 17px;
            font-weight: 600;
            letter-spacing: -.3px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .topbar-brand span { color: var(--blue); }
        .topbar-actions { display: flex; gap: 8px; }

        /* ── Buttons ────────────────────────────────────── */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 15px;
            border-radius: 980px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            border: none;
            text-decoration: none;
            transition: opacity .15s, transform .1s;
            white-space: nowrap;
        }
        .btn:active { transform: scale(.97); }
        .btn-primary   { background: var(--blue); color: #fff; }
        .btn-secondary { background: var(--card); color: var(--text); border: 1px solid var(--border); }
        .btn-green     { background: var(--green); color: #fff; }
        .btn-red       { background: var(--red); color: #fff; }
        .btn-ghost     { background: transparent; color: var(--muted); border: 1px solid var(--border); }
        .btn:hover     { opacity: .88; }
        .btn-sm        { padding: 5px 11px; font-size: 12px; }

        /* ── Layout ─────────────────────────────────────── */
        .page { max-width: 1200px; margin: 0 auto; padding: 28px 20px 60px; }

        /* ── Stats row ──────────────────────────────────── */
        .stats { display: flex; gap: 12px; margin-bottom: 24px; flex-wrap: wrap; }
        .stat-chip {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 14px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            flex: 1;
            min-width: 140px;
        }
        .stat-num { font-size: 28px; font-weight: 700; line-height: 1; }
        .stat-label { font-size: 12px; color: var(--muted); margin-top: 3px; }
        .stat-icon { font-size: 22px; }

        /* ── Alert ──────────────────────────────────────── */
        .alert {
            background: var(--green-soft);
            border: 1px solid #b8f0ce;
            color: #1a7a3a;
            padding: 12px 18px;
            border-radius: var(--radius);
            margin-bottom: 20px;
            font-size: 14px;
        }

        /* ── Tabs ───────────────────────────────────────── */
        .tabs-bar {
            display: flex;
            gap: 4px;
            margin-bottom: 20px;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 4px;
            width: fit-content;
        }
        .tab-link {
            padding: 7px 16px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 500;
            color: var(--muted);
            text-decoration: none;
            transition: background .15s, color .15s;
            white-space: nowrap;
        }
        .tab-link:hover { color: var(--text); background: var(--bg); }
        .tab-link.active { background: var(--blue); color: #fff; }

        /* ── Draft cards ────────────────────────────────── */
        .draft-list { display: flex; flex-direction: column; gap: 16px; }

        .draft-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            overflow: hidden;
            transition: box-shadow .2s;
        }
        .draft-card:hover { box-shadow: 0 4px 20px rgba(0,0,0,.07); }

        .draft-card-inner {
            display: grid;
            grid-template-columns: 100px 1fr;
            gap: 0;
        }

        .draft-thumb {
            background: #111;
            position: relative;
            overflow: hidden;
            aspect-ratio: 9/16;
            width: 100px;
            flex-shrink: 0;
        }
        .draft-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .draft-thumb-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #555;
            font-size: 28px;
            background: #1a1a2e;
        }
        .draft-format-badge {
            position: absolute;
            bottom: 6px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(0,0,0,.6);
            color: #fff;
            font-size: 9px;
            font-weight: 600;
            padding: 2px 7px;
            border-radius: 4px;
            white-space: nowrap;
        }

        .draft-body {
            padding: 16px 20px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            min-width: 0;
        }

        .draft-meta {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }
        .draft-time { margin-left: auto; font-size: 11px; color: var(--muted); }

        .badge {
            display: inline-block;
            padding: 3px 9px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
        }
        .badge-laico    { background: var(--blue-soft); color: var(--blue); }
        .badge-gamer    { background: var(--purple-soft); color: var(--purple); }
        .badge-ready    { background: var(--green-soft); color: #1a7a3a; }
        .badge-approved { background: #fff8e1; color: #b45309; }
        .badge-failed   { background: #fff0f0; color: var(--red); }
        .badge-published{ background: #f2f2f7; color: var(--muted); }
        .badge-generating{ background: #f2f2f7; color: var(--muted); }

        .draft-title {
            font-size: 15px;
            font-weight: 600;
            color: var(--text);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .draft-hook {
            font-size: 13px;
            color: var(--muted);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Edit form (expandable) */
        .edit-toggle { cursor: pointer; }
        .edit-section { display: none; border-top: 1px solid var(--border); padding: 16px 20px; }
        .edit-section.open { display: block; }
        .field-group { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 12px; }
        @media(max-width: 680px) { .field-group { grid-template-columns: 1fr; } }
        .field label { display: block; font-size: 11px; font-weight: 600; color: var(--muted); margin-bottom: 5px; text-transform: uppercase; letter-spacing: .4px; }
        .field textarea {
            width: 100%;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 10px 12px;
            font-family: inherit;
            font-size: 13px;
            resize: vertical;
            background: var(--bg);
            color: var(--text);
        }
        .field textarea:focus { outline: none; border-color: var(--blue); background: #fff; }

        .draft-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            padding: 0 20px 16px;
        }

        /* ── Empty state ────────────────────────────────── */
        .empty {
            text-align: center;
            padding: 64px 0;
            color: var(--muted);
        }
        .empty-icon { font-size: 48px; margin-bottom: 12px; }
        .empty h3 { font-size: 18px; font-weight: 600; color: var(--text); margin-bottom: 6px; }

        /* ── Generate form ──────────────────────────────── */
        .generate-bar {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 16px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }
        .generate-bar select {
            padding: 7px 12px;
            border-radius: 8px;
            border: 1px solid var(--border);
            background: var(--bg);
            font-size: 13px;
            color: var(--text);
            cursor: pointer;
        }
        .generate-bar label { font-size: 13px; color: var(--muted); font-weight: 500; }

        /* ── Topics tab ─────────────────────────────────── */
        .topics-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(360px, 1fr)); gap: 16px; }

        .category-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            overflow: hidden;
        }
        .category-header {
            padding: 12px 16px;
            background: var(--bg);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .category-header h3 { font-size: 13px; font-weight: 700; letter-spacing: .2px; }
        .category-count { font-size: 11px; background: var(--border); padding: 2px 8px; border-radius: 980px; color: var(--muted); font-weight: 600; }

        .topic-item {
            padding: 10px 16px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
        }
        .topic-item:last-child { border-bottom: none; }
        .topic-item-title { flex: 1; line-height: 1.4; }
        .topic-status-dot {
            width: 7px; height: 7px;
            border-radius: 50%;
            flex-shrink: 0;
        }
        .dot-pending { background: var(--green); }
        .dot-used    { background: var(--border); }

        .add-topic-form {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 20px;
            margin-top: 20px;
        }
        .add-topic-form h3 { font-size: 15px; font-weight: 600; margin-bottom: 14px; }
        .add-topic-grid { display: grid; grid-template-columns: 1fr 140px 200px auto; gap: 10px; align-items: end; }
        @media(max-width: 780px) { .add-topic-grid { grid-template-columns: 1fr 1fr; } }
        .add-topic-form input, .add-topic-form select {
            width: 100%;
            padding: 8px 12px;
            border-radius: 8px;
            border: 1px solid var(--border);
            background: var(--bg);
            font-size: 13px;
            color: var(--text);
        }
        .add-topic-form input:focus, .add-topic-form select:focus { outline: none; border-color: var(--blue); background: #fff; }
        .input-label { font-size: 11px; font-weight: 600; color: var(--muted); margin-bottom: 5px; display: block; text-transform: uppercase; letter-spacing: .4px; }
    </style>
</head>
<body>

<div class="topbar">
    <div class="topbar-brand">
        <span>GastonTech</span> Content Dashboard
    </div>
    <div class="topbar-actions">
        <a href="{{ route('dashboard', ['tab' => 'topics']) }}" class="btn btn-secondary btn-sm">+ Tema</a>
    </div>
</div>

<div class="page">

    @if(session('success'))
        <div class="alert">✓ {{ session('success') }}</div>
    @endif

    {{-- Stats --}}
    <div class="stats">
        <div class="stat-chip">
            <div class="stat-icon">📥</div>
            <div>
                <div class="stat-num" style="color: var(--blue)">{{ $stats['pending'] }}</div>
                <div class="stat-label">Listos para revisar</div>
            </div>
        </div>
        <div class="stat-chip">
            <div class="stat-icon">✅</div>
            <div>
                <div class="stat-num" style="color: var(--orange)">{{ $stats['approved'] }}</div>
                <div class="stat-label">Aprobados</div>
            </div>
        </div>
        <div class="stat-chip">
            <div class="stat-icon">🚀</div>
            <div>
                <div class="stat-num" style="color: var(--green)">{{ $stats['published'] }}</div>
                <div class="stat-label">Publicados</div>
            </div>
        </div>
        <div class="stat-chip">
            <div class="stat-icon">🗂️</div>
            <div>
                <div class="stat-num">{{ $stats['topics'] }}</div>
                <div class="stat-label">Temas en backlog</div>
            </div>
        </div>
    </div>

    {{-- Generate bar --}}
    <form action="{{ route('generate') }}" method="POST" class="generate-bar">
        @csrf
        <label>Generar ahora:</label>
        <select name="audience">
            <option value="">Audiencia automática</option>
            <option value="laico">Laico</option>
            <option value="gamer">Gamer</option>
        </select>
        <select name="format">
            <option value="story">Historia (9:16)</option>
            <option value="feed">Feed (1:1)</option>
        </select>
        <button type="submit" class="btn btn-primary">⚡ Generar contenido</button>
    </form>

    {{-- Tabs --}}
    <div class="tabs-bar">
        <a href="{{ route('dashboard', ['tab' => 'pending']) }}"
           class="tab-link {{ $tab === 'pending' ? 'active' : '' }}">
            Pendientes @if($stats['pending'] > 0)<span style="opacity:.7">({{ $stats['pending'] }})</span>@endif
        </a>
        <a href="{{ route('dashboard', ['tab' => 'approved']) }}"
           class="tab-link {{ $tab === 'approved' ? 'active' : '' }}">
            Aprobados @if($stats['approved'] > 0)<span style="opacity:.7">({{ $stats['approved'] }})</span>@endif
        </a>
        <a href="{{ route('dashboard', ['tab' => 'published']) }}"
           class="tab-link {{ $tab === 'published' ? 'active' : '' }}">
            Publicados
        </a>
        <a href="{{ route('dashboard', ['tab' => 'topics']) }}"
           class="tab-link {{ $tab === 'topics' ? 'active' : '' }}">
            Temas ({{ $stats['topics'] }})
        </a>
    </div>

    {{-- TOPICS TAB --}}
    @if($tab === 'topics')
        <div class="topics-grid">
            @forelse($topicsByCategory as $category => $topics)
                <div class="category-card">
                    <div class="category-header">
                        <h3>{{ $category ?: 'Sin categoría' }}</h3>
                        <span class="category-count">{{ $topics->count() }}</span>
                    </div>
                    @foreach($topics as $topic)
                        <div class="topic-item">
                            <div class="topic-status-dot {{ $topic->status === 'pending' ? 'dot-pending' : 'dot-used' }}"></div>
                            <span class="topic-item-title">{{ $topic->title }}</span>
                            <span class="badge {{ strtolower($topic->audience_level) === 'gamer' ? 'badge-gamer' : 'badge-laico' }}" style="flex-shrink:0">
                                {{ $topic->audience_level }}
                            </span>
                            <form action="{{ route('topics.generate', $topic) }}" method="POST" style="flex-shrink:0" onsubmit="this.querySelector('button').disabled=true;this.querySelector('button').textContent='...'">
                                @csrf
                                <button type="submit" class="btn btn-primary btn-sm" title="Generar historia 9:16 y enviar a Telegram" style="padding:4px 10px;font-size:11px;">⚡</button>
                            </form>
                            <form action="{{ route('topics.delete', $topic) }}" method="POST" style="flex-shrink:0" onsubmit="return confirm('¿Borrar este tema?')">
                                @csrf
                                <button type="submit" style="background:none;border:none;cursor:pointer;color:var(--muted);font-size:16px;line-height:1;padding:0 2px;">×</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @empty
                <div class="empty" style="grid-column:1/-1">
                    <div class="empty-icon">🗂️</div>
                    <h3>No hay temas cargados</h3>
                </div>
            @endforelse
        </div>

        <div class="add-topic-form">
            <h3>Agregar nuevo tema</h3>
            <form action="{{ route('topics.store') }}" method="POST">
                @csrf
                <div class="add-topic-grid">
                    <div>
                        <label class="input-label">Título del tema</label>
                        <input type="text" name="title" placeholder="Ej: SSD vs HDD para oficina" required>
                    </div>
                    <div>
                        <label class="input-label">Audiencia</label>
                        <select name="audience_level">
                            <option value="Laico">Laico</option>
                            <option value="Gamer">Gamer</option>
                        </select>
                    </div>
                    <div>
                        <label class="input-label">Categoría</label>
                        <input type="text" name="category" list="cats" placeholder="PC Básico, Gaming...">
                        <datalist id="cats">
                            @foreach($topicsByCategory->keys() as $cat)
                                <option value="{{ $cat }}">
                            @endforeach
                        </datalist>
                    </div>
                    <div>
                        <label class="input-label">&nbsp;</label>
                        <button type="submit" class="btn btn-primary">Agregar</button>
                    </div>
                </div>
            </form>
        </div>

    {{-- DRAFTS TABS --}}
    @else
        <div class="draft-list">
            @forelse($drafts as $draft)
                @php $asset = $draft->assets->first(); $brief = $draft->brief_json ?? []; @endphp
                <div class="draft-card">
                    <div class="draft-card-inner">

                        {{-- Thumbnail --}}
                        <div class="draft-thumb">
                            @if($asset)
                                <img src="{{ filter_var($asset->file_path, FILTER_VALIDATE_URL) ? $asset->file_path : asset('storage/' . $asset->file_path) }}" alt="Preview" loading="lazy">
                            @else
                                <div class="draft-thumb-placeholder">🖼</div>
                            @endif
                            <div class="draft-format-badge">{{ $draft->format === 'story' ? '9:16 Historia' : '1:1 Feed' }}</div>
                        </div>

                        {{-- Body --}}
                        <div class="draft-body">
                            <div class="draft-meta">
                                <span class="badge badge-{{ strtolower($draft->topic?->audience_level ?? 'laico') }}">
                                    {{ $draft->topic?->audience_level ?? '—' }}
                                </span>
                                <span class="badge badge-{{ $draft->status }}">{{ $draft->status }}</span>
                                <span class="badge" style="background:#f2f2f7;color:#555">
                                    {{ $draft->topic?->category ?? 'Sin categoría' }}
                                </span>
                                <span class="draft-time">{{ $draft->created_at->diffForHumans() }}</span>
                            </div>

                            <div class="draft-title">{{ $draft->topic?->title ?? '—' }}</div>

                            @if(!empty($brief['hook']))
                                <div class="draft-hook">💬 {{ $brief['hook'] }}</div>
                            @endif

                            @if($draft->caption)
                                <div style="font-size:12px;color:var(--muted);line-height:1.5;overflow:hidden;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;">
                                    {{ $draft->caption }}
                                </div>
                            @endif

                            @if($draft->hashtags)
                                <div style="font-size:11px;color:var(--blue);line-height:1.4;">{{ $draft->hashtags }}</div>
                            @endif

                            <button class="btn btn-ghost btn-sm edit-toggle" onclick="toggleEdit({{ $draft->id }})">
                                ✏️ Editar caption
                            </button>
                        </div>
                    </div>

                    {{-- Edit form --}}
                    <div class="edit-section" id="edit-{{ $draft->id }}">
                        <form action="{{ route('drafts.update', $draft) }}" method="POST">
                            @csrf @method('PATCH')
                            <div class="field-group">
                                <div class="field">
                                    <label>Caption completo</label>
                                    <textarea name="caption" rows="5">{{ $draft->caption }}</textarea>
                                </div>
                                <div class="field">
                                    <label>Hashtags</label>
                                    <textarea name="hashtags" rows="3">{{ $draft->hashtags }}</textarea>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-secondary btn-sm">Guardar cambios</button>
                        </form>
                    </div>

                    {{-- Action buttons --}}
                    <div class="draft-actions">
                        @if(in_array($draft->status, ['ready', 'failed']))
                            <form action="{{ route('drafts.approve', $draft) }}" method="POST" style="display:inline">
                                @csrf
                                <button type="submit" class="btn btn-primary btn-sm">✓ Aprobar</button>
                            </form>
                        @endif

                        @if($draft->status === 'approved')
                            <form action="{{ route('drafts.send_telegram', $draft) }}" method="POST" style="display:inline">
                                @csrf
                                <button type="submit" class="btn btn-secondary btn-sm" style="border-color:#0088cc;color:#0088cc">
                                    ✈️ Telegram
                                </button>
                            </form>
                            <form action="{{ route('drafts.publish', $draft) }}" method="POST" style="display:inline">
                                @csrf
                                <button type="submit" class="btn btn-green btn-sm">🚀 Publicado</button>
                            </form>
                        @endif

                        @if($draft->status === 'published')
                            <form action="{{ route('drafts.send_telegram', $draft) }}" method="POST" style="display:inline">
                                @csrf
                                <button type="submit" class="btn btn-secondary btn-sm" style="border-color:#0088cc;color:#0088cc">
                                    ✈️ Reenviar Telegram
                                </button>
                            </form>
                        @endif

                        @if($asset)
                            <a href="{{ filter_var($asset->file_path, FILTER_VALIDATE_URL) ? $asset->file_path : asset('storage/' . $asset->file_path) }}"
                               download class="btn btn-ghost btn-sm">⬇ Descargar imagen</a>
                        @endif

                        <form action="{{ route('drafts.delete', $draft) }}" method="POST" style="display:inline;margin-left:auto" onsubmit="return confirm('¿Eliminar este borrador?')">
                            @csrf
                            <button type="submit" class="btn btn-ghost btn-sm" style="color:var(--red);border-color:var(--red)">Eliminar</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="empty">
                    <div class="empty-icon">
                        {{ $tab === 'published' ? '🚀' : ($tab === 'approved' ? '✅' : '📥') }}
                    </div>
                    <h3>
                        @if($tab === 'published') No hay posts publicados aún
                        @elseif($tab === 'approved') No hay posts aprobados
                        @else No hay borradores pendientes @endif
                    </h3>
                    <p style="margin-top:8px;font-size:14px">
                        @if($tab !== 'published') Usá el botón "Generar contenido" para crear uno nuevo. @endif
                    </p>
                </div>
            @endforelse
        </div>
    @endif

</div>

<script>
function toggleEdit(id) {
    const el = document.getElementById('edit-' + id);
    el.classList.toggle('open');
}
</script>
</body>
</html>
