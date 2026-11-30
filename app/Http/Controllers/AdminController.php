<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdminRequest;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $admins= Admin::all();
        return view('dashboard.pages.admins.table' , compact('admins'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
return view('dashboard.pages.admins.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AdminRequest $request)
    {
       $admin = $request-> except("_token" , "confirm");
       $img_name = $request->file('img')->store("images/admins","public");
       $admin['img'] = $img_name;
       Admin::create($admin);
       return to_route('admin.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $admin = Admin::find($id);
        return view('dashboard.pages.admins.edit' , compact('admin'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {


      if($request->hasFile('img')){
       $admin = $request-> except("_token" , "_method");
        $img_name = $request->file('img')->store("images/admins","public");
       $admin['img'] = $img_name;
          Admin::find($id)->update($admin);


      }else{
      Admin::find($id)->update($request->except("_token" , "_method" ));

      }

      return to_route('admin.index');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Admin::find($id)->delete();
        return to_route('admin.index');
    }
}
