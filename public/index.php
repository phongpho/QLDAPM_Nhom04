<?php
date_default_timezone_set('Asia/Ho_Chi_Minh');
include ('../model/database.php');
include ('../model/sanpham.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once(__DIR__ . '/../model/danhmuc.php');
require_once(__DIR__ . '/../model/giohang.php');
require_once(__DIR__ . '/../model/voucher.php');
require_once(__DIR__ . '/../model/donhang.php');
require_once(__DIR__ . '/../model/diachi.php');
require_once(__DIR__ . '/../model/vnpay.php');
require_once(__DIR__ . '/../model/nguoidung.php');
require_once(__DIR__ . '/../model/yeuthich.php');
require_once(__DIR__ . '/../model/danhgia.php');
require_once(__DIR__ . '/../model/bmi.php');
require_once(__DIR__ . '/inc/shop_helper.php');

$gsModule36 = true;

$gsND = isset($_SESSION['nguoidung']) ? $_SESSION['nguoidung'] : null;
$gsNguoidungId = $gsND ? (int) $gsND['id'] : 0;

$sp   = new SANPHAM();
$dm36 = new DANHMUC();
$gh   = new GIOHANG($gsNguoidungId);
$vc   = new VOUCHER();
$dh   = new DONHANG();
$dc   = new DIACHI();
$vnpay = new VNPAY();
$nd   = new NGUOIDUNG();
$yt   = new YEUTHICH();
$dgModel = new DANHGIA();
$bmiModel = new BMI();

$gh->dongbo();
$gsSoluongYeuthich = ($gsNguoidungId > 0) ? $yt->demsoluongyeuthich($gsNguoidungId) : 0;
$dsIdYeuthich = ($gsNguoidungId > 0) ? $yt->laydanhsachidyeuthich($gsNguoidungId) : array();



$gsVoucherApdung = isset($_SESSION['gs_voucher']) ? $_SESSION['gs_voucher'] : null;

$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : '';

switch ($action) {

    case 'dangnhap':
        if ($gsNguoidungId > 0) {
            gsChuyenTrang('index.php');
        }
        if (isset($_SESSION['gs_reg_success'])) {
            $thongbao_thanhcong = $_SESSION['gs_reg_success'];
            unset($_SESSION['gs_reg_success']);
        }
        if (isset($_SESSION['gs_reg_email'])) {
            $loginEmail = $_SESSION['gs_reg_email'];
            unset($_SESSION['gs_reg_email']);
        }
        $flashAuth = gsLayThongBao();
        if ($flashAuth && !empty($flashAuth['noidung'])) {
            if ($flashAuth['loai'] === 'success') {
                $thongbao_thanhcong = $flashAuth['noidung'];
            } else {
                $thongbao_loi = $flashAuth['noidung'];
            }
        }
        include('dangnhap.php');
        break;

    case 'xldangnhap':
        if ($gsNguoidungId > 0) {
            gsChuyenTrang('index.php');
        }
        $email    = trim($_POST['txtemail'] ?? '');
        $matkhau  = $_POST['txtmatkhau'] ?? '';
        if ($nd->kiemtranguoidunghople($email, $matkhau)) {
            $user = $nd->laythongtinnguoidung($email);
            $_SESSION['nguoidung'] = $user;
            $gsND = $user;
            $gsNguoidungId = (int) $user['id'];
            $gh = new GIOHANG($gsNguoidungId);
            $gh->dongbo();
            $gsSoluongYeuthich = ($gsNguoidungId > 0) ? $yt->demsoluongyeuthich($gsNguoidungId) : 0;
            $dsIdYeuthich = ($gsNguoidungId > 0) ? $yt->laydanhsachidyeuthich($gsNguoidungId) : array();


            $redirect = $_SESSION['redirect_sau_login'] ?? 'index.php';
            unset($_SESSION['redirect_sau_login']);
            gsThongBao('success', 'Đăng nhập thành công! Chào mừng bạn trở lại, ' . $user['hoten'] . '!');
            gsChuyenTrang($redirect);
        } else {
            $thongbao_loi = 'Email hoặc mật khẩu không chính xác!';
            $loginEmail   = $email;
            $tabActive    = 'login';
            include('dangnhap.php');
        }
        break;

    case 'xldangky':
        if ($gsNguoidungId > 0) {
            gsChuyenTrang('index.php');
        }
        $hoten    = trim($_POST['txthoten'] ?? '');
        $email    = trim($_POST['txtemail'] ?? '');
        $sodt     = trim($_POST['txtsodt'] ?? '');
        $matkhau  = $_POST['txtmatkhau'] ?? '';
        $xacnhan  = $_POST['txtxacnhanmatkhau'] ?? '';

        if ($matkhau !== $xacnhan) {
            $thongbao_loi = 'Mật khẩu xác nhận không khớp!';
            $regHoten = $hoten; $regEmail = $email; $regSodt = $sodt;
            $tabActive = 'register';
            include('dangnhap.php');
        } elseif ($nd->kiemtratrung($email, $sodt)) {
            $thongbao_loi = 'Email hoặc số điện thoại này đã được sử dụng!';
            $regHoten = $hoten; $regEmail = $email; $regSodt = $sodt;
            $tabActive = 'register';
            include('dangnhap.php');
        } else {
            $nd->themnguoidung($email, $matkhau, $sodt, $hoten, 3);
            $_SESSION['gs_reg_success'] = 'Đăng ký thành công! Hãy đăng nhập để bắt đầu mua sắm.';
            $_SESSION['gs_reg_email'] = $email;
            gsChuyenTrang('index.php?action=dangnhap');
        }
        break;

    case 'dangxuat':
        unset($_SESSION['nguoidung']);
        unset($_SESSION['gs_cart']);
        unset($_SESSION['gs_voucher']);
        gsThongBao('success', 'Đã đăng xuất thành công. Hẹn gặp lại bạn!');
        gsChuyenTrang('index.php');
        break;

    case 'taikhoan':
        if ($gsNguoidungId <= 0) {
            gsThongBao('warning', 'Vui lòng đăng nhập để xem thông tin tài khoản!');
            gsChuyenTrang('index.php?action=dangnhap');
        }
        $bmiGoiyData = gsLayGoiYTheoBmi($bmiModel, $sp, $gsNguoidungId);
        $thongTinBmiKhach = $bmiGoiyData['thongtin'];
        $dsSanPhamBmiGoiy = $bmiGoiyData['sanpham'];
        include('taikhoan.php');
        break;

    case 'capnhatthongtin':
        if ($gsNguoidungId <= 0) {
            gsChuyenTrang('index.php?action=dangnhap');
        }
        $hoten = trim($_POST['txthoten'] ?? '');
        $sodt  = trim($_POST['txtsodt'] ?? '');
        $userHientai = $nd->laythongtinnguoidung($gsND['email']);
        $hinhanh = $userHientai['hinhanh'] ?? null;

        // Xử lý upload ảnh đại diện mới
        if (isset($_FILES['fhinh']) && $_FILES['fhinh']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['fhinh']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                $tenMoi = 'user_' . $gsNguoidungId . '_' . time() . '.' . $ext;
                $duongdanUpload = '../assets/images/users/' . $tenMoi;
                if (move_uploaded_file($_FILES['fhinh']['tmp_name'], $duongdanUpload)) {
                    $hinhanh = $tenMoi;
                }
            }
        }

        $nd->capnhatnguoidung($gsNguoidungId, $gsND['email'], $sodt, $hoten, $hinhanh);
        $_SESSION['nguoidung'] = $nd->laythongtinnguoidung($gsND['email']);
        gsThongBao('success', 'Cập nhật thông tin cá nhân thành công!');
        gsChuyenTrang('index.php?action=taikhoan&tab=profile');
        break;

    case 'xldoimatkhau':
        if ($gsNguoidungId <= 0) {
            gsChuyenTrang('index.php?action=dangnhap');
        }
        $mkcu   = $_POST['txtmatkhaucu'] ?? '';
        $mkmoi  = $_POST['txtmatkhaumoi'] ?? '';
        $xacnhan = $_POST['txtxacnhanmatkhau'] ?? '';

        if (!$nd->kiemtranguoidunghople($gsND['email'], $mkcu)) {
            gsThongBao('error', 'Mật khẩu hiện tại không chính xác!');
            gsChuyenTrang('index.php?action=taikhoan&tab=password');
        } elseif ($mkmoi !== $xacnhan) {
            gsThongBao('error', 'Mật khẩu mới và xác nhận mật khẩu không khớp!');
            gsChuyenTrang('index.php?action=taikhoan&tab=password');
        } elseif (strlen($mkmoi) < 6) {
            gsThongBao('error', 'Mật khẩu mới phải có tối thiểu 6 ký tự!');
            gsChuyenTrang('index.php?action=taikhoan&tab=password');
        } else {
            $nd->doimatkhau($gsND['email'], $mkmoi);
            gsThongBao('success', 'Đổi mật khẩu thành công!');
            gsChuyenTrang('index.php?action=taikhoan&tab=password');
        }
        break;

    case 'themdiachimoi':
        if ($gsNguoidungId <= 0) {
            gsChuyenTrang('index.php?action=dangnhap');
        }
        $ten     = trim($_POST['tennguoinhan'] ?? '');
        $sdt     = trim($_POST['sodienthoai'] ?? '');
        $diachi  = trim($_POST['diachi'] ?? '');
        $macdinh = isset($_POST['macdinh']) ? 1 : 0;

        if (!empty($ten) && !empty($sdt) && !empty($diachi)) {
            $dc->themdiachi($gsNguoidungId, $ten, $sdt, $diachi, $macdinh);
            gsThongBao('success', 'Thêm địa chỉ giao hàng thành công!');
        } else {
            gsThongBao('error', 'Vui lòng điền đầy đủ thông tin địa chỉ!');
        }
        gsChuyenTrang('index.php?action=taikhoan&tab=address');
        break;

    case 'datdiachimacdinh':
        if ($gsNguoidungId <= 0) {
            gsChuyenTrang('index.php?action=dangnhap');
        }
        $id_dc = (int) ($_GET['id'] ?? 0);
        if ($id_dc > 0) {
            $dc->datmacdinh($id_dc, $gsNguoidungId);
            gsThongBao('success', 'Đã đặt làm địa chỉ mặc định!');
        }
        gsChuyenTrang('index.php?action=taikhoan&tab=address');
        break;

    case 'xoadiachi':
        if ($gsNguoidungId <= 0) {
            gsChuyenTrang('index.php?action=dangnhap');
        }
        $id_dc = (int) ($_GET['id'] ?? 0);
        if ($id_dc > 0) {
            $dc->xoadiachi($id_dc, $gsNguoidungId);
            gsThongBao('success', 'Đã xóa địa chỉ thành công!');
        }
        gsChuyenTrang('index.php?action=taikhoan&tab=address');
        break;

    case 'ajax_timkiem':
        header('Content-Type: application/json; charset=utf-8');
        $q = isset($_GET['q']) ? trim($_GET['q']) : '';
        if (mb_strlen($q, 'UTF-8') < 2) {
            echo json_encode(array('ok' => true, 'data' => array()));
            exit();
        }
        $ds = $sp->timkiemnhanh($q, 5);
        $ketqua = array();
        foreach ($ds as $item) {
            $hinhanh = trim((string)$item['hinhanh']);
            $anhUrl = ($hinhanh !== '') ? '../assets/images/products/' . $hinhanh : '../assets/images/systems/logo.png';
            $giaban = (float) $item['giaban'];
            $giagoc = (float) $item['giagoc'];
            $ketqua[] = array(
                'id' => (int) $item['id'],
                'tensanpham' => $item['tensanpham'],
                'hinhanh' => $anhUrl,
                'giaban_format' => number_format($giaban, 0, ',', '.') . '₫',
                'giagoc_format' => ($giagoc > $giaban) ? number_format($giagoc, 0, ',', '.') . '₫' : '',
                'tendanhmuc' => $item['tendanhmuc'] ?? '',
                'tenthuonghieu' => $item['tenthuonghieu'] ?? ''
            );
        }
        echo json_encode(array('ok' => true, 'data' => $ketqua));
        exit();

    case 'sanpham':
        $loai          = isset($_GET['loai']) ? trim($_GET['loai']) : '';
        $doituong      = isset($_GET['doituong']) ? trim($_GET['doituong']) : '';
        $muctieu       = isset($_GET['muctieu']) ? trim($_GET['muctieu']) : '';
        $thuonghieu_id = isset($_GET['thuonghieu']) ? (int) $_GET['thuonghieu'] : 0;
        $khoanggia     = isset($_GET['gia']) ? trim($_GET['gia']) : '';
        $size          = isset($_GET['size']) ? trim($_GET['size']) : '';
        $tukhoa        = isset($_GET['q']) ? trim($_GET['q']) : '';
        $sapxep        = isset($_GET['sapxep']) ? trim($_GET['sapxep']) : 'moi';
        $trang         = isset($_GET['trang']) ? max(1, (int) $_GET['trang']) : 1;
        $motrang       = 8;

        $tongsp = $sp->demtimkiemsanpham($tukhoa, $loai, $doituong, $muctieu, $thuonghieu_id, $khoanggia, $size);
        $tongsotrang = (int) ceil($tongsp / $motrang);
        if ($tongsotrang > 0 && $trang > $tongsotrang) {
            $trang = $tongsotrang;
        }
        $dsSanpham = $sp->timkiemsanpham($tukhoa, $loai, $doituong, $muctieu, $sapxep, $motrang, ($trang - 1) * $motrang, $thuonghieu_id, $khoanggia, $size);

        $soluongnhom = array(
            'quanao'  => $sp->demtimkiemsanpham($tukhoa, 'quanao', $doituong, $muctieu, $thuonghieu_id, $khoanggia, $size),
            'phukien' => $sp->demtimkiemsanpham($tukhoa, 'phukien', $doituong, $muctieu, $thuonghieu_id, $khoanggia, $size),
            'tpbs'    => $sp->demtimkiemsanpham($tukhoa, 'tpbs', $doituong, $muctieu, $thuonghieu_id, $khoanggia, $size)
        );
        $tongNhomTatCa = $soluongnhom['quanao'] + $soluongnhom['phukien'] + $soluongnhom['tpbs'];

        $dsThuonghieu = $sp->laydanhsachthuonghieu();
        $bmiGoiyData = gsLayGoiYTheoBmi($bmiModel, $sp, $gsNguoidungId);
        $thongTinBmiKhach = $bmiGoiyData['thongtin'];
        $dsSanPhamBmiGoiy = $bmiGoiyData['sanpham'];
        $gsGoiy = gsTinhGoiyChiSo($sp, $gsNguoidungId);
        include('danhmuc.php');
        break;

    case 'chitiet':
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        $sanpham = ($id > 0) ? $sp->laysanphamchitiet($id) : null;
        if (!$sanpham || (int) $sanpham['trangthai'] !== 1) {
            gsThongBao('error', 'Sản phẩm không tồn tại hoặc đã ngừng bán!');
            gsChuyenTrang('index.php?action=sanpham');
        }

        $sp->tangluotxem($id);

        // luu san pham vao danh sach vua xem trong session
        if (!isset($_SESSION['gs_daxem']) || !is_array($_SESSION['gs_daxem'])) {
            $_SESSION['gs_daxem'] = array();
        }
        // loai bo id hien tai neu da co de dua len dau
        $_SESSION['gs_daxem'] = array_diff($_SESSION['gs_daxem'], array($id));
        array_unshift($_SESSION['gs_daxem'], $id);
        // giu toi da 8 san pham vua xem
        $_SESSION['gs_daxem'] = array_slice($_SESSION['gs_daxem'], 0, 8);

        // lay danh sach san pham vua xem (khong bao gom san pham dang xem)
        $dsIdDaXem = array_diff($_SESSION['gs_daxem'], array($id));
        $sanphamVuaXem = !empty($dsIdDaXem) ? $sp->laysanphamtheomangid(array_slice($dsIdDaXem, 0, 4)) : array();

        $mangsizes      = $sp->tachsizethanhmmang($sanpham['sizes']);
        $dsDanhgia      = $sp->laydanhgiasanpham($id, 20);
        $diemDanhgia    = $sp->laydiemdanhgiasanpham($id);
        $duocDanhgia    = ($gsNguoidungId > 0) ? $dgModel->kiemtraduocdanhgia($gsNguoidungId, $id) : false;
        $danhgiaCuaToi  = ($gsNguoidungId > 0) ? $dgModel->laydanhgiacuatoi($gsNguoidungId, $id) : null;
        $sanphamtuongtu = $sp->laysanphamtuongtu($sanpham['danhmuc_id'], $id, 4);

        $bmiGoiyData = gsLayGoiYTheoBmi($bmiModel, $sp, $gsNguoidungId);
        $thongTinBmiKhach = $bmiGoiyData['thongtin'];
        $dsSanPhamBmiGoiy = $bmiGoiyData['sanpham'];
        $gsGoiy = gsTinhGoiyChiSo($sp, $gsNguoidungId);
        $sizegoiy = '';
        if ($gsGoiy && $gsGoiy['sizegoiy'] && in_array($gsGoiy['sizegoiy']['size'], $mangsizes, true)) {
            $sizegoiy = $gsGoiy['sizegoiy']['size'];
        }

        include('detail.php');
        break;

    case 'goy':
        if ($gsNguoidungId <= 0) {
            gsThongBao('warning', 'Vui lòng đăng nhập để xem gợi ý cá nhân hóa theo chỉ số cơ thể!');
            gsChuyenTrang('index.php?action=dangnhap');
        }
        $chieucao = isset($_GET['chieucao']) ? (float) $_GET['chieucao'] : null;
        $cannang  = isset($_GET['cannang']) ? (float) $_GET['cannang'] : null;
        $gioitinh = isset($_GET['gioitinh']) ? trim($_GET['gioitinh']) : null;
        $tuoi     = isset($_GET['tuoi']) ? (int) $_GET['tuoi'] : null;
        $muctieu  = isset($_GET['muctieu']) ? trim($_GET['muctieu']) : null;

        $gsGoiy = gsTinhGoiyChiSo($sp, $gsNguoidungId, $chieucao, $cannang, $gioitinh, $tuoi, $muctieu);
        $bmiGoiyData = gsLayGoiYTheoBmi($bmiModel, $sp, $gsNguoidungId);
        $thongTinBmiKhach = $bmiGoiyData['thongtin'];
        $dsSanPhamBmiGoiy = $bmiGoiyData['sanpham'];

        if ((empty($dsSanPhamBmiGoiy) || empty($thongTinBmiKhach)) && $chieucao && $cannang) {
            $bmiTam = gsTinhBmi($chieucao, $cannang);
            $cauhinhTam = $bmiModel->laycauhinhchiso($bmiTam);
            if ($cauhinhTam) {
                $thongTinBmiKhach = array(
                    'hoso'      => array('chieucao' => $chieucao, 'cannang' => $cannang, 'bmi' => $bmiTam),
                    'cauhinh'   => $cauhinhTam,
                    'bmi'       => $bmiTam,
                    'phanloai'  => $cauhinhTam['phanloai'],
                    'khuyenghe' => $cauhinhTam['khuyenghe']
                );
                $dsSanPhamBmiGoiy = $bmiModel->laysanphamchitietbycauhinh($cauhinhTam['id'], 8, $gioitinh ?? '');
            }
        }
        include('goiy.php');
        break;

    case 'luuhoso':
        if ($gsNguoidungId <= 0) {
            gsThongBao('warning', 'Vui lòng đăng nhập để lưu hồ sơ thể trạng!');
            gsChuyenTrang('index.php?action=dangnhap');
        }

        $chieucao = isset($_POST['chieucao']) ? (float) $_POST['chieucao'] : 0;
        $cannang  = isset($_POST['cannang']) ? (float) $_POST['cannang'] : 0;
        $gioitinh = (isset($_POST['gioitinh']) && $_POST['gioitinh'] === 'nu') ? 'nu' : 'nam';
        $tuoi     = isset($_POST['tuoi']) ? (int) $_POST['tuoi'] : 0;
        $muctieu  = isset($_POST['muctieu']) ? trim($_POST['muctieu']) : 'duytri';

        $muctieuhople = in_array($muctieu, array('giamcan', 'tangcan', 'duytri'), true);
        if (!$muctieuhople || $tuoi < 10 || $tuoi > 100 || $chieucao < 100 || $chieucao > 250 || $cannang < 25 || $cannang > 300) {
            gsThongBao('error', 'Chỉ số cơ thể không hợp lệ! Chiều cao 100-250cm, cân nặng 25-300kg, tuổi 10-100.');
            gsChuyenTrang('index.php?action=goy');
        }

        $bmi = gsTinhBmi($chieucao, $cannang);
        $sp->luuhosothetrang($gsNguoidungId, $chieucao, $cannang, $gioitinh, $tuoi, $muctieu, $bmi);
        $redirect = !empty($_POST['redirect']) ? $_POST['redirect'] : 'index.php?action=taikhoan&tab=thetrang';
        gsThongBao('success', 'Đã lưu chỉ số cơ thể thành công! Chỉ số BMI của bạn là ' . $bmi . '.');
        gsChuyenTrang($redirect);
        break;

    case 'giohang':
        $giohang    = $gh->laygiohang();
        $gsTongtien = gsTinhTongtienGio($gh, $vc, $gsVoucherApdung, $gsNguoidungId);

        $gsGoiy = $gh->dadangnhap() ? gsTinhGoiyChiSo($sp, $gsNguoidungId) : null;
        $goiyMuakem = array();
        $idsanphamtronggio = $gh->laysanphamidtronggio();
        if ($gsGoiy) {
            foreach ($gsGoiy['sanpham'] as $g) {
                if (!in_array((int) $g['id'], $idsanphamtronggio)) {
                    $goiyMuakem[] = $g;
                }
            }
        }
        $goiyMuakem = array_slice($goiyMuakem, 0, 4);
        if (count($goiyMuakem) === 0) {
            $goiyMuakem = $sp->laysanphambanchay(4);
        }
        $dsVoucher = $vc->layvoucherdanghoatdong(5, $gsNguoidungId);
        include('cart.php');
        break;

    case 'themvaogiohang':
        $sanpham_id = isset($_POST['sanpham_id']) ? (int) $_POST['sanpham_id'] : 0;
        $size       = isset($_POST['size']) ? (string) $_POST['size'] : '';
        $soluong    = isset($_POST['soluong']) ? (int) $_POST['soluong'] : 1;

        $kq = $gh->them($sanpham_id, $size, $soluong);
        if (gsLaAjax()) {
            gsTraJson(array('ok' => $kq['ok'], 'message' => $kq['message'], 'soluonggio' => $gh->dem()));
        }
        gsThongBao($kq['ok'] ? 'success' : 'error', $kq['message']);
        gsChuyenTrang(gsQuayLai('index.php?action=giohang'));
        break;

    case 'themcombo':
        $items = array();
        $bmiGoiyData = gsLayGoiYTheoBmi($bmiModel, $sp, $gsNguoidungId);
        $thongTinBmiKhach = $bmiGoiyData['thongtin'];
        $dsSanPhamBmiGoiy = $bmiGoiyData['sanpham'];
        $gsGoiy = gsTinhGoiyChiSo($sp, $gsNguoidungId);
        $sizegoiy = ($gsGoiy && $gsGoiy['sizegoiy']) ? $gsGoiy['sizegoiy']['size'] : '';
        $sizechon = isset($_POST['size']) ? trim($_POST['size']) : '';

        $dssanpham = array(
            'quanao'  => isset($_POST['quanao_id']) ? (int) $_POST['quanao_id'] : 0,
            'phukien' => isset($_POST['phukien_id']) ? (int) $_POST['phukien_id'] : 0,
            'tpbs'    => isset($_POST['tpbs_id']) ? (int) $_POST['tpbs_id'] : 0
        );
        foreach ($dssanpham as $nhom => $idsp) {
            if ($idsp <= 0) {
                continue;
            }
            $sanphamcombo = $sp->laysanphamchitiet($idsp);
            if (!$sanphamcombo) {
                continue;
            }
            $mangsizes = $sp->tachsizethanhmmang($sanphamcombo['sizes']);
            $size = '';
            if ($nhom === 'quanao' && $sizechon !== '' && in_array($sizechon, $mangsizes, true)) {
                $size = $sizechon;
            } elseif (count($mangsizes) > 0) {
                $size = ($sizegoiy !== '' && in_array($sizegoiy, $mangsizes, true)) ? $sizegoiy : $mangsizes[0];
            }
            $items[] = array('sanpham_id' => $idsp, 'size' => $size, 'soluong' => 1);
        }

        $kq = $gh->themnhieu($items);
        if (gsLaAjax()) {
            gsTraJson(array('ok' => $kq['ok'], 'message' => $kq['message'], 'soluonggio' => $gh->dem()));
        }
        gsThongBao($kq['ok'] ? 'success' : 'error', $kq['message']);
        gsChuyenTrang(gsQuayLai('index.php?action=giohang'));
        break;

    case 'capnhatgiohang':
        $sanpham_id = isset($_POST['sanpham_id']) ? (int) $_POST['sanpham_id'] : 0;
        $size       = isset($_POST['size']) ? (string) $_POST['size'] : '';

        if (isset($_POST['tang'])) {
            $kq = $gh->tang($sanpham_id, $size);
        } elseif (isset($_POST['giam'])) {
            $kq = $gh->giam($sanpham_id, $size);
        } else {
            $kq = $gh->capnhat($sanpham_id, $size, isset($_POST['soluong']) ? (int) $_POST['soluong'] : 1);
        }

        if (gsLaAjax()) {
            gsTraJson(array(
                'ok' => $kq['ok'],
                'message' => $kq['message'],
                'soluong' => isset($kq['soluong']) ? $kq['soluong'] : 0,
                'soluonggio' => $gh->dem(),
                'tamtinh' => $gh->tamtinh()
            ));
        }
        gsThongBao($kq['ok'] ? 'success' : 'error', $kq['message']);
        gsChuyenTrang('index.php?action=giohang');
        break;

    case 'xoagiohang':
        $sanpham_id = isset($_REQUEST['sanpham_id']) ? (int) $_REQUEST['sanpham_id'] : 0;
        $size       = isset($_REQUEST['size']) ? (string) $_REQUEST['size'] : '';
        $gh->xoa($sanpham_id, $size);
        gsThongBao('success', 'Đã xóa sản phẩm khỏi giỏ hàng!');
        gsChuyenTrang('index.php?action=giohang');
        break;

    case 'xoatoangiohang':
        $gh->xoatatca();
        unset($_SESSION['gs_voucher']);
        gsThongBao('success', 'Đã xóa toàn bộ giỏ hàng!');
        gsChuyenTrang('index.php?action=giohang');
        break;

    case 'apdungvoucher':
        $ma = isset($_POST['ma']) ? $_POST['ma'] : (isset($_GET['ma']) ? $_GET['ma'] : '');
        $kq = $vc->kiemTraVoucher($ma, $gh->tamtinh(), $gsNguoidungId);
        if ($kq['ok']) {
            $_SESSION['gs_voucher'] = array('ma' => $kq['voucher']['ma']);
        } else {
            unset($_SESSION['gs_voucher']);
        }

        if (gsLaAjax()) {
            gsTraJson(array('ok' => $kq['ok'], 'message' => $kq['message'], 'giamgia' => $kq['giamgia']));
        }
        gsThongBao($kq['ok'] ? 'success' : 'error', $kq['message']);
        $quaylai = (isset($_POST['quaylai']) && $_POST['quaylai'] === 'thanhtoan')
            ? 'index.php?action=thanhtoan'
            : 'index.php?action=giohang';
        gsChuyenTrang($quaylai);
        break;

    case 'boapdungvoucher':
        unset($_SESSION['gs_voucher']);
        gsThongBao('success', 'Đã bỏ mã giảm giá!');
        gsChuyenTrang(gsQuayLai('index.php?action=giohang'));
        break;

    case 'demgiohang':
        gsTraJson(array('soluong' => $gh->dem()));
        break;

    case 'thanhtoan':
        if ($gsNguoidungId <= 0) {
            gsThongBao('warning', 'Vui lòng đăng nhập để tiến hành thanh toán!');
            gsChuyenTrang('index.php?action=dangnhap');
        }
        $giohang = $gh->laygiohang();
        if (count($giohang) === 0) {
            gsThongBao('warning', 'Giỏ hàng của bạn đang trống!');
            gsChuyenTrang('index.php?action=giohang');
        }
        $dsDiachi      = $dc->laydanhsachdiachi($gsNguoidungId);
        $diachimacdinh = $dc->laydiachimacdinh($gsNguoidungId);
        $gsTongtien = gsTinhTongtienGio($gh, $vc, $gsVoucherApdung, $gsNguoidungId);
        include('checkout.php');
        break;

    case 'datchotdon':
    case 'datcod':
    case 'datchuyenkhoan':
    case 'datvnpay':
        if ($gsNguoidungId <= 0) {
            gsThongBao('warning', 'Vui lòng đăng nhập để tiến hành thanh toán!');
            gsChuyenTrang('index.php?action=dangnhap');
        }
        $giohang = $gh->laygiohang();
        if (count($giohang) === 0) {
            gsThongBao('warning', 'Giỏ hàng của bạn đang trống!');
            gsChuyenTrang('index.php?action=giohang');
        }

        $id_diachi    = isset($_POST['id_diachi']) ? (int) $_POST['id_diachi'] : 0;
        $ghichu       = isset($_POST['ghichu']) ? trim($_POST['ghichu']) : '';
        $luudiachi    = isset($_POST['luudiachi']) && (int) $_POST['luudiachi'] === 1;

        $diachidachon = ($id_diachi > 0) ? $dc->laydiachitheoid($id_diachi, $gsNguoidungId) : null;
        if ($diachidachon) {
            $tennguoinhan = $diachidachon['tennguoinhan'];
            $sdtnhan      = $diachidachon['sodienthoai'];
            $diachinhan   = $diachidachon['diachi'];
            $luudiachi    = false;
        } else {
            $tennguoinhan = isset($_POST['tennguoinhan']) ? trim($_POST['tennguoinhan']) : '';
            $sdtnhan      = isset($_POST['sdtnhan']) ? trim($_POST['sdtnhan']) : '';
            $diachinhan   = isset($_POST['diachinhan']) ? trim($_POST['diachinhan']) : '';
        }

        if ($tennguoinhan === '' || $sdtnhan === '' || $diachinhan === '') {
            gsThongBao('error', 'Vui lòng nhập đầy đủ tên người nhận, số điện thoại và địa chỉ giao hàng!');
            gsChuyenTrang('index.php?action=thanhtoan');
        }

        $phuongthuc_tt = 'cod';
        if (isset($_POST['phuongthuc_tt']) && in_array($_POST['phuongthuc_tt'], array('cod', 'chuyenkhoan', 'vnpay'), true)) {
            $phuongthuc_tt = $_POST['phuongthuc_tt'];
        } elseif ($action === 'datchuyenkhoan') {
            $phuongthuc_tt = 'chuyenkhoan';
        } elseif ($action === 'datvnpay') {
            $phuongthuc_tt = 'vnpay';
        }

        if ($luudiachi) {
            $dc->themdiachi($gsNguoidungId, $tennguoinhan, $sdtnhan, $diachinhan, 1);
        }

        $gsTongtien = gsTinhTongtienGio($gh, $vc, $gsVoucherApdung, $gsNguoidungId);
        $voucherChot = null;
        if ($gsTongtien['voucher']) {
            $voucherChot = array('id' => $gsTongtien['voucher']['id'], 'giamgia' => $gsTongtien['giamgia']);
        }

        $kq = $dh->taidonhang(
            $gsNguoidungId,
            $tennguoinhan,
            $sdtnhan,
            $diachinhan,
            $phuongthuc_tt,
            $ghichu,
            gsDongdonhang($giohang),
            $voucherChot,
            $gsTongtien['phivanchuyen'],
            0
        );

        if (!$kq['ok']) {
            gsThongBao('error', $kq['message']);
            gsChuyenTrang('index.php?action=thanhtoan');
        }

        unset($_SESSION['gs_voucher']);
        $_SESSION['cart'] = array();

        if ($phuongthuc_tt === 'vnpay') {
            if ($vnpay->dacauhinh()) {
                header('Location: ' . $vnpay->taoUrlthanhtoan($kq['madonhang'], $kq['tongtien'], 'Thanh toan don hang'));
                exit();
            }
            gsThongBao('error', 'Cổng thanh toán VNPay chưa được cấu hình!');
        }

        gsChuyenTrang('index.php?action=hoantat&madonhang=' . urlencode($kq['madonhang']));
        break;

    case 'hoantat':
        $madonhang = isset($_GET['madonhang']) ? trim($_GET['madonhang']) : '';
        $donhang   = ($madonhang !== '') ? $dh->laydonhangtheoma($madonhang) : null;
        $chitiet   = $donhang ? $dh->laychitietdonhang($donhang['id']) : array();
        include('hoantat.php');
        break;

    case 'thanhtoanlai_vnpay':
        $madonhang = isset($_GET['madonhang']) ? trim($_GET['madonhang']) : '';
        $donhang   = ($madonhang !== '') ? $dh->laydonhangtheoma($madonhang) : null;
        if (!$donhang) {
            gsThongBao('error', 'Không tìm thấy đơn hàng cần thanh toán!');
            gsChuyenTrang('index.php?action=donhang');
        }
        if ((int) $donhang['datt'] === 1) {
            gsThongBao('info', 'Đơn hàng này đã được thanh toán thành công!');
            gsChuyenTrang('index.php?action=donhang');
        }
        if ($vnpay->dacauhinh()) {
            header('Location: ' . $vnpay->taoUrlthanhtoan($donhang['madonhang'], $donhang['tongtien'], 'Thanh toan don hang'));
            exit();
        }
        gsThongBao('error', 'Cổng thanh toán VNPay chưa được cấu hình!');
        gsChuyenTrang('index.php?action=donhang');
        break;

    case 'vnpay_return':
        $madonhang = isset($_GET['vnp_TxnRef']) ? trim($_GET['vnp_TxnRef']) : '';
        $donhang   = ($madonhang !== '') ? $dh->laydonhangtheoma($madonhang) : null;

        $hopLe = false;
        if ($vnpay->dacauhinh()) {
            $hopLe = $vnpay->kiemTrachuky($_GET);
        }

        $thanhcong = (isset($_GET['vnp_ResponseCode']) && $_GET['vnp_ResponseCode'] === '00')
            && (!isset($_GET['vnp_TransactionStatus']) || $_GET['vnp_TransactionStatus'] === '00');

        if (!$donhang) {
            gsThongBao('error', 'Không tìm thấy đơn hàng tương ứng với mã ' . $madonhang . '!');
        } elseif (!$hopLe) {
            gsThongBao('error', 'Kết quả thanh toán không hợp lệ (chữ ký VNPay không đúng)!');
        } elseif ($thanhcong) {
            $dh->capnhatdatt($donhang['id'], 1);
            $dh->capnhattrangthai($donhang['id'], 2);
            $donhang = $dh->laydonhangtheoma($madonhang);
            gsThongBao('success', 'Thanh toán VNPay thành công! Đơn hàng đã được ghi nhận.');
        } else {
            gsThongBao('warning', 'Giao dịch VNPay đã bị hủy hoặc thất bại. Bạn có thể thanh toán lại hoặc chọn COD.');
        }

        $chitiet = $donhang ? $dh->laychitietdonhang($donhang['id']) : array();
        include('vnpay_return.php');
        break;

    case 'yeuthich':
        if ($gsNguoidungId <= 0) {
            gsThongBao('warning', 'Vui lòng đăng nhập để xem danh sách yêu thích!');
            gsChuyenTrang('index.php?action=dangnhap');
        }
        $dsYeuthich = $yt->laydanhsachyeuthich($gsNguoidungId);
        include('yeuthich.php');
        break;

    case 'xlyeuthich':
        if ($gsNguoidungId <= 0) {
            if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
                header('Content-Type: application/json');
                echo json_encode(array('ok' => false, 'dangnhap' => false, 'message' => 'Vui lòng đăng nhập để lưu sản phẩm yêu thích!'));
                exit();
            }
            gsThongBao('warning', 'Vui lòng đăng nhập để lưu sản phẩm yêu thích!');
            gsChuyenTrang('index.php?action=dangnhap');
        }
        $sanpham_id = isset($_REQUEST['sanpham_id']) ? (int) $_REQUEST['sanpham_id'] : 0;
        $kq = $yt->thaydoithich($gsNguoidungId, $sanpham_id);
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            header('Content-Type: application/json');
            echo json_encode($kq);
            exit();
        }
        if ($kq['thich']) {
            gsThongBao('success', 'Đã thêm vào danh sách yêu thích!');
        } else {
            gsThongBao('info', 'Đã bỏ khỏi danh sách yêu thích!');
        }
        $quaylai = $_SERVER['HTTP_REFERER'] ?? 'index.php?action=yeuthich';
        header('Location: ' . $quaylai);
        exit();

    case 'xoayeuthich':
        if ($gsNguoidungId > 0) {
            $sanpham_id = isset($_GET['sanpham_id']) ? (int) $_GET['sanpham_id'] : 0;
            $yt->xoayeuthich($gsNguoidungId, $sanpham_id);
            gsThongBao('success', 'Đã xóa sản phẩm khỏi danh sách yêu thích!');
        }
        gsChuyenTrang('index.php?action=yeuthich');
        break;


    // xu ly so sanh san pham (module 5)
    case 'sosanh':
        $ids = isset($_SESSION['gs_sosanh']) && is_array($_SESSION['gs_sosanh']) ? $_SESSION['gs_sosanh'] : array();
        $dsSosanh = !empty($ids) ? $sp->laysanphamtheomangid($ids) : array();
        foreach ($dsSosanh as &$itemSosanh) {
            $itemSosanh['danhgia_thongke'] = $sp->laydiemdanhgiasanpham($itemSosanh['id']);
        }
        unset($itemSosanh);

        // goi y cac san pham cung danh muc neu dang co san pham
        if (!empty($dsSosanh)) {
            $dmHienTai = (int) $dsSosanh[0]['danhmuc_id'];
            $spGoiySosanh = $sp->laysanphamtuongtu($dmHienTai, (int) $dsSosanh[0]['id'], 4);
            if (empty($spGoiySosanh)) {
                $spGoiySosanh = $sp->laysanphamnoibatmoi(4);
            }
        } else {
            $spGoiySosanh = $sp->laysanphamnoibatmoi(4);
        }
        include('sosanh.php');
        break;

    case 'ajax_sosanh_them':
        header('Content-Type: application/json; charset=utf-8');
        $id = isset($_REQUEST['id']) ? (int) $_REQUEST['id'] : 0;
        $replace = isset($_REQUEST['replace']) && (int) $_REQUEST['replace'] === 1;
        if ($id <= 0) {
            echo json_encode(array('ok' => false, 'message' => 'Sản phẩm không hợp lệ!'));
            exit();
        }
        if (!isset($_SESSION['gs_sosanh']) || !is_array($_SESSION['gs_sosanh'])) {
            $_SESSION['gs_sosanh'] = array();
        } else {
            $_SESSION['gs_sosanh'] = array_values(array_unique(array_filter(array_map('intval', $_SESSION['gs_sosanh']), function ($v) {
                return $v > 0;
            })));
        }

        $spMoi = $sp->laysanphamchitiet($id);
        if (!$spMoi) {
            echo json_encode(array('ok' => false, 'message' => 'Không tìm thấy thông tin sản phẩm!'));
            exit();
        }

        // Làm sạch danh sách session dựa trên các sản phẩm còn hợp lệ trong CSDL
        $dsHienTai = !empty($_SESSION['gs_sosanh']) ? $sp->laysanphamtheomangid($_SESSION['gs_sosanh']) : array();
        $_SESSION['gs_sosanh'] = array_values(array_map(function ($row) {
            return (int) $row['id'];
        }, $dsHienTai));

        if ($replace) {
            $_SESSION['gs_sosanh'] = array();
            $dsHienTai = array();
        }

        $daCo = in_array($id, $_SESSION['gs_sosanh'], true);
        if (!$daCo && count($_SESSION['gs_sosanh']) >= 3) {
            echo json_encode(array('ok' => false, 'message' => 'Bạn chỉ có thể so sánh tối đa 3 sản phẩm cùng lúc!'));
            exit();
        }

        if ($daCo) {
            $_SESSION['gs_sosanh'] = array_values(array_diff($_SESSION['gs_sosanh'], array($id)));
            $trangthaiSosanh = false;
            $msg = 'Đã bỏ sản phẩm khỏi danh sách so sánh!';
        } else {
            // Kiểm tra chỉ cho phép so sánh cùng danh mục
            if (!empty($dsHienTai)) {
                $dmCu = (int) $dsHienTai[0]['danhmuc_id'];
                $tenDmCu = $dsHienTai[0]['tendanhmuc'] ?? 'Danh mục hiện tại';
                $dmMoi = (int) $spMoi['danhmuc_id'];
                $tenDmMoi = $spMoi['tendanhmuc'] ?? 'Danh mục mới';

                if ($dmCu !== $dmMoi) {
                    echo json_encode(array(
                        'ok' => false,
                        'khac_danhmuc' => true,
                        'danhmuc_cu' => $tenDmCu,
                        'danhmuc_moi' => $tenDmMoi,
                        'message' => "Chỉ có thể so sánh các sản phẩm cùng loại hàng! Bạn đang so sánh [{$tenDmCu}], không thể đối chiếu với [{$tenDmMoi}]."
                    ));
                    exit();
                }
            }
            $_SESSION['gs_sosanh'][] = $id;
            $trangthaiSosanh = true;
            $msg = 'Đã thêm sản phẩm vào danh sách so sánh!';
        }
        $items = !empty($_SESSION['gs_sosanh']) ? $sp->laysanphamtheomangid($_SESSION['gs_sosanh']) : array();
        $itemsData = array();
        foreach ($items as $it) {
            $itemsData[] = array(
                'id' => (int) $it['id'],
                'tensanpham' => $it['tensanpham'],
                'giaban' => number_format($it['giaban'], 0, ',', '.') . 'đ',
                'hinhanh' => !empty($it['hinhanh']) ? '../assets/images/products/' . $it['hinhanh'] : '../assets/images/systems/no-image.png'
            );
        }
        echo json_encode(array(
            'ok' => true,
            'sosanh' => $trangthaiSosanh,
            'message' => $msg,
            'count' => count($_SESSION['gs_sosanh']),
            'items' => $itemsData
        ));
        exit();

    case 'ajax_sosanh_xoa':
        $id = isset($_REQUEST['id']) ? (int) $_REQUEST['id'] : 0;
        if (isset($_SESSION['gs_sosanh']) && is_array($_SESSION['gs_sosanh'])) {
            $_SESSION['gs_sosanh'] = array_values(array_diff($_SESSION['gs_sosanh'], array($id)));
        }
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            header('Content-Type: application/json');
            echo json_encode(array('ok' => true, 'count' => count($_SESSION['gs_sosanh'])));
            exit();
        }
        gsChuyenTrang('index.php?action=sosanh');
        break;

    case 'ajax_sosanh_xoatatca':
        $_SESSION['gs_sosanh'] = array();
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            header('Content-Type: application/json');
            echo json_encode(array('ok' => true, 'count' => 0));
            exit();
        }
        gsChuyenTrang('index.php?action=sosanh');

    case 'danhgiasanpham':
        if ($gsNguoidungId <= 0) {
            if (gsLaAjax()) {
                gsTraJson(array('ok' => false, 'message' => 'Vui lòng đăng nhập để đánh giá sản phẩm!'));
            }
            gsThongBao('warning', 'Vui lòng đăng nhập để đánh giá sản phẩm!');
            gsChuyenTrang('index.php?action=dangnhap');
        }
        $sanpham_id = isset($_POST['sanpham_id']) ? (int) $_POST['sanpham_id'] : 0;
        $sao        = isset($_POST['sao']) ? (int) $_POST['sao'] : 5;
        $noidung    = isset($_POST['noidung']) ? trim($_POST['noidung']) : '';

        if ($sanpham_id <= 0) {
            if (gsLaAjax()) {
                gsTraJson(array('ok' => false, 'message' => 'Sản phẩm không hợp lệ!'));
            }
            gsThongBao('error', 'Sản phẩm không hợp lệ!');
            gsChuyenTrang('index.php');
        }

        if (!$dgModel->kiemtraduocdanhgia($gsNguoidungId, $sanpham_id)) {
            $msg = 'Chỉ khách hàng đã mua và nhận hàng thành công mới có thể gửi đánh giá!';
            if (gsLaAjax()) {
                gsTraJson(array('ok' => false, 'message' => $msg));
            }
            gsThongBao('error', $msg);
            gsChuyenTrang(gsQuayLai('index.php?action=chitiet&id=' . $sanpham_id));
        }

        $luuKq = $dgModel->luudanhgia($gsNguoidungId, $sanpham_id, $sao, $noidung);
        if ($luuKq) {
            $msg = 'Cảm ơn bạn! Đánh giá sản phẩm đã được gửi thành công.';
            if (gsLaAjax()) {
                gsTraJson(array('ok' => true, 'message' => $msg));
            }
            gsThongBao('success', $msg);
        } else {
            $msg = 'Có lỗi xảy ra khi lưu đánh giá, vui lòng thử lại!';
            if (gsLaAjax()) {
                gsTraJson(array('ok' => false, 'message' => $msg));
            }
            gsThongBao('error', $msg);
        }
        gsChuyenTrang(gsQuayLai('index.php?action=chitiet&id=' . $sanpham_id));

        break;

    case 'huydonhang':
        if ($gsNguoidungId <= 0) {
            gsThongBao('warning', 'Vui lòng đăng nhập để thực hiện thao tác này!');
            gsChuyenTrang('index.php?action=dangnhap');
        }
        $madonhang = trim($_GET['madonhang'] ?? '');
        $dhInfo = null;
        if (!empty($madonhang)) {
            $dhInfo = $dh->laydonhangtheoma($madonhang);
        }

        if (!$dhInfo || (int)$dhInfo['nguoidung_id'] !== $gsNguoidungId) {
            gsThongBao('error', 'Không tìm thấy đơn hàng hoặc bạn không có quyền hủy đơn hàng này!');
            gsChuyenTrang('index.php?action=donhang');
        }

        if ((int)$dhInfo['trangthai'] !== 1) {
            gsThongBao('warning', 'Đơn hàng đã được tiếp nhận xử lý hoặc đang vận chuyển, không thể tự hủy! Vui lòng liên hệ hotline để được hỗ trợ.');
            gsChuyenTrang('index.php?action=donhang');
        }

        if ($dh->capnhattrangthai((int)$dhInfo['id'], 6)) {
            gsThongBao('success', 'Đã hủy đơn hàng #' . $dhInfo['madonhang'] . ' thành công. Sản phẩm đã được hoàn trả lại kho!');
        } else {
            gsThongBao('error', 'Có lỗi xảy ra khi hủy đơn hàng, vui lòng thử lại!');
        }
        gsChuyenTrang('index.php?action=donhang');
        break;

    case 'donhang':
        if ($gsNguoidungId <= 0) {
            gsThongBao('warning', 'Vui lòng đăng nhập để xem đơn hàng của bạn!');
            gsChuyenTrang('index.php?action=dangnhap');
        }
        $dsDonhang = $dh->laydanhsachdonhang($gsNguoidungId);
        $dsIdSpDaDanhgia = ($gsNguoidungId > 0) ? $dgModel->laydanhsachidsanphamdadanhgia($gsNguoidungId) : array();
        include('donhang.php');
        break;

    default:
        $bmiGoiyData = gsLayGoiYTheoBmi($bmiModel, $sp, $gsNguoidungId);
        $thongTinBmiKhach = $bmiGoiyData['thongtin'];
        $dsSanPhamBmiGoiy = $bmiGoiyData['sanpham'];
        $gsGoiy = gsTinhGoiyChiSo($sp, $gsNguoidungId);
        include('main.php');
        break;
}
?>
