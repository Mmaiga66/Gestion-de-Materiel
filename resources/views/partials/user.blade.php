@include('include.header')

<div class="container">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <h4 class="card-title">Ajouter des Utilisateurs</h4>
                    <a href="/ajoutUse" class="btn btn-primary btn-round ms-auto" data-bs-target="#addRowModal">
                        <i class="fa fa-plus"></i>
                        Ajout Utilisateur
                    </a>
                </div>
            </div>
            <div class="card-body">
                <!-- Modal -->


                <div class="table-responsive">
                    <div id="add-row_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap4">

                        <div class="row">
                            <div class="col-sm-12">
                                <table id="add-row" class="display table table-striped table-hover dataTable"
                                    role="grid" aria-describedby="add-row_info">
                                    <thead>
                                        <tr role="row">
                                            <th>#</th>
                                            <th>Matricules</th>
                                            <th>Nom</th>
                                            <th>Email</th>
                                            {{-- <th class="sorting" tabindex="0" aria-controls="add-row"
                                                    rowspan="1" colspan="1"
                                                    aria-label="Office: activate to sort column ascending"
                                                    style="width: 202.6px;">Password</th> --}}
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (session('Status'))
                                            <div class="alert alert-success">
                                                {{ session('Status') }}
                                            </div>
                                        @endif
                                        @php
                                            $nombre = 1;
                                        @endphp

                                        @foreach ($user as $users)
                                            <tr role="row" class="odd">
                                                <td>{{ $nombre }}</td>
                                               <td>{{ $users->matricule ?? '-' }}</td>
                                                <td class="sorting_1">{{ $users->name }}</td>
                                                <td>{{ $users->email }}</td>
                                                {{-- <td>{{ $users->password }}</td> --}}
                                                <td>

                                                    {{-- <a href={{ route('user_edite', $users->id) }}
                                                        class="btn btn-primary"> 
                                                        <x-lucide-edit-2 class="w-4 h-4"
                                                            style="width:10px; height:10px;  color:rgb(26, 26, 26);" />
                                                    </a> --}}

                                                    <a href="{{ route('user_edite', $users->id) }}"
                                                        class="btn btn-sm btn-primary" title="Éditer">
                                                        <x-lucide-edit-2 class="w-4 h-4"
                                                            style="width:10px; height:10px;  color:rgb(26, 26, 26);" />

                                                    </a>

                                                    <span><a href={{ route('supp_user', $users->id) }}><button
                                                                type="submit" class="btn btn-sm btn-danger"
                                                                onclick="return confirm('Voulez-vous vraiment supprimer ?')">
                                                                <x-lucide-trash class="w-4 h-4"
                                                                    style="width:10px; height:10px;  color:rgb(26, 26, 26);" />
                                                            </button>
                                                        </a>
                                                    </span>
                                                </td>
                                            </tr>
                                            @php
                                                $nombre += 1;
                                            @endphp
                                        @endforeach

                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-12 col-md-7">
                                {{ $user->links('pagination::bootstrap-5') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('include.footer')
