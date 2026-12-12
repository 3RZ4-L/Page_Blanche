<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MyUser;
use App\Models\Entry;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function connect(Request $request){
        $login = $request->input('login');
        $password = $request->input('password');

        if(!$request->filled('login') ||!$request->filled('password')){
            return to_route("view_signin")->with("message", "Please fill all the fields");
        }

        $user = new MyUser($login, $password);

        try{
            if(!$user->exists()){
                return to_route("view_signin")
                    ->with("message", "Wrong login/password");
            }
        }
        catch(\PDOException $err){
            return to_route("view_signin")
                ->with("message", "DB error : ".$err->getMessage());
        }
        catch(\Exception $err){
            return to_route("view_signin")
                ->with("message", "Error : ".$err->getMessage());
        }

        $user->setPassword(null);
        $request->session()->put('user', $user);

        return to_route("view_account");
    }

    public function create(Request $request){
        $login = $request->input('login');
        $password = $request->input('password');
        $confirm = $request->input('confirm');

        if(!$request->filled('login') ||
            !is_string($login) ||
            !$request->filled('password') ||
            !is_string($password)||
            !$request->filled('confirm') ||
            !is_string($confirm)){
                return to_route("view_signup")
                    ->with("message", "Please fill all the fields");
            }

        if($password !== $confirm){
            return to_route("view_signup")
                ->with("message", "The two passwords don't match");
        }

        $user = new MyUser($login ,$password);

        try{
            $user->create();
        }
        catch(\PDOException $err){
            return to_route("view_signup")
                ->with("message", $err->getMessage());
        }
        catch(\Exception $e){
            return to_route("view_signup")
                ->with("message", $e->getMessage());
        }

        return to_route("view_signin")
            ->with("message", "account created. Now you can sign in.");
    }

    public function updatePassword(Request $request){
        $user = $request->user;

        $newPass = $request->input("newpassword");
        $confirmPass = $request->input("confirmpassword");

        if(!$request->filled("newpassword")||
            !$request->filled("confirmpassword")||
            !is_string($newPass)||
            !is_string($confirmPass)){
                return to_route("view_formpassword")
                    ->with("message", "One of the fields not completed");
        }

        if($newPass !== $confirmPass){
            return to_route("view_formpassword")
                ->with("message", "Error : passwords are different.");
        }

        try{
            $user->changePassword($newPass);

            $user->setPassword(null);
            $request->session()->put('user', $user);
        }
        catch(\PDOException $e){
            return to_route("view_formpassword")
                ->with("message", $e->getMessage());
        }
        catch(\Exception $e){
            return to_route("view_formpassword")
                ->with("message", $e->getMessage());
        }

        return to_route("view_account")
            ->with("message", "Password successfully updated.");
    }

    public function delete(Request $request){
        $user = $request->user;

        try{
            $images = Entry::where('login', $user->login())
                ->whereNotNull('image')
                ->pluck('image')
                ->all();

            DB::transaction(function () use ($user) {
                Entry::where('login', $user->login())->delete();
                $user->delete();
            });

            Storage::disk('public')->delete($images);
        }
        catch(\PDOException $e){
            return to_route("view_account")
                ->with("message", $e->getMessage());
        }
        catch(\Exception $e){
            return to_route("view_account")
                ->with("message", $e->getMessage());
        }

        $request->session()->forget('user');

        return to_route("view_signin")
            ->with("message", "account successfully deleted.");
    }   
}