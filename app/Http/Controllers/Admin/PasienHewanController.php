<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PasienHewan;
use App\Notifications\PasienRawatInap;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\Rule;

class PasienHewanController extends Controller
{
    private function rules(): array
    {
        return [
            'nama_hewan' => 'required|max:100',
            'jenis_hewan' => ['required', Rule::in(['Kucing', 'Anjing', 'Kelinci', 'Burung', 'Hamster', 'Lainnya'])],
            'ras' => 'nullable|max:100',
            'jenis_kelamin' => ['required', Rule::in(['Jantan', 'Betina'])],
            'tanggal_lahir' => 'required|date',
            'nama_pemilik' => 'required|max:100',
            'no_hp_pemilik' => 'required|numeric',
            'email_pemilik' => 'nullable|required_if:status,Rawat Inap|email|max:100',
            'status' => 'required|in:Rawat Jalan,Rawat Inap',
        ];
    }

    private function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'required_if' => ':attribute wajib diisi jika status Rawat Inap.',
            'email'    => ':attribute harus berupa alamat email yang valid.',
            'numeric'  => ':attribute harus berupa angka.',
            'integer'  => ':attribute harus berupa bilangan bulat.',
            'date'     => ':attribute harus berupa tanggal yang valid.',
            'in'       => ':attribute tidak valid.',
            'max'      => ':attribute maksimal :max karakter.',
            'min'      => ':attribute minimal :min.',
        ];
    }

    private function attributes(): array
    {
        return [
            'nama_hewan' => 'Nama Hewan',
            'jenis_hewan' => 'Jenis Hewan',
            'ras' => 'Ras',
            'jenis_kelamin' => 'Jenis Kelamin',
            'tanggal_lahir' => 'Tanggal Lahir',
            'nama_pemilik' => 'Nama Pemilik',
            'no_hp_pemilik' => 'No. HP Pemilik',
            'email_pemilik' => 'Email Pemilik',
            'status' => 'Status',
        ];
    }

    /**
     * Kirim email ke pemilik hewan yang masuk Rawat Inap.
     */
    private function kirimEmailRawatInap(PasienHewan $pasien): bool
    {
        try {
            Notification::route('mail', $pasien->email_pemilik)
                ->notify(new PasienRawatInap($pasien));

            return true;
        } catch (\Throwable $e) {
            report($e);

            return false;
        }
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $status = $request->query('status');

        $data['dataPasien'] = PasienHewan::query()
            // Search: nama hewan, ras, atau nama pemilik
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_hewan', 'like', "%{$search}%")
                      ->orWhere('ras', 'like', "%{$search}%")
                      ->orWhere('nama_pemilik', 'like', "%{$search}%");
                });
            })
            // Filter: status Rawat Jalan / Rawat Inap
            ->when(in_array($status, ['Rawat Jalan', 'Rawat Inap'], true), function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->orderBy('pasien_id')
            // Pagination: 5 data per halaman, search/filter ikut terbawa di link halaman
            ->paginate(5)
            ->withQueryString();

        $data['search'] = $search;
        $data['status'] = $status;

        return view('Admin.pasien-hewan.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Admin.pasien-hewan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate($this->rules(), $this->messages(), $this->attributes());

        //dd($request->all());

        $data['nama_hewan'] = $request->nama_hewan;
        $data['jenis_hewan'] = $request->jenis_hewan;
        $data['ras'] = $request->ras;
        $data['jenis_kelamin'] = $request->jenis_kelamin;
        $data['tanggal_lahir'] = $request->tanggal_lahir;
        $data['nama_pemilik'] = $request->nama_pemilik;
        $data['no_hp_pemilik'] = $request->no_hp_pemilik;
        $data['status'] = $request->status;
        $data['email_pemilik'] = $request->email_pemilik;

        $pasien = PasienHewan::create($data);

        $redirect = redirect()->route('pasien-hewan.index')->with('success', 'Penambahan Data Berhasil!');

        // Kondisi custom: pasien baru langsung Rawat Inap
        if ($pasien->status === 'Rawat Inap' && ! $this->kirimEmailRawatInap($pasien)) {
            $redirect->with('error', 'Email ke pemilik gagal dikirim. Periksa konfigurasi MAIL di file .env.');
        }

        return $redirect;
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data['dataPasien'] = PasienHewan::findOrFail($id);
        return view('Admin.pasien-hewan.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate($this->rules(), $this->messages(), $this->attributes());

        $dataPasien = PasienHewan::findOrFail($id);

        $data['nama_hewan'] = $request->nama_hewan;
        $data['jenis_hewan'] = $request->jenis_hewan;
        $data['ras'] = $request->ras;
        $data['jenis_kelamin'] = $request->jenis_kelamin;
        $data['tanggal_lahir'] = $request->tanggal_lahir;
        $data['nama_pemilik'] = $request->nama_pemilik;
        $data['no_hp_pemilik'] = $request->no_hp_pemilik;
        $data['status'] = $request->status;
        $data['email_pemilik'] = $request->email_pemilik;

        $dataPasien->update($data);

        $redirect = redirect()->route('pasien-hewan.index')->with('success', 'Perubahan Data Berhasil!');

        // Kondisi custom: status berubah menjadi Rawat Inap (atau email pemilik diganti saat Rawat Inap)
        if ($dataPasien->status === 'Rawat Inap'
            && $dataPasien->wasChanged(['status', 'email_pemilik'])
            && ! $this->kirimEmailRawatInap($dataPasien)) {
            $redirect->with('error', 'Email ke pemilik gagal dikirim. Periksa konfigurasi MAIL di file .env.');
        }

        return $redirect;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $dataPasien = PasienHewan::findOrFail($id);
        $dataPasien->delete();

        return redirect()->route('pasien-hewan.index')->with('success', 'Data Berhasil Dihapus!');
    }
}
