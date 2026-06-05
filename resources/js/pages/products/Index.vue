<script setup lang="ts">
import { useForm, Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import products from '@/routes/products';

const props = defineProps({
  allProduct: {
    type: Array,
    required: true,
  },
  filters: {
    type: Object,
    required: true,
  }
});


defineOptions({
  layout: {
    breadcrumbs: [
      {
        title: 'Products',
        href: products.index(),
      },
    ],
  },
});

const form = useForm({
  name: '',
  price: '',
  description: '',
});

const search = ref(props.filters.search ?? '');

const performSearch = () => {
  router.get('/products', {
    search: search.value,
  },
    {
      preserveState: true,
      replace: true,
    })
}

const submit = () => {
  form.post('/products', {
    onSuccess: () => form.reset(),
  });
};

</script>


<template>

  <Head title="Product" />
  <div class="p-6">
    <h1 class="text-2xl text-center font-bold mb-4">Add Product</h1>

    <form @submit.prevent="submit" class="mb-8 space-y-4">
      <div class="space-y-2">
        <label for="name">Product Name</label>
        <input v-model="form.name" type="text" placeholder="e.g. Laptop" class="border p-2 w-full rounded-lg">
        <div v-if="form.errors.name" class="border border-red-900 rounded-lg p-2 bg-red-900/10">{{ form.errors.name }}
        </div>
      </div>
      <div class="space-y-2">
        <label for="name">Product Price</label>
        <input v-model="form.price" type="number" placeholder="e.g. 799.99" class="border p-2 w-full rounded-lg">
        <div v-if="form.errors.price" class="border border-red-900 rounded-lg p-2 bg-red-900/10">{{ form.errors.price }}
        </div>
      </div>
      <div>
        <label for="name">Product Details</label>
        <textarea v-model="form.description" placeholder="e.g. Product description"
          class="border p-2 w-full rounded-lg"></textarea>
        <div v-if="form.errors.description">{{ form.errors.description }}</div>
      </div>
      <button :disabled="form.processing" type="submit" class="px-4 py-2 border rounded-lg">Add Product</button>
    </form>

    <div class="mb-6">
      <input v-model="search" @input="performSearch" type="text" placeholder="Search product"
        class="border-2 p-2 rounded-lg w-full">

    </div>


    <h1 class="text-2xl text-center font-bold my-4">All Products</h1>

    <div v-if="allProduct?.length === 0">
      No products found
    </div>
    <ul v-else>

      <li v-for="product in allProduct" :key="product.id" class="mb-4 border-b pb-2">
        <h2 class="font-semibold">{{ product.name }}</h2>
        <p>Price: ${{ product.price }}</p>
        <p>{{ product.description }}</p>
      </li>
    </ul>
  </div>
</template>