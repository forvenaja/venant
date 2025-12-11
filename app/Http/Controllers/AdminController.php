<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Queue;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard'); 
    }
    public function callNext()
    {
        Queue::where('status', 'dipanggil')->update(['status' => 'selesai']);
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
    public function callById($id)
    {
        $queue = Queue::findOrFail($id);
        Queue::where('status', 'dipanggil')->update(['status' => 'selesai']);

        $queue->update([
            'status' => 'dipanggil',
            'waktu_dipanggil' => now()
        ]);

        return response()->json(['success' => true]);
    }
}