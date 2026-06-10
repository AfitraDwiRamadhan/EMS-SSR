<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EMSRegistration;
use App\Models\EmsRegistrationBatch;

class EMSRegistrationController extends Controller
{
    public function index()
    {
        $activeBatch = EmsRegistrationBatch::where('is_active', true)->first();
        return view('pages.pendaftaran-ems', compact('activeBatch'));
    }

    public function store(Request $request)
    {
        $activeBatch = EmsRegistrationBatch::where('is_active', true)->first();

        if (!$activeBatch) {
            return back()->with('error', 'Pendaftaran sedang ditutup.');
        }

        $messages = [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'integer' => ':attribute harus berupa angka.',
            'min' => ':attribute minimal :min.',
            'max' => ':attribute maksimal :max.',
            'image' => ':attribute harus berupa file gambar.',
            'mimes' => ':attribute harus berformat: :values.',
            'ktp_image.max' => 'Ukuran foto KTP tidak boleh lebih dari 5MB.'
        ];

        $validated = $request->validate([

            'full_name' => 'required|string|max:255',
            'age' => 'required|integer|min:15|max:100',
            'discord' => 'required|string|max:255',
            'roblox_username' => 'required|string|max:255',
            'ktp_image' => 'required|image|mimes:jpg,jpeg,png|max:5120',
            'vision_mission' => 'required|string',
            'roleplay_experience' => 'required|string',
            'join_reason' => 'required|string',

        ], $messages);

        $photo = $request->file('ktp_image')->store('ktp-images', 'public');

        EMSRegistration::create([

            'full_name' => $validated['full_name'],
            'age' => $validated['age'],
            'discord' => $validated['discord'],
            'roblox_username' => $validated['roblox_username'],
            'ktp_image' => $photo,
            'vision_mission' => $validated['vision_mission'],
            'roleplay_experience' => $validated['roleplay_experience'],
            'join_reason' => $validated['join_reason'],
            'status' => 'Pending',
            'batch_id' => $activeBatch->id
        ]);

        return back()->with('success', 'Pendaftaran EMS berhasil dikirim!');
    }
}