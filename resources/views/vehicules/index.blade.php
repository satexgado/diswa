@extends('layouts.interface')

@section('title','Voiture')
@section('content')
<div class="c-toolbar u-mb-medium">


    <nav class="c-toolbar__nav u-mr-auto">
        <a class="c-toolbar__nav-item is-active" href="#tab1">Tous les vehicules</a>
        <a class="c-toolbar__nav-item" href="#tab2">Vehicules en location</a>
    </nav>

    <a class="c-btn c-btn--success u-ml-auto u-hidden-down@mobile" href="{{ route('vehicules.create') }}">
        <i class="fa fa-plus u-mr-xsmall u-opacity-medium"></i>Nouveau vehicules
    </a>
</div>

<div class="container u-mb-medium">
    <div class="row">

        @if($data['total']==0)
            <div class="c-field__label" style="font-size: 10rem;padding-left: 10%;">
                Aucun vehicule
            </div>
        @endif
        @foreach($data['rows'] as $vehicule)
            <div class="col-sm-6 col-lg-3">
                <div class="c-project">
                    <div class="c-project__img img-wrapper">
                        <img src="{{ Storage::url($vehicule->image) }}" alt="{{$vehicule->libelle}}">
                    </div>

                    <h3 class="c-project__title">{{$vehicule->libelle}}
                        <div class="row">
                            <div class="col-sm-6">
                                <span class="c-project__status">Modele: <span class="u-text-bold">{{$vehicule->modele}}</span></span>
                            </div>
                            <div class="col-sm-6">
                                <span class="c-project__status">Type: <span class="u-text-bold">{{$vehicule->type}}</span></span>
                            </div>
                            <div class="col-sm-6">
                                <span class="c-project__status">Porte: <span class="u-text-bold">{{$vehicule->porte}}</span></span>
                                <span class="c-project__status">Siege: <span class="u-text-bold">{{$vehicule->siege}}</span></span>
                            </div>
                            <div class="col-sm-6">
                                <span class="c-project__status">Volume: <span class="u-text-bold">{{$vehicule->volume}}</span></span>
                                <span class="c-project__status">Climatisation: <span class="u-text-bold">{{$vehicule->climatisation}}</span></span>
                            </div>  
                            <div class="col-sm-6">
                                <span class="c-project__status">Boite:<span class="u-text-bold">{{$vehicule->boite_vitesse}}</span></span>
                            </div>  
                            <div class="col-sm-6">
                                <span class="c-project__status">Prix: <span class="u-text-bold">{{$vehicule->prix}} FCFA</span></span>
                            </div>  
                        </div>
                        
                    </h3>

                    <div class="c-project__team u-justify-center">     
                        <div class="c-dropdown dropdown">
                            <button class="c-btn c-btn--secondary has-dropdown dropdown-toggle" id="dropdownMenuButton4" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Actions</button>

                            <div class="c-dropdown__menu dropdown-menu" aria-labelledby="dropdownMenuButton4">
                                <a class="c-dropdown__item dropdown-item" href="{{ route('vehicules.show', ['id' => $vehicule->id]) }}">Voir Info</a>    
                                <a class="c-dropdown__item dropdown-item" href="{{ route('vehicules.edit', ['id' => $vehicule->id]) }}">Modifier Info</a>
                                @if(Auth::user()->checkRoles(['Administrateur','Super administrateur']))
                                <a class="c-dropdown__item dropdown-item" href="{{ route('vehicules.journal', ['id' => $vehicule->id]) }}">Journal</a>
                                @endif
                            </div>
                        </div>
                    </div>

                </div><!-- // .c-project -->
            </div>
        @endforeach
    </div>
    @if( $data['total']>$data['items'] && count($data['rows'])>0)
    <nav class="c-pagination u-mt-small u-justify-between">
        @if($data['page']!=1)
        <a class="c-pagination__control" href="{{route('vehicules.index',['page' => $data['page']-1])}}">
            <i class="fa fa-caret-left"></i>
        </a>
        @endif

        <p class="c-pagination__counter">Page {{$data['page']}} of {{ceil($data['total']/$data['items'])}}</p>

        @if($data['page'] !=ceil($data['total']/$data['items']))
        <a class="c-pagination__control" href="{{route('vehicules.index',['page' => $data['page']+1])}}">
            <i class="fa fa-caret-right"></i>
        </a>
        @endif
    </nav>
    @endif
</div><!-- // .container -->
@endsection
