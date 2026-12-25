@extends('layouts.interface')
@section('title','Destination')
@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <main>
                <br>
                <form method="POST" action="{{ route('config.lieu_save') }}" enctype='multipart/form-data'
                    aria-label="{{ __('Register') }}">
                    @csrf
                    <h2 class="u-h3 u-mb-small">Lieu</h2>
                    <div class="c-card u-p-medium u-text-small u-mb-small">
                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-25">Départ transport
                            </dt>
                            <div class="c-field u-mb-small">
                                <select class="c-input input-code" name="depart[]" multiple="multiple">
                                    @foreach($data['depart'] as $depart)
                                        <option selected="selected">{{$depart}}</option>
                                    @endforeach
                                </select>                                
                                @if ($errors->has('adresse'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('adresse') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </dl>
                        <dl class="u-flex u-pv-small u-border-bottom"">
                            <dt class="u-width-25">Arrivee transport
                            </dt>
                            <div class="c-field u-mb-small">
                                <select class="c-input input-code" name="arrivee[]" multiple="multiple">
                                    @foreach($data['arrivee'] as $arrivee)
                                        <option selected="selected">{{$arrivee}}</option>
                                    @endforeach
                                </select>                                
                                @if ($errors->has('adresse'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('adresse') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </dl>
                        <dl class="u-flex u-pv-small">
                            <dt class="u-width-25">Region Location
                            </dt>
                            <div class="c-field u-mb-small">
                                <select class="c-input input-code" name="region[]"  multiple="multiple">
                                    @foreach($data['region'] as $region)
                                        <option selected="selected">{{$region}}</option>
                                    @endforeach
                                </select>                                
                                @if ($errors->has('adresse'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('adresse') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </dl>
                    </div>
                    <button class="c-btn c-btn--success c-btn--fullwidth" type="submit">Enregistrer</button>
                </form>
        </div>
        </main>
    </div>
</div>
</div>
@endsection
@push('scripts')
<script>
$(".input-code").select2({
  tags: true,
  tokenSeparators: [',']
});
</script>
@endpush
