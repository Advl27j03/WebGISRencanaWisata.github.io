<?php

namespace App\Controllers;

class PetaController extends BaseController
{
    private $dataPath;

    public function __construct()
    {
        // Path ke folder data GeoJSON
        $this->dataPath = FCPATH . 'data/geojson/';

        // Pastikan folder exists
        if (!is_dir($this->dataPath)) {
            mkdir($this->dataPath, 0755, true);
        }
    }

    public function index()
    {
        $this->data['page_title'] = 'Peta Area Sebaran Pohon Sentul-Bogor';
        $this->data['breadcrumb'] = 'Peta Area Sebaran Pohon';

        // Load daftar jenis crime dan KECAMATAN untuk filter
        $this->data['crime_types'] = $this->getCrimeTypes();
        $this->data['kecamatan_list'] = $this->getKecamatanList(); // Ganti dari wilayah

        return view('peta/index', $this->data);
    }

    /**
     * Get bounds untuk KECAMATAN tertentu
     */
    public function getWilayahBounds()
    {
        $kecamatan = $this->request->getGet('kecamatan'); // Ganti parameter

        try {
            $wilayahFile = $this->dataPath . 'wilayah_kecamatan.geojson';

            if (!file_exists($wilayahFile)) {
                return $this->response->setJSON([
                    'success' => true,
                    'bounds' => $this->getDefaultBounds()
                ]);
            }

            $geoData = json_decode(file_get_contents($wilayahFile), true);

            if ($kecamatan && $kecamatan !== 'all') {
                $geoData['features'] = array_filter($geoData['features'], function ($feature) use ($kecamatan) {
                    return $feature['properties']['kecamatan'] === $kecamatan;
                });
                $geoData['features'] = array_values($geoData['features']);
            }

            $bounds = $this->calculateBoundsPolygon($geoData['features']);

            return $this->response->setJSON([
                'success' => true,
                'bounds' => $bounds
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Get map data dengan filter jenis crime dan KECAMATAN
     */
    public function getMapData()
    {
        $crimeType = $this->request->getGet('type');
        $kecamatan = $this->request->getGet('kecamatan'); // Ganti parameter

        try {
            $crimeFile = $this->dataPath . 'crime_data.geojson';

            if (!file_exists($crimeFile)) {
                $geoData = [
                    'type' => 'FeatureCollection',
                    'features' => []
                ];
            } else {
                $geoData = json_decode(file_get_contents($crimeFile), true);
            }

            // Filter berdasarkan jenis crime
            if ($crimeType && $crimeType !== 'all') {
                $geoData['features'] = array_filter($geoData['features'], function ($feature) use ($crimeType) {
                    return $feature['properties']['type'] === $crimeType;
                });
                $geoData['features'] = array_values($geoData['features']);
            }

            // Filter berdasarkan KECAMATAN
            if ($kecamatan && $kecamatan !== 'all') {
                $geoData['features'] = array_filter($geoData['features'], function ($feature) use ($kecamatan) {
                    return $feature['properties']['kecamatan'] === $kecamatan;
                });
                $geoData['features'] = array_values($geoData['features']);
            }

            $bounds = $this->calculateBounds($geoData['features']);

            return $this->response->setJSON([
                'success' => true,
                'data' => $geoData,
                'bounds' => $bounds,
                'total' => count($geoData['features']),
                'filtered_kecamatan' => $kecamatan
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    public function getWilayahData()
    {
        $kecamatan = $this->request->getGet('kecamatan'); // Ganti parameter
        
        try {
            $wilayahFile = $this->dataPath . 'wilayah_kecamatan.geojson';
            
            if (!file_exists($wilayahFile)) {
                return $this->response->setJSON([
                    'success' => true,
                    'data' => [
                        'type' => 'FeatureCollection',
                        'features' => []
                    ],
                    'bounds' => $this->getDefaultBounds(),
                    'filtered_kecamatan' => $kecamatan
                ]);
            }
            
            $geoData = json_decode(file_get_contents($wilayahFile), true);
            
            // Filter berdasarkan KECAMATAN jika bukan 'all'
            if ($kecamatan && $kecamatan !== 'all') {
                $geoData['features'] = array_filter($geoData['features'], function ($feature) use ($kecamatan) {
                    $featureKecamatan = $feature['properties']['kecamatan'];
                    return $featureKecamatan === $kecamatan;
                });
                $geoData['features'] = array_values($geoData['features']);
            }
            
            $bounds = $this->calculateBoundsPolygon($geoData['features']);
            
            return $this->response->setJSON([
                'success' => true,
                'data' => $geoData,
                'bounds' => $bounds,
                'filtered_kecamatan' => $kecamatan,
                'total_features' => count($geoData['features'])
            ]);
            
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Get data tutupan lahan hutan dengan filter KECAMATAN
     */
    public function getForestData()
    {
        $kecamatan = $this->request->getGet('kecamatan'); // Ganti parameter

        try {
            $forestFile = $this->dataPath . 'tutupan_hutan_bandung.geojson';

            if (!file_exists($forestFile)) {
                return $this->response->setJSON([
                    'success' => true,
                    'data' => [
                        'type' => 'FeatureCollection',
                        'features' => []
                    ]
                ]);
            }

            $forestData = json_decode(file_get_contents($forestFile), true);

            // Filter berdasarkan KECAMATAN jika bukan 'all'
            if ($kecamatan && $kecamatan !== 'all') {
                $forestData['features'] = array_filter($forestData['features'], function ($feature) use ($kecamatan) {
                    return $feature['properties']['kecamatan'] === $kecamatan;
                });
                $forestData['features'] = array_values($forestData['features']);
            }

            return $this->response->setJSON([
                'success' => true,
                'data' => $forestData
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Get heatmap data dengan filter KECAMATAN
     */
    public function getHeatmapData()
    {
        $crimeType = $this->request->getGet('type');
        $kecamatan = $this->request->getGet('kecamatan'); // Ganti parameter

        try {
            $crimeFile = $this->dataPath . 'crime_data.geojson';

            if (!file_exists($crimeFile)) {
                return $this->response->setJSON([
                    'success' => true,
                    'data' => []
                ]);
            }

            $geoData = json_decode(file_get_contents($crimeFile), true);
            $heatmapData = [];

            foreach ($geoData['features'] as $feature) {
                if ($crimeType && $crimeType !== 'all') {
                    if ($feature['properties']['type'] !== $crimeType) {
                        continue;
                    }
                }

                if ($kecamatan && $kecamatan !== 'all') {
                    if ($feature['properties']['kecamatan'] !== $kecamatan) {
                        continue;
                    }
                }

                $coords = $feature['geometry']['coordinates'];
                $count = $feature['properties']['count'] ?? 1;
                $intensity = min(1, $count / 100);

                $heatmapData[] = [
                    'lat' => $coords[1],
                    'lng' => $coords[0],
                    'intensity' => $intensity
                ];
            }

            return $this->response->setJSON([
                'success' => true,
                'data' => $heatmapData
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Get statistik berdasarkan filter KECAMATAN
     */
    public function getStatistics()
    {
        $crimeType = $this->request->getGet('type');
        $kecamatan = $this->request->getGet('kecamatan'); // Ganti parameter

        try {
            $crimeFile = $this->dataPath . 'crime_data.geojson';

            if (!file_exists($crimeFile)) {
                return $this->response->setJSON([
                    'success' => true,
                    'data' => [
                        'total_incidents' => 0,
                        'by_type' => [],
                        'by_kecamatan' => [], // Ganti dari by_location
                        'by_severity' => [
                            'high' => 0,
                            'medium' => 0,
                            'low' => 0
                        ]
                    ]
                ]);
            }

            $geoData = json_decode(file_get_contents($crimeFile), true);

            $stats = [
                'total_incidents' => 0,
                'by_type' => [],
                'by_kecamatan' => [], // Ganti dari by_location
                'by_severity' => [
                    'high' => 0,
                    'medium' => 0,
                    'low' => 0
                ]
            ];

            foreach ($geoData['features'] as $feature) {
                $props = $feature['properties'];

                if ($crimeType && $crimeType !== 'all' && $props['type'] !== $crimeType) {
                    continue;
                }
                if ($kecamatan && $kecamatan !== 'all' && $props['kecamatan'] !== $kecamatan) {
                    continue;
                }

                $count = $props['count'] ?? 1;
                $stats['total_incidents'] += $count;

                $type = $props['type'];
                $stats['by_type'][$type] = ($stats['by_type'][$type] ?? 0) + $count;

                $kecamatanName = $props['kecamatan'];
                $stats['by_kecamatan'][$kecamatanName] = ($stats['by_kecamatan'][$kecamatanName] ?? 0) + $count;

                $severity = $props['severity'] ?? 'medium';
                $stats['by_severity'][$severity] += $count;
            }

            return $this->response->setJSON([
                'success' => true,
                'data' => $stats
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    private function getWilayahFromKecamatan($kecamatan)
    {
        $kecamatanToWilayah = [
            // SANGAT RAWAN
            'Cicalengka' => 'Sangat Rawan',
            'Cileunyi' => 'Sangat Rawan',
            'Banjaran' => 'Sangat Rawan',
            'Soreang' => 'Sangat Rawan',
            'Kutawaringin' => 'Sangat Rawan',
            'Cangkuang' => 'Sangat Rawan',
            'Rancaekek' => 'Sangat Rawan',
            'Cilengkrang' => 'Sangat Rawan',
            'Pacet' => 'Sangat Rawan',
            'Katapang' => 'Sangat Rawan',
            'Majalaya' => 'Sangat Rawan',

            // RAWAN
            'Dayeuhkolot' => 'Rawan',
            'Ciwidey' => 'Rawan',
            'Rancabali' => 'Rawan',
            'Margaasih' => 'Rawan',

            // CUKUP RAWAN
            'Baleendah' => 'Cukup Rawan',
            'Pameungpeuk' => 'Cukup Rawan',
            'Cikancung' => 'Cukup Rawan',
            'Ciparay' => 'Cukup Rawan',
            'Arjasari' => 'Cukup Rawan',

            // TIDAK RAWAN/AMAN
            'Solokanjeruk' => 'Tidak Rawan',
            'Margahayu' => 'Tidak Rawan',
            'Kertasari' => 'Tidak Rawan',
            'Paseh' => 'Tidak Rawan',
            'Bojongsoang' => 'Tidak Rawan',
            'Cimenyan' => 'Tidak Rawan',
            'Pasir Jambu' => 'Tidak Rawan',
            'Pangalengan' => 'Tidak Rawan',
            'Nagreg' => 'Tidak Rawan',
            'Ibun' => 'Tidak Rawan',
            'Cimaung' => 'Tidak Rawan',
        ];
        
        return $kecamatanToWilayah[$kecamatan] ?? 'Lainnya';
    }

    /**
     * Get daftar KECAMATAN untuk filter
     */
    /**
 * Get daftar KECAMATAN untuk filter
 */
private function getKecamatanList()
{
    try {
        $wilayahFile = $this->dataPath . 'wilayah_kecamatan.geojson';

        if (!file_exists($wilayahFile)) {
            // Fallback list
            $kecamatanList = [
                'all' => 'Babakan Madang',
                'Arjasari' => 'Arjasari',
                'Baleendah' => 'Baleendah',
                'Banjaran' => 'Banjaran',
                'Bojongsoang' => 'Bojongsoang',
                'Cangkuang' => 'Cangkuang',
                'Cicalengka' => 'Cicalengka',
                'Cikancung' => 'Cikancung',
                'Cileunyi' => 'Cileunyi',
                'Cilengkrang' => 'Cilengkrang',
                'Cimaung' => 'Cimaung',
                'Cimenyan' => 'Cimenyan',
                'Ciparay' => 'Ciparay',
                'Ciwidey' => 'Ciwidey',
                'Dayeuhkolot' => 'Dayeuhkolot',
                'Ibun' => 'Ibun',
                'Katapang' => 'Katapang',
                'Kertasari' => 'Kertasari',
                'Kutawaringin' => 'Kutawaringin',
                'Majalaya' => 'Majalaya',
                'Margahayu' => 'Margahayu',
                'Margaasih' => 'Margaasih',
                'Nagreg' => 'Nagreg',
                'Pacet' => 'Pacet',
                'Pameungpeuk' => 'Pameungpeuk',
                'Pangalengan' => 'Pangalengan',
                'Pasir Jambu' => 'Pasir Jambu',
                'Paseh' => 'Paseh',
                'Rancaekek' => 'Rancaekek',
                'Rancabali' => 'Rancabali',
                'Solokanjeruk' => 'Solokanjeruk',
                'Soreang' => 'Soreang'
            ];
            return $kecamatanList;
        }

        $geoData = json_decode(file_get_contents($wilayahFile), true);
        $kecamatanList = ['all' => 'Semua Kecamatan'];

        foreach ($geoData['features'] as $feature) {
            $kecamatan = $feature['properties']['kecamatan'];
            $kecamatanList[$kecamatan] = $kecamatan;
        }

        // Pisahkan 'all' dari daftar lainnya
        $allOption = ['all' => 'Semua Kecamatan'];
        $otherOptions = $kecamatanList;
        unset($otherOptions['all']); // Hapus 'all' dari daftar lainnya
        
        // Sortir kecamatan lainnya secara alfabetis
        asort($otherOptions);
        
        // Gabungkan kembali dengan 'all' di urutan pertama
        return array_merge($allOption, $otherOptions);
        
    } catch (\Exception $e) {
        return ['all' => 'Babakan Madang'];
    }
}

    // ... (method-method helper lainnya tetap sama)
    private function calculateBounds($features) { 
        if (empty($features)) {
            return $this->getDefaultBounds();
        }

        $lats = [];
        $lngs = [];

        foreach ($features as $feature) {
            $coords = $feature['geometry']['coordinates'];
            $lngs[] = $coords[0];
            $lats[] = $coords[1];
        }

        return [
            'minLat' => min($lats),
            'maxLat' => max($lats),
            'minLng' => min($lngs),
            'maxLng' => max($lngs)
        ];
    }

    private function calculateBoundsPolygon($features) {
        if (empty($features)) {
            return $this->getDefaultBounds();
        }

        $lats = [];
        $lngs = [];

        foreach ($features as $feature) {
            if ($feature['geometry']['type'] === 'Polygon') {
                foreach ($feature['geometry']['coordinates'][0] as $coord) {
                    $lngs[] = $coord[0];
                    $lats[] = $coord[1];
                }
            } elseif ($feature['geometry']['type'] === 'MultiPolygon') {
                foreach ($feature['geometry']['coordinates'] as $polygon) {
                    foreach ($polygon[0] as $coord) {
                        $lngs[] = $coord[0];
                        $lats[] = $coord[1];
                    }
                }
            }
        }

        return [
            'minLat' => min($lats),
            'maxLat' => max($lats),
            'minLng' => min($lngs),
            'maxLng' => max($lngs)
        ];
    }

    private function getDefaultBounds() {
        return [
            'minLat' => -7.1,
            'maxLat' => -6.8,
            'minLng' => 107.4,
            'maxLng' => 107.8
        ];
    }



public function getKontur2Data()
{
    try {
        $file = $this->dataPath . 'geojsonkontur2.geojson';

        if (!file_exists($file)) {
            return $this->response->setJSON([
                'success' => true,
                'data' => [
                    'type' => 'FeatureCollection',
                    'features' => []
                ]
            ]);
        }

        $geoData = json_decode(file_get_contents($file), true);

        return $this->response->setJSON([
            'success' => true,
            'data' => $geoData
        ]);

    } catch (\Exception $e) {
        return $this->response->setJSON([
            'success' => false,
            'message' => $e->getMessage()
        ])->setStatusCode(500);
    }
}



    private function getCrimeTypes() {
        return [
            'all' => 'Semua Jenis',
            'Kategori A' => 'Kategori A',
            'Kategori B' => 'Kategori B',
            'Kategori C' => 'Kategori C',
            'Kategori D' => 'Kategori D'
        ];
    }
}