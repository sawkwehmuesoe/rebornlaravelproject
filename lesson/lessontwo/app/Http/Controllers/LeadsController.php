<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Notification;

use App\Models\Lead;
use App\Models\Country;
use App\Models\Region;
use App\Models\City;
use App\Models\Gender;
use App\Models\Stage;
use App\Models\User;

class LeadsController extends Controller
{
    public function index(Request $request)
    {
        // $leads = Lead::paginate(20);        

        $namefilter = $request['namefilter'];

        $query = Lead::query();

        if($namefilter){
            $query->where('leadnumber','like','%'.$namefilter.'%');
        }

        $leads = $query->paginate(5)->appends($request->except('page'));

        return view('leads.index',compact('leads'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data['genders'] = Gender::where('status_id',3)->orderBy('name','asc')->get()->pluck('name','id');
        $data['countries'] = Country::where('status_id',3)->orderBy('name','asc')->get();
        return view('leads.create',$data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([            
            'firstname'=>"required|string|max:100",
            'lastname'=>"string|max:100",
            'gender_id'=>"required|exists:genders,id",
            'age'=>"required|integer|min:14|max:45",
            'email'=>"required|string|email|max:100|unique:leads,email",
            'country_id'=>"required|exists:countries,id",
            'region_id'=>"required|exists:regions,id",
            'city_id'=>"required|exists:cities,id"
        ]);

        $user = Auth::user();
        $user_id = $user->id;

        $lead = new Lead();
        $lead->firstname = $request['firstname'];
        $lead->lastname = $request['lastname'];
        $lead->gender_id = $request['gender_id'];
        $lead->age = $request['age'];
        $lead->email = $request['email'];
        $lead->country_id = $request['country_id'];
        $lead->region_id = $request['region_id']; 
        $lead->city_id = $request['city_id'];        
        $lead->user_id = $user_id;

        $lead->save();

        session()->flash("success","New Lead Created");
        return redirect(route('leads.index'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $lead = Lead::findOrFail($id);
        return view('leads.show',["lead"=>$lead]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data['lead'] = Lead::findOrFail($id);
        $data['genders'] = Gender::where('status_id',3)->orderBy('name','asc')->get()->pluck('name','id');
        $data['countries'] = Country::where('status_id',3)->orderBy('name','asc')->get()->pluck('name','id');
        $data['regions'] = Region::where('status_id',3)->orderBy('name','asc')->get()->pluck('name','id');
        $data['cities'] = City::where('status_id',3)->orderBy('name','asc')->get()->pluck('name','id');
        return view('leads.edit',$data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([            
            'firstname'=>"required|string|max:100",
            'lastname'=>"string|max:100",
            'gender_id'=>"required|exists:genders,id",
            'age'=>"required|integer|min:14|max:45",
            'email'=>"required|string|email|max:100|unique:leads,email,".$id,
            'region_id'=>"required|exists:regions,id",
            'city_id'=>"required|exists:cities,id"
        ]);

        $user = Auth::user();
        $user_id = $user->id;

        $lead = Lead::findOrFail($id);
        $lead->firstname = $request['firstname'];
        $lead->lastname = $request['lastname'];
        $lead->gender_id = $request['gender_id'];
        $lead->age = $request['age'];
        $lead->email = $request['email'];
        $lead->country_id = $request['country_id']; 
        $lead->region_id = $request['region_id']; 
        $lead->city_id = $request['city_id'];        
        $lead->user_id = $user_id;

        if($lead->converted){
            return redirect()->back()->with("error","Editing is disabled!");
        }
            
        $lead->save();
    
        session()->flash("success","Update Successfully");
        return redirect(route('leads.index'));
    }

    public function convertostudent($id){
        $lead = Lead::findOrFail($id);

        $lead->converttostudent();

        session()->flash('success',"Pipe Successfully");
        return redirect()->back();  
    }

}
