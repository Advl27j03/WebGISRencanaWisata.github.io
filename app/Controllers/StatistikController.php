<?php
namespace App\Controllers;

use Exception;

class StatistikController extends BaseController
{
    public function index()
    {
        $this->data['page_title'] = 'Statistik Kriminalitas Bandung';
        $this->data['breadcrumb'] = 'Statistik Kriminalitas';
        
        return view('statistik/index', $this->data);
    }
    
    // Halaman khusus untuk grafik
    public function chart()
    {
        $this->data['page_title'] = 'Grafik Statistik Kriminalitas Bandung';
        $this->data['breadcrumb'] = 'Grafik Statistik';
        
        return view('statistik/chart', $this->data);
    }
    
    // Halaman khusus untuk tabel
    public function tabel()
    {
        $this->data['page_title'] = 'Tabel Statistik Kriminalitas Bandung';
        $this->data['breadcrumb'] = 'Tabel Statistik';
        
        return view('statistik/tabel', $this->data);
    }
    
    // API untuk mendapatkan data statistik
    public function getData()
    {
        // Set header JSON
        $this->response->setContentType('application/json');
        $this->response->setHeader('Access-Control-Allow-Origin', '*');
        $this->response->setHeader('Access-Control-Allow-Methods', 'GET, POST, OPTIONS');
        $this->response->setHeader('Access-Control-Allow-Headers', 'Content-Type');
        
        // Simulasi data dari database - Data Bandung
        $data = [
            'success' => true,
            'message' => 'Data berhasil diambil',
            'data' => [
                [
                    'id' => 1,
                    'jenis' => 'Pencurian',
                    'lokasi' => 'Bandung Utara',
                    'tanggal' => '2024-01-15',
                    'status' => 'Selesai',
                    'tingkat' => 'Sedang'
                ],
                [
                    'id' => 2,
                    'jenis' => 'Perampokan',
                    'lokasi' => 'Cimahi',
                    'tanggal' => '2024-01-16',
                    'status' => 'Proses',
                    'tingkat' => 'Tinggi'
                ],
                [
                    'id' => 3,
                    'jenis' => 'Penipuan',
                    'lokasi' => 'Bandung Selatan',
                    'tanggal' => '2024-01-17',
                    'status' => 'Selesai',
                    'tingkat' => 'Rendah'
                ],
                [
                    'id' => 4,
                    'jenis' => 'Narkoba',
                    'lokasi' => 'Bandung Timur',
                    'tanggal' => '2024-01-18',
                    'status' => 'Proses',
                    'tingkat' => 'Tinggi'
                ],
                [
                    'id' => 5,
                    'jenis' => 'Pencurian',
                    'lokasi' => 'Bandung Barat',
                    'tanggal' => '2024-01-19',
                    'status' => 'Selesai',
                    'tingkat' => 'Sedang'
                ],
                [
                    'id' => 6,
                    'jenis' => 'Penganiayaan',
                    'lokasi' => 'Coblong',
                    'tanggal' => '2024-01-20',
                    'status' => 'Proses',
                    'tingkat' => 'Sedang'
                ],
                [
                    'id' => 7,
                    'jenis' => 'Penipuan',
                    'lokasi' => 'Sukasari',
                    'tanggal' => '2024-01-21',
                    'status' => 'Selesai',
                    'tingkat' => 'Rendah'
                ]
            ]
        ];
        
        return $this->response->setJSON($data);
    }
    
    // API untuk data chart
    public function getChartData()
    {
        // Set header JSON
        $this->response->setContentType('application/json');
        $this->response->setHeader('Access-Control-Allow-Origin', '*');
        
        $chartType = $this->request->getGet('type');
        
        // Validasi input
        if (empty($chartType)) {
            return $this->response->setJSON([
                'error' => 'Parameter type tidak ditemukan'
            ])->setStatusCode(400);
        }
        
        try {
            switch($chartType) {
                case 'line':
                    $data = [
                        'labels' => ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'],
                        'datasets' => [
                            [
                                'label' => 'Aniaya',
                                'data' => [26, 17, 19, 28, 16, 22, 15, 12, 20, 19, 19, 22],
                                'borderColor' => 'rgba(252, 7, 7, 1)',
                                'backgroundColor' => 'rgba(223, 78, 78, 0.1)',
                                'tension' => 0.4,
                                'fill' => true
                            ],
                            [
                                'label' => 'Aniaya Berat',
                                'data' => [1, 8, 4, 5, 5, 2, 2, 1, 0, 2, 4, 5],
                                'borderColor' => 'rgba(252, 162, 7, 1)',
                                'backgroundColor' => 'rgba(223, 155, 78, 0.1)',
                                'tension' => 0.4,
                                'fill' => true
                            ],
                            [
                                'label' => 'Curas',
                                'data' => [4, 4, 4, 5, 0, 5, 6, 1, 1, 3, 1, 3],
                                'borderColor' => 'rgba(248, 252, 7, 1)',
                                'backgroundColor' => 'rgba(218, 223, 78, 0.1)',
                                'tension' => 0.4,
                                'fill' => true
                            ],
                            [
                                'label' => 'Curat',
                                'data' => [15, 19, 13, 14, 10, 16, 14, 11, 11, 12, 9, 7],
                                'borderColor' => 'rgba(166, 255, 0, 1)',
                                'backgroundColor' => 'rgba(182, 231, 59, 0.1)',
                                'tension' => 0.4,
                                'fill' => true
                            ],
                            [
                                'label' => 'Cunramor R4',
                                'data' => [2, 2, 1, 0, 0, 0, 2, 0, 1, 2, 3, 0],
                                'borderColor' => 'rgba(68, 255, 0, 1)',
                                'backgroundColor' => 'rgba(71, 200, 28, 0.1)',
                                'tension' => 0.4,
                                'fill' => true
                            ],
                            [
                                'label' => 'Cunramor R2',
                                'data' => [14, 17, 13, 10, 18, 12, 9, 18, 10, 15, 9, 8],
                                'borderColor' => 'rgba(0, 255, 106, 1)',
                                'backgroundColor' => 'rgba(28, 200, 102, 0.1)',
                                'tension' => 0.4,
                                'fill' => true
                            ],
                            [
                                'label' => 'Pemerkosaan',
                                'data' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                                'borderColor' => 'rgba(0, 255, 191, 1)',
                                'backgroundColor' => 'rgba(28, 200, 200, 0.1)',
                                'tension' => 0.4,
                                'fill' => true
                            ],
                            [
                                'label' => 'Judi',
                                'data' => [0, 0, 0, 1, 0, 0, 0, 0, 0, 0, 0, 1],
                                'borderColor' => 'rgba(0, 238, 255, 1)',
                                'backgroundColor' => 'rgba(28, 174, 200, 0.1)',
                                'tension' => 0.4,
                                'fill' => true
                            ],
                            [
                                'label' => 'Pengrusakan',
                                'data' => [1, 2, 0, 2, 1, 0, 1, 0, 0, 1, 2, 0],
                                'borderColor' => 'rgba(0, 166, 255, 1)',
                                'backgroundColor' => 'rgba(28, 143, 200, 0.1)',
                                'tension' => 0.4,
                                'fill' => true
                            ],
                            [
                                'label' => 'Penipuan',
                                'data' => [8, 15, 5, 12, 7, 4, 9, 4, 7, 4, 9, 7],
                                'borderColor' => 'rgba(0, 60, 255, 1)',
                                'backgroundColor' => 'rgba(28, 68, 200, 0.1)',
                                'tension' => 0.4,
                                'fill' => true
                            ],
                            [
                                'label' => 'Penggelapan',
                                'data' => [4, 7, 7, 6, 5, 2, 5, 4, 6, 5, 7, 0],
                                'borderColor' => 'rgba(76, 0, 255, 1)',
                                'backgroundColor' => 'rgba(51, 28, 200, 0.1)',
                                'tension' => 0.4,
                                'fill' => true
                            ],
                            [
                                'label' => 'Curi Biasa',
                                'data' => [4, 4, 13, 8, 3, 12, 3, 10, 3, 9, 9, 4],
                                'borderColor' => 'rgba(162, 0, 255, 1)',
                                'backgroundColor' => 'rgba(125, 28, 200, 0.1)',
                                'tension' => 0.4,
                                'fill' => true
                            ],
                            [
                                'label' => 'KDRT',
                                'data' => [1, 0, 0, 1, 0, 1, 1, 1, 2, 1, 0, 0],
                                'borderColor' => 'rgba(225, 0, 255, 1)',
                                'backgroundColor' => 'rgba(186, 28, 200, 0.1)',
                                'tension' => 0.4,
                                'fill' => true
                            ],
                            [
                                'label' => 'Sajam',
                                'data' => [3, 2, 1, 9, 0, 5, 3, 0, 1, 4, 1, 1],
                                'borderColor' => 'rgba(255, 0, 217, 1)',
                                'backgroundColor' => 'rgba(200, 28, 166, 0.1)',
                                'tension' => 0.4,
                                'fill' => true
                            ],
                            [
                                'label' => 'Pengeroyokan',
                                'data' => [16, 12, 15, 26, 21, 16, 22, 11, 13, 18, 12, 16],
                                'borderColor' => 'rgba(255, 0, 102, 1)',
                                'backgroundColor' => 'rgba(200, 28, 62, 0.1)',
                                'tension' => 0.4,
                                'fill' => true
                            ],
                            [
                                'label' => 'Pencabulan',
                                'data' => [0, 0, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                                'borderColor' => 'rgba(255, 0, 0, 1)',
                                'backgroundColor' => 'rgba(200, 28, 28, 0.1)',
                                'tension' => 0.4,
                                'fill' => true
                            ],
                        ]
                    ];
                    break;
                
                case 'pie':
                    $data = [
                        'labels' => ['Aniaya', 'Aniaya Berat', 'Curas', 'Curat', 'Curanmr R4',  
                                    'Curanmr R-2', 'Perkosaan', 'Judi', 'Rusak', 'Tipu',  
                                    'Gelap', 'Curi Biasa', 'KDRT', 'Sajam', 'Keroyok', 'Cabul','Tidak Senang',
                                    'Lain-Lain'],
                        'datasets' => [
                            [
                                'label' => 'Jumlah Kasus',
                                'data' => [235, 39, 37, 151, 12, 154, 0, 2, 10, 91, 58, 82, 8, 30, 198, 1, 4, 51],
                                'backgroundColor' => [
                                    'rgba(231, 74, 59, 0.8)',
                                    'rgba(54, 185, 204, 0.8)',
                                    'rgba(246, 194, 62, 0.8)',
                                    'rgba(90, 92, 105, 0.8)',
                                    'rgba(28, 200, 138, 0.8)',
                                    'rgba(133, 135, 150, 0.8)',
                                    'rgba(78, 115, 223, 0.8)',
                                    'rgba(255, 99, 132, 0.8)',
                                    'rgba(255, 159, 64, 0.8)',
                                    'rgba(255, 205, 86, 0.8)',
                                    'rgba(75, 192, 192, 0.8)',
                                    'rgba(54, 162, 235, 0.8)',
                                    'rgba(153, 102, 255, 0.8)',
                                    'rgba(201, 203, 207, 0.8)',
                                    'rgba(255, 0, 127, 0.8)',
                                    'rgba(0, 128, 128, 0.8)',
                                    'rgba(0, 255, 127, 0.8)',   
                                    'rgba(255, 69, 0, 0.8)'
                                ],
                                'borderColor' => [
                                    'rgb(231, 74, 59)',
                                    'rgb(54, 185, 204)',
                                    'rgb(246, 194, 62)',
                                    'rgb(90, 92, 105)',
                                    'rgb(28, 200, 138)',
                                    'rgb(133, 135, 150)',
                                    'rgb(78, 115, 223)',
                                    'rgb(255, 99, 132)',
                                    'rgb(255, 159, 64)',
                                    'rgb(255, 205, 86)',
                                    'rgb(75, 192, 192)',
                                    'rgb(54, 162, 235)',
                                    'rgb(153, 102, 255)',
                                    'rgb(201, 203, 207)',
                                    'rgb(255, 0, 127)',
                                    'rgb(0, 128, 128)',
                                    'rgb(0, 255, 127)',   
                                    'rgb(255, 69, 0)'

                                ],
                                'borderWidth' => 2
                            ]
                        ]
                    ];
                    break;
                
                case 'bar':
                    $data = [
                        'labels' => ['Polsek Baleendah', 'Polsek Banjaran', 'Polsek Bojong Soang', 'Polsek Cangkuang',  
                                    'Polsek Cicalengka', 'Polsek Cikancung', 'Polsek Cileunyi', 'Polsek Cimaung',  
                                    'Polsek Cimenyan', 'Polsek Ciparay', 'Polsek Ciwidey', 'Polsek Dayeuh Kolot',  
                                    'Polsek Ibun', 'Polsek Katapang', 'Polsek Kertasari', 'Polsek Majalaya',  
                                    'Polsek Margaasih', 'Polsek Margahayu', 'Polsek Nagreg', 'Polsek Pacet',  
                                    'Polsek Pangalengan', 'Polsek Paseh', 'Polsek Pasir Jambu', 'Polsek Pameungpeuk',  
                                    'Polsek Rancaekek', 'Polsek Solokan Jeruk', 'Polsek Soreang'],
                        'datasets' => [
                            [
                                'label' => 'Jumlah Kasus',
                                'data' => [74, 65, 23, 69, 76, 34, 64, 17, 26, 63, 31, 42, 17, 61, 23, 52, 64, 26, 5, 66, 
                                          16, 20, 9, 48, 59, 38, 75],
                                
                                'backgroundColor' => [
                                    'rgba(231, 74, 59, 0.8)',
                                    'rgba(54, 185, 204, 0.8)',
                                    'rgba(246, 194, 62, 0.8)',
                                    'rgba(90, 92, 105, 0.8)',
                                    'rgba(28, 200, 138, 0.8)',
                                    'rgba(133, 135, 150, 0.8)',
                                    'rgba(78, 115, 223, 0.8)',
                                    'rgba(255, 99, 132, 0.8)',
                                    'rgba(255, 159, 64, 0.8)',
                                    'rgba(255, 205, 86, 0.8)',
                                    'rgba(75, 192, 192, 0.8)',
                                    'rgba(54, 162, 235, 0.8)',
                                    'rgba(153, 102, 255, 0.8)',
                                    'rgba(201, 203, 207, 0.8)',
                                    'rgba(255, 0, 127, 0.8)',
                                    'rgba(0, 128, 128, 0.8)',
                                    'rgba(128, 0, 0, 0.8)',
                                    'rgba(0, 100, 0, 0.8)',
                                    'rgba(255, 140, 0, 0.8)',
                                    'rgba(139, 69, 19, 0.8)',
                                    'rgba(70, 130, 180, 0.8)',
                                    'rgba(106, 90, 205, 0.8)',
                                    'rgba(0, 191, 255, 0.8)',
                                    'rgba(154, 205, 50, 0.8)',
                                    'rgba(219, 112, 147, 0.8)',
                                    'rgba(244, 164, 96, 0.8)',
                                    'rgba(47, 79, 79, 0.8)',
                                ],
                                'borderColor' => [
                                    'rgb(231, 74, 59)', 
                                    'rgb(54, 185, 204)',
                                    'rgb(246, 194, 62)',
                                    'rgb(90, 92, 105)',
                                    'rgb(28, 200, 138)',
                                    'rgb(133, 135, 150)',
                                    'rgb(78, 115, 223)',
                                    'rgb(255, 99, 132)',
                                    'rgb(255, 159, 64)',
                                    'rgb(255, 205, 86)',
                                    'rgb(75, 192, 192)',
                                    'rgb(54, 162, 235)',
                                    'rgb(153, 102, 255)',
                                    'rgb(201, 203, 207)',
                                    'rgb(255, 0, 127)',
                                    'rgb(0, 128, 128)',
                                    'rgb(128, 0, 0)',
                                    'rgb(0, 100, 0)',
                                    'rgb(255, 140, 0)',
                                    'rgb(139, 69, 19)',
                                    'rgb(70, 130, 180)',
                                    'rgb(106, 90, 205)',
                                    'rgb(0, 191, 255)',
                                    'rgb(154, 205, 50)',
                                    'rgb(219, 112, 147)',
                                    'rgb(244, 164, 96)',
                                    'rgb(47, 79, 79)',
                                ],
                                'borderWidth' => 2
                            ]
                        ]
                    ];
    
                    break;
                
                default:
                    return $this->response->setJSON([
                        'error' => 'Tipe chart tidak valid. Gunakan: line, pie, atau bar'
                    ])->setStatusCode(400);
            }
            
            // Log untuk debugging
            log_message('info', 'Chart data requested: ' . $chartType);
            
            return $this->response->setJSON($data);
            
        } catch (Exception $e) {
            log_message('error', 'Error in getChartData: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'error' => 'Terjadi kesalahan saat mengambil data chart'
            ])->setStatusCode(500);
        }
    }
    
    // Method untuk mendapatkan statistik ringkasan
    public function getSummary()
    {
        $this->response->setContentType('application/json');
        
        $summary = [
            'success' => true,
            'data' => [
                'total_cases' => 156,
                'monthly_cases' => 74,
                'highest_area' => 'Bandung Utara',
                'trend' => 'stable',
                'last_updated' => date('Y-m-d H:i:s'),
                'case_types' => [
                    'Pencurian' => 38,
                    'Perampokan' => 20,
                    'Penipuan' => 17,
                    'Narkoba' => 8,
                    'Penganiayaan' => 12
                ]
            ]
        ];
        
        return $this->response->setJSON($summary);
    }
}