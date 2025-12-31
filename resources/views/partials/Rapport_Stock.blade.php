@include('include.header')

<style>
    /* --------- STYLE DES CARTES --------- */
    .report-card {
        border-radius: 15px;
        padding: 25px;
        color: #fff;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        transition: transform 0.2s ease;
    }

    .report-card:hover {
        transform: translateY(-5px);
    }

    .report-icon {
        font-size: 40px;
        opacity: .7;
    }

    /* --------- STYLE FILTRE --------- */
    .filter-box {
        border-radius: 12px;
        padding: 20px;
        background: #f8f9fa;
        border: 1px solid #ddd;
    }

    /* --------- TABLE --------- */
    .table thead tr {
        background-color: #343a40;
        color: #fff;
    }
</style>

<div class="container">
    <div class="col-md-12">
        <div class="card">

            <div class="container mt-4">
                <div class="card shadow-sm">

                    <div class="card-header">
                        <h3 class="mb-4"><strong>📊 Rapport Stock</strong></h3>
                    </div>

                    <!-- WIDGETS -->
                    <div class="row g-4">

                        <div class="col-md-3">
                            <div class="report-card bg-primary text-white">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h5>Total Stock</h5>
                                        <h2 class="fw-bold">{{ $totalStock }}</h2>
                                    </div>
                                    <i class="report-icon fas fa-boxes"></i>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="report-card bg-success text-white">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h5>Total Entrées</h5>
                                        <h2 class="fw-bold">{{ $totalEntrees }}</h2>
                                    </div>
                                    <i class="report-icon fas fa-arrow-down"></i>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="report-card bg-danger text-white">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h5>Total Sorties</h5>
                                        <h2 class="fw-bold">{{ $totalSorties }}</h2>
                                    </div>
                                    <i class="report-icon fas fa-arrow-up"></i>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="report-card bg-warning text-white">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h5>Ajustements</h5>
                                        <h2 class="fw-bold">{{ $totalAjustements }}</h2>
                                    </div>
                                    <i class="report-icon fas fa-sync-alt"></i>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- FILTRE -->
                    <div class="filter-box mt-4">
                        <form method="GET" class="row g-3">
                            <div class="col-md-4">
                                <label class="fw-bold">Date début :</label>
                                <input type="date" name="debut" class="form-control"
                                    value="{{ request('debut') }}">
                            </div>

                            <div class="col-md-4">
                                <label class="fw-bold">Date fin :</label>
                                <input type="date" name="fin" class="form-control" value="{{ request('fin') }}">
                            </div>

                            <div class="col-md-4">
                                <label class="fw-bold">&nbsp;</label>
                                <button class="btn btn-primary w-100 shadow-sm">
                                    <i class="fas fa-search"></i> Rechercher
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- TABLE -->
                    <div class="table-responsive mt-4">

                        <!-- BUTTONS -->
                        <div class="d-flex justify-content-end gap-2 mt-3">
                            <button id="print-table" class="btn btn-outline-primary">🖨 Imprimer Tableau</button>
                            <button id="pdf-table" class="btn btn-outline-danger">📄 Export PDF</button>
                            <button id="excel-table" class="btn btn-outline-success">📊 Export Excel</button>
                        </div>
                        @php
                            // Si utilisateur a filtré : on prend les valeurs
                            // Sinon : on prend automatiquement les dates min et max du dataset affiché
                            $dateDebut =
                                request('debut') ?:
                                ($mouvements->count()
                                    ? $mouvements->sortBy('Date')->first()->Date
                                    : null);
                            $dateFin =
                                request('fin') ?:
                                ($mouvements->count()
                                    ? $mouvements->sortBy('Date')->last()->Date
                                    : null);
                        @endphp



                        <table class="table table-striped table-hover align-middle" id="rapportTable">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th>Matériel</th>
                                    <th>Quantité</th>
                                    <th>Motif</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($mouvements as $m)
                                    <tr>
                                        <td>{{ \Carbon\Carbon::parse($m->Date)->format('d-m-Y') }}</td>

                                        <td>{{ ucfirst($m->type) }}</td>
                                        <td>{{ $m->materiel->Model ?? '-' }}</td>
                                        <td>{{ $m->quantite }}</td>
                                        <td>{{ $m->motif }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        {{ $mouvements->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- LIBRAIRIES -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

<script>
    /* ==========================================================================================
           1)   IMPRESSION TABLEAU — AUCUNE COUPURE, STYLE PROPRE
        ========================================================================================== */


    document.getElementById("print-table").addEventListener("click", function() {
        const tableHtml = document.getElementById("rapportTable").outerHTML;

        const html = `
        <!doctype html>
        <html>
        <head>
            <meta charset="utf-8">
            <title>Rapport Stock</title>

            <style>
                @page { size: A4; margin: 10mm; }
                body { font-family: "Segoe UI", Arial; color:#222; }

                .paper {
                    max-width: 900px;
                    margin: auto;
                    padding: 15px;
                }

                table {
                    width: 100%;
                    border-collapse: collapse;
                    font-size: 13px;
                }
                th, td {
                    border: 1px solid #444;
                    padding: 8px;
                }
                th {
                    background: #343a40;
                    color: white;
                }

                .header {
                    display: flex;
                    align-items: center;
                    border-bottom: 2px solid #ddd;
                    margin-bottom: 10px;
                    padding-bottom: 10px;
                }
                .logo { width: 70px; height: 70px; border-radius: 50%; margin-right: 10px; }
                .logo { width: 84px; height: 84px; object-fit: contain; /* éviter les déformations */}

                .footer { margin-top: 20px; display: flex; justify-content: space-between; }
            </style>
        </head>

        <body>
            <div class="paper">

                <div class="header" >
                    
      
                    <img src="{{ $logoUrl }}" class="logo">
                    
                    <div>
                        <h2 style="margin:0;">Gestion Matériels</h2>
                            <small>Rapport du stock — Imprimé le {{ date('d/m/Y') }}</small> , 
                           <small>
                            Période :{{ \Carbon\Carbon::parse($dateDebut)->format('d-m-Y') }} → {{ \Carbon\Carbon::parse($dateFin)->format('d-m-Y') }}
                            </small>

                    </div>
                </div>

                ${tableHtml}

                <div class="footer">
                    <div>Préparé par : <strong>{{ $utilsateur->name }}</strong></div>
                    <div>Signature : _______________________</div>
                </div>

            </div>

            <script>window.onload = ()=> window.print();<\/script>
        </body>
        </html>
    `;

        const win = window.open("", "_blank");
        win.document.write(html);
        win.document.close();
    });


    /* ==========================================================================================
   3)   EXPORT PDF — TABLEAU COMPLET, FORMAT A4, HEADER + FOOTER
========================================================================================== */

    document.getElementById("pdf-table").addEventListener("click", function() {

        const clone = document.getElementById("rapportTable").cloneNode(true);

        const wrapper = document.createElement("div");
        wrapper.style.padding = "10px";
        wrapper.innerHTML = `

        <style>
             
             .logo {
                 width: 80px;
                 height: 80px;
                 object-fit: contain;
                 margin-right: 15px;
            }
             
        </style>
         <div class="header">
             <img src="{{ $logoUrl }}" class="logo">
             <div>
                 <h2 style="margin:0;">Gestion Matériels</h2>
                 <small>
                     Rapport Stock <br>
                     Période :
                     {{ \Carbon\Carbon::parse($dateDebut)->format('d-m-Y') }}
                     →
                     {{ \Carbon\Carbon::parse($dateFin)->format('d-m-Y') }}
                 </small>
             </div>
         </div>

         <div class="footer">
           <div>Préparé par : <strong>{{ $utilsateur->name }}</strong></div>
             <div>Date : {{ date('d/m/Y') }}</div>
         </div>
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

    // document.getElementById("pdf-table").addEventListener("click", function() {

    //     const element = document.createElement("div");

    //     element.innerHTML = `
    //     <style>
    //         body { font-family: Arial, sans-serif; color:#222; }
    //         table {
    //             width: 100%;
    //             border-collapse: collapse;
    //             font-size: 11px;
    //         }
    //         th, td {
    //             border: 1px solid #444;
    //             padding: 6px;
    //             text-align: left;
    //         }
    //         th {
    //             background-color: #343a40;
    //             color: #fff;
    //         }
    //         .header {
    //             display: flex;
    //             align-items: center;
    //             margin-bottom: 15px;
    //             border-bottom: 2px solid #ddd;
    //             padding-bottom: 10px;
    //         }
    //         .logo {
    //             width: 80px;
    //             height: 80px;
    //             object-fit: contain;
    //             margin-right: 15px;
    //         }
    //         .footer {
    //             margin-top: 20px;
    //             display: flex;
    //             justify-content: space-between;
    //             font-size: 12px;
    //         }
    //     </style>

    //     <div class="header">
    //         <img src="{{ $logoUrl }}" class="logo">
    //         <div>
    //             <h2 style="margin:0;">Gestion Matériels</h2>
    //             <small>
    //                 Rapport Stock <br>
    //                 Période :
    //                 {{ \Carbon\Carbon::parse($dateDebut)->format('d-m-Y') }}
    //                 →
    //                 {{ \Carbon\Carbon::parse($dateFin)->format('d-m-Y') }}
    //             </small>
    //         </div>
    //     </div>

    //     ${document.getElementById("rapportTable").outerHTML}

    //     <div class="footer">
    //         <div>Préparé par : <strong>{{ $utilsateur->name }}</strong></div>
    //         <div>Date : {{ date('d/m/Y') }}</div>
    //     </div>
    // `;

    //     const opt = {
    //         margin: 10,
    //         filename: 'rapport_stock.pdf',
    //         image: {
    //             type: 'jpeg',
    //             quality: 0.98
    //         },
    //         html2canvas: {
    //             scale: 2
    //         },
    //         jsPDF: {
    //             unit: 'mm',
    //             format: 'a4',
    //             orientation: 'portrait'
    //         },
    //         pagebreak: {
    //             mode: ['avoid-all', 'css', 'legacy']
    //         }
    //     };

    //     html2pdf().set(opt).from(element).save();
    // });
    /* ==========================================================================================
       2)   PDF — FORMAT PARFAIT, AUCUNE COUPURE, TABLEAU ENTIER
    ========================================================================================== */

    document.getElementById("excel-table").addEventListener("click", function() {

        const wb = XLSX.utils.book_new();
        const table = document.getElementById("rapportTable");

        // Convertir le tableau > Sheet
        const ws = XLSX.utils.table_to_sheet(table);

        // Ajouter les lignes du haut (Titre + Période)
        XLSX.utils.sheet_add_aoa(ws, [
            ["Rapport Stock"], // LIGNE 1
            ["Période :", "{{ \Carbon\Carbon::parse($dateDebut)->format('d-m-Y') }}", "→",
                "{{ \Carbon\Carbon::parse($dateFin)->format('d-m-Y') }}"
            ], // LIGNE 2
            [] // LIGNE 3 : vide
        ], {
            origin: "A1"
        });

        // Fusion des cellules pour "Rapport Stock"
        if (!ws["!merges"]) ws["!merges"] = [];

        ws["!merges"].push({
            s: {
                r: 0,
                c: 0
            },
            e: {
                r: 0,
                c: 4
            } // Fusion A1 → E1 (sur 5 colonnes)
        });

        // Décaler automatiquement le tableau (XLSX le gère)
        XLSX.utils.book_append_sheet(wb, ws, "Rapport");

        XLSX.writeFile(wb, "rapport_stock.xlsx");

    });
</script>


@include('include.footer')
