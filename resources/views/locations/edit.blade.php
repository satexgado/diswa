@extends('layouts.interface')
@section('title','Modifier locations')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <main>
                <br>
                <a href="{{ route('locations.show', ['id' => $locations->id]) }}">                
                    <div class="blockHead"><span class="blocktext">annuler la modification</span></div>
                </a>
                <form method="POST"  action="{{ route('locations.update', ['id' => $locations->id]) }}" enctype='multipart/form-data' aria-label="{{ __('Register') }}">
                    @csrf
                    {{ method_field('PUT') }}
                    <h2 class="u-h3 u-mb-small">Modifier la locations</h2>
                    <div class="c-card u-p-medium u-text-small u-mb-small">
                    <div class="row">
                        <div class="col-md-6">
                            <dl class="u-flex u-pv-small u-border-bottom">
                                <dt class="u-width-25">Véhicules</dt>
                                <div class="c-field u-mb-small">
                                    {!!  Form::select("vehicule",$vehicules,$locations->vehicule->id,['class' => 'c-input']) !!}
                                    @if ($errors->has('vehicule'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('vehicule') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </dl>

                            <dl class="u-flex u-pv-small">
                                <dt class="u-width-25">Date de début</dt>
                                <div class="c-field u-mb-small input-daterange">
                                    <input class="c-input" type="text" value="{{$locations->date_deb->format('d/m/Y')}}" name="date_deb" id="date_deb"  value="{{ old('date_deb') }}" placeholder="mm/dd/yyyy" required>
                                    @if ($errors->has('date_deb'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('date_deb') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </dl>

                            <dl class="u-flex u-pv-small">
                                <dt class="u-width-25">Code client</dt>
                                <div class="c-field u-mb-small">
                                    <select class="c-input input-code" name="code" id="inputtype">
                                        <option value="{{ $locations->client->id }}"> {{ $locations->client->personne->prenom }} {{ $locations->client->personne->nom }} ({{ $locations->client->code }}) </option>
                                    </select>                                        
                                    @if ($errors->has('code'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('code') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </dl>
                        </div>
                        <div class="col-md-6">
                            <dl class="u-flex u-pv-small u-border-bottom">
                                <dt class="u-width-25">Region</dt>
                                <div class="c-field u-mb-small">
                                    {!!  Form::select("region",$data['region'],$locations->region,['class' => 'c-input input-lieu']) !!}
                                    @if ($errors->has('arrivee'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('arrivee') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </dl>
                            <dl class="u-flex u-pv-small">
                                <dt class="u-width-25">Date de fin</dt>
                                <div class="c-field u-mb-small input-daterange">
                                    <input class="c-input" type="text" value="{{@$locations->date_fin->format('d/m/Y')}}"  name="date_fin" id="date_fin"  value="{{ old('date_fin') }}" placeholder="mm/dd/yyyy" required>
                                    @if ($errors->has('date_fin'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('date_fin') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </dl>
                            <dl class="u-flex u-pv-small">
                                <dt class="u-width-25">Prix de la location 
                                    <small class="u-block u-text-mute">FCFA</small>
                                </dt>
                                <div class="c-field u-mb-small">
                                    <input class="c-input" type="number"  value="{{@$locations->prix}}" id="input3" name="prix" placeholder="prix" required>
                                    @if ($errors->has('prix'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('prix') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </dl>
                        </div> 
                    </div>
                    <button class="c-btn c-btn--success c-btn--fullwidth" type="submit">Modifier la location</button>
                </form>
            </main>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script src="{{ asset('js/bootstrap.min.js') }}"></script>
<script src="{{ asset('js/lib/moment/moment.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/js/bootstrap-datepicker.js"></script>
<script>
     var cleave = new Cleave('.input-code', {
            delimiter: '-',
            blocks: [4, 4, 4, 4],
            uppercase: true
        });
        (function($){
        $.fn.datepicker.dates['fr'] = {
            days: ["Dimanche", "Lundi", "Mardi", "Mercredi", "Jeudi", "Vendredi", "Samedi", "Dimanche"],
                daysShort: ["Dim", "Lun", "Mar", "Mer", "Jeu", "Ven", "Sam", "Dim"],
                daysMin: ["di", "lu", "ma", "me", "je", "ve", "sa", "di"],
                months: ["Janvier", "Février", "Mars", "Avril", "Mai", "Juin", "Juillet", "Août", "Septembre", "Octobre", "Novembre", "Décembre"],
                monthsShort: ["Jan", "Fev", "Mar", "Avr", "Mai", "Jui", "Jul", "Aou", "Sep", "Oct", "Nov", "Dec"],
        today: "Aujourd'hui",
        monthsTitle: "Mois",
        clear: "Effacer",
        weekStart: 1,
        format: "dd/mm/yyyy"
        };
        }(jQuery));
        var date = moment()
        .add(2,'d') //replace 2 with number of days you want to add
        .toDate(); 

        $('.input-daterange').datepicker({startDate:date, language: 'fr'});
        $('#date_deb').on('hide', function () {
        var d = $('#date_deb').datepicker('getDate');
            $('#date_fin').datepicker('setDates', d);
            $('#date_fin').datepicker('setStartDate', $('#date_deb').datepicker('getDate'));
            d.setDate(d.getDate() + 19);
            $('#date_fin').datepicker('setEndDate', d);
        });
        setSelector(".input-code","{{ route('clients.search') }}",'Entrez le code client');
</script>
@endpush