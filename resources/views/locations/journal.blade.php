@extends('layouts.interface')
@section('title','Journal location')

@section('content')
<div class="container-fluid">
    <br>
    <main>
        <a href="{{ route('locations.show', ['id' => $data['locations']->id]) }}" style="margin-left: 25px;">                
            <div class="blockHead"><span class="blocktext">retour aux informations </span></div>
        </a>
        <br>
        <br>
        <h2 class="u-h3 u-mb-small">Journal de la location: {{$data['locations']->vehicule->libelle}} ({{$data['locations']->vehicule->modele}}) par {{$data['locations']->client->personne->prenom}} {{$data['locations']->client->personne->nom}} ({{$data['locations']->client->code}})
            <small class="u-block u-text-mute">{{$data['locations']->region}} De {{$data['locations']->date_deb->format('d/m/Y')}} au {{$data['locations']->date_fin->format('d/m/Y')}}</small>
        </h2>
        
    </main>
</div>
<div class="container-fluid">
    <div class="row u-mb-large">
        <div class="col-sm-12">
            <div class="c-table-responsive@tablet">
                <table class="c-table">

                    <caption class="c-table__title">
                        Journal des activités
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
                                        @foreach( range( 2017 , 2100) as $i)
                                            <option value="{{$i}}" {{$i == request()->get('annee') ? ' selected="selected"' : ''}}>{{$i}}</option>
                                        @endforeach
                                    </select>
                                </div>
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
                            <th class="c-table__cell c-table__cell--head">Date</th>
                            <th class="c-table__cell c-table__cell--head">Description</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($data['rows'] as $journal)
                        <tr class="c-table__row">
                            <td class="c-table__cell">
                                <div class="o-media">
                                    <div class="o-media__img u-mr-xsmall">
                                        <div class="c-avatar c-avatar--xsmall">
                                            <img class="c-avatar__img" src="{{isset($journal->user->name) ?
                                                Storage::url($journal->user->name) 
                                                : asset('img/person-flat/512x512.png') }}" alt="Adam's Face">
                                        </div>
                                    </div>
                                    <div class="o-media__body">
                                        {{@$journal->user->personne->prenom}} {{@$journal->user->personne->nom}}<small class="u-block u-text-mute">{{@$journal->user->roles->first()->name}}</small>
                                    </div>
                                </div>
                            </td>

                            <td class="c-table__cell">{{@$journal->created_at}}
                            </td>

                            <td class="c-table__cell"><a href="{{ route($journal->objet_type.'.show', ['id' => $journal->objet_id]) }}">{!!@$journal->description!!}</a>
                            </td>
                        </tr>
                        @endforeach
                        @if($data['rows']->count()==0)
                        <tr>
                            <td class="c-field__label text-center" colspan="9" style="font-size: 2.5rem;">Aucun element</td>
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
