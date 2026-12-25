@extends('layouts.interface')

@section('title','Clients')
@section('content')
<div class="c-toolbar u-mb-medium">


    <nav class="c-toolbar__nav u-mr-auto">
        <a class="c-toolbar__nav-item is-active" href="{{route('clients.index')}}">Tous les clients</a>
    </nav>
    <a class="c-btn c-btn--success u-ml-auto u-hidden-down@mobile" href="{{ route('clients.create') }}">
        <i class="fa fa-plus u-mr-xsmall u-opacity-medium"></i>Nouveau clients
    </a>
</div>
<div class="container-fluid">
    <div class="row u-mb-large">
        <div class="col-sm-12">
            <div class="c-table-responsive@wide">
            <table class="c-table">

                <caption class="c-table__title">
                    Liste des clients
                    <form action="{{Request::fullUrl()}}" method="GET" class="u-width-75 u-flex pull-right">
                        <dt class="u-width-100 u-flex">
                            <input class="c-input" type="text" id="input3" name="q"  value="{{ request()->get('q') }}" placeholder="Recherche: nom, prenom, email">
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
                        <th class="c-table__cell c-table__cell--head">Code</th>
                        <th class="c-table__cell c-table__cell--head">Nom</th>
                        <th class="c-table__cell c-table__cell--head">Type de piece</th>
                        <th class="c-table__cell c-table__cell--head">Numéro de piece</th>
                        <th class="c-table__cell c-table__cell--head">Adresse</th>
                        <th class="c-table__cell c-table__cell--head">Email</th>
                        <th class="c-table__cell c-table__cell--head">Telephone</th>
                        <th class="c-table__cell c-table__cell--head">Age</th>
                        <th class="c-table__cell c-table__cell--head">Transport</th>
                        <th class="c-table__cell c-table__cell--head">Location</th>
                        <th class="c-table__cell c-table__cell--head">
                            <span class="u-hidden-visually">Actions</span>
                        </th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($data['rows'] as $client)
                    <tr class="c-table__row">
                        <td class="c-table__cell">{{$client->code}}
                        </td>

                        <td class="c-table__cell">{{@$client->personne->prenom}} {{@$client->personne->nom}}
                        </td>

                        <td class="c-table__cell">{{@$client->personne->type_piece}}
                        </td>

                        <td class="c-table__cell">{{@$client->personne->numero_piece}}
                        </td>

                        <td class="c-table__cell">
                            {{@$client->personne->adresse}}
                        </td>

                        <td class="c-table__cell">
                            {{@$client->personne->email}}
                        </td>

                        <td class="c-table__cell">
                            {{@$client->personne->telephone}}
                        </td>

                        <td class="c-table__cell">
                            {{@$client->personne->age}}
                        </td>

                        <td class="c-table__cell u-text-center">
                            <a href="{{route('transports.index', ['client' => $client->id]) }}">
                                {{@$client->transports()->count()}}     
                            </a>
                        </td>

                        <td class="c-table__cell u-text-center">
                            <a href="{{route('locations.index', ['client' => $client->id]) }}">
                                {{@$client->locations()->count()}}     
                            </a>
                        </td>

                        <td class="c-table__cell u-text-right">
                            <div class="c-dropdown dropdown">
                                <button class="c-btn c-btn--secondary has-dropdown dropdown-toggle" id="dropdownMenuButton1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Actions</button>

                                <div class="c-dropdown__menu dropdown-menu" aria-labelledby="dropdownMenuButton1">
                                    <a class="c-dropdown__item dropdown-item" href="{{ route('clients.show', ['id' => $client->id]) }}">Voir Info</a>    
                                    <a class="c-dropdown__item dropdown-item" href="{{ route('clients.edit', ['id' => $client->id]) }}">Modifier</a>
                                    <a class="c-dropdown__item dropdown-item" href="{{ route('transports.create', ['client' => $client->code]) }}">Creer transport</a>
                                    <a class="c-dropdown__item dropdown-item" href="{{ route('locations.create', ['client' => $client->code]) }}">Creer location</a>                                
                                    @if(Auth::user()->checkRoles(['Administrateur','Super administrateur']))
                                    <a class="c-dropdown__item dropdown-item" href="{{ route('clients.journal', ['id' => $client->id]) }}">Journal</a>
                                    @endif
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                    @if($data['rows']->count()==0)
                    <tr>
                        <td class="c-field__label text-center" colspan="9" style="font-size: 2.5rem;">Aucun client</td>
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
