<?php

namespace App\Controllers;
use App\Models\M_Admin;
use App\Models\M_Anggota;
use App\Models\M_Rak;
use App\Models\M_Kategori;
use App\Models\M_Buku;
use App\Models\M_Peminjaman;

use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\Label\LabelAlignment;
use Endroid\QrCode\Label\Font\NotoSans;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;

class Admin extends BaseController
{
    public function login()
    {
        return view('backend/Template/Login/login');
    }

    public function dashboard()
{
    if(session()->get('ses_id') == "" || session()->get('ses_user') == "" || session()->get('ses_level') == ""){
        session()->setFlashdata('error','Silakan login terlebih dahulu!');
        ?>
        <script>
            document.location = "<?= base_url('admin/login-admin');?>";
        </script>
        <?php
    } else {
        echo view('backend/Template/header');
        echo view('backend/Template/sidebar');
        echo view('backend/Template/Login/dashboard_admin');
        echo view('backend/Template/footer');
    }
}

    public function autentikasi(){
    $modelAdmin = new M_Admin; // proses inisiasi model
    $username = $this->request->getPost('username');
    $password = $this->request->getPost('password');

    $cekUsername = $modelAdmin->getDataAdmin([
        'username_admin' => $username,
        'is_delete_admin' => '0'
    ])->getNumRows();

    if($cekUsername == 0){
        session()->setFlashdata('error','Username Tidak Ditemukan!');
        return redirect()->to(base_url('admin/login-admin'));
    } else {
        $dataUser = $modelAdmin->getDataAdmin([
            'username_admin' => $username,
            'is_delete_admin' => '0'
        ])->getRowArray();

        $passwordUser = $dataUser['password_admin'];

        $verifikasiPassword = password_verify($password, $passwordUser);

        if(!$verifikasiPassword){
            session()->setFlashdata('error','Password Tidak Sesuai!');
            return redirect()->to(base_url('admin/login-admin'));
        } else {
            $dataSession = [
                'ses_id'   => $dataUser['id_admin'],
                'ses_user' => $dataUser['nama_admin'],
                'ses_level'=> $dataUser['akses_level']
            ];

            session()->set($dataSession);
            session()->setFlashdata('success','Login Berhasil!');
            ?>
            <script>
                document.location = "<?= base_url('admin/dashboard-admin');?>";
            </script>
            <?php
        }
    }
}
public function logout(){
    session()->remove('ses_id');
    session()->remove('ses_user');
    session()->remove('ses_level');
    session()->setFlashdata('info', 'Anda keluar dari sistem!');
    ?>
    <script>
        document.location = "<?= base_url('admin/login-admin');?>";
    </script>
    <?php
}
public function input_data_admin(){
    if(session()->get('ses_id')=="" or session()->get('ses_user')=="" or session()->get('ses_level')==""){
        session()->setFlashdata('error', 'Silakan login terlebih dahulu!');
        ?>
        <script>
            document.location = "<?= base_url('admin/login-admin');?>";
        </script>
        <?php
    }
    else{
        echo view('backend/Template/header');
        echo view('backend/Template/sidebar');
        echo view('backend/Template/MasterAdmin/input-admin');
        echo view('backend/Template/footer');
    }
}

public function simpan_data_admin(){
    if(session()->get('ses_id')=="" or session()->get('ses_user')=="" or session()->get('ses_level')==""){
        session()->setFlashdata('error', 'Silakan login terlebih dahulu!');
        ?>
        <script>
            document.location = "<?= base_url('admin/login-admin');?>";
        </script>
        <?php
    }
    else{
        $modelAdmin = new M_Admin; // inisiasi

        $nama = $this->request->getPost('nama');
        $username = $this->request->getPost('username');
        $level = $this->request->getPost('level');

        $cekUname = $modelAdmin->getDataAdmin(['username_admin' => $username])->getNumRows();
        if($cekUname > 0){
            session()->setFlashdata('error', 'Username sudah digunakan!!');
            ?>
            <script>
                history.go(-1);
            </script>
            <?php
        }
        else{
            $hasil = $modelAdmin->autoNumber()->getRowArray();
        if(!$hasil){
            $id = "ADM001";
        }
        else{
            $kode = $hasil['id_admin'];
            $noUrut = (int) substr($kode, -3);
            $noUrut++;
            $id = "ADM".sprintf("%03s", $noUrut);
        }

        $dataSimpan = [
            'id_admin'       => $id,
            'nama_admin'     => $nama,
            'username_admin' => $username,
            'password_admin' => password_hash('pass_admin', PASSWORD_DEFAULT),
            'akses_level'    => $level,
            'is_delete_admin'=> '0',
            'created_at'     => date('Y-m-d H:i:s'),
            'updated_at'     => date('Y-m-d H:i:s')
        ];

        $modelAdmin->saveDataAdmin($dataSimpan);
        session()->setFlashdata('success', 'Data Admin Berhasil Ditambahkan!!');
        ?>
        <script>
            document.location = "<?= base_url('admin/master-data-admin');?>";
        </script>
        <?php
    
        }
    }
}
public function master_data_admin(){
    if(session()->get('ses_id')=="" or session()->get('ses_user')=="" or session()->get('ses_level')==""){
        session()->setFlashdata('error', 'Silakan login terlebih dahulu!');
        ?>
        <script>
            document.location = "<?= base_url('admin/login-admin');?>";
        </script>
        <?php
    }
    else{
        $modelAdmin = new M_Admin; // inisiasi

        $uri = service('uri');
        $pages = $uri->getSegment(2);
        $dataUser = $modelAdmin->getDataAdmin(['is_delete_admin' => '0', 'akses_level !=' => '1'])->getResultArray();

        $data['pages'] = $pages;
        $data['data_user'] = $dataUser;

        echo view('backend/Template/header', $data);
        echo view('backend/Template/sidebar', $data);
        echo view('backend/Template/MasterAdmin/master-data-admin', $data);
        echo view('backend/Template/footer', $data);
    }
}

public function edit_data_admin($idEdit)
{
    if(session()->get('ses_id')=="" or session()->get('ses_user')=="" or session()->get('ses_level')==""){
        session()->setFlashdata('error','Silakan login terlebih dahulu!');
        return redirect()->to(base_url('admin/login-admin'));
    }
    else{
        $modelAdmin = new M_Admin;

        $dataAdmin = $modelAdmin->getDataAdmin([
            'sha1(id_admin)' => $idEdit
        ])->getRowArray();

        session()->set(['idUpdateAdmin' => $dataAdmin['id_admin']]);

        $uri = service('uri');
        $page = $uri->getSegment(2);

        $data['page'] = $page;
        $data['web_title'] = "Edit Data Admin";
        $data['data_admin'] = $dataAdmin;

        echo view('backend/Template/header', $data);
        echo view('backend/Template/sidebar', $data);
        echo view('backend/Template/MasterAdmin/edit-admin', $data);
        echo view('backend/Template/footer', $data);
    }
}

public function update_data_admin()
{
    $modelAdmin = new M_Admin;
    $idUpdate = session()->get('idUpdateAdmin');

    $nama = $this->request->getPost('nama');
    $username = $this->request->getPost('username');
    $level = $this->request->getPost('level');
    $password = $this->request->getPost('password');

    if($nama=="" or $username=="" or $level==""){
        session()->setFlashdata('error','Isian tidak boleh kosong!!');
        return redirect()->to(base_url('admin/master-data-admin'));
    }
    else{
        // Cek apakah username sudah digunakan oleh user lain
        $cekUname = $modelAdmin->getDataAdmin([
            'username_admin' => $username,
            'id_admin !=' => $idUpdate
        ])->getNumRows();

        if($cekUname > 0){
            session()->setFlashdata('error', 'Username sudah digunakan!!');
            return redirect()->to(base_url('admin/master-data-admin'));
        }
        else{
            $dataUpdate = [
                'nama_admin'     => $nama,
                'username_admin' => $username,
                'akses_level'    => $level,
                'updated_at'     => date("Y-m-d H:i:s")
            ];

            if($password != ""){
                $dataUpdate['password_admin'] = password_hash($password, PASSWORD_DEFAULT);
            }

            $whereUpdate = ['id_admin' => $idUpdate];
            $modelAdmin->updateDataAdmin($dataUpdate, $whereUpdate);

            session()->remove('idUpdateAdmin');
            session()->setFlashdata('success', 'Data Admin Berhasil Diperbaharui!');
            return redirect()->to(base_url('admin/master-data-admin'));
        }
    }
}

public function hapus_data_admin($idHapus)
{
    $modelAdmin = new M_Admin;

    $dataUpdate = [
        'is_delete_admin' => '1',
        'updated_at' => date("Y-m-d H:i:s")
    ];

    $whereUpdate = ['sha1(id_admin)' => $idHapus];
    $modelAdmin->updateDataAdmin($dataUpdate, $whereUpdate);

    session()->setFlashdata('success', 'Data Admin Berhasil Dihapus!');
    return redirect()->to(base_url('admin/master-data-admin'));
}

public function master_data_anggota()
    {
        if(session()->get('ses_id')=="" or session()->get('ses_user')=="" or session()->get('ses_level')==""){
            session()->setFlashdata('error','Silakan login terlebih dahulu!');
            ?>
            <script>
                document.location = "<?= base_url('admin/login-admin');?>";
            </script>
            <?php
        }
        else{
            $modelAnggota = new M_Anggota;

            $uri = service('uri');
            $pages = $uri->getSegment(2);

            $dataAnggota = $modelAnggota->getDataAnggota([
                'is_delete_anggota' => '0'
            ])->getResultArray();

            $data['pages'] = $pages;
            $data['data_anggota'] = $dataAnggota;

            echo view('backend/Template/header', $data);
            echo view('backend/Template/sidebar', $data);
            echo view('backend/Template/MasterAnggota/master-data-anggota', $data);
            echo view('backend/Template/footer', $data);
        }
    }
public function input_data_anggota()
    {
        if(session()->get('ses_id')=="" or session()->get('ses_user')=="" or session()->get('ses_level')==""){
            session()->setFlashdata('error','Silakan login terlebih dahulu!');
            ?>
            <script>
                document.location = "<?= base_url('admin/login-admin');?>";
            </script>
            <?php
        }
        else{
            echo view('backend/Template/header');
            echo view('backend/Template/sidebar');
            echo view('backend/Template/MasterAnggota/input-anggota');
            echo view('backend/Template/footer');
        }
    }
public function simpan_data_anggota()
    {
        if(session()->get('ses_id')=="" or session()->get('ses_user')=="" or session()->get('ses_level')==""){
            session()->setFlashdata('error','Silakan login terlebih dahulu!');
            ?>
            <script>
                document.location = "<?= base_url('admin/login-admin');?>";
            </script>
            <?php
        }
        else{
            $modelAnggota = new M_Anggota;

            $nama = $this->request->getPost('nama');
            $jenisKelamin = $this->request->getPost('jenis_kelamin');
            $noTlp = $this->request->getPost('no_tlp');
            $alamat = $this->request->getPost('alamat');
            $email = $this->request->getPost('email');

            if($nama=="" or $jenisKelamin=="" or $noTlp=="" or $alamat=="" or $email==""){
                session()->setFlashdata('error','Isian tidak boleh kosong!!');
                ?>
                <script>
                    history.go(-1);
                </script>
                <?php
            }
            else{
                $cekEmail = $modelAnggota->getDataAnggota([
                    'email' => $email
                ])->getNumRows();

                if($cekEmail > 0){
                    session()->setFlashdata('error','Email sudah digunakan!!');
                    ?>
                    <script>
                        history.go(-1);
                    </script>
                    <?php
                }
                else{
                    $hasil = $modelAnggota->autoNumber()->getRowArray();

                    if(!$hasil){
                        $id = "AGT001";
                    }
                    else{
                        $kode = $hasil['id_anggota'];
                        $noUrut = (int) substr($kode, -3);
                        $noUrut++;
                        $id = "AGT".sprintf("%03s", $noUrut);
                    }

                    $dataSimpan = [
                        'id_anggota' => $id,
                        'nama_anggota' => $nama,
                        'jenis_kelamin' => $jenisKelamin,
                        'no_tlp' => $noTlp,
                        'alamat' => $alamat,
                        'email' => $email,
                        'password_anggota' => password_hash('pass_anggota', PASSWORD_DEFAULT),
                        'is_delete_anggota' => '0',
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s')
                    ];

                    $modelAnggota->saveDataAnggota($dataSimpan);

                    session()->setFlashdata('success', 'Data Anggota Berhasil Ditambahkan!!');
                    ?>
                    <script>
                        document.location = "<?= base_url('admin/master-data-anggota');?>";
                    </script>
                    <?php
                }
            }
        }
    }
public function edit_data_anggota()
    {
        if(session()->get('ses_id')=="" or session()->get('ses_user')=="" or session()->get('ses_level')==""){
            session()->setFlashdata('error','Silakan login terlebih dahulu!');
            ?>
            <script>
                document.location = "<?= base_url('admin/login-admin');?>";
            </script>
            <?php
        }
        else{
            $uri = service('uri');
            $idEdit = $uri->getSegment(3);

            $modelAnggota = new M_Anggota;

            $dataAnggota = $modelAnggota->getDataAnggota([
                'sha1(id_anggota)' => $idEdit
            ])->getRowArray();

            session()->set(['idUpdateAnggota' => $dataAnggota['id_anggota']]);

            $page = $uri->getSegment(2);

            $data['page'] = $page;
            $data['web_title'] = "Edit Data Anggota";
            $data['data_anggota'] = $dataAnggota;

            echo view('backend/Template/header', $data);
            echo view('backend/Template/sidebar', $data);
            echo view('backend/Template/MasterAnggota/edit-anggota', $data);
            echo view('backend/Template/footer', $data);
        }
    }
public function update_data_anggota()
    {
        $modelAnggota = new M_Anggota;

        $idUpdate = session()->get('idUpdateAnggota');

        $nama = $this->request->getPost('nama');
        $jenisKelamin = $this->request->getPost('jenis_kelamin');
        $noTlp = $this->request->getPost('no_tlp');
        $alamat = $this->request->getPost('alamat');
        $email = $this->request->getPost('email');

        if($nama=="" or $jenisKelamin=="" or $noTlp=="" or $alamat=="" or $email==""){
            session()->setFlashdata('error','Isian tidak boleh kosong!!');
            ?>
            <script>
                history.go(-1);
            </script>
            <?php
        }
        else{
            $dataUpdate = [
                'nama_anggota' => $nama,
                'jenis_kelamin' => $jenisKelamin,
                'no_tlp' => $noTlp,
                'alamat' => $alamat,
                'email' => $email,
                'updated_at' => date("Y-m-d H:i:s")
            ];

            $whereUpdate = ['id_anggota' => $idUpdate];

            $modelAnggota->updateDataAnggota($dataUpdate, $whereUpdate);

            session()->remove('idUpdateAnggota');

            session()->setFlashdata('success', 'Data Anggota Berhasil Diperbaharui!');
            ?>
            <script>
                document.location = "<?= base_url('admin/master-data-anggota');?>";
            </script>
            <?php
        }
    }
public function hapus_data_anggota()
    {
        $modelAnggota = new M_Anggota;

        $uri = service('uri');
        $idHapus = $uri->getSegment(3);

        $dataUpdate = [
            'is_delete_anggota' => '1',
            'updated_at' => date("Y-m-d H:i:s")
        ];

        $whereUpdate = ['sha1(id_anggota)' => $idHapus];

        $modelAnggota->updateDataAnggota($dataUpdate, $whereUpdate);

        session()->setFlashdata('success', 'Data Anggota Berhasil Dihapus!');
        ?>
        <script>
            document.location = "<?= base_url('admin/master-data-anggota');?>";
        </script>
        <?php
    }

    public function master_data_rak()
{
    if(session()->get('ses_id')=="" or session()->get('ses_user')=="" or session()->get('ses_level')==""){
        session()->setFlashdata('error','Silakan login terlebih dahulu!');
        ?>
        <script>
            document.location = "<?= base_url('admin/login-admin');?>";
        </script>
        <?php
    }
    else{
        $modelRak = new M_Rak;

        $uri = service('uri');
        $pages = $uri->getSegment(2);

        $dataRak = $modelRak->getDataRak([
            'is_delete_rak' => '0'
        ])->getResultArray();

        $data['pages'] = $pages;
        $data['data_rak'] = $dataRak;

        echo view('backend/Template/header', $data);
        echo view('backend/Template/sidebar', $data);
        echo view('backend/Template/MasterRak/master-data-rak', $data);
        echo view('backend/Template/footer', $data);
    }
}

public function input_data_rak()
{
    if(session()->get('ses_id')=="" or session()->get('ses_user')=="" or session()->get('ses_level')==""){
        session()->setFlashdata('error','Silakan login terlebih dahulu!');
        ?>
        <script>
            document.location = "<?= base_url('admin/login-admin');?>";
        </script>
        <?php
    }
    else{
        echo view('backend/Template/header');
        echo view('backend/Template/sidebar');
        echo view('backend/Template/MasterRak/input-rak');
        echo view('backend/Template/footer');
    }
}

public function simpan_data_rak()
{
    if(session()->get('ses_id')=="" or session()->get('ses_user')=="" or session()->get('ses_level')==""){
        session()->setFlashdata('error','Silakan login terlebih dahulu!');
        ?>
        <script>
            document.location = "<?= base_url('admin/login-admin');?>";
        </script>
        <?php
    }
    else{
        $modelRak = new M_Rak;
        $namaRak = $this->request->getPost('nama_rak');

        if($namaRak == ""){
            session()->setFlashdata('error','Nama Rak tidak boleh kosong!!');
            ?>
            <script>history.go(-1);</script>
            <?php
        }
        else{
            // Auto Number ID Rak (Contoh: RAK001)
            $hasil = $modelRak->autoNumber()->getRowArray();
            $id = (!$hasil) ? "RAK001" : "RAK".sprintf("%03s", (int)substr($hasil['id_rak'], -3) + 1);

            $dataSimpan = [
                'id_rak' => $id,
                'nama_rak' => $namaRak,
                'is_delete_rak' => '0',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];

            $modelRak->saveDataRak($dataSimpan);

            session()->setFlashdata('success', 'Data Rak Berhasil Ditambahkan!!');
            ?>
            <script>document.location = "<?= base_url('admin/master-data-rak');?>";</script>
            <?php
        }
    }
}

public function edit_data_rak()
{
    if(session()->get('ses_id')=="" or session()->get('ses_user')=="" or session()->get('ses_level')==""){
        // ... (login check sama seperti di atas)
    }
    else{
        $uri = service('uri');
        $idEdit = $uri->getSegment(3);
        $modelRak = new M_Rak;

        $dataRak = $modelRak->getDataRak(['sha1(id_rak)' => $idEdit])->getRowArray();
        session()->set(['idUpdateRak' => $dataRak['id_rak']]);

        $data['data_rak'] = $dataRak;
        echo view('backend/Template/header', $data);
        echo view('backend/Template/sidebar', $data);
        echo view('backend/Template/MasterRak/edit-rak', $data);
        echo view('backend/Template/footer', $data);
    }
}

public function update_data_rak()
{
    $modelRak = new M_Rak;
    $idUpdate = session()->get('idUpdateRak');
    $namaRak = $this->request->getPost('nama_rak');

    if($namaRak == ""){
        session()->setFlashdata('error','Nama Rak tidak boleh kosong!!');
        echo "<script>history.go(-1);</script>";
    }
    else{
        $dataUpdate = [
            'nama_rak' => $namaRak,
            'updated_at' => date("Y-m-d H:i:s")
        ];
        $modelRak->updateDataRak($dataUpdate, ['id_rak' => $idUpdate]);
        session()->remove('idUpdateRak');
        session()->setFlashdata('success', 'Data Rak Berhasil Diperbaharui!');
        echo "<script>document.location = '".base_url('admin/master-data-rak')."';</script>";
    }
}

public function hapus_data_rak()
{
    $modelRak = new M_Rak;
    $idHapus = service('uri')->getSegment(3);

    $dataUpdate = [
        'is_delete_rak' => '1',
        'updated_at' => date("Y-m-d H:i:s")
    ];

    $modelRak->updateDataRak($dataUpdate, ['sha1(id_rak)' => $idHapus]);

    session()->setFlashdata('success', 'Data Rak Berhasil Dihapus!');
    echo "<script>document.location = '".base_url('admin/master-data-rak')."';</script>";
}
// 1. Menampilkan Data Kategori
    public function master_data_kategori()
    {
        $modelKategori = new M_Kategori;
        $data['data_kategori'] = $modelKategori->getDataKategori(['is_delete_kategori' => '0'])->getResultArray();
        
        echo view('backend/Template/header', $data);
        echo view('backend/Template/sidebar', $data);
        echo view('backend/Template/MasterKategori/master-data-kategori', $data);
        echo view('backend/Template/footer', $data);
    }

    // 2. Halaman Input
    public function input_data_kategori()
    {
        echo view('backend/Template/header');
        echo view('backend/Template/sidebar');
        echo view('backend/Template/MasterKategori/input-kategori');
        echo view('backend/Template/footer');
    }

    // 3. Simpan Data
    public function simpan_data_kategori()
    {
        $modelKategori = new M_Kategori;
        $namaKategori = $this->request->getPost('nama_kategori');

        // Auto Number (Contoh: KAT001)
        $hasil = $modelKategori->autoNumber()->getRowArray();
        $id = (!$hasil) ? "KAT001" : "KAT".sprintf("%03s", (int)substr($hasil['id_kategori'], -3) + 1);

        $dataSimpan = [
            'id_kategori' => $id,
            'nama_kategori' => $namaKategori,
            'is_delete_kategori' => '0',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $modelKategori->saveDataKategori($dataSimpan);
        session()->setFlashdata('success', 'Data Kategori Berhasil Ditambahkan!');
        return redirect()->to(base_url('admin/master-data-kategori'));
    }

    public function edit_data_kategori($id_sha1)
    {
        $modelKategori = new M_Kategori;
        $data['data_kategori'] = $modelKategori->getDataKategori(['sha1(id_kategori)' => $id_sha1])->getRowArray();
        
        session()->set(['idUpdateKategori' => $data['data_kategori']['id_kategori']]);

        echo view('backend/Template/header', $data);
        echo view('backend/Template/sidebar', $data);
        echo view('backend/Template/MasterKategori/edit-kategori', $data);
        echo view('backend/Template/footer', $data);
    }

    // 5. Update Data
    public function update_data_kategori()
    {
        $modelKategori = new M_Kategori;
        $idUpdate = session()->get('idUpdateKategori');

        $dataUpdate = [
            'nama_kategori' => $this->request->getPost('nama_kategori'),
            'updated_at' => date("Y-m-d H:i:s")
        ];

        $modelKategori->updateDataKategori($dataUpdate, ['id_kategori' => $idUpdate]);
        session()->remove('idUpdateKategori');
        
        session()->setFlashdata('success', 'Data Kategori Berhasil Diperbaharui!');
        return redirect()->to(base_url('admin/master-data-kategori'));
    }

    public function hapus_data_kategori($id_sha1)
    {
        $modelKategori = new M_Kategori;
        $dataUpdate = [
            'is_delete_kategori' => '1',
            'updated_at' => date("Y-m-d H:i:s")
        ];

        $modelKategori->updateDataKategori($dataUpdate, ['sha1(id_kategori)' => $id_sha1]);

        session()->setFlashdata('success', 'Data Kategori Berhasil Dihapus!');
        return redirect()->to(base_url('admin/master-data-kategori'));
    }
   
    public function master_buku()
    {
        $modelBuku = new M_Buku;

        $dataBuku = $modelBuku->getDataBukuJoin([
            'tbl_buku.is_delete_buku' => '0'
        ])->getResultArray();

        $uri = service('uri');
        $page = $uri->getSegment(2);

        $data['page'] = $page;
        $data['web_title'] = "Master Data Buku";
        $data['dataBuku'] = $dataBuku;

        echo view('backend/Template/header', $data);
        echo view('backend/Template/sidebar', $data);
        echo view('backend/Template/MasterBuku/master-data-buku', $data);
        echo view('backend/Template/footer', $data);
    }
    public function input_buku()
{
    $modelKategori = new M_Kategori;
    $modelRak = new M_Rak;

    $uri = service('uri');
    $page = $uri->getSegment(2);

    $data['page'] = $page;
    $data['web_title'] = "Input Data Buku";

    $data['data_kategori'] = $modelKategori->getDataKategori([
        'is_delete_kategori' => '0'
    ])->getResultArray();

    $data['data_rak'] = $modelRak->getDataRak([
        'is_delete_rak' => '0'
    ])->getResultArray();

    echo view('backend/Template/header', $data);
    echo view('backend/Template/sidebar', $data);
    echo view('backend/Template/MasterBuku/input-buku', $data);
    echo view('backend/Template/footer', $data);
}
public function simpan_buku()
{
    $modelBuku = new M_Buku;

    $judulBuku = $this->request->getPost('judul_buku');
    $pengarang = $this->request->getPost('pengarang');
    $penerbit = $this->request->getPost('penerbit');
    $tahun = $this->request->getPost('tahun');
    $jumlahEksemplar = $this->request->getPost('jumlah_eksemplar');
    $kategoriBuku = $this->request->getPost('kategori_buku');
    $keterangan = $this->request->getPost('keterangan');
    $rak = $this->request->getPost('rak');

    if(!$this->validate([
        'cover_buku' => 'uploaded[cover_buku]|max_size[cover_buku,1024]|ext_in[cover_buku,jpg,jpeg,png]',
    ])){
        session()->setFlashdata(
            'error',
            'Format file yang diizinkan : jpg, jpeg, png dengan maksimal ukuran 1 MB'
        );

        return redirect()->to('/admin/input-buku')->withInput();
    }

    if(!$this->validate([
        'e_book' => 'uploaded[e_book]|max_size[e_book,10240]|ext_in[e_book,pdf]',
    ])){
        session()->setFlashdata(
            'error',
            'Format file yang diizinkan : pdf dengan maksimal ukuran 10 MB'
        );

        return redirect()->to('/admin/input-buku')->withInput();
    }

    $coverBuku = $this->request->getFile('cover_buku');
    $ext1 = $coverBuku->getClientExtension();
    $namaFile1 = "Cover-Buku-".date("ymdHis").".".$ext1;
    $coverBuku->move('Assets/CoverBuku', $namaFile1);

    $eBook = $this->request->getFile('e_book');
    $ext2 = $eBook->getClientExtension();
    $namaFile2 = "E-Book-".date("ymdHis").".".$ext2;
    $eBook->move('Assets/E-Book', $namaFile2);

    $hasil = $modelBuku->autoNumber()->getRowArray();

    if(!$hasil){
        $id = "BUK001";
    }
    else{
        $kode = $hasil['id_buku'];
        $noUrut = (int) substr($kode, -3);
        $noUrut++;
        $id = "BUK".sprintf("%03s", $noUrut);
    }

    $dataSimpan = [
        'id_buku' => $id,
        'judul_buku' => ucwords($judulBuku),
        'pengarang' => ucwords($pengarang),
        'penerbit' => ucwords($penerbit),
        'tahun' => $tahun,
        'jumlah_eksemplar' => $jumlahEksemplar,
        'id_kategori' => $kategoriBuku,
        'keterangan' => $keterangan,
        'id_rak' => $rak,
        'cover_buku' => $namaFile1,
        'e_book' => $namaFile2,
        'is_delete_buku' => '0',
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
    ];

    $modelBuku->saveDataBuku($dataSimpan);

    session()->setFlashdata(
        'success',
        'Data Buku Berhasil Ditambahkan!!'
    );

    ?>
    <script>
        document.location = "<?= base_url('admin/master-buku');?>";
    </script>
    <?php
}
public function edit_buku($idEdit)
{
    if(session()->get('ses_id')=="" or session()->get('ses_user')=="" or session()->get('ses_level')==""){
        session()->setFlashdata('error','Silakan login terlebih dahulu!');
        return redirect()->to(base_url('admin/login-admin'));
    }
    else{
        $modelBuku = new M_Buku;
        $modelKategori = new M_Kategori;
        $modelRak = new M_Rak;

        $dataBuku = $modelBuku->getDataBuku([
            'sha1(id_buku)' => $idEdit
        ])->getRowArray();

        if (!$dataBuku) {
            session()->setFlashdata('error', 'Data Buku tidak ditemukan!');
            return redirect()->to(base_url('admin/master-buku'));
        }

        session()->set(['idUpdateBuku' => $dataBuku['id_buku']]);

        $uri = service('uri');
        $page = $uri->getSegment(2);

        $data['page'] = $page;
        $data['web_title'] = "Edit Data Buku";
        $data['data_buku'] = $dataBuku;

        $data['data_kategori'] = $modelKategori->getDataKategori([
            'is_delete_kategori' => '0'
        ])->getResultArray();
        $data['kategori'] = $data['data_kategori'];

        $data['data_rak'] = $modelRak->getDataRak([
            'is_delete_rak' => '0'
        ])->getResultArray();
        $data['rak'] = $data['data_rak'];

        echo view('backend/Template/header', $data);
        echo view('backend/Template/sidebar', $data);
        echo view('backend/Template/MasterBuku/edit-buku', $data);
        echo view('backend/Template/footer', $data);
    }
}

public function update_buku()
{
    if(session()->get('ses_id')=="" or session()->get('ses_user')=="" or session()->get('ses_level')==""){
        session()->setFlashdata('error','Silakan login terlebih dahulu!');
        return redirect()->to(base_url('admin/login-admin'));
    }

    $modelBuku = new M_Buku;
    $idUpdate = session()->get('idUpdateBuku');

    $dataBuku = $modelBuku->getDataBuku(['id_buku' => $idUpdate])->getRowArray();
    if (!$dataBuku) {
        session()->setFlashdata('error', 'Data Buku tidak ditemukan!');
        return redirect()->to(base_url('admin/master-buku'));
    }

    $judulBuku = $this->request->getPost('judul_buku');
    $pengarang = $this->request->getPost('pengarang');
    $penerbit = $this->request->getPost('penerbit');
    $tahun = $this->request->getPost('tahun');
    $jumlahEksemplar = $this->request->getPost('jumlah_eksemplar');
    $kategoriBuku = $this->request->getPost('kategori_buku') ?? $this->request->getPost('id_kategori');
    $keterangan = $this->request->getPost('keterangan');
    $rak = $this->request->getPost('rak') ?? $this->request->getPost('id_rak');

    $dataUpdate = [
        'judul_buku' => ucwords($judulBuku),
        'pengarang' => ucwords($pengarang),
        'penerbit' => ucwords($penerbit),
        'tahun' => $tahun,
        'jumlah_eksemplar' => $jumlahEksemplar,
        'id_kategori' => $kategoriBuku,
        'keterangan' => $keterangan,
        'id_rak' => $rak,
        'updated_at' => date('Y-m-d H:i:s')
    ];

    
    $coverBuku = $this->request->getFile('cover_buku');
    if ($coverBuku && $coverBuku->isValid() && !$coverBuku->hasMoved()) {
        if(!$this->validate([
            'cover_buku' => 'uploaded[cover_buku]|max_size[cover_buku,1024]|ext_in[cover_buku,jpg,jpeg,png]',
        ])){
            session()->setFlashdata('error', 'Format file yang diizinkan : jpg, jpeg, png dengan maksimal ukuran 1 MB');
            return redirect()->to(base_url('admin/master-buku'));
        }

        if (file_exists('Assets/CoverBuku/' . $dataBuku['cover_buku'])) {
            unlink('Assets/CoverBuku/' . $dataBuku['cover_buku']);
        }

        $ext1 = $coverBuku->getClientExtension();
        $namaFile1 = "Cover-Buku-".date("ymdHis").".".$ext1;
        $coverBuku->move('Assets/CoverBuku', $namaFile1);
        $dataUpdate['cover_buku'] = $namaFile1;
    }

    
    $eBook = $this->request->getFile('e_book');
    if ($eBook && $eBook->isValid() && !$eBook->hasMoved()) {
        if(!$this->validate([
            'e_book' => 'uploaded[e_book]|max_size[e_book,10240]|ext_in[e_book,pdf]',
        ])){
            session()->setFlashdata('error', 'Format file yang diizinkan : pdf dengan maksimal ukuran 10 MB');
            return redirect()->to(base_url('admin/master-buku'));
        }

        
        if (file_exists('Assets/E-Book/' . $dataBuku['e_book'])) {
            unlink('Assets/E-Book/' . $dataBuku['e_book']);
        }

        $ext2 = $eBook->getClientExtension();
        $namaFile2 = "E-Book-".date("ymdHis").".".$ext2;
        $eBook->move('Assets/E-Book', $namaFile2);
        $dataUpdate['e_book'] = $namaFile2;
    }

    $whereUpdate = ['id_buku' => $idUpdate];
    $modelBuku->updateDataBuku($dataUpdate, $whereUpdate);

    session()->remove('idUpdateBuku');
    session()->setFlashdata('success', 'Data Buku Berhasil Diperbaharui!');
    return redirect()->to(base_url('admin/master-buku'));
}

public function hapus_buku()
{
    $modelBuku = new M_Buku;

    $uri = service('uri');
    $idHapus = $uri->getSegment(3);

    $dataHapus = $modelBuku->getDataBuku(['sha1(id_buku)' => $idHapus])->getRowArray();

    if ($dataHapus) {
        if (file_exists('Assets/CoverBuku/' . $dataHapus['cover_buku'])) {
            unlink('Assets/CoverBuku/' . $dataHapus['cover_buku']); 
        }
        if (file_exists('Assets/E-Book/' . $dataHapus['e_book'])) {
            unlink('Assets/E-Book/' . $dataHapus['e_book']); // 
        }
        $modelBuku->hapusDataBuku(['sha1(id_buku)' => $idHapus]);
        session()->setFlashdata('success', 'Data Buku Berhasil Dihapus!');
    } else {
        session()->setFlashdata('error', 'Data Buku tidak ditemukan!');
    }

    ?>
    <script>
        document.location = "<?= base_url('admin/master-buku'); ?>";
    </script>
    <?php
}
    public function peminjaman_step1()
    {
        $uri = service('uri');
        $page = $uri->getSegment(2);
        $data['page'] = $page;
        $data['web_title'] = "Transaksi Peminjaman";
        echo view('backend/Template/header', $data);
        echo view('backend/Template/sidebar', $data);
        echo view('backend/Template/Transaksi/peminjaman-step-1', $data);
        echo view('backend/Template/footer', $data);
}
public function peminjaman_step2()
{
    $modelAnggota = new M_Anggota;
    $modelBuku = new M_Buku;
    $modelPeminjaman = new M_Peminjaman;

    $uri = service('uri');
    $page = $uri->getSegment(2);

    if($this->request->getPost('id_anggota')){
        $idAnggota = $this->request->getPost('id_anggota');
        session()->set(['idAgt' => $idAnggota]);
    }
    else{
        $idAnggota = session()->get('idAgt');
    }

    $cekPeminjaman = $modelPeminjaman->getDataPeminjaman([
        'id_anggota' => $idAnggota,
        'status_transaksi' => "Berjalan"
    ])->getNumRows();

    if($cekPeminjaman > 0){
        session()->setFlashdata('error',
        'Transaksi Tidak Dapat Dilakukan, Masih Ada Transaksi Peminjaman yang Belum Diselesaikan!!');
?>
<script>
    history.go(-1);
</script>
<?php
    }
    else{
        $dataAnggota = $modelAnggota->getDataAnggota([
            'id_anggota' => $idAnggota
        ])->getRowArray();

        $dataBuku = $modelBuku->getDataBukuJoin()->getResultArray();

        $jumlahTemp = $modelPeminjaman->getDataTemp([
            'id_anggota' => $idAnggota
        ])->getNumRows();

        $data['jumlahTemp'] = $jumlahTemp;

        // Mengambil data keseluruhan buku dari table buku di database

        $dataTemp = $modelPeminjaman->getDataTempJoin([
            'tbl_temp_peminjaman.id_anggota' => $idAnggota
        ])->getResultArray();

        $data['page'] = $page;
        $data['web_title'] = "Transaksi Peminjaman";
        $data['dataAnggota'] = $dataAnggota;
        $data['dataBuku'] = $dataBuku;
        $data['dataTemp'] = $dataTemp;

        echo view('backend/Template/header', $data);
        echo view('backend/Template/sidebar', $data);
        echo view('backend/Template/Transaksi/peminjaman-step-2', $data);
        echo view('backend/Template/footer', $data);
    }
}
public function simpan_temp_pinjam()
{
    $modelPeminjaman = new M_Peminjaman;
    $modelBuku = new M_Buku;

    $uri = service('uri');
    $idBuku = $uri->getSegment(3);

    $dataBuku = $modelBuku->getDataBuku([
        'sha1(id_buku)' => $idBuku
    ])->getRowArray();

    $adaTemp = $modelPeminjaman->getDataTemp([
        'sha1(id_buku)' => $idBuku
    ])->getNumRows();

    $adaBerjalan = $modelPeminjaman->getDataPeminjaman([
        'id_anggota' => session()->get('idAgt'),
        'status_transaksi' => "Berjalan"
    ])->getNumRows();

    if($adaTemp){
        session()->setFlashdata('error',
        'Satu Anggota Hanya Bisa Meminjam 1 Buku dengan Judul Yang Sama!');
?>
<script>
    history.go(-1);
</script>
<?php
    }
    elseif($adaBerjalan){
        session()->setFlashdata('error',
        'Masih ada transaksi peminjaman yang belum diselesaikan, silakan selesaikan peminjaman sebelumnya terlebih dahulu!');
?>
<script>
    history.go(-1);
</script>
<?php
    }
    else{
        $dataSimpanTemp = [
            'id_anggota' => session()->get('idAgt'),
            'id_buku' => $dataBuku['id_buku'],
            'jumlah_temp' => '1'
        ];

        $modelPeminjaman->saveDataTemp($dataSimpanTemp);

        $stok = $dataBuku['jumlah_eksemplar'] - 1;

        $dataUpdate = [
            'jumlah_eksemplar' => $stok
        ];

        $modelBuku->updateDataBuku($dataUpdate,[
            'sha1(id_buku)' => $idBuku
        ]);
?>
<script>
    document.location = "<?= base_url('admin/peminjaman-step-2');?>";
</script>
<?php
    }
}
public function hapus_peminjaman()
{
    $modelPeminjaman = new M_Peminjaman;
    $modelBuku = new M_Buku;

    $uri = service('uri');
    $idBuku = $uri->getSegment(3);

    $dataBuku = $modelBuku->getDataBuku([
        'sha1(id_buku)' => $idBuku
    ])->getRowArray();

    $modelPeminjaman->hapusDataTemp([
        'sha1(id_buku)' => $idBuku,
        'id_anggota' => session()->get('idAgt')
    ]);

    $stok = $dataBuku['jumlah_eksemplar'] + 1;

    $dataUpdate = [
        'jumlah_eksemplar' => $stok
    ];

    $modelBuku->updateDataBuku($dataUpdate,[
        'sha1(id_buku)' => $idBuku
    ]);
?>
<script>
    document.location = "<?= base_url('admin/peminjaman-step-2');?>";
</script>
<?php
}

public function simpan_transaksi_peminjaman()
{
    $modelPeminjaman = new M_Peminjaman;

    $idPeminjaman = date("ymdHis");
    $time_sekarang = time();
    $kembali = date("Y-m-d", strtotime("+7 days", $time_sekarang));
    $jumlahPinjam = $modelPeminjaman->getDataTemp([
        'id_anggota' => session()->get('idAgt')
    ])->getNumRows();

    $dataQR = $idPeminjaman;
    $labelQR = $idPeminjaman;

    $result = Builder::create()
        ->writer(new PngWriter())
        ->writerOptions([])
        ->data($dataQR)
        ->encoding(new Encoding('UTF-8'))
        ->errorCorrectionLevel(ErrorCorrectionLevel::High)
        ->size(300)
        ->margin(10)
        ->roundBlockSizeMode(RoundBlockSizeMode::Margin)
        ->logoPath(FCPATH.'Assets/logo-ubsi.png')
        ->logoResizeToWidth(50)
        ->logoPunchoutBackground(true)
        ->labelText($labelQR)
        ->labelFont(new NotoSans(20))
        ->labelAlignment(LabelAlignment::Center)
        ->validateResult(false)
        ->build();


    // Save it to a file
    $namaQR = "qr_".$idPeminjaman.".png";
    $result->saveToFile(FCPATH.'Assets/qr_code/'.$namaQR);

    $dataSimpan = [
        'no_peminjaman' => $idPeminjaman,
        'id_anggota' => session()->get('idAgt'),
        'tgl_pinjam' => date("Y-m-d"),
        'total_pinjam' => $jumlahPinjam,
        'id_admin' => '',
        'status_transaksi' => "Berjalan",
        'status_ambil_buku' => "Sudah Diambil"
    ];

    $modelPeminjaman->saveDataPeminjaman($dataSimpan);

    $dataTemp = $modelPeminjaman->getDataTemp([
        'id_anggota' => session()->get('idAgt')
    ])->getResultArray();

    foreach($dataTemp as $sementara){
        $simpanDetail = [
            'no_peminjaman' => $idPeminjaman,
            'id_buku' => $sementara['id_buku'],
            'status_pinjam' => "Sedang Dipinjam",
            'perpanjangan' => "2",
            'tgl_kembali' => $kembali
        ];

        $modelPeminjaman->saveDataDetail($simpanDetail);
    }

    $modelPeminjaman->hapusDataTemp([
        'id_anggota' => session()->get('idAgt')
    ]);

    session()->remove('idAgt');
    session()->setFlashdata('success',
    'Data Peminjaman Buku Berhasil Disimpan!');
?>
<script>
    document.location = "<?= base_url('admin/data-transaksi-peminjaman');?>";
</script>
<?php
}
public function data_transaksi_peminjaman()
{
    $modelPeminjaman = new M_Peminjaman;

    $uri = service('uri');
    $page = $uri->getSegment(2);

    $dataPeminjaman = $modelPeminjaman
        ->getDataPeminjamanJoin()
        ->getResultArray();

    $data['page'] = $page;
    $data['web_title'] = "Data Transaksi Peminjaman";
    $data['dataPeminjaman'] = $dataPeminjaman;

    echo view('backend/Template/header', $data);
    echo view('backend/Template/sidebar', $data);
    echo view('backend/Template/Transaksi/data-peminjaman', $data);
    echo view('backend/Template/footer', $data);
}
public function detail_peminjaman()
{
    $modelPeminjaman = new M_Peminjaman;

    $uri = service('uri');
    $page = $uri->getSegment(2);

    $noPeminjaman = $uri->getSegment(3);

    $dataHeader = $modelPeminjaman
        ->getDataPeminjamanJoin([
            'sha1(no_peminjaman)' => $noPeminjaman
        ])
        ->getRowArray();

    $dataDetail = $modelPeminjaman
        ->getDataDetailPeminjamanJoin([
            'sha1(no_peminjaman)' => $noPeminjaman
        ])
        ->getResultArray();

    $data['page'] = $page;
    $data['web_title'] = "Detail Peminjaman";
    $data['dataHeader'] = $dataHeader;
    $data['dataDetail'] = $dataDetail;

    echo view('backend/Template/header',$data);
    echo view('backend/Template/sidebar',$data);
    echo view('backend/Template/Transaksi/detail-peminjaman',$data);
    echo view('backend/Template/footer',$data);
}
public function laporan_peminjaman()
{
    $modelPeminjaman = new M_Peminjaman;

    $uri = service('uri');
    $page = $uri->getSegment(2);

    $dataPeminjaman = $modelPeminjaman->getDataPeminjamanJoin()->getResultArray();

    $data['page'] = $page;
    $data['web_title'] = "Laporan Peminjaman";
    $data['dataPeminjaman'] = $dataPeminjaman;

    echo view('backend/Template/header', $data);
    echo view('backend/Template/sidebar', $data);
    echo view('backend/Template/Transaksi/laporan-peminjaman', $data);
    echo view('backend/Template/footer', $data);
}
public function cetak_laporan_peminjaman()
{
    $modelPeminjaman = new M_Peminjaman;

    $dataPeminjaman = $modelPeminjaman->getDataPeminjamanJoin()->getResultArray();

    $data['web_title'] = "Cetak Laporan Peminjaman";
    $data['dataPeminjaman'] = $dataPeminjaman;

    echo view('backend/Template/Transaksi/cetak-laporan-peminjaman', $data);
}
public function pengembalian_buku()
{
    $modelPeminjaman = new M_Peminjaman;

    $uri = service('uri');
    $page = $uri->getSegment(2);

    $dataPeminjaman = $modelPeminjaman->getDataPeminjamanJoin([
        'tbl_peminjaman.status_transaksi' => "Berjalan"
    ])->getResultArray();

    $data['page'] = $page;
    $data['web_title'] = "Pengembalian Buku";
    $data['dataPeminjaman'] = $dataPeminjaman;

    echo view('backend/Template/header', $data);
    echo view('backend/Template/sidebar', $data);
    echo view('backend/Template/Transaksi/pengembalian-buku', $data);
    echo view('backend/Template/footer', $data);
}
public function proses_pengembalian()
{
    $modelPeminjaman = new M_Peminjaman;
    $modelBuku = new M_Buku;

    $uri = service('uri');
    $noPeminjaman = $uri->getSegment(3);

    $dataPeminjaman = $modelPeminjaman->getDataPeminjaman([
        'sha1(no_peminjaman)' => $noPeminjaman,
        'status_transaksi' => "Berjalan"
    ])->getRowArray();

    if(!$dataPeminjaman){
        session()->setFlashdata('error', 'Data peminjaman tidak ditemukan atau transaksi sudah selesai!');
        return redirect()->to(base_url('admin/pengembalian-buku'));
    }

    $dataDetail = $modelPeminjaman->getDataDetailPeminjaman([
        'sha1(no_peminjaman)' => $noPeminjaman
    ])->getResultArray();

    foreach($dataDetail as $detail){
        $dataBuku = $modelBuku->getDataBuku([
            'id_buku' => $detail['id_buku']
        ])->getRowArray();

        if($dataBuku){
            $stok = $dataBuku['jumlah_eksemplar'] + 1;

            $dataUpdateBuku = [
                'jumlah_eksemplar' => $stok
            ];

            $modelBuku->updateDataBuku($dataUpdateBuku, [
                'id_buku' => $detail['id_buku']
            ]);
        }

        $dataUpdateDetail = [
            'status_pinjam' => "Sudah Dikembalikan"
        ];

        $modelPeminjaman->updateDataDetail($dataUpdateDetail, [
            'no_peminjaman' => $dataPeminjaman['no_peminjaman'],
            'id_buku' => $detail['id_buku']
        ]);
    }

    $dataUpdatePeminjaman = [
        'status_transaksi' => "Selesai"
    ];

    $modelPeminjaman->updateDataPeminjaman($dataUpdatePeminjaman, [
        'sha1(no_peminjaman)' => $noPeminjaman
    ]);

    session()->setFlashdata('success', 'Transaksi peminjaman berhasil diselesaikan!');
    return redirect()->to(base_url('admin/pengembalian-buku'));
}

}