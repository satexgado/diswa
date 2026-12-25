@extends('layouts.interface')
@section('title','Nouveau client')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <main>
                <br>
                <a href="{{route('clients.index')}}">                
                    <div class="blockHead"><span class="blocktext">retour à la liste des clients </span></div>
                </a>
                <form method="POST"  action="{{ route('clients.store') }}" enctype='multipart/form-data' aria-label="{{ __('Register') }}">
                    @csrf
                    @if(request()->get('link'))
                    <input type="hidden" name="link" value="{{request()->get('link')}}">
                    @endif
                    <h2 class="u-h3 u-mb-small">Nouveau client</h2>
                    <div class="c-card u-p-medium u-text-small u-mb-small">
                        <div class="row">
                            <div class="col-md-6">
                                <dl class="u-flex u-pv-small u-border-bottom">
                                    <dt class="u-width-25">Nom</dt>
                                    <div class="c-field u-mb-small">
                                        <input class="c-input" type="text" id="input2" name="nom"  value="{{ old('nom') }}" placeholder="nom" required>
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
                                        <input class="c-input input-phone" type="text" id="input2" name="telephone"  value="{{ old('telephone') }}" placeholder="telephone" required>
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
                                        <input class="c-input" type="text" id="input3" name="num_id"  value="{{ old('num_id') }}" placeholder="numéro de piece" required>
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
                                        <input class="c-input" type="email" id="input5" name="email"  value="{{ old('email') }}" placeholder="email.com" required>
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
                                        <input class="c-input" type="text" id="input3" name="city"  value="{{ old('city') }}" placeholder="ville" required>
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
                                        <input class="c-input" type="text" id="input2" name="prenom"  value="{{ old('prenom') }}" placeholder="prenom" required>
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
                                            <option value="Passeport">Passeport</option>
                                            <option value="permis_conduire">Permis de conduire</option>
                                            <option value="CNI">Carte Nationale d'identité</option>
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
                                            <option value="18">18</option>
                                            <option value="19">19</option>
                                            <option value="20">20</option>
                                            <option value="21">21</option>
                                            <option value="22">22</option>
                                            <option value="23">23</option>
                                            <option value="24">24</option>
                                            <option value="25">25</option>
                                            <option value="26">26</option>
                                            <option value="27">27</option>
                                            <option value="28">28</option>
                                            <option value="29">29</option>
                                            <option value="30">30</option>
                                            <option value="31">31</option>
                                            <option value="32">32</option>
                                            <option value="33">33</option>
                                            <option value="34">34</option>
                                            <option value="35">35</option>
                                            <option value="36">36</option>
                                            <option value="37">37</option>
                                            <option value="38">38</option>
                                            <option value="39">39</option>
                                            <option value="40">40</option>
                                            <option value="41">41</option>
                                            <option value="42">42</option>
                                            <option value="43">43</option>
                                            <option value="44">44</option>
                                            <option value="45">45</option>
                                            <option value="46">46</option>
                                            <option value="47">47</option>
                                            <option value="48">48</option>
                                            <option value="49">49</option>
                                            <option value="50">50</option>
                                            <option value="51">51</option>
                                            <option value="52">52</option>
                                            <option value="53">53</option>
                                            <option value="54">54</option>
                                            <option value="55">55</option>
                                            <option value="56">56</option>
                                            <option value="57">57</option>
                                            <option value="58">58</option>
                                            <option value="59">59</option>
                                            <option value="50">50</option>
                                            <option value="61">61</option>
                                            <option value="62">62</option>
                                            <option value="63">63</option>
                                            <option value="64">64</option>
                                            <option value="65">65</option>
                                            <option value="66">66</option>
                                            <option value="67">67</option>
                                            <option value="68">68</option>
                                            <option value="69">69</option>
                                            <option value="70">70</option>
                                            <option value="71">71</option>
                                            <option value="72">72</option>
                                            <option value="73">73</option>
                                            <option value="74">74</option>
                                            <option value="75">75</option>
                                            <option value="76">76</option>
                                            <option value="77">77</option>
                                            <option value="78">78</option>
                                            <option value="79">79</option>
                                            <option value="80">80</option>
                                            <option value="81">81</option>
                                            <option value="82">82</option>
                                            <option value="83">83</option>
                                            <option value="84">84</option>
                                            <option value="85">85</option>
                                            <option value="86">86</option>
                                            <option value="87">87</option>
                                            <option value="88">88</option>
                                            <option value="89">89</option>
                                            <option value="90">90</option>
                                            <option value="91">91</option>
                                            <option value="92">92</option>
                                            <option value="93">93</option>
                                            <option value="94">94</option>
                                            <option value="95">95</option>
                                            <option value="96">96</option>
                                            <option value="97">97</option>
                                            <option value="98">98</option>
                                            <option value="99">99</option>
                                            <option value="100">100</option>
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
                                        <textarea class="c-input" name="adresse" id="adresse" rows="5" value="{{ old('adresse') }}" placeholder="adresse" required></textarea>
                                        @if ($errors->has('adresse'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('adresse') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </dl>
                            </div> 
                        </div>
                       

                        <button class="c-btn c-btn--success c-btn--fullwidth" type="submit">Creer un client</button>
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
