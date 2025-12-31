@include('include.header')
<div class="container">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <h4 class="card-title">Ajout de Types</h4>
                    <a href="/ajouttype" class="btn btn-primary btn-round ms-auto" data-bs-target="#addRowModal">
                        <i class="fa fa-plus"></i>
                        Ajouter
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
                                            <th>Nom</th>
                                            <th>Action</th>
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
                                        @error('Nom')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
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
                                            $nombre = 1;
                                        @endphp
                                        @foreach ($tp as $tps)
                                            @method('delete')
                                            <tr role="row" class="odd">
                                                <td class="sorting_1">{{ $nombre }}</td>
                                                <td>{{ $tps->Nom }}</td>
                                                <td>
                                                    <a href="{{ route('edit_type', $tps->id) }}"
                                                        class="btn btn-sm btn-primary" title="Éditer">
                                                        <x-lucide-edit-2 class="w-4 h-4"
                                                            style="width:10px; height:10px;  color:rgb(26, 26, 26);" />

                                                    </a>

                                                    {{-- <a class="btn btn-primary"
                                                        href="{{ route('edit_type', $tps->id) }}"> <x-lucide-edit-2
                                                            class="w-4 h-4"
                                                            style="width:10px; height:10px;  color:rgb(26, 26, 26);" /></a> --}}

                                                    {{-- <form method="POST" action="{{ route('Supp_type', $tps->id) }}">
                                                        @method('delete')
                                                        @csrf
                                                        <span><button type="submit" class="btn btn-sm btn-danger"
                                                                onclick="return confirm('Voulez-vous vraiment supprimer ?')">
                                                                <x-lucide-trash class="w-4 h-4"
                                                                    style="width:10px; height:10px;  color:rgb(26, 26, 26);" />
                                                            </button>
                                                        </span>
                                                    </form> --}}

                                                     <form action="{{ route('Supp_type', $tps->id) }}"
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
                                                $nombre += 1;
                                            @endphp
                                        @endforeach

                                    </tbody>
                                </table>
                            </div>
                        </div>
                        
                           <div class="row">
                            <div class="col-sm-12 col-md-7">
                                {{ $tp->links('pagination::bootstrap-5') }}
                            </div>
                        </div>
                     
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@include('include.footer')
