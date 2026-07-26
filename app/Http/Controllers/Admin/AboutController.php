<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Option;
use App\Traits\Uploader;
use Cache;
class AboutController extends Controller
{
    use Uploader;

    public function __construct(){
         $this->middleware('permission:about'); 
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
       $languages = get_option('languages',true);

       $counter_section=  get_option('counter',true);

       return view('admin.about.index',compact('counter_section','languages'));
    }

  
     /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
      
        if ($request->type == 'counter') {
            $counter= Option::where('key','counter')->where('lang',$request->lang)->first();
            if (empty($counter)) {
                $counter = new Option;
                $counter->key = 'counter';
                $counter->lang = $request->lang;
            }
            $counter->value = json_encode($request->counter);
            $counter->save();
           
            Cache::forget('counter');

            return response()->json(['message'=>__('Counter Settings Updated...')]);
        }

    }

}
