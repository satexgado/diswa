@extends('layouts.interface')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <main>
                <h2 class="u-h3 u-mb-small">Information du vehicule</h2>
                <div class="c-card u-p-medium u-text-small u-mb-small">
                    <div class="row">
                        <div class="col-md-6">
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
                            <dl class="u-flex u-pv-small">
                                <dt class="u-width-25">Prix de la location</dt>
                                <dd>{{$vehicules->prix}} FCFA</dd>
                            </dl>
                        </div>
                        <div class="col-md-6">
                            <dl class="u-flex " style="height:100%;">
                                <dd>
                                    <a class="c-project__img" href="#">
                                        <img  src="{{ Storage::url($vehicules->image) }}" alt="Edgar's Face" id="img_photo">
                                    </a>
                                </dd>     
                            </dl>
                        </div> 
                    </div>
                </div>
                <a href="{{ route('vehicules.edit', ['id' => $vehicules->id]) }}"><button class="c-btn c-btn--success c-btn--fullwidth">Modifier le vehicule</button></a>
            </main>
        </div>
    </div>
</div>
@endsection
