<?php

namespace App\Http\Controllers\admin;

use App\Models\Testimonial;
use App\Models\TempImage;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Facades\File;

class TestimonialController extends Controller
{
    //this method will return all testimonials
    public function index(){
        $testimonials = Testimonial::orderBy('created_at','DESC')->get();

         return response()->json([
                'status' => true,
                'data' => $testimonials
            ]);

    }


    //this method will return single testimonial
    public function show($id){
        
        $testimonial = Testimonial::find($id)->get();

        if($testimonial == null){
             return response()->json([
                'status' => false,
                'message' => 'Testimonial not found'
            ]);
        }

         return response()->json([
                'status' => true,
                'data' => $testimonial
            ]);
    }


    //this method will insert all/single testimonials
    public function store(Request $request){

        $validator = Validator::make($request->all(),[
            'testimonial' => 'required',
            'citation' => 'required'
        ]);

        if($validator->fails()){
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }

        $testimonial = new Testimonial();
        $testimonial->testimonial = $request->testimonial;
        $testimonial->citation = $request->citation;
        $testimonial->save();

        // Save Temp Image
        if($request->imageId > 0){
           
            $tempImage = TempImage::find($request->imageId);
            if($tempImage != null){
                $extArray = explode('.', $tempImage->name);
                $ext = last($extArray);

                $fileName = strtotime('now').$testimonial->id.'.'.$ext;


                // create small thumbnail here
                $sourcePath = public_path('uploads/temp/'.$tempImage->name);
                $desPath = public_path('uploads/testimonials/'.$fileName);
                $manager = new ImageManager(Driver::class);
                $image = $manager->read($sourcePath); 
                $image->coverDown(300, 300);
                $image->save($desPath);

                $testimonial->image = $fileName;
                $testimonial->save();

            }

        }
        
         return response()->json([
                'status' => true,
                'message' => 'Testimonial added successfully'
            ]);
        
    }


    public function update($id, Request $request){

        $testimonial = Testimonial::find($id);

        if($testimonial == null){
             return response()->json([
                'status' => false,
                'message' => 'Testimonial not found'
            ]);
        }

       

        $validator = Validator::make($request->all(),[
            'testimonial' => 'required',
            'citation' => 'required'
        ]);

        if($validator->fails()){
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }

        
        $testimonial->testimonial = $request->testimonial;
        $testimonial->citation = $request->citation;
        $testimonial->save();

        // Save Temp Image
        if($request->imageId > 0){
            $oldImage = $testimonial->image;
            $tempImage = TempImage::find($request->imageId);  
            if($tempImage != null){
                $extArray = explode('.', $tempImage->name);
                $ext = last($extArray);

                $fileName = strtotime('now').$testimonial->id.'.'.$ext;


                // create small thumbnail here
                $sourcePath = public_path('uploads/temp/'.$tempImage->name);
                $desPath = public_path('uploads/testimonials/'.$fileName);
                $manager = new ImageManager(Driver::class);
                $image = $manager->read($sourcePath); 
                $image->coverDown(300, 300);
                $image->save($desPath);

                
                $testimonial->image = $fileName;
                $testimonial->save();


                if($oldImage != ''){
                    File::delete(public_path('uploads/testimonials/'.$oldImage));
                }
            }

         }
             return response()->json([
                'status' => true,
                'message' => 'Testimonial updated successfully'
            ]);


      }


      public function destroy($id){

        $testimonial = Testimonial::find($id);

        if($testimonial == null){
             return response()->json([
                'status' => false,
                'message' => 'Testimonial not found'
            ]);
        }

         if($testimonial->image != ''){
                    File::delete(public_path('uploads/testimonials/'.$testimonial->image));
                }

        $testimonial->delete();

        return response()->json([
                'status' => true,
                'message' => 'Testimonial deleted successfully'
            ]);

      }

}
