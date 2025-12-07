<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Character;
use Illuminate\Http\Request;

class CharacterController extends Controller
{
    // Ambil List Semua
    public function index()
    {
        $characters = Character::select('name', 'slug', 'rarity', 'element', 'role', 'image_url', 'tier_data')->get();
        
        return response()->json([
            'status' => 'success',
            'data' => $characters
        ]);
    }

    // Ambil Detail Satu (INI YANG BIKIN ERROR NOT FOUND)
    public function show($slug)
    {
        // Pastikan pakai 'where', BUKAN 'find'
        $character = Character::where('slug', $slug)->first();

        if (!$character) {
            return response()->json(['message' => 'Character not found'], 404);
        }

        return response()->json(['status' => 'success', 'data' => $character]);
    }
}