@include('include.header')
<div class="container">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <h4 class="card-title">Ajout de Matériels</h4>
                    <a href="/mate" class="btn btn-primary btn-round ms-auto" data-bs-target="#addRowModal">
                        <i class="fa fa-plus"></i>
                        Ajouter
                    </a>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <!-- Search -->
                    <div class="input-group">
                        <input id="searchInput" type="search" class="form-control form-control-sm"
                            placeholder="Rechercher par modèle, numero de serie, marque..." onkeyup="filterTable()">
                        <button class="btn btn-sm btn-primary" type="button" onclick="clearSearch()">Effacer</button>
                    </div>
                </div>
            </div>

            <div class="card-body" id="histTable">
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
                                            <th>Type</th>
                                            <th>Marque</th>
                                            <th>Modèle</th>
                                            <th>Numéro de série
                                            </th>
                                            <th>Date
                                                D'acquisition</th>
                                            <th>État</th>
                                            <th>Statu</th>
                                            <th>Catégorie</th>
                                            <th style="width: 20%">Action</th>
                                        </tr>
                                    </thead>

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
                                        @foreach ($materiels as $Materiel)
                                            @method('delete')
                                            <tr role="row" class="odd">
                                                <td class="sorting_1">{{ $nombre }}</td>
                                                <td>{{ $Materiel->type->Nom ?? 'non defini' }}</td>
                                                <td>{{ $Materiel->Marque }}</td>
                                                <td>{{ $Materiel->Model }}</td>
                                                <td>{{ $Materiel->Num_serie }}</td>
                                                <td style="width: 10%">{{ $Materiel->Date_acquisition }}</td>
                                                <td>{{ $Materiel->Etats }}</td>
                                                <td>{{ $Materiel->Status }}</td>
                                                <td>{{ $Materiel->categorie->Nom ?? 'non défini' }}</td>
                                                <td>


                                                    <a href="{{ route('materiel_edit', $Materiel->id) }}"
                                                        class="btn btn-sm btn-primary " title="Éditer">
                                                        <x-lucide-edit-2 class="w-4 h-4"
                                                            style="width:10px; height:10px;  color:rgb(26, 26, 26);" />

                                                    </a>



                                                    <form action="{{ route('Supp_Mat', $Materiel->id) }}"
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
                                {{ $materiels->links('pagination::bootstrap-5') }}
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
