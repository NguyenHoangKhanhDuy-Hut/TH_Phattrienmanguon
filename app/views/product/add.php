<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm sản phẩm</title>

    <link
        rel="stylesheet"
        href="/project_BanHang/public/css/add.css"
    >
</head>

<body>

<div class="container">

    <div class="card">

        <h1>✨ Thêm sản phẩm mới</h1>

        <?php if (!empty($errors)): ?>

            <div class="error-box">

                <ul>

                    <?php foreach ($errors as $error): ?>

                        <li>
                            <?php echo htmlspecialchars(
                                $error,
                                ENT_QUOTES,
                                'UTF-8'
                            ); ?>
                        </li>

                    <?php endforeach; ?>

                </ul>

            </div>

        <?php endif; ?>

        <form
            method="POST"
            action="/project_BanHang/Product/add"
            enctype="multipart/form-data"
        >

            <div class="form-group">

                <label>Tên sản phẩm</label>

                <input
                    type="text"
                    name="name"
                    placeholder="Nhập tên sản phẩm..."
                    required
                >

            </div>

            <div class="form-group">

                <label>Mô tả sản phẩm</label>

                <textarea
                    name="description"
                    placeholder="Nhập mô tả sản phẩm..."
                    required
                ></textarea>

            </div>

            <div class="form-group">

                <label>Giá sản phẩm</label>

                <input
                    type="number"
                    name="price"
                    placeholder="Nhập giá sản phẩm..."
                    required
                >

            </div>

            <div class="form-group">

                <label>Ảnh sản phẩm</label>

                <input
                    type="file"
                    name="image"
                    accept="image/*"
                >

            </div>
            <div class="preview-box">

    <h3>👀 Xem trước sản phẩm</h3>

    <img id="preview-img" class="preview-img" />

    <p><b>Tên:</b> <span id="p-name">---</span></p>
    <p><b>Mô tả:</b> <span id="p-desc">---</span></p>
    <p><b>Giá:</b> <span id="p-price">---</span> VNĐ</p>

</div>

            <button type="submit">
                ➕ Thêm sản phẩm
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

<script>
const nameInput = document.querySelector('input[name="name"]');
const descInput = document.querySelector('textarea[name="description"]');
const priceInput = document.querySelector('input[name="price"]');
const fileInput = document.querySelector('input[name="image"]');

const previewImg = document.getElementById('preview-img');
const pName = document.getElementById('p-name');
const pDesc = document.getElementById('p-desc');
const pPrice = document.getElementById('p-price');

// text preview
nameInput.addEventListener('input', () => {
    pName.textContent = nameInput.value || '---';
});

descInput.addEventListener('input', () => {
    pDesc.textContent = descInput.value || '---';
});

priceInput.addEventListener('input', () => {
    pPrice.textContent = priceInput.value || '---';
});

// image preview
fileInput.addEventListener('change', function () {
    const file = this.files[0];

    if (file) {
        const reader = new FileReader();

        reader.onload = function (e) {
            previewImg.src = e.target.result;
            previewImg.style.display = "block";
        }

        reader.readAsDataURL(file);
    }
});
</script>

</body>
</html>