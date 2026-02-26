<template>
  <div>
    <h2>Cart</h2>
    <ul>
      <li v-for="(item, i) in cart" :key="i">
        {{ item.name }} - {{ item.price }} AED
      </li>
    </ul>
    <button @click="placeOrder" :disabled="!cart.length">Place Order</button>
  </div>
</template>

<script>
import axios from '../axios';

export default {
  props: ['cart'],
  methods: {
    async placeOrder() {
      const payload = {
        customer_name: "Test User",
        customer_email: "test@example.com",
        items: this.cart.map(p => ({ product_id: p.id, quantity: 1 }))
      };
      try {
        const res = await axios.post('/orders', payload);
        alert('Order placed! ID: ' + res.data.id);
      } catch (err) {
        alert('Error placing order: ' + err.message);
      }
    }
  }
}
</script>