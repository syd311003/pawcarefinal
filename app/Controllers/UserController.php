<?php

namespace App\Controllers;

use App\Models\UserModel;

class UserController extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $currentUser = $this->getCurrentUser();
        if (!$currentUser) {
            return redirect()->to('/auth/logout');
        }

        return view('user/index', [
            'title' => session()->get('role') === 'superadmin' ? 'Manajemen Pengguna' : 'Profil Admin',
            'user'  => $currentUser,
            'users' => $this->isSuperAdmin() ? $this->userModel->orderBy('id', 'ASC')->findAll() : [],
        ]);
    }

    public function new()
    {
        if (!$this->isSuperAdmin()) {
            return $this->forbidden('Hanya superadmin yang dapat menambahkan admin.');
        }

        return view('user/create', ['title' => 'Tambah Admin']);
    }

    public function create()
    {
        if (!$this->isSuperAdmin()) {
            return $this->forbidden('Hanya superadmin yang dapat menambahkan admin.');
        }

        $email = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
            return redirect()->back()->withInput()->with('error', 'Email wajib valid dan password minimal 6 karakter.');
        }

        if ($this->userModel->where('email', $email)->first()) {
            return redirect()->back()->withInput()->with('error', 'Email sudah digunakan oleh akun lain.');
        }

        // Admin baru selalu dibuat sebagai admin biasa. Data profil dan cabang
        // sengaja dikosongkan agar dapat dilengkapi setelah akun dibuat.
        $this->userModel->insert([
            'name'      => '',
            'email'     => $email,
            'password'  => password_hash($password, PASSWORD_DEFAULT),
            'role'      => 'admin',
            'branch_id' => null,
        ]);

        return redirect()->to('/user')->with('success', 'Admin baru berhasil ditambahkan dengan data profil kosong.');
    }

    public function edit($id = null)
    {
        $id = (int) ($id ?? session()->get('id'));
        $currentId = (int) session()->get('id');

        if (!$this->isSuperAdmin() && $id !== $currentId) {
            return $this->forbidden('Admin biasa hanya dapat mengubah profil sendiri.');
        }

        $user = $this->userModel->find($id);
        if (!$user) {
            return redirect()->to('/user')->with('error', 'Data pengguna tidak ditemukan.');
        }

        return view('user/edit', [
            'title' => $id === $currentId ? 'Edit Profil' : 'Edit Admin',
            'user'  => $user,
        ]);
    }

    public function update($id = null)
    {
        $id = (int) ($id ?? session()->get('id'));
        $currentId = (int) session()->get('id');
        $isSuperAdmin = $this->isSuperAdmin();

        if (!$isSuperAdmin && $id !== $currentId) {
            return $this->forbidden('Admin biasa hanya dapat mengubah profil sendiri.');
        }

        $target = $this->userModel->find($id);
        if (!$target) {
            return redirect()->to('/user')->with('error', 'Data pengguna tidak ditemukan.');
        }

        $name = trim((string) $this->request->getPost('name'));
        $email = trim((string) $this->request->getPost('email'));

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->back()->withInput()->with('error', 'Email wajib diisi dengan benar.');
        }

        $duplicate = $this->userModel->where('email', $email)->where('id !=', $id)->first();
        if ($duplicate) {
            return redirect()->back()->withInput()->with('error', 'Email sudah digunakan oleh akun lain.');
        }

        // Role tidak pernah diambil dari form. Superadmin tetap satu,
        // sedangkan akun lainnya selalu tetap sebagai admin biasa.
        $data = [
            'name'  => $name,
            'email' => $email,
            'role'  => $target['role'] === 'superadmin' ? 'superadmin' : 'admin',
        ];

        $password = (string) $this->request->getPost('password');
        if ($password !== '') {
            if (strlen($password) < 6) {
                return redirect()->back()->withInput()->with('error', 'Password minimal 6 karakter.');
            }
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $this->userModel->update($id, $data);

        if ($id === $currentId) {
            session()->set([
                'name'  => $data['name'],
                'email' => $data['email'],
                'role'  => $data['role'],
            ]);
        }

        return redirect()->to('/user')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function delete($id = null)
    {
        if (!$this->isSuperAdmin()) {
            return $this->forbidden('Admin biasa tidak dapat menghapus pengguna.');
        }

        $id = (int) $id;
        if ($id === (int) session()->get('id')) {
            return redirect()->to('/user')->with('error', 'Superadmin tidak dapat menghapus akun yang sedang digunakan.');
        }

        $target = $this->userModel->find($id);
        if (!$target) {
            return redirect()->to('/user')->with('error', 'Data pengguna tidak ditemukan.');
        }

        if ($target['role'] === 'superadmin') {
            return redirect()->to('/user')->with('error', 'Akun superadmin tidak dapat dihapus.');
        }

        $this->userModel->delete($id);
        return redirect()->to('/user')->with('success', 'Admin berhasil dihapus.');
    }

    private function isSuperAdmin(): bool
    {
        return session()->get('role') === 'superadmin';
    }

    private function getCurrentUser(): ?array
    {
        $user = $this->userModel->find((int) session()->get('id'));
        if (!$user) {
            session()->setFlashdata('error', 'Data akun tidak ditemukan. Silakan login ulang.');
        }
        return $user;
    }

    private function forbidden(string $message)
    {
        return redirect()->to('/user')->with('error', $message);
    }
}
