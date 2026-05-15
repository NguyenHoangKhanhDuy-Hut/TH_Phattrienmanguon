<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa sản phẩm</title>

    <link
        rel="stylesheet"
        href="/project_BanHang/public/css/edit.css"
    >
</head>

<body>

<div class="container">

    <div class="card">

        <h1>🛠️ Sửa sản phẩm</h1>

        <form
            method="POST"
            enctype="multipart/form-data"
        >

            <div class="form-group">

                <label>Tên sản phẩm</label>

                <input
                    type="text"
                    name="name"
                    value="<?php echo htmlspecialchars($product->getName()); ?>"
                    required
                >

            </div>

            <div class="form-group">

                <label>Mô tả</label>

                <textarea
                    name="description"
                    required
                ><?php echo htmlspecialchars($product->getDescription()); ?></textarea>

            </div>

            <div class="form-group">

                <label>Giá</label>

                <input
                    type="number"
                    name="price"
                    value="<?php echo htmlspecialchars($product->getPrice()); ?>"
                    required
                >

            </div>

            <div class="form-group">

                <label>Ảnh hiện tại</label>

                <?php if ($product->getImage()): ?>

                    <img
                        src="/project_BanHang/public/images/<?php echo $product->getImage(); ?>"
                        class="preview-img"
                    >

                <?php else: ?>

                    <p>Chưa có ảnh</p>

                <?php endif; ?>

            </div>

            <div class="form-group">

                <label>Chọn ảnh mới</label>

                <input
                    type="file"
                    name="image"
                    accept="image/*"
                >

            </div>

            <button type="submit">
                💾 Lưu thay đổi
            </button>

        </form>

        <a
            href="/project_BanHang/Product/list"
            class="back-link"
        >
            ← Quay lại danh sách
        </a>

    </div>

</div>

</body>
</html>