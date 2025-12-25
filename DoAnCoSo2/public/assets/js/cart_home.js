// ========================= ADD TO CART FROM INDEX PAGE =========================

document.addEventListener("DOMContentLoaded", function () {

    const buttons = document.querySelectorAll(".BtnGioHang");

    buttons.forEach(btn => {
        btn.addEventListener("click", function () {
            const parent = btn.closest("[data-id]");

            if (!parent) {
                alert("Không tìm thấy ID sản phẩm!");
                return;
            }

            const productId = parent.getAttribute("data-id");

            fetch("../app/Controllers/add_to_cart.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded"
                },
                body: "product_id=" + productId
            })
                .then(res => res.text())
                .then(data => {

                    if (data === "NOT_LOGIN") {
                        alert("Bạn cần đăng nhập để thêm giỏ hàng!");
                    }
                    else if (data === "SUCCESS") {
                        alert("Đã thêm sản phẩm vào giỏ hàng!");
                    }
                    else {
                        alert("Lỗi: " + data);
                    }
                })
                .catch(err => console.error("Lỗi fetch:", err));
        });
    });

});
