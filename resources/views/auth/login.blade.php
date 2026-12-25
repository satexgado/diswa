@extends('layouts.app')

@section('title','Connexion')
@section('content')
<div class="o-page__card o-page__card--horizontal">
    <div class="c-card c-login-horizontal">
        <div class="c-login__content-wrapper">
            <header class="c-login__header">
                <a class="c-login__icon c-login__icon--rounded c-login__icon--left" href="#!">
                    <img src="{{ asset('img/logo.png') }}" alt="Dashboard's Logo">
                </a>

                <h2 class="c-login__title">Connexion</h2>
            </header>

            <form class="c-login__content" method="POST" action="{{ route('login') }}" aria-label="{{ __('Login') }}">
                @csrf
                <div class="c-field u-mb-small">
                    <label class="c-field__label" for="input1">Email</label>
                    <input class="c-input" type="email" id="input1" name="email"  value="{{ old('email') }}" placeholder="nom@email.com">
                    @if ($errors->has('email'))
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $errors->first('email') }}</strong>
                        </span>
                    @endif
                </div>

                <div class="c-field u-mb-small">
                    <label class="c-field__label" for="input2">Mot de passe</label>
                    <input class="c-input" type="password"  name="password" id="input2" placeholder="chiffres, Lettres...">
                    @if ($errors->has('password'))
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $errors->first('password') }}</strong>
                        </span>
                    @endif
                </div>

                <button class="c-btn c-btn--success c-btn--fullwidth" type="submit">Connexion</button>

                <span class="c-divider u-mv-small"></span>
                
                <div class="row u-justify-center">
                    <a href="{{ route('password.request') }}" style="color:#0703fd;">Mot de passe oublier?</a>
                </div>

            </form>
        </div>

        <div class="c-login__content-image">
            <img src="{{ asset('img/login2.jpg') }}" alt="diswa travel">

            <!--<h3>Bienvenu dans  votre espace de travail</h3>
            <p class="u-text-large">Interface uniquement réservée aux agents de Diswa Travel.</p>-->
        </div>
    </div>
</div>
@endsection
