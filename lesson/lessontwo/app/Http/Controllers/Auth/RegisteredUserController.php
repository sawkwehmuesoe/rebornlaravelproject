<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\Gender;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.registerstep1');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }

    public function createstep1(){
        return view('auth.registerstep1');
    }

    public function storestep1(Request $request){
        $request->validate([           
            'email'=>'required|string|email|lowercase|max:100|unique:users',
            'password'=>'required|string|min:8|confirmed'
        ]); 

        //save to session 
        $request->session()->put('regdatas',$request->only('email','password')) ;


        return redirect()->route('register.step2');
    }

    public function createstep2(){
        $genders = Gender::orderBy('name','asc')->where('status_id',3)->get();
        return view('auth.registerstep2',compact('genders'));
    }

    public function storestep2(Request $request){
        $request->validate([           
            'firstname'=>'required|string|max:100',
            'lastname'=>'nullable|string|max:100',
            'gender_id'=>'required|exists:genders,id',
            'age'=>'required|integer|min:13|max:35',
        ]); 

        // get from session 
        $regdatas = $request->session()->get('regdatas');

        //save to session 
        $regdatas['lead'] = $request->only('firstname','lastname','gender_id','age');
        $request->session()->put('regdatas',$regdatas) ;


        return redirect()->route('register.step3');
    }

    public function createstep3(){
        $countries = Country::orderBy('name','asc')->where('status_id',3)->get();
        return view('auth.registerstep3',compact('countries'));
    }

    public function storestep3(Request $request){
        $request->validate([           
            'country_id'=>'required|exists:countries,id',
            'region_id'=>'required|exists:regions,id',
            'city_id'=>'required|exists:cities,id'            
        ]); 

        // get from session 
        $regdatas = $request->session()->get('regdatas');

        if(!$regdatas){
            return redirect()->route('register.step1')->with('error','Registeration data are missing.');
        }

        //save to session 
        $regdatas['country_id'] = $request->input('country_id');
        $regdatas['region_id'] = $request->input('region_id');
        $regdatas['city_id'] = $request->input('city_id');

        $request->session()->put('regdatas',$regdatas) ;


        // user table 
        $user = User::create([
            'name' => $regdatas['lead']['firstname']." ".$regdatas['lead']['lastname'],
            'email' => $regdatas['email'],
            'password' => Hash::make($regdatas['password']),
        ]); 

        // lead table 

        $user->lead()->create([
            'firstname'=>$regdatas['lead']['firstname'],
            'lastname'=>$regdatas['lead']['lastname'],
            'gender_id'=>$regdatas['lead']['gender_id'],
            'age'=>$regdatas['lead']['age'],
            'email'=>$regdatas['email'],
            'country_id'=>$regdatas['country_id'],
            'region_id'=>$regdatas['region_id'],
            'city_id'=>$regdatas['city_id'],
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));


        


   
    }
}
