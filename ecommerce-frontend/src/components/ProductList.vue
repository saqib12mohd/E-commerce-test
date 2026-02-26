<template>
  <div class="page">
    <h2 class="title">Products</h2>

    <div v-if="loading" class="status">Loading...</div>
    <div v-if="error" class="error">{{ error }}</div>

    <div class="product-grid" v-if="products.length">
      <div class="card" v-for="product in products" :key="product.id">
        <img
          :src="product.imageSrc"
          :alt="product.name"
          class="product-image"
        />

        <h3 class="product-name">{{ product.name }}</h3>
        <p class="product-color">{{ product.color }}</p>
        <p class="product-price">{{ product.price }} AED</p>

        <button class="btn" @click="addToCart(product)">
          Add to Cart
        </button>
      </div>
    </div>
  </div>
</template>

<script>
import axios from "../axios";

export default {
  data() {
    return {
      products: [],
      loading: false,
      error: null,
      cart: [],
    };
  },
  methods: {
    async fetchProducts() {
      this.loading = true;
      try {
        const res = await axios.get("/products");
        this.products = res.data.map((p) => ({
          id: p.id,
          name: p.name,
          price: p.price,
          color: p.color || "N/A",
          imageSrc: p.image || "https://via.placeholder.com/300",
        }));
      } catch (err) {
        this.error = "Failed to load products";
      } finally {
        this.loading = false;
      }
    },
    addToCart(product) {
      this.cart.push(product);
      alert(product.name + " added to cart!");
    },
  },
  mounted() {
    this.fetchProducts();
  },
};
</script>

<style>
.page {
  padding: 20px;
  font-family: Arial, sans-serif;
}

.title {
  font-size: 22px;
  margin-bottom: 20px;
}

.status {
  color: #555;
}

.error {
  color: red;
}

.product-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
  gap: 20px;
}

.card {
  border: 1px solid #ddd;
  padding: 15px;
  border-radius: 6px;
  text-align: center;
  background: #fff;
}

.product-image {
  width: 100%;
  height: 180px;
  object-fit: cover;
  margin-bottom: 10px;
}

.product-name {
  font-size: 16px;
  margin: 5px 0;
}

.product-color {
  color: #666;
  font-size: 14px;
}

.product-price {
  font-weight: bold;
  margin: 10px 0;
}

.btn {
  padding: 8px 12px;
  border: none;
  background: #333;
  color: #fff;
  cursor: pointer;
  border-radius: 4px;
}

.btn:hover {
  background: #555;
}
</style>  