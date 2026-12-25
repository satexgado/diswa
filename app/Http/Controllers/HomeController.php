<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Location;
use App\Models\Transport;
use App\Models\User;
use App\Models\Client;
use App\Models\Vehicule;

use Carbon\Carbon;
use DB;

use Illuminate\Support\Facades\Storage;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data=[];
        $data['page']=1;
        $data['items']=10;
        
        $data['agent'] = User::with('personne')->whereHas('roles', function ($query){
            $query->where('name','Agent');
        })->count();

        $data['locations'] = Location::with(['client','client.personne','vehicule'])->where('confirmer',0)->forPage($data['page'],$data['items'])->orderBy('id','DESC')->get();
        $data['locations_totals'] = Location::with(['client','client.personne','vehicule'])->where('confirmer',0)->count();
        $data['transports'] = Transport::with(['client','client.personne'])->where('confirmer',0)->forPage($data['page'],$data['items'])->orderBy('id','DESC')->get();
        $data['transports_totals'] = Transport::with(['client','client.personne'])->where('confirmer',0)->count();
        return view('home',['data' => $data]);
    }

    public function bilan(Request $request)
    {
        $data=[];
        $now=Carbon::now();
        $data['selected_month'] = $request->has('mois')?$request->mois:$now->month;
        $data['selected_year'] = $request->has('annee')?$request->annee:$now->year;

        $data['mois'] = array(
            '%' => 'Tous les mois',
            '1' => 'Janvier',
            '2' => 'Fevrier',
            '3' => 'Mars',
            '4' => 'Avril',
            '5' => 'Mai',
            '6' => 'Juin',
            '7' => 'Juillet',
            '8' => 'Aout',
            '9' => 'Septembre',
            '10' => 'Octobre',
            '11' => 'Novembre',
            '12' => 'Decembre'
        );

        $data['location_region'] = Location::withTrashed()->groupBy(['region','confirmer'])->select('region', DB::raw('count(*) as total, confirmer,  sum(prix) as prix'))
        ->whereMonth('date_deb','LIKE',$data['selected_month'])
        ->whereYear('date_deb','LIKE',$data['selected_year'])
        ->get();

        $data['location_vehicule'] = Vehicule::whereHas('locations', function ($query) use ($data)  {
            $query->whereMonth('date_deb','LIKE',$data['selected_month'])
            ->whereYear('date_deb','LIKE',$data['selected_year']);
        })->get();

        $data['transport_lieu'] = Transport::withTrashed()->groupBy([DB::raw('concat(depart," vers ",arrivee)'),'confirmer'])->select(DB::raw('concat(depart," vers ",arrivee) as lieu'), DB::raw('count(*) as total, confirmer, sum(prix) as prix'))
        ->whereMonth('date','LIKE',$data['selected_month'])
        ->whereYear('date','LIKE',$data['selected_year'])
        ->get();

        $data['transport_type'] = Transport::withTrashed()->groupBy(['type','confirmer'])
        ->select('type', DB::raw('count(*) as total, confirmer'))
        ->whereMonth('date','LIKE',$data['selected_month'])
        ->whereYear('date','LIKE',$data['selected_year'])
        ->get();

        $data['transport_chart'] =  DB::table('transports')
        ->selectRaw('Count(CASE MONTH(date) WHEN 1 THEN id END) AS Jan,
        Count(CASE MONTH(date) WHEN 2 THEN id END) AS Feb,
        Count(CASE MONTH(date) WHEN 3 THEN id END) AS Mar,
        Count(CASE MONTH(date) WHEN 4 THEN id END) AS Apr,
        Count(CASE MONTH(date) WHEN 5 THEN id END) AS May,
        Count(CASE MONTH(date) WHEN 6 THEN id END) AS Jun,
        Count(CASE MONTH(date) WHEN 7 THEN id END) AS Jul,
        Count(CASE MONTH(date) WHEN 8 THEN id END) AS Aug,
        Count(CASE MONTH(date) WHEN 9 THEN id END) AS Sep,
        Count(CASE MONTH(date) WHEN 10 THEN id END) AS Oct,
        Count(CASE MONTH(date) WHEN 11 THEN id END) AS Nov,
        Count(CASE MONTH(date) WHEN 12 THEN id END) AS `Dec`')
        ->whereYear('date','LIKE',$data['selected_year'])
        ->where('confirmer', 1)
        ->get();

        $data['transport_prix'] =  DB::table('transports')
        ->selectRaw('
        IFNULL(SUM(CASE MONTH(date) WHEN 1 THEN prix END),0) AS Jan,
        IFNULL(SUM(CASE MONTH(date) WHEN 2 THEN prix END),0) AS Feb,
        IFNULL(SUM(CASE MONTH(date) WHEN 3 THEN prix END),0) AS Mar,
        IFNULL(SUM(CASE MONTH(date) WHEN 4 THEN prix END),0) AS Apr,
        IFNULL(SUM(CASE MONTH(date) WHEN 5 THEN prix END),0) AS May,
        IFNULL(SUM(CASE MONTH(date) WHEN 6 THEN prix END),0) AS Jun,
        IFNULL(SUM(CASE MONTH(date) WHEN 7 THEN prix END),0) AS Jul,
        IFNULL(SUM(CASE MONTH(date) WHEN 8 THEN prix END),0) AS Aug,
        IFNULL(SUM(CASE MONTH(date) WHEN 9 THEN prix END),0) AS Sep,
        IFNULL(SUM(CASE MONTH(date) WHEN 10 THEN prix END),0) AS Oct,
        IFNULL(SUM(CASE MONTH(date) WHEN 11 THEN prix END),0) AS Nov,
        IFNULL(SUM(CASE MONTH(date) WHEN 12 THEN prix END),0) AS `Dec`')
        ->whereYear('date','LIKE',$data['selected_year'])
        ->where('confirmer', 1)
        ->get();

        $data['location_prix'] =  DB::table('locations')
        ->selectRaw('
        IFNULL(SUM(CASE MONTH(date_deb) WHEN 1 THEN prix END),0) AS Jan,
        IFNULL(SUM(CASE MONTH(date_deb) WHEN 2 THEN prix END),0) AS Feb,
        IFNULL(SUM(CASE MONTH(date_deb) WHEN 3 THEN prix END),0) AS Mar,
        IFNULL(SUM(CASE MONTH(date_deb) WHEN 4 THEN prix END),0) AS Apr,
        IFNULL(SUM(CASE MONTH(date_deb) WHEN 5 THEN prix END),0) AS May,
        IFNULL(SUM(CASE MONTH(date_deb) WHEN 6 THEN prix END),0) AS Jun,
        IFNULL(SUM(CASE MONTH(date_deb) WHEN 7 THEN prix END),0) AS Jul,
        IFNULL(SUM(CASE MONTH(date_deb) WHEN 8 THEN prix END),0) AS Aug,
        IFNULL(SUM(CASE MONTH(date_deb) WHEN 9 THEN prix END),0) AS Sep,
        IFNULL(SUM(CASE MONTH(date_deb) WHEN 10 THEN prix END),0) AS Oct,
        IFNULL(SUM(CASE MONTH(date_deb) WHEN 11 THEN prix END),0) AS Nov,
        IFNULL(SUM(CASE MONTH(date_deb) WHEN 12 THEN prix END),0) AS `Dec`')
        ->whereYear('date_deb','LIKE',$data['selected_year'])
        ->where('confirmer', 1)
        ->get();

        $data['location_chart'] =  DB::table('locations')
        ->selectRaw('
        Count(CASE MONTH(date_deb) WHEN 1 THEN id END) AS Jan,
        Count(CASE MONTH(date_deb) WHEN 2 THEN id END) AS Feb,
        Count(CASE MONTH(date_deb) WHEN 3 THEN id END) AS Mar,
        Count(CASE MONTH(date_deb) WHEN 4 THEN id END) AS Apr,
        Count(CASE MONTH(date_deb) WHEN 5 THEN id END) AS May,
        Count(CASE MONTH(date_deb) WHEN 6 THEN id END) AS Jun,
        Count(CASE MONTH(date_deb) WHEN 7 THEN id END) AS Jul,
        Count(CASE MONTH(date_deb) WHEN 8 THEN id END) AS Aug,
        Count(CASE MONTH(date_deb) WHEN 9 THEN id END) AS Sep,
        Count(CASE MONTH(date_deb) WHEN 10 THEN id END) AS Oct,
        Count(CASE MONTH(date_deb) WHEN 11 THEN id END) AS Nov,
        Count(CASE MONTH(date_deb) WHEN 12 THEN id END) AS `Dec`
        ')
        ->whereYear('date_deb','LIKE',$data['selected_year'])
        ->where('confirmer', 1)
        ->get();

        $data['client_chart'] =  DB::table('clients')
        ->selectRaw('
            Count(CASE MONTH(created_at) WHEN 1 THEN id END) AS Jan,
            Count(CASE MONTH(created_at) WHEN 2 THEN id END) AS Feb,
            Count(CASE MONTH(created_at) WHEN 3 THEN id END) AS Mar,
            Count(CASE MONTH(created_at) WHEN 4 THEN id END) AS Apr,
            Count(CASE MONTH(created_at) WHEN 5 THEN id END) AS May,
            Count(CASE MONTH(created_at) WHEN 6 THEN id END) AS Jun,
            Count(CASE MONTH(created_at) WHEN 7 THEN id END) AS Jul,
            Count(CASE MONTH(created_at) WHEN 8 THEN id END) AS Aug,
            Count(CASE MONTH(created_at) WHEN 9 THEN id END) AS Sep,
            Count(CASE MONTH(created_at) WHEN 10 THEN id END) AS Oct,
            Count(CASE MONTH(created_at) WHEN 11 THEN id END) AS Nov,
            Count(CASE MONTH(created_at) WHEN 12 THEN id END) AS `Dec`
        ')
        ->whereYear('created_at','LIKE',$data['selected_year'])
        ->get();

        $data['client_number'] = Client::whereMonth('created_at','LIKE',$data['selected_month'])
        ->whereYear('created_at','LIKE',$data['selected_year'])
        ->count();

        $client_rec = Client::whereMonth('created_at','LIKE',$data['selected_month'])
        ->whereYear('created_at','LIKE',$data['selected_year'])
        ->whereHas('locations', function ($query) use ($data)  {
            $query->whereMonth('date_deb','LIKE',$data['selected_month'])
            ->whereYear('date_deb','LIKE',$data['selected_year']);
        })->orWhereHas('transports', function ($query) use ($data)  {
            $query->whereMonth('date','LIKE',$data['selected_month'])
            ->whereYear('date','LIKE',$data['selected_year']);
        })->count();

        $client_total = Client::count();
        $data['client_recurent'] = round(($client_rec/$client_total)*100, 2) ;

        return view('bilan.index',['data' => $data]);
    }

    public function bilan2(Request $request)
    {
        $data=[];
        $now=Carbon::now();
        $data['selected_month'] = $request->has('mois')?$request->mois:$now->month;
        $data['selected_year'] = $request->has('annee')?$request->annee:$now->year;

        $data['mois'] = array(
            '%' => 'Tous les mois',
            '1' => 'Janvier',
            '2' => 'Fevrier',
            '3' => 'Mars',
            '4' => 'Avril',
            '5' => 'Mai',
            '6' => 'Juin',
            '7' => 'Juillet',
            '8' => 'Aout',
            '9' => 'Septembre',
            '10' => 'Octobre',
            '11' => 'Novembre',
            '12' => 'Decembre'
        );

        $data['location_region'] = Location::groupBy(['region','confirmer'])->select('region', DB::raw('count(*) as total, confirmer'))
        ->whereMonth('date_deb','LIKE',$data['selected_month'])
        ->whereYear('date_deb','LIKE',$data['selected_year'])
        ->get();

        $data['transport_lieu'] = Transport::groupBy([DB::raw('concat(depart," vers ",arrivee)'),'confirmer'])->select(DB::raw('concat(depart," vers ",arrivee) as lieu'), DB::raw('count(*) as total, confirmer'))
        ->whereMonth('date','LIKE',$data['selected_month'])
        ->whereYear('date','LIKE',$data['selected_year'])
        ->get();

        $data['client_number'] = Client::whereMonth('created_at','LIKE',$data['selected_month'])
        ->whereYear('created_at','LIKE',$data['selected_year'])
        ->count();

        $client_rec = Client::whereMonth('created_at','LIKE',$data['selected_month'])
        ->whereYear('created_at','LIKE',$data['selected_year'])
        ->whereHas('locations', function ($query) use ($data)  {
            $query->whereMonth('date_deb','LIKE',$data['selected_month'])
            ->whereYear('date_deb','LIKE',$data['selected_year']);
        })->orWhereHas('transports', function ($query) use ($data)  {
            $query->whereMonth('date','LIKE',$data['selected_month'])
            ->whereYear('date','LIKE',$data['selected_year']);
        })->count();
        $client_total = Client::count();
        $data['client_recurent'] = round(($client_rec/$client_total)*100, 2) ;
        
        if($data['selected_month'] == '%')
        {
            $now = Carbon::createFromDate($data['selected_year'], null, null);
            $now = $now->subYear();
        }
        else
        {
            $now = Carbon::createFromDate($data['selected_year'], $data['selected_month'], null);
            $now = $now->subMonth();
        }

        $old_location = Location::whereMonth('date_deb','LIKE',$now->month)
        ->whereYear('date_deb','LIKE',$now->year)
        ->where('confirmer', 1)->count();

        $old_transport = Transport::whereMonth('date','LIKE',$now->month)
        ->whereYear('date','LIKE',$now->year)
        ->where('confirmer', 1)->count();

        $old_client_num = Client::whereMonth('created_at','LIKE',$now->month)
        ->whereYear('created_at','LIKE',$now->year)
        ->count();

        $old_client_rec = Client::whereMonth('created_at','LIKE',$now->month)
        ->whereYear('created_at','LIKE',$now->year)
        ->whereHas('locations', function ($query) use ($now)  {
            $query->whereMonth('date_deb','LIKE',$now->month)
            ->whereYear('date_deb','LIKE',$now->year);
        })->orWhereHas('transports', function ($query) use ($now)  {
            $query->whereMonth('date','LIKE',$now->month)
            ->whereYear('date','LIKE',$now->year);
        })->count();

        $data['location_change'] =  round($this->getPercentageChange($old_location, $data['location_region']->where('confirmer', 1)->count()), 2);
        $data['transport_change'] = round($this->getPercentageChange($old_transport, $data['transport_lieu']->where('confirmer', 1)->count()), 2);
        $data['client_change'] = round($this->getPercentageChange($old_client_num, $data['client_number']), 2);
        $data['client_rec_change'] = round($this->getPercentageChange($old_client_rec, $client_rec), 2);

        return view('bilan.index-origin',['data' => $data]);
    }

    public function configLocation()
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
        return view('config.location',['data' => $data]);
    }

    public function configLocationSave(Request $request)
    {
        //dd($request->all());
        $data = [] ;

        $data['depart'] = [];

        foreach($request->depart as $depart)
        {
            $data['depart'][$depart] = $depart;
        }

        $data['arrivee'] = [];

        foreach($request->arrivee as $arrivee)
        {
            $data['arrivee'][$arrivee] = $arrivee;
        }

        $data['region'] = [];

        foreach($request->region as $region)
        {
            $data['region'][$region] = $region;
        }

        $newJsonString = json_encode($data, JSON_UNESCAPED_UNICODE);
        Storage::disk('public')->put('lieu.json', stripslashes($newJsonString));
        return back();
    }

    public function getPercentageChange($oldNumber, $newNumber){
        $increaseValue = $newNumber - $oldNumber;

        if($oldNumber==0 && $newNumber==0)
        {
            return 0;
        }

        if($oldNumber==0)
        {
            return 100;
        }

        return ($increaseValue / $oldNumber) * 100;
    }
    public function configMainPage()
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
        return view('config.main',['data' => $data]);
    }
}
