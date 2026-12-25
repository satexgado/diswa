<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="description" content="Dashboard UI Kit">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:400,400i,600" rel="stylesheet">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title') | {{ config('app.name', 'Laravel') }}</title>

    <!-- Scripts -->
    <!--<script src="{{ asset('js/app.js') }}" defer></script>-->

    <!-- Fonts -->
    <link rel="dns-prefetch" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet" type="text/css">

    <!-- Styles -->
    <!-- <link href="{{ asset('css/app.css') }}" rel="stylesheet"> -->

    <!-- Favicon -->
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">

    <!-- Stylesheet -->
    <!-- Bootstrap -->
  <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
  <!-- Bootstrap -->
  <link href="{{ asset('css/animate.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/main.min.css') }}">
    <!-- <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/css/select2.min.css" rel="stylesheet" /> -->
    <link href="{{ asset('css/select2.css') }}" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/css/bootstrap-datepicker.min.css" />
    <link href="{{ asset('vendor/jquery-ui/jquery-ui.min.css') }}" rel="stylesheet">    
    <link href="{{ asset('css/newstyle.css') }}" rel="stylesheet" />
    <link href="{{ asset('css/circle-bar.css') }}" rel="stylesheet">

</head>
<body>
    <!--[if lte IE 9]>
        <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience and security.</p>
    <![endif]-->
    <header class="c-navbar">
        <a class="c-navbar__brand" href="{{route('home')}}">
            <img src="{{ asset('img/logo.png') }}" alt="Dashboard's Logo">
        </a>
        
        <!-- Navigation items that will be collapes and toggle in small viewports -->
        <nav class="c-nav collapse" id="main-nav">
            <ul class="c-nav__list">
                <li class="c-nav__item">
                    <a class="c-nav__link" href="{{route('vehicules.index')}}">Voitures</a>
                </li>
                <li class="c-nav__item">
                    <a class="c-nav__link" href="{{route('transports.index')}}">Transports</a>
                </li>
                <li class="c-nav__item">
                    <a class="c-nav__link" href="{{route('locations.index')}}">Locations</a>
                </li>
                <li class="c-nav__item">
                    <a class="c-nav__link" href="{{route('clients.index')}}">Clients</a>
                </li>
                @if(Auth::user()->checkRoles(['Administrateur','Super administrateur']))
                <li class="c-nav__item">
                    <a class="c-nav__link" href="{{route('agents.index')}}">Agents</a>
                </li>
                <li class="c-nav__item">
                    <a class="c-nav__link" href="{{route('journal.index')}}">Journal</a>
                </li>
                <li class="c-nav__item">
                    <a class="c-nav__link" href="{{route('bilan')}}">Bilan</a>
                </li>
                <li class="c-nav__item">
                    <a class="c-nav__link has-dropdown dropdown-toggle" id="dropdwonMenuSetting" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" href="#">
                        Configuration &nbsp; <i class="fa fa-arrow-down"></i>
                    </a>
                    <div class="c-dropdown__menu dropdown-menu dropdown-menu-right" aria-labelledby="dropdwonMenuSetting">
                        <a class="c-dropdown__item dropdown-item" href="{{route('config.lieu')}}" >Lieu</a>
                        <a class="c-dropdown__item dropdown-item" href="{{route('tarification.index')}}">Tarification des transports</a>
                    </div>
                </li>
                @endif
            </ul>
        </nav>
        <!-- // Navigation items  -->
        
        <div class="c-dropdown dropdown mydropdown">
            <a  class="c-avatar c-avatar--xsmall has-dropdown dropdown-toggle" href="#" id="dropdwonMenuAvatar" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <img class="c-avatar__img" src="{{ isset(Auth::user()->name) ?
											Storage::url(Auth::user()->name) 
											: asset('img/person-flat/512x512.png') }}" alt="User's Profile Picture">
               <span style="color: white;font-size: 13px; max-width: 320px"> &nbsp; {{ Auth::user()->personne->prenom }} {{ Auth::user()->personne->nom }} ({{ Auth::user()->role()->name }})</span> 
            </a>

            <div class="c-dropdown__menu dropdown-menu dropdown-menu-right" aria-labelledby="dropdwonMenuAvatar">
                <a class="c-dropdown__item dropdown-item" id="modifier-user" href="#">Modifier information</a>
                <a class="c-dropdown__item dropdown-item" id="modifier-pass" href="#" >Modifier mot de pass </a>
                <form action="{{route('logout')}}" method="post">
                    @csrf
                    <a class="c-dropdown__item dropdown-item" href="javascript:;" onclick="parentNode.submit();">Se déconnecter</a>
                </form>
            </div>
        </div>

        <button class="c-nav-toggle" type="button" data-toggle="collapse" data-target="#main-nav">
            <span class="c-nav-toggle__bar"></span>
            <span class="c-nav-toggle__bar"></span>
            <span class="c-nav-toggle__bar"></span>
        </button><!-- // .c-nav-toggle -->
    </header>
    @if (\Session::has('success'))
        <div class="alert alert-success">
            <ul>
                <li>{!! \Session::get('success') !!}</li>
            </ul>
        </div>
    @endif

    @foreach ($errors->all() as $error)
        <div class="alert alert-info">
            <ul>
                <li>{!! $error !!}</li>
            </ul>
        </div>
    @endforeach

    @yield('content')
    
    <div id="dialog-form" title="Modifier les informations">        
        <form method="POST" id="modifier_information" name="modifier_information"  action="{{route('agents.update', ['id' => Auth::user()->id ]) }}" enctype='multipart/form-data' aria-label="{{ __('Register') }}">
            @csrf
            {{ method_field('PUT') }}
            <div class="c-card u-p-medium u-text-small u-mb-small">
                <div class="row">
                    
                    <div class="col-md-6">
                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-25">Nom</dt>
                            <div class="c-field u-mb-small">
                                <input class="c-input" type="text" id="nom_first" name="nom"  value="{{ Auth::user()->personne->nom }}" placeholder="nom" required>
                                @if ($errors->has('nom'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('nom') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </dl>
                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-25">Prenom</dt>
                            <div class="c-field u-mb-small">
                                <input class="c-input" type="text" id="prenom_first" name="prenom"  value="{{ Auth::user()->personne->prenom }}" placeholder="prenom" required>
                                @if ($errors->has('prenom'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('prenom') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </dl>
                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-25">Email</dt>
                            <div class="c-field u-mb-small">
                                <input class="c-input" type="email" id="email_first" name="email"  value="{{ Auth::user()->personne->email }}" placeholder="nom@email.com" required>
                                @if ($errors->has('email'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('email') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </dl>
                        <dl class="u-flex u-pv-small">
                            <dt class="u-width-25">Telephone</dt>
                            <div class="c-field u-mb-small">
                                <input class="c-input input-phone" type="text" id="telephone_first" name="telephone"  value="{{ Auth::user()->personne->telephone }}" placeholder="telephone" required>
                                @if ($errors->has('telephone'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('telephone') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </dl>
                    </div>
                    <div class="col-md-6">
                        <dl class="u-flex u-pv-small">
                            <dt class="u-width-25">Avatar 
                                <small class="u-block u-text-mute">JPG, max. 500KB</small>
                            </dt>

                            <dd class="u-width-75" style="margin-left:35%">
                                <a class="c-avatar" href="#">
                                    <img class="c-avatar__img" src="{{isset(Auth::user()->name) ?
											Storage::url(Auth::user()->name) 
											: asset('img/person-flat/512x512.png') }}" alt="Edgar's Face" id="img_photo2">
                                </a>
                                <label for="img_imp2" class="c-field__label">Modifier Photo...</label>
                                <input id="img_imp2" name="photo" type='file' style="visibility:hidden;" accept="image/*" style="width:100%" >             
                            </dd>     
                        </dl>
                        <dl class="u-flex u-pv-small">
                            <dt class="u-width-25">adresse</dt>
                            <div class="c-field u-mb-small">
                                <textarea class="c-input" name="adresse" id="input6" cols="30" rows="6">{{ Auth::user()->personne->adresse }}</textarea>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <div id="password-form" title="Modifier le mot de pass">        
        <form method="POST" id="modifier_password" name="modifier_password"  action="{{route('agents.updatePass', ['id' => Auth::user()->id ]) }}" enctype='multipart/form-data' aria-label="{{ __('Register') }}">
            @csrf
            <div class="c-card u-p-medium u-text-small u-mb-small">
                <dl class="u-flex u-pv-small u-border-bottom">
                    <dt class="u-width-25">Ancien</dt>
                    <div class="c-field u-mb-small">
                        <input class="c-input" type="password"  name="old_password" id="old_password2" placeholder="mot de pass: chiffres, Lettres..." required>
                        @if ($errors->has('password'))
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $errors->first('password') }}</strong>
                            </span>
                        @endif
                    </div>
                </dl>
                <dl class="u-flex u-pv-small u-border-bottom">
                    <dt class="u-width-25">Nouveau</dt>
                    <div class="c-field u-mb-small">
                        <input class="c-input" type="password"  name="password" id="password2" placeholder="mot de pass: chiffres, Lettres..." required>
                        @if ($errors->has('password'))
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $errors->first('password') }}</strong>
                            </span>
                        @endif
                    </div>
                </dl>
                <dl class="u-flex u-pv-small">
                    <dt class="u-width-25">Confirmer</dt>
                    <div class="c-field u-mb-small">
                        <input class="c-input" type="password"  name="password_confirmation" id="password_confirmation2" placeholder="mot de pass: chiffres, Lettres...">
                    </div>
                </dl>
                <div class="alert alert-info d-none" id="nopass">
                    Mode de pass différent
                </div>
            </div>
        </form>
    </div>
    <script src="{{ asset('js/cleave.min.js') }}"></script>
    <script src="{{ asset('js/cleave-phone.sn.js') }}"></script>
    <script src="{{ asset('js/jquery-1.11.0.min.js') }}"></script>
    <script src="{{ asset('js/jquery-ui.min.js') }}"></script>
    <script>
        $jQ = jQuery.noConflict();
        function checkLength( o, min, max ) {
                if ( o.value.length > max || o.value.length < min ) {
                    return false;
                } else {
                    return true;
                }
        }
        $jQ(document).ready(  function() {
            var dialog, dialog2;

            var authToken = $('meta[name="csrf-token"]').attr('content');
            

            dialog = $jQ( "#dialog-form" ).dialog({
                autoOpen: false,
                height: "auto",
                width: 950,
                modal: true,
                buttons: [
                    {
                        text: "Modifier mes informations",
                        click: function() {
                            $jQ("#modifier_information").submit();
                        },
                        type: "submit",
                    },
                    {
                        text: "Annuler",
                        click: function() {
                            dialog.dialog( "close" );
                        },
                    }]
            });

            dialog2 = $jQ( "#password-form" ).dialog({
                autoOpen: false,
                height: "auto",
                width: 500,
                modal: true,
                buttons: [
                    {
                        text: "Modifier mot de pass",
                        click: function() {
                            var password2 = document.getElementById("password2")
                            , confirm_password2 = document.getElementById("password_confirmation2")
                               old_password2 = document.getElementById("old_password2");
                            var valid = true;

                            valid = valid && checkLength( password2, 6, 100 );
                            valid = valid && checkLength( old_password2, 6, 100 );

                            if(valid)
                            {
                                if(password2.value != confirm_password2.value) {
                                    $("#nopass").html("Mot de pass différent");
                                    $("#nopass").removeClass("d-none");
                                    setTimeout(function(){
                                        $("#nopass").addClass("d-none");
                                    }, 3000);
                                    return false;
                                }
                            } else{
                                $("#nopass").html("le mot de pass doit avoir 6 à 100 caractères");
                                $("#nopass").removeClass("d-none");
                                setTimeout(function(){
                                    $("#nopass").addClass("d-none");
                                }, 3000); 
                                return false;
                            }

                            $jQ("#modifier_password").submit();
                        },
                        type: "submit",
                    },
                    {
                        text: "Annuler",
                        click: function() {
                            dialog.dialog( "close" );
                        },
                    }]
            });
            $jQ( "#modifier-user" ).on( "click", function() {
                dialog.dialog( "open" );
            });

            $jQ( "#modifier-pass" ).on( "click", function() {
                dialog2.dialog( "open" );
            });
        } );
    </script>
    <script src="{{ asset('js/main.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/js/select2.min.js"></script>
    <script>
        var authToken = $('meta[name="csrf-token"]').attr('content');
        function readURL(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                
                reader.onload = function (e) {
                    $('#img_photo').attr('src', e.target.result);
                }            
                reader.readAsDataURL(input.files[0]);
            }
        }
        $("#img_imp").change(function(){
            readURL(this);
        });
        function readURL2(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                
                reader.onload = function (e) {
                    $('#img_photo2').attr('src', e.target.result);
                }            
                reader.readAsDataURL(input.files[0]);
            }
        }
        $("#img_imp2").change(function(){
            readURL2(this);
        });
        function setSelector(element,myurl,myplaceholder)
        {
            $(element).select2({
                language: "fr",
                ajax: {
                    url: myurl,
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                    return {
                        q: params.term, // search term
                        page: params.page,
                        _token: authToken,
                    };
                    },
                    processResults: function (data, params) {
                    // parse the results into the format expected by Select2
                    // since we are using custom formatting functions we do not need to
                    // alter the remote JSON data, except to indicate that infinite
                    // scrolling can be used
                    params.page = params.page || 1;

                    return {
                        results: data.items,
                        pagination: {
                        more: (params.page * 30) < data.total_count
                        }
                    };
                    },
                    cache: true
                },
                allowClear: true,
                placeholder: myplaceholder,
                escapeMarkup: function (markup) { return markup; }, // let our custom formatter work
                minimumInputLength: 1,
                templateResult: formatData,
                templateSelection: formatDataSelection
            });
        }

        function formatData (repo) {
            if(repo.loading)
            {
                return repo.text;
            }
            var markup = "<div class='select2-result-repository clearfix row'>" +
                "<div class='select2-result-repository__meta col-10'>" +
                "<div class='select2-result-repository__title'>" + repo.personne.prenom+' '+repo.personne.nom + "</div>";

            markup +=  "<div class='select2-result-repository__statistics row u-justify-center'>" +
                "<div class='select2-result-repository__forks'> " + repo.code + "&nbsp; |  &nbsp; </div>" +
                "<div class='select2-result-repository__stargazers'>" + repo.personne.type_piece + "  &nbsp; </div>" +
                "<div class='select2-result-repository__watchers'>" + repo.personne.numero_piece + "</div>" +
            "</div>" +"</div></div>";
            return markup;
        }

        function formatDataSelection (repo) {
            if(repo.code)
            {
                var affichage = repo.personne.prenom+' '+repo.personne.nom + '('+ repo.code +')';
            }
            return affichage || repo.text;
        } 
        
        $('.input-phone').toArray().forEach(function(field){

            new Cleave(field, {
                phone: true,
                phoneRegionCode: 'SN'
            });

        });
    </script>
    @stack('scripts')
</body>
</html>
