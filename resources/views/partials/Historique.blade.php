@include('include.header')
<div class="container">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <div class="container my-4">
                    <div class="row mb-3 align-items-center">
                        <div class="col-md-8">
                            <h3 class="mb-0">Historiques</h3>
                            <small class="text-muted">Liste des actions et affectations</small>
                        </div>
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            <!-- Search -->
                            <div class="input-group">
                                <input id="searchInput" type="search" class="form-control form-control-sm"
                                    placeholder="Rechercher par matériel, employé, motif..." onkeyup="filterTable()">
                                <button class="btn btn-sm btn-primary" type="button"
                                    onclick="clearSearch()">Effacer</button>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow-sm">
                        <div class="card-body p-3">
                            <div class="table-responsive">
                                <table id="histTable" class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width:50px">#</th>
                                            <th>Date d’affectation</th>
                                            <th>Matériel</th>
                                            <th>Employé</th>
                                            <th>Description</th>
                                            <th>Motif</th>
                                            <th>Date de demande</th>
                                            <th class="text-center" style="width:140px">Action</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $nombre = ($historique->currentPage()-1) * $historique->perPage() + 1; @endphp
                                        @foreach ($historique as $historiques)
                                            <tr  data-date="{{ $historiques->Date }}"
                                                data-materiel="{{ e($historiques->materiel->Marque) }}"
                                                data-employe="{{ e($historiques->employer->name) }}"
                                                data-description="{{ e($historiques->demande?->description ?? '—') }}"
                                                data-motif="{{ e($historiques->demande?->motif ?? '—') }}"
                                                data-datedem="{{ $historiques->demande?->Date ?? '—' }}"
                                                data-action="{{ e($historiques->action) }}">
                                                <td class="fw-bold">{{ $nombre }}</td>
                                                <td>{{ $historiques->Date }}</td>
                                                <td>{{ $historiques->materiel->Model }}</td>
                                                <td>{{ $historiques->employer->name }}</td>
                                                <td class="text-truncate" style="max-width:220px;">
                                                    {{ $historiques->demande->description ?? '—' }}</td>
                                                <td>{{ $historiques->demande->motif ?? '—' }}</td>
                                                <td>{{ $historiques->demande->Date ?? '—' }}</td>
                                                <td>{{ $historiques->action }}</td>
                                                <td class="text-center">
                                                    <div class="btn-group" role="group" aria-label="Actions">
                                                        <!-- Imprimer (outline) -->
                                                        <button type="button" class="btn btn-sm btn-primary btn-view me-2"
                                                            title="Imprimer" onclick="imprimerFromRow(this)">
                                                            <x-lucide-eye class="w-4 h-4 text-green-500"
                                                            style="width:10px; height:10px; color:rgb(26,26,26);" />
                                                        </button>

                                                        <!-- Voir / Détails (optionnel) -->


                                                        <!-- Supprimer -->
                                                        <form action="{{ route('supp.historique', $historiques->id) }}"
                                                            method="POST" style="display:inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger"
                                                                onclick="return confirm('Voulez-vous vraiment supprimer ?')"
                                                                title="Supprimer">
                                                                <x-lucide-trash class="w-4 h-4"
                                                                    style="width:10px; height:10px; color:rgb(26,26,26);" />
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                            @php $nombre++; @endphp
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination + summary -->
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <div class="text-muted small">
                                    Affichage {{ $historique->firstItem() ?? 0 }} - {{ $historique->lastItem() ?? 0 }}
                                    sur {{ $historique->total() }} enregistrements
                                </div>
                                <div>
                                    {{ $historique->links('pagination::bootstrap-5') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Zone temporaire pour l'impression (invisible) -->
<div id="printZone" style="display:none;"></div>

<!-- Styles additionnels -->
<style>
    /* Card header / look */
    h3 {
        color: #0d6efd;
    }

    .table thead th {
        vertical-align: middle;
    }

    .text-truncate {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    @media print {
        body {
            margin: 10mm;
        }

        .no-print {
            display: none !important;
        }
    }
</style>

<script>
    /* ---------- Recherche simple ---------- */
    function filterTable() {
        const q = document.getElementById('searchInput').value.toLowerCase().trim();
        const rows = document.querySelectorAll('#histTable tbody tr');
        rows.forEach(row => {
            const text = (row.textContent || row.innerText).toLowerCase();
            row.style.display = text.indexOf(q) > -1 ? '' : 'none';
        });
    }

    function clearSearch() {
        document.getElementById('searchInput').value = '';
        filterTable();
    }

    /* ---------- Impression : lecture depuis data-attributes de la ligne ---------- */
    function imprimerFromRow(btn) {
        const tr = btn.closest('tr');
        if (!tr) return;

        // Récupère les données depuis les data-attributes
        // const id = tr.dataset.id || '';
        const dateAff = tr.dataset.date || '';
        const materiel = tr.dataset.materiel || '';
        const employe = tr.dataset.employe || '';
        const description = tr.dataset.description || '';
        const motif = tr.dataset.motif || '';
        const dateDem = tr.dataset.datedem || '';
        const action = tr.dataset.action || '';

        // URL absolue vers le logo (résolu côté serveur)
        const logoUrl = "{{ asset('assets/img/kaiadmin/icon.png') }}";

        const printContent = `
        <!doctype html>
        <html>
            <head>
                <meta charset="utf-8" />
                <title>Fiche d'historique </title>
                <style>
                    body { font-family: 'Segoe UI', Tahoma, Arial, sans-serif; color:#222; margin:24px; }
                    .header { display:flex; justify-content:space-between; align-items:center; border-bottom:4px solid #0d6efd; padding-bottom:12px; margin-bottom:18px; }
                    .brand { display:flex; align-items:center; gap:12px; }
                    .brand img { width:70px; height:70px; border-radius:8px; object-fit:cover; box-shadow:0 2px 6px rgba(0,0,0,0.08); }
                    .brand h1 { font-size:20px; margin:0; color:#0d6efd; }
                    .meta { text-align:right; font-size:13px; color:#556; }
                    table { width:100%; border-collapse:collapse; margin-top:18px; }
                    th { text-align:left; padding:10px 12px; background:#f8f9fb; color:#0d6efd; width:220px; vertical-align:top; border:1px solid #e9ecef; }
                    td { padding:10px 12px; border:1px solid #e9ecef; vertical-align:top; }
                    .footer { margin-top:28px; text-align:center; color:#6c757d; font-size:13px; border-top:1px solid #e9ecef; padding-top:10px; }
                    @media print {
                        body { margin:10mm; }
                    }
                </style>
            </head>
            <body>
                <div class="header">
                    <div class="brand">
                        <img src="${logoUrl}" alt="Logo">
                        <div>
                            <h1>Fiche d'Historique</h1>
                            <div style="font-size:13px; color:#666;">Système de Gestion des Matériels</div>
                        </div>
                    </div>
                    <div class="meta">
                        
                        <div><strong>Date :</strong> ${new Date().toLocaleDateString()}</div>
                    </div>
                </div>

                <table>
                    <tr><th>Date d’affectation</th><td>${escapeHtml(dateAff)}</td></tr>
                    <tr><th>Nom du matériel</th><td>${escapeHtml(materiel)}</td></tr>
                    <tr><th>Nom de l’employé</th><td>${escapeHtml(employe)}</td></tr>
                    <tr><th>Description</th><td>${escapeHtml(description).replace(/\\n/g, '<br>')}</td></tr>
                    <tr><th>Motif</th><td>${escapeHtml(motif)}</td></tr>
                    <tr><th>Date de demande</th><td>${escapeHtml(dateDem)}</td></tr>
                    <tr><th>Action</th><td>${escapeHtml(action)}</td></tr>
                </table>

                <div class="footer">
                    © {{ date('Y') }} - Système de Gestion des Matériels — Tous droits réservés.
                </div>
            </body>
        </html>
    `;

        // Ouvre la fenêtre et imprime quand la ressource est prête
        const printWindow = window.open('', '_blank');
        printWindow.document.open();
        printWindow.document.write(printContent);
        printWindow.document.close();
        printWindow.focus();

        // Fonction utilitaire : échappe HTML pour éviter l'injection
        function escapeHtml(str) {
            if (!str) return '';
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        // Attends le chargement (logo) puis imprime
        printWindow.onload = function() {
            setTimeout(() => {
                printWindow.print();
            }, 300);
        };
    }
</script>

@include('include.footer')
