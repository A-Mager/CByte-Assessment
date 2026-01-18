<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SharedPassword;
use Illuminate\Support\Facades\Crypt;

class SharedPasswordController extends Controller
{
    public function store(Request $request)
    {
        $link_key = str()->random();

        $sharedPassword = new SharedPassword([
            'password' => Crypt::encryptString($request->password),
            'link_key' => $link_key,
            'call' => 0,
            'threshold' => $request->amount,
            'time_valid' => $request->time,

        ]);
        
        $sharedPassword->save();

        return redirect('/')->with(['link_key' => $sharedPassword->link_key, 'threshold' => $sharedPassword->threshold, 'time_valid' => $sharedPassword->time_valid]);


    }

    public function show($link_key)
    {
        
        $pass = SharedPassword::firstWhere('link_key', $link_key);

        //Check if row actually has been returned
        if($pass == null){
            return redirect('/');
        }

        //Check if link threshold has been reached
        $pass->increment('call');
        if($pass->threshold == $pass->call || $pass->threshold <= $pass->call){
            $remainingClicks = 0;
            $pass->delete();
        }
        else{
            $remainingClicks = $pass->threshold - $pass->call;
        }
        //Decrypt the password so it can be used again
        $pass->password = Crypt::decryptString($pass->password);
        
        

        return view('show')->with(['sharedPassword' => $pass, 'remainingClicks' => $remainingClicks]);
        
        
    }
}
