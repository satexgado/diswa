<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Diswa travel</title>

    <!-- Bootstrap -->
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Bootstrap -->
    <link href="{{ asset('css/animate.css') }}" rel="stylesheet">

    <!-- Google Font Lato -->
    <link href='http://fonts.googleapis.com/css?family=Lato:400,700,900,400italic,700italic,900italic' rel='stylesheet'
        type='text/css'>
    <link rel="stylesheet" href="{{ asset('css/font-awesome.min.css') }}">

    <!-- Plugin Styles -->
    <link href="{{ asset('css/datepicker.css') }}" rel="stylesheet">

    <!-- Main Styles -->
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet">
    <!-- Available main styles: styles-red.css, styles-green.css -->

    <style>
        .code-client{
      display: none;
    }

    .input-daterange  .input-group-addon {
      width: auto !important;
    }

    .loadtest {
      position: relative;
    }
    
    .loadtest::after {
      background-color: rgba( 255, 255, 255, .8 );
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      height: 100%;
      width: 100%;
      display: flex;
      justify-content: center;
      align-items: center;
      color: blue;
    }

    .showcode-text:hover {
        color: red;
    }

    .loadtest:not(:required):before {
      content: '';
      display: block;
      position: absolute;
      font-size: 10px;
      width: 1em;
      height: 1em;
      top: 50%;
      z-index: 10000!important;
      left: 50%;
      margin-top: -0.5em;
      -webkit-animation: spinner 1500ms infinite linear;
      -moz-animation: spinner 1500ms infinite linear;
      -ms-animation: spinner 1500ms infinite linear;
      -o-animation: spinner 1500ms infinite linear;
      animation: spinner 1500ms infinite linear;
      border-radius: 0.5em;
      -webkit-box-shadow: #3498db 1.5em 0 0 0, #3498db 1.1em 1.1em 0 0, #3498db 0 1.5em 0 0, #3498db -1.1em 1.1em 0 0, rgba(0, 0, 0, 0.5) -1.5em 0 0 0, rgba(0, 0, 0, 0.5) -1.1em -1.1em 0 0, #3498db 0 -1.5em 0 0, #3498db 1.1em -1.1em 0 0;
      box-shadow: #3498db 1.5em 0 0 0, #3498db 1.1em 1.1em 0 0, #3498db 0 1.5em 0 0, #3498db -1.1em 1.1em 0 0, #3498db -1.5em 0 0 0, #3498db -1.1em -1.1em 0 0, #3498db 0 -1.5em 0 0, #3498db 1.1em -1.1em 0 0;
    }
    
    /* Animation */
    
    @-webkit-keyframes spinner {
      0% {
        -webkit-transform: rotate(0deg);
        -moz-transform: rotate(0deg);
        -ms-transform: rotate(0deg);
        -o-transform: rotate(0deg);
        transform: rotate(0deg);
      }
      100% {
        -webkit-transform: rotate(360deg);
        -moz-transform: rotate(360deg);
        -ms-transform: rotate(360deg);
        -o-transform: rotate(360deg);
        transform: rotate(360deg);
      }
    }
    @-moz-keyframes spinner {
      0% {
        -webkit-transform: rotate(0deg);
        -moz-transform: rotate(0deg);
        -ms-transform: rotate(0deg);
        -o-transform: rotate(0deg);
        transform: rotate(0deg);
      }
      100% {
        -webkit-transform: rotate(360deg);
        -moz-transform: rotate(360deg);
        -ms-transform: rotate(360deg);
        -o-transform: rotate(360deg);
        transform: rotate(360deg);
      }
    }
    @-o-keyframes spinner {
      0% {
        -webkit-transform: rotate(0deg);
        -moz-transform: rotate(0deg);
        -ms-transform: rotate(0deg);
        -o-transform: rotate(0deg);
        transform: rotate(0deg);
      }
      100% {
        -webkit-transform: rotate(360deg);
        -moz-transform: rotate(360deg);
        -ms-transform: rotate(360deg);
        -o-transform: rotate(360deg);
        transform: rotate(360deg);
      }
    }
    @keyframes spinner {
      0% {
        -webkit-transform: rotate(0deg);
        -moz-transform: rotate(0deg);
        -ms-transform: rotate(0deg);
        -o-transform: rotate(0deg);
        transform: rotate(0deg);
      }
      100% {
        -webkit-transform: rotate(360deg);
        -moz-transform: rotate(360deg);
        -ms-transform: rotate(360deg);
        -o-transform: rotate(360deg);
        transform: rotate(360deg);
      }
    }
  
  </style>
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <link href="css/ie8fix.css" rel="stylesheet">
    <link href='http://fonts.googleapis.com/css?family=Lato:400' rel='stylesheet' type='text/css'>
    <link href='http://fonts.googleapis.com/css?family=Lato:700' rel='stylesheet' type='text/css'>
    <link href='http://fonts.googleapis.com/css?family=Lato:900' rel='stylesheet' type='text/css'>
    <![endif]-->

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/css/bootstrap-datepicker.min.css" />
    <!-- Fav and touch icons -->
    <link rel="apple-touch-icon-precomposed" sizes="144x144" href="{{ asset('img/ico/apple-touch-icon-144-precomposed.png') }}">
    <link rel="apple-touch-icon-precomposed" sizes="114x114" href="{{ asset('img/ico/apple-touch-icon-114-precomposed.png') }}">
    <link rel="apple-touch-icon-precomposed" sizes="72x72" href="{{ asset('img/ico/apple-touch-icon-72-precomposed.png') }}">
    <link rel="apple-touch-icon-precomposed" href="{{ asset('img/ico/apple-touch-icon-57-precomposed.png') }}">
    <link rel="shortcut icon" href="{{ asset('img/ico/favicon.png') }}">

</head>

<body id="top" data-spy="scroll" data-target=".navbar" data-offset="260">

    <!-- Header start -->
    <header data-spy="affix" data-offset-top="39" data-offset-bottom="0" class="large">

        <div class="row container box">
            <div class="col-md-5">
                <!-- Logo start -->
                <div class="brand">
                    <h1><a class="scroll-to" href="#top"><img class="img-responsive" src="{{ asset('img/logo.gif') }}"
                                alt="Car|Rental"></a></h1>
                </div>
                <!-- Logo end -->
            </div>

            <div class="col-md-7">
                <div class="pull-right">
                    <div class="header-info pull-right">
                        <div class="contact pull-left">CONTACT: (+221) 33 800 00 00</div>
                        <!-- Language Switch start -->
                        <div class="language-switch pull-right">
                            <div class="dropdown">
                                <a data-toggle="dropdown" href="#" id="language-switch-dropdown">{{ __('Language') }}<i
                                        class="fa fa-chevron-square-down"></i></a>
                                <ul class="dropdown-menu" role="menu" aria-labelledby="language-switch-dropdown">
                                    <li><a href="{{route('mainpage',['lang' => 'en'])}}"><img src="{{ asset('img/flags/United-Kingdom.png') }}"
                                                alt="usa"> English</a></li>
                                    <li><a href="{{route('mainpage',['lang' => 'fr'])}}"><img src="{{ asset('img/flags/France.png') }}"
                                                alt="france"> Français</a></li>
                                </ul>
                            </div>
                        </div>
                        <!-- Language Switch end -->
                    </div>
                </div>

                <div class="clearfix"></div>

                <!-- start navigation -->
                <nav class="navbar navbar-default" role="navigation">
                    <div class="container-fluid">
                        <!-- Toggle get grouped for better mobile display -->
                        <div class="navbar-header">
                            <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1">
                                <span class="sr-only">Toggle navigation</span>
                                <span class="icon-bar"></span>
                                <span class="icon-bar"></span>
                                <span class="icon-bar"></span>
                            </button>
                            <a class="navbar-brand scroll-to" href="#top"><img class="img-responsive" src="{{ asset('img/logo.gif') }}"
                                    alt="Car|Rental"></a>
                        </div>
                        <!-- Collect the nav links, for toggling -->
                        <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
                            <!-- Nav-Links start -->
                            <ul class="nav navbar-nav navbar-right">
                                <li class="active"><a href="#" class="scroll-to">{{ __('Accueil') }}</a></li>
                                <li><a href="#services" class="scroll-to">{{ __('Services') }}</a></li>
                                <li><a href="#vehicles" class="scroll-to">{{ __('Rental') }}</a></li>
                                <li><a href="#contact" class="scroll-to">{{ __('Contact') }}</a></li>
                                <li><a href="{{route('login')}}" class="scroll-to">{{ __('Login') }}</a></li>
                            </ul>
                            <!-- Nav-Links end -->
                        </div>
                    </div>
                </nav>
                <!-- end navigation -->
            </div>
        </div>

    </header>
    <!-- Header end -->



    <!-- Teaser start -->
    <section id="teaser">
        <div class="container">
            <div class="row">
                <div class="col-md-6 col-xs-12 pull-right">
                    <div id="carousel-example-generic" class="carousel slide" data-ride="carousel">
                        <!-- Wrapper for slides start -->
                        <div class="carousel-inner">
                            <div class="item active">
                                <h1 class="title">Transport Dakar / AIBD à partir de 8000 FCFA
                                    <span class="subtitle">J'en profite dès maintenant</span></h1>
                                <div class="car-img">
                                    <img src="{{ asset('img/car1.png') }}" class="img-responsive" alt="car1">
                                </div>
                            </div>
                            <div class="item">
                                <h1 class="title">des remises sur toutes les locations
                                    <span class="subtitle">Je reserve dès maintenant</span></h1>
                                <div class="car-img">
                                    <img src="{{ asset('img/car2.png') }}" class="img-responsive" alt="car1">
                                </div>
                            </div>
                        </div>
                        <!-- Wrapper for slides end -->

                        <!-- Slider Controls start -->
                        <a class="left carousel-control" href="#carousel-example-generic" data-slide="prev">
                            <span class="glyphicon glyphicon-chevron-left"></span>
                        </a>
                        <a class="right carousel-control" href="#carousel-example-generic" data-slide="next">
                            <span class="glyphicon glyphicon-chevron-right"></span>
                        </a>
                        <!-- Slider Controls end -->
                    </div>
                </div>
                <!--tabs-->
                <div class="panel">
                    <div class="panel-heading">
                        <ul class="nav nav-tabs">
                            <li class="active"><a href="#tabtrans" data-toggle="tab">{{ __('Transport') }}</a></li>
                            <li><a href="#tablocation" data-toggle="tab">{{ __('Rental') }} </a></li>
                        </ul>
                    </div>
                    <!--panel-body-->
                    <div class="panel-body">
                        <!--tab-content-->
                        <div class="tab-content">
                            <!--tabtrans-->
                            <div class="tab-pane fade in active" id="tabtrans">
                                <div class="col-md-5 col-xs-12">
                                    <div class="reservation-form-shadow">

                                        <form action="#" method="post" name="transport-select-form" id="transport-select-form">

                                            <div class="alert alert-danger hidden" id="transport-select-form-msg">
                                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                                                <strong>{{ __('Note') }}:</strong> {{ __('Please fill all requested
                                                information') }}!
                                            </div>

                                            <!-- Car select start -->
                                            <div class="styled-select-car" style="margin-bottom: 15px;">
                                                {!!  Form::select("depart-select",$data['depart'],null,[
                                                    'id' => 'depart-select',
                                                    'placeholder' =>  __('Starting point').':' 
                                                ]) !!}
                                            </div>
                                            <!-- Car select end -->

                                            <!-- Pick-up location start -->
                                            <div class="location" style="margin-bottom: 0;">
                                                <div class="input-group pick-up">
                                                    <div class="styled-select-car" style="margin-bottom: 15px;">
                                                        {!!  Form::select("arrivee-select",$data['arrivee'],null,[
                                                            'id' => 'arrivee-select',
                                                            'placeholder' =>  __('Arrival').':' 
                                                        ]) !!}
                                                    </div>

                                                </div>
                                                <!-- Pick-up location end -->

                                                <div style="color: #716d6e; font-weight: bold; margin: 10px 0; display: block;">
                                                    <legend>{{ __('Transport type') }}</legend>
                                                    <input type="radio" id="type_seul" onclick="maxTrans(4);" name="type_trans" value="seul"
                                                        checked>
                                                    <label for="type_seul">{{ __('Alone or accompanied') }}</label>
                                                    <input type="radio" id="type_acc" name="type_trans" onclick="maxTrans(100);" value="covoiturage">
                                                    <label for="type_acc">{{ __('Carpool') }}</label>
                                                    <div style="border: 2px solid #efe9e9;height: 40px;position: relative;margin-bottom: 0;">
                                                        <input type="number" min="1" style="padding-left: 10px;width:100%;height: 36px;border-radius: 0;border: none;box-shadow: none;font-size: 18px;"
                                                            id="nombre-select" step="1" max="4" name="nombre-select" placeholder="{{ __('Passenger number') }}"
                                                            required>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Pick-up date/time start -->
                                            <div class="datetime pick-up">
                                                <div class="date pull-left">
                                                    <div class="input-group">
                                                        <span class="input-group-addon pixelfix"><span class="glyphicon glyphicon-calendar"></span>{{
                                                            __('As of') }}</span>
                                                        <input type="text" name="date-select" id="date-select" class="form-control datepicker"
                                                            placeholder="dd/mm/yyyy hh:mm">
                                                    </div>
                                                </div>

                                                <div class="clearfix"></div>
                                            </div>
                                            <!-- Pick-up date/time end -->


                                            <input style="margin-top: 0;" type="submit" class="submit" name="submit"
                                                value="{{ __('Book') }}" id="checkoutModalLabel2">
                                        </form>
                                    </div>
                                </div>
                            </div>



                            <!--tablocation-->
                            <div class="tab-pane fade in" id="tablocation">
                                <div class="col-md-5 col-xs-12 pull-left">
                                    <div class="reservation-form-shadow">

                                        <form action="#" method="post" name="car-select-form" id="car-select-form">

                                            <div class="alert alert-danger hidden" id="car-select-form-msg">
                                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                                                <strong>{{ __('Note') }}:</strong> {{ __('Please fill all requested
                                                information') }}!
                                            </div>

                                            <!-- Car select start -->
                                            <div class="styled-select-car">
                                                <select name="car-select" id="car-select">
                                                    <option value="">{{ __('Select a car') }}</option>
                                                    @foreach($vehicules as $vehicule)
                                                    <option data-id="{{$vehicule->id}}" data-price="{{$vehicule->prix}}"
                                                        value="{{ Storage::url($vehicule->image) }}">{{$vehicule->libelle}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <!-- Car select end -->

                                            <!-- Pick-up location start -->
                                            <div class="location">
                                                <div class="input-group pick-up">
                                                    <div class="styled-select-car">
                                                        {!!  Form::select("pick-up-location",$data['region'],null,[
                                                            'id' => 'pick-up-location',
                                                            'placeholder' =>  __('Region of the stay')
                                                        ]) !!}
                                                    </div>

                                                </div>
                                                <!-- Pick-up location end -->

                                                <div class="different-drop-off" href="#">NB:{{ __('The maximum period for the rent is 20 days') }}!</div>
                                            </div>



                                            <!-- Drop-off date/time start -->
                                            <div class="datetime drop-off">

                                                <div class="input-daterange input-group" id="datepicker">
                                                    <span class="input-group-addon pixelfix"><span class="glyphicon glyphicon-calendar"></span>
                                                    {{__('from')}}</span>
                                                    <input type="text" name="pick-up-date" id="pick-up-date" class="input-sm form-control"
                                                        name="from" placeholder="mm/dd/yyyy" />
                                                    <span class="input-group-addon pixelfix"><span class="glyphicon glyphicon-calendar"></span>
                                                    {{__('to')}}</span>
                                                    <input type="text" name="drop-off-date" id="drop-off-date" class="input-sm form-control"
                                                        name="to" placeholder="mm/dd/yyyy" />
                                                </div>

                                                <div class="clearfix"></div>
                                            </div>
                                            <!-- Drop-off date/time end -->

                                            <input type="submit" class="submit" name="submit" value="{{ __('Book') }}"
                                                id="checkoutModalLabel">
                                        </form>

                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <!--end panel body-->
        </div>
        <!--end tabs-->
        </div>
        </div>
    </section>
    <div class="arrow-down"></div>
    <!-- Teaser end -->



    <!-- Services start -->
    <section id="services" class="container">
        <div class="row">
            <div class="col-md-12 title">
                <h2>{{ __("Our Services")}}</h2>
                <span class="underline">&nbsp;</span>
            </div>

            <!-- Service Box start -->
            <div class="col-md-6">
                <div class="service-box wow fadeInLeft" data-wow-offset="100">
                    <div class="service-icon">+</div>
                    <h3 class="service-title">Transport</h3>
                    <div class="clearfix"></div>
                    <p class="service-content">Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed nonumy
                        eirmod tempor invidunt ut labore et dolore magnaed aliquyam erat, sed diam voluptua. At vero
                        eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren.</p>
                </div>
            </div>
            <!-- Service Box end -->

            <!-- Service Box start -->
            <div class="col-md-6">
                <div class="service-box wow fadeInRight" data-wow-offset="100">
                    <div class="service-icon">+</div>
                    <h3 class="service-title">Transport sur mesure</h3>
                    <div class="clearfix"></div>
                    <p class="service-content">Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed nonumy
                        eirmod tempor invidunt ut labore et dolore magnaed aliquyam erat, sed diam voluptua. At vero
                        eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren.</p>
                </div>
            </div>
            <!-- Service Box end -->

            <!-- Service Box start -->
            <div class="col-md-6">
                <div class="service-box wow fadeInLeft" data-wow-offset="100">
                    <div class="service-icon">+</div>
                    <h3 class="service-title">Location</h3>
                    <div class="clearfix"></div>
                    <p class="service-content">Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed nonumy
                        eirmod tempor invidunt ut labore et dolore magnaed aliquyam erat, sed diam voluptua. At vero
                        eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren.</p>
                </div>
            </div>
            <!-- Service Box end -->

            <!-- Service Box start -->
            <div class="col-md-6">
                <div class="service-box wow fadeInRight" data-wow-offset="100">
                    <div class="service-icon">+</div>
                    <h3 class="service-title">Location accompagnée</h3>
                    <div class="clearfix"></div>
                    <p class="service-content">Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed nonumy
                        eirmod tempor invidunt ut labore et dolore magnaed aliquyam erat, sed diam voluptua. At vero
                        eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren.</p>
                </div>
            </div>
            <!-- Service Box end -->

        </div>
    </section>
    <!-- Services end -->



    <!-- Newsletter start -->
    <section id="newsletter" class="wow slideInLeft" data-wow-offset="300">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="alert hidden" id="newsletter-form-msg"></div>
                </div>
                <div class="col-md-5 col-xs-12">
                    <h2 class="title">S'inscrire
                        <span class="subtitle">Pour recevoir nos offres promotionnelles</span></h2>
                </div>
                <div class="col-md-7">
                    <div class="newsletter-form pull-left">
                        <form action="#" method="post" name="newsletter-form" id="newsletter-form">
                            <div class="input-group">
                                <input type="email" name="newsletter-email" class="form-control" placeholder="Email">
                                <span class="input-group-btn">
                                    <input class="btn btn-default button" type="submit" value="s'inscrire">
                                </span>
                            </div>
                        </form>
                    </div>

                    <div class="clearfix"></div>
                </div>
            </div>
        </div>
    </section>
    <!-- Newsletter end -->



    <!-- Vehicles start -->
    <section id="vehicles" class="container">
        <div class="row">
            <div class="col-md-12">
                <h2 class="title wow fadeInDown" data-wow-offset="200">{{__('Our cars')}} - <span class="subtitle">
                {{__('Rents for every type of budget')}}</span></h2>
            </div>

            <!-- Vehicle nav start -->
            <div class="col-md-3 wow fadeInUp" data-wow-offset="100">
                <div id="vehicle-nav-container">
                    <ul class="vehicle-nav">
                        @foreach($vehicules as $vehicule)
                        <li @if ($loop->first)
                            class="active"
                            @endif
                            ><a href="#vehicle-{{$vehicule->id}}">{{$vehicule->libelle}}</a><span class="active">&nbsp;</span></li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <!-- Vehicle nav end -->

            @foreach($vehicules as $vehicule)
            <!-- Vehicle  data start -->
            <div class="vehicle-data" id="vehicle-{{$vehicule->id}}">
                <div class="col-md-6 wow fadeIn" data-wow-offset="100">
                    <div class="vehicle-img">
                        <img class="img-responsive" src="{{ Storage::url($vehicule->image) }}" alt="Vehicle">
                    </div>
                </div>
                <div class="col-md-3 wow fadeInUp" data-wow-offset="200">
                    <div class="vehicle-price">{{$vehicule->prix}} FCFA <span class="info">{{__('rent per day')}}</span></div>
                    <table class="table vehicle-features">
                        <tr>
                            <td>{{__('Reduction')}}</td>
                            <td>{{__('According to duration')}}</td>
                        </tr>
                        <tr>
                            <td>{{__('Model')}}</td>
                            <td>{{$vehicule->modele}}</td>
                        </tr>
                        <tr>
                            <td>{{__('Doors')}}</td>
                            <td>{{$vehicule->porte}}</td>
                        </tr>
                        <tr>
                            <td>{{__('Seats')}}</td>
                            <td>{{$vehicule->siege}}</td>
                        </tr>
                        <tr>
                            <td>{{__('Trunk volume')}} </td>
                            <td>{{$vehicule->volume}}</td>
                        </tr>
                        <tr>
                            <td>{{__('Gearbox')}}</td>
                            <td>{{__($vehicule->boite_vitesse)}}</td>
                        </tr>
                        <tr>
                            <td>Climatisation</td>
                            <td>{{__($vehicule->climatisation)}}</td>
                        </tr>

                    </table>
                    <a href="#teaser" class="reserve-button scroll-to"><span class="glyphicon glyphicon-calendar"></span>
                    {{__('Book')}}</a>
                </div>
            </div>
            <!-- Vehicle  data end -->
            @endforeach
        </div>
    </section>
    <!-- Vehicles end -->



    <!-- Information start -->
    <section id="information" class="container">

        <!-- Single photo start -->
        <div class="row wow fadeInLeft" data-wow-offset="100">
            <div class="col-md-6 col-xs-12 pull-right">
                <img src="{{ asset('img/info-img.jpg') }}" alt="Info Img" class="img-responsive">
            </div>
            <div class="col-md-6 pull-left">
                <h2 class="title">Qualité garantie</h2>
                <h3 class="subtitle">Lorem ipsum dolor sit amet, consetetur sadipscing elitr.</h3>
                Lorem ipsum dolor sit amet, consectetur adipisicing elit. Unde, vero voluptas delectus explicabo maxime
                ad qui incidunt! Saepe.
                Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed nonumy eirmod tempor invidunt ut labore et
                dolore magnaed aliquyam erat,
                sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren.
                </p>

            </div>
        </div>
        <!-- Single photo end -->

        <!-- Video start -->
        <div class="row wow fadeInRight" data-wow-offset="50">
            <div class="col-md-6">
                <div class="video">
                    <!-- Youtube iframe start -->
                    <iframe width="420" height="315" src="//www.youtube.com/embed/9_5pjZlWV3A?rel=0&autoplay=0"
                        allowfullscreen></iframe>
                    <!-- Youtube iframe end -->
                </div>
            </div>
            <div class="col-md-6">
                <h2 class="title">Des prestations à votre hauteur</h2>
                <h3 class="subtitle">You can also show youtube videos in this section!</h3>
                <p>Here is some dummy text. Lorem ipsum dolor sit amet, <span class="label label-default">This is an
                        labeled text snippet!</span>, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna
                    aliquyam erat, sed diam voluptua.</p>
                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Unde, vero voluptas delectus explicabo
                    maxime ad qui incidunt! no sea takimata sanctus est Lorem ipsum dolor sit amet.</p>
            </div>
        </div>
        <!-- Video end -->

    </section>
    <!-- Information end -->

    <!-- Contact start -->
    <section id="contact" class="container wow bounceInUp" data-wow-offset="50">
        <div class="row">
            <div class="col-md-12">
                <h2>Contact</h2>
            </div>
            <div class="col-md-4 col-xs-12 pull-right">
                <h4 class="contact-box-title">Service Client</h4>
                <div class="contact-box">
                    <img src="{{ asset('img/contact-box-img1.jpg') }}" alt="contact-img">
                    <div class="contact-box-name">conseiller client</div>
                    <div class="contact-box-phon"><span class="highlight">Téléphone:</span>(+221) 33 800 00 00</div>
                    <div class="contact-box-email"><span class="highlight">Email:</span> info@diswatravel.com</div>
                    <div class="clearfix"></div>
                </div>
                <div class="contact-box-border">&nbsp;</div>

                <div class="contact-box-divider">&nbsp;</div>
            </div>
            <div class="col-md-8 col-xs-12 pull-left">
                <p class="contact-info">Si vous avez des questions ou désirez des informations complémentaires ! <br>
                    <span class="address"><span class="highlight">Adresse:</span> Diswa Travel / villa N°34 / Dieuppeul
                        Dakar, Sénégal</span></p>
                <form action="#" method="post" id="contact-form" name="contact-form">

                    <div class="alert hidden" id="contact-form-msg"></div>

                    <div class="form-group">
                        <input type="text" class="form-control first-name text-field" name="first-name" placeholder="Nom:">
                        <input type="text" class="form-control last-name text-field" name="last-name" placeholder="Prénom:">
                        <div class="clearfix"></div>
                    </div>

                    <div class="form-group">
                        <input type="tel" class="form-control telephone text-field" name="telephone" placeholder="Telephone:">
                    </div>

                    <div class="form-group">
                        <input type="email" class="form-control email text-field" name="email" placeholder="Email:">
                    </div>

                    <div class="form-group">
                        <textarea class="form-control message" name="message" placeholder="Message:"></textarea>
                    </div>

                    <input type="submit" class="btn submit-message" name="submit-message" value="Envoyer">


                </form>
            </div>

        </div>
    </section>
    <!-- Contact end -->


    <a href="#" class="scrollup">ScrollUp</a>


    <!-- Footer start -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <ul class="footer-nav">
                        <li><a class="scroll-to" href="#top">Accueil</a></li>
                        <li><a class="scroll-to" href="#services">Services</a></li>
                        <li><a class="scroll-to" href="#vehicles">Location</a></li>
                        <li><a class="scroll-to" href="#contact">Contact</a></li>
                    </ul>
                    <div class="clearfix"></div>
                    <p class="copyright">©2018 Diswa Travel, tous droits réservés</p>
                </div>
            </div>
        </div>
    </footer>
    <!-- Footer end -->



    <!-- Checkout Modal Start -->
    <div class="modal fade checkoutModal" id="checkoutModal" tabindex="-1" role="dialog" aria-labelledby="checkoutModalLabel"
        aria-hidden="true" data-backdrop="static">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="#" method="post" id="checkout-form" name="checkout-form">
                    @csrf
                    <!-- Modal header start -->
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                        <h4 class="modal-title" id="myModalLabel">{{__('Complete your reservation')}}</h4>
                    </div>
                    <!-- Modal header end -->

                    <!-- Modal body start -->
                    <div class="modal-body">

                        <!-- Checkout Info start -->
                        <div class="checkout-info-box">
                            <h3><i class="fa fa-info-circle"></i> {{__('You will receive by email a customer number at the end of your reservation')}} </h3>
                            <p>{{__('For any modifications of your reservation please contact the customer service')}}.</p>
                        </div>
                        <!-- Checkout Info end -->

                        <!-- Checkout Rental Info start -->
                        <div class="checkout-vehicle-info">
                            <div class="location-date-info">
                                <h3>{{__('Date of the rental')}}</h3>
                                <div class="info-box">
                                    <span class="glyphicon glyphicon-calendar"></span>
                                    <h4 class="info-box-title">{{__('From')}}</h4>
                                    <p class="info-box-description"><span id="pick_up_date_ph"></span></p>
                                    <input type="hidden" name="pick_up" id="pick_up" value="">
                                </div>
                                <div class="info-box">
                                    <span class="glyphicon glyphicon-calendar"></span>
                                    <h4 class="info-box-title">{{__('To')}}</h4>
                                    <p class="info-box-description"><span id="drop_off_date_ph"></span></p>
                                    <input type="hidden" name="drop_off" id="drop_off" value="">
                                </div>
                                <div class="info-box">
                                    <span class="glyphicon glyphicon-map-marker"></span>
                                    <h4 class="info-box-title">{{__('In the region of')}} :</h4>
                                    <p class="info-box-description" id="pickup_location_ph"></p>
                                    <input type="hidden" name="pickup_location" id="pickup_location" value="">
                                </div>
                                <div class="info-box">
                                    <span class="glyphicon glyphicon glyphicon-usd"></span>
                                    <h4 class="info-box-title">{{__('Rental price')}} :</h4>
                                    <p class="info-box-description" id="prix_location_ph"></p>
                                    <input type="hidden" name="prix_location" id="prix_location" value="">
                                </div>

                            </div>

                            <div class="vehicle-info">
                                <h3>{{__('Car')}}: <span id="selected_car_ph"></span></h3> <a href="#vehicles" class="scroll-to">[
                                     {{__('Véhicle model')}}]</a>
                                <input type="hidden" name="selected_car" id="selected_car" value="">
                                <div class="clearfix"></div>
                                <div class="vehicle-image">
                                    <img class="img-responsive" id="selected_vehicle_image" src="{{ asset('img/vehicle1.jpg') }}"
                                        alt="Vehicle">
                                </div>
                            </div>

                            <div class="clearfix"></div>

                        </div>
                        <!-- Checkout Rental Info end -->

                        <hr>

                        <!-- Checkout Personal Info start -->
                        <div class="checkout-personal-info">'
                            <div class="alert alert-danger hidden" id="checkout-form-msg">
                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                                <strong>Note:</strong> {{__('Please fill all requested information')}}!
                            </div>
                            <h3>INFORMATION <a style="float: Right;text-decoration: underline;" onclick="showCodeClient();"
                                    class="showcode-text" href="#"> 
                                        <b class="no-code-client">{{__('ALREADY A CUSTOMER')}}</b> 
                                        <b class="code-client">{{__('NEW CUSTOMER')}}</b>                                         
                                    </a>
                            </h3>
                            <div class="form-group left code-client">
                                <label for="code-name">Code {{__('or')}} Email client:</label>
                                <input type="text" class="form-control input-code" name="code_name" id="code_name"
                                    >
                                <input type="hidden" class="form-control deja_2_client" name="deja_2_client" id="deja_2_client"
                                    value="non">
                            </div>
                            <div class="form-group left no-code-client">
                                <label for="first-name">{{__('First name')}}:</label>
                                <input type="text" class="form-control input-client" required name="first_name" id="first-name"
                                    placeholder="{{__('Enter your')}} {{__('First name')}}">
                            </div>
                            <div class="form-group right no-code-client">
                                <label for="last-name">{{__('Last name')}}:</label>
                                <input type="text" class="form-control input-client" required name="last_name" id="last-name"
                                    placeholder="{{__('Enter your')}} {{__('Last name')}}">
                            </div>
                            <div class="form-group left no-code-client">
                                <label for="phone-number">{{__('Phone number')}}:</label>
                                <input type="text" class="form-control input-client input-phone" required name="phone_number"
                                    id="phone-number" placeholder="{{__('Enter your')}} {{__('Phone number')}}r">
                            </div>
                            <div class="form-group right age no-code-client">
                                <label for="age">{{__('Type of ID')}}:</label>
                                <div class="styled-select-age">
                                    <select name="type_id" id="type_id" class="input-client" required>
                                        <option value="Passeport">Passeport</option>
                                        <option value="permis_conduire">{{__('Driver\'s licence')}}</option>
                                        <option value="CNI">{{__('National identity card')}}</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group left no-code-client">
                                <label for="phone-number">{{__('ID card number')}}:</label>
                                <input type="text" class="form-control input-client" required name="num_id" id="num-id"
                                    placeholder="{{__('ID card number')}}">
                            </div>
                            <div class="form-group right age no-code-client">
                                <label for="age">Age:</label>
                                <div class="styled-select-age">
                                    <select name="age" id="age" class="input-client" required>
                                        <option value="18">18</option>
                                        <option value="19">19</option>
                                        <option value="20">20</option>
                                        <option value="21">21</option>
                                        <option value="22">22</option>
                                        <option value="23">23</option>
                                        <option value="24">24</option>
                                        <option value="25">25</option>
                                        <option value="26">26</option>
                                        <option value="27">27</option>
                                        <option value="28">28</option>
                                        <option value="29">29</option>
                                        <option value="30">30</option>
                                        <option value="31">31</option>
                                        <option value="32">32</option>
                                        <option value="33">33</option>
                                        <option value="34">34</option>
                                        <option value="35">35</option>
                                        <option value="36">36</option>
                                        <option value="37">37</option>
                                        <option value="38">38</option>
                                        <option value="39">39</option>
                                        <option value="40">40</option>
                                        <option value="41">41</option>
                                        <option value="42">42</option>
                                        <option value="43">43</option>
                                        <option value="44">44</option>
                                        <option value="45">45</option>
                                        <option value="46">46</option>
                                        <option value="47">47</option>
                                        <option value="48">48</option>
                                        <option value="49">49</option>
                                        <option value="50">50</option>
                                        <option value="51">51</option>
                                        <option value="52">52</option>
                                        <option value="53">53</option>
                                        <option value="54">54</option>
                                        <option value="55">55</option>
                                        <option value="56">56</option>
                                        <option value="57">57</option>
                                        <option value="58">58</option>
                                        <option value="59">59</option>
                                        <option value="50">50</option>
                                        <option value="61">61</option>
                                        <option value="62">62</option>
                                        <option value="63">63</option>
                                        <option value="64">64</option>
                                        <option value="65">65</option>
                                        <option value="66">66</option>
                                        <option value="67">67</option>
                                        <option value="68">68</option>
                                        <option value="69">69</option>
                                        <option value="70">70</option>
                                        <option value="71">71</option>
                                        <option value="72">72</option>
                                        <option value="73">73</option>
                                        <option value="74">74</option>
                                        <option value="75">75</option>
                                        <option value="76">76</option>
                                        <option value="77">77</option>
                                        <option value="78">78</option>
                                        <option value="79">79</option>
                                        <option value="80">80</option>
                                        <option value="81">81</option>
                                        <option value="82">82</option>
                                        <option value="83">83</option>
                                        <option value="84">84</option>
                                        <option value="85">85</option>
                                        <option value="86">86</option>
                                        <option value="87">87</option>
                                        <option value="88">88</option>
                                        <option value="89">89</option>
                                        <option value="90">90</option>
                                        <option value="91">91</option>
                                        <option value="92">92</option>
                                        <option value="93">93</option>
                                        <option value="94">94</option>
                                        <option value="95">95</option>
                                        <option value="96">96</option>
                                        <option value="97">97</option>
                                        <option value="98">98</option>
                                        <option value="99">99</option>
                                        <option value="100">100</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group left no-code-client">
                                <label for="email-address">Email</label>
                                <input type="email" class="form-control input-client" required name="email_address" id="email-address"
                                    placeholder="{{__('Enter your')}} email">
                            </div>
                            <div class="form-group right no-code-client">
                                <label for="email-address-confirm">Confirmation Email</label>
                                <input type="email" class="form-control input-client" required name="email_address_confirm"
                                    id="email-address-confirm" placeholder="{{__('Confirm your')}} email">
                            </div>
                            <div class="clearfix"></div>
                        </div>
                        <!-- Checkout Personal Info end -->

                        <!-- Checkout Address Info start -->
                        <div class="checkout-address-info no-code-client">
                            <div class="form-group address">
                                <label for="address">Adresse</label>
                                <input type="text" class="form-control input-client" required name="address" id="address"
                                    placeholder="{{__('Enter your')}} {{__('Adresse')}}.">
                            </div>
                            <div class="form-group city">
                                <label for="city">{{__('City')}}</label>
                                <input type="text" class="form-control input-client" required name="city" id="city"
                                    placeholder="{{__('Enter your')}} {{__('City')}}">
                            </div>
                            <div class="clearfix"></div>
                        </div>
                        <!-- Checkout Address Info end -->

                    </div>
                    <!-- Modal body end -->

                    <!-- Modal footer start -->
                    <div class="modal-footer">
                        <span class="btn-border btn-gray">
                            <button type="button" class="btn btn-default btn-gray" data-dismiss="modal">{{__('Cancel')}}</button>
                        </span>
                        <span class="btn-border btn-yellow">
                            <button type="submit" class="btn btn-primary btn-yellow">{{__('Book')}}</button>
                        </span>
                    </div>
                    <!-- Modal footer end -->
                    <div class="loader-container">
                        <div class="loader"></div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Checkout Modal end -->

    <!-- Checkout Modal 2 Start -->
    <div class="modal fade checkoutModal" id="checkoutModal2" tabindex="-1" role="dialog" aria-labelledby="checkoutModalLabel2"
        aria-hidden="true" data-backdrop="static">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="#" method="post" id="checkout-2-form" name="checkout-2-form">
                    @csrf
                    <!-- Modal header start -->
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                        <h4 class="modal-title" id="myModalLabel">{{__('Complete your reservation')}}</h4>
                    </div>
                    <!-- Modal header end -->

                    <!-- Modal body start -->
                    <div class="modal-body">

                        <!-- Checkout Info start -->
                        <div class="checkout-info-box">
                            <h3><i class="fa fa-info-circle"></i> {{__('You will receive by email a customer number at the end of your reservation')}} </h3>
                            <p>{{__('For any modifications of your reservation please contact the customer service')}}.</p>
                        </div>
                        <!-- Checkout Info end -->

                        <!-- Checkout Rental Info start -->
                        <div class="checkout-vehicle-info">
                            <div class="location-date-info" style="max-width:100%; width:100%;">
                                <div class="col-md-6">
                                    <div class="info-box">
                                        <span class="glyphicon glyphicon-calendar"></span>
                                        <h4 class="info-box-title">{{__('Date of transport')}}</h4>
                                        <p class="info-box-description"><span id="pick_up_2_date_ph"></span></p>
                                        <input type="hidden" name="pick_up_2" id="pick_up_2" value="">
                                    </div>
                                    <div class="info-box">
                                        <span class="glyphicon glyphicon-map-marker"></span>
                                        <h4 class="info-box-title">{{__('For the ride')}} :</h4>
                                        <p class="info-box-description" id="pickup_2_location_ph"></p>
                                        <input type="hidden" name="pickup_2_location" id="pickup_2_location" value="">
                                        <input type="hidden" name="dropoff_2_location" id="dropoff_2_location" value="">
                                    </div>
                                    <div class="info-box">
                                        <span class="glyphicon glyphicon glyphicon-usd"></span>
                                        <h4 class="info-box-title">{{__('Transport price')}} :</h4>
                                        <p class="info-box-description" id="prix_transport_ph"></p>
                                        <input type="hidden" name="prix_transport" id="prix_transport" value="">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-box">
                                        <span class="glyphicon glyphicon-map-marker"></span>
                                        <h4 class="info-box-title">{{__('Transport mode')}} :</h4>
                                        <p class="info-box-description" id="type_location_ph"></p>
                                        <input type="hidden" name="type_location" id="type_location" value="">
                                    </div>
                                    <div class="info-box">
                                        <span class="glyphicon glyphicon-user"></span>
                                        <h4 class="info-box-title">{{__('Amount of people')}} :</h4>
                                        <p class="info-box-description" id="nombre_location_ph"></p>
                                        <input type="hidden" name="nombre_location" id="nombre_location" value="">
                                    </div>
                                </div>
                            </div>



                            <div class="clearfix"></div>

                        </div>
                        <!-- Checkout Rental Info end -->

                        <hr>

                        <!-- Checkout Personal Info start -->
                        <div class="checkout-personal-info">'
                            <div class="alert alert-danger hidden" id="checkout-2-form-msg">
                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                                <strong>Note:</strong> {{__('Please fill all requested information')}}!
                            </div>
                            <h3>INFORMATION <a style="float: Right;text-decoration: underline;" onclick="showCodeClient();"
                                class="showcode-text" href="#">
                                    <b class="no-code-client">{{__('ALREADY A CUSTOMER')}}</b> 
                                    <b class="code-client">{{__('NEW CUSTOMER')}}</b> 
                                </a>
                            </h3>
                            <div class="form-group left code-client">
                                <label for="code-name">Code {{__('or')}} Email:</label>
                                <input type="text" class="form-control input-code" name="code_name" id="code_name"
                                    >
                                <input type="hidden" class="form-control deja_2_client" name="deja_2_client" id="deja_2_client"
                                    value="non">
                            </div>
                            <div class="form-group left no-code-client">
                                <label for="first-name">{{__('First name')}}:</label>
                                <input type="text" class="form-control input-client" required name="first_name" id="first-name"
                                    placeholder="{{__('Enter your')}} {{__('First name')}}">
                            </div>
                            <div class="form-group right no-code-client">
                                <label for="last-name">{{__('Last name')}}:</label>
                                <input type="text" class="form-control input-client" required name="last_name" id="last-name"
                                    placeholder="{{__('Enter your')}} {{__('Last name')}}">
                            </div>
                            <div class="form-group left no-code-client">
                                <label for="phone-number">{{__('Phone number')}}:</label>
                                <input type="text" class="form-control input-client input-phone" required name="phone_number"
                                    id="phone-number" placeholder="{{__('Enter your')}} {{__('Phone number')}}">
                            </div>
                            <div class="form-group right age no-code-client">
                                <label for="age">{{__('Type of ID')}}:</label>
                                <div class="styled-select-age">
                                    <select name="type_id" id="type_id" class="input-client" required>
                                        <option value="Passeport">Passeport</option>
                                        <option value="permis_conduire">{{__('Driver\'s licence')}}</option>
                                        <option value="CNI">{{__('National identity card')}}</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group left no-code-client">
                            <label for="phone-number">{{__('ID card number')}}:</label>
                                <input type="text" class="form-control input-client" required name="num_id" id="num-id"
                                    placeholder="{{__('ID card number')}}">
                            </div>
                            <div class="form-group right age no-code-client">
                                <label for="age">Age:</label>
                                <div class="styled-select-age">
                                    <select name="age" id="age" class="input-client" required>
                                        <option value="18">18</option>
                                        <option value="19">19</option>
                                        <option value="20">20</option>
                                        <option value="21">21</option>
                                        <option value="22">22</option>
                                        <option value="23">23</option>
                                        <option value="24">24</option>
                                        <option value="25">25</option>
                                        <option value="26">26</option>
                                        <option value="27">27</option>
                                        <option value="28">28</option>
                                        <option value="29">29</option>
                                        <option value="30">30</option>
                                        <option value="31">31</option>
                                        <option value="32">32</option>
                                        <option value="33">33</option>
                                        <option value="34">34</option>
                                        <option value="35">35</option>
                                        <option value="36">36</option>
                                        <option value="37">37</option>
                                        <option value="38">38</option>
                                        <option value="39">39</option>
                                        <option value="40">40</option>
                                        <option value="41">41</option>
                                        <option value="42">42</option>
                                        <option value="43">43</option>
                                        <option value="44">44</option>
                                        <option value="45">45</option>
                                        <option value="46">46</option>
                                        <option value="47">47</option>
                                        <option value="48">48</option>
                                        <option value="49">49</option>
                                        <option value="50">50</option>
                                        <option value="51">51</option>
                                        <option value="52">52</option>
                                        <option value="53">53</option>
                                        <option value="54">54</option>
                                        <option value="55">55</option>
                                        <option value="56">56</option>
                                        <option value="57">57</option>
                                        <option value="58">58</option>
                                        <option value="59">59</option>
                                        <option value="50">50</option>
                                        <option value="61">61</option>
                                        <option value="62">62</option>
                                        <option value="63">63</option>
                                        <option value="64">64</option>
                                        <option value="65">65</option>
                                        <option value="66">66</option>
                                        <option value="67">67</option>
                                        <option value="68">68</option>
                                        <option value="69">69</option>
                                        <option value="70">70</option>
                                        <option value="71">71</option>
                                        <option value="72">72</option>
                                        <option value="73">73</option>
                                        <option value="74">74</option>
                                        <option value="75">75</option>
                                        <option value="76">76</option>
                                        <option value="77">77</option>
                                        <option value="78">78</option>
                                        <option value="79">79</option>
                                        <option value="80">80</option>
                                        <option value="81">81</option>
                                        <option value="82">82</option>
                                        <option value="83">83</option>
                                        <option value="84">84</option>
                                        <option value="85">85</option>
                                        <option value="86">86</option>
                                        <option value="87">87</option>
                                        <option value="88">88</option>
                                        <option value="89">89</option>
                                        <option value="90">90</option>
                                        <option value="91">91</option>
                                        <option value="92">92</option>
                                        <option value="93">93</option>
                                        <option value="94">94</option>
                                        <option value="95">95</option>
                                        <option value="96">96</option>
                                        <option value="97">97</option>
                                        <option value="98">98</option>
                                        <option value="99">99</option>
                                        <option value="100">100</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group left no-code-client">
                                <label for="email-address">Email</label>
                                <input type="email" class="form-control input-client" required name="email_address" id="email-address"
                                    placeholder="{{__('Enter your')}} {{__('Email')}}">
                            </div>
                            <div class="form-group right no-code-client">
                                <label for="email-address-confirm">Confirmation Email</label>
                                <input type="email" class="form-control input-client" required name="email_address_confirm"
                                    id="email-address-confirm" placeholder="{{__('Confirm your')}} {{__('Email')}}">
                            </div>
                            <div class="clearfix"></div>
                        </div>
                        <!-- Checkout Personal Info end -->

                        <!-- Checkout Address Info start -->
                        <div class="checkout-address-info no-code-client">
                            <div class="form-group address">
                                <label for="address">Adresse </label>
                                <input type="text" class="form-control input-client" required name="address" id="address"
                                    placeholder="{{__('Enter your')}} {{__('Adresse')}}.">
                            </div>
                            <div class="form-group city">
                                <label for="city">{{__('City')}}</label>
                                <input type="text" class="form-control input-client" required name="city" id="city"
                                    placeholder="{{__('Enter your')}} {{__('City')}}">
                            </div>
                            <div class="clearfix"></div>
                        </div>
                        <!-- Checkout Address Info end -->

                    </div>
                    <!-- Modal body end -->

                    <!-- Modal footer start -->
                    <div class="modal-footer">
                        <span class="btn-border btn-gray">
                            <button type="button" class="btn btn-default btn-gray" data-dismiss="modal">{{__('Cancel')}}</button>
                        </span>
                        <span class="btn-border btn-yellow">
                            <button type="submit" class="btn btn-primary btn-yellow">{{__('Book')}}</button>
                        </span>
                    </div>
                    <!-- Modal footer end -->
                    <div class="loader-container">
                        <div class="loader"></div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Checkout Modal 2 end -->

    <!-- Response Modal 2 Start -->
    <div class="modal fade checkoutModal" id="responseModal" tabindex="-1" role="dialog" aria-labelledby="responseModalLabel"
        aria-hidden="true" data-backdrop="static">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="#" method="post" id="checkout-2-form" name="checkout-2-form">
                    @csrf
                    <!-- Modal header start -->
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                        <h4 class="modal-title" id="myResponseModalLabel">Votre réservation à été prise en compte</h4>
                    </div>
                    <!-- Modal header end -->
                    <div>
                    <div class="modal-body">
                        <div class="alert alert-success " id="responseModal-msg">
                            <strong>Note:</strong> Votre  code client <strong>0000-0000-0000-0000</strong>. veuillez consulter vos mails!
                        </div>
                    </div>
                    
                    </div>
                    <div class="loader-container">
                        <div class="loader"></div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Reponse Modal  end -->

    <!-- Forgot Modal 2 Start -->
    <div class="modal fade checkoutModal" id="forgotCodeModal" tabindex="-1" role="dialog" aria-labelledby="forgotCodeModalLabel"
        aria-hidden="true" data-backdrop="static">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="#" method="post" id="forgot-form" name="forgot-form">
                    @csrf
                    <!-- Modal header start -->
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                        <h4 class="modal-title" id="myModalLabel">Recuperation du code client</h4>
                    </div>
                    <!-- Modal header end -->

                    <!-- Modal body start -->
                    <div class="modal-body">
                        <br>
                        <!-- Checkout Personal Info start -->
                        <div class="checkout-personal-info">'
                            <div class="form-group left">
                                <label for="email-address">Entrez votre addresse email</label>
                                <input type="email" class="form-control input-client" required name="email_address" id="email-address"
                                    placeholder="Enter your email address">
                            </div>
                            <div class="clearfix"></div>
                        </div>
                        <!-- Checkout Personal Info end -->
                    </div>
                    <!-- Modal body end -->

                    <!-- Modal footer start -->
                    <div class="modal-footer">
                        <span class="btn-border btn-gray">
                            <button type="button" class="btn btn-default btn-gray" data-dismiss="modal">Annuler</button>
                        </span>
                        <span class="btn-border btn-yellow">
                            <button type="submit" class="btn btn-primary btn-yellow">Récuperer</button>
                        </span>
                    </div>
                    <!-- Modal footer end -->
                    <div class="loader-container">
                        <div class="loader"></div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Forgot Modal  end -->

    <div class="loader-container">
        <div class="loader"></div>
    </div>
    <div class="alert alert-success" id="isSucces" role="alert" style="position: absolute;
            top: 50%;
            left: 50%;
            z-index: 100 !important;
            margin-top: -100px; 
            margin-left: -370px;  display:none; ">
        <span class="glyphicon glyphicon-check"></i>
            <strong>Note:</strong> La reservation à été effetuer un code client vous à été envoyé. veuillez consulter
            vos mails!
    </div>
    <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
    <script src="{{ asset('js/jquery-1.11.0.min.js') }}"></script>
    <!-- Include all compiled plugins (below), or include individual files as needed -->

    <!--Start Style Switcher (remove befor uploaded to Themeforest)-->
    <script src="{{ asset('js/style-switcher.js') }}"></script>
    <!--End Style Switcher (remove befor uploaded to Themeforest)-->

    <script src="{{ asset('js/jquery.autocomplete.min.js') }}"></script>
    <script src="{{ asset('js/jquery.placeholder.js') }}"></script>
    <script src="{{ asset('js/locations-autocomplete.js') }}"></script>
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/js/bootstrap-datepicker.js"></script>
    <script src="http://maps.google.com/maps/api/js?sensor=false&amp;language=en"></script>
    <script src="{{ asset('js/gmap3.min.js') }}"></script>
    <script src="{{ asset('js/cleave.min.js') }}"></script>
    <script src="{{ asset('js/cleave-phone.sn.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.bootstrapvalidator/0.5.3/js/bootstrapValidator.min.js"></script>
    <script src="{{ asset('js/lib/moment/moment.js') }}"></script>
    <script src="{{ asset('js/lib/moment/locale/fr.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/3.1.3/js/bootstrap-datetimepicker.min.js"></script>


    <!--[if !(gte IE 8)]><!-->
    <script src="{{ asset('js/wow.min.js') }}"></script>
    <script>
        var tarification = {!!$tarif!!};

        // Initialize WOW
        //-------------------------------------------------------------
        new WOW({
            mobile: false
        }).init();

        $('.input-code').toArray().forEach(function (field) {

            new Cleave(field, {
                delimiter: '-',
                blocks: [4, 4, 4, 4],
                uppercase: true
            });

        });

        var cleave2 = new Cleave('.input-phone', {
            phone: true,
            phoneRegionCode: 'SN'
        });

        var transport_save = "{{route('transports.reservation')}}";
        var location_save = "{{route('locations.reservation')}}";

    </script>
    <!--<![endif]-->

    <script src="{{ asset('js/custom.js') }}"></script>



</body>

</html>
