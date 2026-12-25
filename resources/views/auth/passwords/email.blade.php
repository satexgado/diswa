@extends('layouts.app')

@section('title','Mot de passe oublié')
@section('content')
<div class="o-page__card">
    <div class="c-card u-mb-xsmall">
        <header class="c-card__header u-text-center u-pt-large">
            <a class="c-card__icon" href="#!">
                <img src="{{ asset('img/logo.png') }}" alt="Dashboard's Logo">
            </a>
            <div class="row u-justify-center">
                @if (session('status'))
                    <div class="alert alert-success" role="alert">
                        {{ session('status') }}
                    </div>
                @endif
                <div class="col-9">
                    <h1 class="u-h3">Mot de passe oublié</h1>
                    <p class="u-h6 u-text-mute">
                        Entrer votre adresse Email
                    </p>
                </div>
            </div>
        </header>

        <form class="c-card__body" action="{{ route('password.email') }}">
            @csrf
            <div class="c-field u-mb-small">
                <label class="c-field__label" for="input1">Email :</label>
                <input class="c-input" type="email" id="input1" placeholder="nom@email.com" name="email" value="{{ old('email') }}">
                @if ($errors->has('email'))
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $errors->first('email') }}</strong>
                    </span>
                @endif
            </div>

            <button class="c-btn c-btn--info c-btn--fullwidth" type="submit">Envoyer</button>

            <span class="c-divider u-mv-small"></span>

            <div class="row u-justify-center">
                <a href="{{ route('login') }}" style="color:#0703fd;" class=" u-justify-center">Se connecter</a>
            </div>
            
        </form>
        
    </div>
</div>
@endsection
