<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\Country;
use App\Models\Region;
use App\Models\City;
use App\Models\Status;
use App\Models\Township;

class TownshipsController extends Controller
{
    public function index(Request $request)
    {
        $statusfilter = $request->input('statusfilter');
        $namefilter = $request['namefilter'];

        $query = Township::query();

        if($statusfilter){
            $query->where('status_id',$statusfilter);
        }

        if($namefilter){
            $query->where('name','like','%'.$namefilter.'%');
        }

        $townships = $query->paginate(5)->appends($request->except('page'));
        $statuses = Status::whereIn('id',[3,4])->get();
        $countries = Country::orderBy('name','asc')->pluck('name','id');
        $regions = Region::orderBy('name','asc')->pluck('name','id');   
        $cities = City::orderBy('name','asc')->pluck('name','id');  
        return view('townships.index',compact('townships','statuses','countries','regions','cities'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required|unique:countries,name',
            'country_id'=>'required',
            'region_id'=>'required',
            'city_id'=>'required',
            'status_id'=>'required|in:3,4'
        ]);

        $user = Auth::user();
        $user_id = $user->id;
        
        $township = new Township();
        $township->name = $request['name'];
        $township->slug = Str::slug($request['name']);
        $township->country_id = $request['country_id'];
        $township->region_id = $request['region_id'];
        $township->city_id = $request['city_id'];
        $township->status_id = $request['status_id'];
        $township->user_id = $user_id;
        

        $township->save();

        session()->flash("success","New Township Created");
        return redirect(route('townships.index'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name'=>'required|unique:countries,name',
            'country_id'=>'required',
            'region_id'=>'required',
            'city_id'=>'required',
            'status_id'=>'required|in:3,4'
        ]);
        $user = Auth::user();
        $user_id = $user->id;

        $township = Township::findOrFail($id);
        $township->name = $request['name'];
        $township->slug = Str::slug($request['name']);
        $township->country_id = $request['country_id'];
        $township->region_id = $request['region_id'];
        $township->city_id = $request['city_id'];
        $township->status_id = $request['status_id'];
        $township->user_id = $user_id;
    
        $region->save();

        session()->flash("success","Update Successfully");
        return redirect(route('townships.index'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $township = Township::findOrFail($id);
        $township->delete();

        session()->flash("info","Delete Successfully");
        return redirect()->back();
    }

    public function bulkdeletes(Request $request){
        try{
            $getselectedids = $request->selectedids;
            Township::whereIn('id',$getselectedids)->delete();
            return Response::json(['success'=>"Selected data have been deleted successfully."]);
        }catch(Exception $e){
            Log::error($e->getMessage());
            return Response::json(['status'=>"Failed","message"=>$e->getMessage()]);
        }
    }
}
