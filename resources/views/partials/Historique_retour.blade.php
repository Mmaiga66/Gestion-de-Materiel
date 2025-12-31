@include('include.header')
<div class="container">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <div class="container my-4">
                    <div class="row mb-3 align-items-center">
                        <div class="col-md-8">
                            <h3 class="mb-0">Historiques (retour)</h3>
                            <small class="text-muted">Liste des mouvements de retours</small>
                        </div>
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            <div class="input-group">
                                <input id="searchInput" type="search" class="form-control form-control-sm"
                                    placeholder="Rechercher par matériel, employé, motif...">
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
                                            <th>Date</th>
                                            <th>Matériel</th>
                                            <th>Utilisateur</th>
                                            <th>État</th>
                                            <th>Action</th>
                                            <th class="text-center" style="width:140px">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $nombre = ($historique->currentPage()-1) * $historique->perPage() + 1; @endphp
                                        @foreach ($historique as $row)
                                            <tr data-date="{{ $row->Date }}"
                                                data-materiel="{{ e($row->materiel?->Marque ?? ($row->materiel?->Model ?? '-')) }}"
                                                data-employe="{{ e($row->affectation?->user?->name ?? ($row->user?->name ?? '-')) }}"
                                                data-etat="{{ e($row->Etats ?? '-') }}"
                                                data-action="{{ e($row->action) }}">
                                                <td class="fw-bold">{{ $nombre }}</td>
                                                <td>{{ $row->Date }}</td>
                                                <td>{{ $row->materiel?->Marque ?? ($row->materiel?->Model ?? '-') }}
                                                </td>
                                                <td>{{ $row->affectation?->user?->name ?? ($row->user?->name ?? '-') }}
                                                </td>
                                                <td>{{ $row->Etats }}</td>
                                                <td>{{ $row->action }}</td>
                                                <td class="text-center">
                                                    <div class="btn-group" role="group" aria-label="Actions">
                                                        <button type="button"
                                                            class="btn btn-sm btn-primary btn-view me-2"
                                                            title="Imprimer">
                                                            <x-lucide-eye class="w-4 h-4"
                                                                style="width:12px;height:12px;color:#fff" />
                                                        </button>

                                                        <form
                                                            action="{{ route('historiques_retour.destroy', $row->id) ?? route('historiques_retour.destroy', $row->id) }}"
                                                            method="POST" style="display:inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger"
                                                                onclick="return confirm('Voulez-vous vraiment supprimer ?')"
                                                                title="Supprimer">
                                                                <x-lucide-trash class="w-4 h-4"
                                                                    style="width:12px;height:12px;color:#fff" />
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

                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <div class="text-muted small">
                                    Affichage {{ $historique->firstItem() ?? 0 }} - {{ $historique->lastItem() ?? 0 }}
                                    sur {{ $historique->total() }}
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


<script>
document.addEventListener('DOMContentLoaded', function () {
    // utilitaire global
    window.escapeHtml = function (str) {
        if (!str) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    };

    // ---- Recherche (debounce) ----
    var input = document.getElementById('searchInput');
    var timer = null;

    function doFilter() {
        var q = (input ? input.value.toLowerCase().trim() : '');
        var rows = document.querySelectorAll('#histTable tbody tr');
        rows.forEach(function (row) {
            var ddate = (row.dataset.date || '').toLowerCase();
            var dmat = (row.dataset.materiel || '').toLowerCase();
            var dempl = (row.dataset.employe || '').toLowerCase();
            var detat = (row.dataset.etat || '').toLowerCase();
            var daction = (row.dataset.action || '').toLowerCase();
            var all = (row.textContent || row.innerText || '').toLowerCase();
            var match = !q || ddate.indexOf(q) !== -1 || dmat.indexOf(q) !== -1 || dempl.indexOf(q) !== -1 || detat.indexOf(q) !== -1 || daction.indexOf(q) !== -1 || all.indexOf(q) !== -1;
            row.style.display = match ? '' : 'none';
        });
    }

    // expose function globalement pour garder ton onkeyup="filterTable()"
    window.filterTable = function() {
        if (timer) clearTimeout(timer);
        timer = setTimeout(doFilter, 120);
    };

    // expose clearSearch (tu l'appelais inline)
    window.clearSearch = function () {
        if (!input) return;
        input.value = '';
        doFilter();
        input.focus();
    };

    // si tu veux également supporter event listener keyup (au cas où)
    if (input) {
        input.addEventListener('keyup', function () {
            if (timer) clearTimeout(timer);
            timer = setTimeout(doFilter, 120);
        });
    }

    // ---- Impression ----
    // fonction utilitaire qui ouvre une fiche imprimable à partir d'un objet data
    function openPrintWindowFromData(data) {
        var logoUrl = "{{ asset('assets/img/kaiadmin/icon.png') }}";
        var html = '<!doctype html><html><head><meta charset="utf-8"><title>Fiche historique</title>';
        html += '<style>body{font-family:Arial,Helvetica,sans-serif;color:#222;margin:16px}.header{display:flex;align-items:center;gap:12px}.logo{width:64px;height:64px;object-fit:cover}table{width:100%;border-collapse:collapse;margin-top:12px}th{width:200px;text-align:left;padding:8px;background:#f7f7f7;border:1px solid #eee}td{padding:8px;border:1px solid #eee}</style>';
        html += '</head><body>';
        html += '<div class="header"><img src="'+logoUrl+'" class="logo" alt="logo"><div><h3 style="margin:0">Historique - Retour</h3><div style="color:#666;font-size:13px">Fiche</div></div></div>';
        html += '<table><tbody>';
        html += '<tr><th>Date</th><td>' + escapeHtml(data.date) + '</td></tr>';
        html += '<tr><th>Matériel</th><td>' + escapeHtml(data.materiel) + '</td></tr>';
        html += '<tr><th>Utilisateur</th><td>' + escapeHtml(data.employe) + '</td></tr>';
        html += '<tr><th>État</th><td>' + escapeHtml(data.etat) + '</td></tr>';
        html += '<tr><th>Action</th><td>' + escapeHtml(data.action) + '</td></tr>';
        html += '</tbody></table>';
        html += '<script>function doPrint(){window.print();}window.onload=function(){setTimeout(doPrint,200);};<\/script>';
        html += '</body></html>';

        var w = window.open('', '_blank', 'width=900,height=700');
        if (!w) {
            alert('La fenêtre d\'impression a été bloquée par le navigateur. Autorisez les popups pour ce site.');
            return;
        }
        w.document.open();
        w.document.write(html);
        w.document.close();
        w.focus();
    }

    // Expose imprimerFromRow(btn) pour garder ton onclick inline
    window.imprimerFromRow = function(btn) {
        try {
            if (!btn) return;
            // si btn est <a> ou <button>, trouver la ligne
            var tr = btn.closest('tr');
            if (!tr) return;
            var data = {
                date: tr.dataset.date || (tr.cells[1] ? tr.cells[1].innerText.trim() : ''),
                materiel: tr.dataset.materiel || (tr.cells[2] ? tr.cells[2].innerText.trim() : ''),
                employe: tr.dataset.employe || (tr.cells[3] ? tr.cells[3].innerText.trim() : ''),
                etat: tr.dataset.etat || (tr.cells[4] ? tr.cells[4].innerText.trim() : ''),
                action: tr.dataset.action || (tr.cells[5] ? tr.cells[5].innerText.trim() : '')
            };
            openPrintWindowFromData(data);
        } catch (e) {
            console.error('imprimerFromRow error', e);
            alert('Erreur lors de la préparation à l\'impression (voir console).');
        }
    };

    // Delegation: aussi supporter boutons .btn-view si tu utilises la classe (clic sans inline)
    var tbody = document.querySelector('#histTable tbody');
    if (tbody) {
        tbody.addEventListener('click', function (ev) {
            var btn = ev.target.closest('.btn-view, [data-print-row]');
            if (!btn) return;
            ev.preventDefault();
            // appelle la fonction globale (compatibilité)
            window.imprimerFromRow(btn);
        });
    }
});
</script>



@include('include.footer')
