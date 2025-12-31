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
                                        <span class="fw-mediumbold">Modifier</span>
                                        <span class="fw-light"> Matériel </span>
                                    </h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true"><a href="materiel">×</a></span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <p class="small">
                                        Modifier du matériel en utilisant ce formulaire
                                    </p>
                                    <form method="POST" action="{{ route('update_Mat', $Materiel->id) }}">
                                        @method('PUT')
                                        {{-- 
                                            <div class="col-sm-12">
                                                <div class="form-group form-group-default">
                                                    <label>ID</label>
                                                    <input id="addName" type="text" class="form-control"
                                                        placeholder="id mateiels" name="id">
                                                </div>
                                            </div>
                                            --}}
                                        @csrf
                                        <div class="row">
                                            {{-- <div class="col-sm-12">
                                                <div class="form-group form-group-default">
                                                    <label>Type</label>
                                                    <input id="marque" type="text" class="form-control"
                                                        placeholder="Type de materiels" name="Type" value="{{ $Materiel->Type->Nom }}">
                                                </div>
                                            </div> --}}
                                            <div class="col-sm-12">
                                                <div class="form-group form-group-default">
                                                    <label>Types</label>
                                                    <select name="Type_id" class="form-control" id="type">
                                                        <option disabled>-- Sélectionnez un type --</option>
                                                        @foreach ($type as $types)
                                                            <option value="{{ $types->id }}"
                                                                {{ old('Type_id', $materiel->Type_id ?? '') == $types->id ? 'selected' : '' }}>
                                                                {{ $types->Nom }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-sm-12">
                                                <div class="form-group form-group-default">
                                                    <label>Catégories</label>
                                                    <select name="id_categorie" class="form-control" id="id_categorie">
                                                        <option disabled>-- Sélectionnez une catégorie --</option>
                                                        @foreach ($cat as $cats)
                                                            <option value="{{ $cats->id }}"
                                                                {{ old('id_categorie', $materiel->id_categorie ?? '') == $cats->id ? 'selected' : '' }}>
                                                                {{ $cats->Nom }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <script>
                                                document.addEventListener('DOMContentLoaded', function() {
                                                    const typeSelect = document.getElementById('type');
                                                    const categorieSelect = document.getElementById('id_categorie');

                                                    // Si un des éléments n'existe pas, on arrête
                                                    if (!typeSelect || !categorieSelect) return;

                                                    // Utilise la route nommée pour construire l'URL correcte (évite les erreurs d'URL)
                                                    const baseUrl = "{{ route('materiel_edit', $Materiel->id) }}"; // /edit/{id}/materiel

                                                    typeSelect.addEventListener('change', function() {
                                                        const typeId = this.value;

                                                        // Reset du select catégories
                                                        categorieSelect.innerHTML = '<option value="">-- Sélectionner une catégorie --</option>';

                                                        if (!typeId) return;

                                                        fetch(`${baseUrl}?type_id=${typeId}`, {
                                                                headers: {
                                                                    'Accept': 'application/json',
                                                                    'X-Requested-With': 'XMLHttpRequest' // permet à $request->ajax() de retourner true
                                                                }
                                                            })
                                                            .then(response => {
                                                                if (!response.ok) throw new Error('HTTP error ' + response.status);
                                                                return response.json();
                                                            })
                                                            .then(data => {
                                                                // data doit être un tableau de catégories
                                                                if (!Array.isArray(data) || data.length === 0) {
                                                                    // Optionnel : afficher message ou laisser vide
                                                                    return;
                                                                }
                                                                data.forEach(cat => {
                                                                    const option = document.createElement('option');
                                                                    option.value = cat.id;
                                                                    option.textContent = cat.Nom ?? cat.nom ?? 'Catégorie';
                                                                    categorieSelect.appendChild(option);
                                                                });
                                                            })
                                                            .catch(err => {
                                                                console.error('Erreur fetch catégories:', err);
                                                                // Optionnel : afficher alerte pour debug
                                                                // alert('Impossible de charger les catégories. Vérifie la console / onglet Network.');
                                                            });
                                                    });
                                                });
                                            </script>
                                            <div class="col-sm-12">
                                                <div class="form-group form-group-default">
                                                    <label>Marque</label>
                                                    <input id="marque" type="text" class="form-control"
                                                        placeholder="Marque" name="Marque"
                                                        value="{{ $Materiel->Marque }}">
                                                </div>
                                            </div>
                                            <div class="col-md-6 pe-0">
                                                <div class="form-group form-group-default">
                                                    <label>Model</label>
                                                    <input id="model" type="text" class="form-control"
                                                        placeholder="model" name="Model"
                                                        value="{{ $Materiel->Model }}">
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="form-group form-group-default">
                                                    <label>Numero de Serie</label>
                                                    <input id="num" type="text" class="form-control"
                                                        placeholder="num_serie" name="Num_serie"
                                                        value="{{ $Materiel->Num_serie }}">
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="form-group form-group-default">
                                                    <label>Date d'acquisition</label>
                                                    <input id="date" type="date" class="form-control"
                                                        placeholder="Date" name="Date_acquisition"
                                                        value="{{ $Materiel->Date_acquisition }}">
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="form-group form-group-default">
                                                    <label>Etats</label>
                                                    <input id="etat" type="text" class="form-control"
                                                        placeholder="Etats" name="Etats"
                                                        value="{{ $Materiel->Etats }}">
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="form-group form-group-default">
                                                    <label>Status</label>
                                                    <select id="etat" type="text" class="form-control"
                                                        placeholder="Status" name="Status">
                                                        @foreach ($mat as $mats)
                                                            <option value="{{ $mats->value }}">{{ $mats->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>



                                        </div>
                                        <div class="modal-footer border-0">
                                            <a href="{{ route('materiel_edit', $Materiel->id) }}">
                                                <button type="submit" id="addRowButton" class="btn btn-primary me-3">
                                                    Modifier
                                                </button>
                                            </a>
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
