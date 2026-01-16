<?php

class Admin
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    // Create a new admin
    public function create($first_name, $last_name, $nama_lengkap, $nomor_handphone, $email, $password, $status, $bio, $profile_pict)
    {
        try {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $this->pdo->prepare("
                INSERT INTO admin (first_name, last_name, nama_lengkap, nomor_handphone, email, password, status, bio, profile_pict) 
                VALUES (:first_name, :last_name, :nama_lengkap, :nomor_handphone, :email, :password, :status, :bio, :profile_pict)
            ");
            $stmt->bindParam(':first_name', $first_name);
            $stmt->bindParam(':last_name', $last_name);
            $stmt->bindParam(':nama_lengkap', $nama_lengkap);
            $stmt->bindParam(':nomor_handphone', $nomor_handphone);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password', $hashedPassword);
            $stmt->bindParam(':status', $status);
            $stmt->bindParam(':bio', $bio);
            $stmt->bindParam(':profile_pict', $profile_pict);

            return $stmt->execute();
        } catch (PDOException $e) {
            throw new Exception("Error creating admin: " . $e->getMessage());
        }
    }

    // Read all admins
    public function getAll()
    {
        try {
            $stmt = $this->pdo->query("SELECT * FROM admin");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            throw new Exception("Error fetching admins: " . $e->getMessage());
        }
    }

    // Read a single admin by ID
    public function getById($id)
    {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM admin WHERE id = :id");
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            throw new Exception("Error fetching admin: " . $e->getMessage());
        }
    }

    // Update admin details
    public function update($id, $first_name, $last_name, $nama_lengkap, $nomor_handphone, $email, $status, $bio, $profile_pict)
    {
        try {
            $stmt = $this->pdo->prepare("
                UPDATE admin 
                SET first_name = :first_name, 
                    last_name = :last_name, 
                    nama_lengkap = :nama_lengkap, 
                    nomor_handphone = :nomor_handphone, 
                    email = :email, 
                    status = :status, 
                    bio = :bio, 
                    profile_pict = :profile_pict 
                WHERE id = :id
            ");
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':first_name', $first_name);
            $stmt->bindParam(':last_name', $last_name);
            $stmt->bindParam(':nama_lengkap', $nama_lengkap);
            $stmt->bindParam(':nomor_handphone', $nomor_handphone);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':status', $status);
            $stmt->bindParam(':bio', $bio);
            $stmt->bindParam(':profile_pict', $profile_pict);

            return $stmt->execute();
        } catch (PDOException $e) {
            throw new Exception("Error updating admin: " . $e->getMessage());
        }
    }

    // Delete an admin
    public function delete($id)
    {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM admin WHERE id = :id");
            $stmt->bindParam(':id', $id);
            return $stmt->execute();
        } catch (PDOException $e) {
            throw new Exception("Error deleting admin: " . $e->getMessage());
        }
    }
}
