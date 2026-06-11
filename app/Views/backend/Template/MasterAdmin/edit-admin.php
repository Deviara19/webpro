<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">

    <div class="row">
        <ol class="breadcrumb">
            <li><a href="#"><span class="glyphicon glyphicon-home"></span></a></li>
            <li>Master Data Admin</li>
            <li class="active">Edit Data Admin</li>
        </ol>
    </div><!--/.row-->

    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-body">

                    <h3>Edit Admin</h3>
                    <hr />

                    <form action="<?php echo base_url('admin/update-admin');?>" method="post">

                        <div class="form-group col-md-6">
                            <label>Nama Admin</label>
                            <input type="text"
                                   class="form-control"
                                   name="nama"
                                   value="<?= esc($data_admin['nama_admin']) ?>"
                                   placeholder="Masukkan Nama Admin"
                                   required="required">
                        </div>

                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <label>Username Admin</label>
                            <input type="text"
                                   class="form-control"
                                   onKeyPress="return goodchars(event,'abcdefghijklmnopqrstuvwxyz_ABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890',this)"
                                   name="username"
                                   value="<?= esc($data_admin['username_admin']) ?>"
                                   placeholder="Masukkan Username Admin"
                                   required="required">
                        </div>

                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <label>Password (Kosongkan jika tidak ingin diubah)</label>
                            <input type="password"
                                   class="form-control"
                                   name="password"
                                   placeholder="Masukkan Password Baru">
                        </div>

                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <label>Akses Level</label>

                            <select class="form-control"
                                    name="level"
                                    required="required">

                                <option value="">-- Pilih Level --</option>
                                <option value="2" <?= $data_admin['akses_level'] == '2' ? 'selected' : '' ?>>Kepala Perpustakaan</option>
                                <option value="3" <?= $data_admin['akses_level'] == '3' ? 'selected' : '' ?>>Admin Perpustakaan</option>

                            </select>
                        </div>

                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <button type="submit" class="btn btn-primary">
                                Perbaharui
                            </button>

                            <a href="<?= base_url('admin/master-data-admin') ?>" class="btn btn-default">
                                Batal
                            </a>
                        </div>

                        <div style="clear:both;"></div>

                    </form>

                </div>
            </div>
        </div>
    </div><!--/.row-->

</div>
