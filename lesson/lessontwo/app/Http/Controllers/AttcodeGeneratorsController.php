<?php

namespace App\Http\Controllers;

use App\Models\Attcodegenerator;
use App\Models\Post;
use App\Models\Status;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Log;


class AttcodeGeneratorsController extends Controller
{
     public function index(Request $request)
    {
        // $statusfilter = $request->input('statusfilter');
        // $namefilter = $request['namefilter'];

        // $query = Attcodegenerator::query();

        // if($statusfilter){
        //     $query->where('status_id',$statusfilter);
        // }

        // if($namefilter){
        //     $query->where('name','like','%'.$namefilter.'%');
        // }

        // $tags = $query->paginate(5)->appends($request->except('page'));

        $attcodegenerators = Attcodegenerator::orderBy('created_at','desc')->paginate(5);
        $posts = \DB::table('posts')->where('attshow',3)->orderBy('title','asc')->get(); //  note :: {{post['id]}} array can't. must be called by object in view file . such as {{$post->id}}
        $statuses = Status::whereIn('id',[3,4])->get();     
        $gettoday = Carbon::today()->format("Y-m-d");
        return view('attcodegenerators.index',compact('attcodegenerators','posts','statuses','gettoday'));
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
            'classdate'=> 'required|date',
            'post_id'=> 'required'
        ]);

        $user = Auth::user();
        $user_id = $user->id;
        
        $attcodegenerator = new Attcodegenerator();
        $attcodegenerator->classdate = $request['classdate'];
        $attcodegenerator->post_id = $request['post_id'];
        $attcodegenerator->attcode = is_null($request['attcode']) ? $attcodegenerator->generateattcode(4) : Str::upper($request['attcode']);
        $attcodegenerator->status_id = $request['status_id'];
        $attcodegenerator->user_id = $user_id;
        
        $attcodegenerator->save();

        session()->flash("success","Att Code Created");
        return redirect(route('attcodegenerators.index'));
    }

   
    public function destroy(string $id)
    {
        $attcodegenerator = Attcodegenerator::findOrFail($id);
        $attcodegenerator->delete();

        session()->flash("info","Delete Successfully");
        return redirect()->back();
    }

    public function bulkdeletes(Request $request){
        try{
            $getselectedids = $request->selectedids;
            Attcodegenerator::whereIn('id',$getselectedids)->delete();
            return Response::json(["success"=>"Selected data have been deleted successfully."]);
        }catch(Exception $e){
            Log::error($e->getMessage());
            return Response::json(["status"=>"Failed","message"=>$e->getMessage()]);
        }
    }

    public function changestatus(Request $request){
        $attcodegenerator = Attcodegenerator::findOrFail($request["id"]);
        $attcodegenerator->status_id = $request["status_id"];
        $attcodegenerator->save();


        return response()->json(["success"=>"Status Change Successfully"]);
    }
}
