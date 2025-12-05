<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Category;
use App\Models\Service;

class ServiceController extends Controller
{

    // ✅ SHOW CATEGORIES
    public function categories(){
        $categories = Category::all();
        return view('superadmin.categories.index',compact('categories'));
    }

    // ✅ STORE CATEGORY
    public function storeCategory(Request $request){
        Category::create(['name'=>$request->name]);
        return back()->with('success','Category added');
    }

    // ✅ DELETE CATEGORY
    public function deleteCategory($id){
        Category::findOrFail($id)->delete();
        return back();
    }

    // ✅ SERVICES PAGE
    public function services(){
        $categories = Category::all();
        $services = Service::with('category')->get();
        return view('superadmin.services.index',compact('services','categories'));
    }

    // ✅ STORE SERVICE WITH IMAGE
    public function storeService(Request $request){
        $request->validate([
        'title' => 'required',
        'price' => 'required|numeric',
        'category_id' => 'required',
        'image' => 'image|required'
    ]);

        $imagePath = null;

        if($request->hasFile('image')){
            $imagePath = $request->file('image')
                                ->store('services','public');
        }

        Service::create([
            
            'title'=>$request->title,
            'price'=>$request->price,
            'category_id'=>$request->category_id,
            'image'=>$imagePath,
            'description' => $request->description ?? '',
            'admin_id' => null
        ]);

        return back()->with('success','Service created');
    }

    public function deleteService($id){
        Service::findOrFail($id)->delete();
        return back();
    }
}
