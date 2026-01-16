<?php

require_once 'models/Admin.php';

class AdminController
{
    private $adminModel;

    public function __construct($pdo)
    {
        $this->adminModel = new Admin($pdo);
    }

    // Handle creating a new admin
    public function createAdmin($data)
    {
        try {
            $this->adminModel->create(
                $data['first_name'],
                $data['last_name'],
                $data['nama_lengkap'],
                $data['nomor_handphone'],
                $data['email'],
                $data['password'],
                $data['status'],
                $data['bio'],
                $data['profile_pict']
            );
            echo "Admin berhasil dibuat!";
        } catch (Exception $e) {
            echo "Error: " . $e->getMessage();
        }
    }

    // Handle fetching all admins
    public function listAdmins()
    {
        try {
            return $this->adminModel->getAll();
        } catch (Exception $e) {
            echo "Error: " . $e->getMessage();
        }
    }

    // Handle fetching a single admin by ID
    public function viewAdmin($id)
    {
        try {
            return $this->adminModel->getById($id);
        } catch (Exception $e) {
            echo "Error: " . $e->getMessage();
        }
    }

    // Handle updating admin details
    public function updateAdmin($id, $data)
    {
        try {
            $this->adminModel->update(
                $id,
                $data['first_name'],
                $data['last_name'],
                $data['nama_lengkap'],
                $data['nomor_handphone'],
                $data['email'],
                $data['status'],
                $data['bio'],
                $data['profile_pict']
            );
            echo "Admin berhasil diperbarui!";
        } catch (Exception $e) {
            echo "Error: " . $e->getMessage();
        }
    }

    // Handle deleting an admin
    public function deleteAdmin($id)
    {
        try {
            $this->adminModel->delete($id);
            echo "Admin berhasil dihapus!";
        } catch (Exception $e) {
            echo "Error: " . $e->getMessage();
        }
    }
}
