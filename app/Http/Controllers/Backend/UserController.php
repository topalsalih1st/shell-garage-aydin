<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;



class UserController extends Controller
{

    public function __construct()
    {
        $this->returnUrl ="/admin/users";
    }
    /**
     * Display a listing of the resource.
     */    
    public function index()
    {
       $users=User::all();
       return view("backend.users.index", ["users" => $users]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("backend.users.insert_form");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserRequest $request)
    {
        $user=new User();
        $data = $this->prepare($request, $user->getFillable());
        $user->fill($data);
        $user->save();

        return Redirect::to($this->returnUrl);
       
    }

    /**
     * Display the specified resource.
     */
 

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        return view("backend.users.update_form",["user" =>$user]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserRequest $request, User $user)
    {
        $data = $this->prepare($request, $user->getFillable());
        $user->fill($data);
        $user->save();

        return Redirect::to($this->returnUrl);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user): JsonResponse
    {
        $user->delete();
        return response()->json(["message" =>"Done","id"=>$user->user_id]);
    }
    public function passwordForm(User $user) {
        return view("backend.users.password_form",["user" => $user]);
    }
    public function changePassword(User $user,UserRequest $request):RedirectResponse {
        $data = $this->prepare($request, $user->getFillable());
        $user->fill($data);
        $user->save();
        return Redirect::to($this->returnUrl);

    }
}
