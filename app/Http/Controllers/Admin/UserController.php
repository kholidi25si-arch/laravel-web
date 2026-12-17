<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    private function messages(): array
    {
        return [
            'required'   => ':attribute wajib diisi.',
            'string'     => ':attribute harus berupa teks.',
            'email'      => ':attribute harus berupa alamat email yang valid.',
            'unique'     => ':attribute sudah terdaftar.',
            'confirmed'  => 'Konfirmasi :attribute tidak cocok.',
            'max'        => ':attribute maksimal :max karakter.',
            'min'        => ':attribute minimal :min karakter.',
            'in'         => ':attribute yang dipilih tidak valid.',
            'image'      => ':attribute harus berupa gambar.',
            'mimes'      => ':attribute harus berformat :values.',
            'uploaded'   => ':attribute gagal diupload (file terlalu besar).',
            'alpha_dash' => ':attribute hanya boleh huruf, angka, strip, dan underscore.',
        ];
    }

    private function attributes(): array
    {
        return [
            'name'     => 'Nama',
            'username' => 'Username',
            'email'    => 'Email',
            'password' => 'Password',
            'role'     => 'Role',
            'profile_picture' => 'Foto Profil',
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['dataUser'] = User::all();
        return view('Admin.user.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Admin.user.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'username' => 'required|alpha_dash|max:50|unique:users,username',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'role'     => ['required', Rule::in(User::ROLES)],
        ], $this->messages(), $this->attributes());

        $data['name'] = $request->name;
        $data['username'] = $request->username;
        $data['email'] = $request->email;
        $data['password'] = Hash::make($request->password);
        $data['role'] = $request->role;

        $user = User::create($data);

        // Kirim email selamat datang berisi link reset password
        if (! $user->kirimEmailSelamatDatang()) {
            return redirect()->route('user.index')
                ->with('success', 'Penambahan Data Berhasil!')
                ->with('error', 'Email gagal dikirim. Periksa konfigurasi MAIL di file .env.');
        }

        return redirect()->route('user.index')->with('success', 'Penambahan Data Berhasil!');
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
        $data['dataUser'] = User::findOrFail($id);
        return view('Admin.user.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        // password opsional saat edit: hanya divalidasi & diubah jika diisi
        $request->validate([
            'name'     => 'required|string|max:100',
            'username' => 'required|alpha_dash|max:50|unique:users,username,' . $user->id,
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:8|confirmed',
            'role'     => ['required', Rule::in(User::ROLES)],
            'profile_picture' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], $this->messages(), $this->attributes());

        $data['name'] = $request->name;
        $data['username'] = $request->username;
        $data['email'] = $request->email;
        $data['role'] = $request->role;

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        // Upload single file: simpan foto baru, lalu hapus foto lama
        $fotoLama = $user->profile_picture;

        if ($request->hasFile('profile_picture')) {
            $data['profile_picture'] = $request->file('profile_picture')->store('profile_pictures', 'public');
        }

        $user->update($data);

        if ($fotoLama && isset($data['profile_picture'])) {
            Storage::disk('public')->delete($fotoLama);
        }

        return redirect()->route('user.index')->with('success', 'Perubahan Data Berhasil!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        if ($user->profile_picture) {
            Storage::disk('public')->delete($user->profile_picture);
        }

        return redirect()->route('user.index')->with('success', 'Data Berhasil Dihapus!');
    }
}
