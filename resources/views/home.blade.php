@extends('layouts.interface')

@section('title','Interface de gestion')
@section('content')
<div class="u-mb-medium"></div>
<div class="container-fluid">
    <div class="row">
        
        <div class="col-sm-6 col-lg-4">
            <a href="{{route('transports.index', ['type' => 'attente']) }}">
                <div class="c-state">
                    <h3 class="c-state__title">Transport en attente</h3>
                    <h4 class="c-state__number">{{@$data['transports_totals']}}</h4>
                    <span class="c-state__indicator">
                        <i class="fa fa-arrow-circle-o-down"></i>
                    </span>
                </div><!-- // c-state -->
            </a>
        </div>
        
        <div class="col-sm-6 col-lg-4">
            <a href="{{route('locations.index', ['type' => 'attente']) }}">
                <div class="c-state c-state--success">
                    <h3 class="c-state__title">Location en attente</h3>
                    <h4 class="c-state__number">{{@$data['locations_totals']}}</h4>
                    <span class="c-state__indicator">
                        <i class="fa fa-arrow-circle-o-up"></i>
                    </span>
                </div><!-- // c-state -->
            </a>
        </div>
        @if(Auth::user()->checkRoles(['Administrateur','Super administrateur']))
        <div class="col-sm-6 col-lg-4">
            <a href="{{route('agents.index')}}">
                <div class="c-state c-state--warning">
                    <h3 class="c-state__title">Agents</h3>
                    <h4 class="c-state__number">{{@$data['agent']}}</h4>
                    <span class="c-state__indicator">
                        <i class="fa fa-arrow-circle-o-up"></i>
                    </span>
                </div><!-- // c-state -->
            </a>
        </div>
        @endif
    </div><!-- // .row -->

    <div class="row u-mb-large">
        <div class="col-sm-12">
            <div class="c-table-responsive@desktop" style="overflow: auto;">
                <table class="c-table">

                    <caption class="c-table__title">
                        Liste des transports
                    </caption>

                    <thead class="c-table__head c-table__head--slim">
                        <tr class="c-table__row">
                            <th class="c-table__cell c-table__cell--head">Code du client</th>
                            <th class="c-table__cell c-table__cell--head">Nom</th>
                            <th class="c-table__cell c-table__cell--head">Place</th>
                            <th class="c-table__cell c-table__cell--head">Type</th>
                            <th class="c-table__cell c-table__cell--head">Depart</th>
                            <th class="c-table__cell c-table__cell--head">Arrivee</th>
                            <th class="c-table__cell c-table__cell--head">Date</th>
                            <th class="c-table__cell c-table__cell--head">Prix du transport</th>
                            <th class="c-table__cell c-table__cell--head">Statut</th>
                            <th class="c-table__cell c-table__cell--head">
                                <span class="u-hidden-visually">Actions</span>
                            </th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($data['transports'] as $transport)
                        <tr class="c-table__row @if(\Carbon\Carbon::today() >= $transport->date && !$transport->confirmer) c-table__row--danger @endif ">
                            <td class="c-table__cell"><a href="{{ route('clients.show', ['id' => $transport->client->id]) }}">{{$transport->client->code}}</a>
                            </td>

                            <td class="c-table__cell"><a href="{{ route('clients.show', ['id' => $transport->client->id]) }}">{{@$transport->client->personne->prenom}} {{@$transport->client->personne->nom}}</a>
                            </td>

                            <td class="c-table__cell">{{@$transport->place}}
                            </td>

                            <td class="c-table__cell">{{@$transport->type}}
                            </td>

                            <td class="c-table__cell">
                                {{@$transport->depart}}
                            </td>

                            <td class="c-table__cell">
                                {{@$transport->arrivee}}
                            </td>

                            <td class="c-table__cell">
                                {{@$transport->date->format('d/m/Y H:00')}}
                                @if(\Carbon\Carbon::today() >= $transport->date && !$transport->confirmer ) 
                                <small class="u-block u-text-danger">Expiré</small>
                                @elseif(@$transport->date->diffInDays(\Carbon\Carbon::today()) > 0)
                                    <small class="u-block u-text-mute">dans {{@$transport->date->diffInDays(\Carbon\Carbon::today())}} jours</small>                            
                                @endif
                            </td>

                            <td class="c-table__cell">
                                {{@$transport->prix}}  FCFA
                            </td>
                            
                            <td class="c-table__cell">
                                @if($transport->trashed())
                                    <i class="fa fa-times u-color-danger u-mr-xsmall"></i> annulé
                                @elseif($transport->confirmer)
                                    <i class="fa fa-check u-color-success u-mr-xsmall"></i> confirmé
                                @else
                                    <i class="fa fa-pause u-color-info u-mr-xsmall"></i> en attente 
                                @endif
                            </td>

                            <td class="c-table__cell u-text-right">
                                <div class="c-dropdown dropdown">
                                    <button class="c-btn c-btn--secondary has-dropdown dropdown-toggle" id="dropdownMenuButtonTrans{{$transport->id}}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Actions</button>

                                    <div class="c-dropdown__menu dropdown-menu" aria-labelledby="dropdownMenuButtonTrans{{$transport->id}}">
                                        <a class="c-dropdown__item dropdown-item" href="{{ route('transports.show', ['id' => $transport->id]) }}">Voir Info</a>    
                                        <a class="c-dropdown__item dropdown-item" href="{{ route('transports.edit', ['id' => $transport->id]) }}">Modifier</a>
                                        @if($transport->trashed())
                                            <a class="c-dropdown__item dropdown-item" href="{{ route('transports.confirmer', ['id' => $transport->id, 'confirmation' => 1]) }}">Confirmer</a>
                                            <a class="c-dropdown__item dropdown-item" href="{{ route('transports.confirmer', ['id' => $transport->id, 'confirmation' => 0]) }}">Mettre en attente</a>
                                        @elseif($transport->confirmer)
                                            <a class="c-dropdown__item dropdown-item" href="{{ route('transports.confirmer', ['id' => $transport->id, 'confirmation' => 0]) }}">Mettre en attente</a>
                                            <form id="form{{$transport->id}}" method="POST"  action="{{ route('transports.destroy', ['id' => $transport->id]) }}">
                                                @csrf
                                                {{ method_field('DELETE') }}
                                                <a class="c-dropdown__item dropdown-item" href="javascript:$('#form{{$transport->id}}').submit()">Annuler le transport</a>
                                            </form> 
                                        @else
                                            <a class="c-dropdown__item dropdown-item" href="{{ route('transports.confirmer', ['id' => $transport->id, 'confirmation' => 1]) }}">Confirmer</a>
                                            <form id="form{{$transport->id}}" method="POST"  action="{{ route('transports.destroy', ['id' => $transport->id]) }}">
                                                @csrf
                                                {{ method_field('DELETE') }}
                                                <a class="c-dropdown__item dropdown-item" href="javascript:$('#form{{$transport->id}}').submit()">Annuler le transport</a>
                                            </form>                                     
                                        @endif
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                        @if($data['transports_totals']==0)
                        <tr>
                            <td class="c-field__label text-center" colspan="9" style="font-size: 2.5rem;">Aucun transport</td>
                        </tr>
                        @endif
                    </tbody>
                </table>        
            </div>
            <br>
            <div class="c-table-responsive@desktop" style="overflow: auto;">
                <table class="c-table">

                    <caption class="c-table__title">
                        Liste des locations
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
                        @foreach($data['locations'] as $location)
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
                                {{@$transport->prix}}  FCFA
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
                                    <button class="c-btn c-btn--secondary has-dropdown dropdown-toggle" id="dropdownMenuButton{{$location->id}}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Actions</button>

                                    <div class="c-dropdown__menu dropdown-menu" aria-labelledby="dropdownMenuButton{{$location->id}}">
                                        <a class="c-dropdown__item dropdown-item" href="{{ route('locations.show', ['id' => $location->id]) }}">Voir Info</a>    
                                        <a class="c-dropdown__item dropdown-item" href="{{ route('locations.edit', ['id' => $location->id]) }}">Modifier</a>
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
                        @if($data['locations_totals']==0)
                        <tr>
                            <td class="c-field__label text-center" colspan="9" style="font-size: 2.5rem;">Aucune location</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>

        </div>
    </div><!-- // .row -->
</div><!-- // .container -->
@endsection
