@include('include.header', ['utilsateur' => $utilsateur])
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
                                        <span class="fw-light"> Matériel </span>
                                    </h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true"><a href="materiel">×</a></span>
                                    </button>
                                    @error('Num_serie')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="modal-body">
                                    <p class="small">
                                        Ajouter du matériel en utilisant ce formulaire
                                    </p>
                                    {{-- <form method="GET" action="{{ route('materiel.create') }}">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <div class="form-group form-group-default">
                                                    <label>Type</label>
                                                   <select id="etat" type="text" class="form-control"
                                                        placeholder="Status" name="Type">
                                                            @foreach ($type as $types)
                                                            <option value="{{ $types->value }}">{{$types->Nom}}</option>
                                                            @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0">
                                            <button type="submit" id="addRowButton" class="btn btn-primary">
                                                Ajouter
                                            </button>
                                            <button type="button" class="btn btn-danger" data-dismiss="modal" onclick="history.back()">
                                                Fermer
                                            </button>
                                        </div>
                                    </form> --}}
                                    <form method="POST" action="{{ route('materiel.store') }}">
                                        @csrf

                                        {{-- <input type="hidden" name="Type_id" value="{{ $cat->type->id }}">
                                        <input type="hidden" name="id_categorie" value="{{ $cat->id }}"> --}}
                                        <div class="col-sm-12">
                                            <div class="form-group form-group-default">
                                                <label>Types</label>
                                                <select name="Type_id" class="form-control" id="type">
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
                                                <select name="id_categorie" class="form-control" id="id_categorie">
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
                                                    fetch(`/types/${typeId}/categories`, {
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
                                        <div class="form-group">
                                            <label>Marque</label>
                                            <input type="text" class="form-control" name="Marque"
                                                placeholder="Marque">
                                        </div>

                                        <div class="form-group">
                                            <label>Model</label>
                                            <input type="text" class="form-control" name="Model"
                                                placeholder="Model">
                                        </div>

                                        <div class="form-group">
                                            <label>Numéro de série</label>
                                            <input type="text" class="form-control" name="Num_serie"
                                                placeholder="Numéro de série">
                                        </div>

                                        <div class="form-group">
                                            <label>Date d'acquisition</label>
                                            <input type="date" class="form-control" name="Date_acquisition">
                                        </div>

                                        <div class="form-group">
                                            <label>État</label>
                                            <select name="Etats" class="form-control">
                                                @foreach ($etat as $etats)
                                                    <option value="{{ $etats->value }}">{{ $etats->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label>Status</label>
                                            <select name="Status" class="form-control">
                                                @foreach ($mat as $mats)
                                                    <option value="{{ $mats->value }}">{{ $mats->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="modal-footer border-0">
                                            <button type="submit" class="btn btn-primary me-3">Ajouter</button>
                                            <button type="button" class="btn btn-danger"
                                                onclick="history.back()">Fermer</button>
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
{{-- <script>
    document.addEventListener('DOMContentLoaded', function () {
        const typeSelect = document.getElementById('type-select');
        const categorieSelect = document.getElementById('categorie-select');

        typeSelect.addEventListener('change', function () {
            const typeId = this.value;

            if (typeId) {
                fetch(`/get-categories/${typeId}`)
                    .then(response => response.json())
                    .then(data => {
                        // Vider les anciennes options
                        categorieSelect.innerHTML = '<option value="">-- Sélectionnez une catégorie --</option>';

                        // Remplir avec les nouvelles catégories
                        data.forEach(cat => {
                            const option = document.createElement('option');
                            option.value = cat.id;
                            option.textContent = cat.Nom;
                            categorieSelect.appendChild(option);
                        });
                    })
                    .catch(error => {
                        console.error('Erreur lors du chargement des catégories:', error);
                    });
            } else {
                // Aucun type sélectionné → vider le select des catégories
                categorieSelect.innerHTML = '<option value="">-- Sélectionnez une catégorie --</option>';
            }
        });
    });
</script> --}}
@include('include.footer')
