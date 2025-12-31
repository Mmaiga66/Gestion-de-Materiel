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
                                        <h2>Modifier un nouvel utilisateur</h2>

                                        <form method="POST" action={{ route('user_edit', $user->id) }}>
                                            @csrf
                                            @method('PUT')
                                            <div class="form-group form-group-default">
                                                <label>Nom de l'utilisateur</label>
                                                <input type="text" name="name" required class="form-control"
                                                    value="{{ $user->name }}">
                                            </div>
                                            <div class="form-group form-group-default">
                                                <label>Email</label>
                                                <input type="email" name="email" required class="form-control"
                                                    value="{{ $user->email }}">
                                            </div>

                                            <div class="col-sm-12">
                                                <div class="form-group form-group-default">
                                                    <label>Numero</label>
                                                    <input id="marque" type="number" class="form-control"
                                                        value="{{ $user->Num }}" name="Num">
                                                </div>
                                            </div>

                                            <div class="col-sm-12">
                                                <div class="form-group form-group-default">
                                                    <label>Service</label>
                                                    <input id="marque" type="text" class="form-control"
                                                        value="{{ $user->Service }}" name="Service">
                                                </div>
                                            </div>

                                            <div class="col-sm-12">
                                                <div class="form-group form-group-default">
                                                    <label>Genre</label>
                                                    <select name="genre" class="form-control" required>
                                                        <option value="">-- Sélectionner --</option>
                                                        <option value="H"
                                                            {{ $user->genre === 'H' ? 'selected' : '' }}>
                                                            Homme</option>
                                                        <option value="F"
                                                            {{ $user->genre === 'H' ? 'selected' : '' }}>
                                                            Femme</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="form-group form-group-default">
                                                <label>Rôle</label>
                                                <select name="role" class="form-control" required>
                                                    @foreach ($rol as $role)
                                                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <button type="submit" class="btn btn-primary me-3">Mise a jour</button>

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
</div>



<div class="card">
    <div class="card-body">
        <div id="addRowModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div id="addRowModal" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <section id="wrapper">
                            <div class="form">
                                <h2>Modifier mots de passe </h2>

                                <form method="POST" action={{ route('utilisateur.passe', $user->id) }}>
                                    @csrf
                                    @method('PUT')
                                    <div class="form-group form-group-default">
                                        <label>Nouveau Mot de Passe</label>
                                        <input type="password" name="password" required class="form-control"
                                            placeholder="un nouveau mot de passe">
                                    </div>
                                    <div class="form-group form-group-default">
                                        <label>Confirmer le mot de passe</label>
                                        <input type="password" name="password_confirmation" required
                                            class="form-control" required oninput="checkPasswordMatch()">
                                    </div>
                            </div>
                            {{-- <div class="form-group form-group-default">
                                        <label>Mot de passe</label>
                                        <input type="password" name="password" required class="form-control" placeholder="un nouveau mot de passe">
                                    </div>
                                    <div class="form-group form-group-default">
                                        <label>Confirmer le mot de passe</label>
                                        <input type="password" name="password_confirmation" required
                                            class="form-control" required oninput="checkPasswordMatch()" value="">
                                    </div> --}}

                            {{-- <div class="form-group form-group-default">
                                        <label>Rôle</label>
                                        <select name="role" class="form-control" required>
                                            @foreach ($rol as $role)
                                                <option value="{{ $role->id }}">{{ $role->name }}</option>
                                            @endforeach
                                        </select>
                                    </div> --}}
                            <button type="submit" class="btn btn-primary">Mise a jour</button>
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
