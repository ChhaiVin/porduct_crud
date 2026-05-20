<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;

use Illuminate\Support\Facades\Session;
class ProductController extends Controller
{

    public function index( Request $request){

        if($request->get('search') != ''){
            $products = Product::orderBy("id","DESC")->where('name',"LIKE",'%'.$request->get('search').'%')->paginate(10);

        }else{
            $products = Product::orderBy('id','DESC')->paginate(10);
        }

        return view('product',[
            'products' => $products
        ]);
    }

    public function create(){
        return view('create');
    }

    public function store(Request $request){

        $validator = Validator::make($request->all(),[
            'name' => 'required|min:4',
            'price' => 'required',
            'qty' => 'required'
        ]);

        if($validator->passes()){
            $product = new Product();
            $product->name = $request->input('name');
            $product->des = $request->input('des');
            $product->price = $request->price;
            $product->qty = $request->qty;

            if($request->file("image") != null){
                $file = $request->file('image');
                //extension image
                $ext = $file->getClientOriginalExtension();

                //set image name
                $imageName = rand(0,99999999).'.'.$ext; 

                //move to directory
                $file->move(public_path("uploads"),$imageName);

                //move image name to table feild
                $product->image = $imageName;
            }

            //with session
            session()->flash("success", "Product create Successfully");

            $product->save();

            return response()->json([
                'status'  =>200,
                'message' =>'Product create successfully'
            ],201);

        }else{
            return response([
                "status" => 500,
                "message" => "Please config error",
                "errors" => $validator->errors()

            ]);
        }
    }

    public function edit($id){
        $product = Product::find($id);
        return view('edit',[
            "product" => $product
        ]);
    }

    public function update(Request $request, string $id){
        // dd($request->all());

        $product = Product::find($id);

        $validator = Validator::make($request->all(),[
            'name' => 'required',
            'price' => 'required',
            'qty' => 'required',

        ]);

        if($product == null){
            return redirect()->back()->with("error","Porduct not fount with id $id");
        }

        if($validator->passes()){

            $product->name = $request->input('name');
            $product->des = $request->input('des');
            $product->price = $request->price;
            $product->qty = $request->qty;

            if($request->hasFile('image')){

                $file = $request->file('image');

                $imageName = rand(0,99999999).'.'.$file->getClientOriginalExtension();

                $file->move(public_path("uploads"),$imageName);

                if($request->old_image != null){
                    $image_path = public_path("uploads/".$request->old_image);
                    if(File::exists($image_path)){

                        File::delete($image_path);

                    }
                }
            }else{
                    $imageName = $request->old_image;

            }
            $product->image = $imageName;

            $product->save();

            return redirect()->route('product.list')->with('success','Product update success');

        }else{
            return redirect()->back()->withInput()->withErrors($validator);
        }
    }

    public function delete(string $id){

        $product = Product::find($id);

        if($product == null){
            return redirect()->back();
        }

        //delete image
        if($product->image != null){
            $image_path = public_path("uploads/".$product->image);
            if(File::exists($image_path)){
                File::delete($image_path);
            }
        }
        $product->delete();

        return redirect()->back()->with("success","Product Delete Successfully");
    }

}
