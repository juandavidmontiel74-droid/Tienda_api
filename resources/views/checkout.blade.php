<h1>checkout</h1>

<div class="resumen">
    <form action="/checkout" method="post">
        <div id="product">
        
      </div>
      <button type="submit">Enviar</button> 
      @csrf
    </form>
</div>

<script>


let carrito = JSON.parse(localStorage.getItem('carrito'))
let divproduct = document.getElementById("product")
carrito.map(product => {
    divproduct.innerHTML += `
        <p>${product.cantidad}-${product.name} - ${product.cantidad * product.price}</p>
    `
     
    divproduct.innerHTML +=`<input type='hidden' name='product_id[]' value=${product.id}>`
    divproduct.innerHTML +=`<input type='hidden' name='price[]' value=${product.price}>`
    divproduct.innerHTML +=`<input type='hidden' name='cantidad[]' value=${product.cantidad}>`
})

</script>