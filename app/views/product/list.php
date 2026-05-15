<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách sản phẩm</title>

    <link rel="stylesheet" href="/project_BanHang/public/css/list.css">
</head>

<body>

<div class="container">

    <h1>🛍️ Bike Store</h1>

    <!-- TOP BAR -->
    <div class="top-bar">

        <a href="/project_BanHang/Home/index" class="home-btn">🏠 Trang chủ</a>
        <a href="/project_BanHang/Product/add" class="add-btn">➕ Thêm sản phẩm</a>

    </div>

    <!-- SEARCH + FILTER -->
    <div class="filter-box">

        <input type="text" id="searchInput" placeholder="🔍 Tìm kiếm sản phẩm...">

        <select id="sortSelect">
            <option value="default">Sắp xếp</option>
            <option value="az">A → Z</option>
            <option value="za">Z → A</option>
            <option value="priceAsc">Giá tăng dần</option>
            <option value="priceDesc">Giá giảm dần</option>
        </select>

    </div>

    <!-- PRODUCTS -->
    <div class="product-grid" id="productGrid">

        <?php foreach ($products as $product): ?>

            <div class="product-card"
                 data-name="<?php echo strtolower($product->getName()); ?>"
                 data-price="<?php echo $product->getPrice(); ?>">

                <div class="image-box">

                    <img src="/project_BanHang/public/images/<?php echo $product->getImage(); ?>">

                    <span class="price-tag">
                        <?php echo $product->getPrice(); ?>₫
                    </span>

                </div>

                <div class="product-content">

                    <h3><?php echo $product->getName(); ?></h3>

                    <p class="desc">
                        <?php echo $product->getDescription(); ?>
                    </p>

                    <div class="actions">

                        <a class="edit-btn"
                           href="/project_BanHang/Product/edit/<?php echo $product->getID(); ?>">
                            ✏️ Sửa
                        </a>

                        <a class="delete-btn"
                           href="/project_BanHang/Product/delete/<?php echo $product->getID(); ?>"
                           onclick="return confirm('Xóa sản phẩm này?')">
                            🗑️ Xóa
                        </a>

                    </div>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

</div>

<!-- SCRIPT -->
<script>
// SEARCH REALTIME
const searchInput = document.getElementById("searchInput");
const cards = document.querySelectorAll(".product-card");

searchInput.addEventListener("input", function () {
    const value = this.value.toLowerCase();

    cards.forEach(card => {
        const name = card.getAttribute("data-name");

        card.style.display = name.includes(value) ? "block" : "none";
    });
});

// SORT
const sortSelect = document.getElementById("sortSelect");
const grid = document.getElementById("productGrid");

sortSelect.addEventListener("change", function () {

    let cardsArray = Array.from(cards);
    let type = this.value;

    if (type === "az") {
        cardsArray.sort((a, b) =>
            a.getAttribute("data-name").localeCompare(b.getAttribute("data-name"))
        );
    }

    if (type === "za") {
        cardsArray.sort((a, b) =>
            b.getAttribute("data-name").localeCompare(a.getAttribute("data-name"))
        );
    }

    if (type === "priceAsc") {
        cardsArray.sort((a, b) =>
            a.getAttribute("data-price") - b.getAttribute("data-price")
        );
    }

    if (type === "priceDesc") {
        cardsArray.sort((a, b) =>
            b.getAttribute("data-price") - a.getAttribute("data-price")
        );
    }

    cardsArray.forEach(card => grid.appendChild(card));
});
</script>

<!-- FOOTER -->
<footer class="footer">

    <div class="footer-content">

        <p>🚲 Bike Store - Website bán xe đạp hiện đại</p>

        <p>📞 Hotline: 0123 456 789 | 📧 support@bikestore.com</p>

        <p>© 2026 All rights reserved</p>

    </div>

</footer>

</body>
</html>