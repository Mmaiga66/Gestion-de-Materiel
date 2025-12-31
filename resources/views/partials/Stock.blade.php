@include('include.header')
<div class="container">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <h4 class="card-title">Ajout du Stock</h4>
                    <a href="ajout_stock" class="btn btn-primary btn-round ms-auto" data-bs-target="#addRowModal">
                        <i class="fa fa-plus"></i>
                        Ajouter
                    </a>
                    {{-- <a href="" class="btn btn-primary btn-round ms-auto" data-bs-target="#addRowModal">
                        <i class="fa fa-plus"></i>
                        Ajuster
                    </a> --}}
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
                                            <th>Date</th>
                                            <th>Type</th>
                                            <th>Catégorie</th>
                                            <th>Materiel</th>
                                            <th>Quantite</th>
                                            <th>Prix Unitaire</th>
                                            <th>Montant Total</th>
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
                                        @foreach ($stock as $stocks)
                                        @method('delete')
                                        <tr role="row" class="odd">
                                            <td class="sorting_1">{{ $nombre }}</td>
                                            <td>{{ $stocks->Date }}</td>
                                            <td>{{ $stocks->type?->Nom ?? '_' }}</td>
                                            <td>{{ $stocks->categorie?->Nom?? '_' }}</td>
                                            <td>{{ $stocks->materiel->Model }}</td>
                                            <td style="width: 10%">{{ $stocks->quantite }}</td>
                                            <td>{{ $stocks->prix_unitaire }}</td>
                                            <td>{{ $stocks->montant_total }}</td>
                                            
                                            <td>


                                                <a href="{{ route('stock.adjust.create', $stocks->materiel_id) }}" class="btn btn-sm btn-primary " title="Éditer">
                                                    <x-lucide-edit-2 class="w-4 h-4"
                                                        style="width:10px; height:10px;  color:rgb(26, 26, 26);" />

                                                </a>

                                                {{-- <a href="{{ route('categorie.edit', $categorie->id) }}"
                                                        class="btn btn-sm btn-primary" title="Éditer">
                                                        <x-lucide-edit-2 class="w-4 h-4"
                                                            style="width:10px; height:10px;  color:rgb(26, 26, 26);" />

                                                    </a> --}}


                                                <form action="{{ route('stock.destroy', $stocks->id) }}" method="POST" style="display:inline">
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

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    function filterTable() {
        const q = document.getElementById('searchInput').value.toLowerCase().trim();
        const
            rows = document.querySelectorAll('#histTable tbody tr');
        rows.forEach(row => {
            const text = (row.textContent || row.innerText).toLowerCase();
            row.style.display = text.indexOf(q) > -1 ? '' : 'none';
        });
    }
</script>
@include('include.footer')
