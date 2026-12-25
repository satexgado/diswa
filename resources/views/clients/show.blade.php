@extends('layouts.interface')
@section('title','Information client')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <main>
                <br>
                <a href="{{route('clients.index')}}">                
                    <div class="blockHead"><span class="blocktext">retour à la liste des clients </span></div>
                </a>
                <h2 class="u-h3 u-mb-small">Information du client</h2>
                <div class="c-card u-p-medium u-text-small u-mb-small">
                <div class="row">
                    <div class="col-md-6">
                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-25">Nom</dt>
                            <dd><small class="u-block u-text-mute">{{$clients->personne->nom}}</small></dd>
                        </dl>
                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-25">Téléphone</dt>
                            <dd><small class="u-block u-text-mute">{{$clients->personne->telephone}}</small></dd>
                        </dl>

                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-25">Numéro Pièce d'identité</dt>
                            <dd><small class="u-block u-text-mute">{{$clients->personne->numero_piece}}</small></dd>
                        </dl>

                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-25">Email</dt>
                            <dd><small class="u-block u-text-mute">{{$clients->personne->email}}</small></dd>
                        </dl>

                        <dl class="u-flex u-pv-small">
                            <dt class="u-width-25">Ville</dt>
                            <dd><small class="u-block u-text-mute">{{$clients->personne->ville}}</small></dd>
                        </dl>
                    </div>
                    <div class="col-md-6">
                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-25">Prenom</dt>
                            <dd><small class="u-block u-text-mute">{{$clients->personne->prenom}}</small></dd>
                        </dl>
                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-25">Type pièce d'identité</dt>
                            <dd><small class="u-block u-text-mute">{{$clients->personne->type_piece}}</small></dd>
                        </dl>
                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-25">Age</dt>
                            <dd><small class="u-block u-text-mute">{{$clients->personne->age}}</small></dd>
                        </dl>
                        <dl class="u-flex u-pv-small">
                            <dt class="u-width-25">Adresse</dt>
                            <dd><small class="u-block u-text-mute">{{$clients->personne->adresse}}</small></dd>
                        </dl>
                    </div> 
                </div>
                </div>
                @if(Auth::user()->checkRoles(['Administrateur','Super administrateur']))
                <div class="row u-justify-center">
                    <a href="{{ route('clients.edit', ['id' => $clients->id]) }}"><button class="c-btn c-btn--success" style="margin-right: 50px">Modifier le client</button></a>
                    <a href="{{ route('clients.edit', ['id' => $clients->id]) }}"><button class="c-btn" style="margin-right: 50px">Creer un transport</button></a>
                    <a href="{{ route('clients.edit', ['id' => $clients->id]) }}"><button class="c-btn" style="margin-right: 50px">Creer une location</button></a>
                    <a href="{{ route('clients.journal', ['id' => $clients->id]) }}"><button class="c-btn">Voir le journal</button></a>
                </div>
                @else
                <div class="row u-justify-center">
                    <a href="{{ route('clients.edit', ['id' => $clients->id]) }}"><button class="c-btn c-btn--success" style="margin-right: 50px">Modifier le client</button></a>
                    <a href="{{ route('clients.edit', ['id' => $clients->id]) }}"><button class="c-btn" style="margin-right: 50px">Creer un transport</button></a>
                    <a href="{{ route('clients.edit', ['id' => $clients->id]) }}"><button class="c-btn">Creer une location</button></a>
                </div>
                @endif
            </main>
        </div>
    </div>
</div>
@endsection
