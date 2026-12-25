@extends('layouts.interface')
@section('title','Destination')
@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <main>
                <br>
                <form method="POST" action="{{ route('config.lieu_save') }}" enctype='multipart/form-data' aria-label="{{ __('Register') }}">
                    @csrf
                    <h2 class="u-h3 u-mb-small">Lieu</h2>
                    <div class="c-card u-p-medium u-text-small u-mb-small">
                        <h2>Carroussel</h2>
                        <hr class="style15">
                        <br>
                        <div class="row">
                            <div class="col-md-6">
                                <dl class="u-flex  u-border-bottom" style="height:100%;">
                                    <dt>
                                        Image 
                                    </dt>
                                    <dd>
                                        <a class="c-project__img">
                                            <img  src="{{ asset('img/vehicules.svg') }}" alt="Edgar's Face" id="carroussel_photo">
                                        </a>
                                        <label for="carroussel_imp" class="c-field__label">Modifier Photo...</label>
                                        <input id="carroussel_imp" name="photo" type='file' style="visibility:hidden;" accept="image/*" style="width:100%" >             
                                    </dd>     
                                </dl>
                            </div> 
                            <div class="col-md-6">
                                <dl class="u-flex  u-border-bottom" style="height:100%;">
                                    <dt>
                                        Image 
                                    </dt>
                                    <dd>
                                        <a class="c-project__img">
                                            <img  src="{{ asset('img/vehicules.svg') }}" alt="Edgar's Face" id="carroussel_photo2">
                                        </a>
                                        <label for="carroussel_imp2" class="c-field__label">Modifier Photo...</label>
                                        <input id="carroussel_imp2" name="photo" type='file' style="visibility:hidden;" accept="image/*" style="width:100%" >             
                                    </dd>     
                                </dl>
                            </div> 
                        </div>
                        <ul class="nav nav-tabs  nav-justified">
                            <li class="active"><a data-toggle="tab" href="#home"><img src="{{ asset('img/flags/France.png') }}" alt="france"> Francais</a></li>
                            <li><a data-toggle="tab" href="#menu1"><img src="{{ asset('img/flags/United-Kingdom.png') }}" alt="usa"> Anglais</a></li>
                        </ul>

                        <div class="tab-content">
                            <div id="home" class="tab-pane fade in active">
                                <h3>HOME</h3>
                                <p>Some content.</p>
                            </div>
                            <div id="menu1" class="tab-pane fade">
                                <h3>Menu 1</h3>
                                <p>Some content in menu 1.</p>
                            </div>
                        </div>
                    </div>
                    <button class="c-btn c-btn--success c-btn--fullwidth" type="submit">Enregistrer</button>
                </form>
        </div>
        </main>
    </div>
</div>
@endsection
@push('scripts')
<script src="{{ asset('js/bootstrap.min.js') }}"></script>
<script>
    function readURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            
            reader.onload = function (e) {
                $('#carroussel_photo').attr('src', e.target.result);
            }            
            reader.readAsDataURL(input.files[0]);
        }
    }
    $("#carroussel_imp").change(function(){
        readURL(this);
    });
    function readURL3(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            
            reader.onload = function (e) {
                $('#carroussel_photo2').attr('src', e.target.result);
            }            
            reader.readAsDataURL(input.files[0]);
        }
    }
    $("#carroussel_imp2").change(function(){
        readURL3(this);
    });
</script>
@endpush
