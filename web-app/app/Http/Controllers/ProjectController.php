<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Process; // <--- JANGAN LUPA INI

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::orderBy('created_at', 'desc')->get();
        return view('projects.index', compact('projects'));
    }

    public function scrape($id)
    {
        $project = Project::findOrFail($id);
        $project->update(['status' => 'scraping']);

        try {
            $response = Http::post('http://localhost:3000/api/scrape', [
                'url' => $project->url,
                'project_id' => $project->id,
            ]);
            
            if ($response->successful()) {
                return back()->with('success', 'Golang mulai bekerja...');
            }
            return back()->with('error', 'Gagal connect ke Golang.');
        } catch (\Exception $e) {
            return back()->with('error', 'Golang mati! Cek terminal.');
        }
    }

    // === TAMBAHAN BARU: FUNGSI UNTUK ANALISIS AI ===
   public function analyze($id)
    {
        
        // 1. Perpanjang waktu PHP (Server)
        set_time_limit(1200); 

        $project = Project::findOrFail($id);
        
        // Update status jadi processing
        $project->status = 'processing';
        $project->save();

        // 2. Tentukan path python dan script
        $pythonPath = base_path('python-ml/venv/Scripts/python.exe'); // Sesuaikan path venv Anda
        $scriptPath = base_path('python-ml/train.py');

        // 3. PANGGIL PYTHON DENGAN TIMEOUT LAMA (Ini kuncinya!)
        // Tambahkan ->timeout(1200) sebelum ->run()
        $result = Process::timeout(1200)->run("{$pythonPath} \"{$scriptPath}\" {$id}");

        // Cek error seperti biasa...
        if ($result->failed()) {
            $project->status = 'failed';
            $project->save();
            return back()->with('error', 'Error Python: ' . $result->errorOutput());
        }

        return back()->with('success', 'Analisis AI (RoBERTa) Selesai!');
        // 1. Definisikan Lokasi Python & Script
        $pythonPath = base_path('../python-ml/venv/Scripts/python.exe'); 
        $scriptPath = base_path('../python-ml/train.py');

        // 2. Jalankan Perintah dengan Environment Windows (FIX ERROR HASH & MATPLOTLIB)
        $result = Process::env([
            'SYSTEMROOT'  => getenv('SYSTEMROOT'),
            'PATH'        => getenv('PATH'),
            'TEMP'        => getenv('TEMP'),
            'TMP'         => getenv('TMP'),
            'USERPROFILE' => getenv('USERPROFILE'),
            'HOMEDRIVE'   => getenv('HOMEDRIVE'),
            'HOMEPATH'    => getenv('HOMEPATH'),
        ])->timeout(120)->run("{$pythonPath} \"{$scriptPath}\" {$id}");

        // 3. --- BAGIAN INI YANG TADI HILANG ---
        // Cek apakah Python sukses atau gagal
        if ($result->successful()) {
            return back()->with('success', 'Analisis AI Selesai! Grafik berhasil dibuat.');
        } else {
            // Kita gabungkan pesan Error (stderr) dan Pesan Biasa (stdout)
            // Agar kalau Python bilang "Tidak ada data", kita bisa membacanya.
            $pesan = $result->errorOutput();
            if (empty($pesan)) {
                $pesan = $result->output(); // Ambil dari output biasa jika error kosong
            }
            
            return back()->with('error', 'Error Python: ' . $pesan);
        }
    }

    // Tambahkan fungsi baru ini:
public function store(Request $request)
{
    // 1. Validasi Input
    $request->validate([
        'title' => 'required',
        'url' => 'required|url'
    ]);

    // 2. Simpan ke Database
    Project::create([
        'title' => $request->title,
        'url' => $request->url,
        'status' => 'pending' // Status awal
    ]);

    // 3. Kembali ke halaman utama
    return back()->with('success', 'Project baru berhasil ditambahkan!');
}

public function show($id)
    {
        // Ambil project beserta komentarnya (kita pagination 50 per halaman biar ringan)
        $project = Project::with(['comments' => function($query) {
            $query->paginate(50);
        }])->findOrFail($id);

        $comments = $project->comments()->paginate(50);

        return view('projects.show', compact('project', 'comments'));
    }

    // Update Label Manual oleh Manusia
    public function updateComment(Request $request, $id)
    {
        $comment = Comment::findOrFail($id);
        
        // Update label sesuai inputan user
        $comment->sentiment_label = $request->label;
        
        // Kita kasih tanda bahwa ini sudah diperbaiki manusia (opsional, untuk nandaan aja)
        // $comment->is_corrected = true; 
        
        $comment->save();

        return response()->json(['success' => true, 'message' => 'Label updated!']);
    }

}