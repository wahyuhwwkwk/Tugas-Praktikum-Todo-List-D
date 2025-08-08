<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $query = Task::query();

        if ($request->has('status_servis') && $request->status_servis !== '') {
            $query->where('status_servis', $request->status_servis);
        }

        if ($request->has('tanggal_servis') && $request->tanggal_servis !== '') {
            try {
                $tanggal = Carbon::createFromFormat('Y-m-d', $request->tanggal_servis);
                $query->whereDate('tanggal_servis', $tanggal);
            } catch (\Exception $e) {
                // Format tanggal salah
            }
        }

        $tasks = $query->latest()->get();
        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kendaraan' => 'required|string|max:255',
            'jenis_servis'   => 'nullable|string',
            'tanggal_servis' => 'required|date',
            'status_servis'  => 'required|string|in:Belum Servis,Sudah Servis',
        ]);

        Task::create([
            'nama_kendaraan' => $request->nama_kendaraan,
            'jenis_servis'   => $request->jenis_servis,
            'tanggal_servis' => $request->tanggal_servis,
            'status_servis'  => $request->status_servis,
            'selesai'        => $request->has('selesai'),
        ]);

        return redirect()->route('tasks.index')->with('success', 'Jadwal servis berhasil ditambahkan!');
    }

    public function edit(Task $task)
    {
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        $request->validate([
            'nama_kendaraan' => 'required|string|max:255',
            'jenis_servis'   => 'nullable|string',
            'tanggal_servis' => 'required|date',
            'status_servis'  => 'required|string|in:Belum Servis,Sudah Servis',
        ]);

        $task->update([
            'nama_kendaraan' => $request->nama_kendaraan,
            'jenis_servis'   => $request->jenis_servis,
            'tanggal_servis' => $request->tanggal_servis,
            'status_servis'  => $request->status_servis,
            'selesai'        => $request->has('selesai'),
        ]);

        return redirect()->route('tasks.index')->with('success', 'Jadwal servis berhasil diperbarui!');
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Jadwal servis berhasil dihapus!');
    }
}
