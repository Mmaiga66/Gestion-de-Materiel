@include('include.header')

<div class="container">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div id="editEmployerModal" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header border-0">
                                <h5 class="modal-title">
                                    <span class="fw-mediumbold">Modifier</span>
                                    <span class="fw-light">Employé</span>
                                </h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true"><a href="{{ route('employer.index') }}">×</a></span>
                                </button>
                            </div>

                            <div class="modal-body">
                                <p class="small">
                                    Modifier un employé en utilisant ce formulaire
                                </p>

                                <form method="POST" action="{{ route('employer_update', $employer->id) }}">
                                    @csrf
                                    @method('PUT')

                                    <div class="row">

                                        <!-- Nom -->
                                        <div class="col-sm-12">
                                            <div class="form-group form-group-default">
                                                <label>Nom</label>
                                                <input type="text" class="form-control" name="Nom"
                                                       value="{{ old('Nom', $employer->Nom) }}" required>
                                            </div>
                                        </div>

                                        <!-- Prenom -->
                                        <div class="col-sm-12">
                                            <div class="form-group form-group-default">
                                                <label>Prénom</label>
                                                <input type="text" class="form-control" name="Prenom"
                                                       value="{{ old('Prenom', $employer->Prenom) }}" required>
                                            </div>
                                        </div>

                                        <!-- Numero -->
                                        <div class="col-sm-12">
                                            <div class="form-group form-group-default">
                                                <label>Numéro</label>
                                                <input type="number" class="form-control" name="Num"
                                                       value="{{ old('Num', $employer->Num) }}" required>
                                            </div>
                                        </div>

                                        <!-- Email -->
                                        <div class="col-sm-12">
                                            <div class="form-group form-group-default">
                                                <label>Email</label>
                                                <input type="email" class="form-control" name="Email"
                                                       value="{{ old('Email', $employer->Email) }}" required>
                                            </div>
                                        </div>

                                        <!-- Service -->
                                        <div class="col-sm-12">
                                            <div class="form-group form-group-default">
                                                <label>Service</label>
                                                <input type="text" class="form-control" name="Service"
                                                       value="{{ old('Service', $employer->Service) }}" required>
                                            </div>
                                        </div>

                                        <!-- Genre -->
                                        <div class="col-sm-12">
                                            <div class="form-group form-group-default">
                                                <label>Genre</label>
                                                <select name="genre" class="form-control" required>
                                                    <option value="H" {{ $employer->genre === 'H' ? 'selected' : '' }}>Homme</option>
                                                    <option value="F" {{ $employer->genre === 'F' ? 'selected' : '' }}>Femme</option>
                                                </select>
                                            </div>
                                        </div>

                                        <!-- Compte Utilisateur -->
                                        <div class="col-sm-12">
                                            <div class="form-group form-group-default">
                                                <label>Compte Utilisateur</label>
                                                <select name="id_user" class="form-control" required>
                                                    <option value="">-- Sélectionner un utilisateur --</option>
                                                    @foreach($users as $user)
                                                        <option value="{{ $user->id }}"
                                                            {{ $employer->id_user == $user->id ? 'selected' : '' }}>
                                                            {{ $user->name }} ({{ $user->email }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="modal-footer border-0">
                                        <button type="submit" class="btn btn-primary me-3">
                                            Modifier
                                        </button>
                                        <a href="{{ route('employer.index') }}" class="btn btn-danger">
                                            Fermer
                                        </a>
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
