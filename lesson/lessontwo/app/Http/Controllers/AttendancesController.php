<?php

namespace App\Http\Controllers;

use App\Models\Attendance;

use App\Models\Post;
use App\Models\Status;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Log;

class AttendancesController extends Controller
{
    public function index(Request $request)
    {
        // $statusfilter = $request->input('statusfilter');
        // $namefilter = $request['namefilter'];

        // $query = Attendance::query();

        // if($statusfilter){
        //     $query->where('status_id',$statusfilter);
        // }

        // if($namefilter){
        //     $query->where('name','like','%'.$namefilter.'%');
        // }

        // $tags = $query->paginate(5)->appends($request->except('page'));

        $attendances = Attendance::orderBy('created_at','desc')->paginate(5);
        $posts = \DB::table('posts')->where('attshow',3)->orderBy('title','asc')->get(); //  note :: {{post['id]}} array can't. must be called by object in view file . such as {{$post->id}}
        $statuses = Status::whereIn('id',[3,4])->get(); 
        $gettoday = Carbon::today()->format("Y-m-d");
        return view('attendances.index',compact('attendances','posts','statuses','gettoday'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'classdate'=> 'required|date',
            'post_id'=> 'required',
            'attcode'=> 'required'
        ]);

        $user = Auth::user();
        $user_id = $user->id;
        
        $attendance = new Attendance();

        $classdate = $request['classdate'];
        $postid = $request['post_id'];
        $attcode = Str::upper($request['attcode']);        

        if($attendance->checkattcode($classdate,$postid,$attcode)){
            $attendance->classdate = $classdate;
            $attendance->post_id = $postid;
            $attendance->attcode = $attcode;
            $attendance->user_id = $user_id;

            $attendance->save();

            session()->flash("success","Att Code Created");
        }else{

            session()->flash('error','Failed, Try Again');

        }

        return redirect(route('attendances.index'));
    }

   
    public function destroy(string $id)
    {
        $attendance = Attendance::findOrFail($id);
        $attendance->delete();

        session()->flash("info","Delete Successfully");
        return redirect()->back();
    }

    public function bulkdeletes(Request $request){
        try{
            $getselectedids = $request->selectedids;
            Attendance::whereIn('id',$getselectedids)->delete();
            return Response::json(["success"=>"Selected data have been deleted successfully."]);
        }catch(Exception $e){
            Log::error($e->getMessage());
            return Response::json(["status"=>"Failed","message"=>$e->getMessage()]);
        }
    }

}
