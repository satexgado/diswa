<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehicule;
use App\Models\LogActivity;

class LogController extends Controller
{
    public function index(Request $request)
    {
        $page = $request->has('page')? $request->page : 1;
        $items = $request->has('rows')? $request->rows : 10;
        $data=[];
        $data['page']=$page;
        $data['items']=$items;

        $jour = $request->has('jour')?$request->jour:'%';
        $mois = $request->has('mois')?$request->mois:'%';
        $annee = $request->has('annee')?$request->annee:'%';

        $data['mois'] = array(
            '%' => 'Mois',
            '1' => 'Janvier',
            '2' => 'Fevrier',
            '3' => 'Mars',
            '4' => 'Avril',
            '5' => 'Mai',
            '6' => 'Juin',
            '7' => 'Juiller',
            '8' => 'Aout',
            '9' => 'Septembre',
            '10' => 'Octobre',
            '11' => 'Novembre',
            '12' => 'Decembre'
        );

        $data['rows'] = LogActivity::with(['user','user.personne','user.roles'])->orderBy('id','DESC')
            ->whereDay('created_at','LIKE',$jour)
            ->whereMonth('created_at','LIKE',$mois)
            ->whereYear('created_at','LIKE',$annee)
            ->paginate($items);

        // load the view and pass the LogActivitys
        return view('log.index',['data' => $data]);
    }

    public function show($id)
    {
        // get  the LogActivity
        $agents = LogActivity::with(['user','user.personne','user.roles'])->findOrFail($id);

        // load the view and pass the LogActivity
        return view('log.show',['agents' => $agents]);;
    }
}
