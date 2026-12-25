@extends('layouts.interface')
@section('title','Information vehicule')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <main>
                <br>
                <a href="{{route('vehicules.index')}}">                
                    <div class="blockHead"><span class="blocktext">retour à la liste des vehicules </span></div>
                </a>
                <h2 class="u-h3 u-mb-small">Information du vehicule</h2>
                <div class="c-card u-p-medium u-text-small u-mb-small">
                    <div class="row">
                        <div class="col-md-6">
                            <dl class="u-flex u-pv-small u-border-bottom">
                                <dt class="u-width-25">Libelle</dt>
                                <dd>{{$vehicules->libelle}}</dd>
                            </dl>

                            <dl class="u-flex u-pv-small u-border-bottom">
                                <dt class="u-width-25">Modèle</dt>
                                <dd>{{$vehicules->modele}}</dd>
                            </dl>

                            <dl class="u-flex u-pv-small u-border-bottom">
                                <dt class="u-width-25">Porte</dt>
                                <dd>{{$vehicules->porte}}</dd>
                            </dl>

                            <dl class="u-flex u-pv-small u-border-bottom">
                                <dt class="u-width-25">Siege</dt>
                                <dd>{{$vehicules->siege}}</dd>
                            </dl>
                            <dl class="u-flex u-pv-small u-border-bottom">
                                <dt class="u-width-25">Volume</dt>
                                <dd>{{$vehicules->volume}}</dd>
                            </dl>
                            <dl class="u-flex u-pv-small u-border-bottom">
                                <dt class="u-width-25">Boite de vitesse</dt>
                                <dd>{{$vehicules->boite_vitesse}}</dd>
                            </dl>

                            <dl class="u-flex u-pv-small u-border-bottom">
                                <dt class="u-width-25">climatisation</dt>
                                <dd>{{$vehicules->climatisation}}</dd>
                            </dl>
                            <dl class="u-flex u-pv-small u-border-bottom">
                                <dt class="u-width-25">Prix de la location</dt>
                                <dd>{{$vehicules->prix}} FCFA</dd>
                            </dl>
                            <dl class="u-flex u-pv-small ">
                                <dt class="u-width-25">Type de transport</dt>
                                <dd>{{ $vehicules->type }}</dd>
                            </dl>
                        </div>
                        <div class="col-md-6">
                            <dl class="u-flex " style="height:100%;">
                                <dd>
                                    <a class="c-project__img" href="{{ Storage::url($vehicules->image) }}">
                                        <img  src="{{ Storage::url($vehicules->image) }}" alt="Edgar's Face" id="img_photo">
                                    </a>
                                </dd>     
                            </dl>
                        </div> 
                    </div>
                </div>
                @if(Auth::user()->checkRoles(['Administrateur','Super administrateur']))
                <div class="row u-justify-center">
                    <a href="{{ route('vehicules.edit', ['id' => $vehicules->id]) }}"><button class="c-btn c-btn--success" style="margin-right: 50px">Modifier le vehicule</button></a>
                    <a href="{{ route('vehicules.journal', ['id' => $vehicules->id]) }}"><button class="c-btn">Voir le journal</button></a>
                </div>
                @else
                    <a href="{{ route('vehicules.edit', ['id' => $vehicules->id]) }}"><button class="c-btn c-btn--success c-btn--fullwidth">Modifier le vehicule</button></a>
                @endif
            
            </main>
        </div>
    </div>
</div>
@endsection
