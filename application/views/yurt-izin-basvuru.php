<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Yurt İzin Sistemi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f0f2f5; }
        .card { border: none; shadow: 0 4px 6px rgba(0,0,0,0.1); border-radius: 15px; }
        .header-bg { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 15px 15px 0 0; padding: 20px;}
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            
            <?php if($this->session->flashdata('mesaj')): ?>
                <div class="alert alert-<?php echo $this->session->flashdata('tip'); ?>">
                    <?php echo $this->session->flashdata('mesaj'); ?>
                </div>
            <?php endif; ?>

            <div class="card shadow-lg">
                <div class="header-bg text-center">
                    <h4>📝 Yeni İzin Talebi</h4>
                    <p class="mb-0 small">Lütfen bilgileri eksiksiz doldurunuz.</p>
                </div>
                <div class="card-body p-4">
                    <form action="<?php echo base_url('yurt/kaydet'); ?>" method="post">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Adınız</label>
                                <input type="text" name="ogrenci_adi" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Soyadınız</label>
                                <input type="text" name="ogrenci_soyadi" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Gideceğiniz Adres</label>
                            <textarea name="adres" class="form-control" rows="2" required></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Başlangıç Tarihi</label>
                                <input type="date" name="izin_baslangic_tarihi" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Süre (Gün)</label>
                                <input type="number" name="izin_suresi" class="form-control" placeholder="Örn: 2" required>
                            </div>
                        </div>

                        <div class="d-grid gap-2 mt-3">
                            <button type="submit" class="btn btn-primary btn-lg">🚀 Başvuruyu Gönder</button>
                            <a href="<?php echo base_url('yurt/listele'); ?>" class="btn btn-outline-secondary">Listeye Git</a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>