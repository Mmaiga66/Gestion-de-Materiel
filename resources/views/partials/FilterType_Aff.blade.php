@include('include.header')
<div class="container">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div id="addRowModal" tabindex="-1" role="dialog" aria-hidden="true">
                    <div id="addRowModal" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="card">
                                            <div class="card-body wizard-content">
                                                <h4 class="card-title">Selectionnez un Type de Materiel</h4>
                                                <div class="row g-3"> <!-- Grille avec espacement -->
                                                    @foreach ($type as $item)
                                                        <div class="col-md-3 col-sm-6">
                                                            <!-- Colonne adaptable -->
                                                            <a class="btn btn-primary w-100 d-flex justify-content-between align-items-center"
                                                                href="/aff/{{ $item->id }}">
                                                                {{ $item->Nom }}
                                                                <i class="fa fa-plus" aria-hidden="true"></i>
                                                            </a>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@include('include.footer')
