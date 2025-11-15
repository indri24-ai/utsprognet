<?php 

// Memasukkan file konfigurasi database
include_once 'db-config.php';

class Pembeli extends Database {

    // Method untuk input data pembeli
    public function inputPembeli($data){
        // Mengambil data dari parameter $data
        $kode     = $data['kode'];
        $nama     = $data['nama'];
        $alamat   = $data['alamat'];
        $telp     = $data['telp'];
        $email    = $data['email'];
        $barang   = $data['barang'];
        $jumlah   = $data['jumlah'];
        $cabang   = $data['cabang'];

        // Query insert data
        $query = "INSERT INTO tb_pembeli (kode, nama_pembeli, alamat, telp, email, barang, jumlah, cabang) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);

          if(!$stmt){
            return false;
        }
        // Memasukkan parameter ke statement
        $stmt->bind_param("sssssiii", $kode, $nama, $alamat, $telp, $email, $barang, $jumlah, $cabang);
        $result = $stmt->execute();
        $stmt->close();
        // Mengembalikan hasil eksekusi query
        return $result;
    }
    







    
        // Method untuk mengambil semua data pembeli
     public function getAllPembeli(){
        // Menyiapkan query SQL untuk mengambil data pembeli beserta barang dan cabang
        $query = "SELECT id_pembeli, kode, nama_pembeli, alamat, telp, email, nama_barang, jumlah, nama_cabang 
                  FROM tb_pembeli
                  JOIN tb_barang ON barang = berat_barang
                  JOIN tb_cabang ON cabang = id_cabang";
        $result = $this->conn->query($query);
        // Menyiapkan array kosong untuk menyimpan data pembeli
        $pembeli = [];
        // Mengecek apakah ada data yang ditemukan
        if($result->num_rows > 0){
            // Mengambil setiap baris data dan memasukkannya ke dalam array
            while($row = $result->fetch_assoc()) {
                $pembeli[] = [
                    'id' => $row['id_pembeli'],
                    'kode' => $row['kode'],
                    'nama' => $row['nama_pembeli'],
                    'alamat' => $row['alamat'],
                    'telp' => $row['telp'],
                    'email' => $row['email'],
                    'barang' => $row['nama_barang'],
                    'jumlah' => $row['jumlah'],
                    'cabang' => $row['nama_cabang']
                ];
            }
        }
        // Mengembalikan array data pembeli
        return $pembeli;
    }

// Method untuk mengambil data pembeli berdasarkan ID
    public function getUpdatePembeli($id){
        // Menyiapkan query SQL untuk mengambil data pembeli berdasarkan ID menggunakan prepared statement
        $query = "SELECT * FROM tb_pembeli WHERE id_pembeli = ?";
        $stmt = $this->conn->prepare($query);
        if(!$stmt){
            return false;
        }
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = false;
        if($result->num_rows > 0){
            // Mengambil data pembeli 
            $row = $result->fetch_assoc();
            // Menyimpan data dalam array
            $data = [
                'id' => $row['id_pembeli'],
                    'kode' => $row['kode'],
                    'nama' => $row['nama_pembeli'],
                    'alamat' => $row['alamat'],
                    'telp' => $row['telp'],
                    'email' => $row['email'],
                    'barang' => $row['barang'],
                    'jumlah' => $row['jumlah'],
                    'cabang' => $row['cabang']
            ];
        }
        $stmt->close();
        // Mengembalikan data pembeli
        return $data;
    }


    // Method untuk mengedit data pembeli
    public function editPembeli($data){
        // Mengambil data dari parameter $data
        $id       = $data['id'];
        $kode      = $data['kode'];
        $nama     = $data['nama'];
        $alamat    = $data['alamat'];
        $telp   = $data['telp'];
        $email = $data['email'];
        $barang    = $data['barang'];
        $jumlah     = $data['jumlah'];
        $cabang   = $data['cabang'];
        // Menyiapkan query SQL untuk update data menggunakan prepared statement
        $query = "UPDATE tb_pembeli SET kode = ?, nama_pembeli = ?, alamat = ?, telp = ?, email = ?, barang = ?, jumlah = ?, cabang = ? WHERE id_pembeli = ?";
        $stmt = $this->conn->prepare($query);
        if(!$stmt){
            return false;
        }
        // Memasukkan parameter ke statement
        $stmt->bind_param("sssssiiii", $kode, $nama, $alamat, $telp, $email, $barang, $jumlah, $cabang, $id);
        $result = $stmt->execute();
        $stmt->close();
        // Mengembalikan hasil eksekusi query
        return $result;
    }

 // Method untuk menghapus data pembeli
    public function deletePembeli($id){
        // Menyiapkan query SQL untuk delete data menggunakan prepared statement
        $query = "DELETE FROM tb_pembeli WHERE id_pembeli = ?";
        $stmt = $this->conn->prepare($query);
        if(!$stmt){
            return false;
        }
        $stmt->bind_param("i", $id);
        $result = $stmt->execute();
        $stmt->close();
        // Mengembalikan hasil eksekusi query
        return $result;
    }






    // Method untuk mencari data pembeli berdasarkan kata kunci
    public function searchPembeli($kataKunci){
        // Menyiapkan LIKE query untuk pencarian
        $likeQuery = "%".$kataKunci."%";
        // Menyiapkan query SQL untuk pencarian data pembeli menggunakan prepared statement
        $query = "SELECT id_pembeli, kode, nama_pembeli, alamat, telp, email, nama_barang, jumlah, nama_cabang 
                  FROM tb_pembeli
                  JOIN tb_barang ON barang = berat_barang
                  JOIN tb_cabang ON cabang = id_cabang
                  WHERE kode LIKE ? OR nama_pembeli LIKE ?";
        $stmt = $this->conn->prepare($query);
        if(!$stmt){
            // Mengembalikan array kosong jika statement gagal disiapkan
            return [];
        }
        // Memasukkan parameter ke statement
        $stmt->bind_param("ss", $likeQuery, $likeQuery);
        $stmt->execute();
        $result = $stmt->get_result();
        // Menyiapkan array kosong untuk menyimpan data pembeli
        $pembeli = [];
        if($result->num_rows > 0){
            // Mengambil setiap baris data dan memasukkannya ke dalam array
            while($row = $result->fetch_assoc()) {
                // Menyimpan data pembeli dalam array
                $pembeli[] = [
                    'id' => $row['id_pembeli'],
                    'kode' => $row['kode'],
                    'nama' => $row['nama_pembeli'],
                    'alamat' => $row['alamat'],
                    'telp' => $row['telp'],
                    'email' => $row['email'],
                    'barang' => $row['nama_barang'],
                    'jumlah' => $row['jumlah'],
                    'cabang' => $row['nama_cabang']
                ];
            }
        }
        $stmt->close();
        // Mengembalikan array data pembeli yang ditemukan
        return $pembeli;
    }










    
    
}

?>

