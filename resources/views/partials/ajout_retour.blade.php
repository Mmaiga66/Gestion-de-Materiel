@include('include.header')

<div class="container">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div id="addRowModal" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">

                            <div class="modal-header border-0">
                                <h5 class="modal-title">
                                    <span class="fw-light">Retour</span>
                                </h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true"><a href="">×</a></span>
                                </button>
                            </div>

                            <div class="modal-body">
                                <p class="small">Ajouter un retour de matériel en utilisant ce formulaire</p>

                                <form method="post" action="{{ route('retour.store') }}">
                                    @csrf
                                    <div class="row">

                                        <!-- Date -->
                                        <div class="col-sm-12">
                                            <div class="form-group form-group-default">
                                                <label>Date</label>
                                                <input type="date" class="form-control" name="Date" required>
                                            </div>
                                        </div>

                                        <!-- Utilisateur -->
                                        <div class="col-sm-12 mt-3">
                                            <label for="user_select">Utilisateur</label>
                                            <div class="search-select-container">
                                                <div class="search-display" id="selectedUser">-- Sélectionner un utilisateur --</div>
                                                <div class="search-box" id="searchBox">
                                                    <input type="text" class="search-input" id="searchInput" placeholder="Rechercher...">
                                                    <div id="resultsContainer">
                                                        @foreach ($users as $user)
                                                            <div class="search-result" data-id="{{ $user->id }}">
                                                                {{ $user->name }}, {{ $user->matricule }}
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                <input type="hidden" name="id_user" id="user_id">
                                            </div>
                                        </div>

                                        <!-- Affectation -->
                                        <div class="col-sm-12 mt-3">
                                            <div class="form-group form-group-default">
                                                <label>Affectation</label>
                                                <select name="id_affectation" id="affectation_select" class="form-control" required>
                                                    <option value="">-- Sélectionner une affectation --</option>
                                                </select>
                                            </div>
                                        </div>

                                        <!-- Matériel -->
                                        <div class="col-sm-12 mt-3">
                                            <div class="form-group form-group-default">
                                                <label>Matériel</label>
                                                <input type="text" id="materiel_display" class="form-control" readonly>
                                                <input type="hidden" name="id_materiel" id="materiel_field">
                                            </div>
                                        </div>

                                        <!-- États -->
                                        <div class="col-sm-12 mt-3">
                                            <div class="form-group form-group-default">
                                                <label>États</label>
                                                <select name="Etats" class="form-select" required>
                                                    @foreach ($etat as $case)
                                                        <option value="{{ $case->value }}">{{ $case->value }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="modal-footer border-0 mt-3">
                                        <button type="submit" class="btn btn-primary me-3">Ajouter</button>
                                        <button type="button" class="btn btn-danger" data-dismiss="modal" onclick="history.back()">Fermer</button>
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

<!-- Styles pour la recherche utilisateur -->
<style>
    .search-select-container { position: relative; width: 100%; }
    .search-display { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px; cursor: pointer; background-color: #f9f9f9; }
    .search-box { display: none; position: absolute; width: 100%; background: #fff; border: 1px solid #ddd; border-radius: 6px; box-shadow: 0 3px 6px rgba(0,0,0,0.1); margin-top: 6px; z-index: 10; max-height: 250px; overflow-y: auto; }
    .search-input { width: 95%; margin: 8px; padding: 8px; border: 1px solid #ccc; border-radius: 6px; }
    .search-result { padding: 8px 12px; cursor: pointer; transition: background 0.2s; }
    .search-result:hover { background: #f0f0f0; }
</style>

<!-- Scripts -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    const display = document.getElementById("selectedUser");
    const box = document.getElementById("searchBox");
    const input = document.getElementById("searchInput");
    const results = document.getElementById("resultsContainer");
    const hidden = document.getElementById("user_id");

    display.addEventListener("click", () => {
        box.style.display = box.style.display === "block" ? "none" : "block";
        input.value = "";
        filterResults("");
    });

    input.addEventListener("keyup", () => filterResults(input.value));

    function filterResults(query) {
        results.querySelectorAll(".search-result").forEach(item => {
            item.style.display = item.textContent.toLowerCase().includes(query.toLowerCase()) ? "block" : "none";
        });
    }

    results.addEventListener("click", (e) => {
        if (e.target.classList.contains("search-result")) {
            display.textContent = e.target.textContent;
            hidden.value = e.target.getAttribute("data-id");
            box.style.display = "none";

            // Déclenche le changement utilisateur pour affectations
            const event = new Event('change');
            hidden.dispatchEvent(event);
        }
    });

    document.addEventListener("click", (e) => {
        if (!e.target.closest(".search-select-container")) box.style.display = "none";
    });

    // Populate affectations et matériels
    const usersData = @json($users);
    const affectationSelect = document.getElementById('affectation_select');
    const materielField = document.getElementById('materiel_field');
    const materielDisplay = document.getElementById('materiel_display');

    hidden.addEventListener('change', function() {
        const userId = this.value;
        affectationSelect.innerHTML = '<option value="">-- Sélectionner une affectation --</option>';
        materielField.value = '';
        materielDisplay.value = '';

        if (!userId) return;

        const user = usersData.find(u => u.id == userId);
        if (user && user.affectations) {
            user.affectations.forEach(aff => {
                const option = document.createElement('option');
                option.value = aff.id;
                const materiel = aff.materiel;
                option.text = materiel ? `${materiel.Marque} ${materiel.Model} (Affecté le ${aff.Date ?? 'non défini'})` : `Matériel supprimé (Affecté le ${aff.Date ?? 'non défini'})`;
                option.dataset.materielId = materiel ? materiel.id : '';
                option.dataset.materielName = materiel ? `${materiel.Marque} ${materiel.Model}` : 'Matériel supprimé';
                affectationSelect.appendChild(option);
            });
        }
    });

    affectationSelect.addEventListener('change', function() {
        const selected = this.selectedOptions[0];
        materielField.value = selected ? selected.dataset.materielId : '';
        materielDisplay.value = selected ? selected.dataset.materielName : '';
    });
});
</script>

@include('include.footer')
