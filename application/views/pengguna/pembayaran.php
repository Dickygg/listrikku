<div class="container" style="height: 550px;">
    <h1 class="font-weight-bold text-primary">Riwayat Pembayaran</h1>
    <hr>
    <div class="card bg-white">
        <table class="table table-hover text-center">
            <thead>
                <tr>
                    <th>NO</th>
                    <th>Nama Pemilik Bank</th>
                    <th>Bank</th>
                    <th>Total Penggunaan</th>
                    <th>Bulan</th>
                    <th>Total Tagihan</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 1;
                foreach ($pembayaran as $p) : ?>
                    <tr>
                        <th><?= $i++; ?></th>
                        <td><?= $p['nama_pengirim']; ?></td>
                        <td><?= $p['bank']; ?></td>
                        <td><?= $p['jumlah_meter']; ?></td>
                        <td><?= $p['bulan']; ?></td>
                        <td>Rp.<?= number_format($p['total_tagihan'], 0, ',', '.'); ?></td>
                        <td> <?php if ($p['status'] == 'Belum Dibayar') : ?>
                                <p class="btn btn-danger btn-sm mb-0"><?= $p['status'] ?></p>
                            <?php else : ?>
                                <p class="btn btn-success btn-sm mb-0"><?= $p['status'] ?></p>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>