<?php

namespace App\Http\Controllers\API;

use Exception;
use App\Models\User;
use Illuminate\Http\Request;
use App\Traits\GeneralTrait;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    use GeneralTrait;

    public function register(Request $request)
    {
         try
        {

         $rules = [
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users',
                'phone' => 'nullable|string',
                'password' => 'required|min:6',
                'role' => 'in:admin,manager,user'
            ];

            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()) {
                $code = $this->returnCodeAccordingToInput($validator);
                return $this->returnValidationError($code, $validator);
            }

        $user = User::create([
            'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' =>Hash::make($request->password),
                'role' => $request->role
        ]);

        return $this->ReturnData('user',$user,'User registered successfully..');
        }
        catch(Exception $ex)
        {
            return $this->ReturnError($ex->getCode(),$ex->getMessage());
        }

    }


    public function login(Request $request)
    {
        try
        {
            $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return $this->ReturnError('error','credentials are incorrect..');
        }

        $token = $user->createToken('api-token')->plainTextToken;

        return $this->ReturnData('user',['token' => $token,
            'user' => $user],
            'Login successfully');
        }
        catch(Exception $ex)
        {
            return $this->ReturnError($ex->getCode(),$ex->getMessage());
        }

    }


    public function logout(Request $request)
    {

         try
        {
            $request->user()->tokens()->delete();
            return $this->ReturnSuccess('200','Logged out successfully..');
        }
        catch(Exception $ex)
        {
            return $this->ReturnError($ex->getCode(),$ex->getMessage());
        }

    }

     public function me(Request $request)
    {
        $user=$request->user();
        return $this->ReturnData('user',$user,'this is me..');

    }
}
