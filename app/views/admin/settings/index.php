<?php require_once APP_PATH . '/views/admin/layouts/header.php'; ?>

<form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
    
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-3">
                <div class="card-header">Informasi Umum</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Sekolah</label>
                        <input type="text" name="site_name" class="form-control" value="<?= e(getSetting('site_name', SITE_NAME)) ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tagline/Motto</label>
                        <input type="text" name="site_tagline" class="form-control" value="<?= e(getSetting('site_tagline', SITE_TAGLINE)) ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Warna Header/Navbar</label>
                        <div class="mb-2">
                            <select name="navbar_style" class="form-select" id="navbarStyle">
                                <option value="solid" <?= getSetting('navbar_style', 'gradient') == 'solid' ? 'selected' : '' ?>>Warna Solid (1 Warna)</option>
                                <option value="gradient" <?= getSetting('navbar_style', 'gradient') == 'gradient' ? 'selected' : '' ?>>Gradient (2 Warna)</option>
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label small">Warna Utama</label>
                                <input type="color" name="navbar_color" class="form-control form-control-color" value="<?= e(getSetting('navbar_color', '#4F46E5')) ?>">
                            </div>
                            <div class="col-md-6" id="gradientColorDiv">
                                <label class="form-label small">Warna Gradient Akhir</label>
                                <input type="color" name="navbar_color_end" class="form-control form-control-color" value="<?= e(getSetting('navbar_color_end', '#4338CA')) ?>">
                            </div>
                        </div>
                        <div class="mt-2">
                            <small class="text-muted">Preset: </small>
                            <button type="button" class="btn btn-sm btn-primary" onclick="setNavbarColor('#4F46E5', '#4338CA')">Indigo</button>
                            <button type="button" class="btn btn-sm btn-info" onclick="setNavbarColor('#2563EB', '#1E40AF')">Biru</button>
                            <button type="button" class="btn btn-sm btn-success" onclick="setNavbarColor('#059669', '#047857')">Hijau</button>
                            <button type="button" class="btn btn-sm btn-danger" onclick="setNavbarColor('#DC2626', '#B91C1C')">Merah</button>
                            <button type="button" class="btn btn-sm btn-dark" onclick="setNavbarColor('#1F2937', '#111827')">Hitam</button>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Warna Footer</label>
                        <div class="mb-2">
                            <select name="footer_style" class="form-select" id="footerStyle">
                                <option value="solid" <?= getSetting('footer_style', 'gradient') == 'solid' ? 'selected' : '' ?>>Warna Solid (1 Warna)</option>
                                <option value="gradient" <?= getSetting('footer_style', 'gradient') == 'gradient' ? 'selected' : '' ?>>Gradient (2 Warna)</option>
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label small">Warna Utama</label>
                                <input type="color" name="footer_color" class="form-control form-control-color" value="<?= e(getSetting('footer_color', '#4F46E5')) ?>">
                            </div>
                            <div class="col-md-6" id="footerGradientColorDiv">
                                <label class="form-label small">Warna Gradient Akhir</label>
                                <input type="color" name="footer_color_end" class="form-control form-control-color" value="<?= e(getSetting('footer_color_end', '#4338CA')) ?>">
                            </div>
                        </div>
                        <div class="mt-2">
                            <small class="text-muted">Preset: </small>
                            <button type="button" class="btn btn-sm btn-primary" onclick="setFooterColor('#4F46E5', '#4338CA')">Indigo</button>
                            <button type="button" class="btn btn-sm btn-info" onclick="setFooterColor('#2563EB', '#1E40AF')">Biru</button>
                            <button type="button" class="btn btn-sm btn-success" onclick="setFooterColor('#059669', '#047857')">Hijau</button>
                            <button type="button" class="btn btn-sm btn-danger" onclick="setFooterColor('#DC2626', '#B91C1C')">Merah</button>
                            <button type="button" class="btn btn-sm btn-dark" onclick="setFooterColor('#1F2937', '#111827')">Hitam</button>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi Sekolah</label>
                        <textarea name="site_description" class="form-control" rows="3"><?= e(getSetting('site_description')) ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="site_address" class="form-control" rows="3"><?= e(getSetting('site_address')) ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="site_email" class="form-control" value="<?= e(getSetting('site_email')) ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Telepon</label>
                                <input type="text" name="site_phone" class="form-control" value="<?= e(getSetting('site_phone')) ?>">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header">Media Sosial</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Facebook URL</label>
                        <input type="url" name="facebook_url" class="form-control" value="<?= e(getSetting('facebook_url')) ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Twitter URL</label>
                        <input type="url" name="twitter_url" class="form-control" value="<?= e(getSetting('twitter_url')) ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Instagram URL</label>
                        <input type="url" name="instagram_url" class="form-control" value="<?= e(getSetting('instagram_url')) ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">YouTube URL</label>
                        <input type="url" name="youtube_url" class="form-control" value="<?= e(getSetting('youtube_url')) ?>">
                    </div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header">SEO</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Meta Keywords</label>
                        <textarea name="meta_keywords" class="form-control" rows="2"><?= e(getSetting('meta_keywords')) ?></textarea>
                        <small class="text-muted">Pisahkan dengan koma</small>
                    </div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header">PPDB</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Status PPDB</label>
                        <select name="ppdb_open" class="form-select">
                            <option value="1" <?= getSetting('ppdb_open') == '1' ? 'selected' : '' ?>>Dibuka</option>
                            <option value="0" <?= getSetting('ppdb_open') == '0' ? 'selected' : '' ?>>Ditutup</option>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tanggal Mulai</label>
                                <input type="date" name="ppdb_start_date" class="form-control" value="<?= e(getSetting('ppdb_start_date')) ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tanggal Selesai</label>
                                <input type="date" name="ppdb_end_date" class="form-control" value="<?= e(getSetting('ppdb_end_date')) ?>">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card mb-3">
                <div class="card-header">Logo Sekolah</div>
                <div class="card-body">
                    <?php if (getSetting('site_logo')): ?>
                    <img src="<?= uploadUrl(getSetting('site_logo')) ?>" class="img-fluid mb-2" alt="Logo" style="max-height: 150px;">
                    <?php endif; ?>
                    <input type="file" name="site_logo" class="form-control" accept="image/*">
                    <small class="text-muted">Rekomendasi: 200x200px, PNG dengan background transparan</small>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header">Background Hero Section</div>
                <div class="card-body">
                    <?php if (getSetting('hero_background')): ?>
                    <img src="<?= uploadUrl(getSetting('hero_background')) ?>" class="img-fluid mb-2" alt="Hero Background" style="max-height: 200px;">
                    <?php endif; ?>
                    <input type="file" name="hero_background" class="form-control" accept="image/*">
                    <small class="text-muted">Foto gedung/halaman sekolah. Rekomendasi: 1920x400px, JPG/PNG</small>
                    
                    <div class="mt-3">
                        <label class="form-label">Opacity Overlay (Gelap)</label>
                        <input type="range" name="hero_overlay_opacity" class="form-range" min="0" max="100" value="<?= e(getSetting('hero_overlay_opacity', '50')) ?>" id="overlayRange">
                        <small class="text-muted">Tingkat kegelapan overlay: <span id="overlayValue"><?= e(getSetting('hero_overlay_opacity', '50')) ?>%</span></small>
                    </div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header">Background Admin Login</div>
                <div class="card-body">
                    <?php if (getSetting('admin_background')): ?>
                    <img src="<?= uploadUrl(getSetting('admin_background')) ?>" class="img-fluid mb-2" alt="Admin Background" style="max-height: 200px;">
                    <?php endif; ?>
                    <input type="file" name="admin_background" class="form-control" accept="image/*">
                    <small class="text-muted">Background halaman login admin. Rekomendasi: 1920x1080px</small>
                    
                    <div class="mt-3">
                        <label class="form-label">Opacity Overlay (Gelap)</label>
                        <input type="range" name="admin_overlay_opacity" class="form-range" min="0" max="100" value="<?= e(getSetting('admin_overlay_opacity', '60')) ?>" id="adminOverlayRange">
                        <small class="text-muted">Tingkat kegelapan: <span id="adminOverlayValue"><?= e(getSetting('admin_overlay_opacity', '60')) ?>%</span></small>
                    </div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header">Favicon</div>
                <div class="card-body">
                    <?php if (getSetting('site_favicon')): ?>
                    <img src="<?= uploadUrl(getSetting('site_favicon')) ?>" width="32" height="32" class="mb-2" alt="Favicon">
                    <?php endif; ?>
                    <input type="file" name="site_favicon" class="form-control" accept="image/*">
                    <small class="text-muted">Rekomendasi: 32x32px atau 64x64px, ICO/PNG</small>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header">Kepala Sekolah</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Kepala Sekolah</label>
                        <input type="text" name="principal_name" class="form-control" value="<?= e(getSetting('principal_name')) ?>">
                    </div>
                    
                    <?php if (getSetting('principal_photo')): ?>
                    <div class="mb-2">
                        <img src="<?= uploadUrl(getSetting('principal_photo')) ?>" class="img-fluid" alt="Foto Kepala Sekolah" style="max-height: 200px;">
                    </div>
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label class="form-label">Foto Kepala Sekolah</label>
                        <input type="file" name="principal_photo" class="form-control" accept="image/*">
                        <small class="text-muted">Rekomendasi: 400x400px, JPG/PNG</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Sambutan Kepala Sekolah</label>
                        <textarea name="principal_message" class="form-control" rows="6"><?= e(getSetting('principal_message')) ?></textarea>
                        <small class="text-muted">Pesan sambutan untuk ditampilkan di halaman utama</small>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100">
                <i class="fas fa-save"></i> Simpan Pengaturan
            </button>
        </div>
    </div>
</form>

<script>
// Toggle gradient color picker visibility
function toggleGradientPicker() {
    const navbarStyle = document.getElementById('navbarStyle').value;
    const gradientDiv = document.getElementById('gradientColorDiv');
    gradientDiv.style.display = navbarStyle === 'gradient' ? 'block' : 'none';
    
    const footerStyle = document.getElementById('footerStyle').value;
    const footerGradientDiv = document.getElementById('footerGradientColorDiv');
    footerGradientDiv.style.display = footerStyle === 'gradient' ? 'block' : 'none';
}

document.getElementById('navbarStyle').addEventListener('change', toggleGradientPicker);
document.getElementById('footerStyle').addEventListener('change', toggleGradientPicker);
toggleGradientPicker();

// Preset color functions
function setNavbarColor(color1, color2) {
    document.querySelector('input[name="navbar_color"]').value = color1;
    document.querySelector('input[name="navbar_color_end"]').value = color2;
}

function setFooterColor(color1, color2) {
    document.querySelector('input[name="footer_color"]').value = color1;
    document.querySelector('input[name="footer_color_end"]').value = color2;
}

// Overlay opacity slider
document.getElementById('overlayRange').addEventListener('input', function() {
    document.getElementById('overlayValue').textContent = this.value + '%';
});

document.getElementById('adminOverlayRange').addEventListener('input', function() {
    document.getElementById('adminOverlayValue').textContent = this.value + '%';
});
</script>

<?php require_once APP_PATH . '/views/admin/layouts/footer.php'; ?>
