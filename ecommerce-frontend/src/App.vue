<template>
  <div>
    <h1>My E-commerce Store</h1>
    <ProductList ref="productList"/>
    <Cart :cart="$refs.productList?.cart || []"/>
  </div>
</template>

<script>
import ProductList from './components/ProductList.vue';
import Cart from './components/Cart.vue';


export default {
  components: { ProductList, Cart }
}
</script>