<footer class="gs-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <a class="gs-footer__logo" href="index.php">GYM<em>BRO</em></a>
                <p class="gs-footer__desc">
                    Trang phục tập luyện, phụ kiện và thực phẩm bổ sung được cá nhân hóa theo chỉ số cơ thể, đồng hành cùng bạn trên hành trình chinh phục vóc dáng.
                </p>
                <div class="gs-footer__social">
                    <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" aria-label="TikTok"><i class="fa-brands fa-tiktok"></i></a>
                    <a href="#" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <h4 class="gs-footer__title">Hỗ trợ khách hàng</h4>
                <a class="gs-footer__link" href="#">Câu hỏi thường gặp</a>
                <a class="gs-footer__link" href="#">Chính sách đổi trả</a>
                <a class="gs-footer__link" href="#">Chính sách giao hàng</a>
                <a class="gs-footer__link" href="index.php?action=goy">Hướng dẫn chọn size</a>
                <a class="gs-footer__link" href="#">Liên hệ</a>
            </div>

            <div class="col-lg-3 col-md-6">
                <h4 class="gs-footer__title">Danh mục theo mục tiêu</h4>
                <a class="gs-footer__link" href="index.php?action=sanpham&muctieu=tangcan">Tăng cân / Tăng cơ</a>
                <a class="gs-footer__link" href="index.php?action=sanpham&muctieu=giamcan">Giảm cân / Giảm mỡ</a>
                <a class="gs-footer__link" href="index.php?action=sanpham&muctieu=duytri">Duy trì vóc dáng</a>
                <a class="gs-footer__link" href="index.php?action=sanpham&loai=quanao">Đồ tập gym</a>
                <a class="gs-footer__link" href="index.php?action=sanpham&loai=tpbs">Thực phẩm bổ sung</a>
            </div>

            <div class="col-lg-3 col-md-6">
                <h4 class="gs-footer__title">Đăng ký nhận tin &amp; Voucher</h4>
                <p style="line-height:1.6;">Nhận ưu đãi độc quyền và mã giảm giá cho đơn hàng đầu tiên của bạn.</p>
                <form class="gs-newsletter-form" id="gsNewsletterForm">
                    <input type="email" id="gsNewsletterEmail" name="email" class="gs-newsletter-input" placeholder="Nhập email của bạn" aria-label="Email" autocomplete="email" required>
                    <button type="submit" class="gs-newsletter-btn">Gửi</button>
                </form>
                <div class="gs-pay">
                    <span class="gs-pay-badge"><i class="fa-solid fa-hand-holding-dollar"></i> COD</span>
                    <span class="gs-pay-badge"><i class="fa-solid fa-building-columns"></i> Chuyển khoản</span>
                    <span class="gs-pay-badge"><i class="fa-solid fa-qrcode"></i> VNPay</span>
                </div>
            </div>
        </div>
    </div>

    <div class="gs-footer__bottom">
        <div class="container">
            <div class="gs-footer__bottom-inner">
                <span>&copy; <?php echo date('Y'); ?> GYMBRO. Đồ án Quản lý dự án phần mềm - Nhóm 04.</span>
                <span>Trang phục &amp; Dinh dưỡng thể thao chuẩn phong cách hiện đại.</span>
            </div>
        </div>
    </div>
</footer>

<!-- Widget liên hệ nhanh đa kênh GYMBRO -->
<?php include(__DIR__ . '/contact-widget.php'); ?>

<button class="gs-backtop" id="gsBackTop" aria-label="Về đầu trang">
    <i class="fa-solid fa-chevron-up"></i>
</button>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="../assets/js/main.js"></script>
<script>
function gsToggleYeuThich(btn, sanphamId) {
    if (!sanphamId) return;
    fetch('index.php?action=xlyeuthich&sanpham_id=' + sanphamId, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(res => res.json())
    .then(data => {
        if (!data.ok) {
            if (data.dangnhap === false) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'info',
                        title: 'Đăng nhập',
                        text: 'Vui lòng đăng nhập để lưu sản phẩm vào danh sách yêu thích!',
                        confirmButtonText: 'Đăng nhập ngay',
                        confirmButtonColor: '#D02545',
                        showCancelButton: true,
                        cancelButtonText: 'Để sau'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = 'index.php?action=dangnhap';
                        }
                    });
                } else {
                    window.location.href = 'index.php?action=dangnhap';
                }
            } else {
                alert(data.message || 'Có lỗi xảy ra!');
            }
            return;
        }
        const icon = btn.querySelector('i');
        if (icon) {
            if (data.thich) {
                icon.className = 'fa-solid fa-heart text-danger';
                btn.setAttribute('title', 'Bỏ yêu thích');
            } else {
                icon.className = 'fa-regular fa-heart text-dark';
                btn.setAttribute('title', 'Thêm vào yêu thích');
            }
        }
        const badges = document.querySelectorAll('#badgeYeuthichNavbar, .gs-badge-yeuthich');
        badges.forEach(b => {
            b.textContent = data.tong;
        });
        if (typeof Swal !== 'undefined') {
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 1800,
                timerProgressBar: true
            });
            Toast.fire({
                icon: data.thich ? 'success' : 'info',
                title: data.thich ? 'Đã thêm vào yêu thích' : 'Đã bỏ khỏi yêu thích'
            });
        }
    })
    .catch(() => {
        window.location.href = 'index.php?action=xlyeuthich&sanpham_id=' + sanphamId;
    });
}

window.gsSoSanhPending = window.gsSoSanhPending || {};

function gsEscapeHtmlAttr(str) {
    return String(str || '').replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
}

function gsToggleSoSanh(btn, sanphamId, replaceOld) {
    if (!sanphamId) return;
    if (window.gsSoSanhPending[sanphamId]) return;
    window.gsSoSanhPending[sanphamId] = true;

    const url = 'index.php?action=ajax_sosanh_them&id=' + sanphamId + (replaceOld ? '&replace=1' : '');
    fetch(url, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(res => {
        if (!res.ok) throw new Error('HTTP ' + res.status);
        return res.json();
    })
    .then(data => {
        if (!data.ok) {
            if (typeof Swal !== 'undefined') {
                if (data.khac_danhmuc) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Khác loại hàng',
                        html: `<p class="mb-2">${data.message}</p><p class="text-muted small mb-0">Bạn có muốn xóa danh sách so sánh cũ để bắt đầu so sánh sản phẩm mới này không?</p>`,
                        showCancelButton: true,
                        confirmButtonText: 'Xóa cũ &amp; So sánh mới',
                        cancelButtonText: 'Giữ danh sách cũ',
                        confirmButtonColor: '#D02545'
                    }).then(result => {
                        if (result.isConfirmed) {
                            delete window.gsSoSanhPending[sanphamId];
                            gsToggleSoSanh(btn, sanphamId, true);
                        }
                    });
                } else {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Thông báo so sánh',
                        text: data.message,
                        confirmButtonColor: '#D02545'
                    });
                }
            } else {
                if (data.khac_danhmuc && confirm(data.message + '\n\nBạn có muốn xóa danh sách cũ để so sánh sản phẩm này không?')) {
                    delete window.gsSoSanhPending[sanphamId];
                    gsToggleSoSanh(btn, sanphamId, true);
                    return;
                }
                alert(data.message);
            }
            return;
        }

        if (replaceOld) {
            document.querySelectorAll('.gs-btn-compare i').forEach(ic => {
                ic.classList.remove('text-danger', 'text-warning');
                ic.classList.add('text-dark');
            });
            document.querySelectorAll('.gs-btn-compare').forEach(b => b.setAttribute('title', 'Thêm vào so sánh'));
            document.querySelectorAll('.gs-btn-detail-compare').forEach(b => {
                const txt = b.querySelector('.gs-compare-btn-text');
                if (txt) txt.textContent = 'So sánh';
                b.setAttribute('title', 'Thêm vào so sánh');
            });
        }

        document.querySelectorAll('.gs-btn-compare[data-id="' + sanphamId + '"]').forEach(b => {
            const ic = b.querySelector('i');
            if (ic) {
                if (data.sosanh) {
                    ic.classList.remove('text-dark', 'text-white');
                    ic.classList.add('text-danger');
                    b.setAttribute('title', 'Bỏ so sánh');
                } else {
                    ic.classList.remove('text-danger', 'text-warning');
                    ic.classList.add('text-dark');
                    b.setAttribute('title', 'Thêm vào so sánh');
                }
            }
        });

        document.querySelectorAll('.gs-btn-detail-compare[data-id="' + sanphamId + '"]').forEach(b => {
            const txt = b.querySelector('.gs-compare-btn-text');
            if (txt) {
                txt.textContent = data.sosanh ? 'Đang so sánh' : 'So sánh';
            }
            b.setAttribute('title', data.sosanh ? 'Bỏ so sánh' : 'Thêm vào so sánh');
        });

        gsCapNhatCompareDock(data);

        if (typeof Swal !== 'undefined') {
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 1800,
                timerProgressBar: true
            });
            Toast.fire({
                icon: data.sosanh ? 'success' : 'info',
                title: data.sosanh ? 'Đã thêm vào so sánh' : 'Đã bỏ khỏi so sánh'
            });
        }
    })
    .catch(err => {
        console.error('Lỗi so sánh:', err);
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'error',
                title: 'Không thể cập nhật so sánh',
                text: 'Vui lòng thử lại sau ít giây.',
                confirmButtonColor: '#D02545'
            });
        } else {
            alert('Không thể cập nhật so sánh, vui lòng thử lại!');
        }
    })
    .finally(() => {
        delete window.gsSoSanhPending[sanphamId];
    });
}

function gsBoSoSanhDock(sanphamId) {
    gsToggleSoSanh(null, sanphamId);
}

function gsXoaTatCaSoSanh() {
    fetch('index.php?action=ajax_sosanh_xoatatca', {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(data => {
        const dock = document.getElementById('gsCompareDock');
        if (dock) dock.style.display = 'none';
        if (typeof window.gsDongBoViTriNoi === 'function') window.gsDongBoViTriNoi();

        const badge = document.getElementById('badgeSosanhNavbar');
        if (badge) badge.textContent = '0';

        document.querySelectorAll('.gs-btn-compare i').forEach(ic => {
            ic.classList.remove('text-danger', 'text-warning');
            ic.classList.add('text-dark');
        });
        document.querySelectorAll('.gs-btn-detail-compare').forEach(b => {
            const txt = b.querySelector('.gs-compare-btn-text');
            if (txt) txt.textContent = 'So sánh';
        });

        if (window.location.href.includes('action=sosanh')) {
            window.location.reload();
        }
    })
    .catch(() => {
        window.location.href = 'index.php?action=ajax_sosanh_xoatatca';
    });
}

function gsCapNhatCompareDock(data) {
    const dock = document.getElementById('gsCompareDock');
    const badgeNavbar = document.getElementById('badgeSosanhNavbar');
    const countBadge = document.getElementById('gsCompareDockCount');
    const container = document.getElementById('gsCompareDockItems');

    if (badgeNavbar) badgeNavbar.textContent = data.count;

    if (!dock) return;

    if (data.count <= 0) {
        dock.style.display = 'none';
        if (typeof window.gsDongBoViTriNoi === 'function') window.gsDongBoViTriNoi();
        return;
    }

    if (dock.dataset.isComparePage !== '1') {
        dock.style.display = 'block';
    }
    if (countBadge) countBadge.textContent = data.count + '/3';
    if (typeof window.gsDongBoViTriNoi === 'function') window.gsDongBoViTriNoi();

    if (container && data.items) {
        container.innerHTML = data.items.map(it => `
            <div class="position-relative gs-dock-item" data-id="${it.id}" title="${gsEscapeHtmlAttr(it.tensanpham)}">
                <img src="${gsEscapeHtmlAttr(it.hinhanh)}" class="rounded-2 border" style="width: 38px; height: 38px; object-fit: cover; background: #fff;" onerror="gsOnErrorImg(this)">
                <button type="button" class="btn btn-danger btn-sm p-0 rounded-circle position-absolute top-0 start-100 translate-middle d-flex align-items-center justify-content-center" style="width: 16px; height: 16px; font-size: 10px;" onclick="gsBoSoSanhDock(${it.id})">×</button>
            </div>
        `).join('');
    }
}
</script>

<?php
$dsDockIds = isset($_SESSION['gs_sosanh']) && is_array($_SESSION['gs_sosanh']) ? $_SESSION['gs_sosanh'] : array();
$dsDockItems = (!empty($dsDockIds) && isset($sp)) ? $sp->laysanphamtheomangid($dsDockIds) : array();
$dockCount = count($dsDockIds);
$laTrangSoSanh = (isset($_REQUEST['action']) && $_REQUEST['action'] === 'sosanh');
$hienCompareDock = ($dockCount > 0 && !$laTrangSoSanh);
?>
<div id="gsCompareDock" data-is-compare-page="<?php echo $laTrangSoSanh ? '1' : '0'; ?>" class="gs-compare-dock shadow-lg" style="display: <?php echo $hienCompareDock ? 'block' : 'none'; ?>; position: fixed; bottom: 0; left: 0; right: 0; z-index: 1040; background: rgba(255, 255, 255, 0.94); backdrop-filter: blur(12px); border-top: 1px solid rgba(208, 37, 69, 0.25);">
    <div class="container d-flex align-items-center justify-content-between flex-wrap gap-2 py-2">
        <div class="d-flex align-items-center gap-3">
            <div class="d-flex align-items-center gap-2">
                <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold" style="width: 32px; height: 32px; background: #D02545;">
                    <i class="fa-solid fa-code-compare"></i>
                </div>
                <span class="text-dark fw-bold d-none d-sm-inline">So sánh:</span>
                <span class="badge text-white fw-bold" style="background: #141414;" id="gsCompareDockCount"><?php echo $dockCount; ?>/3</span>
            </div>
            <div class="d-flex align-items-center gap-2" id="gsCompareDockItems">
                <?php foreach ($dsDockItems as $it): 
                    $thumb = !empty($it['hinhanh']) ? '../assets/images/products/' . $it['hinhanh'] : '../assets/images/systems/no-image.png';
                ?>
                    <div class="position-relative gs-dock-item" data-id="<?php echo (int)$it['id']; ?>" title="<?php echo htmlspecialchars($it['tensanpham']); ?>">
                        <img src="<?php echo htmlspecialchars($thumb); ?>" class="rounded-2 border" style="width: 38px; height: 38px; object-fit: cover; background: #fff;" onerror="gsOnErrorImg(this)">
                        <button type="button" class="btn btn-danger btn-sm p-0 rounded-circle position-absolute top-0 start-100 translate-middle d-flex align-items-center justify-content-center" style="width: 16px; height: 16px; font-size: 10px;" onclick="gsBoSoSanhDock(<?php echo (int)$it['id']; ?>)">×</button>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn-gs btn-gs--outline btn-gs--xs" onclick="gsXoaTatCaSoSanh()">
                Xóa hết
            </button>
            <a href="index.php?action=sosanh" class="btn-gs btn-gs--primary btn-gs--xs">
                So sánh ngay
            </a>
        </div>
    </div>
</div>

<?php include(__DIR__ . '/bmi-popup.php'); ?>

</body>
</html>
