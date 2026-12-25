@extends('layouts.interface')

@section('title','Locations')
@section('content')
<div class="c-toolbar u-mb-medium">
    <nav class="c-toolbar__nav u-mr-auto">
    <a class="c-toolbar__nav-item 
        @if(!request()->get('type')||request()->get('type')=='tous')
        is-active
        @endif
        " href="{{route('locations.index', $data['tous']) }}">Toutes les locations</a>
        <a class="c-toolbar__nav-item 
        @if(request()->get('type') && request()->get('type')=='confirmer')
        is-active
        @endif
        " href="{{route('locations.index', $data['confirmer']) }}">Confirmés</a>
        <a class="c-toolbar__nav-item
        @if(request()->get('type') && request()->get('type')=='attente')
        is-active
        @endif
        " href="{{route('locations.index', $data['attente']) }}">En attentes</a>
        <a class="c-toolbar__nav-item
        @if(request()->get('type') && request()->get('type')=='annuler')
        is-active
        @endif
        " href="{{route('locations.index', $data['annuler']) }}">Annulés</a>
    </nav>
    <a class="c-btn c-btn--success u-ml-auto u-hidden-down@mobile" href="{{ route('locations.create') }}">
        <i class="fa fa-plus u-mr-xsmall u-opacity-medium"></i>Nouvelle location
    </a>
</div>
<div class="container-fluid">
    <div class="row u-mb-large">
        <div class="col-sm-12">
            <div class="c-table-responsive@wide">
            <table class="c-table">

                <caption class="c-table__title">
                    Liste des locations
                    <form action="{{Request::fullUrl()}}" method="GET" class="u-width-75 u-flex pull-right">
                        @if(request()->get('type'))
                            <input type="hidden" name="type" value="{{request()->get('type')}}">
                        @endif
                        <dt class="u-width-100 u-flex">
                            <div class="u-width-75 u-flex">
                                <select id="jour" name="jour" class="c-input" style="margin-right: 5px">
                                    <option value="%">Jour</option>
                                    @foreach( range( 1 , 31) as $i)
                                        <option value="{{$i}}" {{$i == request()->get('jour') ? ' selected="selected"' : ''}}>{{$i}}</option>
                                    @endforeach
                                </select>
                                {!!  Form::select("mois",$data['mois'],request()->get('mois'),['class' => 'c-input']) !!}
                                <select id="annee" name="annee" class="c-input" style="margin-right: 5px; margin-left: 5px">
                                    <option value="%">Année</option>
                                    @foreach( range( 2018 , date("Y")+1) as $i)
                                        <option value="{{$i}}" {{$i == request()->get('annee') ? ' selected="selected"' : ''}}>{{$i}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <select class="c-input input-code" name="client" id="inputtype">
                                @if(request()->get('client'))
                                    <option value="{{@$data['client']->id}}" selected>{{@$data['client']->personne->prenom}} {{@$data['client']->personne->nom}}({{@$data['client']->code}})</option>
                                @endif
                            </select>
                            <button class="c-btn c-btn--success" style="height: 100%; margin-left: 5px; text-overflow: unset;" type="submit">
                                <span class="c-field__icon">
                                    <i class="fa fa-search"></i> 
                                </span>
                            </button>
                        </dt>
                    </form>
                </caption>

                <thead class="c-table__head c-table__head--slim">
                    <tr class="c-table__row">
                        <th class="c-table__cell c-table__cell--head">Code du client</th>
                        <th class="c-table__cell c-table__cell--head">Nom</th>
                        <th class="c-table__cell c-table__cell--head">Vehicule</th>
                        <th class="c-table__cell c-table__cell--head">Region</th>
                        <th class="c-table__cell c-table__cell--head">Date de début</th>
                        <th class="c-table__cell c-table__cell--head">date de fin</th>
                        <th class="c-table__cell c-table__cell--head">Prix de la location</th>
                        <th class="c-table__cell c-table__cell--head">Statut</th>
                        <th class="c-table__cell c-table__cell--head">
                            <span class="u-hidden-visually">Actions</span>
                        </th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($data['rows'] as $location)
                    <tr class="c-table__row @if(\Carbon\Carbon::today() >= $location->date_deb && !$location->confirmer) c-table__row--danger @endif ">
                        <td class="c-table__cell"><a href="{{ route('clients.show', ['id' => $location->client->id]) }}">{{$location->client->code}}</a>
                        </td>

                        <td class="c-table__cell"><a href="{{ route('clients.show', ['id' => $location->client->id]) }}">{{@$location->client->personne->prenom}} {{@$location->client->personne->nom}}</a>
                        </td>

                        <td class="c-table__cell">
                            <a href="{{ route('vehicules.show', ['id' => $location->vehicule->id]) }}">
                                {{@$location->vehicule->libelle}} {{@$location->vehicule->modele}}
                                <small class="u-block u-text-mute">{{@$location->vehicule->prix}} FCFA</small>
                            </a>
                        </td>

                        <td class="c-table__cell">{{@$location->region}}
                        </td>

                        <td class="c-table__cell">
                            {{@$location->date_deb->format('d/m/Y')}}
                            @if(\Carbon\Carbon::today() >= $location->date_deb && !$location->confirmer ) 
                                <small class="u-block u-text-danger">Expiré</small>
                            @elseif(@$location->date_deb->diffInDays(\Carbon\Carbon::today()) > 0)
                                <small class="u-block u-text-mute">dans {{@$location->date_deb->diffInDays(\Carbon\Carbon::today())}} jours</small>                            
                            @endif
                        </td>

                        <td class="c-table__cell">
                            {{@$location->date_fin->format('d/m/Y')}}
                        </td>

                        <td class="c-table__cell">
                            {{$location->prix}}  FCFA
                        </td>

                        <td class="c-table__cell">
                            @if($location->trashed())
                                <i class="fa fa-times u-color-warning u-mr-xsmall"></i> annuler
                            @elseif($location->confirmer)
                                <i class="fa fa-check u-color-success u-mr-xsmall"></i> confirmer
                            @else
                                <i class="fa fa-pause u-color-info u-mr-xsmall"></i> en attente 
                            @endif
                        </td>

                        <td class="c-table__cell u-text-right">
                            <div class="c-dropdown dropdown">
                                <button class="c-btn c-btn--secondary has-dropdown dropdown-toggle" id="dropdownMenuButton1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Actions</button>

                                <div class="c-dropdown__menu dropdown-menu" aria-labelledby="dropdownMenuButton1">
                                    <a class="c-dropdown__item dropdown-item" href="{{ route('locations.show', ['id' => $location->id]) }}">Voir Info</a>    
                                    <a class="c-dropdown__item dropdown-item" href="{{ route('locations.edit', ['id' => $location->id]) }}">Modifier</a>
                                    @if(Auth::user()->checkRoles(['Administrateur','Super administrateur']))
                                    <a class="c-dropdown__item dropdown-item" href="{{ route('locations.journal', ['id' => $location->id]) }}">Journal</a>
                                    @endif
                                    @if($location->trashed())
                                        <a class="c-dropdown__item dropdown-item" href="{{ route('locations.confirmer', ['id' => $location->id, 'confirmation' => 1]) }}">Confirmer</a>
                                        <a class="c-dropdown__item dropdown-item" href="{{ route('locations.confirmer', ['id' => $location->id, 'confirmation' => 0]) }}">Mettre en attente</a>
                                    @elseif($location->confirmer)
                                        <a class="c-dropdown__item dropdown-item" href="{{ route('locations.confirmer', ['id' => $location->id, 'confirmation' => 0]) }}">Mettre en attente</a>
                                        <form id="form{{$location->id}}" method="POST"  action="{{ route('locations.destroy', ['id' => $location->id]) }}">
                                            @csrf
                                            {{ method_field('DELETE') }}
                                            <a class="c-dropdown__item dropdown-item" href="javascript:$('#form{{$location->id}}').submit()">Annuler le location</a>
                                        </form> 
                                    @else
                                        <a class="c-dropdown__item dropdown-item" href="{{ route('locations.confirmer', ['id' => $location->id, 'confirmation' => 1]) }}">Confirmer</a>
                                        <form id="form{{$location->id}}" method="POST"  action="{{ route('locations.destroy', ['id' => $location->id]) }}">
                                            @csrf
                                            {{ method_field('DELETE') }}
                                            <a class="c-dropdown__item dropdown-item" href="javascript:$('#form{{$location->id}}').submit()">Annuler le location</a>
                                        </form>                                     
                                    @endif
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                    @if($data['rows']->count()==0)
                    <tr>
                        <td class="c-field__label text-center" colspan="9" style="font-size: 2.5rem;">Aucune location</td>
                    </tr>
                    @endif
                </tbody>
            </table>
            </div>
            <nav class="c-pagination u-mt-small u-justify-center">
                {{ $data['rows']->appends(request()->input())->links() }}
            </nav>
        </div>
    </div><!-- // .row -->
</div>
@endsection
@push('scripts')
<script>
        setSelector(".input-code","{{ route('clients.search') }}",'Entrez le code client');
</script>
@endpush