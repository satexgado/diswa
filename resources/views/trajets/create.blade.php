@extends('layouts.interface')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <main>
                <form method="POST"  action="{{ route('trajets.store') }}" enctype='multipart/form-data' aria-label="{{ __('Register') }}">
                    @csrf
                    <h2 class="u-h3 u-mb-small">Nouveau trajet</h2>
                    <div class="c-card u-p-medium u-text-small u-mb-small">
                        <div class="row">
                            <div class="col-md-6">
                                <dl class="u-flex u-pv-small u-border-bottom">
                                    <dt class="u-width-25">Nombre de place</dt>
                                    <div class="c-field u-mb-small">
                                        <input class="c-input" type="number" id="input2" name="place"  value="{{ old('place') }}" placeholder="place" required>
                                        @if ($errors->has('place'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('place') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </dl>

                                <dl class="u-flex u-pv-small u-border-bottom">
                                    <dt class="u-width-25">Type</dt>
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
                            </div>
                            <div class="col-md-6">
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
                            </div>
                        </div>
                        <button class="c-btn c-btn--success c-btn--fullwidth" type="submit">Creer un trajet</button>
                    </div>
                </form>
            </main>
        </div>
    </div>
</div>
@endsection
