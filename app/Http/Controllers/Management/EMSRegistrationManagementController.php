<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\EMSRegistration;
use App\Models\EmsRegistrationBatch;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class EMSRegistrationManagementController extends Controller
{
    public function index()
    {
        $batches = EmsRegistrationBatch::withCount('registrations')->latest()->get();

        return view('management.ems-registrations.index', compact('batches'));
    }

    public function storeBatch(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        EmsRegistrationBatch::create([
            'name' => $validated['name'],
            'is_active' => false,
        ]);

        return back()->with('success', 'Batch pendaftaran berhasil dibuat.');
    }

    public function toggleBatch(EmsRegistrationBatch $batch)
    {
        if (!$batch->is_active) {
            // Nonaktifkan semua batch lain sebelum mengaktifkan yang ini
            EmsRegistrationBatch::where('id', '!=', $batch->id)->update(['is_active' => false]);
            $batch->update(['is_active' => true]);
            $msg = 'Batch ' . $batch->name . ' berhasil dibuka. Pendaftaran sekarang aktif.';
        } else {
            $batch->update(['is_active' => false]);
            $msg = 'Batch ' . $batch->name . ' ditutup. Pendaftaran dinonaktifkan.';
        }

        return back()->with('success', $msg);
    }

    public function destroyBatch(EmsRegistrationBatch $batch)
    {
        // Hapus KTP image di storage
        $registrations = $batch->registrations;
        foreach ($registrations as $reg) {
            if ($reg->ktp_image) {
                Storage::disk('public')->delete($reg->ktp_image);
            }
        }
        
        $batch->registrations()->delete();
        $batch->delete();

        return back()->with('success', 'Batch beserta data pendaftarnya berhasil dihapus.');
    }

    public function showBatch(Request $request, EmsRegistrationBatch $batch)
    {
        $query = $batch->registrations()->latest();

        // Filter berdasarkan tanggal daftar
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ]);
        } elseif ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        } elseif ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $registrations = $query->get();

        return view('management.ems-registrations.show', compact('batch', 'registrations'));
    }

    public function updateStatus(Request $request, EMSRegistration $registration)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['Pending', 'Accepted', 'Rejected'])],
        ]);

        $registration->update([
            'status' => $validated['status'],
        ]);

        return back()->with('success', 'Status pendaftaran berhasil diperbarui menjadi ' . $validated['status']);
    }

    public function destroy(EMSRegistration $registration)
    {
        if ($registration->ktp_image) {
            Storage::disk('public')->delete($registration->ktp_image);
        }
        
        $registration->delete();

        return back()->with('success', 'Pendaftaran berhasil dihapus');
    }

    public function exportExcel(EmsRegistrationBatch $batch)
    {
        $registrations = $batch->registrations()->latest()->get();
        $filename = "ems_registrations_" . \Str::slug($batch->name) . "_" . date('Y-m-d_H-i-s') . ".csv";

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['ID', 'Nama', 'Umur', 'Discord', 'Roblox Username', 'Visi Misi', 'Pengalaman Roleplay', 'Alasan Bergabung', 'Status', 'Tanggal Daftar'];

        $callback = function() use($registrations, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($registrations as $reg) {
                $row['ID']  = $reg->id;
                $row['Nama']    = $reg->full_name;
                $row['Umur']    = $reg->age;
                $row['Discord']  = $reg->discord;
                $row['Roblox']  = $reg->roblox_username;
                $row['Visi Misi']  = $reg->vision_mission;
                $row['Pengalaman']  = $reg->roleplay_experience;
                $row['Alasan']  = $reg->join_reason;
                $row['Status']  = $reg->status;
                $row['Tanggal']  = $reg->created_at->format('Y-m-d H:i:s');

                fputcsv($file, array($row['ID'], $row['Nama'], $row['Umur'], $row['Discord'], $row['Roblox'], $row['Visi Misi'], $row['Pengalaman'], $row['Alasan'], $row['Status'], $row['Tanggal']));
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportXlsx(EmsRegistrationBatch $batch)
    {
        $registrations = $batch->registrations()->latest()->get();
        $filename = "ems_registrations_" . \Str::slug($batch->name) . "_" . date('Y-m-d_H-i-s') . ".xlsx";

        $data = [
            ['ID', 'Nama', 'Umur', 'Discord', 'Roblox Username', 'Visi Misi', 'Pengalaman Roleplay', 'Alasan Bergabung', 'Status', 'Tanggal Daftar']
        ];

        foreach ($registrations as $reg) {
            $data[] = [
                $reg->id,
                $reg->full_name,
                $reg->age,
                $reg->discord,
                $reg->roblox_username,
                $reg->vision_mission,
                $reg->roleplay_experience,
                $reg->join_reason,
                $reg->status,
                $reg->created_at->format('Y-m-d H:i:s')
            ];
        }

        $xlsx = \Shuchkin\SimpleXLSXGen::fromArray($data);
        return response()->streamDownload(function() use ($xlsx) {
            $xlsx->saveAs('php://output');
        }, $filename);
    }

    public function exportPdf(EmsRegistrationBatch $batch)
    {
        $registrations = $batch->registrations()->latest()->get();
        
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('management.ems-registrations.export-pdf', compact('registrations'));
        
        return $pdf->download('ems_registrations_' . \Str::slug($batch->name) . '_' . date('Y-m-d_H-i-s') . '.pdf');
    }

    public function exportWord(EmsRegistrationBatch $batch)
    {
        $registrations = $batch->registrations()->latest()->get();
        $filename = "ems_registrations_" . \Str::slug($batch->name) . "_" . date('Y-m-d_H-i-s') . ".doc";
        
        $headers = [
            "Content-type"        => "application/vnd.ms-word",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];
        
        return response()->view('management.ems-registrations.export-word', compact('registrations'))
                         ->withHeaders($headers);
    }
}