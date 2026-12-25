@extends('layouts.interface')
@section('title','Information transport')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <main>
                <br>
                <a href="{{route('transports.index')}}">                
                    <div class="blockHead"><span class="blocktext">retour à la liste des transports </span></div>
                </a>
                <h2 class="u-h3 u-mb-small">Information du transport</h2>
                <div class="c-card u-p-medium u-text-small u-mb-small">
                    <div class="row">
                        <div class="col-md-6">
                            <dl class="u-flex u-pv-small u-border-bottom">
                                <dt class="u-width-25">Depart</dt>
                                <dd>{{ $transports->depart }}</dd>
                            </dl>
                            <dl class="u-flex u-pv-small u-border-bottom">
                                <dt class="u-width-25">Type de transport</dt>
                                <dd>{{ $transports->type }}</dd>
                            </dl>
                            <dl class="u-flex u-pv-small">
                                <dt class="u-width-25">Date du départ</dt>
                                <dd>{{@$transports->date->format('d/m/Y H:00')}}</dd>
                            </dl>
                            <dl class="u-flex u-pv-small">
                                <dt class="u-width-25">Prix dutransport</dt>
                                <dd>{{$transports->prix}}  FCFA</dd>
                            </dl>
                        </div>
                        <div class="col-md-6">
                            <dl class="u-flex u-pv-small u-border-bottom">
                                <dt class="u-width-25">Arrivee</dt>
                                <dd>{{ $transports->arrivee }}</dd>
                            </dl>
                            <dl class="u-flex u-pv-small u-border-bottom">
                                <dt class="u-width-25">Nombre</dt>
                                <dd>{{ $transports->place }}</dd>
                            </dl>
                            <dl class="u-flex u-pv-small">
                                <dt class="u-width-25">Code client</dt>
                                <dd>{{@$transports->client->personne->prenom}} {{@$transports->client->personne->nom}}({{@$transports->client->code}})</dd>
                            </dl>
                        </div> 
                    </div>
                </div>
                @if(Auth::user()->checkRoles(['Administrateur','Super administrateur']))
                <div class="row u-justify-center">
                    <a href="{{ route('transports.edit', ['id' => $transports->id]) }}"><button class="c-btn c-btn--success" style="margin-right: 50px">Modifier le transport</button></a>
                    <a href="{{ route('transports.journal', ['id' => $transports->id]) }}"><button class="c-btn">Voir le journal</button></a>
                </div>
                @else
                    <a href="{{ route('transports.edit', ['id' => $transports->id]) }}"><button class="c-btn c-btn--success c-btn--fullwidth">Modifier le transport</button></a>
                @endif
            </main>
        </div>
    </div>
</div>
@endsection
