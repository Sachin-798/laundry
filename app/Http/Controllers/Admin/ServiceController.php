<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Service;

class ServiceController extends Controller
{
    // Show all services
    public function index(){
        $services = Service::where('admin_id',1)->get();
        return view('admin.services.index', compact('services'));
    }

    // Show create form
    public function create(){
        return view('admin.services.create');
    }

    // Store service
    public function store(Request $request){

        $request->validate([
            'title'=>'required',
            'description'=>'required',
            'image'=>'required|image'
        ]);

        $imageName = time().'.'.$request->image->extension();
        $request->image->move(public_path('services'), $imageName);

        Service::create([
            'admin_id' => 1,  // login baad me dynamic
            'title' => $request->title,
            'description' => $request->description,
            'image' => 'services/'.$imageName
        ]);

        return redirect()->back()->with('success','Service Added');
    }

    // Delete Service
    public function delete($id){
        Service::findOrFail($id)->delete();
        return back()->with('success','Service Deleted');
    }
}
