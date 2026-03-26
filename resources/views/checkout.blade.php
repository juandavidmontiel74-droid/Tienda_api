<h1>checkout</h1>

<div class="resumen">
    <form action="/procesar" method="post">
        <div id="product">
        
      </div> 
    </form>
</div>

<script>
let carrito = JSON.parse(localStorage.getItem('carrito'))
let divproduct = document.getElementById("product")
carrito.map(product => {
    divproduct.innerHTML += `
        <p>${product.name} - Cantidad: ${product.cantidad} - $${product.cantidad * product.price}</p>
    `
     
    divprodct.innerHTML +=`<input name='product_id[]' value=${product.id}>`
    divprodct.innerHTML +=`<input name='price[]' value=${product.price}>`
    divprodct.innerHTML +=`<input name='cantidad[]' value=${product.cantidad}>`
})

</script>