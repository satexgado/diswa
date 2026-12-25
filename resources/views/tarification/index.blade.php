@extends('layouts.interface')
@section('title','Nouveau transport')
@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <main>
                <br>
                <form method="POST"  action="{{ route('tarification.create') }}" enctype='multipart/form-data' aria-label="{{ __('Register') }}">
                    @csrf
                    <h2 class="u-h3 u-mb-small">Règle de tarification</h2>
                    <div class="c-card u-p-medium u-text-small u-mb-small">
                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-25">Prix transport seul
                                <small class="u-block u-text-mute">FCFA</small>
                            </dt>

                            <div class="c-field u-mb-small">
                                <input class="c-input" type="number" id="input3" value="{{@$data['prix_seul']->prix}}" name="prix_seul" placeholder="FCFA" required>
                                @if ($errors->has('prix'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('prix') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </dl>
                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-25">Prix transport co-voiturage 
                                <small class="u-block u-text-mute">FCFA</small>
                            </dt>

                            <div class="c-field u-mb-small">
                                <input class="c-input" type="number" id="input4" name="prix_co" value="{{@$data['prix_co']->prix}}" placeholder="FCFA" required>
                                @if ($errors->has('prix'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('prix') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </dl>
                        <a class="collapseLink" data-toggle="collapse" href="#collapseAvance" role="button" aria-expanded="false" aria-controls="collapseAvance" href="#collapseAvance"><h4 style="color: #d4e6f1; background-color: #2980b9; padding: 12px" ><i class="fa fa-genderless" style="color:white"></i> Tarification Avancée</h4></a>
                        <div class="collapse" id="collapseAvance">
                            <div class="row u-justify-center">
                                <button class="c-btn c-btn--success" id="add_row" type="button">Ajouter</button>
                            </div>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Type de transport</th>
                                        <th>minimum de passager</th>
                                        <th>maximum de passager</th>
                                        <th>Depart</th>
                                        <th>Arrivée</th>
                                        <th>Prix</th>
                                        <th>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody id="equip"> 
                                    @foreach($data['tarif'] as $tarif)
                                        <tr class="EQP">
                                            <input type="hidden" name="update[{{$tarif->id}}][id]" value="{{$tarif->id}}">
                                            <td>
                                                <div class="c-field u-mb-small">
                                                    {!!  Form::select("update[".$tarif->id."][type]",$data['type'],$tarif->type,['class' => 'c-input']) !!}
                                                </div>
                                            </td>
                                            <td>
                                                <div class="c-field u-mb-small">
                                                    <input class="c-input" min="1" type="number" name="update[{{$tarif->id}}][min]" id="input5" value="{{$tarif->min}}"  required>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="c-field u-mb-small">
                                                    <input class="c-input" min="1" type="number" name="update[{{$tarif->id}}][max]"  id="input5"  value="{{$tarif->max}}"  required>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="c-field u-mb-small">
                                                    {!!  Form::select("update[".$tarif->id."][depart]",$data['depart'],$tarif->depart,['class' => 'c-input']) !!}
                                                </div>
                                            </td>
                                            <td>
                                                <div class="c-field u-mb-small">
                                                    {!!  Form::select("update[".$tarif->id."][arrivee]",$data['arrivee'],$tarif->arrivee,['class' => 'c-input']) !!}
                                                </div>
                                            </td>
                                            <td>
                                                <div class="c-field u-mb-small">
                                                    <input class="c-input" min="1" type="number"name="update[{{$tarif->id}}][prix]"  id="input3" value="{{$tarif->prix}}" placeholder="FCFA" required>
                                                </div>
                                            </td>
                                            <td>
                                            <button class="btn-danger m-1 deleteEQP" data-id="{{$tarif->id}}" type="button" style="background-color: #f4d03f; border-color: #f4d03f; padding-left: 10px;padding-right: 10px;padding-top: 8px;">
                                                <i class="fa fa-times" style="padding-bottom: 8px;"></i> 
                                            </button> 
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                        <button class="c-btn c-btn--success c-btn--fullwidth" type="submit">Enregistrer</button>
                    </div>
            </main>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
var iCnt = 1;
$(document).ready(function() {
    $("#add_row").on("click", function() {
        $( "#equip" ).append(`
            <tr class="EQP">
                <td>
                    <div class="c-field u-mb-small">
                        {!!  Form::select("tarif[`+iCnt+`][type]",$data['type'],null,['class' => 'c-input']) !!}
                    </div>
                </td>
                <td>
                    <div class="c-field u-mb-small">
                        <input class="c-input" min="1" type="number" id="input5" value="1" name="tarif[`+iCnt+`][min]"  required>
                    </div>
                </td>
                <td>
                    <div class="c-field u-mb-small">
                        <input class="c-input" min="1" type="number" id="input5" value="1" name="tarif[`+iCnt+`][max]"  required>
                    </div>
                </td>
                <td>
                    <div class="c-field u-mb-small">
                        {!!  Form::select("tarif[`+iCnt+`][depart]",$data['depart'],null,['class' => 'c-input']) !!}
                    </div>
                </td>
                <td>
                    <div class="c-field u-mb-small">
                        {!!  Form::select("tarif[`+iCnt+`][arrivee]",$data['arrivee'],null,['class' => 'c-input']) !!}
                    </div>
                </td>
                <td>
                    <div class="c-field u-mb-small">
                        <input class="c-input" min="1" type="number" id="input3" name="tarif[`+iCnt+`][prix]" placeholder="FCFA" required>
                    </div>
                </td>                   
                <td>
                    <button class="btn-danger m-1 retireEQP" type="button" style="background-color: #f4d03f; border-color: #f4d03f; padding-left: 10px;padding-right: 10px;padding-top: 8px;">
                        <i class="fa fa-times" style="padding-bottom: 8px;"></i> 
                    </button> 
                </td>
            </tr>
        `);   
        iCnt += 1;     
    });
    $(document).on('click',  ".retireEQP", function() {
        $(this).closest( "tr" ).detach();
    });
    $(document).on('click',  ".deleteEQP", function() {
        $(this).closest( "tr" ).detach();
        $( "#equip" ).append(`
            <input type="hidden" name="deleted[`+iCnt+`]" value="`+$(this).attr('data-id')+`">
        `);  
    });
});
</script>
@endpush
