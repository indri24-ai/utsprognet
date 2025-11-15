<?php

// Memasukkan file konfigurasi database
include_once 'db-config.php';

class MasterData extends Database {

    // Method untuk mendapatkan daftar program studi
    public function getBarang(){
        $query = "SELECT * FROM tb_barang";
        $result = $this->conn->query($query);
        $barang = [];
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $barang[] = [
                    'id' => $row['berat_barang'],
                    'nama' => $row['nama_barang']
                ];
            }
        }
        return $barang;
    }

    // Method untuk mendapatkan daftar cabang
    public function getCabang(){
        $query = "SELECT * FROM tb_cabang";
        $result = $this->conn->query($query);
        $cabang = [];
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $cabang[] = [
                    'id' => $row['id_cabang'],
                    'nama' => $row['nama_cabang']
                ];
            }
        }
        return $cabang;
    }

    // Method untuk input data barang
    public function inputBarang($data) {
        $beratBarang  = $data['berat'];
        $namaBarang  = $data['nama'];

        $query = "INSERT INTO tb_barang (berat_barang, nama_barang) VALUES (?, ?)";
        $stmt = $this->conn->prepare($query);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("ss", $beratBarang, $namaBarang);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    // Method untuk mendapatkan data barang berdasarkan kode_barang
    public function getUpdateBarang($id) {
        $query = "SELECT * FROM tb_barang WHERE berat_barang = ?";
        $stmt = $this->conn->prepare($query);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("s", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        $barang = null;
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $barang = [
                'id'    => $row['berat_barang'],
                'nama'  => $row['nama_barang']
            ];
        }

        $stmt->close();
        return $barang;
    }

    // Method untuk mengedit hanya berat barang
public function updateBarang($data) {
    $namaBarang = $data['nama'];      // nama_barang (string)
    $beratBarang = $data['berat'];      // stok baru (integer)

    $query = "UPDATE tb_barang SET berat_barang = ? WHERE nama_barang = ?";
    $stmt = $this->conn->prepare($query);
    if (!$stmt) {
        return false;
    }

    // s = string, i = integer → urutan sesuai dengan query
    $stmt->bind_param("is", $beratBarang, $namaBarang);
    $result = $stmt->execute();
    $stmt->close();

    return $result;
}



    // Method untuk menghapus data barang
    public function deleteBarang($id){
        $query = "DELETE FROM tb_barang WHERE berat_barang = ?";
        $stmt = $this->conn->prepare($query);
        if(!$stmt){
            return false;
        }
        $stmt->bind_param("s", $id);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }




    

    // Method untuk input data cabang
    public function inputCabang($data){
        $namaCabang = $data['nama'];
        $query = "INSERT INTO tb_cabang (nama_cabang) VALUES (?)";
        $stmt = $this->conn->prepare($query);
        if(!$stmt){
            return false;
        }
        $stmt->bind_param("s", $namaCabang);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    // Method untuk mendapatkan data cabang berdasarkan id
    public function getUpdateCabang($id){
        $query = "SELECT * FROM tb_cabang WHERE id_cabang = ?";
        $stmt = $this->conn->prepare($query);
        if(!$stmt){
            return false;
        }
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $cabang = null;
        if($result->num_rows > 0){
            $row = $result->fetch_assoc();
            $cabang = [
                'id' => $row['id_cabang'],
                'nama' => $row['nama_cabang']
            ];
        }
        $stmt->close();
        return $cabang;
    }

    // Method untuk mengedit data cabang
    public function updateCabang($data){
        $idCabang = $data['id'];
        $namaCabang = $data['nama'];
        $query = "UPDATE tb_cabang SET nama_cabang = ? WHERE id_cabang = ?";
        $stmt = $this->conn->prepare($query);
        if(!$stmt){
            return false;
        }
        $stmt->bind_param("si", $namaCabang, $idCabang);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    // Method untuk menghapus data cabang
    public function deleteCabang($id){
        $query = "DELETE FROM tb_cabang WHERE id_cabang = ?";
        $stmt = $this->conn->prepare($query);
        if(!$stmt){
            return false;
        }
        $stmt->bind_param("i", $id);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }









    

}

?>
