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
                                    <span class="fw-mediumbold">New</span>
                                    <span class="fw-light"> Categorie </span>
                                </h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true"><a href="/cat">×</a></span>
                                </button>
                                @error('Nom')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="modal-body">
                                <p class="small">
                                    Ajouter une catégorie en utilisant ce formulaire
                                </p>
                                <form method="post" action="ajout_categorie">
                                    @csrf
                                    <div class="row">
                                        <div class="col-sm-12">
                                                <div class="form-group form-group-default">
                                                    <label>Type</label>
                                                    <select id="etat" type="text" class="form-control"
                                                        placeholder="" name="id_type">
                                                            @foreach ( $type as $types )
                                                            <option value="{{ $types->id }}">{{ $types->Nom}}</option>
                                                            @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                        <div class="col-sm-12">
                                            <div class="form-group form-group-default">
                                                <label>Nom</label>
                                                <input id="marque" type="text" class="form-control"
                                                    placeholder="Type de materiels" name="Nom">
                                            </div>
                                        </div>
                                        <div class="col-sm-12">
                                            <div class="form-group form-group-default">
                                                <label>Description</label>
                                                <input id="marque" type="text" class="form-control"
                                                    placeholder="Marque" name="description">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-0">
                                        <button type="submit" id="addRowButton" class="btn btn-primary me-3">
                                            Ajouter
                                        </button>
                                        <button type="button" class="btn btn-danger" data-dismiss="modal" onclick="history.back()">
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
@include('include.footer')
