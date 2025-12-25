// ========================= ADD TO CART FUNCTION =========================

document.addEventListener("DOMContentLoaded", function () {

    const addBtn = document.querySelector(".btn-add-cart");

    if (!addBtn) return; // Không có nút thì không chạy

    addBtn.addEventListener("click", function () {

        if (typeof CURRENT_PRODUCT_ID === "undefined") {
            alert("Không tìm thấy ID sản phẩm!");
            return;
        }

        fetch("../app/Controllers/add_to_cart.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: "product_id=" + CURRENT_PRODUCT_ID
        })
            .then(res => res.text())
            .then(data => {

                if (data === "NOT_LOGIN") {
                    alert("Bạn cần đăng nhập để thêm sản phẩm vào giỏ!");
                }
                else if (data === "SUCCESS") {
                    alert("Đã thêm vào giỏ hàng thành công!");
                }
                else {
                    alert("Lỗi: " + data);
                }

            })
            .catch(err => console.error(err));
    });
});
