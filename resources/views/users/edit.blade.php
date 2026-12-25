@extends('layouts.interface')
@section('title',"Modifier l'agent")
@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <main>
                <br>
                <a href="{{ route('agents.show', ['id' => $agents->id]) }}">                
                    <div class="blockHead"><span class="blocktext">annuler la modification</span></div>
                </a>
                <form method="POST"  action="{{route('agents.update', ['id' => $agents->id]) }}" enctype='multipart/form-data' aria-label="{{ __('Register') }}">
                    @csrf
                    {{ method_field('PUT') }}
                    <h2 class="u-h3 u-mb-small">Modifier l'agent: {{$agents->personne->nom}} {{$agents->personne->prenom}}</h2>
                    <div class="c-card u-p-medium u-text-small u-mb-small">
                        <h6 class="u-text-bold">Information général</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <dl class="u-flex u-pv-small u-border-bottom">
                                    <dt class="u-width-25">Nom</dt>
                                    <div class="c-field u-mb-small">
                                        <input class="c-input" type="text" id="input1" name="nom"  value="{{$agents->personne->nom}}" placeholder="nom" required>
                                        @if ($errors->has('nom'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('nom') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </dl>
                                <dl class="u-flex u-pv-small u-border-bottom">
                                    <dt class="u-width-25">Prenom</dt>
                                    <div class="c-field u-mb-small">
                                        <input class="c-input" type="text" id="input2" name="prenom"  value="{{$agents->personne->prenom}}" placeholder="prenom" required>
                                        @if ($errors->has('prenom'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('prenom') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </dl>
                                <dl class="u-flex u-pv-small u-border-bottom">
                                    <dt class="u-width-25">Email</dt>
                                    <div class="c-field u-mb-small">
                                        <input class="c-input" type="email" id="input3" name="email"  value="{{$agents->personne->email}}" placeholder="nom@email.com" required>
                                        @if ($errors->has('email'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('email') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </dl>
                                <dl class="u-flex u-pv-small">
                                    <dt class="u-width-25">Telephone</dt>
                                    <div class="c-field u-mb-small">
                                        <input class="c-input input-phone" type="text" id="input2" name="telephone"  value="{{$agents->personne->telephone}}" placeholder="telephone" required>
                                        @if ($errors->has('telephone'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('telephone') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </dl>
                            </div>
                            <div class="col-md-6">
                                <dl class="u-flex u-pv-small">
                                    <dt class="u-width-25">Avatar 
                                        <small class="u-block u-text-mute">JPG, max. 500KB</small>
                                    </dt>

                                    <dd class="u-width-75" style="margin-left:35%">
                                        <a class="c-avatar" href="#">
                                            <img class="c-avatar__img" src="{{isset($agents->name) ?
											Storage::url($agents->name) 
											: asset('img/person-flat/512x512.png') }}" alt="Edgar's Face" id="img_photo">
                                        </a>
                                        <label for="img_imp" class="c-field__label">Modifier Photo...</label>
                                        <input id="img_imp" name="photo" type='file' style="visibility:hidden;" accept="image/*" style="width:100%" >             
                                    </dd>     
                                </dl>
                                <dl class="u-flex u-pv-small">
                                    <dt class="u-width-25">Authorisation</dt>
                                    <div class="c-field u-mb-small">
                                        {!!  Form::select("role",$type,$agents->role()->name,['class' => 'c-input']) !!}
                                        @if ($errors->has('role'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('role') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </dl>
                                <dl class="u-flex u-pv-small">
                                    <dt class="u-width-25">adresse</dt>
                                    <div class="c-field u-mb-small">
                                        <textarea class="c-input" name="adresse" id="input6" cols="30" rows="6">{{$agents->personne->adresse}}</textarea>
                                    </div>
                                </dl>
                            </div>
                        </div>
                        <button class="c-btn c-btn--success c-btn--fullwidth" type="submit">Modifier l'agent</button>
                    </div>
            </main>
        </div>
    </div>
</div>
@endsection 

@push('scripts')
<script>
     var cleave2 = new Cleave('.input-phone', {
        phone: true,
        phoneRegionCode: 'SN'
    });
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