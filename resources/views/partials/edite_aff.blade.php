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
                                    <h5 class="modal-title">
                                        <span class="fw-mediumbold">Modifier</span>
                                        <span class="fw-light"> Affectations </span>
                                    </h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true"><a href="/affect">×</a></span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <p class="small">
                                        Modifier une Affectations en utilisant ce formulaires
                                    </p>
                                    <form method="POST" action="{{ route('update_aff', $affectation->id) }}">
                                        @csrf
                                        @method('PUT')
                                        <div class="row">
                                            {{-- <div class="col-sm-12">
                                                <div class="form-group form-group-default">
                                                    <label>ID</label>
                                                    <input id="addName" type="text" class="form-control"
                                                        placeholder="id mateiels">
                                                </div>
                                            </div> --}}
                                            <div class="col-sm-12">
                                                <div class="form-group form-group-default">
                                                    <label>Date</label>
                                                    <input id="marque" type="Date" class="form-control"
                                                        placeholder="Date" name="Date" required value="{{ $affectation->Date }}">
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <label>Employer</label>
                                                <div class="form-group form-group-default">
                                                    <select name="id_employer"
                                                        class="form-control" id="" required>
                                                        <option disabled selected> --Selectionnez--
                                                        </option>
                                                        @foreach ($aff as $affs)
                                                            <option value="{{ $affs->id }}">{{ $affs->name }}
                                                            </option>
                                                        @endforeach 
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <label>Materiel</label>
                                                <div class="form-group form-group-default">
                                                    <select name="id_materiel"
                                                        class="form-control" id="" required>
                                                        <option disabled selected> --Selectionnez--
                                                         </option>
                                                        @foreach ($emp as $emps)
                                                            <option value="{{ $emps->id }}">{{ $emps->Marque }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0">
                                            <button type="submit" id="addRowButton" class="btn btn-primary me-3">
                                                Modifier
                                            </button>
                                            <button type="button" class="btn btn-danger" data-dismiss="modal" onclick="history.back()">
                                                Fermer
                                            </button>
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
