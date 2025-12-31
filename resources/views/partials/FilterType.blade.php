@include('include.header')

<div class="container">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div id="addRowModal" tabindex="-1" role="dialog" aria-hidden="true">
                    <div id="addRowModal" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                {{-- <div class="modal-header border-0">
                                    <h5 class="modal-title">
                                        <span class="fw-mediumbold">New</span>
                                        <span class="fw-light"> Matériel </span>
                                    </h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">×</span>
                                    </button>
                                </div> --}}
                                <div class="modal-body">
                                    {{-- <p class="small">
                                        Ajouter du matériel en utilisant ce formulaire
                                    </p> --}}
                                    <div class="row">
                                        <div class="card">
                                            <div class="card-body wizard-content">
                                                <h4 class="card-title">Selectionnez un Type de Materiel</h4>
                                                <div class="row g-3"> <!-- Grille avec espacement -->
                                                    @foreach ($type as $item)
                                                        <div class="col-md-3 col-sm-6"> <!-- Colonne adaptable -->
                                                            <a class="btn btn-primary w-100 d-flex justify-content-between align-items-center"
                                                                href="/mate/{{ $item->id }}/materiel">
                                                                {{ $item->Nom }}
                                                                <i class="fa fa-plus" aria-hidden="true"></i>
                                                            </a>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- @if (isset($type))
                                        <div class="row">
                                            <div class="card">
                                                <div class="card-body wizard-content">
                                                    <h4 class="card-title">Selectionnez un Catégorie de materiel</h4>
                                                    <div class="row g-3">

                                                        @foreach ($categories as $categorie)
                                                            <div class="col-md-3 col-sm-6">
                                                                <a class="btn btn-success w-100 d-flex justify-content-between align-items-center"
                                                                    href="/mate/{{ $categorie->id }}">
                                                                    {{ $categorie->Nom }}
                                                                    <i class="fa fa-arrow-right"></i>
                                                                </a>
                                                            </div>
                                                        @endforeach


                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif --}}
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
