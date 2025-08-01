<?php

namespace App\Http\Controllers\front;

use App\Models\Testimonial;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index(){
        $testimonial = Testimonial::orderBy('created_at','DESC')
        ->where('status', 1)
        ->get();

        return response()->json([
            'status' => true,
            'data' => $testimonial
        ]);
    }
}
