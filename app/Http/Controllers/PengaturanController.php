<?php

namespace App\Http\Controllers;

use App\Models\Pengaturan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengaturanController extends Controller
{
    public function edit()
    {
        $pengaturan = Pengaturan::firstOrCreate([], [
            'nama_sekolah' => 'SMKN 1 Tilatang Kamang',
            'alamat_sekolah' => 'Jl. Raya Pekan Kamis, Kec. Tilatang Kamang, Kab. Agam, Sumatera Barat',
            'jam_masuk_batas' => '07:30:00',
        ]);

        return view('pengaturan.edit', compact('pengaturan'));
    }

    public function update(Request $request)
    {
        $pengaturan = Pengaturan::firstOrCreate([], [
            'nama_sekolah' => 'SMKN 1 Tilatang Kamang',
        ]);

        $request->validate([
            'nama_sekolah' => 'required|string|max:255',
            'npsn' => 'nullable|string|max:30',
            'alamat_sekolah' => 'nullable|string',
            'telepon' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:100',
            'kepala_sekolah' => 'nullable|string|max:255',
            'nip_kepala_sekolah' => 'nullable|string|max:50',
            'jam_masuk_batas' => 'required|string|max:10',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->only([
            'nama_sekolah',
            'npsn',
            'alamat_sekolah',
            'telepon',
            'email',
            'kepala_sekolah',
            'nip_kepala_sekolah',
        ]);

        $jam = $request->input('jam_masuk_batas');
        $data['jam_masuk_batas'] = strlen($jam) === 5 ? $jam . ':00' : $jam;

        if ($request->hasFile('logo')) {
            if ($pengaturan->logo) {
                Storage::disk('public')->delete($pengaturan->logo);
            }
            $data['logo'] = $request->file('logo')->store('logo-sekolah', 'public');
        }

        $pengaturan->update($data);

        return redirect()->route('pengaturan.edit')
            ->with('success', 'Pengaturan identitas sekolah berhasil disimpan!');
    }
}
