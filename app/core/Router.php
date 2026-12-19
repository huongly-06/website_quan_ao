<?php

class Router
{
    public function dispatch($page, $conn)
    {
        switch ($page) {

            case 'trangchu':
                header("Location: ../app/controllers/customer/HomeController.php");
                exit;

            case 'sanpham':
            header("Location: ../app/controllers/customer/ProductController.php");
            exit;

            case 'giohang':
                require_once __DIR__ .
                    '/../controllers/customer/CartController.php';

                $controller = new CartController();
                $controller->index($conn);
                break;

            case 'donhang':
                require_once __DIR__ .
                    '/../controllers/customer/OrderController.php';

                $controller = new OrderController();
                $controller->index($conn);
                break;

            case 'dangnhap':
                echo "Đăng nhập";
                break;

            case 'dangky':
                echo "Đăng ký";
                break;

            case 'admin':
                echo "Trang quản trị";
                break;
            
            case 'them_giohang':
                require_once __DIR__ .
                    '/../controllers/customer/CartController.php';

                $controller = new CartController();
                $controller->them($conn);
                break;

            case 'capnhat_giohang':
                require_once __DIR__ .
                    '/../controllers/customer/CartController.php';

                $controller = new CartController();
                $controller->capNhat($conn);
                break;

            case 'xoa_giohang':
                require_once __DIR__ .
                    '/../controllers/customer/CartController.php';

                $controller = new CartController();
                $controller->xoa($conn);
                break;

            case 'dathang':
                require_once __DIR__ .
                    '/../controllers/customer/OrderController.php';

                $controller = new OrderController();
                $controller->checkout($conn);
                break;

            case 'tao_donhang':
                require_once __DIR__ .
                    '/../controllers/customer/OrderController.php';

                $controller = new OrderController();
                $controller->datHang($conn);
                break;

            case 'dathang_thanhcong':
                require_once __DIR__ .
                    '/../controllers/customer/OrderController.php';

                $controller = new OrderController();
                $controller->thanhCong();
                break;

            case 'chitiet_donhang':
                require_once __DIR__ .
                    '/../controllers/customer/OrderController.php';

                $controller = new OrderController();
                $controller->chiTiet($conn);
                break;

            case 'huy_donhang':
                require_once __DIR__ .
                    '/../controllers/customer/OrderController.php';

                $controller = new OrderController();
                $controller->huy($conn);
                break;

            case 'admin_donhang':
                require_once __DIR__ .
                    '/../controllers/admin/OrderController.php';

                $controller = new AdminOrderController();
                $controller->index($conn);
                break;

            case 'admin_chitiet_donhang':
                require_once __DIR__ .
                    '/../controllers/admin/OrderController.php';

                $controller = new AdminOrderController();
                $controller->chiTiet($conn);
                break;

            case 'admin_capnhat_trangthai':
                require_once __DIR__
                    . '/../controllers/admin/OrderController.php';

                $controller = new AdminOrderController();
                $controller->capNhatTrangThai($conn);
                break;

            case 'admin_thongke':
                require_once __DIR__
                    . '/../controllers/admin/OrderController.php';

                $controller = new AdminOrderController();
                $controller->thongKe($conn);
                break;

            default:
                http_response_code(404);
                echo "Không tìm thấy trang";
                break;
        }
    }
}