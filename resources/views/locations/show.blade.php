@extends('layouts.interface')
@section('title','Information location')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <main>
                <br>
                <a href="{{route('locations.index')}}">                
                    <div class="blockHead"><span class="blocktext">retour à la liste des locations </span></div>
                </a>
                <h2 class="u-h3 u-mb-small">Information du location</h2>
                <div class="c-card u-p-medium u-text-small u-mb-small">
                    <div class="row">
                        <div class="col-md-6">
                            <dl class="u-flex u-pv-small u-border-bottom">
                                <dt class="u-width-25">Véhicules</dt>
                                <dd>
                                    {{@$locations->vehicule->libelle}} ({{@$locations->vehicule->modele}})
                                </dd>
                            </dl>

                            <dl class="u-flex u-pv-small u-border-bottom">
                                <dt class="u-width-25">Date de début</dt>
                                <dd>{{@$locations->date_deb->format('d/m/Y')}}</dd>
                            </dl>

                            <dl class="u-flex u-pv-small">
                                <dt class="u-width-25">Code client</dt>
                                <dd>{{@$locations->client->personne->prenom}} {{@$locations->client->personne->nom}}({{@$locations->client->code}})</dd>
                            </dl>
                        </div>
                        <div class="col-md-6">
                            <dl class="u-flex u-pv-small u-border-bottom">
                                <dt class="u-width-25">Region</dt>
                                <dd>{{@$locations->region}}</dd>
                            </dl>
                            <dl class="u-flex u-pv-small">
                                <dt class="u-width-25">Date de fin</dt>
                                <dd>{{@$locations->date_fin->format('d/m/Y')}}</dd>
                            </dl>
                            <dl class="u-flex u-pv-small">
                                <dt class="u-width-25">Prix de la location</dt>
                                <dd>{{$locations->prix}}  FCFA</dd>
                            </dl>
                        </div> 
                    </div>    
                    @if(Auth::user()->checkRoles(['Administrateur','Super administrateur']))
                    <div class="row u-justify-center">
                        <a href="{{ route('locations.edit', ['id' => $locations->id]) }}"><button class="c-btn c-btn--success" style="margin-right: 50px">Modifier la location</button></a>
                        <a href="{{ route('locations.journal', ['id' => $locations->id]) }}"><button class="c-btn">Voir le journal</button></a>
                    </div>
                    @else
                        <a href="{{ route('locations.edit', ['id' => $locations->id]) }}"><button class="c-btn c-btn--success c-btn--fullwidth">Modifier la location</button></a>
                    @endif            
            </main>
        </div>
    </div>
</div>
@endsection
