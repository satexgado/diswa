@extends('layouts.interface')
@section('title','Mot de pass agent')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <main>
                <br>
                <a href="{{ route('agents.show', ['id' => $agents->id]) }}">                
                    <div class="blockHead"><span class="blocktext">annuler la modification</span></div>
                </a>
                <form  method="POST"  action="{{route('agents.updatePass', ['id' => $agents->id]) }}" enctype='multipart/form-data' aria-label="{{ __('Register') }}">
                    <h2 class="u-h3 u-mb-small">Mot de pass de l'agent</h2>
                    <div class="c-card u-p-medium u-text-small u-mb-small">
                        <div class="row">
                            <div class="col-md-6">
                                <dl class="u-flex u-pv-small u-border-bottom">
                                    <dt class="u-width-25">Nom</dt>
                                    <dd>{{$agents->personne->nom}}</dd>
                                </dl>
                                
                                <dl class="u-flex u-pv-small u-border-bottom">
                                    <dt class="u-width-25">Email</dt>
                                    <dd>{{$agents->personne->email}}</dd>
                                </dl>
                                <dl class="u-flex u-pv-small">
                                    <dt class="u-width-25">Mot de passe</dt>
                                    <div class="c-field u-mb-small">
                                        <input class="c-input" type="password"  name="password" id="password" placeholder="chiffres, Lettres..." required>
                                        @if ($errors->has('password'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('password') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </dl>
                            </div>
                            <div class="col-md-6">
                                <dl class="u-flex u-pv-small u-border-bottom">
                                    <dt class="u-width-25">Prenom</dt>
                                    <dd>{{$agents->personne->prenom}}</dd>
                                </dl>
                                <dl class="u-flex u-pv-small u-border-bottom">
                                    <dt class="u-width-25">Telephone</dt>
                                    <dd>{{$agents->personne->telephone}}</dd>
                                </dl>
                                <dl class="u-flex u-pv-small">
                                    <dt class="u-width-25">Confirmer mot de passe</dt>
                                    <div class="c-field u-mb-small">
                                        <input class="c-input" type="password"  name="password_confirmation" id="password_confirmation" placeholder="chiffres, Lettres...">
                                    </div>
                                </dl>
                            </div>
                        </div>
                    </div>
                    <button class="c-btn c-btn--success c-btn--fullwidth" type="submit">Modifier</button>
                </form>
            </main>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
    var password = document.getElementById("password")
    , confirm_password = document.getElementById("password_confirmation");

    function validatePassword(){
        if(password.value != confirm_password.value) {
            confirm_password.setCustomValidity("Mot de passe différent");
        } else {
            confirm_password.setCustomValidity('');
        }
    }

    password.onchange = validatePassword;
    confirm_password.onkeyup = validatePassword;
</script>
@endpush