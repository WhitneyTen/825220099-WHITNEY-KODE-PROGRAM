<?php

/**
 * ============================================================================
 * HELPER: Upload & Download File Dokumen
 * ============================================================================
 * Fungsi:
 * - validateFile($file)       : Validasi PDF/JPG/PNG (maks 2MB)
 * - moveFile($file,$subdir)   : Simpan file ke writable/uploads/dokumen/{subdir}/
 * - deleteFile($subdir,$fn)   : Hapus file lama jika ada
 * - downloadDocument($path)   : Download file dokumen dengan headers
 * - downloadCv($filename)     : Download CV kandidat dengan headers
 * - uploadCv($file)           : Upload CV kandidat ke uploads/cv/ (helper khusus)
 * - deleteCv($filename)      : Hapus file CV dari uploads/cv/ (helper khusus)
 * - downloadCsv($headers,$data,$filename) : Download file CSV dengan headers (untuk laporan)
 * ============================================================================
 */

if (!function_exists('validateFile')) {
    function validateFile($file): array
    {
        if (!$file || !$file->isValid()) {
            return ['valid' => false, 'message' => 'File tidak valid atau tidak ditemukan.'];
        }

        if ($file->getSize() > 2048000) { // 2MB
            return ['valid' => false, 'message' => 'Ukuran file maksimal 2MB.'];
        }

        $allowed = ['pdf','jpg','jpeg','png'];
        $ext = strtolower($file->getExtension());
        if (!in_array($ext, $allowed)) {
            return ['valid' => false, 'message' => 'File harus PDF, JPG, atau PNG.'];
        }

        return ['valid' => true];
    }
}

if (!function_exists('moveFile')) {
    function moveFile($file, string $subdir): string|false
    {
        $newName   = time() . '_' . $file->getRandomName();
        $uploadDir = WRITEPATH . 'uploads/dokumen/' . trim($subdir, '/') . '/';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        return $file->move($uploadDir, $newName) ? $newName : false;
    }
}

if (!function_exists('deleteFile')) {
    function deleteFile(string $subdir, ?string $filename): bool
    {
        if (!$filename) return true;

        $path = WRITEPATH . 'uploads/dokumen/' . trim($subdir, '/') . '/' . $filename;
        return file_exists($path) ? @unlink($path) : true;
    }
}

if (!function_exists('downloadDocument')) {
    /**
     * Download dokumen dengan headers yang benar
     * 
     * @param string $subdir Subfolder (ktp, kk, npwp, etc)
     * @param string $filename Nama file
     * @return \CodeIgniter\HTTP\ResponseInterface
     */
    function downloadDocument(string $subdir, string $filename)
    {
        $filepath = WRITEPATH . 'uploads/dokumen/' . trim($subdir, '/') . '/' . $filename;
        
        if (!file_exists($filepath)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('File tidak ditemukan.');
        }
        
        // Get MIME type berdasarkan extension
        $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $mimeTypes = [
            'pdf'  => 'application/pdf',
            'jpg'  => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png'  => 'image/png'
        ];
        $mimeType = $mimeTypes[$extension] ?? 'application/octet-stream';
        
        // Set headers untuk view di browser
        $response = \Config\Services::response();
        $response->setHeader('Content-Type', $mimeType);
        $response->setHeader('Content-Disposition', 'inline; filename="' . $filename . '"');
        $response->setBody(file_get_contents($filepath));
        
        return $response;
    }
}

if (!function_exists('downloadCv')) {
    /**
     * Download CV kandidat dengan headers yang benar
     * 
     * @param string $filename Nama file CV
     * @return \CodeIgniter\HTTP\ResponseInterface
     */
    function downloadCv(string $filename)
    {
        $filepath = WRITEPATH . 'uploads/cv/' . $filename;
        
        if (!file_exists($filepath)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('File tidak ditemukan.');
        }
        
        // Set headers untuk view PDF di browser
        $response = \Config\Services::response();
        $response->setHeader('Content-Type', 'application/pdf');
        $response->setHeader('Content-Disposition', 'inline; filename="' . $filename . '"');
        $response->setBody(file_get_contents($filepath));
        
        return $response;
    }
}

if (!function_exists('uploadCv')) {
    /**
     * Upload CV kandidat ke folder uploads/cv/
     * Helper khusus untuk CV (tidak double dengan helper dokumen karyawan)
     * 
     * @param object $file File object dari CodeIgniter
     * @return array ['success' => bool, 'filename' => string|false, 'message' => string]
     */
    function uploadCv($file): array
    {
        // Cek file valid
        if (!$file || !$file->isValid()) {
            return [
                'success' => false,
                'filename' => false,
                'message' => 'File CV tidak valid atau tidak ditemukan.'
            ];
        }
        
        // Validasi: CV harus PDF, maksimal 2MB
        if ($file->getSize() > 2048000) { // 2MB
            return [
                'success' => false,
                'filename' => false,
                'message' => 'Ukuran file CV maksimal 2MB.'
            ];
        }
        
        $ext = strtolower($file->getExtension());
        if ($ext !== 'pdf') {
            return [
                'success' => false,
                'filename' => false,
                'message' => 'File CV harus berformat PDF.'
            ];
        }
        
        // Generate nama file unik
        $newName = time() . '_' . $file->getRandomName();
        $uploadDir = WRITEPATH . 'uploads/cv/';
        
        // Buat folder jika belum ada
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        // Pindahkan file
        if ($file->move($uploadDir, $newName)) {
            return [
                'success' => true,
                'filename' => $newName,
                'message' => 'File CV berhasil diupload.'
            ];
        }
        
        return [
            'success' => false,
            'filename' => false,
            'message' => 'Gagal mengupload file CV.'
        ];
    }
}

if (!function_exists('deleteCv')) {
    /**
     * Hapus file CV dari folder uploads/cv/
     * Helper khusus untuk CV (tidak double dengan helper dokumen karyawan)
     * 
     * @param string|null $filename Nama file CV
     * @return bool True jika berhasil atau file tidak ada
     */
    function deleteCv(?string $filename): bool
    {
        if (!$filename) {
            return true;
        }
        
        $path = WRITEPATH . 'uploads/cv/' . $filename;
        return file_exists($path) ? @unlink($path) : true;
    }
}

if (!function_exists('downloadCsv')) {
    /**
     * Download CSV file dengan headers yang benar (MUDAH UNTUK PEMULA!)
     * 
     * Helper function untuk download file CSV dengan format yang benar.
     * Menggunakan CodeIgniter Response object untuk keamanan dan konsistensi.
     * 
     * @param array $headers Array header CSV (nama kolom)
     * @param array $data Array data untuk CSV (array of arrays)
     * @param string $filename Nama file CSV
     * @return \CodeIgniter\HTTP\ResponseInterface
     */
    function downloadCsv(array $headers, array $data, string $filename)
    {
        // Validasi: headers tidak boleh kosong
        if (empty($headers)) {
            throw new \InvalidArgumentException('Headers tidak boleh kosong');
        }

        // Sanitize filename (hapus karakter berbahaya)
        $filename = preg_replace('/[^a-zA-Z0-9_-]/', '_', $filename);
        if (empty($filename)) {
            $filename = 'laporan_' . date('Y-m-d');
        }

        // Pastikan extension .csv
        if (pathinfo($filename, PATHINFO_EXTENSION) !== 'csv') {
            $filename .= '.csv';
        }

        // Buat response menggunakan CodeIgniter Response object (AMAN!)
        $response = \Config\Services::response();

        // Set headers untuk download CSV
        $response->setHeader('Content-Type', 'text/csv; charset=utf-8');
        $response->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"');
        $response->setHeader('Pragma', 'no-cache');
        $response->setHeader('Expires', '0');

        // Buat temporary file untuk menulis CSV
        $output = fopen('php://temp', 'r+');

        // Tulis BOM untuk UTF-8 (agar Excel bisa baca karakter Indonesia dengan benar)
        fwrite($output, "\xEF\xBB\xBF");

        // Tulis header CSV (nama kolom)
        fputcsv($output, $headers);

        // Tulis data ke CSV
        foreach ($data as $row) {
            fputcsv($output, $row);
        }

        // Ambil content dari temporary file
        rewind($output);
        $csvContent = stream_get_contents($output);
        fclose($output);

        // Set body response dengan content CSV
        $response->setBody($csvContent);

        return $response;
    }
}
