<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileController extends Controller {
    
    public function getProfile(Request $request) {
        return response()->json($request->user());
    }

    public function setProfile(Request $request) {
        $user = $request->user();
        $user->email = $request["email"];
        $user->save();

        return response()->json([
            "message" => "Email cím frissítve"
        ]);
    }

    public function changePassword(Request $request) {
        $user = $request->user();
        $user->password = bcrypt($request["password"]);
        $user->save();

        return response()->json([
            "message" => "Jelszó módosítva"
        ]);
    }

    public function destroyAccount(Request $request) {
        $user = $request->user();
        $user->tokens()->delete();
        $user->delete();

        return response()->json([
            "message" => "Fiók törölve"
        ]);
    }
}
