<?php

class Controller
{
    // Gọi file giao diện và truyền dữ liệu
    public function view($view, $data = [])
    {
        $file = __DIR__ . '/../views/' . $view . '.php';

        if (file_exists($file)) {
            require $file;
        } else {
            echo "Không tìm thấy giao diện";
        }
    }

    // Chuyển hướng sang trang khác
    public function redirect($url)
    {
        header("Location: " . $url);
        exit;
    }
}