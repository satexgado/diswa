@extends('layouts.interface')
@section('title','Bilan'.' '.$data['mois'][$data['selected_month']].' '.$data['selected_year'])
@section('content')
<div class="c-toolbar u-mb-medium">
    <h3 class="c-toolbar__title has-divider">Bilan </h3>
    <h5 class="c-toolbar__meta u-mr-auto">{{$data['mois'][$data['selected_month']]}}  {{$data['selected_year']}}</h5>
    <form action="{{Request::fullUrl()}}" method="GET" class="u-width-25 u-flex pull-right">
            {!!  Form::select("mois",$data['mois'],$data['selected_month'],['class' => 'c-input']) !!}
            <select id="annee" name="annee" class="c-input" style="margin-right: 5px; margin-left: 5px">
                @foreach( range( 2018 , date("Y")+1) as $i)
                    <option value="{{$i}}" {{$i == $data['selected_year']  ? ' selected="selected"' : ''}}>{{$i}}</option>
                @endforeach
            </select>
            <button class="c-btn c-btn--success" style="height: 100%; margin-left: 5px; text-overflow: unset;" type="submit">
                <span class="c-field__icon">
                    <i class="fa fa-search"></i> 
                </span>
            </button>
    </form>
</div>
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-6 col-lg-4">
                <div class="c-state">
                    <h3 class="c-state__title">Transports confirmer</h3>
                    <h4 class="c-state__number u-mb-zero">{{$data['transport_lieu']->where('confirmer', 1)->sum('total')}}</h4>
                    <div class="chart-wrapper px-0" style="height:90px;" height="70">
                        <canvas id="widgetCharttrans"></canvas>
                    </div> 
                    <span class="c-state__indicator">
                        <a href="{{route('transports.index', ['type' => 'confirmer', 'mois' => $data['selected_month'], 'annee' => $data['selected_year'] ]) }}">
                            <i class="fa fa-arrow-circle-o-right u-text-white"></i>
                        </a>
                    </span>
                </div><!-- // c-state -->
            
        </div>
        
        <div class="col-sm-6 col-lg-4">
                <div class="c-state c-state--success">
                    <h3 class="c-state__title">Locations confirmer</h3>
                    <h4 class="c-state__number u-mb-zero">{{$data['location_region']->where('confirmer', 1)->sum('total')}}</h4>
                    <div class="chart-wrapper px-0" style="height:90px;" height="70">
                        <canvas id="widgetChartloca"></canvas>
                    </div> 
                    <span class="c-state__indicator">
                        <a href="{{route('locations.index', ['type' => 'confirmer', 'mois' => $data['selected_month'], 'annee' => $data['selected_year']]) }}">
                            <i class="fa fa-arrow-circle-o-right u-text-white"></i>
                        </a>
                    </span>
                </div><!-- // c-state -->
        </div>

        <div class="col-sm-6 col-lg-4">
            <div class="c-state c-state--warning">
                <h3 class="c-state__title">Clients</h3>
                <h4 class="c-state__number u-mb-zero">{{$data['client_number']}}</h4>
                <div class="chart-wrapper px-0" style="height:90px;" height="70">
                    <canvas id="widgetChartclient"></canvas>
                </div> 
                <span class="c-state__indicator">
                    <a href="{{route('clients.index') }}">
                        <i class="fa fa-arrow-circle-o-right u-text-white"></i>
                    </a>
                </span> 
            </div><!-- // c-state -->
        </div>
    </div><!-- // .row -->
    <div class="row">
        <div class="col-md-12">
            <main>
                <h2 class="u-h3 u-mb-small" style="background-color: #0558dd; color: white; text-align: center; padding: .35rem;">LOCATION</h2>
                <div class="row u-mb-small">
                    <div class="c-card  u-text-small col-lg-6">
                        <div class="c-table-responsive@mobile">
                            <table class="c-table">

                                <caption class="c-table__title">
                                    Liste des locations
                                    <small>lieu</small>
                                </caption>

                                <thead class="c-table__head c-table__head--slim">
                                    <tr class="c-table__row">
                                        <th class="c-table__cell c-table__cell--head">Region de la location</th>
                                        <th class="c-table__cell c-table__cell--head">Nombre</th>
                                        <th class="c-table__cell c-table__cell--head">Taux de confirmation</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($data['location_region']->groupBy('region') as $key => $location )
                                    <tr class="c-table__row">
                                        <td class="c-table__cell" style="padding: 5px 0 5px 30px;">
                                            {{$key}}
                                        </td>

                                        <td class="c-table__cell" style="padding: 5px 0 5px 30px;">
                                            {{$location->sum('total')}}
                                        </td>

                                        <td class="c-table__cell" style="padding: 5px 0 5px 30px;">
                                            <div id="bar-1" class="bar-main-container azure">
                                                <div class="wrap">
                                                    <div class="bar-percentage" data-percentage="{{round(($location->where('confirmer', 1)->sum('total')/$location->sum('total'))*100,1)}}"></div>
                                                    <div class="bar-container">
                                                        <div class="bar"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                    @if($data['location_region']->count()==0)
                                    <tr>
                                        <td class="c-field__label text-center" colspan="3" style="font-size: 1rem;">Aucune donnée</td>
                                    </tr>                                    
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div> 
                    <div class="c-card  u-text-small col-lg-6">
                        <div class="c-table-responsive@mobile">
                            <table class="c-table">

                                <caption class="c-table__title">
                                    Liste des locations
                                    <small>vehicule</small>
                                </caption>

                                <thead class="c-table__head c-table__head--slim">
                                    <tr class="c-table__row">
                                        <th class="c-table__cell c-table__cell--head">Véhicule loué</th>
                                        <th class="c-table__cell c-table__cell--head">Nombre</th>
                                        <th class="c-table__cell c-table__cell--head">Taux de confirmation</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($data['location_vehicule'] as $location )
                                    <tr class="c-table__row">
                                        <td class="c-table__cell" style="padding: 5px 0 5px 30px;">
                                            {{$location->libelle}} ({{$location->modele}})
                                        </td>

                                        <td class="c-table__cell" style="padding: 5px 0 5px 30px;">
                                            {{$location->locations()->count()}}
                                        </td>

                                        <td class="c-table__cell" style="padding: 5px 0 5px 30px;">
                                            <div id="bar-1" class="bar-main-container azure">
                                                <div class="wrap">
                                                    <div class="bar-percentage" data-percentage="{{round(($location->locations()->where('confirmer', 1)->count()/$location->locations()->count())*100,1)}}"></div>
                                                    <div class="bar-container">
                                                        <div class="bar"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                    @if($data['location_vehicule']->count()==0)
                                    <tr>
                                        <td class="c-field__label text-center" colspan="3" style="font-size: 1rem;">Aucune donnée</td>
                                    </tr>
                                    
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div> 
                    @if($data['location_region']->count()>0)
                    <div class="c-card  u-text-small col-sm-12 col-lg-12">
                        <div class="u-width-100 u-mt-small u-p-small" style="border-style: solid; border-color: blue;border-radius: 25px; text-align: center; padding: .35rem;">
                            <b class="u-float-left">Total des entrées</b>
                            {{$data['location_region']->where('confirmer', 1)->sum('prix')}} FCFA
                            <div class="chart-wrapper px-0 u-float-right u-hidden-down@tablet" style="height:50px; top: -23px;position: relative;" height="40">
                                <canvas id="widgetChartlocaprix"></canvas>
                            </div> 
                        </div>
                    </div>
                    @endif
                </div>
                
                <h2 class="u-h3 u-mb-small" style="background-color: #0558dd; color: white; text-align: center; padding: .35rem;">TRANSPORT</h2>
                <div class="row u-mb-small">
                    <div class="c-card  u-text-small col-sm-12  col-lg-6">
                        <div class="c-table-responsive@mobile">
                            <table class="c-table">

                                <caption class="c-table__title">
                                    Liste des transports
                                </caption>

                                <thead class="c-table__head c-table__head--slim ">
                                    <tr class="c-table__row u-width-100">
                                        <th class="c-table__cell c-table__cell--head">Lieu du transport</th>
                                        <th class="c-table__cell c-table__cell--head">Nombre</th>
                                        <th class="c-table__cell c-table__cell--head">Taux de confirmation</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($data['transport_lieu']->groupBy('lieu') as $key => $transport )
                                    <tr class="c-table__row">
                                        <td class="c-table__cell" style="padding: 5px 0 5px 30px;">
                                            {{$key}}
                                        </td>

                                        <td class="c-table__cell" style="padding: 5px 0 5px 30px;">
                                            {{$transport->sum('total')}}
                                        </td>

                                        <td class="c-table__cell" style="padding: 5px 0 5px 30px;">
                                            <div id="bar-1" class="bar-main-container azure ">
                                                <div class="wrap">
                                                    <div class="bar-percentage" data-percentage="{{round(($transport->where('confirmer', 1)->sum('total')/$transport->sum('total'))*100,1)}}"></div>
                                                    <div class="bar-container">
                                                        <div class="bar"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                    @if($data['transport_lieu']->count()==0)
                                    <tr>
                                        <td class="c-field__label text-center" colspan="3" style="font-size: 1rem;">Aucune donnée</td>
                                    </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @if($data['transport_lieu']->count()>0)
                    <div class="c-card  u-text-small col-sm-12 col-lg-6">
                        <div class="u-width-100 u-flex u-justify-center u-pt-small ">
                            <div class="progress-circle large thin u-mr-large  u-text-center" data-value="100" data-text="{{$data['transport_type']->sum('total')}} transports"></div>
                            <div class="progress-circle large thin  u-mr-large green u-text-center" data-value="{{round(($data['transport_type']->where('type', 'seul')->sum('total')/$data['transport_type']->sum('total'))*100, 1)}}"
                            data-text="{{round(($data['transport_type']->where('type', 'seul')->sum('total')/$data['transport_type']->sum('total'))*100, 1)}}% &#10;Seul" ></div>
                            <div class="progress-circle large thin  red u-text-center" data-value="{{round(($data['transport_type']->where('type', 'covoiturage')->sum('total')/$data['transport_type']->sum('total'))*100, 1)}}"
                            data-text="{{round(($data['transport_type']->where('type', 'covoiturage')->sum('total')/$data['transport_type']->sum('total'))*100, 1)}}% &#10;Covoiturage" ></div>                      
                        </div>
                        <div class="u-width-100 u-mt-large u-p-small" style="border-style: solid; border-color: blue;border-radius: 25px; text-align: center; padding: .35rem;">
                            <b class="u-float-left">Total des entrées</b>
                            {{$data['transport_lieu']->where('confirmer', 1)->sum('prix')}} FCFA
                            <div class="chart-wrapper px-0 u-float-right u-hidden-down@tablet" style="height:50px; top: -13px;position: relative;" height="40">
                                <canvas id="widgetCharttransprix"></canvas>
                            </div> 
                        </div>
                    </div>
                    @endif
                </div>
            </main>
        </div>
    </div>
</div><!-- // .container -->
@endsection
@push('scripts')
<script src="{{ asset('vendor/charjs/Chart.bundle.min.js') }}"></script>
<script src="{{ asset('js/circle-bar.js') }}"></script>
<script>
     $('.bar-percentage[data-percentage]').each(function () {
        var progress = $(this);
        var percentage = Math.ceil($(this).attr('data-percentage'));
        $({countNum: 0}).animate({countNum: percentage}, {
            duration: 2000,
            easing:'linear',
            step: function() {
            // What todo on every count
            var pct = '';
            if(percentage == 0){
            pct = Math.floor(this.countNum) + '%';
            }else{
            pct = Math.floor(this.countNum+1) + '%';
            }
            progress.text(pct) && progress.siblings().children().css('width',pct);
            }
        });
    });

    var linechartOPT = {
        maintainAspectRatio: false,
            legend: {
                display: false
            },
            responsive: true,
            tooltips: {
                mode: 'index',
                titleFontSize: 12,
                titleFontColor: '#000',
                bodyFontColor: '#000',
                backgroundColor: '#fff',
                titleFontFamily: 'Montserrat',
                bodyFontFamily: 'Montserrat',
                cornerRadius: 3,
                intersect: false,
            },
            scales: {
                xAxes: [ {
                    gridLines: {
                        color: 'transparent',
                        zeroLineColor: 'transparent'
                    },
                    ticks: {
                        fontSize: 2,
                        fontColor: 'transparent'
                    }
                } ],
                yAxes: [ {
                    display:false,
                    ticks: {
                        display: false,
                    }
                } ]
            },
            title: {
                display: false,
            },
            elements: {
                line: {
                    borderWidth: 1
                },
                point: {
                    radius: 4,
                    hitRadius: 10,
                    hoverRadius: 4
                }
            }
    };
    var ctx = document.getElementById( "widgetCharttrans" );
    ctx.height = 150;
    var myChart = new Chart( ctx, {
        type: 'line',
        data: {
            labels: ['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Aout', 'Septembre', 'Octobre', 'Novembre', 'Decembre'],
            type: 'line',
            datasets: [ {
                data: [
                    @foreach($data['transport_chart'][0] as $chart)
                        {{$chart}} 
                        @if(!$loop->last)
                            ,
                        @endif
                    @endforeach
                ],
                label: 'Transports',
                backgroundColor: '#022f77',
                borderColor: 'rgba(255,255,255,.55)',
            }, ]
        },
        options: linechartOPT
    } );

    var ctx = document.getElementById( "widgetChartloca" );
    ctx.height = 150;
    var myChart = new Chart( ctx, {
        type: 'line',
        data: {
            labels: ['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Aout', 'Septembre', 'Octobre', 'Novembre', 'Decembre'],
            type: 'line',
            datasets: [ {
                data: [
                    @foreach($data['location_chart'][0] as $chart)
                        {{$chart}} 
                        @if(!$loop->last)
                            ,
                        @endif
                    @endforeach
                ],
                label: 'locations',
                backgroundColor: '#0558dd',
                borderColor: 'rgba(255,255,255,.55)',
            }, ]
        },
        options: linechartOPT
    } );

    var ctx = document.getElementById( "widgetChartclient" );
    ctx.height = 150;
    var myChart = new Chart( ctx, {
        type: 'line',
        data: {
            labels: ['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Aout', 'Septembre', 'Octobre', 'Novembre', 'Decembre'],
            type: 'line',
            datasets: [ {
                data: [
                    @foreach($data['client_chart'][0] as $chart)
                        {{$chart}} 
                        @if(!$loop->last)
                            ,
                        @endif
                    @endforeach
                ],
                label: 'clients',
                backgroundColor: '#26a4dc',
                borderColor: 'rgba(255,255,255,.55)',
            }, ]
        },
        options: linechartOPT
    } );

    var ctx = document.getElementById( "widgetCharttransprix" );
    ctx.height = 30;
    var myChart = new Chart( ctx, {
        type: 'line',
        data: {
            labels: ['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Aout', 'Septembre', 'Octobre', 'Novembre', 'Decembre'],
            type: 'line',
            datasets: [ {
                data: [
                    @foreach($data['transport_prix'][0] as $chart)
                        {{$chart}} 
                        @if(!$loop->last)
                            ,
                        @endif
                    @endforeach
                ],
                label: 'Entrées',
                backgroundColor: 'white',
                borderColor: 'blue',
                borderDash: [5, 5],
            }, ]
        },
        options: {
            maintainAspectRatio: false,
                legend: {
                    display: false
                },
                responsive: true,
                tooltips: {
                    enabled: false
                },
                scales: {
                    xAxes: [ {
                        gridLines: {
                            color: 'transparent',
                            zeroLineColor: 'transparent'
                        },
                        ticks: {
                            fontSize: 2,
                            fontColor: 'transparent'
                        }
                    } ],
                    yAxes: [ {
                        display:false,
                        ticks: {
                            display: false,
                        }
                    } ]
                },
                title: {
                    display: false,
                },
                elements: {
                    line: {
                        borderWidth: 1
                    },
                    point: {
                        radius: 4,
                        hitRadius: 10,
                        hoverRadius: 4
                    }
                }
    }
    } );

    var ctx = document.getElementById( "widgetChartlocaprix" );
    ctx.height = 30;
    var myChart = new Chart( ctx, {
        type: 'line',
        data: {
            labels: ['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Aout', 'Septembre', 'Octobre', 'Novembre', 'Decembre'],
            type: 'line',
            datasets: [ {
                data: [
                    @foreach($data['location_prix'][0] as $chart)
                        {{$chart}} 
                        @if(!$loop->last)
                            ,
                        @endif
                    @endforeach
                ],
                label: 'Entrées',
                backgroundColor: 'white',
                borderColor: 'blue',
                borderDash: [5, 5],
            }, ]
        },
        options:  {
            maintainAspectRatio: false,
                legend: {
                    display: false
                },
                responsive: true,
                tooltips: {
                    enabled: false
                },
                scales: {
                    xAxes: [ {
                        gridLines: {
                            color: 'transparent',
                            zeroLineColor: 'transparent'
                        },
                        ticks: {
                            fontSize: 2,
                            fontColor: 'transparent'
                        }
                    } ],
                    yAxes: [ {
                        display:false,
                        ticks: {
                            display: false,
                        }
                    } ]
                },
                title: {
                    display: false,
                },
                elements: {
                    line: {
                        borderWidth: 1
                    },
                    point: {
                        radius: 4,
                        hitRadius: 10,
                        hoverRadius: 4
                    }
                }
        }
    } );
</script>
@endpush