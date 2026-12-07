<?php

namespace App\Livewire;

use App\Models\Jemaat;
use App\Models\Role;
use App\Models\Sektor;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithPagination;

class JemaatList extends Component
{
    use WithPagination;

    public string $search       = '';
    public string $sektorFilter = '';
    public string $statusFilter = '';

    public $sektorList = [];

    protected $queryString = [
        'search'       => ['except' => '', 'as' => 'q'],
        'sektorFilter' => ['except' => '', 'as' => 'sektor'],
        'statusFilter' => ['except' => '', 'as' => 'status'],
    ];

    public function mount(): void
    {
        $this->search       = request()->query('q', '');
        $this->sektorFilter = request()->query('sektor', '');
        $this->statusFilter = request()->query('status', '');
        $this->sektorList   = Cache::remember('sektor_all', 86400, function () {
            return Sektor::orderBy('nama_wilayah')->get();
        });
    }

    public function updatingSearch(): void       { $this->resetPage(); }
    public function updatingSektorFilter(): void { $this->resetPage(); }
    public function updatingStatusFilter(): void { $this->resetPage(); }

    public function generateAkun(int $jemaatId): void
    {
        $jemaat = Jemaat::findOrFail($jemaatId);
        if ($jemaat->id_user) {
            session()->flash('warning', "Jemaat {$jemaat->nama} sudah memiliki akun login.");
            return;
        }

        $roleJemaat = Role::where('nama_role', 'Jemaat')->firstOrCreate(['nama_role' => 'Jemaat']);

        // Buat username dari nama jemaat (huruf kecil tanpa spasi/simbol)
        $namaPart = explode(' ', trim($jemaat->nama))[0];
        $baseUsername = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $namaPart));
        if (strlen($baseUsername) < 3) {
            $baseUsername = 'jemaat';
        }

        $username = $baseUsername;
        $counter = 1;
        while (User::where('username', $username)->exists()) {
            $username = $baseUsername . $counter;
            $counter++;
        }

        $email = $jemaat->email;
        if (empty($email) || User::where('email', $email)->exists()) {
            $email = $username . '@jemaat.gkibetlehem.com';
        }

        $defaultPassword = 'jemaat' . date('Y');

        $user = User::create([
            'id_role'           => $roleJemaat->id,
            'nama'              => substr($jemaat->nama, 0, 50),
            'username'          => substr($username, 0, 50),
            'email'             => substr($email, 0, 50),
            'email_verified_at' => now(),
            'password'          => Hash::make($defaultPassword),
            'jenis_kelamin'     => $jemaat->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan',
            'no_hp'             => substr($jemaat->no_tlp ?? '', 0, 50) ?: null,
            'alamat'            => substr($jemaat->alamat ?? '', 0, 50) ?: null,
        ]);

        $jemaat->update([
            'id_user'     => $user->id,
            'status_akun' => 'Aktif',
        ]);

        session()->flash('success', "Akun login berhasil dibuat untuk {$jemaat->nama}! Username: '{$username}', Password default: '{$defaultPassword}'");
    }

    public function render()
    {
        $query = Jemaat::with(['sektor', 'user', 'pengajuanSakramen'])->orderBy('nama');

        if ($this->sektorFilter) {
            $query->where('id_sektor', $this->sektorFilter);
        }

        if ($this->statusFilter) {
            $query->where('status_keanggotaan', $this->statusFilter);
        }

        if ($this->search) {
            $term = $this->search;
            $query->where(function ($q) use ($term) {
                $q->where('nama',  'like', "%{$term}%")
                  ->orWhere('nik', 'like', "%{$term}%")
                  ->orWhere('no_tlp', 'like', "%{$term}%")
                  ->orWhereHas('sektor', fn ($s) =>
                      $s->where('nama_wilayah', 'like', "%{$term}%")
                  );
            });
        }

        $jemaat = $query->paginate(10);
        $sektorList = Cache::remember('sektor_all', 86400, function () {
            return Sektor::orderBy('nama_wilayah')->get();
        });

        return view('livewire.jemaat-list', compact('jemaat', 'sektorList'));
    }
}
