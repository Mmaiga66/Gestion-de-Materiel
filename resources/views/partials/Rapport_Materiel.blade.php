@include('include.header')
<div class="container">
    <div class="col-md-12">
        <div class="card">

            <div class="container mt-4">
                <div class="card shadow-sm">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">📦 Rapport des Matériels</h3>
                    </div>

                    <div class="card-body">

                        <!-- FILTRE -->
                        <form method="GET" class="row g-3 mb-4">

                            <div class="col-md-4">
                                <label class="form-label">Date début :</label>
                                <input type="date" name="debut" class="form-control"
                                    value="{{ request('debut') }}">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Date fin :</label>
                                <input type="date" name="fin" class="form-control" value="{{ request('fin') }}">
                            </div>

                            <div class="col-md-4 d-flex align-items-end">
                                <button class="btn btn-primary w-100">
                                    🔍 Rechercher
                                </button>
                            </div>
                        </form>

                        <!-- TABLEAU -->
                        <div class="table-responsive">
                            <div class="d-flex justify-content-end gap-2 mb-3">
                                <button id="print-materiel" class="btn btn-outline-primary">🖨 Imprimer</button>
                                <button id="pdf-materiel" class="btn btn-outline-danger">📄 PDF</button>
                                <button id="excel-materiel" class="btn btn-outline-success">📊 Excel</button>
                            </div>
                            <hr>
                            <table class="table table-striped table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Modèle</th>
                                        <th>Numéro Série</th>
                                        <th>Catégorie</th>
                                        <th>Marque</th>
                                        <th>Date Création</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @php $n = 1; @endphp
                                    @forelse ($materiels as $m)
                                        <tr>
                                            <td>{{ $n++ }}</td>
                                            <td>{{ $m->Model ?? '-' }}</td>
                                            <td>{{ $m->Num_serie ?? '-' }}</td>
                                            <td>{{ $m->categorie->Nom ?? '-' }}</td>
                                            <td>{{ $m->Marque ?? '-' }}</td>
                                            <td>{{ $m->created_at->format('Y-m-d') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted">
                                                Aucun matériel trouvé pour cette période.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- PAGINATION -->
                        <div class="d-flex justify-content-center mt-3">
                            {{ $materiels->appends(request()->query())->links('pagination::bootstrap-5') }}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

<script>
    /* URL du logo */
    const logoUrl = "{{ asset('images/logo.png') }}";

    /* ==========================================================================================
       1) IMPRIMER LE RAPPORT — Propre, sans coupure
    ========================================================================================== */
    document.getElementById("print-materiel").addEventListener("click", function() {

        const tableHtml = document.querySelector(".table").outerHTML;

        const html = `
    <!doctype html>
    <html>
    <head>
        <meta charset="utf-8">
        <title>Rapport Matériels</title>

        <style>
            @page { size: A4; margin: 15mm; }
            body { font-family: Arial, sans-serif; }

            .paper { max-width: 900px; margin: auto; padding: 10px; }

            table { width: 100%; border-collapse: collapse; margin-top: 15px; }
            th, td { border: 1px solid #444; padding: 8px; font-size: 13px; }
            th { background: #343a40; color: #fff; }

            .header {
                display: flex;
                align-items: center;
                border-bottom: 2px solid #ddd;
                padding-bottom: 10px;
            }

            .logo {
                width: 80px;
                height: 80px;
                object-fit: contain;
                border: 1px solid #ccc;
                border-radius: 8px;
                margin-right: 10px;
            }

            .footer { margin-top: 20px; display: flex; justify-content: space-between; }
        </style>
    </head>

    <body>
        <div class="paper">

            <div class="header">
                <img src="{{ $logoUrl }}" class="logo">
                <div>
                    <h2 style="margin:0;">Gestion Matériels</h2>
                    <small>Rapport — Imprimé le {{ date('d/m/Y') }}</small>
                </div>
            </div>

            ${tableHtml}

            <div class="footer">
                <div>Préparé par : <strong>{{ Auth::user()->name }}</strong></div>
                <div>Signature : ______________________</div>
            </div>

        </div>

        <script>window.onload = () => window.print();<\/script>
    </body>
    </html>`;

        const win = window.open("", "_blank");
        win.document.write(html);
        win.document.close();
    });


    /* ==========================================================================================
       2) EXPORT PDF — Aucun texte coupé
    ========================================================================================== */
    document.getElementById("pdf-materiel").addEventListener("click", function() {

        const clone = document.querySelector(".table").cloneNode(true);

        const wrapper = document.createElement("div");
        wrapper.style.padding = "10px";
        wrapper.innerHTML = `<h2 style="text-align:center;margin-bottom:10px;">Rapport des Matériels</h2>`;
        wrapper.appendChild(clone);

        html2pdf().from(wrapper).set({
            margin: 5,
            filename: "rapport_materiels.pdf",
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
       3) EXPORT EXCEL — Format correct + tout le tableau
    ========================================================================================== */
    document.getElementById("excel-materiel").addEventListener("click", function() {

        const table = document.querySelector(".table");

        const wb = XLSX.utils.book_new();
        const ws = XLSX.utils.table_to_sheet(table);

        XLSX.utils.book_append_sheet(wb, ws, "Matériels");
        XLSX.writeFile(wb, "rapport_materiels.xlsx");
    });
</script>


@include('include.footer')
