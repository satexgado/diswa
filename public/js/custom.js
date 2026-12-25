
// Custom JS for the Theme

// Config 
//-------------------------------------------------------------

var companyName = "Car Rental Station"; // Enter your event title
var showCode = true;


// Initialize Tooltip  
//-------------------------------------------------------------

$('.my-tooltip').tooltip();



// Initialize jQuery Placeholder  
//-------------------------------------------------------------

$('input, textarea').placeholder();



// Toggle Header / Nav  
//-------------------------------------------------------------

$(document).on("scroll",function(){
  if($(document).scrollTop()>39){
    $("header").removeClass("large").addClass("small");
  }
  else{
    $("header").removeClass("small").addClass("large");
  }
});

function maxTrans(maximum)
{
  $("#nombre-select").attr("max",maximum);
  console.log(typeof($("#nombre-select").val()))
  $("#nombre-select").val(1)
}


// Vehicles Tabs / Slider  
//-------------------------------------------------------------

$(".vehicle-data").hide();
var activeVehicleData = $(".vehicle-nav .active a").attr("href");
$(activeVehicleData).show(); 

$(".vehicle-nav li").on("click", function(){

  $(".vehicle-nav .active").removeClass("active");
  $(this).addClass('active');

  $(activeVehicleData).fadeOut( "slow", function() {
    activeVehicleData = $(".vehicle-nav .active a").attr("href");
    $(activeVehicleData).fadeIn("slow", function() {});
  });

  return false;
});



// Vehicles Responsive Nav  
//-------------------------------------------------------------

$("<div />").appendTo("#vehicle-nav-container").addClass("styled-select-vehicle-data");
$("<select />").appendTo(".styled-select-vehicle-data").addClass("vehicle-data-select");
$("#vehicle-nav-container a").each(function() {
  var el = $(this);
  $("<option />", {
    "value"   : el.attr("href"),
    "text"    : el.text()
  }).appendTo("#vehicle-nav-container select");
});

$(".vehicle-data-select").change(function(){
  $(activeVehicleData).fadeOut( "slow", function() {
    activeVehicleData = $(".vehicle-data-select").val();
    $(activeVehicleData).fadeIn("slow", function() {});
  });

  return false;
});



// Initialize Datepicker
//-------------------------------------------------------------------------------
/*$('.datepicker').datepicker().on('changeDate', function(){
  $(this).datepicker('hide');
});*/
;(function($){
  $.fn.datepicker.dates['fr'] = {
    days: ["Dimanche", "Lundi", "Mardi", "Mercredi", "Jeudi", "Vendredi", "Samedi", "Dimanche"],
		daysShort: ["Dim", "Lun", "Mar", "Mer", "Jeu", "Ven", "Sam", "Dim"],
		daysMin: ["di", "lu", "ma", "me", "je", "ve", "sa", "di"],
		months: ["Janvier", "Février", "Mars", "Avril", "Mai", "Juin", "Juillet", "Août", "Septembre", "Octobre", "Novembre", "Décembre"],
		monthsShort: ["Jan", "Fev", "Mar", "Avr", "Mai", "Jui", "Jul", "Aou", "Sep", "Oct", "Nov", "Dec"],
  today: "Aujourd'hui",
  monthsTitle: "Mois",
  clear: "Effacer",
  weekStart: 1,
  format: "dd/mm/yyyy"
  };
}(jQuery));

var date = moment().minutes(0).hours(0)
      .add(2,'d') //replace 2 with number of days you want to add
      .toDate(); 

$('#date-select').datetimepicker({
    locale:'fr',
    format: 'DD/MM/YYYY HH:00',
    defaultDate:date,
    minDate:date
});

$('.input-daterange').datepicker({startDate:date, language: 'fr'});
$('#pick-up-date').on('hide', function () {
  var d = $('#pick-up-date').datepicker('getDate');
  $('#drop-off-date').datepicker('setDates', d);
  $('#drop-off-date').datepicker('setStartDate', $('#pick-up-date').datepicker('getDate'));
  d.setDate(d.getDate() + 19);
  $('#drop-off-date').datepicker('setEndDate', d);
});
// Toggle Drop-Off Location
//-------------------------------------------------------------------------------
$(".input-group.drop-off").hide();
$(".different-drop-off").on("click", function(){
	$(".input-group.drop-off").toggle();
  $(".autocomplete-suggestions").css("width", $('.pick-up .autocomplete-location').outerWidth());
  return false;
});



// Scroll to Top Button
//-------------------------------------------------------------------------------

$(window).scroll(function(){
  if ($(this).scrollTop() > 100) {
    $('.scrollup').removeClass("animated fadeOutRight");
    $('.scrollup').fadeIn().addClass("animated fadeInRight");
  } else {
    $('.scrollup').removeClass("animated fadeInRight");
    $('.scrollup').fadeOut().addClass("animated fadeOutRight");
  }
});

$('.scrollup, .navbar-brand').click(function(){
  $("html, body").animate({ scrollTop: 0 }, 'slow', function(){
    $("nav li a").removeClass('active');
  });
  return false;
});



// Location Map Function
//-------------------------------------------------------------------------------

function loadMap(addressData){

  var path = document.URL;
      path = path.substring(0, path.lastIndexOf("/") + 1)

  var locationContent = "<h2>"+companyName+"</h2>"
  + "<p>"+addressData+"</p>";

  $('#locations .map').gmap3({
    map: {
      options: {
        maxZoom: 15,
        scrollwheel: false,
      }  
    },
    infowindow:{
     address: addressData,
     options:{
       content: locationContent
     }
   },
   marker:{
    address: addressData,
    options: {
      icon: new google.maps.MarkerImage(
        path+"img/mapmarker.png",
        new google.maps.Size(59, 58, "px", "px"), 
        new google.maps.Point(0, 0),    //sets the origin point of the icon
        new google.maps.Point(29, 34)   //sets the anchor point for the icon
        )
    }
  }
},
"autofit" );
}

loadMap(locations[0].value);

$("#location-map-select").append('<option value="'+locations[0].value+'">Please select a location</option>');  
$.each(locations, function( index, value ) {
  var option = '<option value="'+value.value+'">'+value.value+'</option>';
  $("#location-map-select").append(option);
});

$('#location-map-select').on('change', function() {
  $('#locations .map').gmap3('destroy');
  loadMap(this.value);
});



// Scroll To Animation
//-------------------------------------------------------------------------------

var scrollTo = $(".scroll-to");

scrollTo.click( function(event) {
  $('.modal').modal('hide');
  var position = $(document).scrollTop();
  var scrollOffset = 110;

  if(position < 39)
  {
    scrollOffset = 260;
  }

  var marker = $(this).attr('href');
  $('html, body').animate({ scrollTop: $(marker).offset().top - scrollOffset}, 'slow');

  return false;
});



// setup autocomplete - pulling from locations-autocomplete.js
//-------------------------------------------------------------------------------

$('.autocomplete-location').autocomplete({
  lookup: locations
});



// Newsletter Form
//-------------------------------------------------------------------------------

$( "#newsletter-form" ).submit(function() {

  $('#newsletter-form-msg').addClass('hidden');
  $('#newsletter-form-msg').removeClass('alert-success');
  $('#newsletter-form-msg').removeClass('alert-danger');

  $('#newsletter-form input[type=submit]').attr('disabled', 'disabled');

  $.ajax({
    type: "POST",
    url: "php/newsletter.php",
    data: $("#newsletter-form").serialize(),
    dataType: "json",
    success: function(data) {

      if('success' == data.result)
      {
        $('#newsletter-form-msg').css('visibility','visible').hide().fadeIn().removeClass('hidden').addClass('alert-success');
        $('#newsletter-form-msg').html(data.msg[0]);
        $('#newsletter-form input[type=submit]').removeAttr('disabled');
        $('#newsletter-form')[0].reset();
      }

      if('error' == data.result)
      {
        $('#newsletter-form-msg').css('visibility','visible').hide().fadeIn().removeClass('hidden').addClass('alert-danger');
        $('#newsletter-form-msg').html(data.msg[0]);
        $('#newsletter-form input[type=submit]').removeAttr('disabled');
      }

    }
  });

  return false;
});



// Contact Form
//-------------------------------------------------------------------------------

$( "#contact-form" ).submit(function() {

  $('#contact-form-msg').addClass('hidden');
  $('#contact-form-msg').removeClass('alert-success');
  $('#contact-form-msg').removeClass('alert-danger');

  $('#contact-form input[type=submit]').attr('disabled', 'disabled');

  $.ajax({
    type: "POST",
    url: "php/contact.php",
    data: $("#contact-form").serialize(),
    dataType: "json",
    success: function(data) {

      if('success' == data.result)
      {
        $('#contact-form-msg').css('visibility','visible').hide().fadeIn().removeClass('hidden').addClass('alert-success');
        $('#contact-form-msg').html(data.msg[0]);
        $('#contact-form input[type=submit]').removeAttr('disabled');
        $('#contact-form')[0].reset();
      }

      if('error' == data.result)
      {
        $('#contact-form-msg').css('visibility','visible').hide().fadeIn().removeClass('hidden').addClass('alert-danger');
        $('#contact-form-msg').html(data.msg[0]);
        $('#contact-form input[type=submit]').removeAttr('disabled');
      }

    }
  });

  return false;
});



// Car Select Form
//-------------------------------------------------------------------------------

$( "#car-select-form" ).submit(function() {

  var selectedCar = $("#car-select").find(":selected").text();
  var selectedCarVal = $("#car-select").find(":selected").val();
  var selectedCarId = $("#car-select").find(":selected").attr('data-id');  
  var selectedCarPrice = $("#car-select").find(":selected").attr('data-price');  
  var selectedCarImage = $("#car-select").val();
  var pickupLocation = $("#pick-up-location").val();
  var dropoffLocation = $("#drop-off-location").val();
  var pickUpDate = $("#pick-up-date").val();
  var pickUpTime = $("#pick-up-time").val();
  var dropOffDate = $("#drop-off-date").val();
  var dropOffTime = $("#drop-off-time").val();

  var date2 = moment($('#drop-off-date').datepicker('getDate'));
  var date1 = moment($('#pick-up-date').datepicker('getDate'));
  var diffInDays = date2.diff(date1, 'days') + 1;
  selectedCarPrice = selectedCarPrice * diffInDays;

  var error = 0;

  if(validateNotEmpty(selectedCarVal)) { error = 1; }
  if(validateNotEmpty(pickupLocation)) { error = 1; }
  if(validateNotEmpty(pickUpDate)) { error = 1; }
  if(validateNotEmpty(dropOffDate)) { error = 1; }

  if(0 == error)
  {

    $("#selected_car_ph").html(selectedCar);
    $("#selected_car").val(selectedCarId);
    $("#selected_vehicle_image").attr('src', selectedCarImage);

    $("#pickup_location_ph").html(pickupLocation);
    $("#pickup_location").val(pickupLocation);

    $("#prix_location_ph").html(selectedCarPrice+ " FCFA");
    $("#prix_location").html(selectedCarPrice);
    
    if("" == dropoffLocation)
    {
      $("#dropoff_location_ph").html(pickupLocation);
      $("#dropoff_location").val(pickupLocation);
    }
    else
    {
      $("#dropoff_location_ph").html(dropoffLocation);
      $("#dropoff_location").val(dropoffLocation);
    }
    
    $("#pick_up_date_ph").html(pickUpDate);
    $("#pick_up_time_ph").html(pickUpTime);
    $("#pick_up").val(moment($('#pick-up-date').datepicker('getDate')).format('MM/DD/YYYY'));

    $("#drop_off_date_ph").html(dropOffDate);
    $("#drop_off").val(moment($('#drop-off-date').datepicker('getDate')).format('MM/DD/YYYY'));

    $('#checkoutModal').modal();
  }
  else
  {
    $('#car-select-form-msg').css('visibility','visible').hide().fadeIn().removeClass('hidden').delay(2000).fadeOut();
  }

  return false;
});


$( "#transport-select-form" ).submit(function() {

  var pickupLocation = $("#depart-select").val();
  var dropoffLocation = $("#arrivee-select").val();
  var pickUpDate = $("#date-select").val();
  var typeTrans  = $('input[name=type_trans]:checked', '#transport-select-form').val();
  var nombreTrans = $("#nombre-select").val();

  var error = 0;


  if(validateNotEmpty(dropoffLocation)) { error = 1; }
  if(validateNotEmpty(pickupLocation)) { error = 1; }
  if(validateNotEmpty(pickUpDate)) { error = 1; }
  if(validateNotEmpty(typeTrans)) { error = 1; }

  if(0 == error)
  {
    if(tarification){
        var prix = tarification.find(item => item.min <= nombreTrans && item.max >= nombreTrans && item.type === typeTrans && item.depart === pickupLocation && item.arrivee === dropoffLocation);

        if(!prix){
          prix = tarification.find(item => item.min <= 0 && item.max >= 0 && item.type === typeTrans);
        }
        prix = prix['prix'] * nombreTrans;
        $("#prix_transport_ph").html(prix+ " FCFA");
        $("#prix_transport").val(prix);
    } else{
        $("#prix_transport_ph").html("Veuillez contactez la structure");
    }

    $("#pickup_2_location_ph").html(pickupLocation+" - "+dropoffLocation);
    $("#pickup_2_location").val(pickupLocation);
    $("#dropoff_2_location").val(dropoffLocation);

    $("#type_location_ph").html(typeTrans);
    $("#type_location").val(typeTrans);

    $("#nombre_location_ph").html(nombreTrans);
    $("#nombre_location").val(nombreTrans);
    
    $("#pick_up_2_date_ph").html(pickUpDate);
    $("#pick_up_2").val(moment($('#date-select').data("DateTimePicker").getDate()).format('MM/DD/YYYY HH:00'));

    $('#checkoutModal2').modal();
  }
  else
  {
    $('#transport-select-form-msg').css('visibility','visible').hide().fadeIn().removeClass('hidden').delay(2000).fadeOut();
  }

  return false;
});


// Check Out Form
//-------------------------------------------------------------------------------

$( "#checkout-form" ).submit(function() {

  $('#checkout-form').addClass("loadtest");

  $('#checkout-form-msg').addClass('hidden');
  $('#checkout-form-msg').removeClass('alert-success');
  $('#checkout-form-msg').removeClass('alert-danger');

  $('#checkout-form input[type=submit]').attr('disabled', 'disabled');

  $.ajax({
    type: "POST",
    url: location_save,
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    data: $("#checkout-form").serialize(),
    dataType: "json",
    success: function(data) {
      $('#checkout-form').removeClass("loadtest");
      if('success' == data.result)
      {
        $('#checkout-form-msg').css('visibility','visible').hide().fadeIn().removeClass('hidden').addClass('alert-success');
        $('#checkout-form-msg').html(data.msg);
        $('#checkout-form input[type=submit]').removeAttr('disabled');
        $('.modal').modal('hide');

        /*
          setTimeout(function(){
            $('.modal').modal('hide');
            $('#checkout-form-msg').addClass('hidden');
            $('#checkout-form-msg').removeClass('alert-success');

          }, 5000);
        */

        $("#responseModal-msg").html(data.msg);
        $('#responseModal').modal();

        $('#isSucces').slideToggle();
        setTimeout(function(){ $('#isSucces').slideToggle(); }, 10000);

      }

      if('error' == data.result)
      {
        $('#checkout-form-msg').css('visibility','visible').hide().fadeIn().removeClass('hidden').addClass('alert-danger');
        $('#checkout-form-msg').html(data.msg[0]);
        $('#checkout-form input[type=submit]').removeAttr('disabled');
      }

    }
  });

return false;
});

$( "#checkout-2-form" ).submit(function() {
  $('#checkout-2-form').addClass("loadtest");

  $('#checkout-2-form-msg').addClass('hidden');
  $('#checkout-2-form-msg').removeClass('alert-success');
  $('#checkout-2-form-msg').removeClass('alert-danger');

  $('#checkout-2-form input[type=submit]').attr('disabled', 'disabled');


  $.ajax({
    type: "POST",
    url: transport_save,
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    data: $("#checkout-2-form").serialize(),
    dataType: "json",
    success: function(data) {
      $('#checkout-2-form').removeClass("loadtest");
      if('success' == data.result)
      {
        $('#checkout-2-form-msg').css('visibility','visible').hide().fadeIn().removeClass('hidden').addClass('alert-success');
        $('#checkout-2-form-msg').html(data.msg);
        $('#checkout-2-form input[type=submit]').removeAttr('disabled');
        $('.modal').modal('hide');

        /*setTimeout(function(){
          $('.modal').modal('hide');
          $('#checkout-2-form-msg').addClass('hidden');
          $('#checkout-2-form-msg').removeClass('alert-success');
        }, 5000);*/

        $("#responseModal-msg").html(data.msg);
        $('#responseModal').modal();
        
        $('#isSucces').slideToggle();
        setTimeout(function(){ $('#isSucces').slideToggle(); }, 10000);
      }

      if('error' == data.result)
      {
        $('#checkout-2-form-msg').css('visibility','visible').hide().fadeIn().removeClass('hidden').addClass('alert-danger');
        $('#checkout-2-form-msg').html(data.msg);
        $('#checkout-2-form input[type=submit]').removeAttr('disabled');
      }
    }
  });

return false;
});


// Not Empty Validator Function
//-------------------------------------------------------------------------------

function validateNotEmpty(data){
  if (data == ''){
    return true;
  }else{
    return false;
  }
}

function showCodeClient()
{
  if(showCode)
  {
    $('.code-client').show();
    $(".input-code").prop('required',true);
    $(".input-client").prop('required',false);
    $('.no-code-client').hide();
    $('.deja_2_client').val('oui');
    showCode = false;
  }else{
    $('.code-client').hide();
    $('.no-code-client').show();
    $(".input-client").prop('required',true);
    $('.deja_2_client').val('non');
    $(".input-code").prop('required',false);
    showCode = true;
  }
}

