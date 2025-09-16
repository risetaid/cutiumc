<?php
class DatabaseHelper {
    private static $connection = null;
    private static $debug = true;  // Tambahkan flag debug
    
    public static function getConnection() {
        if (self::$connection === null) {
            try {
                $config = require(__DIR__ . 'database.php');
                
                if(self::$debug) {
                    echo "<div style='background: #f0f0f0; padding: 10px; margin: 10px;'>";
                    echo "Mencoba koneksi ke database...<br>";
                }
                
                self::$connection = new mysqli(
                    'localhost',
                    $config['username'],
                    $config['password'],
                    $config['database']
                );
                
                if (self::$connection->connect_error) {
                    if(self::$debug) {
                        echo "Koneksi gagal: " . self::$connection->connect_error . "<br>";
                        echo "</div>";
                    }
                    throw new Exception("Database connection failed: " . self::$connection->connect_error);
                }
                
                if(self::$debug) {
                    echo "Koneksi berhasil!<br>";
                    echo "</div>";
                }
                
                self::$connection->set_charset("utf8");
            } catch (Exception $e) {
                if(self::$debug) {
                    echo "Error saat mengakses file konfigurasi database: " . $e->getMessage();
                }
                // Return null dan biarkan pemanggil menangani error
                return null;
            }
        }
        
        return self::$connection;
    }
    
    /**
     * Mendapatkan informasi lengkap karyawan (nama dan status) berdasarkan NIP
     * @param array $nips Array NIP karyawan
     * @return array Mapping NIP ke nama dan status karyawan
     */
    public static function getEmployeeInfo($nips) {
        if (empty($nips)) {
            return [];
        }
        
        try {
            if(self::$debug) {
                echo "<div style='background: #f0f0f0; padding: 10px; margin: 10px;'>";
                echo "NIPs yang dicari:<br>";
                echo "<pre>" . print_r($nips, true) . "</pre>";
            }
            
            $conn = self::getConnection();
            
            // Jika koneksi gagal, kembalikan array kosong
            if (!$conn) {
                if(self::$debug) {
                    echo "Koneksi database tidak tersedia, mengembalikan array kosong.<br>";
                    echo "</div>";
                }
                return [];
            }
            
            // Prepare the IN clause with escaped values
            $escapedNips = array_map(function($nip) use ($conn) {
                return "'" . $conn->real_escape_string($nip) . "'";
            }, $nips);
            
            $query = "SELECT nip, namalengkap, status FROM employee WHERE nip IN (" . implode(',', $escapedNips) . ")";
            
            if(self::$debug) {
                echo "Query yang dijalankan:<br>";
                echo "<pre>" . $query . "</pre>";
            }
            
            $result = $conn->query($query);
            if (!$result) {
                if(self::$debug) {
                    echo "Query error: " . $conn->error . "<br>";
                    echo "</div>";
                }
                return [];
            }
            
            $mapping = [];
            while ($row = $result->fetch_assoc()) {
                $mapping[$row['nip']] = [
                    'namalengkap' => $row['namalengkap'],
                    'status' => $row['status']
                ];
            }
            
            if(self::$debug) {
                echo "Hasil mapping:<br>";
                echo "<pre>" . print_r($mapping, true) . "</pre>";
                echo "</div>";
            }
            
            return $mapping;
        } catch (Exception $e) {
            if(self::$debug) {
                echo "Error: " . $e->getMessage() . "<br>";
                echo "</div>";
            }
            // Jika terjadi error, kembalikan array kosong
            return [];
        }
    }
    
    /**
     * Mendapatkan mapping NIP ke nama karyawan
     * @param array $nips Array NIP karyawan
     * @return array Mapping NIP ke nama karyawan
     */
    public static function getNipNameMapping($nips) {
        if (empty($nips)) {
            return [];
        }
        
        try {
            $employeeInfo = self::getEmployeeInfo($nips);
            
            // Ekstrak hanya nama dari informasi karyawan
            $nameMapping = [];
            foreach ($employeeInfo as $nip => $info) {
                $nameMapping[$nip] = $info['namalengkap'];
            }
            
            return $nameMapping;
        } catch (Exception $e) {
            if(self::$debug) {
                echo "Error: " . $e->getMessage() . "<br>";
            }
            // Jika terjadi error, kembalikan array kosong
            return [];
        }
    }
}