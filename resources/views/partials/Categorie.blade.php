@include('include.header')
<div class="container">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <h4 class="card-title">Ajout de Categories</h4>
                    <a href="/ajout_cat" class="btn btn-primary btn-round ms-auto" data-bs-target="#addRowModal">
                        <i class="fa fa-plus"></i>
                        Ajouter
                    </a>
                </div>
                 <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <!-- Search -->
                    <div class="input-group">
                        <input id="searchInput" type="search" class="form-control form-control-sm"
                            placeholder="Nom...." onkeyup="filterTable()">
                        <button class="btn btn-sm btn-primary" type="button" onclick="clearSearch()">Effacer</button>
                    </div>
                </div>
            </div>
           
            <div class="card-body" id="histTable">
                <!-- Modal -->


                <div class="table-responsive">
                    <div id="add-row_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap4" role="grid">

                        <div class="row">
                            <div class="col-sm-12">
                                <table id="add-row"
                                    class="display table table-striped table-hover table-sm compact small-table dataTable"
                                    role="grid">
                                    <thead>
                                        <tr>
                                            <th style="width:10% ">#</th>
                                            <th>Nom</th>
                                            <th>Description</th>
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
                                            $nombre = 1;
                                        @endphp
                                        @foreach ($categories as $categorie)
                                            <tr>
                                                <td class="sorting_1">{{ $nombre }}</td>
                                                <td>{{ $categorie->Nom }}</td>
                                                <td>{{ $categorie->description }}</td>
                                                <td>
                                                    {{-- <p class="demo">
                                                        <a href="{{ route('categorie.edit', $categorie->id) }}"><button
                                                                class="btn btn-primary" _msttexthash="113490"
                                                                _msthash="98"><img
                                                                    src="assets/img/kaiadmin/bouton-modifier.png"
                                                                    alt="Modifier" class="navbar-brand"
                                                                    height="20"></button>
                                                        </a>
                                                    </p> --}}
                                                    
                                                    <a href="{{ route('categorie.edit', $categorie->id) }}"
                                                        class="btn btn-sm btn-primary" title="Éditer">
                                                        <x-lucide-edit-2 class="w-4 h-4"
                                                            style="width:10px; height:10px;  color:rgb(26, 26, 26);" />

                                                    </a>

                                                    {{-- <span><a href="{{ route('categorie.supp', $categorie->id) }}"><button
                                                                class="btn btn-danger" _msttexthash="74763"
                                                                _msthash="103"
                                                                onclick="alert('Voulez vous vraiment Supprimer')"><img
                                                                    src="assets/img/kaiadmin/effacerr.png"
                                                                    alt="Supprimer" class="navbar-brand" height="20">
                                                            </button>
                                                        </a>
                                                    </span> --}}
                                                    <form action="{{ route('categorie.supp', $categorie->id) }}"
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
                                {{ $categories->links('pagination::bootstrap-5') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script> function filterTable() { const q=document.getElementById('searchInput').value.toLowerCase().trim(); const
    rows=document.querySelectorAll('#histTable tbody tr'); rows.forEach(row=>
    {
        const text = (row.textContent || row.innerText).toLowerCase();
        row.style.display = text.indexOf(q) > -1 ? '' : 'none';
    });
    }
</script>
@include('include.footer')
