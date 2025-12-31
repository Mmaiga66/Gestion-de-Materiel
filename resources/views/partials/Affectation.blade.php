@include('include.header')
<div class="container">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <h4 class="card-title">Affectations</h4>
                    <a href="/ajout_aff" class="btn btn-primary btn-round ms-auto" data-bs-target="#addRowModal">
                        <i class="fa fa-plus"></i>
                        Ajouter
                    </a>
                </div>
            </div>
            <div class="card-body">
                <!-- Modal -->
                <div class="table-responsive">
                    <div id="add-row_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap4">

                        <div class="row">
                            <div class="col-sm-12">
                                <table id="add-row"
                                    class="display table table-striped table-hover table-sm compact small-table dataTable"
                                    role="grid">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Nom du matériel</th>
                                            <th>Nom de l’employé</th>
                                            <th>Date d’affectation</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                         @if (session('Status'))
                                            <div class="alert alert-success">
                                                {{ session('Status') }}
                                            </div>
                                        @endif
                                        @php
                                            $nombre = 1;
                                        @endphp
                                        @foreach ($affectations as $affectation)
                                            <tr>
                                                <td class="sorting_1">{{ $nombre }}</td>
                                                <td>{{ $affectation->materiel->Model }}</td>
                                                <td>{{ $affectation->user?->name ?? ($affectation->user?->name ?? ($affectation->user?->name ?? '—')) }}
                                                </td>
                                                <td>{{ $affectation->Date }}</td>
                                                <td>
                                                    <a href="#" class="btn btn-sm btn-primary btn-view"
                                                        data-bs-toggle="modal" data-bs-target="#viewAffectModal"
                                                        data-row-index="{{ $nombre }}"
                                                        data-materiel="{{ $affectation->materiel->Marque }}"
                                                        data-employe="{{ $affectation->user->name }}" data-date="{{ $affectation->Date }}"
                                                        data-description="{{ e($affectation->demande?->description ?? '—') }}"
                                                        data-motif="{{ e($affectation->demande?->motif ?? '—') }}"
                                                        data-datedem="{{ $affectation->demande?->Date ?? '—' }}">
                                                        <x-lucide-eye class="w-4 h-4 text-green-500"
                                                            style="width:10px; height:10px; color:rgb(26,26,26);" />
                                                    </a>
                                                    <a href="{{ route('edite_affect', $affectation->id) }}"
                                                        class="btn btn-sm btn-primary" title="Éditer">
                                                        <x-lucide-edit-2 class="w-4 h-4"
                                                            style="width:10px; height:10px;  color:rgb(26, 26, 26);" />
                                                    </a>
                                                    <form action="{{ route('Supp_Aff', $affectation->id) }}"
                                                        method="POST" style="display:inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger"
                                                            onclick="return confirm('Voulez-vous vraiment supprimer ?')">
                                                            <x-lucide-trash class="w-4 h-4"
                                                                style="width:10px; height:10px;  color:rgb(26, 26, 26);" />
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                            @php
                                                $nombre += 1;
                                            @endphp
                                        @endforeach
                                    </tbody>
                                </table>

                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-12 col-md-7">
                                <div class="col-sm-12 col-md-7">
                                    {{ $affectations->links('pagination::bootstrap-5') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Remplace ce bouton dans la colonne Action (à la place de ton <a href=""> ... </a>) -->
<!-- Bouton "œil" dans ta boucle -->
{{-- <button type="button" class="btn btn-sm btn-primary btn-view" <x-lucide-eye class="w-4 h-4 text-green-500"
    style="width:10px; height:10px; color:rgb(26,26,26);" />
</button> --}}

<!-- Modal -->
<div class="modal fade" id="viewAffectModal" tabindex="-1" aria-labelledby="viewAffectModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><strong>Affectation</strong></h5>
                <div class="avatar-sm">
                    <img src="{{ asset('assets/img/kaiadmin/icon.png') }}" alt="icon"
                        class="avatar-img rounded-circle">
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>

            <div class="modal-body">
                <ul id="affect-details" class="list-group">
                    <li class="list-group-item">
                        <div class="d-flex align-items-center">
                            <div class="avatar-sm me-3">
                                <img src="{{ asset('assets/img/kaiadmin/icon.png') }}" alt="icon"
                                    style="width:48px" class="avatar-img rounded-circle">
                            </div>
                            <div>
                                <div><strong>#</strong> : <span id="detail-id"></span></div>
                                <div><strong>Matériel</strong> : <span id="detail-materiel"></span></div>
                                <div><strong>Employé</strong> : <span id="detail-employe"></span></div>
                            </div>
                        </div>
                    </li>

                    <li class="list-group-item"><strong>Date d'affectation</strong> : <span id="detail-date"></span>
                    </li>
                    <li class="list-group-item"><strong>Motif</strong> : <span id="detail-motif"></span></li>
                    <li class="list-group-item"><strong>Description</strong> : <span id="detail-description"></span>
                    </li>
                    <li class="list-group-item"><strong>Date de la demande</strong> : <span id="detail-datedem"></span>
                    </li>
                </ul>
            </div>

            <div class="modal-footer">
                <button type="button" id="btnPrint" class="btn btn-primary">
                    <i class="fa fa-print"></i> Imprimer / Enregistrer PDF
                </button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>

<!-- Script -->
<!-- Script -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const viewButtons = document.querySelectorAll('.btn-view');

        // Remplit les infos dans le modal
        viewButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                const idx = btn.dataset.rowIndex || '';
                const materiel = btn.dataset.materiel || '';
                const employe = btn.dataset.employe || '';
                const date = btn.dataset.date || '';
                const motif = btn.dataset.motif || '—';
                const description = btn.dataset.description || '—';
                const datedem = btn.dataset.datedem || '—';

                document.getElementById('detail-id').textContent = idx;
                document.getElementById('detail-materiel').textContent = materiel;
                document.getElementById('detail-employe').textContent = employe;
                document.getElementById('detail-date').textContent = date;
                document.getElementById('detail-motif').textContent = motif;
                document.getElementById('detail-description').textContent = description;
                document.getElementById('detail-datedem').textContent = datedem;
            });
        });

        // Bouton imprimer / exporter PDF
        document.getElementById('btnPrint').addEventListener('click', function() {
            // URL du logo (Blade la rendra ici)
            const logoUrl = "{{ asset('assets/img/kaiadmin/icon.png') }}";

            // Récupère les valeurs depuis le modal (sécurisé ensuite)
            const id = document.getElementById('detail-id').textContent || '';
            const materiel = document.getElementById('detail-materiel').textContent || '';
            const employe = document.getElementById('detail-employe').textContent || '';
            const date = document.getElementById('detail-date').textContent || '';
            const motif = document.getElementById('detail-motif').textContent || '';
            const description = document.getElementById('detail-description').textContent || '';
            const datedem = document.getElementById('detail-datedem').textContent || '';

            // Fonction d'échappement côté parent (utilisée avant d'insérer dans la chaîne HTML)
            function escapeHtml(text) {
                return String(text)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            // Prépare la description en gardant les retours à la ligne
            const safeDescription = escapeHtml(description).replace(/\n/g, '<br>');

            // Construis le HTML de la page d'impression (tout propre : pas d'éléments dans <head> hormis style/meta)
            const html = `
<!doctype html>
<html>
  <head>
    <meta charset="utf-8">
    <title>Fiche d'Affectation </title>
    <style>
      /* Mise en page pour impression */
      @page { size: A4; margin: 20mm; }
      html, body { height: 100%; margin: 0; padding: 0; }
      body { font-family: "Segoe UI", Roboto, "Helvetica Neue", Arial; color: #222; background: #fff; -webkit-print-color-adjust: exact; }
      .paper {
        max-width: 800px;
        margin: 20px auto;
        padding: 24px;
        border: 1px solid #e0e0e0;
        box-shadow: 0 2px 6px rgba(0,0,0,0.06);
        border-radius: 6px;
      }
      .header {
        display: flex;
        align-items: center;
        gap: 16px;
        border-bottom: 2px solid #f0f0f0;
        padding-bottom: 14px;
        margin-bottom: 18px;
      }
      .logo {
        width: 84px;
        height: 84px;
        border-radius: 50%;
        object-fit: cover;
        border: 1px solid #ddd;
        padding: 4px;
        background: #fff;
      }
      .company {
        font-size: 18px;
        font-weight: 700;
      }
      .subtitle { font-size: 13px; color: #666; margin-top: 4px; }
      h2.title { font-size: 16px; margin: 0; text-transform: uppercase; letter-spacing: 0.6px; }
      .meta { margin-top: 6px; font-size: 12px; color: #444; }

      .content { margin-top: 14px; display: block; }
      .row { display: flex; margin-bottom: 10px; }
      .label { width: 210px; font-weight: 700; color: #333; }
      .value { flex: 1; color: #111; }

      .box {
        margin-top: 14px;
        padding: 12px;
        border: 1px dashed #e6e6e6;
        border-radius: 4px;
        background: #fbfbfb;
      }

      .footer {
        margin-top: 22px;
        display:flex;
        justify-content: space-between;
        font-size: 12px;
        color: #777;
      }

      /* Styles d'impression (optionnel) */
      @media print {
        body { background: white; }
        .paper { box-shadow: none; border: none; margin: 0; width: auto; }
      }
    </style>
  </head>
  <body>
    <div class="paper">
      <div class="header" role="banner">
        <img src="${logoUrl}" alt="Logo" class="logo" />
        <div>
          <div class="company">Gestion Matériels</div>
          <div class="subtitle">Fiche d'affectation</div>
        </div>
        <div style="margin-left:auto; text-align:right;">
          
          <div class="meta">Date impression : <strong>${new Date().toLocaleDateString()}</strong></div>
        </div>
      </div>

      <div class="content" role="main">
        <div class="row"><div class="label">Matériel :</div><div class="value">${escapeHtml(materiel)}</div></div>
        <div class="row"><div class="label">Employé :</div><div class="value">${escapeHtml(employe)}</div></div>
        <div class="row"><div class="label">Date d'affectation :</div><div class="value">${escapeHtml(date)}</div></div>
        <div class="row"><div class="label">Motif :</div><div class="value">${escapeHtml(motif)}</div></div>

        <div class="box">
          <div style="font-weight:700; margin-bottom:6px;">Description :</div>
          <div style="line-height:1.45; font-size:13px; color:#222;">${safeDescription}</div>
        </div>

        <div class="row" style="margin-top:12px;"><div class="label">Date de la demande :</div><div class="value">${escapeHtml(datedem)}</div></div>
      </div>

      <div class="footer">
        <div>Préparé par : <strong>{{ $utilsateur->name }}</strong></div>
        <div>Signature : ____________________</div>
      </div>
    </div>

    <script>
      // lance l'impression une fois la page chargée
      window.onload = function() {
        window.print();
        // window.close(); // décommente si tu veux fermer automatiquement la fenêtre après impression
      };
    <\/script>
  </body>
</html>
        `;

            // Ouvre la fenêtre d'impression et écrit le HTML
            const printWindow = window.open('', '_blank', 'width=900,height=800');
            printWindow.document.open();
            printWindow.document.write(html);
            printWindow.document.close();
        });

        // utilitaire local (pour le code qui pourrait l'utiliser ailleurs)
        function escapeHtml(text) {
            return String(text)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }
    });
</script>




@include('include.footer')
