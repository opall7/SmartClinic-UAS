<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Pasien;
use App\Models\User;
use Livewire\WithPagination;
use Livewire\WithFileUploads;

class PasienIndex extends Component
{
    use WithPagination, WithFileUploads;

    public $search = '';
    public $isModalOpen = false;

    // Form fields
    public $pasien_id, $name, $email, $password, $umur, $alamat, $nomor_hp, $jenis_kelamin, $foto_pasien;

    protected $rules = [
        'name' => 'required',
        'email' => 'required|email',
        'umur' => 'nullable|integer',
        'alamat' => 'nullable|string',
        'nomor_hp' => 'nullable|string',
        'jenis_kelamin' => 'nullable|in:Laki-laki,Perempuan',
        'foto_pasien' => 'nullable|image|max:2048',
    ];

    public function render()
    {
        $pasiens = Pasien::with('user')
            ->whereHas('user', function($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%');
            })->paginate(10);

        return view('livewire.admin.pasien-index', [
            'pasiens' => $pasiens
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
        $this->pasien_id = null;
        $this->name = '';
        $this->email = '';
        $this->password = '';
        $this->umur = '';
        $this->alamat = '';
        $this->nomor_hp = '';
        $this->jenis_kelamin = '';
        $this->foto_pasien = null;
    }

    public function store()
    {
        $this->validate();

        $userData = [
            'name' => $this->name,
            'email' => $this->email,
            'role' => 'pasien'
        ];

        if ($this->password) {
            $userData['password'] = bcrypt($this->password);
        }

        if ($this->pasien_id) {
            $pasien = Pasien::find($this->pasien_id);
            $user = $pasien->user;
            $user->update($userData);
        } else {
            $userData['password'] = bcrypt($this->password ?? 'password');
            $user = User::create($userData);
            $pasien = new Pasien();
            $pasien->user_id = $user->id;
        }

        $pasien->umur = $this->umur;
        $pasien->alamat = $this->alamat;
        $pasien->nomor_hp = $this->nomor_hp;
        $pasien->jenis_kelamin = $this->jenis_kelamin;

        if ($this->foto_pasien && !is_string($this->foto_pasien)) {
            $path = $this->foto_pasien->store('fotos', 'public');
            $pasien->foto_pasien = $path;
        }

        $pasien->save();

        session()->flash('message', $this->pasien_id ? 'Pasien Berhasil Diupdate.' : 'Pasien Berhasil Ditambahkan.');
        $this->closeModal();
        $this->resetFields();
    }

    public function edit($id)
    {
        $pasien = Pasien::with('user')->findOrFail($id);
        $this->pasien_id = $id;
        $this->name = $pasien->user->name;
        $this->email = $pasien->user->email;
        $this->umur = $pasien->umur;
        $this->alamat = $pasien->alamat;
        $this->nomor_hp = $pasien->nomor_hp;
        $this->jenis_kelamin = $pasien->jenis_kelamin;
        // Don't load existing foto into file upload field

        $this->openModal();
    }

    public function delete($id)
    {
        $pasien = Pasien::find($id);
        if($pasien) {
            $user = $pasien->user;
            $pasien->delete();
            $user->delete();
            session()->flash('message', 'Pasien Berhasil Dihapus.');
        }
    }
    public function exportPdf()
    {
        $pasiens = Pasien::with('user')->get();
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.pasien', compact('pasiens'));
        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'data-pasien.pdf');
    }
}
