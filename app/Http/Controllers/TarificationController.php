<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tarification;
use Illuminate\Support\Facades\Storage;

class TarificationController extends Controller
{
    public function index()
    {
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
        $data['type'] = array(
           'seul' => 'Seul ou accompagnée'
            ,'covoiturage' => 'Co-voiturage'
        );
        $data['tarif'] = Tarification::where('min','!=',0)->get();
        $data['prix_seul'] = Tarification::firstOrCreate(['min' => 0,'type' => 'seul','max'=> 0]);
        $data['prix_co'] = Tarification::firstOrCreate(['min' => 0,'type' => 'covoiturage','max'=> 0]);
        $data['tarif'] = Tarification::where('min','!=',0)->get();
        return view('tarification.index',['data' => $data]);
    }

    public function create(Request $request)
    {
        Tarification::updateOrCreate([
            'type' => 'seul',
            'min' => 0,
            'max'=> 0],[
            'prix' => $request->prix_seul,
            'type' => 'seul',
            'min' => 0,
            'max'=> 0
        ]);

        Tarification::updateOrCreate([
            'type' => 'covoiturage',
            'min' => 0,
            'max'=> 0],[
            'prix' => $request->prix_co,
            'type' => 'covoiturage',
            'min' => 0,
            'max'=> 0
        ]);

        if($request->tarif){
            foreach($request->tarif as $tarif)
            {
                Tarification::create([
                    'prix' => $tarif["prix"],
                    'type' => $tarif["type"],
                    'min' => $tarif["min"],
                    'max'=> $tarif["max"],
                    'depart' => $tarif["depart"],
                    'arrivee'=> $tarif["arrivee"]
                ]);
            }

        }

        if($request->update){
            foreach($request->update as $tarif)
            {
                //dd($tarif);
                $item = Tarification::find($tarif["id"]); 
                if (!is_null($item)) {
                    $item->fill([
                      'prix' => $tarif["prix"],
                        'type' => $tarif["type"],
                        'min' => $tarif["min"],
                        'max'=> $tarif["max"],
                        'depart' => $tarif["depart"],
                        'arrivee'=> $tarif["arrivee"]  
                    ])->save();
                }  
            }
        }

        if($request->deleted){
            foreach($request->deleted as $tarif)
            {
                //dd($tarif);
                $item = Tarification::find($tarif); 
                $item->delete();
            }
        }
        return back();
    }
   
}
