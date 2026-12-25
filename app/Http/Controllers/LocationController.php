<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Location;
use App\Models\Client;
use App\Models\Personne;
use App\Models\Vehicule;
use App\Models\MailingList;
use App\Models\LogActivity;
use Carbon\Carbon;

use Auth;
use Illuminate\Support\Facades\Storage;

class LocationController extends Controller
{
     /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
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

        if(!$request->client&&!$request->type)
        {
            $data['rows'] = Location::withTrashed()->with(['client','client.personne','vehicule'])
            ->whereDay('date_deb','LIKE',$jour)
            ->whereMonth('date_deb','LIKE',$mois)
            ->whereYear('date_deb','LIKE',$annee)
            ->orderBy('id','DESC')->paginate($items);
        }else
        {
            if($request->client)
            {
                $data['client'] = Client::findOrFail($request->client);
                $query = $data['client']->locations()->with(['client','client.personne','vehicule'])
                ->whereDay('date_deb','LIKE',$jour)
                ->whereMonth('date_deb','LIKE',$mois)
                ->whereYear('date_deb','LIKE',$annee);
            }
            else
            {
                $query = Location::with(['client','client.personne','vehicule'])
                ->whereDay('date_deb','LIKE',$jour)
                ->whereMonth('date_deb','LIKE',$mois)
                ->whereYear('date_deb','LIKE',$annee);
            }

            if($request->type)
            { 
                switch($request->type)
                {
                    case 'annuler':
                    $data['rows'] = $query->onlyTrashed()->orderBy('id','DESC')->paginate($items);
                    break;
                    case 'confirmer':
                    $data['rows'] = $query->where('confirmer',1)->orderBy('id','DESC')->paginate($items);
                    break;
                    case 'attente':
                    $data['rows'] = $query->where('confirmer',0)->orderBy('id','DESC')->paginate($items);
                    break;
                    default:
                        $data['rows'] = $query->withTrashed()->orderBy('id','DESC')->paginate($items);
                    break;
                }
            } else
            {
                $data['rows'] = $query->withTrashed()->orderBy('id','DESC')->paginate($items);
            }
        }
        $parameters = request( )->input( );
        $parameters['page'] = 1;
        $parameters['type'] = 'tous';
        $data['tous']  = $parameters;
        
        $parameters['type'] = 'confirmer';
        $data['confirmer']  = $parameters;
        $parameters['type'] = 'annuler';
        $data['annuler']  = $parameters;
        $parameters['type'] = 'attente';
        $data['attente']  = $parameters;

        // load the view and pass the locations
        return view('locations.index',['data' => $data]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $client = null;

        if($request->client)
        {
            $client = Client::with('personne')->where('code', $request->client)->first();
        }

        $vehicules = Vehicule::pluck('libelle','id');
        $vehicules->prepend('Choississez un véhicule');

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

        return view('locations.create',['vehicules' => $vehicules, 'client' => $client, 'data' => $data]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $client = Client::findOrFail($request->code);
        $vehicule = Vehicule::findOrFail($request->vehicule);
        
        /*$this->validate($request, [
            'place' => 'required',
            'type' => 'required',
            'depart' => 'required',
            'arrivee' => 'required',
            'date' => 'required',
        ]);*/

        $date_deb = Carbon::createFromFormat('d/m/Y', $request->date_deb);
        $date_fin = Carbon::createFromFormat('d/m/Y', $request->date_fin);
        
        $prix = $vehicule->prix*($date_fin->diffInDays($date_deb) +1);
        
        $location = Location::create([
            'client_id' => $client->id,
            'vehicule_id' => $request->vehicule,
            'region' => $request->region,
            'date_deb' => $date_deb,
            'date_fin' => $date_fin,
            'prix' => $prix,
            'confirmer' => 0,
        ]);

        $log = LogActivity::create([
            'user_id' => Auth::id(),
            'description' => "creation d'une nouvelle location ",
            'objet_type' => 'locations',
            'objet_id' => $location->id
        ]);
    
        return redirect()->route('locations.show', ['id' => $location->id]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        // get  the location
        $locations = Location::withTrashed()->with(['client','client.personne','vehicule'])->findOrFail($id);

        // load the view and pass the location
        return view('locations.show',['locations' => $locations]);;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $vehicules = Vehicule::pluck('libelle','id');
        $vehicules->prepend('Choississez un véhicule');

        // get  the location
        $locations = Location::withTrashed()->with(['client','client.personne','vehicule'])->findOrFail($id);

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

        // load the view and pass the location
        return view('locations.edit',['vehicules' => $vehicules, 'locations' => $locations, 'data' => $data]);;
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
        $item = Location::withTrashed()->findOrFail($id);
          
        $client = Client::findOrFail($request->code);
        
        if (!$client) {
            return response()->json([
                'result' => 'error',
                'msg' => "<strong>Note:</strong> ce code client n'existe pas!"
            ]);  
        }

        $item->fill([
            'client_id' => $client->id,
            'vehicule_id' => $request->vehicule,
            'region' => $request->region,
            'date_deb' => Carbon::createFromFormat('d/m/Y', $request->date_deb),
            'date_fin' => Carbon::createFromFormat('d/m/Y', $request->date_fin),
            'prix' => $request->prix,
            'confirmer' => 0,
        ]);

        $changes = $item->getDirty();

        $description= "modification des informations de la location ";
       
        foreach ($changes as $key => $value)
        {
            if($key != 'client_id')
            {
                $description.= '</br>'.$key.': '.$item->getOriginal($key).' => '.$value;
            }
        }

        $item->save();

        $log = LogActivity::create([
            'user_id' => Auth::id(),
            'description' => $description,
            'objet_type' => 'locations',
            'objet_id' => $item->id
        ]);

        return redirect()->route('locations.show', ['id' => $item->id]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $item = Location::findOrFail($id);
    
        $log = LogActivity::create([
            'user_id' => Auth::id(),
            'description' => 'Annulation de la location',
            'objet_type' => 'locations',
            'objet_id' => $item->id
        ]);
        
        $item->delete();
    
        return redirect()->route('locations.index');
    }

    public function reservation(Request $request)
    { 
        if($request->deja_2_client == 'oui')
        {
            $q = strtoupper($request->q);
            $client = Client::where(\DB::raw('upper(code)'), $request->code_name)
            ->whereHas('personne', function ($query) use ($q)  {
                $query->where(\DB::raw('upper(email)'),'like',$q);
            })->first();
            if (!$client) {
                return response()->json([
                    'result' => 'error',
                    'msg' => "<strong>Note:</strong> ce code client n'existe pas!"
                ]);  
            }
        }
        else
        {
            $personne = Personne::create([
                'nom'  => $request->first_name,
                'ville' => $request->city,
                'numero_piece' => $request->num_id,
                'prenom' => $request->last_name,
                'type_piece' => $request->type_id,
                'adresse' => $request->address,
                'telephone' => $request->phone_number,
                'email' => $request->email_address,
                'age' => $request->age
            ]);
            
            $client = Client::create([
                'personne_id' => $personne->id,
		        'code' => $this->FormatCodeClient(uniqid('dsw'))
            ]);

            if($request->newsletter)
            {
                MailingList::create([
                    'email' => $request->email_address, 
                ]);
            }
        }

       /* $this->validate($request, [
            'nombre-location' => 'required',
            'type-location' => 'required',
            'pickup-2-location' => 'required',
            'dropoff-2-location' => 'required',
            'pick-up-2' => 'required',
        ]);
          */  
        $location = Location::create([
            'client_id' => $client->id,
            'vehicule_id' => $request->selected_car,
            'region' => $request->pickup_location,
            'date_deb' => Carbon::parse($request->pick_up),
            'date_fin' => Carbon::parse($request->drop_off),
            'prix' => $request->prix_location,
            'confirmer' => 0,
        ]);

        return response()->json([
            'result' => 'success',
            'msg' => "<strong>Note:</strong> Votre  code client <strong>".$client->code."</strong>. veuillez consulter vos mails!"
        ]);  
    }
    
    public function FormatCodeClient($cc)
    {
        //uniqid('DSW')
        // Clean out extra data that might be in the cc
        $cc = str_replace(array('-',' '),'',$cc);
        // Get the CC Length
        $cc_length = strlen($cc);
        // Initialize the new code client to contian the last four digits
        $newCodeClient = substr($cc,-4);
        // Walk backwards through the code client number and add a dash after every fourth digit
        for($i=$cc_length-5;$i>=0;$i--){
            // If on the fourth character add a dash
            if((($i+1)-$cc_length)%4 == 0){
                $newCodeClient = '-'.$newCodeClient;
            }
            // Add the current character to the new code client
            $newCodeClient = $cc[$i].$newCodeClient;
        }
        // Return the formatted code client number
        return $newCodeClient;
    }

    public function confirmer(Request $request)
    {
        $item = Location::withTrashed()->findOrFail($request->id);
        
        $item->fill([
            'confirmer' => $request->confirmation,
        ]);        

        if($request->confirmation)
        {
            $description = "Confirmation de la location";
        }
        else{
            $description = "Mise en attente de la location";
        }
                

        $item->save();
        $item->restore();

        $log = LogActivity::create([
            'user_id' => Auth::id(),
            'description' => $description,
            'objet_type' => 'locations',
            'objet_id' => $item->id
        ]);

        return back();
        
    }

    public function journal(Request $request, $id)
    {

        $page = $request->has('page')? $request->page : 1;
        $items = $request->has('rows')? $request->rows : 10;
        $data=[];
        $data['locations'] = Location::withTrashed()->with(['client','client.personne','vehicule'])->findOrFail($id);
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

        $data['rows'] = LogActivity::with(['user','user.personne','user.roles'])->where('objet_type','locations')->where('objet_id',$id)->orderBy('id','DESC')
            ->whereDay('created_at','LIKE',$jour)
            ->whereMonth('created_at','LIKE',$mois)
            ->whereYear('created_at','LIKE',$annee)
            ->paginate($items);

        // load the view and pass the LogActivitys
        return view('locations.journal',['data' => $data]);
    }
}
