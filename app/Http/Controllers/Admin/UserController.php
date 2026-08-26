<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
 use App\Models\User;

/*class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     
    public function index()
    {
        return view('admin.manageuser');
        

    }

public function index()
{
    $users = User::all();
    return view('admin.manageuser', compact('users'));
}

    /**
     * Show the form for creating a new resource.
    
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
    
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
    
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
    
  public function destroy(string $id)
{
    $user = User::findOrFail($id);
    $user->delete();

    return redirect()->back()->with('success','User deleted');
}
}*/




class UserController extends Controller
{
    public function index()
    {
        $users = User::query()->latest()->get();
        return view('admin.manageuser', compact('users'));
    }

    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'address' => $request->address,
        ]);

        return back()->with('success', 'Update successful');
    }

    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        
        // Status 'blocked' karne se DB mein data rahega par page se hide ho jayega
        $user->status = 'blocked';
        $user->save();

        return redirect()->back()->with('success', 'User blocked successfully.');
    }
}
