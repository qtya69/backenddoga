<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SignInController extends Controller {
    
    public function register( Request $request ) {

        $user = new User();
        $user->name = $request[ "name" ];
        $user->email = $request[ "email" ];
        $user->password = bcrypt( $request[ "password" ]);

        $user->save();

        return response()->json([ "user" => $user->name, "message" => "Sikeres regisztráció." ]);
    }

    public function login( Request $request ) {

        $user = User::where( "email", $request[ "email" ])->first();
        $token = $user->createToken( "authToken" )->plainTextToken;

        return response()->json([ "user" => $user->name, "token" => $token, "message" => "Sikeres bejelentkezés" ]);
    }

    public function logout() {
        
    }
}
