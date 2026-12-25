@extends('layouts.interface')

@section('title','agents')
@section('content')
<div class="c-toolbar u-mb-medium">


    <nav class="c-toolbar__nav u-mr-auto">
        <a class="c-toolbar__nav-item is-active" href="{{route('agents.index')}}">Tous les agents</a>
    </nav>
    <a class="c-btn c-btn--success u-ml-auto u-hidden-down@mobile" href="{{ route('agents.create') }}">
        <i class="fa fa-plus u-mr-xsmall u-opacity-medium"></i>Nouvel agent
    </a>
</div>
<div class="container">
    <div class="row u-mb-large">
        <div class="col-sm-12">
            <div class="c-table-responsive@desktop">
            <table class="c-table">

                <caption class="c-table__title">
                    Liste des agents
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
                        <th class="c-table__cell c-table__cell--head">Nom</th>
                        <th class="c-table__cell c-table__cell--head">Adresse</th>
                        <th class="c-table__cell c-table__cell--head">Email</th>
                        <th class="c-table__cell c-table__cell--head">Telephone</th>
                        <th class="c-table__cell c-table__cell--head">
                            <span class="u-hidden-visually">Actions</span>
                        </th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($data['rows'] as $agent)
                    <tr class="c-table__row">
                        <td class="c-table__cell">
                            <div class="o-media">
                                <div class="o-media__img u-mr-xsmall">
                                    <div class="c-avatar c-avatar--xsmall">
                                        <img class="c-avatar__img" src="{{isset($agent->name) ?
											Storage::url($agent->name) 
											: asset('img/person-flat/512x512.png') }}" alt="Adam's Face">
                                    </div>
                                </div>
                                <div class="o-media__body">
                                    {{@$agent->personne->prenom}} {{@$agent->personne->nom}}
                                    <small class="u-block u-text-mute">{{@$agent->role()->name}}</small>
                                </div>
                            </div>
                        </td>

                        <td class="c-table__cell">
                            {{@$agent->personne->adresse}}
                        </td>

                        <td class="c-table__cell">
                            {{@$agent->personne->email}}
                        </td>

                        <td class="c-table__cell">
                            {{@$agent->personne->telephone}}
                        </td>

                        <td class="c-table__cell u-text-right">
                            <div class="c-dropdown dropdown">
                                <button class="c-btn c-btn--secondary has-dropdown dropdown-toggle" id="dropdownMenuButton1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Actions</button>

                                <div class="c-dropdown__menu dropdown-menu" aria-labelledby="dropdownMenuButton1">
                                    <a class="c-dropdown__item dropdown-item" href="{{ route('agents.show', ['id' => $agent->id]) }}">Voir Info</a>    
                                    <a class="c-dropdown__item dropdown-item" href="{{ route('agents.edit', ['id' => $agent->id]) }}">Modifier Info</a>
                                    <a class="c-dropdown__item dropdown-item" href="{{ route('agents.pass', ['id' => $agent->id]) }}">Modifier Pass</a>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                    @if($data['rows']->count()==0)
                    <tr>
                        <td class="c-field__label text-center" colspan="9" style="font-size: 2.5rem;">Aucun agent</td>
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
