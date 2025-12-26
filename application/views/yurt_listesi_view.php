<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>İzin Listesi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .table-hover tbody tr:hover { background-color: #f1f1f1; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="#">🏢 Yurt Yönetim Paneli</a>
    <a href="<?php echo base_url(); ?>" class="btn btn-sm btn-outline-light">+ Yeni Başvuru</a>
  </div>
</nav>

<div class="container">
    
    <?php if($this->session->flashdata('mesaj')): ?>
        <div class="alert alert-<?php echo $this->session->flashdata('tip'); ?> alert-dismissible fade show">
            <?php echo $this->session->flashdata('mesaj'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 text-secondary">📋 Öğrenci İzin Talepleri</h5>
        </div>
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#ID</th>
                        <th>Öğrenci</th>
                        <th>Tarih / Süre</th>
                        <th>Adres</th>
                        <th>Durum</th>
                        <th class="text-end">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($rows as $row): ?>
                    <tr>
                        <td>#<?php echo $row->id; ?></td>
                        <td class="fw-bold">
                            <?php echo $row->ogrenci_adi . ' ' . $row->ogrenci_soyadi; ?>
                        </td>
                        <td>
                            <?php echo $row->izin_baslangic_tarihi; ?> 
                            <span class="text-muted small">(<?php echo $row->izin_suresi; ?> Gün)</span>
                        </td>
                        <td><small><?php echo $row->adres; ?></small></td>
                        <td>
                            <?php if($row->yonetici_onay == 1): ?>
                                <span class="badge bg-success">Onaylandı</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark">Bekliyor</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <div class="btn-group" role="group">
                                <?php if($row->yonetici_onay == 0): ?>
                                    <a href="<?php echo base_url('yurt/onayla/'.$row->id); ?>" class="btn btn-sm btn-success" title="Onayla">
                                        ✔ Onayla
                                    </a>
                                <?php endif; ?>

                                <a href="<?php echo base_url('yurt/sil/'.$row->id); ?>" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Bu kaydı silmek istediğinize emin misiniz? Bu işlem geri alınamaz!');" 
                                   title="Sil">
                                    🗑 Sil
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 