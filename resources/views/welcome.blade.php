<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Gestion Materiels</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no" />
    <link rel="icon" href="{{ asset('assets/img/kaiadmin/favicon.ico') }}" type="image/x-icon" />
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/plugins.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/kaiadmin.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assert/style.css') }}" />


</head>

<body>
    <!-- ELEMENT CIBLE POUR TSPARTICLES (fond animé) -->
    {{-- <div id="particles-js" aria-hidden="true"></div> --}}
    <img src="{{ asset('assets/img/kaiadmin/back.webp') }}" alt="navbar brand" class="background-image">
    {{-- <video autoplay muted loop class="background-video">
        <source src="video.mp4" type="video/mp4">
        Votre navigateur ne supporte pas les vidéos HTML5.
    </video> --}}

    <section id="wrapper">
        <div class="form">
            @error('email')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror

            <h1 id="head" style="color: white"><strong>Login</strong></h1>
            <hr>
            <form action="{{ route('connexion') }}" method="POST">
                @csrf
                <div><input type="text" id="name" placeholder="Email" name="email"></div>
                <div><input type="password" id="password" placeholder="password" name="password"></div>
                <hr>
                <div class="checkbox"><input type="checkbox" name="remember"><label style="color: white">Remember
                        me</label></div>
                <div class="Login"><input type="submit" value="Login"></div>
            </form>
        </div>
    </section>

    <!-- CDN (option la plus simple pour tester immédiatement) -->
    {{-- <script src="https://cdn.jsdelivr.net/npm/tsparticles@2/tsparticles.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            console.log('[debug] DOM chargé — initialisation tsParticles');
            if (!window.tsParticles && !window.tsparticles) {
                console.error('[debug] tsParticles non trouvé dans window');
                return;
            }

            // tsParticles expose parfois "tsParticles" ou "tsparticles" selon bundle
            const engine = window.tsParticles || window.tsparticles;

            // Configuration : personnalise ici
            const options = {
                fullScreen: {
                    enable: false
                }, // on utilise notre div, pas le fullscreen
                fpsLimit: 60,
                particles: {
                    number: {
                        value: 70,
                        density: {
                            enable: true,
                            value_area: 800
                        }
                    },
                    color: {
                        value: "#ffffff"
                    },
                    shape: {
                        type: "circle"
                    },
                    opacity: {
                        value: 0.8,
                        random: false
                    },
                    size: {
                        value: 3,
                        random: {
                            enable: true,
                            minimumValue: 1
                        }
                    },
                    links: {
                        enable: true,
                        distance: 120,
                        color: "#ffffff",
                        opacity: 0.25,
                        width: 1
                    },
                    move: {
                        enable: true,
                        speed: 1.5,
                        direction: "none",
                        random: false,
                        out_mode: "out",
                        attract: {
                            enable: false
                        }
                    }
                },
                interactivity: {
                    detectsOn: "canvas",
                    events: {
                        onhover: {
                            enable: true,
                            mode: "grab"
                        },
                        onclick: {
                            enable: true,
                            mode: "push"
                        },
                        resize: true
                    },
                    modes: {
                        grab: {
                            distance: 140,
                            links: {
                                opacity: 0.35
                            }
                        },
                        push: {
                            quantity: 4
                        }
                    }
                },
                detectRetina: true
            };

            // Charge dans notre div #particles-js
            // selon le bundle, la méthode peut être .load()
            const loadFn = engine.load || engine.loadFrom; // fallback
            if (typeof engine.load === 'function') {
                engine.load('particles-js', options)
                    .then(container => console.log('[debug] tsParticles chargé', container))
                    .catch(err => console.error('[debug] erreur tsParticles', err));
            } else if (typeof engine.loadFrom === 'function') {
                engine.loadFrom('particles-js', options)
                    .then(container => console.log('[debug] tsParticles chargé', container))
                    .catch(err => console.error('[debug] erreur tsParticles', err));
            } else {
                console.error('[debug] Méthode de chargement tsParticles introuvable sur engine', engine);
            }
        });
    </script> --}}
</body>

</html>
