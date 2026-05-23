<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\RekamMedis;
use App\Models\Pasien;
use App\Models\Dokter;
use Livewire\WithPagination;

class RekamMedisIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $isModalOpen = false;
    
    public $rekam_medis_id, $pasien_id, $dokter_id, $keluhan, $diagnosa, $obat, $tanggal_pemeriksaan;

    protected $rules = [
        'pasien_id' => 'required|exists:pasiens,id',
        'dokter_id' => 'required|exists:dokters,id',
        'keluhan' => 'required|string',
        'diagnosa' => 'nullable|string',
        'obat' => 'nullable|string',
        'tanggal_pemeriksaan' => 'required|date',
    ];

    public function render()
    {
        $rekam_medis = RekamMedis::with(['pasien.user', 'dokter'])
            ->whereHas('pasien.user', function($q) {
                $q->where('name', 'like', '%' . $this->search . '%');
            })
            ->orWhereHas('dokter', function($q) {
                $q->where('nama_dokter', 'like', '%' . $this->search . '%');
            })
            ->latest('tanggal_pemeriksaan')
            ->paginate(10);

        return view('livewire.admin.rekam-medis-index', [
            'rekam_medis' => $rekam_medis,
            'pasiens' => Pasien::with('user')->get(),
            'dokters' => Dokter::all(),
        ])->layout('layouts.app');
    }

    public function create()
    {
        $this->resetFields();
        $this->openModal();
    }

    public function openModal()
    {
        $this->isModalOpen = true;
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
    }

    public function resetFields()
    {
        $this->rekam_medis_id = null;
        $this->pasien_id = '';
        $this->dokter_id = '';
        $this->keluhan = '';
        $this->diagnosa = '';
        $this->obat = '';
        $this->tanggal_pemeriksaan = date('Y-m-d');
    }

    public function store()
    {
        $this->validate();

        RekamMedis::updateOrCreate(
            ['id' => $this->rekam_medis_id],
            [
                'pasien_id' => $this->pasien_id,
                'dokter_id' => $this->dokter_id,
                'keluhan' => $this->keluhan,
                'diagnosa' => $this->diagnosa,
                'obat' => $this->obat,
                'tanggal_pemeriksaan' => $this->tanggal_pemeriksaan,
            ]
        );

        session()->flash('message', $this->rekam_medis_id ? 'Rekam Medis Berhasil Diupdate.' : 'Rekam Medis Berhasil Ditambahkan.');
        $this->closeModal();
        $this->resetFields();
    }

    public function edit($id)
    {
        $rm = RekamMedis::findOrFail($id);
        $this->rekam_medis_id = $id;
        $this->pasien_id = $rm->pasien_id;
        $this->dokter_id = $rm->dokter_id;
        $this->keluhan = $rm->keluhan;
        $this->diagnosa = $rm->diagnosa;
        $this->obat = $rm->obat;
        $this->tanggal_pemeriksaan = $rm->tanggal_pemeriksaan;
        
        $this->openModal();
    }

    public function delete($id)
    {
        RekamMedis::find($id)->delete();
        session()->flash('message', 'Rekam Medis Berhasil Dihapus.');
    }
}
