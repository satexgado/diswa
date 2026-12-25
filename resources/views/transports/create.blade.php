@extends('layouts.interface')
@section('title','Nouveau transport')
@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <main>
                <br>
                <a href="{{route('transports.index')}}">                
                    <div class="blockHead"><span class="blocktext">retour à la liste des transports </span></div>
                </a>
                <form method="POST"  action="{{ route('transports.store') }}" enctype='multipart/form-data' aria-label="{{ __('Register') }}">
                    @csrf
                    <h2 class="u-h3 u-mb-small">Nouveau transport</h2>
                    <div class="c-card u-p-medium u-text-small u-mb-small">
                        <div class="row">
                            <div class="col-md-6">
                                <dl class="u-flex u-pv-small u-border-bottom">
                                    <dt class="u-width-25">Depart</dt>
                                    <div class="c-field u-mb-small">
                                        {!!  Form::select("depart",$data['depart'],null,['class' => 'c-input input-lieu']) !!}
                            
                                        @if ($errors->has('depart'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('depart') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </dl>
                                <dl class="u-flex u-pv-small u-border-bottom">
                                    <dt class="u-width-25">Type de transport</dt>
                                    <div class="c-field u-mb-small">
                                        <select class="c-input" name="type" id="inputtype">
                                            <option value="seul">Seul ou accompagnée</option>
                                            <option value="covoiturage">Co-voiturage</option>
                                        </select>
                                        @if ($errors->has('type'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('type') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </dl>

                                <dl class="u-flex u-pv-small">
                                    <dt class="u-width-25">Date du départ</dt>
                                    <div class="c-field u-mb-small">
                                        <input class="c-input date-select" type="text"  name="date" id="date"  value="{{ old('date') }}" placeholder="mm/dd/yyyy" required>
                                        @if ($errors->has('date'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('date') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </dl>
                                <dl class="u-flex u-pv-small">
                                    <dt class="u-width-25">Prix du transport 
                                        <small class="u-block u-text-mute">FCFA</small>
                                    </dt>
                                    <div class="c-field u-mb-small">
                                        <input class="c-input" type="number" id="input3" name="prix"  value="{{ old('prix') }}" placeholder="prix" required>
                                        @if ($errors->has('prix'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('prix') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </dl>
                            </div>
                            <div class="col-md-6">
                                <dl class="u-flex u-pv-small u-border-bottom">
                                    <dt class="u-width-25">Arrivee</dt>
                                    <div class="c-field u-mb-small">
                                        {!!  Form::select("arrivee",$data['arrivee'],null,['class' => 'c-input input-lieu']) !!}
                                        @if ($errors->has('arrivee'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('arrivee') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </dl>
                                <dl class="u-flex u-pv-small u-border-bottom">
                                    <dt class="u-width-25">Nombre de personne</dt>
                                    <div class="c-field u-mb-small">
                                        <input class="c-input" type="number" id="input5" value="1" name="place"  value="{{ old('place') }}"  required>
                                        @if ($errors->has('place'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('place') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </dl>
                                <dl class="u-flex u-pv-small">
                                    <dt class="u-width-25">Code client</dt>
                                    <div class="c-field u-mb-small">
                                        <select class="c-input input-code" name="code" id="inputtype">
                                            @if($client)
                                                <option value="{{ $client->id }}"> {{ $client->personne->prenom }} {{ $client->personne->nom }} ({{ $client->code }}) </option>
                                            @endif
                                        </select>
                                        @if ($errors->has('code'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('code') }}</strong>
                                            </span>
                                        @endif
                                        <a href="{{ route('clients.create',['link' => 'transports']) }}"><small>creer un Nouveau client</small></a>
                                    </div>
                                </dl>
                            </div> 
                        </div>
                       

                        <button class="c-btn c-btn--success c-btn--fullwidth" type="submit">Creer le transport</button>
                    </div>
            </main>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/bootstrap.min.js') }}"></script>
<script src="{{ asset('js/lib/moment/moment.js') }}"></script>
<script src="{{ asset('js/lib/moment/locale/fr.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/js/bootstrap-datepicker.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/3.1.3/js/bootstrap-datetimepicker.min.js"></script>

<script>
     var cleave = new Cleave('.input-code', {
            delimiter: '-',
            blocks: [4, 4, 4, 4],
            uppercase: true
        });
        var date = moment().minutes(0)
      .add(2,'d') //replace 2 with number of days you want to add
      .toDate(); 
        $('.date-select').datetimepicker({
            locale:'fr',
            format: 'DD/MM/YYYY HH:00',
            defaultDate:date,
            minDate:date
        });
        setSelector(".input-code","{{ route('clients.search') }}",'Entrez le code client');
</script>
@endpush
