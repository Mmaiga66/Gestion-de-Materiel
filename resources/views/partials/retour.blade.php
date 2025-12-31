@include('include.header')

<div class="container">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h4 class="card-title">Retour de matériel</h4>
                <a href="/from_retour" class="btn btn-primary btn-round ms-auto">
                    <i class="fa fa-plus"></i> Ajouter
                </a>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table id="add-row" class="display table table-striped table-hover table-sm compact dataTable"
                        role="grid">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Date</th>
                                <th>Affectation</th>
                                <th>Matériel</th>
                                <th>Utilisateur</th>
                                <th>État</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>

                            @if (session('Status'))
                                <div class="alert alert-success">
                                    {{ session('Status') }}
                                </div>
                            @endif
                            @php $nombre = 1; @endphp
                            @foreach ($retourMat as $retourMats)
                                <tr>
                                    <td>{{ $nombre }}</td>
                                    <td>{{ $retourMats->Date ?? ($retourMats->date?->format('Y-m-d') ?? '—') }}</td>
                                    <td>{{ $retourMats->affectation?->materiel?->Marque ?? '—' }}</td>
                                    <td>
                                        {{ $retourMats->affectation?->materiel?->Model ??
                                            ($retourMats->materiel?->Model ??
                                                ($retourMats->affectation?->materiel?->Marque . ' ' . $retourMats->affectation?->materiel?->Model ?? '—')) }}
                                    </td>
                                    <td>{{ $retourMats->affectation?->user?->name ?? ($retourMats->user?->name ?? ($retourMats->user?->name ?? '—')) }}
                                    </td>
                                    <td>{{ $retourMats->Etats ?? ($retourMats->etats ?? '—') }}</td>

                                    <td>
                                        <!-- Bouton Éditer -->
                                        <a href="{{ route('edit_retour', $retourMats->id) }}"
                                            class="btn btn-sm btn-primary" title="Éditer">
                                            <x-lucide-edit-2 class="w-4 h-4"
                                                style="width:10px; height:10px; color:#1a1a1a;" />
                                        </a>

                                        <!-- Bouton Supprimer -->
                                        <form action="{{ route('Supp_retour', $retourMats->id) }}" method="POST"
                                            style="display:inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Voulez-vous vraiment supprimer ?')">
                                                <x-lucide-trash class="w-4 h-4"
                                                    style="width:10px; height:10px; color:#1a1a1a;" />
                                            </button>
                                        </form>

                                        <!-- ✅ Bouton Imprimer une seule ligne -->
                                        <a class="btn btn-sm btn-secondary" onclick="printRow(this)"
                                            title="Imprimer cette ligne">
                                            {{-- <x-lucide-eye class="w-4 h-4 text-green-500"
                                                            style="width:10px; height:10px; color:rgb(26,26,26);" /> --}}
                                            <i class="fa fa-print"></i>
                                        </a>
                                    </td>
                                </tr>
                                @php $nombre++; @endphp
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function printRow(button) {
        const row = button.closest('tr');
        const cells = row.querySelectorAll('td');

        // Récupération des données (attention à l'index des colonnes)
        const data = {
            numero: (cells[0] ? cells[0].innerText.trim() : ''),
            date: (cells[1] ? cells[1].innerText.trim() : ''),
            affectation: (cells[2] ? cells[2].innerText.trim() : ''),
            materiel: (cells[3] ? cells[3].innerText.trim() : ''),
            utilisateur: (cells[4] ? cells[4].innerText.trim() : ''),
            etat: (cells[5] ? cells[5].innerText.trim() : '')
        };

        // URL du logo résolue côté serveur par Blade (doit être accessible depuis le navigateur)
        const logoUrl = "{{ asset('assets/img/kaiadmin/icon.png') }}";

        // HTML complet de la fiche (logo + contenu + zone signature)
        const html = `
<!doctype html>
<html>
  <head>
    <meta charset="utf-8">
    <title>Fiche - Retour matériel #${escapeHtml(data.numero)}</title>
    <style>
      @page { size: A4; margin: 18mm; }
      body { font-family: Arial, Helvetica, sans-serif; color: #222; margin: 0; padding: 0; }
      .container { max-width: 820px; margin: 18px auto; padding: 18px; }
      .header { display:flex; align-items:center; gap:16px; margin-bottom:18px; }
      .logo { width:84px; height:84px; object-fit:cover; border-radius:6px; border:1px solid #ddd; background:#fff; }
      h1 { font-size:18px; margin:0; color:#0d6efd; }
      .subtitle { font-size:13px; color:#666; margin-top:4px; }
      table { width:100%; border-collapse:collapse; margin-top:12px; }
      th { text-align:left; width:220px; padding:8px; background:#f7f7f7; border:1px solid #e6e6e6; font-weight:700; }
      td { padding:8px; border:1px solid #e6e6e6; vertical-align:top; }
      .box { margin-top:14px; padding:10px; border:1px dashed #e6e6e6; background:#fbfbfb; border-radius:4px; }
      .signatures { display:flex; justify-content:space-between; margin-top:36px; gap:24px; }
      .sign { width:45%; text-align:left; }
      .sign .line { margin-top:40px; border-top:1px solid #000; width:80%; }
      .meta { text-align:right; font-size:12px; color:#555; }
      @media print {
        .container { box-shadow: none; border: none; margin: 0; padding: 0; }
      }
    </style>
  </head>
  <body>
    <div class="container">
      <div class="header" role="banner">
        <img id="print-logo" src="${logoUrl}" alt="Logo" class="logo" />
        <div style="flex:1">
          <h1>Retour de Matériel</h1>
          <div class="subtitle">Fiche d'enregistrement du retour</div>
        </div>
        <div class="meta">
          <div>Impression : <strong>${new Date().toLocaleDateString()}</strong></div>
          <div><small>${new Date().toLocaleTimeString()}</small></div>
        </div>
      </div>

      <table>
        <tbody>
         
          <tr><th>Date</th><td>${escapeHtml(data.date)}</td></tr>
          <tr><th>Affectation</th><td>${escapeHtml(data.affectation)}</td></tr>
          <tr><th>Matériel</th><td>${escapeHtml(data.materiel)}</td></tr>
          <tr><th>Utilisateur</th><td>${escapeHtml(data.utilisateur)}</td></tr>
          <tr><th>État</th><td>${escapeHtml(data.etat)}</td></tr>
        </tbody>
      </table>

     

      <div class="signatures">
        <div class="sign">
          <div>Préparé par :</div>
          <div class="line"></div>
        </div>
        <div class="sign" style="text-align:right;">
          <div>Signature de l'employer :</div>
          <div class="line" style="margin-left:auto;"></div>
        </div>
      </div>
    </div>

    <script>
      // attend le chargement de l'image, puis imprime
      (function() {
        var logo = document.getElementById('print-logo');
        function doPrint() {
          try {
            window.focus();
            window.print();
            // window.close(); // décommente si tu veux fermer automatiquement la fenêtre après impression
          } catch (e) {
            console.error(e);
          }
        }
        // si image déjà chargée (cache), imprime après court délai
        if (logo && logo.complete) {
          setTimeout(doPrint, 250);
        } else if (logo) {
          // sinon attend l'événement load ou timeout de secours
          var fired = false;
          logo.addEventListener('load', function() { if (!fired) { fired = true; setTimeout(doPrint, 200); }});
          logo.addEventListener('error', function() { if (!fired) { fired = true; setTimeout(doPrint, 200); }});
          // timeout au cas où l'image ne répond pas
          setTimeout(function(){ if (!fired) { fired = true; doPrint(); } }, 1200);
        } else {
          // pas de logo, imprime directement
          setTimeout(doPrint, 200);
        }
      })();
    <\/script>
  </body>
</html>
    `;

        // ouvre la fenêtre d'impression et écrit le HTML
        const printWindow = window.open('', '_blank', 'width=900,height=800');
        printWindow.document.open();
        printWindow.document.write(html);
        printWindow.document.close();
    }

    // utilitaire échappement simple
    function escapeHtml(text) {
        return String(text || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }
</script>



@include('include.footer')
