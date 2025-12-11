<?php

namespace App\Http\Controllers;

use App\Models\Queue;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class QueueController extends Controller
{
    // ===============================
    // 1. LAYAR TV ANTRIAN
    // ===============================
    public function display()
    {
        return view('display'); // pastikan file display.blade.php ada
    }

    // API untuk layar real-time
    public function getLatest()
    {
        return response()->json([
            'called' => Queue::where('status', 'dipanggil')
                            ->latest()
                            ->first(),

            'queues' => Queue::whereDate('created_at', Carbon::today())
                            ->orderBy('id', 'asc')
                            ->get()
        ]);
    }


    // ===============================
    // 2. HALAMAN ADMIN UNTUK SEMUA ANTRIAN
    // ===============================
    public function index()
{
    return Antrian::orderBy('id')->get();
}

public function status()
{
    return [
        'dipanggil' => Antrian::where('status', 'dipanggil')->first(),
        'pending'   => Antrian::where('status', 'pending')->get(),
        'selesai'   => Antrian::where('status', 'selesai')->get(),
    ];
}

public function next()
{
    $current = Antrian::where('status', 'dipanggil')->first();

    if (!$current) {
        $next = Antrian::where('status', 'pending')
                       ->orderBy('id')
                       ->first();
    } else {
        $next = Antrian::where('id', '>', $current->id)
                       ->where('status', 'pending')
                       ->orderBy('id')
                       ->first();

        $current->update(['status' => 'selesai']);
    }

    if ($next) {
        $next->update(['status' => 'dipanggil']);
    }

    return response()->json([
        'called' => $next,
    ]);
}

public function prev()
{
    $current = Antrian::where('status', 'dipanggil')->first();

    if (!$current) {
        return response()->json(['error' => 'Tidak ada antrian aktif']);
    }

    $prev = Antrian::where('id', '<', $current->id)
                   ->orderBy('id', 'desc')
                   ->first();

    if ($prev) {
        $current->update(['status' => 'pending']);
        $prev->update(['status' => 'dipanggil']);
    }

    return response()->json([
        'called' => $prev,
    ]);
}



    // ===============================
    // 3. UPDATE STATUS (dipanggil / selesai / batal)
    // ===============================
    public function updateStatus(Request $request, $id)
    {
        $queue = Queue::findOrFail($id);
        $queue->status = $request->status;  // menunggu / dipanggil / selesai / batal
        $queue->save();

        return back()->with('success', 'Status berhasil diperbarui');
    }


    // ===============================
    // 4. STORE DARI ADMIN (punyamu)
    // ===============================
    public function storeFromAdmin(Request $request)
    {
        $request->validate([
            'nama'      => 'required|string|max:255',
            'keperluan' => 'nullable|string|max:255',
        ]);

        $todayCount = Queue::whereDate('created_at', Carbon::today())->count();
        $nomorAntrian = 'A' . str_pad($todayCount + 1, 3, '0', STR_PAD_LEFT);

        $antrian = Queue::create([
            'nomor_antrian' => $nomorAntrian,
            'nama'          => $request->nama,
            'keperluan'     => $request->keperluan ?? null,
            'status'        => 'menunggu',
            'waktu_daftar'  => now(),
        ]);

        return response()->json([
            'success'       => true,
            'nomor_antrian' => $antrian->nomor_antrian,
            'nama'          => $antrian->nama,
        ]);
    }

    public function getCurrentQueue()
{
    $queues = Queue::whereDate('created_at', today())
                   ->orderBy('id')
                   ->get();

    $called = $queues->where('status', 'dipanggil')->first();

    return response()->json([
        'queues' => $queues,
        'called' => $called
    ]);
}
}
