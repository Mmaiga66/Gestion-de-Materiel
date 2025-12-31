<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Gestion Materiels</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
    <link rel="icon" href="{{ asset('assets/img/kaiadmin/favicon.ico') }}" type="image/x-icon" />
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/plugins.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/kaiadmin.min.css') }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">



</head>

<body>
    <div class="wrapper">

        <!-- Sidebar -->
        <div class="sidebar" data-background-color="dark">
            <div class="sidebar-logo">
                <!-- Logo Header -->
                <div class="logo-header" data-background-color="dark">
                    <a href="/home" class="logo">
                        <img src="{{ asset('assets/img/kaiadmin/icon_white.png') }}" alt="navbar brand"
                            class="navbar-brand" height="20">
                    </a>
                    <div class="nav-toggle">
                        <button class="btn btn-toggle toggle-sidebar">
                            <i class="gg-menu-right"></i>
                        </button>
                        <button class="btn btn-toggle sidenav-toggler">
                            <i class="gg-menu-left"></i>
                        </button>
                    </div>
                    <button class="topbar-toggler more">
                        <i class="gg-more-vertical-alt"></i>
                    </button>
                </div>
                <!-- End Logo Header -->
            </div>
            <div class="scroll-wrapper sidebar-wrapper scrollbar scrollbar-inner" style="position: relative;">
                <div class="sidebar-wrapper scrollbar scrollbar-inner scroll-content scroll-scrolly_visible"
                    style="height: auto; margin-bottom: 0px; margin-right: 0px; max-height: 442.4px;">
                    <div class="sidebar-content">
                        <ul class="nav nav-secondary">
                            <li class="nav-item">
                                <a href="/index" class="collapsed">
                                    <i class="fas fa-home"></i> Accueil
                                </a>

                            </li>
                            <li class="nav-section">
                                <span class="sidebar-mini-icon">
                                    <i class="fa fa-ellipsis-h"></i>
                                </span>
                                <h4 class="text-section">Composants</h4>
                            </li>

                            {{-- Type --}}
                            @role('admin|gestionnaire')
                                <li class="nav-item">
                                    <a href="/type" class="collapsed">
                                        <i class="fas fa-layer-group"></i>Type
                                    </a>
                                </li>
                            @endrole


                            {{-- CATEGORIE --}}
                            @role('admin|gestionnaire')
                                <li class="nav-item">
                                    <a href="/cat" class="collapsed">
                                        <i class="fas fa-layer-group"></i>Catégories
                                    </a>
                                </li>
                            @endrole

                            {{-- MATERIEL --}}
                            @role('admin|gestionnaire')
                                <li class="nav-item">
                                    <a href="/materiel" class="collapsed">
                                        <i class="fas fa-layer-group"></i>
                                        Matériels
                                    </a>
                                </li>
                            @endrole

                            {{-- Stock --}}

                            @role('admin|gestionnaire')
                                <li class="nav-item">
                                    <a href="/index_Stock" class="collapsed">
                                        <i class="fas fa-layer-group"></i>
                                        Stock
                                    </a>
                                </li>
                            @endrole

                            @role('admin|gestionnaire')
                                <li class="nav-item">
                                    <a href="/index_mouvement" class="collapsed">
                                        <i class="fas fa-layer-group"></i>
                                        Stock Mouvement
                                    </a>
                                </li>
                            @endrole



                            {{-- Affectations --}}
                            @role('admin|gestionnaire')
                                <li class="nav-item">
                                    <a href="/affect" class="collapsed">
                                        <i class="fas fa-layer-group"></i>
                                        Affectations
                                    </a>
                                </li>
                            @endrole
                            @role('admin|gestionnaire')
                                <li class="nav-item">
                                    <a href="/retour" class="collapsed">
                                        <i class="fas fa-layer-group"></i>
                                        Retour d'affectations
                                    </a>
                                </li>
                            @endrole
                            {{-- Demandes --}}
                            <li class="nav-item">
                                <a href="/dem" class="collapsed">
                                    <i class="fas fa-layer-group"></i>
                                    Demandes
                                </a>
                            </li>

                            {{-- Employers --}}
                            {{-- @role('admin')
                                <li class="nav-item">
                                    <a href="/employer" class="collapsed">
                                        <i class="fas fa-layer-group"></i>
                                        Employés
                                    </a>
                                </li>
                            @endrole --}}
                            {{-- Utilisateur --}}
                            @role('admin')
                                <li class="nav-item">
                                    <a href="/users" class="collapsed">
                                        <i class="fas fa-layer-group"></i>
                                        Utilisateurs
                                    </a>
                                </li>
                            @endrole
                            @role('admin')
                                <li class="nav-item">
                                    <a href="/hist" class="collapsed">
                                        <i class="fas fa-layer-group"></i>
                                        Historiques d'affectation
                                    </a>
                                </li>
                            @endrole
                            @role('admin')
                                <li class="nav-item">
                                    <a href="/historiques-retour" class="collapsed">
                                        <i class="fas fa-layer-group"></i>
                                        Historiques de retour
                                    </a>
                                </li>
                            @endrole

                            {{-- Rapport --}}
                            @role('admin')
                                {{-- <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#">
                                        📊 Rapports
                                    </a>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="{{ route('rapport.stock') }}">Rapport Stock</a>
                                        </li>
                                        <li><a class="dropdown-item" href="{{ route('rapport.materiel') }}">Rapport
                                                Matériel</a></li>
                                        <li><a class="dropdown-item" href="{{ route('rapport.affectation') }}">Rapport
                                                Affectation</a></li>
                                    </ul>
                                </li> --}}
                                <li class="nav-item">
                                    <a data-bs-toggle="collapse" href="#charts">
                                        <i class="far fa-chart-bar"></i>
                                        <p> 📊 MenuRapports</p>
                                        <span class="caret"></span>
                                    </a>
                                    <div class="collapse" id="charts">
                                        <ul class="nav nav-collapse">
                                            <li>
                                                <a href="{{ route('rapport.stock') }}">
                                                    <span class="sub-item">Rapport Stock</span>
                                                </a>
                                            </li>
                                            {{-- <li>
                                                <a href="{{ route('rapport.materiel') }}">
                                                    <span class="sub-item">Rapport Materiel</span>
                                                </a>
                                            </li> --}}
                                            <li>
                                                <a href="{{ route('rapport.affectation') }}">
                                                    <span class="sub-item">Rapport Affectation</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                            @endrole
                            {{-- Deconnexion --}}
                            <li class="nav-item">
                                <a href="/logout" class="collapsed">
                                    <i class="fas fa-layer-group"></i>
                                    Déconnexion
                                </a>
                            </li>

                        </ul>
                    </div>
                </div>

            </div>
        </div>
        <!-- End Sidebar -->

        <div class="main-panel">
            <!-- Header -->
            <div class="main-header">
                <div class="main-header-logo">
                    <!-- Logo Header -->
                    <div class="logo-header" data-background-color="dark">
                        <a href="index.html" class="logo">
                            <img src="{{ asset('assets/img/kaiadmin/logo_light.svg') }}" alt="navbar brand"
                                class="navbar-brand" height="20">
                        </a>

                    </div>
                    <!-- End Logo Header -->
                </div>
                <!-- Navbar Header -->
                <nav class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom">
                    <div class="container-fluid">
                        {{-- <nav
                            class="navbar navbar-header-left navbar-expand-lg navbar-form nav-search p-0 d-none d-lg-flex">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <button type="submit" class="btn btn-search pe-1">
                                        <i class="fa fa-search search-icon">Recherche</i>
                                    </button>
                                </div>
                                <input type="text" placeholder="Search ..." class="form-control">
                            </div>
                        </nav> --}}
                        <ul class="navbar-nav topbar-nav ms-md-auto align-items-center">
                            <li class="nav-item topbar-user dropdown hidden-caret">
                                <a class="dropdown-toggle profile-pic" data-bs-toggle="dropdown" href="#"
                                    aria-expanded="false">
                                    <div class="avatar-sm">
                                        <img src="assets/img/kaiadmin/icon.png" alt="..."
                                            class="avatar-img rounded-circle">
                                    </div>
                                    <span class="profile-username">
                                        <span class="op-7">Hi,</span>
                                        <span class="fw-bold">{{ $utilsateur->name }}</span>
                                    </span>
                                </a>
                                <ul class="dropdown-menu dropdown-user animated fadeIn">
                                    <div class="scroll-wrapper dropdown-user-scroll scrollbar-outer"
                                        style="position: relative;">
                                        <div class="dropdown-user-scroll scrollbar-outer scroll-content"
                                            style="height: auto; margin-bottom: 0px; margin-right: 0px; max-height: 0px;">
                                            <li>
                                                <div class="user-box">
                                                    <div class="avatar-lg">
                                                        <img src="assets/img/kaiadmin/icon.png" alt="image profile"
                                                            class="avatar-img rounded">
                                                    </div>
                                                    <div class="u-text">
                                                        <h4>{{ $utilsateur->name }}</h4>
                                                        <p class="text-muted">{{ $utilsateur->email }}</p>
                                                    </div>
                                                </div>
                                            </li>
                                            <li>
                                                <button type="submit" class="btn btn-danger" href="/logout">
                                                    <a class="dropdown-item" href="/logout">Déconnexion</a></button>
                                            </li>
                                        </div>
                                        <div class="scroll-element scroll-x">
                                            <div class="scroll-element_outer">
                                                <div class="scroll-element_size"></div>
                                                <div class="scroll-element_track"></div>
                                                <div class="scroll-bar"></div>
                                            </div>
                                        </div>
                                        <div class="scroll-element scroll-y">
                                            <div class="scroll-element_outer">
                                                <div class="scroll-element_size"></div>
                                                <div class="scroll-element_track"></div>
                                                <div class="scroll-bar"></div>
                                            </div>
                                        </div>
                                    </div>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </nav>
                <!-- End Navbar -->
            </div>
            <!-- End Header -->
