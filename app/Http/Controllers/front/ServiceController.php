<?php

namespace App\Http\Controllers\front;

use App\Models\Service;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    // This nethod will return all services
    public function index(){
        $services = Service::where('status', 1)->orderBy('created_at', 'DESC')->get();
         return response()->json([
                'status' => true,
                'data' => $services
            ]);
        
    }

    //This method will return all latest services
    public function latestServices(Request $request){
        $services = Service::where('status', 1)
        ->take($request->get('limit'))
        ->orderBy('created_at', 'DESC')->get();
        return response()->json([
                'status' => true,
                'data' => $services
            ]);
        
    }


    //This method will return a single service
    public function service($id){
        $service = Service::find($id);

        if($service == null){
            return response()->json([
                'status' => false,
                'message ' => 'Service not found'
            ]);
        }

         return response()->json([
                'status' => true,
                'data' => $service
            ]);
        
    }
}
