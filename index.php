<?php
$baglanti = new mysqli("localhost", "root", "", "demirbas_takip");
$baglanti->set_charset("utf8mb4");

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["ekle"])) {
    $cihaz_adi = $_POST["cihaz_adi"];
    $seri_no = $_POST["seri_no"];
    $marka_model = $_POST["marka_model"];
    $teslim_tarihi = $_POST["teslim_tarihi"];
    $personel = $_POST["zimmetli_personel"];
    $durum = $_POST["durum"];

    $sorgu = $baglanti->prepare("INSERT INTO cihazlar (cihaz_adi, seri_no, marka_model, teslim_tarihi, zimmetli_personel, durum) VALUES (?, ?, ?, ?, ?, ?)");
    $sorgu->bind_param("ssssss", $cihaz_adi, $seri_no, $marka_model, $teslim_tarihi, $personel, $durum);
    $sorgu->execute();
    header("Location: index.php");
    exit;
}

if (isset($_GET["sil"])) {
    $id = intval($_GET["sil"]);
    $baglanti->query("DELETE FROM cihazlar WHERE id = $id");
    header("Location: index.php");
    exit;
}

$kayitlar = $baglanti->query("SELECT * FROM cihazlar ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Belediye Bilgi İşlem - Demirbaş Takip Sistemi</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f0f2f5; margin: 0; color: #333; }
        header { background: #1a365d; color: #fff; padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; }
        header h2 { margin: 0; font-size: 20px; }
        nav a { color: #cbd5e0; text-decoration: none; margin-left: 20px; font-weight: 500; }
        nav a:hover { color: #fff; }
        .container { max-width: 1100px; margin: 30px auto; padding: 0 20px; }
        .card { background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.08); margin-bottom: 25px; }
        .card h3 { margin-top: 0; color: #1a365d; border-bottom: 2px solid #e2e8f0; padding-bottom: 10px; }
        .form-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; }
        label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px; }
        input, select { width: 100%; padding: 9px; border: 1px solid #cbd5e0; border-radius: 5px; box-sizing: border-box; }
        button { background: #2b6cb0; color: #fff; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: 600; margin-top: 15px; }
        button:hover { background: #2c5282; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #e2e8f0; font-size: 14px; }
        th { background: #edf2f7; color: #2d3748; }
        .badge { padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: 600; color: #fff; }
        .aktif { background: #2f855a; }
        .arizali { background: #c53030; }
        .hurda { background: #718096; }
        .btn-sil { background: #e53e3e; color: #fff; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-size: 12px; }
    </style>
</head>
<body>
<header>
    <h2>🏛️ Bilgi İşlem Müdürlüğü | Demirbaş Takip Sistemi</h2>
    <nav>
        <a href="#ekle">Ana Sayfa</a>
        <a href="#ekle">Cihaz Ekle</a>
        <a href="#liste">Kayıtları Listele</a>
    </nav>
</header>

<div class="container">
    <div class="card" id="ekle">
        <h3>Yeni Demirbaş Kaydı Oluştur</h3>
        <form method="POST">
            <div class="form-grid">
                <div>
                    <label>Cihaz Adı</label>
                    <input type="text" name="cihaz_adi" placeholder="Örn: Masaüstü Bilgisayar" required>
                </div>
                <div>
                    <label>Seri Numarası</label>
                    <input type="text" name="seri_no" placeholder="Örn: SN-2026-9012" required>
                </div>
                <div>
                    <label>Marka / Model</label>
                    <input type="text" name="marka_model" placeholder="Örn: Dell OptiPlex 7010" required>
                </div>
                <div>
                    <label>Teslim Tarihi</label>
                    <input type="date" name="teslim_tarihi" required>
                </div>
                <div>
                    <label>Zimmetli Personel / Birim</label>
                    <input type="text" name="zimmetli_personel" placeholder="Örn: Ali Demir (Yazı İşleri)" required>
                </div>
                <div>
                    <label>Cihaz Durumu</label>
                    <select name="durum">
                        <option value="Aktif">Aktif</option>
                        <option value="Arızalı">Arızalı</option>
                        <option value="Hurda">Hurda</option>
                    </select>
                </div>
            </div>
            <button type="submit" name="ekle">Kaydı Veri Tabanına Ekle</button>
        </form>
    </div>

    <div class="card" id="liste">
        <h3>Kayıtlı Demirbaş Listesi</h3>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Cihaz Adı</th>
                    <th>Seri No</th>
                    <th>Marka / Model</th>
                    <th>Teslim Tarihi</th>
                    <th>Zimmetli Personel</th>
                    <th>Durum</th>
                    <th>İşlem</th>
                </tr>
            </thead>
            <tbody>
                <?php while($satir = $kayitlar->fetch_assoc()): ?>
                <tr>
                    <td>#<?= $satir["id"] ?></td>
                    <td><?= htmlspecialchars($satir["cihaz_adi"]) ?></td>
                    <td><?= htmlspecialchars($satir["seri_no"]) ?></td>
                    <td><?= htmlspecialchars($satir["marka_model"]) ?></td>
                    <td><?= $satir["teslim_tarihi"] ?></td>
                    <td><?= htmlspecialchars($satir["zimmetli_personel"]) ?></td>
                    <td>
                        <?php
                        $sinif = $satir["durum"] == "Aktif" ? "aktif" : ($satir["durum"] == "Arızalı" ? "arizali" : "hurda");
                        ?>
                        <span class="badge <?= $sinif ?>"><?= $satir["durum"] ?></span>
                    </td>
                    <td><a class="btn-sil" href="" onclick="return confirm('Bu kaydı silmek istediğinize emin misiniz?')">Sil</a></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>