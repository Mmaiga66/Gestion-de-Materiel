@include('include.header')
<div class="container">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div id="addRowModal" tabindex="-1" role="dialog" aria-hidden="true">
                    <div id="addRowModal" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header border-0">
                                    <h5 class="modal-title">
                                        <span class="fw-mediumbold">New</span>
                                        <span class="fw-light">Stock</span>
                                    </h5>
                                    {{-- @error('Date')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                    @error('id_employer')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                    @error('id_materiel')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror --}}
                                    {{-- @error('materiel_id')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror --}}
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <a href="/index_Stock"><span aria-hidden="true">×</span></a>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <p class="small">
                                        Ajouter des Stocks en utilisant ce formulaires
                                    </p>
                                    <form method="POST" action="{{ route('ajout.stock') }}">
                                        @csrf

                                        <div class="row">

                                            <div class="col-sm-12">
                                                <div class="form-group form-group-default">
                                                    <label>Date</label>
                                                    <input id="marque" type="Date" class="form-control"
                                                        placeholder="Date" name="Date" required>
                                                </div>
                                            </div>

                                            <div class="col-sm-12">
                                                <div class="form-group form-group-default">
                                                    <label>Types</label>
                                                    <select name="type_id" class="form-control" id="type">
                                                        <option disabled selected> --Selectionnez des Types--
                                                        </option>
                                                        @foreach ($type as $types)
                                                            <option value="{{ $types->id }}">{{ $types->Nom }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="form-group form-group-default">
                                                    <label>Categories</label>
                                                    <select name="categorie_id" class="form-control" id="id_categorie">
                                                        <option disabled selected> --Selectionnez une categorie--
                                                        </option>
                                                        @foreach ($cat as $cats)
                                                            <option value="{{ $cats->id }}">{{ $cats->Nom }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <script>
                                                document.addEventListener('DOMContentLoaded', function() {
                                                    const typeSelect = document.getElementById('type');
                                                    const categorieSelect = document.getElementById('id_categorie');

                                                    if (!typeSelect || !categorieSelect) return;

                                                    typeSelect.addEventListener('change', function() {
                                                        const typeId = this.value;

                                                        // Vider les anciennes options et remettre l'option par défaut
                                                        categorieSelect.innerHTML =
                                                            '<option value="" disabled selected> --Selectionnez une categorie-- </option>';

                                                        if (!typeId) return;

                                                        // Appel vers la route dédiée : /types/{typeId}/categories
                                                        fetch(`/types/${typeId}`, {
                                                                headers: {
                                                                    'Accept': 'application/json',
                                                                    'X-Requested-With': 'XMLHttpRequest'
                                                                }
                                                            })
                                                            .then(response => {
                                                                if (!response.ok) throw new Error('HTTP error ' + response.status);
                                                                return response.json();
                                                            })
                                                            .then(data => {
                                                                if (!Array.isArray(data) || data.length === 0) {
                                                                    // Pas de catégories pour ce type — laisse la liste vide ou affiche un message si tu veux
                                                                    return;
                                                                }
                                                                data.forEach(cat => {
                                                                    const opt = document.createElement('option');
                                                                    opt.value = cat.id;
                                                                    opt.textContent = cat.Nom ?? cat.nom ?? 'Catégorie';
                                                                    categorieSelect.appendChild(opt);
                                                                });
                                                            })
                                                            .catch(err => {
                                                                console.error('Erreur fetch catégories:', err);
                                                                // Si tu veux afficher un message utilisateur, décommente la ligne suivante :
                                                                // alert('Impossible de charger les catégories. Vérifie la console / onglet Réseau.');
                                                            });
                                                    });
                                                });
                                            </script>
                                            <div class="col-sm-12">
                                                <div class="form-group form-group-default">
                                                    <label>Matériel</label>
                                                    <select name="materiel_id" id="id_materiel_select"
                                                        class="form-control" required>
                                                        <option disabled selected>-- Sélectionnez un matériel --
                                                        </option>
                                                        @foreach ($mat as $materiel)
                                                            <option value="{{ $materiel->id }}">
                                                                {{ $materiel->Marque }} - {{ $materiel->Model }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <script>
                                                document.addEventListener('DOMContentLoaded', function() {
                                                    const categorieSelect = document.getElementById('id_categorie');
                                                    const materielSelect = document.getElementById('id_materiel_select');

                                                    if (!categorieSelect || !materielSelect) return;

                                                    categorieSelect.addEventListener('change', async function() {
                                                        const categorieId = this.value;

                                                        // Reset du select materiels
                                                        materielSelect.innerHTML =
                                                            '<option value="" disabled selected>-- Sélectionnez un matériel --</option>';

                                                        if (!categorieId) return;

                                                        try {
                                                            const base = "{{ url('/categories') }}"; // '/categories'
                                                            const res = await fetch(`${base}/${categorieId}/materiels`, {
                                                                headers: {
                                                                    'Accept': 'application/json',
                                                                    'X-Requested-With': 'XMLHttpRequest'
                                                                }
                                                            });

                                                            if (!res.ok) throw new Error('HTTP ' + res.status);

                                                            const data = await res.json();

                                                            if (!Array.isArray(data) || data.length === 0) {
                                                                // Pas de matériels : on laisse l'option par défaut
                                                                return;
                                                            }

                                                            data.forEach(m => {
                                                                const opt = document.createElement('option');
                                                                opt.value = m.id;
                                                                opt.textContent = (m.Marque ?? m.marque ?? '') + (m.Model ? ' - ' + m
                                                                    .Model : '');
                                                                materielSelect.appendChild(opt);
                                                            });
                                                        } catch (err) {
                                                            console.error('Erreur fetch matériels:', err);
                                                        }
                                                    });
                                                });
                                            </script>

                                            <div class="col-sm-12">
                                                <div class="form-group form-group-default">
                                                    <label>Quantite</label>
                                                    <input id="quantite" type="number" class="form-control"
                                                        placeholder="" name="quantite" required>
                                                </div>
                                            </div>

                                            <div class="col-sm-12">
                                                <div class="form-group form-group-default">
                                                    <label>Prix_unitaire</label>
                                                    <input id="prix_unitaire" type="number" class="form-control"
                                                        placeholder="00000FCFA" name="prix_unitaire" required>
                                                </div>
                                            </div>


                                            <div class="col-sm-12">
                                                <div class="form-group form-group-default">
                                                    <label>Montant_total</label>
                                                    <input id="tatol"  class="form-control"
                                                        placeholder="" name="montant_total" required>
                                                </div>
                                            </div>



                                            <script>
                                                // Récupération des champs
                                                const quantite = document.getElementById('quantite');
                                                const prixUnitaire = document.getElementById('prix_unitaire');
                                                const montantTotal = document.getElementById('tatol');

                                                function calculerTotal() {
                                                    const qte = parseFloat(quantite.value) || 0;
                                                    const prix = parseFloat(prixUnitaire.value) || 0;
                                                    montantTotal.value = qte * prix;
                                                }

                                                // Écoute les changements
                                                quantite.addEventListener('input', calculerTotal);
                                                prixUnitaire.addEventListener('input', calculerTotal);
                                            </script>

                                        </div>
                                        <div class="modal-footer border-0">
                                            <button type="submit" id="addRowButton" class="btn btn-primary me-3">
                                                Ajouter
                                            </button>
                                            <button type="button" class="btn btn-danger" data-dismiss="modal"
                                                onclick="history.back()">
                                                Fermer
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@include('include.footer')
