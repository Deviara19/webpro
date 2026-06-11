<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">

    <div class="row">
        <ol class="breadcrumb">
            <li>
                <a href="#">
                    <span class="glyphicon glyphicon-home"></span>
                </a>
            </li>
            <li>Master Data Buku</li>
            <li class="active">Input Data Buku</li>
        </ol>
    </div><!--/.row-->

    <div class="row">
        <div class="col-md-12">

            <div class="panel panel-default">
                <div class="panel-body">

                    <h3>Input Buku</h3>
                    <hr />

                    <form action="<?php echo base_url('admin/simpan-buku'); ?>" method="post" enctype="multipart/form-data">

                        <div class="form-group col-md-6">
                            <label>Judul Buku</label>
                            <input type="text" class="form-control" name="judul_buku" placeholder="Masukkan Judul Buku" required="required">
                        </div>

                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <label>Pengarang</label>
                            <input type="text" class="form-control" name="pengarang" placeholder="Masukkan Nama Pengarang" required="required">
                        </div>

                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <label>Penerbit</label>
                            <input type="text" class="form-control" name="penerbit" placeholder="Masukkan Nama Penerbit" required="required">
                        </div>

                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <label>Tahun</label>
                            <input type="text" class="form-control" name="tahun" placeholder="Masukkan Tahun" required="required">
                        </div>

                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <label>Jumlah Eksemplar</label>
                            <input type="number" class="form-control" name="jumlah_eksemplar" placeholder="Masukkan Jumlah Eksemplar" required="required">
                        </div>

                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <label>Kategori Buku</label>
                            <select class="form-control" name="kategori_buku" required="required">
                                <option value="">-- Pilih Kategori Buku --</option>

                                <?php foreach($data_kategori as $kategori){ ?>
                                    <option value="<?= $kategori['id_kategori']; ?>">
                                        <?= $kategori['nama_kategori']; ?>
                                    </option>
                                <?php } ?>

                            </select>
                        </div>

                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <label>Keterangan</label>
                            <input type="text" class="form-control" name="keterangan" placeholder="Masukkan Keterangan" required="required">
                        </div>

                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <label>Rak</label>
                            <select class="form-control" name="rak" required="required">
                                <option value="">-- Pilih Rak --</option>

                                <?php foreach($data_rak as $rak){ ?>
                                    <option value="<?= $rak['id_rak']; ?>">
                                        <?= $rak['nama_rak']; ?>
                                    </option>
                                <?php } ?>

                            </select>
                        </div>

                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <label>Cover Buku</label>
                            <input type="file" class="form-control" name="cover_buku" id="cover_buku" accept="image/png" required="required" onchange="previewImage(this)">
                            <small><i>Format file yang diizinkan : png Maksimal ukuran 1 MB</i></small>
                            <div style="margin-top: 10px;">
                                <img id="cover-preview" src="#" alt="Preview Cover" style="display: none; max-height: 400px; max-width: 100%; border: 1px solid #ddd; padding: 5px; border-radius: 4px;">
                            </div>
                        </div>

                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <label>E-Book</label>
                            <input type="file" class="form-control" name="e_book" id="e_book" accept="application/pdf" required="required" onchange="previewEbook(this)">
                            <small><i>Format file yang diizinkan : pdf Maksimal ukuran 10 MB</i></small>
                            <div style="margin-top: 10px;">
                                <iframe id="ebook-preview" src="" style="display: none; width: 100%; height: 600px; border: 1px solid #ddd; border-radius: 4px;"></iframe>
                            </div>
                        </div>

                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <button type="submit" class="btn btn-primary">
                                Simpan
                            </button>

                            <a href="<?= base_url('admin/master-buku'); ?>">
                                <button type="button" class="btn btn-danger">
                                    Batal
                                </button>
                            </a>
                        </div>

                        <div style="clear:both;"></div>

                    </form>

                </div>
            </div>

        </div>
    </div><!--/.row-->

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
    } else {
        preview.src = '#';
        preview.style.display = 'none';
    }
}

function previewEbook(input) {
    const preview = document.getElementById('ebook-preview');
    if (input.files && input.files[0]) {
        const fileUrl = URL.createObjectURL(input.files[0]);
        preview.src = fileUrl;
        preview.style.display = 'block';
    } else {
        preview.src = '';
        preview.style.display = 'none';
    }
}
</script>