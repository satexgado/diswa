<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehicule;
use App\Models\Tarification;

use Auth;
use Illuminate\Support\Facades\Storage;

class MainController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // get all the vehicules
        $vehicules = Vehicule::all();

        $tarif = Tarification::all();
        if($tarif->isEmpty())
        {
            $tarif = 0;
        }

        if(Storage::disk('public')->exists('lieu.json'))
        {
            $data = json_decode(Storage::get('lieu.json'),true);
        }
        else{
            $data = [] ;

            $data['depart'] = array(
                'Dakar' => 'Dakar'
            );

            $data['arrivee'] = array(
                'Aéroport Blaise Diagne' => 'Aéroport Blaise Diagne',
                'Mbour' => 'Mbour',
                'Thies' => 'Thiès',
            );

            $data['region'] = array(
                'Dakar' => 'Dakar',
                'St Louis' => 'St Louis',
                'Thiès' => 'Thiès',
                'Tombacounda' => 'Tombacounda',
                'Matam' => 'Matam',
                'Louga' => 'Louga',
            );  
        }

        // load the view and pass the vehicules
        return view('welcome',['vehicules' => $vehicules, 'tarif' => $tarif, 'data' => $data]);
    }
}