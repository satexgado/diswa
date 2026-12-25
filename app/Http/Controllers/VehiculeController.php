<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehicule;
use App\Models\LogActivity;

use Auth;

class VehiculeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $page = $request->has('page')? $request->page : 1;
        $items = $request->has('rows')? $request->rows : 8;
        $data=[];
        $data['page']=$page;
        $data['items']=$items;


        $data['rows'] = Vehicule::forPage($page,$items)->orderBy('id','DESC')->get();
        $data['total'] = Vehicule::count();

        // load the view and pass the vehicules
        return view('vehicules.index',['data' => $data]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('vehicules.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $path_logo = null;

        if($request->hasFile('photo'))
        {
            $path_logo = $request->file('photo')->store('img/'.date('Y').'/'.date('F'));
        }

        /*
            $this->validate($request, [
                'modele' => 'required',
                'porte' => 'required',
                'siege' => 'required',
                'volume' => 'required',
                'boite' => 'required',
                'climatisation' => 'required',
                'prix'  => 'required',
            ]);
        */
            
        $vehicule = Vehicule::create([
            'user_id' => Auth::id(),
            'libelle' => $request->libelle,
            'modele' => $request->modele,
            'image' => $path_logo,
            'porte' => $request->porte,
            'siege' => $request->siege,
            'volume' => $request->volume,
            'boite_vitesse' => $request->boite,
            'climatisation' => $request->climatisation,
            'prix'  => $request->prix,
            'type' => $request->type,
        ]);

        $log = LogActivity::create([
            'user_id' => Auth::id(),
            'description' => "creation d'un nouveau véhicule ".$vehicule->libelle." (".$vehicule->modele.")",
            'objet_type' => 'vehicules',
            'objet_id' => $vehicule->id
        ]);
    
        return redirect()->route('vehicules.show', ['id' => $vehicule->id]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        // get  the vehicule
        $vehicules = Vehicule::findOrFail($id);

        // load the view and pass the vehicule
        return view('vehicules.show',['vehicules' => $vehicules]);;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        // get  the vehicule
        $vehicules = Vehicule::findOrFail($id);

        // load the view and pass the vehicule
        return view('vehicules.edit',['vehicules' => $vehicules]);;
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $item = Vehicule::findOrFail($id);

        $path_logo = null;

        

        $this->validate($request, [
            'modele' => 'required',
            'porte' => 'required',
            'libelle' => 'required',
            'siege' => 'required',
            'volume' => 'required',
            'boite' => 'required',
            'climatisation' => 'required',
            'prix'  => 'required',
        ]);
            
        $item->fill([
            'user_id' => Auth::id(),
            'modele' => $request->modele,
            'libelle' => $request->libelle,
            'porte' => $request->porte,
            'siege' => $request->siege,
            'volume' => $request->volume,
            'boite_vitesse' => $request->boite,
            'climatisation' => $request->climatisation,
            'prix'  => $request->prix,
            'type' => $request->type,
        ]);

        if($request->hasFile('photo'))
        {
            $path_logo = $request->file('photo')->store('img/'.date('Y').'/'.date('F'));
            $item->image = $path_logo;
        }
        
        $changes = $item->getDirty();

        $description= "modification des informations du vehicule ".$item->libelle." (".$item->modele.")";
       
        foreach ($changes as $key => $value)
        {
            $description.= '</br>'.$key.': '.$item->getOriginal($key).' => '.$value;
        }


        $item->save();

        $log = LogActivity::create([
            'user_id' => Auth::id(),
            'description' => $description,
            'objet_type' => 'vehicules',
            'objet_id' => $item->id
        ]);
    
        return redirect()->route('vehicules.show', ['id' => $item->id]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $item = Vehicule::findOrFail($id);
    
        $item->delete();
    
        return redirect()->route('trajets.index');
    }

    public function journal(Request $request, $id)
    {

        $page = $request->has('page')? $request->page : 1;
        $items = $request->has('rows')? $request->rows : 10;
        $data=[];
        $data['vehicules'] = Vehicule::findOrFail($id);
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

        $data['rows'] = LogActivity::with(['user','user.personne','user.roles'])->where('objet_type','vehicules')->where('objet_id',$id)->orderBy('id','DESC')
            ->whereDay('created_at','LIKE',$jour)
            ->whereMonth('created_at','LIKE',$mois)
            ->whereYear('created_at','LIKE',$annee)
            ->paginate($items);

        // load the view and pass the LogActivitys
        return view('vehicules.journal',['data' => $data]);
    }
}
