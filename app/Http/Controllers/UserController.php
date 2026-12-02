<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    private function isDemoAccount(User $user): bool
    {
        return in_array(strtolower($user->email), self::DEMO_EMAILS, true);
    }

    public function index(){
        $users = User::all();
        return view('user.index',compact('users'));
    }

    public function newUser(){
        return view('user.new');
    }

    public function insert(Request $data){
        $data->validate([
            'name' => 'required|max:255|min:5',
            'email' => 'required|email|max:255|unique:users',
            'password' => 'required|min:5|alpha_num|confirmed',
            'dob' => 'required|date|before:-12 years',
            'pp' => 'required|'.self::IMAGE_RULE,
        ]);

        $user = User::create([
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
            'name' => $data['name'],
            'dob' => $data['dob'],
            'pp' => $this->storePicture($data->file('pp'), 'users'),
            'role' => 'member',
        ]);
        $user->roles()->attach(Role::where('name','member')->first());

        return redirect('manageuser')->with('status', 'User '.$user->email.' was created.');
    }

    public function profile()
    {
        $user = Auth::User();

        return view('profile')->with(
            ['user' => $user]
        );
    }

    public function editProfile(Request $r)
    {
        $rules = [
            'name' => 'required|min:5|max:255',
            'dob' => 'required|date|before:-12 years',
            // Optional: keep the current picture when none is uploaded.
            'pp' => 'nullable|'.self::IMAGE_RULE,
        ];

        $validation = Validator::make($r->all(), $rules);

        if($validation->fails()){
            return redirect()->back()->withErrors($validation)->withInput();
        }
        $user = Auth::User();

        $user->name = $r->name;
        $user->dob = $r->dob;
        if ($r->hasFile('pp')) {
            $user->pp = $this->storePicture($r->file('pp'), 'users');
        }
        $user->save();

        return redirect('/profile')->with('status', 'Your profile was saved.');

    }

    public function delete($id){

        $user = User::findOrFail($id);

        if ($this->isDemoAccount($user) || $user->id === Auth::id()) {
            return back()->with('error', 'The demo accounts and your own account cannot be deleted.');
        }

        // transactions.user_id has no ON DELETE; remove the user's orders first.
        Transaction::where('user_id', $user->id)->get()->each->delete();
        $user->roles()->detach();
        $user->delete();

        return back()->with('status', 'User '.$user->email.' was deleted.');
    }

    public function viewUpdate($id)
    {
        $user = User::findOrFail($id);

        return view('user.update')->with(
            ['user' => $user]
        );
    }

    public function update(Request $r){

        $user = User::findOrFail($r->id_update);

        $r->validate([
            'email' => 'required|email|max:255|unique:users,email,'.$user->id,
            // Optional on edit: leave empty to keep the current password / picture.
            'password' => 'nullable|min:5|alpha_num|confirmed',
            'name' => 'required|max:255|min:5',
            'dob' => 'required|date|before:-12 years',
            'role' => 'required|in:member,admin',
            'pp' => 'nullable|'.self::IMAGE_RULE,
        ]);

        $demo = $this->isDemoAccount($user);

        // Keep the public demo logins working: their email, password and role are fixed.
        if (!$demo) {
            $user->email = $r->email;
            if ($r->filled('password')) {
                $user->password = bcrypt($r->password);
            }
            $user->role = $r->role;
        }
        $user->name = $r->name;
        $user->dob = $r->dob;
        if ($r->hasFile('pp')) {
            $user->pp = $this->storePicture($r->file('pp'), 'users');
        }
        $user->save();

        if (!$demo) {
            $user->roles()->sync(Role::where('name', $user->role)->pluck('id'));
        }

        if ($demo) {
            return redirect('manageuser')->with('error', 'Demo account: name, birth date and picture were saved; email, password and role were left unchanged.');
        }

        return redirect('manageuser')->with('status', 'User '.$user->email.' was updated.');

    }

    public function changeRole(Request $r){
        $user = User::where('email',$r['email'])->firstOrFail();

        if ($this->isDemoAccount($user)) {
            return redirect()->back()->with('error', 'The roles of the demo accounts cannot be changed.');
        }

        $user->roles()->detach();
        if($r['role_admin']){
            $user->roles()->attach(Role::where('name','admin')->first());
        }
        if($r['role_member']){
            $user->roles()->attach(Role::where('name','member')->first());
        }
        // The navigation menu is driven by users.role; keep it in step with the roles.
        $user->role = $r['role_admin'] ? 'admin' : 'member';
        $user->save();

        return redirect()->back()->with('status', 'Roles of '.$user->email.' were updated.');
    }

}
