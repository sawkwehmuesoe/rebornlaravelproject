<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

use App\Models\Student;
use App\Models\Status;
use App\Models\StudentPhone;
use App\Models\Country;
use App\Models\Region;
use App\Models\City;
use App\Models\Gender;
use App\Models\Stage;
use App\Models\User;

class StudentsController extends Controller
{
    public function index(Request $request)
    {
        // $students = Student::paginate(20);     
        
        $statusfilter = $request->input('statusfilter');
        $namefilter = $request['namefilter'];

        $query = Student::query();

        if($statusfilter){
            $query->where('status_id',$statusfilter);
        }

        if($namefilter){
            $query->where('regnumber','like','%'.$namefilter.'%');
        }

        $students = $query->paginate(5)->appends($request->except('page'));

        $statuses = Status::whereIn('id',[3,4])->get(); 
        return view('students.index',compact('students','statuses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data['genders'] = Gender::where('status_id',3)->orderBy('name','asc')->get()->pluck('name','id');
        $data['countries'] = Country::where('status_id',3)->orderBy('name','asc')->get();
        return view('students.create',$data);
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
            'city_id'=>"required|exists:cities,id",
            'remark'=>"string|max:1000",
        ]);

        $user = Auth::user();
        $user_id = $user->id;

        $student = new Student();    
        $student->firstname = $request['firstname'];
        $student->lastname = $request['lastname'];
        $student->slug = Str::slug($request['firstname']);
        $student->gender_id = $request['gender_id'];
        $student->age = $request['age'];
        $student->email = $request['email'];
        $student->country_id = $request['country_id'];
        $student->region_id = $request['region_id']; 
        $student->city_id = $request['city_id'];        
        $student->remark = $request['remark'];  
        $student->user_id = $user_id;


        $student->save();

        // Create New Student Phone 

        if(!empty($request->input('phone'))){

            // Method 1 
            foreach($request['phone'] as $phone){

                $phonedatas = [
                    'student_id' =>$student['id'],
                    'phone' => $phone
                ];

                StudentPhone::insert($phonedatas);

            } 

            // Method 2 



        }

        session()->flash("success","New student Created");
        return redirect(route('students.index'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $student = Student::findOrFail($id);
        return view('students.show',["student"=>$student]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data['student'] = Student::findOrFail($id);
        $data['studentphones'] = StudentPhone::where('student_id',$id)->get();

        $data['genders'] = Gender::where('status_id',3)->orderBy('name','asc')->get();
        $data['countries'] = Country::where('status_id',3)->orderBy('name','asc')->get();
        $data['regions'] = Region::where('status_id',3)->orderBy('name','asc')->get();
        $data['cities'] = City::where('status_id',3)->orderBy('name','asc')->get();
        return view('students.edit',$data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([            
            'firstname'=>"required|string|max:100",
            'lastname'=>"required|string|max:100",
            'remark'=>"string|max:1000",
        ]);

        $user = Auth::user();
        $user_id = $user->id;

        $student = Student::findOrFail($id);
        $student->firstname = $request['firstname'];
        $student->lastname = $request['lastname'];
        $student->slug = Str::slug($request['firstname']);
        $student->dob = $request['dob'];
        $student->gender_id = $request['gender_id'];
        $student->age = $request['age'];
        $student->email = $request['email'];
        $student->country_id = $request['country_id']; 
        $student->region_id = $request['region_id']; 
        $student->city_id = $request['city_id'];
        $student->township_id = $request['township_id'];        
        $student->address = $request['address'];
        $student->religion_id = $request['religion_id'];
        $student->nationalid = $request['nationalid'];
        $student->remark = $request['remark'];
        $student->user_id = $user_id;
        $student->save();

        // Handling Sudent Phone Update or Create 
        // for create new phone 
        if($request->has('newphone')){
            $newphones = $request->newphone;

            

            foreach($newphones as $newphone){
                if(!empty(trim($newphone))){
                    $newphonedatas = [
                        'student_id'=>$student['id'],
                        'phone'=> $newphone
                    ];

                    StudentPhone::create($newphonedatas);
                }
            }
        }

        // for update existing phone 
        if($request->has('phone') && $request->has('studentphoneid')){
            foreach($request->phone as $key=>$phone){
                if(!empty(trim($phone)) && isset($request->studentphoneid[$key])){
                    $getphoneid = $request->studentphoneid[$key];
                    StudentPhone::findOrFail($getphoneid)->update([
                        'phone'=>$phone
                    ]);
                }
            }
        }


        // Recalculate Profile Score 
        $student->calculateProfileScore();
            
        session()->flash("success","Update Successfully");
        return redirect(route('students.index'));
    }


    public function updateprofilepicture(Request $request,$id){

        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,gif|max:1024',
           
        ]);

        $user = Auth::user();
        $user_id = $user->id;

        $student = Student::findOrFail($id);

        // Remove Old Single Image 
        if($request->hasFile('image')){
            $path = $student->image;

            if(File::exists($path)){
                File::delete($path);
            }
        }

        // Single Image Upload 

        if(file_exists($request['image'])){
            $file = $request['image'];
            // dd($file);
            $fname = $file->getClientOriginalName();
            // dd($fname);
            $imagenewname = uniqid($user_id).$user_id.$fname;
            // dd($imagenewname);
            $file->move(public_path('assets/img/profiles/'),$imagenewname);

            $filepath = 'assets/img/profiles/'.$imagenewname;
            $student->image = $filepath;
        }

        $student->save();
        return redirect()->back()->with("success","Uploaded Successfully");
      

    }

    public function mailbox(Request $request){

    }

    public function quicksearch(Request $request){
        $students = "";

        if($request->keyword != ""){
            $students = Student::where('regnumber','LIKE','%'.$request->keyword.'%')->get();
        }

        return response()->json(['datas'=>$students]);
    }
}
