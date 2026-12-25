@extends('layouts.interface')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-xl-3 u-hidden-down@wide">
            <aside class="c-menu u-ml-medium">
                <h4 class="c-menu__title">Menu</h4>
                <ul class="u-mb-medium">
                    <li class="c-menu__item">
                        <a class="c-menu__link is-active" href="#">
                            <i class="fa fa-trophy u-mr-xsmall"></i>Featured Events
                        </a>
                    </li>
                    <li class="c-menu__item">
                        <a class="c-menu__link" href="#">
                            <i class="c-menu__icon fa fa-heart-o"></i>Recommended
                        </a>
                    </li>
                    <li class="c-menu__item">
                        <a class="c-menu__link" href="#">
                            <i class="c-menu__icon fa fa-bullhorn"></i>Live Streams
                        </a>
                    </li>
                    <li class="c-menu__item">
                        <a class="c-menu__link" href="#">
                            <i class="c-menu__icon fa fa-newspaper-o"></i>Press
                        </a>
                    </li>
                    <li class="c-menu__item">
                        <a class="c-menu__link" href="#">
                            <i class="c-menu__icon fa fa-diamond"></i>Favourites
                        </a>
                    </li>
                    <li class="c-menu__item">
                        <a class="c-menu__link" href="#">
                            <i class="c-menu__icon fa fa-map-o"></i>Places
                        </a>
                    </li>
                </ul>
            </aside>
        </div>

        <div class="col-md-9 col-xl-8">
            <main>
                <form method="POST" action="{{ route('register') }}" enctype='multipart/form-data' aria-label="{{ __('Register') }}">
                    @csrf
                    <h2 class="u-h3 u-mb-small">Account Settings</h2>

                    <div class="c-card u-p-medium u-text-small u-mb-small">
                        <h6 class="u-text-bold">General Info</h6>
                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-25">Avatar 
                                <small class="u-block u-text-mute">JPG, max. 500KB</small>
                            </dt>

                            <dd class="u-width-75" style="margin-left:35%">
                                <a class="c-avatar" href="#">
                                    <img class="c-avatar__img" src="img/avatar-72.jpg" alt="Edgar's Face" id="img_photo">
                                </a>
                                <label for="img_imp" class="c-field__label">Modifier Photo...</label>
                                <input id="img_imp" name="photo" type='file' style="visibility:hidden;" accept="image/*" style="width:100%" >             
                            </dd>     
                        </dl>

                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-25">Nom</dt>
                            <div class="c-field u-mb-small">
                                <input class="c-input" type="text" id="input1" name="nom"  value="{{ old('nom') }}" placeholder="nom" required>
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
                                <input class="c-input" type="text" id="input2" name="prenom"  value="{{ old('prenom') }}" placeholder="prenom" required>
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
                                <input class="c-input" type="email" id="input3" name="email"  value="{{ old('email') }}" placeholder="nom@email.com" required>
                                @if ($errors->has('email'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('email') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </dl>
                        
                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-25">adresse</dt>
                            <div class="c-field u-mb-small">
                                <textarea class="c-input" name="adresse" id="input6" cols="30" rows="2"></textarea>
                            </div>
                        </dl>

                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-25">Telephone</dt>
                            <div class="c-field u-mb-small">
                                <input class="c-input" type="text" id="input2" name="telephone"  value="{{ old('telephone') }}" placeholder="telephone" required>
                                @if ($errors->has('telephone'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('telephone') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </dl>

                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-25">Mot de passe</dt>
                            <div class="c-field u-mb-small">
                                <input class="c-input" type="password"  name="password" id="input4" placeholder="chiffres, Lettres..." required>
                                @if ($errors->has('password'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('password') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </dl>
                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-25">Confirmer mot de passe</dt>
                            <div class="c-field u-mb-small">
                                <input class="c-input" type="password"  name="password_confirmation" id="input5" placeholder="chiffres, Lettres...">
                            </div>
                        </dl>
                        <button class="c-btn c-btn--success c-btn--fullwidth" type="submit">Creer compte</button>
                    </div>
            </main>
        </div>
    </div>
</div>
@endsection
