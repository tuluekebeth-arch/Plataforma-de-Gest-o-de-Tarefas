<!--<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth bg-black/90">
    <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title _msttexthash="124618" _msthash="0">{{ config('app.name', 'Laravel') }}</title>
    < Favicon->
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico">
     Bootstrap Icons->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet">
    Google fonts->
    <link href="https://fonts.googleapis.com/css?family=Merriweather+Sans:400,700" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Merriweather:400,300,300italic,400italic,700,700italic" rel="stylesheet" type="text/css">
     SimpleLightbox plugin CSS
    <link href="https://cdnjs.cloudflare.com/ajax/libs/SimpleLightbox/2.1.0/simpleLightbox.min.css" rel="stylesheet">
    Core theme CSS (includes Bootstrap)
    <link href="css/styles.css" rel="stylesheet">
     Vite 
    @vite(['resources/css/app.css', 'resources/js/app.js'])
<style>
.d-none {
display: none;
}
.invalid-feedback {
display: none;
}
.btn.disabled {
pointer-events: none;
opacity: 0.65;
}
</style></head>
<body id="page-top">
     Navigation
    <nav class="navbar navbar-expand-lg navbar-light fixed-top py-3" id="mainNav">
        <div class="container px-4 px-lg-5">
            <a class="navbar-brand" href="#page-top" _msttexthash="124618" _msthash="1">{{ config('app.name', 'Laravel') }}</a>
            <button class="navbar-toggler navbar-toggler-right collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Alternar navegação" _mstaria-label="320099" _msthash="2" _mstvisible="0"><span class="navbar-toggler-icon" _mstvisible="1"></span></button>
            <div class="navbar-collapse collapse" id="navbarResponsive">
                <ul class="navbar-nav ms-auto my-2 my-lg-0">
                    <li class="nav-item"><a class="nav-link" href="#about" _msttexthash="138983" _msthash="3">Sobre nós</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact" _msttexthash="117247" _msthash="6">Contatos</a></li>
                @auth
                    <a class="hover:text-primary-custom transition-colors" href="{{ route('dashboard') }}">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="hover:text-primary-custom transition-colors">Logout</button>
                    </form>
                @else
                    <a class="hover:text-primary-custom transition-colors" href="{{ route('login') }}">Login</a>
                    <a class="hover:text-primary-custom transition-colors" href="{{ route('register') }}">Inscreva-se</a>
                @endauth
                </ul>
            </div>
        </div>
    </nav>
     Masthead
    <header class="masthead">
        <div class="container px-4 px-lg-5 h-100">
            <div class="row gx-4 gx-lg-5 h-100 align-items-center justify-content-center text-center">
                <div class="col-lg-8 align-self-end">
                    <h1 class="text-white font-weight-bold" _msttexthash="124618" _msthash="8">Plataforma para a Gestão de Vagas e Testes em Empresas</h1>
                    <hr class="divider">
                </div>
                <div class="col-lg-8 align-self-baseline">
                    <p class="text-white-75 mb-5" _msttexthash="1606709" _msthash="9">O CDCI_Task ajuda você a organizar, acompanhar e concluir tarefas com eficiência e simplicidade.
                    </p>
                    <a class="btn btn-primary btn-xl" href="#about" _msttexthash="131469" _msthash="10">Saiba mais </a>
                </div>
            </div>
        </div>
    </header>
     About
    <section class="page-section bg-primary" id="about">
        <div class="container px-4 px-lg-5">
            <div class="row gx-4 gx-lg-5 justify-content-center">
                <div class="col-lg-8 text-center">
                    <h2 class="text-white mt-0" _msttexthash="642135" _msthash="11">Gerencie as suas próprias tarefas</h2>
                    <hr class="divider divider-light">
                    <p class="text-white-75 mb-4" _msttexthash="21081476" _msthash="12"><p style="text-align:left; color: #fff;"><strong>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Rem earum hic eaque similique corrupti nisi quasi nemo, nostrum voluptatum numquam eveniet voluptate odio sequi qui aliquid, fugiat aliquam explicabo ullam?</strong></p>

                    <ul style="color: #fff;">
                    <li>Lorem ipsum dolor sit amet consectetur adipisicing elit. Omnis quam eum, quaerat debitis iure, voluptas maiores atque asperiores quisquam accusamus illo impedit aliquid fuga recusandae dolorem! Eius temporibus dolores fugiat.</li>
                    <li>Lorem ipsum dolor sit amet consectetur adipisicing elit. Autem excepturi adipisci error magni deserunt reprehenderit sapiente eius porro inventore repellendus ut modi distinctio sequi esse ducimus ipsam minus, placeat libero.&nbsp;</li>
                    <li>Gerenciamento</li>
                    </ul>
                    
                    <p style="color: #fff;">&nbsp;<strong>Lorem ipsum dolor sit amet consectetur, adipisicing elit. At, voluptates. Odit fugit distinctio accusamus. Qui cupiditate aut doloremque minus fugit voluptatem deserunt mollitia quas, ipsum doloribus delectus illo est dignissimos!</strong></p>
                    
                    <ul style="color: #fff;">
                    <li>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Asperiores adipisci nobis minus facere molestiae provident! Expedita quia, et quae voluptatibus tempora est corporis. Dolorum numquam laborum quibusdam nisi delectus ab?</li>
                    </ul>
                    </p>
                    <a class="btn btn-light btn-xl" href="#services" _msttexthash="116961" _msthash="13">Começar!</a>
                </div>
            </div>
        </div>
    </section>
     Contact
    <section class="page-section" id="contact">
        <div class="container px-4 px-lg-5">
            <div class="row gx-4 gx-lg-5 justify-content-center">
                <div class="col-lg-8 col-xl-6 text-center">
                    <h2 class="mt-0" _msttexthash="474409" _msthash="41">Vamos entrar em contato!</h2>
                    <hr class="divider">
                    <p class="text-gray-500 mb-5" _msttexthash="8162622" _msthash="42">Pronto para começar? Envie-nos uma mensagem e entraremos em contato o mais breve possível!</p>
                </div>
            </div>
            <div class="row gx-4 gx-lg-5 justify-content-center mb-5">
                <div class="col-lg-6">
                     * * * * * * * * * * * * * * *
                     * * SB Forms Contact Form * *
                     * * * * * * * * * * * * * * *
                     This form is pre-integrated with SB Forms.
                     To make this form functional, sign up at
                     https://startbootstrap.com/solution/contact-forms
                     to get an API token!
                    <form id="contactForm" data-sb-form-api-token="API_TOKEN">
                         Name input
                        <div class="form-floating mb-3">
                            <input class="form-control" id="name" type="text" placeholder="Digite seu nome..." data-sb-validations="required" data-sb-can-submit="no" _mstplaceholder="274326" _msthash="43">
                            <label for="name" _msttexthash="208481" _msthash="44">Nome completo</label>
                            <div class="invalid-feedback" data-sb-feedback="name:required" _msttexthash="302380" _msthidden="1" _msthash="45">O nome é obrigatório.</div>
                        </div>
                         Email address input
                        <div class="form-floating mb-3">
                            <input class="form-control" id="email" type="email" placeholder="name@example.com" data-sb-validations="required,email" data-sb-can-submit="no" _mstplaceholder="299455" _msthash="46">
                            <label for="email" _msttexthash="441363" _msthash="47">Endereço eletrônico</label>
                            <div class="invalid-feedback" data-sb-feedback="email:required" _msttexthash="366314" _msthidden="1" _msthash="48">Um endereço de email é obrigatório.</div>
                            <div class="invalid-feedback" data-sb-feedback="email:email" _msttexthash="302874" _msthidden="1" _msthash="49">Email não válido.</div>
                        </div>
                         Phone number input
                        <div class="form-floating mb-3">
                            <input class="form-control" id="phone" type="tel" placeholder="(123) 456-7890" data-sb-validations="required" data-sb-can-submit="no" _mstplaceholder="111761" _msthash="50">
                            <label for="phone" _msttexthash="331981" _msthash="51">Número de telefone</label>
                            <div class="invalid-feedback" data-sb-feedback="phone:required" _msttexthash="554151" _msthidden="1" _msthash="52">O número de telefone é obrigatório.</div>
                        </div>
                         Message input
                        <div class="form-floating mb-3">
                            <textarea class="form-control" id="message" type="text" placeholder="Digite sua mensagem aqui..." style="height: 10rem" data-sb-validations="required" data-sb-can-submit="no" _mstplaceholder="508443" _msthash="53"></textarea>
                            <label for="message" _msttexthash="112177" _msthash="54">Mensagem</label>
                            <div class="invalid-feedback" data-sb-feedback="message:required" _msttexthash="400556" _msthidden="1" _msthash="55">A mensagem é obrigatória.</div>
                        </div>
                         Submit success message
                        
                         This is what your users will see when the form
                         has successfully submitted
                        <div class="d-none" id="submitSuccessMessage" _msthidden="2">
                            <div class="text-center mb-3" _msthidden="2">
                                <div class="fw-bolder" _msttexthash="640978" _msthidden="1" _msthash="56">Formulário enviado com sucesso!</div>
                            </div>
                        </div>
                         Submit error message
                        
                         This is what your users will see when there is
                         an error submitting the form
                        <div class="d-none" id="submitErrorMessage" _msthidden="1"><div class="text-center text-danger mb-3" _msttexthash="429572" _msthidden="1" _msthash="58">Erro ao enviar mensagem!</div></div>
                         Submit Button
                        <div class="d-grid"><button class="btn btn-primary btn-xl disabled" id="submitButton" type="submit" _msttexthash="76830" _msthash="59">Enviar</button></div>
                    </form>
                </div>
            </div>
            <div class="row gx-4 gx-lg-5 justify-content-center">
                <div class="col-lg-4 text-center mb-5 mb-lg-0">
                    <i class="bi-phone fs-2 mb-3 text-gray-500"></i>
                    <div _msttexthash="136890" _msthash="60">+244 926 338 133</div>
                </div>
            </div>
        </div>
    </section>
     Footer
    <footer class="bg-light py-5">
        <div class="container px-4 px-lg-5"><div class="small text-center text-gray-500" _msttexthash="713674" _msthash="61">Copyright © 2023 - {{ config('app.name', 'Laravel') }}.</div></div>
    </footer>
     Bootstrap core JS
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
     SimpleLightbox plugin JS
    <script src="https://cdnjs.cloudflare.com/ajax/libs/SimpleLightbox/2.1.0/simpleLightbox.min.js"></script>
     Core theme JS
    <script src="js/scripts.js"></script>
     * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *
     * *                               SB Forms JS                               * *
     * * Activate your form at https://startbootstrap.com/solution/contact-forms * *
     * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *
    <script src="https://cdn.startbootstrap.com/sb-forms-latest.js"></script>-->

    <!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Merriweather+Sans:400,700" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Merriweather:400,300,300italic,400italic,700,700italic" rel="stylesheet" type="text/css">

    <style>
        /* Estilização Baseada no seu CSS Personalizado */
        :root {
            --primary-custom: #7b2fff;
            --secondary-custom: #ff2d6f;
            --dark-bg: #0b0b0f;
        }

        body { 
            font-family: 'Merriweather', serif; 
            background-color: var(--dark-bg);
            color: #adb5bd;
        }

        h1, h2, h3, h4, h5, h6, .navbar-brand { 
            font-family: 'Merriweather Sans', sans-serif; 
            font-weight: 700;
        }

        /* Navbar */
        .navbar {
            background-color: rgba(0, 0, 0, 0.9) !important;
            backdrop-filter: blur(10px);
            transition: all 0.3s;
        }

        .nav-link {
            color: #adb5bd !important;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.1rem;
        }

        .nav-link:hover, .navbar-brand:hover {
            color: var(--secondary-custom) !important;
        }

        /* Masthead */
        .masthead {
            padding-top: 10rem;
            padding-bottom: 8rem;
            background: linear-gradient(to bottom, rgba(0,0,0,0.3) 0%, rgba(0,0,0,0.7) 100%), 
                        radial-gradient(circle at top left, var(--secondary-custom), var(--primary-custom), var(--dark-bg));
            background-size: cover;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .divider {
            height: 0.25rem;
            width: 3.25rem;
            background-color: var(--secondary-custom);
            margin: 1.5rem auto;
            border: none;
            opacity: 1;
        }

        /* Portfolio / Galeria */
        .portfolio-box {
            position: relative;
            display: block;
            overflow: hidden;
        }

        .portfolio-box img {
            transition: transform 0.5s ease;
        }

        .portfolio-box:hover img {
            transform: scale(1.1);
        }

        .portfolio-box-caption {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            top: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: rgba(123, 47, 255, 0.8); /* var(--primary-custom) com transparência */
            opacity: 0;
            transition: opacity 0.3s ease;
            text-align: center;
            color: white;
        }

        .portfolio-box:hover .portfolio-box-caption {
            opacity: 1;
        }

        /* Forms */
        .form-floating > .form-control {
            background-color: #1a1a1e;
            border-color: #333;
            color: white;
        }

        .form-floating > .form-control:focus {
            background-color: #1a1a1e;
            border-color: var(--primary-custom);
            color: white;
            box-shadow: none;
        }

        .btn-custom {
            background-color: var(--primary-custom);
            border: none;
            color: white;
            padding: 1.25rem 2.25rem;
            border-radius: 10rem;
            text-transform: uppercase;
            font-weight: 700;
            font-size: 0.85rem;
            transition: background-color 0.3s;
        }

        .btn-custom:hover {
            background-color: var(--secondary-custom);
            color: white;
        }

        .bg-primary-custom { background-color: var(--primary-custom); }
    </style>
</head>

<body id="page-top">

    <nav class="navbar navbar-expand-lg navbar-dark fixed-top py-3" id="mainNav">
        <div class="container px-4 px-lg-5">
            <a class="navbar-brand text-white" href="#page-top">{{ config('app.name', 'Laravel') }}</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarResponsive">
                <ul class="navbar-nav ms-auto my-2 my-lg-0">
                    <li class="nav-item"><a class="nav-link" href="#about">Sobre</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contacto</a></li>
                    @auth
                        <li class="nav-item"><a class="nav-link text-info" href="{{ route('dashboard') }}">Dashboard</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <header class="masthead text-center text-white">
        <div class="container px-4 px-lg-5">
            <div class="row gx-4 gx-lg-5 justify-content-center">
                <div class="col-lg-8">
                    <h1 class="display-4 fw-bold mb-4">Plataforma para a Gestão de Tarefas</h1>
                    <hr class="divider">
                    <p class="fs-5 text-white-75 mb-5">O CDCI_Task ajuda você a organizar, acompanhar e concluir tarefas com eficiência e simplicidade.</p>
                    <a class="btn btn-custom" href="#about">Saiba mais</a>
                </div>
            </div>
        </div>
    </header>

    <section class="page-section py-5 bg-primary-custom text-white" id="about">
        <div class="container px-4 px-lg-5 text-center">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h2 class="mt-0">Gerencie as suas próprias tarefas</h2>
                    <hr class="divider bg-white" style="background-color: white !important;">
                    <p class="text-white-75 mb-4">Lorem ipsum dolor sit amet consectetur adipisicing elit. Adipisci voluptatem culpa perspiciatis eaque necessitatibus magni, non odit porro hic fuga, dolor deleniti molestiae quos nesciunt a tempora consequuntur illo excepturi.
                    Lorem ipsum dolor sit amet consectetur, adipisicing elit. Impedit eaque vel ad ratione? Deserunt tempore eius harum odit voluptatum quasi perferendis excepturi hic recusandae, distinctio voluptate eligendi fuga commodi sapiente!
                    Lorem, ipsum dolor sit amet consectetur adipisicing elit. Laudantium, soluta at sequi magni ipsam sint expedita velit quod perferendis vero dicta aperiam earum hic dolorum libero. Tempora cum blanditiis cupiditate.
                    </p>
                    <a class="btn btn-light btn-xl rounded-pill px-4 py-3 fw-bold" href="{{ route('login') }}">Começar Agora!</a>
                </div>
            </div>
        </div>
    </section>

    

    <section class="page-section py-5" id="contact">
        <div class="container px-4 px-lg-5">
            <div class="row justify-content-center">
                <div class="col-lg-8 col-xl-6 text-center">
                    <h2 class="mt-0 text-white">Entre em Contacto</h2>
                    <hr class="divider">
                    <p class=" text-gray-500 mb-5">Pronto para começar o seu próximo projeto connosco?</p>
                </div>
            </div>
            <div class="row justify-content-center mb-5">
                <div class="col-lg-6">
                    <form id="contactForm">
                        <div class="form-floating mb-3">
                            <input class="form-control" id="name" type="text" placeholder="Nome">
                            <label for="name">Nome Completo</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input class="form-control" id="email" type="email" placeholder="nome@exemplo.com">
                            <label for="email">Email</label>
                        </div>
                        <div class="form-floating mb-3">
                            <textarea class="form-control" id="message" placeholder="Sua mensagem" style="height: 10rem"></textarea>
                            <label for="message">Mensagem</label>
                        </div>
                        <div class="d-grid"><button class="btn btn-custom" type="submit">Enviar Mensagem</button></div>
                    </form>
                </div>
            </div>
            <div class="text-center text-white">
                <i class="bi-phone fs-2 mb-3 d-block" style="color: var(--secondary-custom);"></i>
                <div>+244 926 338 133</div>
            </div>
        </div>
    </section>

    <footer class="bg-black py-5 border-top border-secondary">
        <div class="container px-4 px-lg-5 text-center text-gray-500 small">
            Copyright &copy; 2026 - {{ config('app.name', 'Laravel') }}
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
