@include('include.header')
<div class="container">
    <div class="col-md-12">
        <div class="card">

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
                                            <th style="10px"># ID</th>
                                            <th>Motif</th>
                                            <th >Description</th>
                                            <th style="20px" >Date</th>
                                            <th style="10px">Marque Demander</th>
                                            <th >Model Demander</th>
                                            <th >Non materiel</th>
                                            <th >Nom employer</th>
                                            <th >Action</th>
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
                                        @if (session('Status'))
                                            <div class="alert alert-success">
                                                {{ session('Status') }}
                                            </div>
                                        @endif
                                        @php
                                            $nombre = 1;
                                        @endphp
                                        @foreach ($demandes as $demande)
                                            @method('delete')
                                            <tr role="row" class="odd">
                                                <td class="sorting_1">{{ $nombre }}</td>
                                                <td>{{ $demande->motif }}</td>
                                                <td> {{ $demande->description }}</td>
                                                <td> {{ $demande->Date }}</td>
                                                <td> {{ $demande->Marque?->Nom}}</td>
                                                <td> {{ $demande->Models?->Nom }}</td>
                                                <td> {{ $demande->materiel->Marque}}</td>
                                                <td> {{ $demande->user->name }}</td>
                                                <td>
                                                    <form action="{{ route('dem.destroy', $demande->id) }}"
                                                        method="POST" style="display:inline"
                                                        onsubmit="return confirm('Voulez-vous vraiment supprimer la demande ?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger"
                                                            onclick="return confirm('Voulez-vous vraiment supprimer ?')">
                                                            <x-lucide-trash class="w-4 h-4" style="width:10px; height:10px;  color:rgb(26, 26, 26);"/>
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
                                <div class="dataTables_paginate paging_simple_numbers" id="add-row_paginate">
                                    <ul class="pagination">
                                        <li class="paginate_button page-item previous disabled" id="add-row_previous">
                                            <a href="#" aria-controls="add-row" data-dt-idx="0" tabindex="0"
                                                class="page-link">Precedent</a>
                                        </li>
                                        <li class="paginate_button page-item active"><a href="#"
                                                aria-controls="add-row" data-dt-idx="1" tabindex="0"
                                                class="page-link">1</a></li>
                                        <li class="paginate_button page-item "><a href="#"
                                                aria-controls="add-row" data-dt-idx="2" tabindex="0"
                                                class="page-link">2</a></li>
                                        <li class="paginate_button page-item next" id="add-row_next"><a
                                                href="#" aria-controls="add-row" data-dt-idx="3"
                                                tabindex="0" class="page-link">Suivent</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@include('include.footer');
