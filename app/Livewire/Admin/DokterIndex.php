<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Dokter;
use Livewire\WithPagination;

class DokterIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $isModalOpen = false;
    
    public $dokter_id, $nama_dokter, $spesialis, $jadwal_praktik;

    protected $rules = [
        'nama_dokter' => 'required',
        'spesialis' => 'required',
        'jadwal_praktik' => 'nullable',
    ];

    public function render()
    {
        $dokters = Dokter::where('nama_dokter', 'like', '%' . $this->search . '%')
            ->orWhere('spesialis', 'like', '%' . $this->search . '%')
            ->paginate(10);

        return view('livewire.admin.dokter-index', [
            'dokters' => $dokters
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
        $this->dokter_id = null;
        $this->nama_dokter = '';
        $this->spesialis = '';
        $this->jadwal_praktik = '';
    }

    public function store()
    {
        $this->validate();

        Dokter::updateOrCreate(
            ['id' => $this->dokter_id],
            [
                'nama_dokter' => $this->nama_dokter,
                'spesialis' => $this->spesialis,
                'jadwal_praktik' => $this->jadwal_praktik,
            ]
        );

        session()->flash('message', $this->dokter_id ? 'Dokter Berhasil Diupdate.' : 'Dokter Berhasil Ditambahkan.');
        $this->closeModal();
        $this->resetFields();
    }

    public function edit($id)
    {
        $dokter = Dokter::findOrFail($id);
        $this->dokter_id = $id;
        $this->nama_dokter = $dokter->nama_dokter;
        $this->spesialis = $dokter->spesialis;
        $this->jadwal_praktik = $dokter->jadwal_praktik;
        
        $this->openModal();
    }

    public function delete($id)
    {
        Dokter::find($id)->delete();
        session()->flash('message', 'Dokter Berhasil Dihapus.');
    }
}
