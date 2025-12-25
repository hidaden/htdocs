const adressbtn = document.querySelector('#adress-form')
const adressclose = document.querySelector('#adress-close')
adressbtn.addEventListener("click", function () {
    document.querySelector('.adress-form').style.display = "flex"
})
adressclose.addEventListener("click", function () {
    document.querySelector('.adress-form').style.display = "none"
})
// --------------------slider-------------------------------------------------
const rightbtn = document.querySelector('.fa-chevron-right')
const leftbtn = document.querySelector('.fa-chevron-left')
const imgNumber = document.querySelectorAll('.slider-content-left-top img')
let index = 0


rightbtn.addEventListener("click", function () {
    index = index + 1
    if (index > imgNumber.length - 1) {
        index = 0
        document.querySelector('.slider-content-left-top').style.right = index * 100 + "%"
    } else {
        document.querySelector('.slider-content-left-top').style.right = index * 100 + "%"
    }

})

leftbtn.addEventListener("click", function () {
    index = index - 1
    if (index < 0) {
        index = imgNumber.length - 1
        document.querySelector('.slider-content-left-top').style.right = index * 100 + "%"
    } else {
        document.querySelector('.slider-content-left-top').style.right = index * 100 + "%"
    }

})
// --------------------slider product-------------------------------------------------
const rightbtn_2 = document.querySelector('.fa-chevron-right-2')
const leftbtn_2 = document.querySelector('.fa-chevron-left-2')
const number = document.querySelectorAll('.slider-product-one-content-items')
let index_2 = 0
rightbtn_2.addEventListener("click", function () {
    index_2 = index_2 + 1
    if (index_2 > number.length - 1) {
        index_2 = 0
        document.querySelector('.items-container').style.right = index_2 * 100 + "%"
    } else {
        document.querySelector('.items-container').style.right = index_2 * 100 + "%"
    }

})

leftbtn_2.addEventListener("click", function () {
    index_2 = index_2 - 1
    if (index_2 < 0) {
        index_2 = number.length - 1
        document.querySelector('.items-container').style.right = index_2 * 100 + "%"
    } else {
        document.querySelector('.items-container').style.right = index_2 * 100 + "%"
    }

})
// --------------------------product gallery--------------------------------------
const btnmore = document.querySelector('#btnMore')
btnmore.addEventListener("click", function () {
    const itemHidden = document.querySelectorAll('.Hidden')
    itemHidden.forEach(function (ih) {
        ih.style.display = "block"
    })
})
//-------------------------------------Laptop noi bat-------------------------------------------
const btnmore_laptop = document.querySelector('#btnMore_laptop')
btnmore_laptop.addEventListener("click", function () {
    const itemHidden_laptop = document.querySelectorAll('.Hidden_laptop')
    itemHidden_laptop.forEach(function (ih) {
        ih.style.display = "block"
    })
})
//----------------------------------------Cart-----------------------------------------------------
const btn_themVaoGH = document.querySelectorAll('.BtnGioHang')
btn_themVaoGH.forEach(function (button, index) {
    button.addEventListener("click", function (event) {
        {
            var product = this.parentElement
            var productImg = product.querySelector("img").src
            var productName = product.querySelector("li:first-child").innerText
            var productPrice = product.querySelector("li:nth-child(4) span").innerText
            addcart(productImg, productName, productPrice)
        }
    })
})
// add-cart
function addcart(productImg, productName, productPrice) {
    var addtr = document.createElement("tr")
    var trcontent = ' <tr> <td style="display: flex;align-items: center;"><img  src="' + productImg + '"   style="width: 70px;">' + productName + '</td> <td>  <p>' + productPrice + '</p> </td><td><input class="IPchange" type="number" value="1" min="1" style="width: 30px;outline: none;"></td>  <td class="cart-delete" style="cursor: pointer;">Xóa</td></tr>'
    addtr.innerHTML = trcontent
    var cartTable = document.querySelector("tbody")
    cartTable.append(addtr)
    carttotal()
    deleteCart()
}
// total cart
function carttotal() {
    var cartItem = document.querySelectorAll("tbody tr")
    totalC = 0
    for (var i = 0; i < cartItem.length; i++) {
        var inputValue = cartItem[i].querySelector("input").value
        // console.log(inputValue)
        var Price = cartItem[i].querySelector("p").innerText
        const PriceInt = parseInt(Price.split(".").join(""));
        // console.log(PriceInt)
        totalA = parseInt(inputValue) * parseInt(PriceInt)
        totalC = totalC + totalA
        // console.log(totalC)
    }
    var cartTotalA = document.querySelector(".price-total span")
    cartTotalA.innerHTML = totalC.toLocaleString('de-DE')
    inputChange()
}
// delete cart
function deleteCart() {
    var cartItem = document.querySelectorAll("tbody tr")
    for (var i = 0; i < cartItem.length; i++) {
        var product_2 = document.querySelectorAll(".cart-delete")
        product_2[i].addEventListener("click", function (event) {
            var cartDelete = event.target
            var cartItemmm = cartDelete.parentElement
            cartItemmm.remove()
            carttotal()
        })
    }
}
function inputChange() {
    var cartItem = document.querySelectorAll("tbody tr")

    for (var i = 0; i < cartItem.length; i++) {
        var inputValue = cartItem[i].querySelector("input")
        inputValue.addEventListener("change", function () {
            carttotal()
        })
    }
}
//Hidden & Present Cart-----------------------
const cartHidden = document.querySelector(".fa-xmark")
console.log(cartHidden)
const cartPresent = document.querySelector(".carttt")
console.log(cartPresent)
cartPresent.addEventListener("click", function () {
    document.querySelector(".cart").style.right = "0"
})
cartHidden.addEventListener("click", function () {
    document.querySelector(".cart").style.right = "-100%"
})

