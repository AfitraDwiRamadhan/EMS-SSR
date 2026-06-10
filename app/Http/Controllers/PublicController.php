<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Recruitment;
use App\Models\Appointment;
use App\Models\Medicine;
use App\Models\MedicineOrder;
use App\Models\Feedback;

class PublicController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | EMS Registration
    |--------------------------------------------------------------------------
    */

    public function storeRegistration(Request $request)
    {
        $validated = $request->validate([

            'full_name' => 'required|max:255',
            'age' => 'required|integer',
            'discord' => 'required|max:255',
            'roblox_username' => 'required|max:255',

            'ktp_photo' => 'required|image|mimes:jpg,jpeg,png|max:2048',

            'vision_mission' => 'required',
            'roleplay_experience' => 'required',
            'join_reason' => 'required',
        ]);

        $photo = $request->file('ktp_photo')->store('registrations', 'public');

        Recruitment::create([

            'full_name' => $validated['full_name'],
            'age' => $validated['age'],
            'discord' => $validated['discord'],
            'roblox_username' => $validated['roblox_username'],

            'ktp_image' => $photo,

            'vision_mission' => $validated['vision_mission'],
            'roleplay_experience' => $validated['roleplay_experience'],
            'reason' => $validated['join_reason'],
        ]);

        return back()->with('success', 'Pendaftaran EMS berhasil dikirim.');
    }

    /*
    |--------------------------------------------------------------------------
    | Doctor Appointment
    |--------------------------------------------------------------------------
    */

    public function storeAppointment(Request $request)
    {
        $validated = $request->validate([

            'patient_name' => 'required|max:255',
            'phone_number' => 'required|max:255',

            'doctor_type' => 'required',
            'specialization' => 'required',

            'appointment_date' => 'required|date',

            'ktp_photo' => 'required|image|mimes:jpg,jpeg,png|max:2048',

            'complaint' => 'required',

            'discord_username' => 'required|max:255',
        ]);

        $photo = $request->file('ktp_photo')->store('appointments', 'public');

        Appointment::create([

            'patient_name' => $validated['patient_name'],
            'phone_number' => $validated['phone_number'],

            'doctor_type' => $validated['doctor_type'],
            'specialization' => $validated['specialization'],

            'appointment_date' => $validated['appointment_date'],

            'ktp_image' => $photo,

            'complaint' => $validated['complaint'],

            'discord' => $validated['discord_username'],
        ]);

        return back()->with('success', 'Appointment berhasil dibuat.');
    }

    /*
    |--------------------------------------------------------------------------
    | Medicine Order
    |--------------------------------------------------------------------------
    */

    public function storeMedicineOrder(Request $request)
    {
        $validated = $request->validate([

            'order_type' => 'required',

            'ic_name' => 'required|max:255',

            'quantity' => 'required|integer|min:1',

            'ktp_photo' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($validated['order_type'] === 'warga') {
            $recentOrder = MedicineOrder::where('customer_name', $validated['ic_name'])
                ->where('order_type', 'warga')
                ->where('created_at', '>=', now()->subDays(2))
                ->first();

            if ($recentOrder) {
                return back()->withErrors(['ic_name' => 'Karakter IC ini sudah memesan obat dalam 2 hari terakhir. Silakan tunggu 2x24 jam dari pesanan sebelumnya.'])->withInput();
            }
        }

        $photo = $request->file('ktp_photo')->store('medicine-orders', 'public');

        $medicine = Medicine::firstOrCreate([
            'name' => 'Paket Bandage',
        ], [
            'description' => 'Paket Bandage (isi 7) farmasi EMS.',
            'stock' => 999,
            'price' => 700,
            'image' => null,
            'is_available' => true,
        ]);

        $total = $validated['quantity'] * 700;

        MedicineOrder::create([

            'customer_name' => $validated['ic_name'],
            'phone_number' => null,
            'order_type' => $validated['order_type'],
            'ktp_image' => $photo,
            'medicine_id' => $medicine->id,
            'quantity' => $validated['quantity'],
            'total_price' => $total,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Pesanan obat berhasil dibuat.');
    }

    /*
    |--------------------------------------------------------------------------
    | Feedback
    |--------------------------------------------------------------------------
    */

    public function storeFeedback(Request $request)
    {
        $validated = $request->validate([

            'name' => 'required|max:255',

            'category' => 'required',

            'message' => 'required',
        ]);

        Feedback::create([
            'name' => $validated['name'],
            'category' => $validated['category'],
            'message' => $validated['message'],
            'is_published' => true,
        ]);

        return back()->with('success', 'Feedback berhasil dikirim.');
    }
}