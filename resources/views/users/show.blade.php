@extends('layouts.interface')
@section('title','Information agent')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <main>
                <br>
                <a href="{{route('agents.index')}}">                
                    <div class="blockHead"><span class="blocktext">retour à la liste des agents </span></div>
                </a>
                <h2 class="u-h3 u-mb-small">Information du agent</h2>
                <div class="c-card u-p-medium u-text-small u-mb-small">
                    <div class="row">
                        <div class="col-md-6">
                            <dl class="u-flex u-pv-small u-border-bottom">
                                <dt class="u-width-25">Nom</dt>
                                <dd>{{$agents->personne->nom}}</dd>
                            </dl>
                            <dl class="u-flex u-pv-small u-border-bottom">
                                <dt class="u-width-25">Prenom</dt>
                                <dd>{{$agents->personne->prenom}}</dd>
                            </dl>
                            <dl class="u-flex u-pv-small u-border-bottom">
                                <dt class="u-width-25">Email</dt>
                                <dd>{{$agents->personne->email}}</dd>
                            </dl>
                            <dl class="u-flex u-pv-small u-border-bottom">
                                <dt class="u-width-25">Telephone</dt>
                                <dd>{{$agents->personne->telephone}}</dd>
                            </dl>
                        </div>
                        <div class="col-md-6">
                            <dl class="u-flex u-pv-small">
                                <dt class="u-width-25">Avatar 
                                    <small class="u-block u-text-mute">JPG, max. 500KB</small>
                                </dt>

                                <dd class="u-width-75" style="margin-left:35%">
                                    <a class="c-avatar" href="#">
                                        <img class="c-avatar__img" src="{{isset($agents->name) ?
                                        Storage::url($agents->name) 
                                        : asset('img/person-flat/512x512.png') }}" alt="Edgar's Face" id="img_photo">
                                    </a>
                                </dd>     
                            </dl>
                            <dl class="u-flex u-pv-small">
                                <dt class="u-width-25">adresse</dt>
                                <dd>{{@$agents->personne->adresse}}</dd>
                            </dl>
                            <dl class="u-flex u-pv-small">
                                <dt class="u-width-25">Authorisation</dt>
                                <dd>{{@$agents->role()->name}}</dd>
                            </dl>
                        </div>
                    </div>
                </div>
                <div class="row u-justify-center">
                    <a href="{{ route('agents.edit', ['id' => $agents->id]) }}"><button class="c-btn c-btn--success" style="margin-right: 50px">Modifier les informations générales</button></a>
                    <a href="{{ route('agents.pass', ['id' => $agents->id]) }}"><button class="c-btn c-btn--success">Modifier le mot de passe</button></a>
                </div>
            </main>
        </div>
    </div>
</div>
@endsection
