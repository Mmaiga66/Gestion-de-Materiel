@include('include.header')

<div class="container">
    <div class="col-md-12">
        <div class="card">

            <div class="container mt-4">
                <div class="card shadow-sm">

                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">🧾 Rapport des Affectations</h3>
                    </div>

                    <div class="card-body">

                        <!-- FILTRE -->
                        <form method="GET" class="row g-3 mb-4">

                            <div class="col-md-6">
                                <label class="form-label">Filtrer par employé :</label>
                                <select name="employer_id" class="form-control">
                                    <option value="">-- Tous les employés --</option>

                                    @foreach ($employers as $emp)
                                        <option value="{{ $emp->id }}"
                                            {{ request('employer_id') == $emp->id ? 'selected' : '' }}>
                                            {{ $emp->Nom }} {{ $emp->Prenom }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 d-flex align-items-end">
                                <button class="btn btn-primary w-100">🔍 Rechercher</button>
                            </div>

                        </form>

                        <!-- BUTTONS -->
                        <div class="d-flex justify-content-end gap-2 mb-3">
                            <button id="print-table" class="btn btn-outline-primary">🖨 Imprimer</button>
                            <button id="pdf-table" class="btn btn-outline-danger">📄 Export PDF</button>
                            <button id="excel-table" class="btn btn-outline-success">📊 Export Excel</button>
                        </div>

                        @php
                            // Date la plus ancienne
                            $dateDebut = $affectations->count() ? $affectations->sortBy('Date')->first()->Date : null;

                            // Date la plus récente
                            $dateFin = $affectations->count() ? $affectations->sortBy('Date')->last()->Date : null;
                        @endphp

                        <!-- TABLEAU -->
                        <div class="table-responsive">
                            <table class="table table-striped table-hover align-middle" id="affectTable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Employé</th>
                                        <th>Matériel</th>
                                        <th>Catégorie</th>
                                        <th>N° Série</th>
                                        <th>Date Affectation</th>

                                    </tr>
                                </thead>

                                <tbody>
                                    @php $n = 1; @endphp
                                    @forelse ($affectations as $a)
                                        <tr>
                                            <td>{{ $n++ }}</td>
                                            <td>{{ $a->user->name }} </td>
                                            <td>{{ $a->materiel->Model ?? '-' }}</td>
                                            <td>{{ $a->materiel->categorie->Nom ?? '-' }}</td>
                                            <td>{{ $a->materiel->Num_serie ?? '-' }}</td>
                                            <td>{{ $a->Date }}</td>


                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted">
                                                Aucune affectation trouvée pour ce filtre.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- PAGINATION -->
                        <div class="d-flex justify-content-center mt-3">
                            {{ $affectations->appends(request()->query())->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
{{-- </div>
</div>
</div> --}}

<!-- LIBRAIRIES -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

<script>
    /* ==========================================================================================
       1) IMPRESSION — PROPRE, PAS DE COUPURE
    ========================================================================================== */
    document.getElementById("print-table").addEventListener("click", function() {

        const tableHtml = document.getElementById("affectTable").outerHTML;

        const html = `
<html>
<head>
<meta charset="utf-8">
<title>Rapport Affectations</title>

<style>
    @page { size: A4; margin: 12mm; }
    body { font-family: Arial; color: #222; }

    table { width:100%; border-collapse: collapse; font-size:13px; }
    th, td { border:1px solid #444; padding:8px; }
    th { background:#343a40; color:white; }

    .logo { width: 84px; height: 84px; object-fit: contain; }
</style>
</head>

<body>

    <img src="{{ $logoUrl }}" class="logo">

    <h2>Rapport des Affectations</h2>
    <p>Période :{{ \Carbon\Carbon::parse($dateDebut)->format('d-m-Y') }} → {{ \Carbon\Carbon::parse($dateFin)->format('d-m-Y') }}</p>
    <p>Imprimé le : {{ date('d/m/Y') }}</p>

    ${tableHtml}

    <script>window.onload = () => window.print();<\/script>
</body>
</html>
`;

        const win = window.open("", "_blank");
        win.document.write(html);
        win.document.close();
    });



    /* ==========================================================================================
       2) EXPORT PDF — SOLIDE ET SANS COUPURE
    ========================================================================================== */
    document.getElementById("pdf-table").addEventListener("click", function() {

        const clone = document.getElementById("affectTable").cloneNode(true);

        const wrapper = document.createElement("div");
        wrapper.style.padding = "10px";
        wrapper.innerHTML = `
        <h2 style="text-align:center;">Rapport des Affectations</h2>
        <p style="text-align:center;">Période :
                     {{ \Carbon\Carbon::parse($dateDebut)->format('d-m-Y') }}
                     →
                     {{ \Carbon\Carbon::parse($dateFin)->format('d-m-Y') }}</p>
    `;
        wrapper.appendChild(clone);

        html2pdf().from(wrapper).set({
            margin: 5,
            filename: "rapport_affectations.pdf",
            html2canvas: {
                scale: 3
            },
            jsPDF: {
                unit: "mm",
                format: "a4"
            }
        }).save();
    });



    /* ==========================================================================================
       3) EXPORT EXCEL — TOUT LE TABLEAU
    ========================================================================================== */
    document.getElementById("excel-table").addEventListener("click", function() {

        const table = document.getElementById("affectTable");

        // Création du fichier Excel
        const wb = XLSX.utils.book_new();

        // Convertir le tableau → feuille Excel
        const ws = XLSX.utils.table_to_sheet(table, {
            origin: "A4"
        });
        //                   ⬑⬑⬑⬑⬑⬑ IMPORTANT : le tableau commence en A4

        // Déterminer dates auto
        const oldest = "{{ $affectations->sortBy('Date')->first()->Date ?? '' }}";
        const newest = "{{ $affectations->sortBy('Date')->last()->Date ?? '' }}";

        // Ajouter l’en-tête AU-DESSUS du tableau
        XLSX.utils.sheet_add_aoa(ws, [
            ["Rapport des Affectations"], // Ligne 1
            ["Période :", "{{ \Carbon\Carbon::parse($dateDebut)->format('d-m-Y') }}", "→",
                "{{ \Carbon\Carbon::parse($dateFin)->format('d-m-Y') }}"
            ], // Ligne 2
            [] // Ligne 3 vide
        ], {
            origin: "A1"
        });

        // Fusion titre (A1:F1)
        if (!ws["!merges"]) ws["!merges"] = [];
        ws["!merges"].push({
            s: {
                r: 0,
                c: 0
            },
            e: {
                r: 0,
                c: 5
            }
        });

        // Ajouter dans le classeur
        XLSX.utils.book_append_sheet(wb, ws, "Affectations");

        // Télécharger
        XLSX.writeFile(wb, "rapport_affectations.xlsx");
    });
</script>

@include('include.footer')
