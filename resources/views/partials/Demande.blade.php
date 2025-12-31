@include('include.header')
<div class="container">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <h4 class="card-title">Faire une Demande</h4>
                    @role('admin|gestionnaire')
                    <a href="/marque" class="btn btn-primary btn-round ms-auto" data-bs-target="#addRowModal">
                        <i class="fa fa-plus">
                        </i>
                        Ajouter une Marque
                    </a>
                    @endrole
                    @role('admin|gestionnaire')
                    <a href="/model" class="btn btn-primary btn-round ms-auto" data-bs-target="#addRowModal">
                        <i class="fa fa-plus">
                        </i>
                        Ajouter un Model
                    </a>
                    @endrole
                    <a href="dem_emp" class="btn btn-primary btn-round ms-auto" data-bs-target="#addRowModal">
                        <i class="fa fa-plus">
                        </i>
                        Faire une Demande
                    </a>
                </div>
                @if (session('Status'))
                    <div class="alert alert-success">
                        {{ session('Status') }}
                    </div>
                @endif
            </div>
            <div class="card-body">
                <!-- Modal -->

            </div>
            <div>
                <img src="/assets/img/examples/example12.jpeg" alt="font">
            </div>
        </div>
    </div>
</div>

@include('include.footer')
