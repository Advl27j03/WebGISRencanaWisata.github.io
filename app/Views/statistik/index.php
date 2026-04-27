<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row">
    <!-- Tabel Statistik -->
    <div class="col-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Tabel Statistik Kriminalitas Kabupaten Bandung</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kepolisian Sektor</th>
                                <th>Kasus Tertinggi</th>
                                <th>Jumlah Kasus</th>
                                <th>Cluster</th>
                                <th>Tingkat Bahaya</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>Polsek Baleendah</td>
                                <td>Pengeroyokan</td>
                                <td>17</td>
                                <td><span class="badge badge-warning">3</span></td>
                                <td><span class="badge badge-warning">Cukup Rawan</span></td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>Polsek Banjaran</td>
                                <td>Pengeroyokan</td>
                                <td>25</td>
                                <td><span class="badge badge-danger">1</span></td>
                                <td><span class="badge badge-danger">Sangat Rawan</span></td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>Polsek Bojongsong</td>
                                <td>Pencurian Biasa</td>
                                <td>9</td>
                                <td><span class="badge badge-success">4</span></td>
                                <td><span class="badge badge-success">Tidak Rawan</span></td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td>Polsek Cangkuang</td>
                                <td>Aniaya</td>
                                <td>19</td>
                                <td><span class="badge badge-danger">1</span></td>
                                <td><span class="badge badge-danger">Sangat Rawan</span></td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td>Polsek Cicalengka</td>
                                <td>Aniaya</td>
                                <td>20</td>
                                <td><span class="badge badge-danger">1</span></td>
                                <td><span class="badge badge-danger">Sangat Rawan</span></td>
                            </tr>
                            <tr>
                                <td>6</td>
                                <td>Polsek Cikancung</td>
                                <td>Pengeroyokan</td>
                                <td>11</td>
                                <td><span class="badge badge-warning">3</span></td>
                                <td><span class="badge badge-warning">Cukup Rawan</span></td>
                            </tr>
                            <tr>
                                <td>7</td>
                                <td>Polsek Cileunyi</td>
                                <td>Aniaya</td>
                                <td>15</td>
                                <td><span class="badge badge-danger">1</span></td>
                                <td><span class="badge badge-danger">Sangat Rawan</span></td>
                            </tr>
                            <tr>
                                <td>8</td>
                                <td>Polsek Cimaung</td>
                                <td>Pengeroyokan</td>
                                <td>3</td>
                                <td><span class="badge badge-success">4</span></td>
                                <td><span class="badge badge-success">Tidak Rawan</span></td>
                            </tr>
                            <tr>
                                <td>9</td>
                                <td>Polsek Cimenyan</td>
                                <td>Pencurian Biasa</td>
                                <td>4</td>
                                <td><span class="badge badge-success">4</span></td>
                                <td><span class="badge badge-success">Tidak Rawan</span></td>
                            </tr>
                            <tr>
                                <td>10</td>
                                <td>Polsek Ciparay</td>
                                <td>Pengeroyokan</td>
                                <td>20</td>
                                <td><span class="badge badge-warning">3</span></td>
                                <td><span class="badge badge-warning">Cukup Rawan</span></td>
                            </tr>
                            <tr>
                                <td>11</td>
                                <td>Polsek Ciwidey</td>
                                <td>Cunramor R2</td>
                                <td>15</td>
                                <td><span class="badge badge-warning">2</span></td>
                                <td><span class="badge badge-warning">Rawan</span></td>
                            </tr>
                            <tr>
                                <td>12</td>
                                <td>Polsek Dayeuhkolot</td>
                                <td>Cunramor R2</td>
                                <td>16</td>
                                <td><span class="badge badge-warning">2</span></td>
                                <td><span class="badge badge-warning">Rawan</span></td>
                            </tr>
                            <tr>
                                <td>13</td>
                                <td>Polsek Ibun</td>
                                <td>Aniaya</td>
                                <td>6</td>
                                <td><span class="badge badge-success">4</span></td>
                                <td><span class="badge badge-success">Tidak Rawan</span></td>
                            </tr>
                            <tr>
                                <td>14</td>
                                <td>Polsek Katapang</td>
                                <td>Aniaya</td>
                                <td>15</td>
                                <td><span class="badge badge-danger">1</span></td>
                                <td><span class="badge badge-danger">Sangat Rawan</span></td>
                            </tr>
                            <tr>
                                <td>15</td>
                                <td>Polsek Kertasari</td>
                                <td>Aniaya</td>
                                <td>9</td>
                                <td><span class="badge badge-success">4</span></td>
                                <td><span class="badge badge-success">Tidak Rawan</span></td>
                            </tr>
                            <tr>
                                <td>16</td>
                                <td>Polsek Majalaya</td>
                                <td>Aniaya</td>
                                <td>14</td>
                                <td><span class="badge badge-danger">1</span></td>
                                <td><span class="badge badge-danger">Sangat Rawan</span></td>
                            </tr>
                            <tr>
                                <td>17</td>
                                <td>Polsek Margaasih</td>
                                <td>Penipuan</td>
                                <td>15</td>
                                <td><span class="badge badge-warning">2</span></td>
                                <td><span class="badge badge-warning">Rawan</span></td>
                            </tr>
                            <tr>
                                <td>18</td>
                                <td>Polsek Margahayu</td>
                                <td>Aniaya</td>
                                <td>8</td>
                                <td><span class="badge badge-success">4</span></td>
                                <td><span class="badge badge-success">Tidak Rawan</span></td>
                            </tr>
                            <tr>
                                <td>19</td>
                                <td>Polsek Nagreg</td>
                                <td>Pencurian Biasa</td>
                                <td>3</td>
                                <td><span class="badge badge-success">4</span></td>
                                <td><span class="badge badge-success">Tidak Rawan</span></td>
                            </tr>
                            <tr>
                                <td>20</td>
                                <td>Polsek Pacet</td>
                                <td>Curat</td>
                                <td>16</td>
                                <td><span class="badge badge-danger">1</span></td>
                                <td><span class="badge badge-danger">Sangat Rawan</span></td>
                            </tr>
                            <tr>
                                <td>21</td>
                                <td>Polsek Pangalengan</td>
                                <td>Cunaramor R2</td>
                                <td>10</td>
                                <td><span class="badge badge-success">4</span></td>
                                <td><span class="badge badge-success">Tidak Rawan</span></td>
                            </tr>
                            <tr>
                                <td>22</td>
                                <td>Polsek Paseh</td>
                                <td>Aniaya Berat</td>
                                <td>8</td>
                                <td><span class="badge badge-success">4</span></td>
                                <td><span class="badge badge-success">Tidak Rawan</span></td>
                            </tr>
                            <tr>
                                <td>23</td>
                                <td>Polsek Pasir Jambu</td>
                                <td>Pengeroyokan</td>
                                <td>4</td>
                                <td><span class="badge badge-success">4</span></td>
                                <td><span class="badge badge-success">Tidak Rawan</span></td>
                            </tr>
                            <tr>
                                <td>24</td>
                                <td>Polsek Pemeungpeuk</td>
                                <td>Cunramor R2</td>
                                <td>12</td>
                                <td><span class="badge badge-warning">3</span></td>
                                <td><span class="badge badge-warning">Cukup Rawan</span></td>
                            </tr>
                            <tr>
                                <td>25</td>
                                <td>Polsek Rancaekek</td>
                                <td>Aniaya</td>
                                <td>17</td>
                                <td><span class="badge badge-danger">1</span></td>
                                <td><span class="badge badge-danger">Sangat Rawan</span></td>
                            </tr>
                            <tr>
                                <td>26</td>
                                <td>Polsek Solokan Jeruk</td>
                                <td>Aniaya</td>
                                <td>10</td>
                                <td><span class="badge badge-success">4</span></td>
                                <td><span class="badge badge-success">Tidak Rawan</span></td>
                            </tr>
                            <tr>
                                <td>25</td>
                                <td>Polsek Soreang</td>
                                <td>Aniaya</td>
                                <td>26</td>
                                <td><span class="badge badge-danger">1</span></td>
                                <td><span class="badge badge-danger">Sangat Rawan</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Chart Statistik -->
    <div class="col-xl-6 col-lg-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Grafik Kriminalitas Tertinggi di Kabupaten Bandung</h6>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="crimeChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-6 col-lg-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Distribusi Jenis Kriminalitas Kabupaten Bandung</h6>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="distributionChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Grafik Kriminalitas Tertinggi di Kabupaten Bandung (STATISTIK-TABEL)
    var ctx1 = document.getElementById('crimeChart').getContext('2d');
    var crimeChart = new Chart(ctx1, {
        type: 'line',
        data: {
            labels: ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'],
            datasets: [
                {
                    label: 'Aniaya',
                    data: [26, 17, 19, 28, 16, 22, 15, 12, 20, 18, 19, 22],
                    borderColor: 'rgba(252, 7, 7, 1)',
                    backgroundColor: 'rgba(78, 115, 223, 0.1)',
                    tension: 0.4
                },
                {
                    label: 'Pengeroyokan',
                    data: [16, 12, 15, 26, 21, 16, 22, 11, 13, 18, 12, 16],
                    borderColor: 'rgba(248, 157, 11, 1)',
                    backgroundColor: 'rgba(25, 11, 224, 0.1)',
                    tension: 0.4
                },
                {
                    label: 'Cunramor R2',
                    data: [14, 17, 13, 10, 18, 12, 9, 18, 10, 15, 9, 8],
                    borderColor: 'rgba(175, 216, 25, 1)',
                    backgroundColor: 'rgba(28, 200, 138, 0.1)',
                    tension: 0.4
                },
                {
                    label: 'Curat',
                    data: [15, 19, 13, 14, 10, 16, 14, 11, 11, 12, 9, 7],
                    borderColor: 'rgba(251, 255, 0, 1)',
                    backgroundColor: 'rgba(231, 74, 59, 0.1)',
                    tension: 0.4
                },
                {
                    label: 'Penipuan',
                    data: [8, 15, 5, 12, 7, 4, 9, 4, 7, 4, 9, 7],
                    borderColor: 'rgba(25, 216, 200, 1)',
                    backgroundColor: 'rgba(28, 200, 138, 0.1)',
                    tension: 0.4
                },
                {
                    label: 'Curi Biasa',
                    data: [4, 4, 13, 8, 3, 12, 3, 10, 3, 9, 9, 4],
                    borderColor: 'rgba(11, 31, 248, 1)',
                    backgroundColor: 'rgba(25, 11, 224, 0.1)',
                    tension: 0.4
                },
                {
                    label: 'Penggelapan',
                    data: [4, 7, 7, 6, 5, 2, 5, 4, 6, 5, 7, 0],
                    borderColor: 'rgba(162, 25, 216, 1)',
                    backgroundColor: 'rgba(28, 200, 138, 0.1)',
                    tension: 0.4
                },
                
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Distribution Jenis Kriminalitas Bandung (STATISTIK-TABEL)
    var ctx2 = document.getElementById('distributionChart').getContext('2d');
    var distributionChart = new Chart(ctx2, {
        type: 'bar',
        data: {
            labels: ['Aniaya', 'Pengeroyokan', 'Cunramor R2', 'Curat', 'Penipuan','Curi biasa', 'Penggelapan'],
            datasets: [{
                label: 'Jumlah Kasus',
                data: [235, 198, 154, 151, 91, 82, 58],
                backgroundColor: [
                    'rgba(78, 115, 223, 0.8)',
                    'rgba(28, 200, 138, 0.8)',
                    'rgba(54, 185, 204, 0.8)',
                    'rgba(246, 194, 62, 0.8)',
                    'rgba(156, 39, 176, 0.8)',
                    'rgba(176, 39, 123, 0.8)',
                    'rgba(176, 39, 80, 0.8)'
                ],
                borderColor: [
                    'rgb(78, 115, 223)',
                    'rgb(28, 200, 138)',
                    'rgb(54, 185, 204)',
                    'rgb(246, 194, 62)',
                    'rgb(156, 39, 176)',
                    'rgb(176, 39, 123)',
                    'rgb(176, 39, 80)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
});
</script>
<?= $this->endSection() ?>