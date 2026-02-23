<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Aspirasi;
use App\Models\Responses;

class ResponsesController extends Controller
{
    public function store(Request $request, Aspirasi $aspirasi){
        $request->validate([
            'message'=> 'required'
        ]);

        if (
            Auth::user()->role === 'user' &&
            $aspirasi->user_id !== Auth::id()
        ) {
            abort(403);
        }

        Responses::create([
            'id_aspirasi'   => $aspirasi->id,
            'user_id'       => Auth::id(),
            'message'       => $request->message,
        ]);

        return redirect()
        ->route('aspirasi.show', $aspirasi->id)
        ->with('success', 'Balasan berhasil dikirim');
    }

}
