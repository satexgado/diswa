@extends('layouts.interface')
@section('title','Modifier client')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <main>
                <br>
                <a href="{{ route('clients.show', ['id' => $clients->id]) }}">                
                    <div class="blockHead"><span class="blocktext">annuler la modification</span></div>
                </a>
                <form method="POST"  action="{{ route('clients.update', ['id' => $clients->id]) }}" enctype='multipart/form-data' aria-label="{{ __('Register') }}">
                    @csrf
                    {{ method_field('PUT') }}
                    <h2 class="u-h3 u-mb-small">Modifier le client: {{$clients->personne->nom}} {{$clients->personne->prenom}} ({{$clients->code}})</h2>
                    <div class="c-card u-p-medium u-text-small u-mb-small">
                    <div class="row">
                            <div class="col-md-6">
                                <dl class="u-flex u-pv-small u-border-bottom">
                                    <dt class="u-width-25">Nom</dt>
                                    <div class="c-field u-mb-small">
                                        <input class="c-input" type="text" id="input2" name="nom"  value="{{$clients->personne->nom}}" placeholder="nom" required>
                                        @if ($errors->has('nom'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('nom') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </dl>
                                <dl class="u-flex u-pv-small u-border-bottom">
                                    <dt class="u-width-25">Téléphone</dt>
                                    <div class="c-field u-mb-small">
                                        <input class="c-input input-phone" type="text" id="input2" name="telephone"  value="{{$clients->personne->telephone}}" placeholder="telephone" required>
                                        @if ($errors->has('telephone'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('telephone') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </dl>

                                <dl class="u-flex u-pv-small u-border-bottom">
                                    <dt class="u-width-25">Numéro Pièce d'identité</dt>
                                    <div class="c-field u-mb-small">
                                        <input class="c-input" type="text" id="input3" name="num_id"  value="{{$clients->personne->numero_piece}}" placeholder="numéro de piece" required>
                                        @if ($errors->has('num_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('num_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </dl>

                                <dl class="u-flex u-pv-small u-border-bottom">
                                    <dt class="u-width-25">Email</dt>
                                    <div class="c-field u-mb-small">
                                        <input class="c-input" type="email" id="input5" name="email"  value="{{$clients->personne->email}}" placeholder="email.com" required>
                                        @if ($errors->has('email'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('email') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </dl>
                                <dl class="u-flex u-pv-small u-border-bottom">
                                    <dt class="u-width-25">Ville</dt>
                                    <div class="c-field u-mb-small">
                                        <input class="c-input" type="text" id="input3" name="city"  value="{{$clients->personne->ville}}" placeholder="ville" required>
                                        @if ($errors->has('city'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('city') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </dl>
                            </div>
                            <div class="col-md-6">
                                <dl class="u-flex u-pv-small u-border-bottom">
                                    <dt class="u-width-25">Prenom</dt>
                                    <div class="c-field u-mb-small">
                                        <input class="c-input" type="text" id="input2" name="prenom"  value="{{$clients->personne->prenom}}" placeholder="prenom" required>
                                        @if ($errors->has('prenom'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('prenom') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </dl>
                                <dl class="u-flex u-pv-small u-border-bottom">
                                    <dt class="u-width-25">Type pièce d'identité</dt>
                                    <div class="c-field u-mb-small">
                                        <select class="c-input" name="type_id" id="inputtype">
                                            <option value="Passeport" {{ $clients->personne->type_piece === 'Passeport' ? ' selected="selected"' : ''}}>Passeport</option>
                                            <option value="permis_conduire" {{ $clients->personne->type_piece === 'permis_conduire' ? ' selected="selected"' : ''}}>Permis de conduire</option>
                                            <option value="CNI" {{ $clients->personne->type_piece === 'CNI' ? ' selected="selected"' : ''}}>Carte Nationale d'identité</option>
                                        </select>
                                        @if ($errors->has('type_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('type_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </dl>
                                <dl class="u-flex u-pv-small u-border-bottom">
                                    <dt class="u-width-25">Age</dt>
                                    <div class="c-field u-mb-small">
                                        <select class="c-input" name="age" id="inputtype">
                                            <option value="18" {{ $clients->personne->age == 18 ? ' selected="selected"' : ''}}>18</option>
                                            <option value="19" {{ $clients->personne->age == 19 ? ' selected="selected"' : ''}}>19</option>
                                            <option value="20" {{ $clients->personne->age == 20 ? ' selected="selected"' : ''}}>20</option>
                                            <option value="21" {{ $clients->personne->age == 21 ? ' selected="selected"' : ''}}>21</option>
                                            <option value="22" {{ $clients->personne->age == 22 ? ' selected="selected"' : ''}}>22</option>
                                            <option value="23" {{ $clients->personne->age == 23 ? ' selected="selected"' : ''}}>23</option>
                                            <option value="24" {{ $clients->personne->age == 24 ? ' selected="selected"' : ''}}>24</option>
                                            <option value="25" {{ $clients->personne->age == 25 ? ' selected="selected"' : ''}}>25</option>
                                            <option value="26" {{ $clients->personne->age == 26 ? ' selected="selected"' : ''}}>26</option>
                                            <option value="27" {{ $clients->personne->age == 27 ? ' selected="selected"' : ''}}>27</option>
                                            <option value="28" {{ $clients->personne->age == 28 ? ' selected="selected"' : ''}}>28</option>
                                            <option value="29" {{ $clients->personne->age == 29 ? ' selected="selected"' : ''}}>29</option>
                                            <option value="30" {{ $clients->personne->age == 30 ? ' selected="selected"' : ''}}>30</option>
                                            <option value="31" {{ $clients->personne->age == 31 ? ' selected="selected"' : ''}}>31</option>
                                            <option value="32" {{ $clients->personne->age == 32 ? ' selected="selected"' : ''}}>32</option>
                                            <option value="33" {{ $clients->personne->age == 33 ? ' selected="selected"' : ''}}>33</option>
                                            <option value="34" {{ $clients->personne->age == 34 ? ' selected="selected"' : ''}}>34</option>
                                            <option value="35" {{ $clients->personne->age == 35 ? ' selected="selected"' : ''}}>35</option>
                                            <option value="36" {{ $clients->personne->age == 36 ? ' selected="selected"' : ''}}>36</option>
                                            <option value="37" {{ $clients->personne->age == 37 ? ' selected="selected"' : ''}}>37</option>
                                            <option value="38" {{ $clients->personne->age == 38 ? ' selected="selected"' : ''}}>38</option>
                                            <option value="39" {{ $clients->personne->age == 39 ? ' selected="selected"' : ''}}>39</option>
                                            <option value="40" {{ $clients->personne->age == 40 ? ' selected="selected"' : ''}}>40</option>
                                            <option value="41" {{ $clients->personne->age == 41 ? ' selected="selected"' : ''}}>41</option>
                                            <option value="42" {{ $clients->personne->age == 42 ? ' selected="selected"' : ''}}>42</option>
                                            <option value="43" {{ $clients->personne->age == 43 ? ' selected="selected"' : ''}}>43</option>
                                            <option value="44" {{ $clients->personne->age == 44 ? ' selected="selected"' : ''}}>44</option>
                                            <option value="45" {{ $clients->personne->age == 45 ? ' selected="selected"' : ''}}>45</option>
                                            <option value="46" {{ $clients->personne->age == 46 ? ' selected="selected"' : ''}}>46</option>
                                            <option value="47" {{ $clients->personne->age == 47 ? ' selected="selected"' : ''}}>47</option>
                                            <option value="48" {{ $clients->personne->age == 48 ? ' selected="selected"' : ''}}>48</option>
                                            <option value="49" {{ $clients->personne->age == 49 ? ' selected="selected"' : ''}}>49</option>
                                            <option value="50" {{ $clients->personne->age == 50 ? ' selected="selected"' : ''}}>50</option>
                                            <option value="51" {{ $clients->personne->age == 51 ? ' selected="selected"' : ''}}>51</option>
                                            <option value="52" {{ $clients->personne->age == 52 ? ' selected="selected"' : ''}}>52</option>
                                            <option value="53" {{ $clients->personne->age == 53 ? ' selected="selected"' : ''}}>53</option>
                                            <option value="54" {{ $clients->personne->age == 54 ? ' selected="selected"' : ''}}>54</option>
                                            <option value="55" {{ $clients->personne->age == 55 ? ' selected="selected"' : ''}}>55</option>
                                            <option value="56" {{ $clients->personne->age == 56 ? ' selected="selected"' : ''}}>56</option>
                                            <option value="57" {{ $clients->personne->age == 57 ? ' selected="selected"' : ''}}>57</option>
                                            <option value="58" {{ $clients->personne->age == 58 ? ' selected="selected"' : ''}}>58</option>
                                            <option value="59" {{ $clients->personne->age == 59 ? ' selected="selected"' : ''}}>59</option>
                                            <option value="50" {{ $clients->personne->age == 60 ? ' selected="selected"' : ''}}>50</option>
                                            <option value="61" {{ $clients->personne->age == 61 ? ' selected="selected"' : ''}}>61</option>
                                            <option value="62" {{ $clients->personne->age == 62 ? ' selected="selected"' : ''}}>62</option>
                                            <option value="63" {{ $clients->personne->age == 63 ? ' selected="selected"' : ''}}>63</option>
                                            <option value="64" {{ $clients->personne->age == 64 ? ' selected="selected"' : ''}}>64</option>
                                            <option value="65" {{ $clients->personne->age == 65 ? ' selected="selected"' : ''}}>65</option>
                                            <option value="66" {{ $clients->personne->age == 66 ? ' selected="selected"' : ''}}>66</option>
                                            <option value="67" {{ $clients->personne->age == 67 ? ' selected="selected"' : ''}}>67</option>
                                            <option value="68" {{ $clients->personne->age == 68 ? ' selected="selected"' : ''}}>68</option>
                                            <option value="69" {{ $clients->personne->age == 69 ? ' selected="selected"' : ''}}>69</option>
                                            <option value="70" {{ $clients->personne->age == 70 ? ' selected="selected"' : ''}}>70</option>
                                            <option value="71" {{ $clients->personne->age == 71 ? ' selected="selected"' : ''}}>71</option>
                                            <option value="72" {{ $clients->personne->age == 72 ? ' selected="selected"' : ''}}>72</option>
                                            <option value="73" {{ $clients->personne->age == 73 ? ' selected="selected"' : ''}}>73</option>
                                            <option value="74" {{ $clients->personne->age == 74 ? ' selected="selected"' : ''}}>74</option>
                                            <option value="75" {{ $clients->personne->age == 75 ? ' selected="selected"' : ''}}>75</option>
                                            <option value="76" {{ $clients->personne->age == 76 ? ' selected="selected"' : ''}}>76</option>
                                            <option value="77" {{ $clients->personne->age == 77 ? ' selected="selected"' : ''}}>77</option>
                                            <option value="78" {{ $clients->personne->age == 78 ? ' selected="selected"' : ''}}>78</option>
                                            <option value="79" {{ $clients->personne->age == 79 ? ' selected="selected"' : ''}}>79</option>
                                            <option value="80" {{ $clients->personne->age == 80 ? ' selected="selected"' : ''}}>80</option>
                                            <option value="81" {{ $clients->personne->age == 81 ? ' selected="selected"' : ''}}>81</option>
                                            <option value="82" {{ $clients->personne->age == 82 ? ' selected="selected"' : ''}}>82</option>
                                            <option value="83" {{ $clients->personne->age == 83 ? ' selected="selected"' : ''}}>83</option>
                                            <option value="84" {{ $clients->personne->age == 84 ? ' selected="selected"' : ''}}>84</option>
                                            <option value="85" {{ $clients->personne->age == 85 ? ' selected="selected"' : ''}}>85</option>
                                            <option value="86" {{ $clients->personne->age == 86 ? ' selected="selected"' : ''}}>86</option>
                                            <option value="87" {{ $clients->personne->age == 87 ? ' selected="selected"' : ''}}>87</option>
                                            <option value="88" {{ $clients->personne->age == 88 ? ' selected="selected"' : ''}}>88</option>
                                            <option value="89" {{ $clients->personne->age == 89 ? ' selected="selected"' : ''}}>89</option>
                                            <option value="90" {{ $clients->personne->age == 90 ? ' selected="selected"' : ''}}>90</option>
                                            <option value="91" {{ $clients->personne->age == 91 ? ' selected="selected"' : ''}}>91</option>
                                            <option value="92" {{ $clients->personne->age == 92 ? ' selected="selected"' : ''}}>92</option>
                                            <option value="93" {{ $clients->personne->age == 93 ? ' selected="selected"' : ''}}>93</option>
                                            <option value="94" {{ $clients->personne->age == 94 ? ' selected="selected"' : ''}}>94</option>
                                            <option value="95" {{ $clients->personne->age == 95 ? ' selected="selected"' : ''}}>95</option>
                                            <option value="96" {{ $clients->personne->age == 96 ? ' selected="selected"' : ''}}>96</option>
                                            <option value="97" {{ $clients->personne->age == 97 ? ' selected="selected"' : ''}}>97</option>
                                            <option value="98" {{ $clients->personne->age == 98 ? ' selected="selected"' : ''}}>98</option>
                                            <option value="99" {{ $clients->personne->age == 99 ? ' selected="selected"' : ''}}>99</option>
                                            <option value="100" {{ $clients->personne->age == 100 ? ' selected="selected"' : ''}}>100</option>
                                        </select>
                                        @if ($errors->has('age'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('age') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </dl>
                                <dl class="u-flex u-pv-small">
                                    <dt class="u-width-25">Adresse</dt>
                                    <div class="c-field u-mb-small">
                                        <textarea class="c-input" name="adresse" id="adresse" rows="5" placeholder="adresse" required>{{$clients->personne->adresse}}</textarea>
                                        @if ($errors->has('adresse'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('adresse') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </dl>
                            </div> 
                        </div>
                       
                        <button class="c-btn c-btn--success c-btn--fullwidth" type="submit">Modifier le client</button>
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
</script>
@endpush