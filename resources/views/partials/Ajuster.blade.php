@include('include.header')

<div class="container">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div id="addRowModal" tabindex="-1" role="dialog" aria-hidden="true">
                    <div id="addRowModal" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header border-0">
                                    <h3>Ajuster le stock — {{ $materiel->Marque }} - {{ $materiel->Model }}</h3>
                                </div>
                                <div class="modal-body">
                                    <form action="{{ route('stock.adjust.store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="materiel_id" value="{{ $materiel->id }}">

                                        <div class="row">
                                            <div class="col-sm-12">
                                                <div class="form-group form-group-default">
                                                    <label>Date</label>
                                                    <input id="marque" type="Date" class="form-control"
                                                        placeholder="Date" name="Date" required>
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="form-group form-group-default">
                                                    <label>Type</label>
                                                    <select name="type" class="form-control" required>
                                                        <option value="ajustement_plus">Augmenter (+)</option>
                                                        <option value="ajustement_moins">Diminuer (-)</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="form-group form-group-default">
                                                    <label>Quantité</label>
                                                    <input type="number" name="quantite" class="form-control"
                                                        min="1" required>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="form-group form-group-default">
                                                    <label>Motif</label>
                                                    <input type="text" name="motif" class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0">
                                            <button class="btn btn-primary">Valider</button>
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
</div>
@include('include.footer')
