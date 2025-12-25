// ========================= CART ACTIONS =========================

document.addEventListener("DOMContentLoaded", function () {

    // ---- Hàm format tiền ----
    function formatMoney(number) {
        return number.toLocaleString("vi-VN") + "₫";
    }

    // ---- Cập nhật tổng tiền toàn giỏ ----
    function updateTotalPrice() {
        let total = 0;
        document.querySelectorAll(".cart-item").forEach(item => {
            const itemTotalText = item.querySelector(".item-total").textContent;
            const value = parseInt(itemTotalText.replace(/\D/g, "")) || 0;
            total += value;
        });
        const totalSpan = document.getElementById("total-price");
        if (totalSpan) {
            totalSpan.textContent = formatMoney(total);
        }
    }

    // ================== TĂNG / GIẢM SỐ LƯỢNG ==================
    document.querySelectorAll(".cart-item").forEach(item => {

        const cartId = item.getAttribute("data-cart-id");
        const price = parseInt(item.getAttribute("data-price")) || 0;
        const qtySpan = item.querySelector(".qty");
        const itemTotalDiv = item.querySelector(".item-total");

        const btnIncrease = item.querySelector(".increase");
        const btnDecrease = item.querySelector(".decrease");
        const btnRemove   = item.querySelector(".remove-btn");

        // ---- Tăng ----
        if (btnIncrease) {
            btnIncrease.addEventListener("click", function () {

                fetch("../app/Controllers/update_cart.php", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/x-www-form-urlencoded"
                    },
                    body: "cart_id=" + encodeURIComponent(cartId) + "&action=increase"
                })
                    .then(res => res.text())
                    .then(data => {
                        if (data === "NOT_LOGIN") {
                            alert("Bạn cần đăng nhập lại!");
                            return;
                        }
                        // Tự tăng trên UI
                        let qty = parseInt(qtySpan.textContent) || 0;
                        qty++;
                        qtySpan.textContent = qty;

                        const newItemTotal = price * qty;
                        itemTotalDiv.textContent = formatMoney(newItemTotal);

                        updateTotalPrice();
                    })
                    .catch(err => {
                        console.error("Lỗi tăng số lượng:", err);
                    });
            });
        }

        // ---- Giảm ----
        if (btnDecrease) {
            btnDecrease.addEventListener("click", function () {

                let currentQty = parseInt(qtySpan.textContent) || 0;
                if (currentQty <= 1) {
                    // Không giảm dưới 1, nếu muốn thì có thể hỏi xóa luôn
                    return;
                }

                fetch("../app/Controllers/update_cart.php", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/x-www-form-urlencoded"
                    },
                    body: "cart_id=" + encodeURIComponent(cartId) + "&action=decrease"
                })
                    .then(res => res.text())
                    .then(data => {
                        if (data === "NOT_LOGIN") {
                            alert("Bạn cần đăng nhập lại!");
                            return;
                        }
                        // Tự giảm trên UI
                        let qty = parseInt(qtySpan.textContent) || 0;
                        if (qty > 1) qty--;
                        qtySpan.textContent = qty;

                        const newItemTotal = price * qty;
                        itemTotalDiv.textContent = formatMoney(newItemTotal);

                        updateTotalPrice();
                    })
                    .catch(err => {
                        console.error("Lỗi giảm số lượng:", err);
                    });
            });
        }

        // ---- Xóa sản phẩm ----
        if (btnRemove) {
            btnRemove.addEventListener("click", function () {
                if (!confirm("Bạn có chắc muốn xóa sản phẩm này khỏi giỏ hàng?")) return;

                fetch("../app/Controllers/remove_cart.php", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/x-www-form-urlencoded"
                    },
                    body: "cart_id=" + encodeURIComponent(cartId)
                })
                    .then(res => res.text())
                    .then(data => {
                        if (data === "NOT_LOGIN") {
                            alert("Bạn cần đăng nhập lại!");
                            return;
                        }
                        // Xóa khỏi UI
                        item.remove();
                        updateTotalPrice();
                    })
                    .catch(err => {
                        console.error("Lỗi xóa sản phẩm:", err);
                    });
            });
        }
    });

    // Gọi 1 lần lúc load để đảm bảo tổng tiền đúng
    updateTotalPrice();
});
