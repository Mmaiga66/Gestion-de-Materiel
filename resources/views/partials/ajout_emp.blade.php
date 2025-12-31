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
                                        <span class="fw-light"> Employer </span>
                                    </h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true"><a href="/cat">×</a></span>
                                    </button>
                                    @error('Num_serie')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                    @error('Num')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                    @error('Email')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="modal-body">
                                    <p class="small">
                                        Ajouter un employer en utilisant ce formulaire
                                    </p>
                                    <form method="POST" action="ajoutemp">
                                        @csrf
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <div class="form-group form-group-default">
                                                    <label>Nom</label>
                                                    <input id="marque" type="text" class="form-control"
                                                        placeholder="Nom" name="Nom">
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="form-group form-group-default">
                                                    <label>Prenom</label>
                                                    <input id="marque" type="text" class="form-control"
                                                        placeholder="Prenom" name="Prenom">
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="form-group form-group-default">
                                                    <label>Genre</label>
                                                    <select name="genre" class="form-control" required>
                                                        <option value="">-- Sélectionner --</option>
                                                        <option value="H">Homme</option>
                                                        <option value="F">Femme</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-sm-12">
                                                <div class="form-group form-group-default">
                                                    <label>Numero</label>
                                                    <input id="marque" type="number" class="form-control"
                                                        placeholder="+223....." name="Num">
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="form-group form-group-default">
                                                    <label>Email</label>
                                                    <input id="marque" type="email" class="form-control"
                                                        placeholder="nfknkf@gmail.com" name="Email">
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="form-group form-group-default">
                                                    <label>Service</label>
                                                    <input id="marque" type="text" class="form-control"
                                                        placeholder="Service" name="Service">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12">
                                            <div class="form-group form-group-default">
                                                <label>Compte utilisateur</label>
                                                <select name="id_user" class="form-control" required>
                                                    <option value="">-- Sélectionner un compte --</option>
                                                    @foreach ($users as $user)
                                                        <option value="{{ $user->id }}">
                                                            {{ $user->name ?? $user->email }}</option>
                                                    @endforeach
                                                </select>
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
