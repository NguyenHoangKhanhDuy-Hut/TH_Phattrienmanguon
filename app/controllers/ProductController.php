<?php

require_once 'app/models/ProductModel.php';

class ProductController
{
    private $products = [];

    public function __construct()
    {
        session_start();

        if (isset($_SESSION['products'])) {
            $this->products = $_SESSION['products'];
        }
    }

    public function index()
    {
        $this->list();
    }

    // Danh sách sản phẩm
    public function list()
    {
        $products = $this->products;

        include 'app/views/product/list.php';
    }

    // Thêm sản phẩm
    public function add()
    {
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $name = $_POST['name'];
            $description = $_POST['description'];
            $price = $_POST['price'];

            // Validate
            if (empty($name)) {
                $errors[] = 'Tên sản phẩm là bắt buộc.';
           // } elseif (strlen($name) < 10 || strlen($name) > 100) {
             //   $errors[] = 'Tên sản phẩm phải từ 10 - 100 ký tự.';
            }

            if (!is_numeric($price) || $price <= 0) {
                $errors[] = 'Giá phải lớn hơn 0.';
            }

            // Upload ảnh
            $image = "";

            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {

                $targetDir = "public/images/";

                // Tạo thư mục nếu chưa có
                if (!file_exists($targetDir)) {
                    mkdir($targetDir, 0777, true);
                }

                $imageName = time() . "_" . basename($_FILES["image"]["name"]);

                $targetFile = $targetDir . $imageName;

                move_uploaded_file(
                    $_FILES["image"]["tmp_name"],
                    $targetFile
                );

                $image = $imageName;
            }

            // Không có lỗi
            if (empty($errors)) {

                $id = count($this->products) + 1;

                $product = new ProductModel(
                    $id,
                    $name,
                    $description,
                    $price,
                    $image
                );

                $this->products[] = $product;

                $_SESSION['products'] = $this->products;

                header('Location: /project_BanHang/Product/list');
                exit();
            }
        }

        include 'app/views/product/add.php';
    }

    // Sửa sản phẩm
    public function edit($id)
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            foreach ($this->products as $key => $product) {

                if ($product->getID() == $id) {

                    $this->products[$key]->setName($_POST['name']);

                    $this->products[$key]->setDescription($_POST['description']);

                    $this->products[$key]->setPrice($_POST['price']);

                    // Upload ảnh mới
                    if (
                        isset($_FILES['image']) &&
                        $_FILES['image']['error'] == 0
                    ) {

                        $targetDir = "public/images/";

                        $imageName = time() . "_" .
                            basename($_FILES["image"]["name"]);

                        $targetFile = $targetDir . $imageName;

                        move_uploaded_file(
                            $_FILES["image"]["tmp_name"],
                            $targetFile
                        );

                        $this->products[$key]->setImage($imageName);
                    }

                    break;
                }
            }

            $_SESSION['products'] = $this->products;

            header('Location: /project_BanHang/Product/list');
            exit();
        }

        foreach ($this->products as $product) {

            if ($product->getID() == $id) {

                include 'app/views/product/edit.php';

                return;
            }
        }

        die('Product not found');
    }

    // Xóa sản phẩm
    public function delete($id)
    {
        foreach ($this->products as $key => $product) {

            if ($product->getID() == $id) {

                // Xóa ảnh
                $imagePath = "public/images/" . $product->getImage();

                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }

                unset($this->products[$key]);

                break;
            }
        }

        $this->products = array_values($this->products);

        $_SESSION['products'] = $this->products;

        header('Location: /project_BanHang/Product/list');
        exit();
    }
}
?>