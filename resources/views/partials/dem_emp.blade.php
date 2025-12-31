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
                                        <span class="fw-light"> Demande </span>
                                    </h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true"><a href="dem">×</a></span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <p class="small">
                                        Ajouter Une demande en utilisant ce formulaire
                                    </p>
                                    <form method="POST" action="ajout-dem">
                                        @csrf
                                        <div class="row">
                                            {{-- <div class="col-sm-12">
                                                <div class="form-group form-group-default">
                                                    <label>ID</label>
                                                    <input id="addName" type="text" class="form-control"
                                                        placeholder="A00...." name="id">
                                                </div>
                                            </div> --}}

                                             <div class="col-md-6 ms-auto me-auto">
                                                <div class="form-group form-group-default">
                                                    <label>Date</label>
                                                    <input id="model" type="Date" class="form-control"
                                                        placeholder="02/04/2025" name="Date">
                                                </div>
                                            </div>
                                            <div class="col-md-6 ms-auto me-auto">
                                                <div class="form-group form-group-default">
                                                    <label>Model </label>
                                                     <select name="id_model" class="form-control" id=""
                                                        required>
                                                        <option disabled selected> --Selectionnez--
                                                        </option>
                                                        @foreach ($models as $model)
                                                            <option value="{{ $model->id }}">{{ $model->Nom }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    {{-- <input id="date" type="text" class="form-control"
                                                        placeholder="Model" name="model_demander"> --}}
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-6 ms-auto me-auto">
                                                <div class="form-group form-group-default">
                                                    <label>Description</label>
                                                    <textarea id="marque" type="textarea" class="form-control"
                                                        placeholder="Description" name="description"></textarea>
                                                </div>
                                            </div>
                                           
                                            <div class="col-md-6 ms-auto me-auto">
                                                <div class="form-group form-group-default">
                                                    <label>Marque</label>
                                                    <select name="id_marque" class="form-control" id=""
                                                        required>
                                                        <option disabled selected> --Selectionnez--
                                                        </option>
                                                        @foreach ($marque as $marques)
                                                            <option value="{{ $marques->id }}">{{ $marques->Nom }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    {{-- <input id="num" type="text" class="form-control"
                                                        placeholder="Marque" name="marque_demander"> --}}
                                                </div>
                                            </div>
                                            <div class="col-md-6 ms-auto me-auto">
                                                <div class="form-group form-group-default">
                                                    <label>Motif</label>
                                                    <select name="motif" class="form-control" required>
                                                        <option value="">-- Sélectionnez un motif --</option>
                                                        <option value="travail_quotidien">Travail quotidien</option>
                                                        <option value="defaillance_materiel">Défaillance du matériel
                                                        </option>
                                                        <option value="defaillance_machine">Défaillance de machine
                                                        </option>
                                                        <option value="securite_confort">Sécurité et confort</option>
                                                        <option value="evolution_poste">Évolution du poste</option>
                                                        <option value="nouvel_employe">Nouvel employé</option>
                                                        <option value="performance_innovation">Performance et innovation
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6 ms-auto me-auto">
                                                <div class="form-group form-group-default">
                                                    <label>Materiel</label>
                                                    <select name="id_materiel" class="form-control" id=""
                                                        required>
                                                        <option disabled selected> --Selectionnez--
                                                        </option>
                                                        @foreach ($mat as $mats)
                                                            <option value="{{ $mats->id }}">{{ $mats->Marque }},
                                                                {{ $mats->Model }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6 ms-auto me-auto">
                                                <div class="form-group form-group-default">
                                                    <label>Employer</label>
                                                    <select name="id_employer" class="form-control" id=""
                                                        required>
                                                        <option value="{{ $utilsateur->id }}">{{ $utilsateur->name }}
                                                        </option>
                                                    </select>

                                                    {{-- <select name="id_employer" class="form-control" id=""
                                                        required>
                                                        <option disabled selected> --Selectionnez--
                                                        </option>
                                                        @foreach ($emp as $emps)
                                                            <option value="{{ $emps->id }}">{{ $emps->Nom }},
                                                                {{ $emps->Prenom }}
                                                            </option>
                                                        @endforeach
                                                    </select> --}}
                                                </div>
                                            </div>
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
