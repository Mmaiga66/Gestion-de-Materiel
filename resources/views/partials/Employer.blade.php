@include('include.header')
<div class="container">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <h4 class="card-title">Ajout Employers</h4>
                    <a href="ajoutemp" class="btn btn-primary btn-round ms-auto" data-bs-target="#addRowModal">
                        <i class="fa fa-plus"></i>
                        Ajout Employers
                    </a>
                </div>
            </div>
            <div class="card-body">
                <!-- Modal -->
                <div class="table-responsive">
                    <div id="add-row_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap4">

                        <div class="row">
                            <div class="col-sm-12">
                                <table id="add-row"
                                    class="display table table-striped table-hover table-sm compact small-table dataTable"
                                    role="grid">
                                    <thead>
                                        <tr role="row">
                                            <th >#</th>
                                            <th>Matricules</th>
                                            <th>Nom</th>
                                            <th >Prénom</th>
                                            <th >Numéro de téléphone</th>
                                            <th >Email</th>
                                            <th >Service</th>
                                            <th style="width:20% ">Action</th>
                                        </tr>
                                    </thead>
                                    {{--  
                                    <tfoot>
                                        <tr>
                                            <th rowspan="1" colspan="1">Name</th>
                                            <th rowspan="1" colspan="1">Position</th>
                                            <th rowspan="1" colspan="1">Office</th>
                                            <th rowspan="1" colspan="1">Action</th>
                                        </tr>
                                    </tfoot> --}}
                                    <tbody>
                                        @if (session('error'))
                                            <div class="alert alert-danger">
                                                {{ session('error') }}
                                            </div>
                                        @endif

                                        @if (session('Status'))
                                            <div class="alert alert-success">
                                                {{ session('Status') }}
                                            </div>
                                        @endif
                                        @php
                                            $empl = 1;
                                        @endphp
                                        @foreach ($employers as $employer)
                                            <tr role="row" class="odd">
                                                <td class="sorting_1">{{ $empl }}</td>
                                                <td>{{ $employer->matricule }}</td>
                                                <td>{{ $employer->Nom }}</td>
                                                <td>{{ $employer->Prenom }}</td>
                                                <td>{{ $employer->Num }}</td>
                                                <td>{{ $employer->Email }}</td>
                                                <td>{{ $employer->Service }}</td>
                                                <td>
                                                  
                                                        {{-- <a href="{{ route('employer.edit', $employer->id) }}"
                                                            class="btn btn-primary">
                                                            <img src="assets/img/kaiadmin/bouton-modifier.png"
                                                                alt="Modifier" class="navbar-brand" height="20"></a> --}}

                                                    <a href="{{ route('employer.edit', $employer->id) }}"
                                                        class="btn btn-sm btn-primary" title="Éditer">
                                                         <x-lucide-edit-2 class="w-4 h-4"
                                                            style="width:10px; height:10px;  color:rgb(26, 26, 26);" />
                                                    </a>
                                                    
                                                    {{-- <span>
                                                        <a href="{{ route('employer_supp', $employer->id) }}"
                                                            class="btn btn-danger" title="Éditer">
                                                            
                                                            <x-lucide-trash class="w-4 h-4"
                                                                style="width:10px; height:10px;  color:rgb(26, 26, 26);" />
                                                        </a>
                                                    </span> --}}

                                                     <form action="{{ route('employer_supp', $employer->id) }}"
                                                        method="POST" style="display:inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger"
                                                            onclick="return confirm('Voulez-vous vraiment supprimer ?')">
                                                            <x-lucide-trash class="w-4 h-4"
                                                                style="width:10px; height:10px;  color:rgb(26, 26, 26);" />
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                            @php
                                                $empl += 1;
                                            @endphp
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-12 col-md-7">
                                {{ $employers->links('pagination::bootstrap-5') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@include('include.footer')
