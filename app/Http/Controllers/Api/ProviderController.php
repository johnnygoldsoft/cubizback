<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Provider;
use Illuminate\Http\Request;

class ProviderController extends Controller
{
    //
    public function index()
    {
        $providers = Provider::all();
        return response()->json($providers);
    }

    // Détails d’un fournisseur
    public function show(Provider $provider)
    {
        return response()->json($provider);
    }
}
