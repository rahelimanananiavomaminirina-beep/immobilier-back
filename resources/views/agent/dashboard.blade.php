<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord Agent - ImmoPortal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #6366f1;
            --primary-hover: #4f46e5;
            --secondary: #ec4899;
            --bg-dark: #0b0f19;
            --card-bg: rgba(22, 30, 49, 0.7);
            --card-bg-hover: rgba(22, 30, 49, 0.9);
            --text-light: #f8fafc;
            --text-muted: #94a3b8;
            --border-glass: rgba(255, 255, 255, 0.08);
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Outfit', sans-serif;
        }

        body {
            background: radial-gradient(circle at top left, #17153b, var(--bg-dark));
            color: var(--text-light);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
            position: relative;
        }

        /* Ambient glow background spots */
        body::before {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: rgba(99, 102, 241, 0.12);
            border-radius: 50%;
            top: 5%;
            left: 10%;
            filter: blur(120px);
            z-index: 0;
            pointer-events: none;
        }

        body::after {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: rgba(236, 72, 153, 0.08);
            border-radius: 50%;
            bottom: 10%;
            right: 10%;
            filter: blur(100px);
            z-index: 0;
            pointer-events: none;
        }

        header {
            background: rgba(11, 15, 25, 0.6);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border-glass);
            padding: 1.2rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-logo {
            font-size: 1.6rem;
            font-weight: 700;
            background: linear-gradient(135deg, #a5b4fc, #ec4899);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-decoration: none;
        }

        .header-profile {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .agent-info {
            text-align: right;
        }

        .agent-name {
            font-weight: 600;
            font-size: 0.95rem;
            color: var(--text-light);
        }

        .agent-agency {
            font-size: 0.8rem;
            color: var(--text-muted);
        }

        .btn-logout {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.2);
            padding: 0.5rem 1rem;
            border-radius: 8px;
            color: #fca5a5;
            font-size: 0.85rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-logout:hover {
            background: rgba(239, 68, 68, 0.2);
            box-shadow: 0 0 10px rgba(239, 68, 68, 0.15);
        }

        main {
            flex: 1;
            padding: 2.5rem 2rem;
            max-width: 1400px;
            width: 100%;
            margin: 0 auto;
            z-index: 10;
        }

        .welcome-section {
            margin-bottom: 2.5rem;
        }

        .welcome-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .welcome-desc {
            color: var(--text-muted);
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        .stat-card {
            background: var(--card-bg);
            border: 1px solid var(--border-glass);
            border-radius: 16px;
            padding: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            border-color: rgba(99, 102, 241, 0.3);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }

        .stat-details h3 {
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-muted);
            margin-bottom: 0.5rem;
        }

        .stat-details .value {
            font-size: 1.8rem;
            font-weight: 700;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            background: rgba(99, 102, 241, 0.1);
            color: var(--primary);
        }

        .stat-card:nth-child(2) .stat-icon {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success);
        }

        .stat-card:nth-child(3) .stat-icon {
            background: rgba(236, 72, 153, 0.1);
            color: var(--secondary);
        }

        .stat-card:nth-child(4) .stat-icon {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning);
        }

        /* Success Message */
        .alert-success {
            background: rgba(16, 185, 129, 0.15);
            border: 1px solid rgba(16, 185, 129, 0.3);
            color: #a7f3d0;
            padding: 1rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            font-size: 0.95rem;
        }

        /* Two Column Layout */
        .content-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
        }

        @media (max-width: 1024px) {
            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Cards and Lists */
        .section-card {
            background: var(--card-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid var(--border-glass);
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            margin-bottom: 2rem;
        }

        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
            border-bottom: 1px solid var(--border-glass);
            padding-bottom: 1rem;
        }

        .section-title {
            font-size: 1.25rem;
            font-weight: 600;
        }

        .btn-add {
            background: linear-gradient(135deg, var(--primary), #4f46e5);
            border: none;
            border-radius: 8px;
            padding: 0.5rem 1rem;
            color: white;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-add:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
        }

        /* Properties List */
        .property-item {
            display: flex;
            align-items: center;
            gap: 1.2rem;
            padding: 1rem 0;
            border-bottom: 1px solid var(--border-glass);
            transition: all 0.3s ease;
        }

        .property-item:last-child {
            border-bottom: none;
        }

        .property-img {
            width: 80px;
            height: 80px;
            border-radius: 12px;
            object-fit: cover;
            border: 1px solid var(--border-glass);
            background: rgba(255, 255, 255, 0.05);
        }

        .property-details {
            flex: 1;
        }

        .property-title {
            font-weight: 600;
            font-size: 1rem;
            margin-bottom: 0.2rem;
        }

        .property-meta {
            font-size: 0.8rem;
            color: var(--text-muted);
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .badge {
            display: inline-block;
            padding: 0.2rem 0.6rem;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .badge-vente {
            background: rgba(16, 185, 129, 0.15);
            color: #34d399;
            border: 1px solid rgba(16, 185, 129, 0.3);
        }

        .badge-location {
            background: rgba(236, 72, 153, 0.15);
            color: #f472b6;
            border: 1px solid rgba(236, 72, 153, 0.3);
        }

        .badge-status-active {
            background: rgba(99, 102, 241, 0.15);
            color: #818cf8;
            border: 1px solid rgba(99, 102, 241, 0.3);
        }

        .badge-status-sold, .badge-status-rented {
            background: rgba(148, 163, 184, 0.15);
            color: #cbd5e1;
            border: 1px solid rgba(148, 163, 184, 0.3);
        }

        .property-actions {
            display: flex;
            gap: 0.5rem;
        }

        .btn-action {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border-glass);
            color: var(--text-light);
            border-radius: 8px;
            padding: 0.4rem 0.8rem;
            font-size: 0.8rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-action:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .btn-action-delete {
            background: rgba(239, 68, 68, 0.1);
            color: #fca5a5;
            border-color: rgba(239, 68, 68, 0.2);
        }

        .btn-action-delete:hover {
            background: rgba(239, 68, 68, 0.2);
        }

        /* Visit Requests list */
        .visit-item {
            border: 1px solid var(--border-glass);
            border-radius: 12px;
            padding: 1rem;
            margin-bottom: 1rem;
            background: rgba(15, 23, 42, 0.3);
        }

        .visit-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 0.5rem;
        }

        .visit-client {
            font-weight: 600;
            font-size: 0.9rem;
        }

        .visit-date {
            font-size: 0.8rem;
            color: var(--text-muted);
        }

        .visit-prop-title {
            font-size: 0.85rem;
            color: var(--primary);
            font-weight: 500;
            margin-bottom: 0.5rem;
        }

        .visit-msg {
            font-size: 0.8rem;
            color: var(--text-muted);
            background: rgba(0, 0, 0, 0.2);
            padding: 0.5rem;
            border-radius: 6px;
            margin-bottom: 0.8rem;
            font-style: italic;
        }

        .visit-actions {
            display: flex;
            gap: 0.5rem;
        }

        .btn-visit {
            flex: 1;
            border: none;
            padding: 0.4rem;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
        }

        .btn-visit-accept {
            background: var(--success);
            color: var(--bg-dark);
        }

        .btn-visit-accept:hover {
            opacity: 0.9;
        }

        .btn-visit-decline {
            background: rgba(239, 68, 68, 0.15);
            color: #fca5a5;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        .btn-visit-decline:hover {
            background: rgba(239, 68, 68, 0.25);
        }

        .visit-status-badge {
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.2rem 0.5rem;
            border-radius: 4px;
        }

        .status-pending { background: rgba(245, 158, 11, 0.15); color: #fbbf24; }
        .status-confirmed { background: rgba(16, 185, 129, 0.15); color: #34d399; }
        .status-cancelled { background: rgba(239, 68, 68, 0.15); color: #f87171; }

        /* Form Overlay */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(11, 15, 25, 0.8);
            backdrop-filter: blur(8px);
            z-index: 1000;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal-card {
            background: #151d30;
            border: 1px solid var(--border-glass);
            border-radius: 24px;
            width: 100%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
            padding: 2rem;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.4);
            animation: modalSlideUp 0.3s ease-out;
        }

        @keyframes modalSlideUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            border-bottom: 1px solid var(--border-glass);
            padding-bottom: 0.8rem;
        }

        .btn-close {
            background: none;
            border: none;
            color: var(--text-muted);
            font-size: 1.5rem;
            cursor: pointer;
        }

        .btn-close:hover {
            color: var(--text-light);
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        @media (max-width: 500px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-group-full {
            grid-column: span 2;
        }

        @media (max-width: 500px) {
            .form-group-full {
                grid-column: span 1;
            }
        }

        .form-label {
            display: block;
            font-size: 0.85rem;
            color: var(--text-muted);
            margin-bottom: 0.4rem;
        }

        .form-input, .form-textarea, .form-select {
            width: 100%;
            background: rgba(11, 15, 25, 0.5);
            border: 1px solid var(--border-glass);
            border-radius: 8px;
            padding: 0.6rem 0.8rem;
            color: var(--text-light);
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .form-input:focus, .form-textarea:focus, .form-select:focus {
            outline: none;
            border-color: var(--primary);
        }

        .form-textarea {
            resize: vertical;
            min-height: 80px;
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
            margin-top: 1.5rem;
            border-top: 1px solid var(--border-glass);
            padding-top: 1rem;
        }

        .btn-cancel {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border-glass);
            color: var(--text-light);
            padding: 0.6rem 1.2rem;
            border-radius: 8px;
            cursor: pointer;
        }

        .btn-save {
            background: linear-gradient(135deg, var(--primary), #4f46e5);
            border: none;
            color: white;
            padding: 0.6rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
        }
    </style>
</head>
<body>

    <header>
        <a href="#" class="header-logo">ImmoPortal</a>
        <div class="header-profile">
            <div class="agent-info">
                <p class="agent-name">{{ $user->name }}</p>
                <p class="agent-agency">{{ $user->agent->agency->name ?? 'Indépendant' }}</p>
            </div>
            <form action="{{ route('agent.logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout">Déconnexion</button>
            </form>
        </div>
    </header>

    <main>
        <div class="welcome-section">
            <h2 class="welcome-title">Bienvenue sur votre tableau de bord, {{ explode(' ', $user->name)[0] }}</h2>
            <p class="welcome-desc">Gérez vos annonces immobilières et suivez les demandes de visite de vos clients.</p>
        </div>

        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-details">
                    <h3>Mes Annonces</h3>
                    <div class="value">{{ $stats['total'] }}</div>
                </div>
                <div class="stat-icon">🏠</div>
            </div>
            <div class="stat-card">
                <div class="stat-details">
                    <h3>En Vente</h3>
                    <div class="value">{{ $stats['vente'] }}</div>
                </div>
                <div class="stat-icon">🏷️</div>
            </div>
            <div class="stat-card">
                <div class="stat-details">
                    <h3>En Location</h3>
                    <div class="value">{{ $stats['location'] }}</div>
                </div>
                <div class="stat-icon">🔑</div>
            </div>
            <div class="stat-card">
                <div class="stat-details">
                    <h3>Visites en attente</h3>
                    <div class="value">{{ $stats['appointments_pending'] }}</div>
                </div>
                <div class="stat-icon">⏳</div>
            </div>
        </div>

        <div class="content-grid">
            <!-- Left: Properties management -->
            <div>
                <div class="section-card">
                    <div class="section-header">
                        <h3 class="section-title">Mes Biens Immobiliers</h3>
                        <button class="btn-add" onclick="openAddModal()">Ajouter un bien</button>
                    </div>

                    @if($properties->isEmpty())
                        <p style="color: var(--text-muted); text-align: center; padding: 2rem 0;">Aucun bien immobilier publié pour le moment.</p>
                    @else
                        @foreach($properties as $prop)
                            <div class="property-item">
                                @php
                                    $primaryImg = $prop->images->firstWhere('is_primary', true) ?? $prop->images->first();
                                    $imgPath = $primaryImg ? asset($primaryImg->path) : 'https://placehold.co/600x400';
                                @endphp
                                <img src="{{ $imgPath }}" alt="{{ $prop->title }}" class="property-img">
                                <div class="property-details">
                                    <h4 class="property-title">{{ $prop->title }}</h4>
                                    <div class="property-meta">
                                        <span class="badge badge-{{ $prop->type_transaction }}">{{ $prop->type_transaction }}</span>
                                        <span class="badge badge-status-{{ $prop->status }}">{{ $prop->status === 'active' ? 'actif' : ($prop->status === 'sold' ? 'vendu' : 'loué') }}</span>
                                        <span>{{ ucfirst($prop->type) }}</span>
                                        <span>{{ number_format($prop->price, 0, ',', ' ') }} {{ $prop->type_transaction === 'location' ? '€/mois' : '€' }}</span>
                                        <span>{{ $prop->surface }} m²</span>
                                    </div>
                                </div>
                                <div class="property-actions">
                                    <button class="btn-action" onclick='openEditModal({!! json_encode($prop) !!})'>Modifier</button>
                                    <form action="{{ route('agent.properties.delete', $prop->id) }}" method="POST" onsubmit="return confirm('Confirmer la suppression de cette annonce ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action btn-action-delete">Supprimer</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>

            <!-- Right: Visit requests (appointments) -->
            <div>
                <div class="section-card">
                    <div class="section-header">
                        <h3 class="section-title">Demandes de visite</h3>
                    </div>

                    @if($appointments->isEmpty())
                        <p style="color: var(--text-muted); text-align: center; padding: 2rem 0;">Aucune demande de visite enregistrée.</p>
                    @else
                        @foreach($appointments as $apt)
                            <div class="visit-item">
                                <div class="visit-header">
                                    <div>
                                        <div class="visit-client">{{ $apt->client->name }}</div>
                                        <div class="visit-date">{{ \Carbon\Carbon::parse($apt->appointment_date)->format('d/m/Y à H:i') }}</div>
                                    </div>
                                    <span class="visit-status-badge status-{{ $apt->status }}">
                                        {{ $apt->status === 'pending' ? 'en attente' : ($apt->status === 'confirmed' ? 'confirmé' : ($apt->status === 'cancelled' ? 'annulé' : 'terminé')) }}
                                    </span>
                                </div>
                                <div class="visit-prop-title">Bien : {{ $apt->property->title }}</div>
                                @if($apt->message)
                                    <div class="visit-msg">"{{ $apt->message }}"</div>
                                @endif

                                @if($apt->status === 'pending')
                                    <div class="visit-actions">
                                        <form action="{{ route('agent.appointments.status', $apt->id) }}" method="POST" style="flex: 1;">
                                            @csrf
                                            <input type="hidden" name="status" value="confirmed">
                                            <button type="submit" class="btn-visit btn-visit-accept">Accepter</button>
                                        </form>
                                        <form action="{{ route('agent.appointments.status', $apt->id) }}" method="POST" style="flex: 1;">
                                            @csrf
                                            <input type="hidden" name="status" value="cancelled">
                                            <button type="submit" class="btn-visit btn-visit-decline">Refuser</button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </main>

    <!-- Modal Ajouter un Bien -->
    <div id="addPropertyModal" class="modal-overlay">
        <div class="modal-card">
            <div class="modal-header">
                <h3 class="section-title">Ajouter une annonce</h3>
                <button class="btn-close" onclick="closeAddModal()">&times;</button>
            </div>
            <form action="{{ route('agent.properties.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-grid">
                    <div class="form-group form-group-full">
                        <label class="form-label" for="add-title">Titre de l'annonce</label>
                        <input type="text" name="title" id="add-title" class="form-input" placeholder="ex: Bel appartement F3 Nice centre" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="add-type">Type de bien</label>
                        <select name="type" id="add-type" class="form-select" required>
                            <option value="appartement">Appartement</option>
                            <option value="maison">Maison</option>
                            <option value="terrain">Terrain</option>
                            <option value="bureau">Bureau</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="add-type_transaction">Transaction</label>
                        <select name="type_transaction" id="add-type_transaction" class="form-select" required>
                            <option value="vente">Achat / Vente</option>
                            <option value="location">Location</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="add-price">Prix (€)</label>
                        <input type="number" name="price" id="add-price" class="form-input" placeholder="ex: 350000" min="0" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="add-surface">Surface (m²)</label>
                        <input type="number" name="surface" id="add-surface" class="form-input" placeholder="ex: 75" min="0" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="add-latitude">Latitude</label>
                        <input type="number" step="0.000001" name="latitude" id="add-latitude" class="form-input" placeholder="ex: 43.7034" value="43.7034" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="add-longitude">Longitude</label>
                        <input type="number" step="0.000001" name="longitude" id="add-longitude" class="form-input" placeholder="ex: 7.2663" value="7.2663" required>
                    </div>

                    <div class="form-group form-group-full">
                        <label class="form-label" for="add-address">Adresse</label>
                        <input type="text" name="address" id="add-address" class="form-input" placeholder="ex: 12 Rue d'Italie, 06000 Nice" required>
                    </div>

                    <div class="form-group form-group-full">
                        <label class="form-label" for="add-description">Description</label>
                        <textarea name="description" id="add-description" class="form-textarea" placeholder="Détails du bien, pièces, exposition..."></textarea>
                    </div>

                    <div class="form-group form-group-full">
                        <label class="form-label" for="add-image">Photo Principale (JPEG/PNG)</label>
                        <input type="file" name="image" id="add-image" class="form-input" accept="image/*" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeAddModal()">Annuler</button>
                    <button type="submit" class="btn-save">Publier</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Modifier un Bien -->
    <div id="editPropertyModal" class="modal-overlay">
        <div class="modal-card">
            <div class="modal-header">
                <h3 class="section-title">Modifier l'annonce</h3>
                <button class="btn-close" onclick="closeEditModal()">&times;</button>
            </div>
            <form id="editPropertyForm" action="" method="POST">
                @csrf
                @method('PUT')
                <div class="form-grid">
                    <div class="form-group form-group-full">
                        <label class="form-label" for="edit-title">Titre de l'annonce</label>
                        <input type="text" name="title" id="edit-title" class="form-input" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="edit-type">Type de bien</label>
                        <select name="type" id="edit-type" class="form-select" required>
                            <option value="appartement">Appartement</option>
                            <option value="maison">Maison</option>
                            <option value="terrain">Terrain</option>
                            <option value="bureau">Bureau</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="edit-type_transaction">Transaction</label>
                        <select name="type_transaction" id="edit-type_transaction" class="form-select" required>
                            <option value="vente">Achat / Vente</option>
                            <option value="location">Location</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="edit-price">Prix (€)</label>
                        <input type="number" name="price" id="edit-price" class="form-input" min="0" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="edit-surface">Surface (m²)</label>
                        <input type="number" name="surface" id="edit-surface" class="form-input" min="0" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="edit-latitude">Latitude</label>
                        <input type="number" step="0.000001" name="latitude" id="edit-latitude" class="form-input" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="edit-longitude">Longitude</label>
                        <input type="number" step="0.000001" name="longitude" id="edit-longitude" class="form-input" required>
                    </div>

                    <div class="form-group form-group-full">
                        <label class="form-label" for="edit-address">Adresse</label>
                        <input type="text" name="address" id="edit-address" class="form-input" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="edit-status">Statut</label>
                        <select name="status" id="edit-status" class="form-select" required>
                            <option value="active">Actif</option>
                            <option value="sold">Vendu</option>
                            <option value="rented">Loué</option>
                        </select>
                    </div>

                    <div class="form-group form-group-full">
                        <label class="form-label" for="edit-description">Description</label>
                        <textarea name="description" id="edit-description" class="form-textarea"></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeEditModal()">Annuler</button>
                    <button type="submit" class="btn-save">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Add Modal
        function openAddModal() {
            document.getElementById('addPropertyModal').style.display = 'flex';
        }
        function closeAddModal() {
            document.getElementById('addPropertyModal').style.display = 'none';
        }

        // Edit Modal
        function openEditModal(property) {
            document.getElementById('edit-title').value = property.title;
            document.getElementById('edit-type').value = property.type;
            document.getElementById('edit-type_transaction').value = property.type_transaction;
            document.getElementById('edit-price').value = Math.round(property.price);
            document.getElementById('edit-surface').value = Math.round(property.surface);
            document.getElementById('edit-latitude').value = property.latitude;
            document.getElementById('edit-longitude').value = property.longitude;
            document.getElementById('edit-address').value = property.address;
            document.getElementById('edit-status').value = property.status;
            document.getElementById('edit-description').value = property.description || '';

            // Update form action route dynamically
            const form = document.getElementById('editPropertyForm');
            form.action = `/agent/properties/${property.id}`;

            document.getElementById('editPropertyModal').style.display = 'flex';
        }
        function closeEditModal() {
            document.getElementById('editPropertyModal').style.display = 'none';
        }

        // Close modal when clicking outside card
        window.onclick = function(event) {
            const addModal = document.getElementById('addPropertyModal');
            const editModal = document.getElementById('editPropertyModal');
            if (event.target == addModal) {
                closeAddModal();
            }
            if (event.target == editModal) {
                closeEditModal();
            }
        }
    </script>
</body>
</html>
