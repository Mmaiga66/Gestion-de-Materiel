@include('include.header')

<style>
    .card-stats {
        border-radius: 15px;
        padding: 25px;
        color: #fff;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        transition: transform 0.2s ease;
    }

    .card-stats:hover {
        transform: translateY(-5px);
    }

    /* .icon-big {
        font-size: 40px;
        opacity: .7;
    } */
</style>
<div class="container">
    <div class="page-inner">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
            <div>
                <h3 class="fw-bold mb-3">Acceuil</h3>
                <h6 class="op-7 mb-2">{{ $utilsateur->name }}</h6>
            </div>
            @role('admin|gestionnaire')
                <div class="ms-md-auto py-2 py-md-0">
                    <a href="/demandes" class="btn btn-label-info btn-round me-2">Demandes</a>
                </div>
            @endrole
        </div>
        <div class="row">
            <div class="col-sm-6 col-md-3">
                <div class="card card-stats card-round">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-primary bubble-shadow-small">
                                    <x-lucide-clipboard class="w-5 h-5" />
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category">Demandes</p>
                                    <h4 class="card-title">{{ $nombredemande }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="card card-stats card-round ">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-info bubble-shadow-small">
                                    <x-lucide-handshake class="w-5 h-5 text-purple-600" />
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category">Affectter</p>
                                    <h4 class="card-title">{{ $nmbaff }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="card card-stats card-round">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-success bubble-shadow-small">
                                    <x-lucide-box class="w-5 h-5 text-gray-700" />
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category">Matériels</p>
                                    <h4 class="card-title">{{ $nmbMat }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="card card-stats card-round">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-secondary bubble-shadow-small">
                                    <x-lucide-layers class="w-5 h-5 text-amber-600" />
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category">Catégories</p>
                                    <h4 class="card-title">{{ $nmbGat }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- <div class="row">
                <div class="col-md-8">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">Historiques Affectations</div>

                            </div>
                        </div>

                        <div>
                            <table class="table align-items-center mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th scope="col"> Id Materiels </th>
                                        <th scope="col">Id Employer</th>
                                        <th scope="col" class="text-end">Date &amp; Time</th>
                                        <th scope="col" class="text-end">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <th scope="row">
                                            <button class="btn btn-icon btn-round btn-success btn-sm me-2">
                                                <i class="fa fa-check"></i>
                                            </button>
                                            Payment from #10231
                                        </th>
                                        <td></td>
                                        <td class="text-end">Mar 19, 2020, 2.45pm</td>
                                        <td class="text-end">
                                            <span class="badge badge-success">En cours</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th scope="row">
                                            <button class="btn btn-icon btn-round btn-success btn-sm me-2">
                                                <i class="fa fa-check"></i>
                                            </button>
                                            Payment from #10231
                                        </th>
                                        <td></td>
                                        <td class="text-end">Mar 19, 2020, 2.45pm</td>
                                        <td class="text-end">
                                            <span class="badge badge-success">Completed</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th scope="row">
                                            <button class="btn btn-icon btn-round btn-success btn-sm me-2">
                                                <i class="fa fa-check"></i>
                                            </button>
                                            Payment from #10231
                                        </th>
                                        <td></td>
                                        <td class="text-end">Mar 19, 2020, 2.45pm</td>
                                        <td class="text-end">
                                            <span class="badge badge-success">Completed</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th scope="row">
                                            <button class="btn btn-icon btn-round btn-success btn-sm me-2">
                                                <i class="fa fa-check"></i>
                                            </button>
                                            Payment from #10231
                                        </th>
                                        <td></td>
                                        <td class="text-end">Mar 19, 2020, 2.45pm</td>
                                        <td class="text-end">
                                            <span class="badge badge-success">Completed</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th scope="row">
                                            <button class="btn btn-icon btn-round btn-success btn-sm me-2">
                                                <i class="fa fa-check"></i>
                                            </button>
                                            Payment from #10231
                                        </th>
                                        <td></td>
                                        <td class="text-end">Mar 19, 2020, 2.45pm</td>
                                        <td class="text-end">
                                            <span class="badge badge-success">Completed</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th scope="row">
                                            <button class="btn btn-icon btn-round btn-success btn-sm me-2">
                                                <i class="fa fa-check"></i>
                                            </button>
                                            Payment from #10231
                                        </th>
                                        <td></td>
                                        <td class="text-end">Mar 19, 2020, 2.45pm</td>
                                        <td class="text-end">
                                            <span class="badge badge-success">Completed</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th scope="row">
                                            <button class="btn btn-icon btn-round btn-success btn-sm me-2">
                                                <i class="fa fa-check"></i>
                                            </button>
                                        </th>
                                        <td></td>
                                        <td class="text-end"></td>
                                        <td class="text-end">
                                            <span class="badge badge-success">Completed</span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div id="myChartLegend">
                            <ul class="0-legend html-legend">
                                <li><span style="background-color:#f3545d"></span>Affectations</li>
                                <li><span style="background-color:#fdaf4b"></span>New Visitors</li>
                                <li><span style="background-color:#177dff"></span>Active Users</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div> --}}

    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="card card-round">


                <div class="row">
                    <div class="col-md-4">
                        <div class="card card-round">




                        </div>
                    </div>
                </div>
                <div class="card shadow-sm">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Historiques Matériels</h5>
                    </div>

                    <div class="card-body p-3">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Modèle</th>
                                        <th>Numéro de série</th>
                                        <th>Date d’acquisition</th>
                                        <th>État</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse ($materiels as $index => $materiel)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $materiel->Model }}</td>
                                            <td>{{ $materiel->Num_serie }}</td>
                                            <td>{{ $materiel->Date_acquisition }}</td>
                                            <td>
                                                <span
                                                    class="badge 
                                    @if ($materiel->Etats === 'Neuf') bg-success
                                    @elseif($materiel->Etats === 'Arrivage') bg-info
                                    @elseif($materiel->Etats === 'Endommagé') bg-warning
                                    @else bg-danger @endif">
                                                    {{ $materiel->Etats }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted">
                                                Aucun matériel trouvé
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>


@include('include.footer')
