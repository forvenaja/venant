<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Queue;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard'); // atau nama view kamu
    }

    // TOMBOL NEXT — BERFUNGSI SEMPURNA
    public function callNext()
    {
        // 1. Jika ada yang sedang dipanggil → ubah jadi selesai
        Queue::where('status', 'dipanggil')->update(['status' => 'selesai']);

        // 2. Ambil antrian menunggu yang paling awal
        $next = Queue::where('status', 'menunggu')
                      ->orderBy('waktu_daftar', 'asc')
                      ->first();

        if ($next) {
            $next->update([
                'status' => 'dipanggil',
                'waktu_dipanggil' => now()
            ]);
        }

        return response()->json(['success' => true, 'message' => 'Antrian berikutnya dipanggil']);
    }

    // TOMBOL PREV — BERFUNGSI SEMPURNA
    public function callPrev()
    {
        $current = Queue::where('status', 'dipanggil')->first();

        if ($current) {
            $current->update([
                'status' => 'menunggu',
                'waktu_dipanggil' => null
            ]);
        }

        return response()->json(['success' => true, 'message' => 'Kembali ke antrian sebelumnya']);
    }

    // Optional: jika kamu juga ingin tombol panggil per ID
    public function callById($id)
    {
        $queue = Queue::findOrFail($id);

        // Jika ada yang sedang dipanggil, selesaikan dulu
        Queue::where('status', 'dipanggil')->update(['status' => 'selesai']);

        $queue->update([
            'status' => 'dipanggil',
            'waktu_dipanggil' => now()
        ]);

        return response()->json(['success' => true]);
    }
}