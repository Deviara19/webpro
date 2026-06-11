<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="#"><span class="glyphicon glyphicon-home"></span></a></li>
            <li>Master Data Buku</li>
            <li class="active">Edit Data Buku</li>
        </ol>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-body">
                    <h3>Edit Buku</h3>
                    <hr />

                    <form action="<?= base_url('admin/update-buku'); ?>" method="post" enctype="multipart/form-data">
                        
                        <input type="hidden" name="id_buku" value="<?= $data_buku['id_buku']; ?>">

                        <div class="form-group col-md-6">
                            <label>Judul Buku</label>
                            <input type="text" class="form-control" name="judul_buku" value="<?= $data_buku['judul_buku']; ?>" required="required">
                        </div>

                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <label>Pengarang</label>
                            <input type="text" class="form-control" name="pengarang" value="<?= $data_buku['pengarang']; ?>" required="required">
                        </div>

                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <label>Penerbit</label>
                            <input type="text" class="form-control" name="penerbit" value="<?= $data_buku['penerbit']; ?>" required="required">
                        </div>

                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <label>Tahun</label>
                            <input type="text" class="form-control" name="tahun" value="<?= $data_buku['tahun']; ?>" required="required">
                        </div>

                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <label>Jumlah Eksemplar</label>
                            <input type="number" class="form-control" name="jumlah_eksemplar" value="<?= $data_buku['jumlah_eksemplar']; ?>" required="required">
                        </div>

                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <label>Kategori Buku</label>
                            <select class="form-control" name="id_kategori" required="required">
                                <?php foreach($kategori as $kat): ?>
                                    <option value="<?= $kat['id_kategori']; ?>" <?= ($data_buku['id_kategori'] == $kat['id_kategori']) ? 'selected' : ''; ?>>
                                        <?= $kat['nama_kategori']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <label>Keterangan</label>
                            <input type="text" class="form-control" name="keterangan" value="<?= $data_buku['keterangan']; ?>">
                        </div>

                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <label>Rak</label>
                            <select class="form-control" name="id_rak" required="required">
                                <?php foreach($rak as $r): ?>
                                    <option value="<?= $r['id_rak']; ?>" <?= ($data_buku['id_rak'] == $r['id_rak']) ? 'selected' : ''; ?>>
                                        <?= $r['nama_rak']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <label>Cover Buku (Kosongkan jika tidak ingin ganti)</label>
                            <input type="file" class="form-control" name="cover_buku" id="cover_buku" accept="image/png" onchange="previewImage(this)">
                            <p>File saat ini: <?= $data_buku['cover_buku']; ?></p>
                            <div style="margin-top: 10px;">
                                <?php if (!empty($data_buku['cover_buku']) && file_exists('Assets/CoverBuku/' . $data_buku['cover_buku'])) : ?>
                                    <img id="cover-preview" src="/Assets/CoverBuku/<?= $data_buku['cover_buku']; ?>" alt="Preview Cover" style="max-height: 400px; max-width: 100%; border: 1px solid #ddd; padding: 5px; border-radius: 4px;">
                                <?php else : ?>
                                    <img id="cover-preview" src="#" alt="Preview Cover" style="display: none; max-height: 400px; max-width: 100%; border: 1px solid #ddd; padding: 5px; border-radius: 4px;">
                                <?php endif; ?>
                            </div>
                        </div>

                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <label>E-Book (Kosongkan jika tidak ingin ganti)</label>
                            <input type="file" class="form-control" name="e_book" id="e_book" accept="application/pdf" onchange="previewEbook(this)">
                            <p>File saat ini: <?= $data_buku['e_book']; ?></p>
                            <div style="margin-top: 10px;">
                                <?php if (!empty($data_buku['e_book']) && file_exists('Assets/E-Book/' . $data_buku['e_book'])) : ?>
                                    <iframe id="ebook-preview" src="/Assets/E-Book/<?= $data_buku['e_book']; ?>" style="width: 100%; height: 600px; border: 1px solid #ddd; border-radius: 4px;"></iframe>
                                <?php else : ?>
                                    <iframe id="ebook-preview" src="" style="display: none; width: 100%; height: 600px; border: 1px solid #ddd; border-radius: 4px;"></iframe>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="<?= base_url('admin/master-buku'); ?>" class="btn btn-danger">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
function previewImage(input) {
    const preview = document.getElementById('cover-preview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        }
        reader.readAsDataURL(input.files[0]);
    }
}

function previewEbook(input) {
    const preview = document.getElementById('ebook-preview');
    if (input.files && input.files[0]) {
        const fileUrl = URL.createObjectURL(input.files[0]);
        preview.src = fileUrl;
        preview.style.display = 'block';
    }
}
</script>