@include('include.header')


<div class="container">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div id="addRowModal" tabindex="-1" role="dialog" aria-hidden="true">
                    <div id="addRowModal" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <section id="wrapper">
                                    <div class="form">
                                        <h2>Ajouter un nouvel utilisateur</h2>
                                        @if ($errors->any())
                                            <div class="alert alert-danger">
                                                <ul>
                                                    @foreach ($errors->all() as $message)
                                                        <li>{{ $message }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif
                                        <form method="POST" action="/creeUser">
                                            @csrf
                                            <div class="form-group form-group-default">
                                                <label>Nom de l'utilisateur</label>
                                                <input type="text" name="name" required class="form-control">
                                            </div>
                                            <div class="form-group form-group-default">
                                                <label>Email</label>
                                                <input type="email" name="email" required class="form-control">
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
                                                    <label>Service</label>
                                                    <input id="marque" type="text" class="form-control"
                                                        placeholder="Service" name="Service">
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
                                    </div>
                                    <div class="form-group form-group-default">
                                        <label>Mot de passe</label>
                                        <input type="password" name="password" required class="form-control">
                                    </div>
                                    <div class="form-group form-group-default">
                                        <label>Confirmer le mot de passe</label>
                                        <input type="password" name="password_confirmation" required
                                            class="form-control" required oninput="checkPasswordMatch()">
                                    </div>

                                    <div class="form-group form-group-default">
                                        <label>Rôle</label>
                                        <select name="role" class="form-control" required>
                                            @foreach ($rol as $role)
                                                <option value="{{ $role->id }}">{{ $role->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <button type="submit"
                                        class="btn btn-primary me-3
                                    ">Créer</button>
                                    <div class="modal-footer border-0">
                                        <button type="button" class="btn btn-danger" data-dismiss="modal"
                                            onclick="history.back()">
                                            Fermer
                                        </button>
                                    </div>
                                    </form>
                            </div>
                            </section>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('include.footer')
