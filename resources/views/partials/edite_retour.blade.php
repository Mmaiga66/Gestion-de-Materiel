@include('include.header')

<div class="container mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div id="editRowModal" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">

                            <div class="modal-header border-0">
                                <h5 class="modal-title">
                                    <span class="fw-light">Modifier</span>
                                </h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true"><a href="">×</a></span>
                                </button>
                            </div>

                            <div class="modal-body">
                                <p class="small">Modifier un retour de matériel en utilisant ce formulaire</p>

                                <form method="post" action="{{ route('update_retour', $editretour->id) }}">
                                    @csrf
                                    @method('PUT')

                                    <div class="row">

                                        <!-- Date -->
                                        <div class="col-sm-12">
                                            <div class="form-group form-group-default">
                                                <label>Date</label>
                                                <input type="date" class="form-control" name="Date"
                                                    value="{{ old('Date', $editretour->Date ?? $editretour->date?->format('Y-m-d')) }}">
                                            </div>
                                        </div>

                                        <!-- Utilisateur avec recherche dynamique -->
                                        <div class="col-sm-12 mt-3">
                                            <label>Utilisateur</label>
                                            <div class="search-select-container">
                                                <div class="search-display" id="selectedUser" style="cursor:pointer">
                                                    {{ $editretour->user?->name ?? '-- Sélectionner un utilisateur --' }}
                                                </div>
                                                <div class="search-box" id="searchBox">
                                                    <input type="text" class="search-input" id="searchInput"
                                                        placeholder="Rechercher...">
                                                    <div id="resultsContainer">
                                                        @foreach ($users as $user)
                                                            <div class="search-result" data-id="{{ $user->id }}">
                                                                {{ $user->name }}, {{ $user->matricule }}
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                <input type="hidden" name="id_user" id="user_id"
                                                    value="{{ old('id_user', $editretour->id_user) }}">
                                            </div>
                                        </div>

                                        <!-- Affectation -->
                                        <div class="col-sm-12 mt-3">
                                            <div class="form-group form-group-default">
                                                <label>Affectation</label>
                                                <select name="id_affectation" id="affectation_select"
                                                    class="form-control" required>
                                                    <option value="">-- Sélectionner une affectation --</option>
                                                </select>
                                            </div>
                                        </div>

                                        <!-- Matériel -->
                                        <div class="col-sm-12 mt-3">
                                            <div class="form-group form-group-default">
                                                <label>Matériel</label>
                                                <input type="text" id="materiel_display" class="form-control"
                                                    readonly
                                                    value="{{ $editretour->materiel?->Marque && $editretour->materiel?->Model ? $editretour->materiel->Marque . ' ' . $editretour->materiel->Model : ($editretour->affectation?->materiel?->Marque ? $editretour->affectation->materiel->Marque . ' ' . $editretour->affectation->materiel->Model : '') }}">
                                                <input type="hidden" name="id_materiel" id="materiel_field"
                                                    value="{{ old('id_materiel', $editretour->id_materiel ?? $editretour->affectation?->id_materiel) }}">
                                            </div>
                                        </div>

                                        <!-- États -->
                                        <div class="col-sm-12 mt-3">
                                            <div class="form-group form-group-default">
                                                <label>États</label>
                                                <select name="Etats" class="form-control" required>
                                                    @foreach ($etat as $case)
                                                        <option value="{{ $case->value }}"
                                                            @if (old('Etats', $editretour->Etats) == $case->value) selected @endif>
                                                            {{ $case->value }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="modal-footer border-0 mt-3">
                                        <button type="submit" class="btn btn-primary me-3">Enregistrer</button>
                                        <button type="button" class="btn btn-danger" data-dismiss="modal"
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

<!-- Styles recherche utilisateur -->
<style>
    .search-select-container {
        position: relative;
        width: 100%;
    }

    .search-display {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 6px;
        cursor: pointer;
        background-color: #f9f9f9;
    }

    .search-box {
        display: none;
        position: absolute;
        width: 100%;
        background: #fff;
        border: 1px solid #ddd;
        border-radius: 6px;
        box-shadow: 0 3px 6px rgba(0, 0, 0, 0.1);
        margin-top: 6px;
        z-index: 10;
        max-height: 250px;
        overflow-y: auto;
    }

    .search-input {
        width: 95%;
        margin: 8px;
        padding: 8px;
        border: 1px solid #ccc;
        border-radius: 6px;
    }

    .search-result {
        padding: 8px 12px;
        cursor: pointer;
        transition: background 0.2s;
    }

    .search-result:hover {
        background: #f0f0f0;
    }
</style>

<!-- Script -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const display = document.getElementById("selectedUser");
        const box = document.getElementById("searchBox");
        const input = document.getElementById("searchInput");
        const results = document.getElementById("resultsContainer");
        const hidden = document.getElementById("user_id");
        const affectationSelect = document.getElementById('affectation_select');
        const materielField = document.getElementById('materiel_field');
        const materielDisplay = document.getElementById('materiel_display');
        const usersData = @json($users);

        // Ouvrir/fermer dropdown
        display.addEventListener("click", () => {
            box.style.display = box.style.display === "block" ? "none" : "block";
            input.value = "";
            filterResults("");
        });

        input.addEventListener("keyup", () => filterResults(input.value));

        function filterResults(query) {
            results.querySelectorAll(".search-result").forEach(item => {
                item.style.display = item.textContent.toLowerCase().includes(query.toLowerCase()) ?
                    "block" : "none";
            });
        }

        results.addEventListener("click", (e) => {
            if (!e.target.classList.contains("search-result")) return;
            display.textContent = e.target.textContent;
            hidden.value = e.target.dataset.id;
            box.style.display = "none";
            populateAffectationsForUser(hidden.value);
        });

        document.addEventListener("click", (e) => {
            if (!e.target.closest(".search-select-container")) box.style.display = "none";
        });

        function populateAffectationsForUser(userId) {
            affectationSelect.innerHTML = '<option value="">-- Sélectionner une affectation --</option>';
            materielField.value = '';
            materielDisplay.value = '';

            if (!userId) return;
            const user = usersData.find(u => u.id == userId);
            if (!user || !user.affectations) return;

            user.affectations.forEach(aff => {
                const option = document.createElement('option');
                option.value = aff.id;
                const materiel = aff.materiel;
                option.text = materiel ?
                    `${materiel.Marque} ${materiel.Model} (Affecté le ${aff.Date ?? '—'})` :
                    `Matériel supprimé (Affecté le ${aff.Date ?? '—'})`;
                option.dataset.materielId = materiel ? materiel.id : '';
                option.dataset.materielName = materiel ? `${materiel.Marque} ${materiel.Model}` :
                    'Matériel supprimé';
                affectationSelect.appendChild(option);
            });

            const currentAffectationId = "{{ old('id_affectation', $editretour->id_affectation ?? '') }}";
            if (currentAffectationId) {
                const opt = Array.from(affectationSelect.options).find(o => o.value == currentAffectationId);
                if (opt) {
                    opt.selected = true;
                    materielField.value = opt.dataset.materielId;
                    materielDisplay.value = opt.dataset.materielName;
                }
            }
        }

        affectationSelect.addEventListener('change', function() {
            const selectedOption = this.selectedOptions[0];
            materielField.value = selectedOption ? selectedOption.dataset.materielId : '';
            materielDisplay.value = selectedOption ? selectedOption.dataset.materielName : '';
        });

        // Initialisation au chargement
        const initialUserId = hidden.value;
        if (initialUserId) {
            const user = usersData.find(u => u.id == initialUserId);
            if (user) display.textContent = `${user.Nom}, ${user.matricule}`;
            populateAffectationsForUser(initialUserId);
        }
    });
</script>

@include('include.footer')
