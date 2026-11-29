<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\Country;
use App\Models\Status;
use App\Models\Region;

class RegionsController extends Controller
{
    public function index(Request $request)
    {
        $statusfilter = $request->input('statusfilter');
        $namefilter = $request['namefilter'];

        $query = Region::query();

        if($statusfilter){
            $query->where('status_id',$statusfilter);
        }

        if($namefilter){
            $query->where('name','like','%'.$namefilter.'%');
        }

        $regions = $query->paginate(5)->appends($request->except('page'));
        $statuses = Status::whereIn('id',[3,4])->get();
        $countries = Country::orderBy('name','asc')->pluck('name','id');     
        return view('regions.index',compact('regions','statuses','countries'));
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
            'status_id'=>'required|in:3,4'
        ]);

        $user = Auth::user();
        $user_id = $user->id;
        
        $region = new Region();
        $region->name = $request['name'];
        $region->slug = Str::slug($request['name']);
        $region->country_id = $request['country_id'];
        $region->status_id = $request['status_id'];
        $region->user_id = $user_id;
        

        $region->save();

        session()->flash("success","New Region Created");
        return redirect(route('regions.index'));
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
            'status_id'=>'required|in:3,4'
        ]);
        $user = Auth::user();
        $user_id = $user->id;

        $region = Region::findOrFail($id);
        $region->name = $request['name'];
        $region->slug = Str::slug($request['name']);
        $region->country_id = $request['country_id'];
        $region->status_id = $request['status_id'];
        $region->user_id = $user_id;
    
        $region->save();

        session()->flash("success","Update Successfully");
        return redirect(route('regions.index'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $region = Region::findOrFail($id);
        $region->delete();

        session()->flash("info","Delete Successfully");
        return redirect()->back();
    }

    public function bulkdeletes(Request $request){
        try{
            $getselectedids = $request->selectedids;
            Region::whereIn('id',$getselectedids)->delete();
            return Response::json(['success'=>"Selected data have been deleted successfully."]);
        }catch(Exception $e){
            Log::error($e->getMessage());
            return Response::json(['status'=>"Failed","message"=>$e->getMessage()]);
        }
    }
}
