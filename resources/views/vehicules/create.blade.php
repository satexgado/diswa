@extends('layouts.interface')
@section('title','Nouveau vehicule')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <main>
                <br>
                <a href="{{route('vehicules.index')}}">                
                    <div class="blockHead"><span class="blocktext">retour à la liste des vehicules </span></div>
                </a>
                <form method="POST"  action="{{ route('vehicules.store') }}" enctype='multipart/form-data' aria-label="{{ __('Register') }}">
                    @csrf
                    <h2 class="u-h3 u-mb-small">Nouveau vehicule</h2>
                    <div class="c-card u-p-medium u-text-small u-mb-small">
                        <div class="row">
                            <div class="col-md-6">
                                <dl class="u-flex u-pv-small u-border-bottom">
                                    <dt class="u-width-25">Libelle</dt>
                                    <div class="c-field u-mb-small">
                                        <input class="c-input" type="text" id="input2" name="libelle"  value="{{ old('libelle') }}" placeholder="libelle" required>
                                        @if ($errors->has('libelle'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('libelle') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </dl>
                                <dl class="u-flex u-pv-small u-border-bottom">
                                    <dt class="u-width-25">Modèle</dt>
                                    <div class="c-field u-mb-small">
                                        <input class="c-input" type="text" id="input2" name="modele"  value="{{ old('modele') }}" placeholder="modele" required>
                                        @if ($errors->has('modele'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('modele') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </dl>

                                <dl class="u-flex u-pv-small u-border-bottom">
                                    <dt class="u-width-25">Porte</dt>
                                    <div class="c-field u-mb-small">
                                        <input class="c-input" type="number" id="input3" name="porte"  value="{{ old('porte') }}" placeholder="porte.com" required>
                                        @if ($errors->has('porte'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('porte') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </dl>

                                <dl class="u-flex u-pv-small u-border-bottom">
                                    <dt class="u-width-25">Siege</dt>
                                    <div class="c-field u-mb-small">
                                        <input class="c-input" type="number" id="input5" name="siege"  value="{{ old('siege') }}" placeholder="siege.com" required>
                                        @if ($errors->has('siege'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('siege') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </dl>
                                <dl class="u-flex u-pv-small u-border-bottom">
                                    <dt class="u-width-25">Volume</dt>
                                    <div class="c-field u-mb-small">
                                        <input class="c-input" type="text" id="input3" name="volume"  value="{{ old('volume') }}" placeholder="volume.com" required>
                                        @if ($errors->has('volume'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('volume') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </dl>
                                <dl class="u-flex u-pv-small u-border-bottom">
                                    <dt class="u-width-25">Boite de vitesse</dt>
                                    <div class="c-field u-mb-small">
                                        <select class="c-input" name="boite" id="input7">
                                            <option value="Automatique">Automatique</option>
                                            <option value="Manuelle">Manuelle</option>
                                        </select>
                                        @if ($errors->has('boite'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('boite') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </dl>

                                <dl class="u-flex u-pv-small u-border-bottom">
                                    <dt class="u-width-25">climatisation</dt>
                                    <div class="c-field u-mb-small">
                                        <select class="c-input" name="climatisation" id="input8">
                                            <option value="Oui">Oui</option>
                                            <option value="Non">Non</option>
                                        </select>
                                        @if ($errors->has('climatisation'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('climatisation') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </dl>

                                <dl class="u-flex u-pv-small u-border-bottom">
                                    <dt class="u-width-25">Prix de la location 
                                        <small class="u-block u-text-mute">FCFA</small>
                                    </dt>

                                    <div class="c-field u-mb-small">
                                        <input class="c-input" type="number" id="input3" name="prix"  value="{{ old('prix') }}" placeholder="prix" required>
                                        @if ($errors->has('prix'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('prix') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </dl>

                                <dl class="u-flex u-pv-small u-border-bottom">
                                    <dt class="u-width-25">Type de transport</dt>
                                    <div class="c-field u-mb-small">
                                        <select class="c-input" name="type" id="inputtype">
                                            <option value="seul">Seul ou accompagnée</option>
                                            <option value="covoiturage">Co-voiturage</option>
                                        </select>
                                        @if ($errors->has('type'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('type') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </dl>
                            </div>
                            <div class="col-md-6">
                                <dl class="u-flex  u-border-bottom" style="height:100%;">
                                    <dt>
                                        Image 
                                    </dt>
                                    <dd>
                                        <a class="c-project__img">
                                            <img  src="{{ asset('img/vehicules.svg') }}" alt="Edgar's Face" id="img_photo">
                                        </a>
                                        <label for="img_imp" class="c-field__label">Modifier Photo...</label>
                                        <input id="img_imp" name="photo" type='file' style="visibility:hidden;" accept="image/*" style="width:100%" >             
                                    </dd>     
                                </dl>
                            </div> 
                        </div>
                       

                        <button class="c-btn c-btn--success c-btn--fullwidth" type="submit">Creer un vehicule</button>
                    </div>
            </main>
        </div>
    </div>
</div>
@endsection
