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
        <div class="col-sm-6 col-lg-3">
            <a href="{{route('transports.index', ['type' => 'confirmer', 'mois' => $data['selected_month'] ]) }}">
                <div class="c-state">
                    <h3 class="c-state__title">Transports confirmés</h3>
                    <h4 class="c-state__number">{{$data['transport_lieu']->where('confirmer', 1)->count()}}</h4>
                    <div class="chart-wrapper px-0" style="height:70px;" height="70">
                        <canvas id="widgetChart2"></canvas>
                    </div>
                    @if($data['transport_change']>0)
                        <p class="c-state__status">Augmentation de {{$data['transport_change']}}%</p>
                        <span class="c-state__indicator">
                            <i class="fa fa-arrow-circle-o-up"></i>
                        </span>
                    @elseif($data['transport_change']<0)
                        <p class="c-state__status">Diminution de {{abs($data['transport_change'])}}%</p>
                        <span class="c-state__indicator">
                            <i class="fa fa-arrow-circle-o-down"></i>
                        </span>
                    @endif
                    
                </div><!-- // c-state -->
            </a>
        </div>
        
        <div class="col-sm-6 col-lg-3">
            <a href="{{route('locations.index', ['type' => 'confirmer']) }}">
                <div class="c-state c-state--success">
                    <h3 class="c-state__title">Locations confirmés</h3>
                    <h4 class="c-state__number">{{$data['location_region']->where('confirmer', 1)->count()}}</h4>
                    @if($data['location_change']>0)
                        <p class="c-state__status">Augmentation de {{$data['location_change']}}%</p>
                        <span class="c-state__indicator">
                            <i class="fa fa-arrow-circle-o-up"></i>
                        </span>
                    @elseif($data['location_change']<0)
                        <p class="c-state__status">Diminution de {{abs($data['location_change'])}}%</p>
                        <span class="c-state__indicator">
                            <i class="fa fa-arrow-circle-o-down"></i>
                        </span>
                    @endif
                </div><!-- // c-state -->
            </a>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="c-state c-state--warning">
                <h3 class="c-state__title">Clients Récurents</h3>
                <h4 class="c-state__number">{{$data['client_recurent']}}%</h4>
                @if($data['client_rec_change']>0)
                    <p class="c-state__status">Augmentation de {{$data['client_rec_change']}}%</p>
                    <span class="c-state__indicator">
                        <i class="fa fa-arrow-circle-o-up"></i>
                    </span>
                @elseif($data['client_rec_change']<0)
                    <p class="c-state__status">Diminution de {{abs($data['client_rec_change'])}}%</p>
                    <span class="c-state__indicator">
                        <i class="fa fa-arrow-circle-o-down"></i>
                    </span>
                @endif
            </div><!-- // c-state -->
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="c-state c-state--danger">
                <h3 class="c-state__title">Nouveaux Clients</h3>
                <h4 class="c-state__number">{{$data['client_number']}}</h4>
                @if($data['client_change']>0)
                    <p class="c-state__status">Augmentation de {{$data['client_change']}}%</p>
                    <span class="c-state__indicator">
                        <i class="fa fa-arrow-circle-o-up"></i>
                    </span>
                @elseif($data['client_change']<0)
                    <p class="c-state__status">Diminution de {{abs($data['client_change'])}}%</p>
                    <span class="c-state__indicator">
                        <i class="fa fa-arrow-circle-o-down"></i>
                    </span>
                @endif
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
                                            {{array_sum(array_column($location->toArray(), 'total'))}}
                                        </td>

                                        <td class="c-table__cell" style="padding: 5px 0 5px 30px;">
                                            <div id="bar-1" class="bar-main-container azure">
                                                <div class="wrap">
                                                    <div class="bar-percentage" data-percentage="{{($location->where('confirmer', 1)->count()/array_sum(array_column($location->toArray(), 'total'))*100)}}"></div>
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
                </div>
                
                <h2 class="u-h3 u-mb-small" style="background-color: #0558dd; color: white; text-align: center; padding: .35rem;">TRANSPORT</h2>
                <div class="row u-mb-small">
                    <div class="c-card  u-text-small  col-lg-6">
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
                                            {{array_sum(array_column($transport->toArray(), 'total'))}}
                                        </td>

                                        <td class="c-table__cell" style="padding: 5px 0 5px 30px;">
                                            <div id="bar-1" class="bar-main-container azure">
                                                <div class="wrap">
                                                    <div class="bar-percentage" data-percentage="{{($transport->where('confirmer', 1)->count()/array_sum(array_column($transport->toArray(), 'total'))*100)}}"></div>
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
                </div>
            </main>
        </div>
    </div>
</div><!-- // .container -->
@endsection
@push('scripts')
<script src="{{ asset('vendor/charjs/Chart.bundle.min.js') }}"></script>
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

    var ctx = document.getElementById( "widgetChart2" );
    ctx.height = 150;
    var myChart = new Chart( ctx, {
        type: 'line',
        data: {
            labels: ['January', 'February', 'March', 'April', 'May', 'June', 'July'],
            type: 'line',
            datasets: [ {
                data: [1, 18, 9, 17, 34, 22, 11],
                label: 'Dataset',
                backgroundColor: '#022f77',
                borderColor: 'rgba(255,255,255,.55)',
            }, ]
        },
        options: {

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
                        fontColor: 'transparent]'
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
                    tension: 0.00001,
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