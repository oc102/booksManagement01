<template>
  <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8" v-if="book">
    <div class="px-4 sm:px-0 mb-4">
      <div class="flex justify-between items-center">
        <h1 class="text-2xl font-semibold text-gray-900">書籍詳細</h1>
        <div class="flex space-x-3">
          <router-link
            :to="{ name: 'books.edit', params: { id: book.id }}"
            class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700"
          >
            編集
          </router-link>
          <button
            @click="handleDelete"
            class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700"
          >
            削除
          </button>
        </div>
      </div>
    </div>

    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
      <div class="px-4 py-5 sm:px-6">
        <h3 class="text-lg leading-6 font-medium text-gray-900">{{ book.title }}</h3>
        <p class="mt-1 max-w-2xl text-sm text-gray-500">{{ book.title_transcription }}</p>
      </div>
      <div class="border-t border-gray-200">
        <dl>
          <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
            <dt class="text-sm font-medium text-gray-500">著者</dt>
            <dd class="mt-1 text-sm text-gray-900 sm:col-span-2">{{ book.author }}</dd>
          </div>
          <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
            <dt class="text-sm font-medium text-gray-500">出版社</dt>
            <dd class="mt-1 text-sm text-gray-900 sm:col-span-2">{{ book.publisher }}</dd>
          </div>
          <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
            <dt class="text-sm font-medium text-gray-500">出版日</dt>
            <dd class="mt-1 text-sm text-gray-900 sm:col-span-2">{{ book.published_at }}</dd>
          </div>
          <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
            <dt class="text-sm font-medium text-gray-500">ページ数</dt>
            <dd class="mt-1 text-sm text-gray-900 sm:col-span-2">{{ book.pages }}ページ</dd>
          </div>
          <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
            <dt class="text-sm font-medium text-gray-500">受入種別</dt>
            <dd class="mt-1 text-sm text-gray-900 sm:col-span-2">{{ book.acceptance_type }}</dd>
          </div>
          <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
            <dt class="text-sm font-medium text-gray-500">受入年月日</dt>
            <dd class="mt-1 text-sm text-gray-900 sm:col-span-2">{{ book.acceptance_date }}</dd>
          </div>
          <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
            <dt class="text-sm font-medium text-gray-500">受入元</dt>
            <dd class="mt-1 text-sm text-gray-900 sm:col-span-2">{{ book.acceptance_source }}</dd>
          </div>
          <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
            <dt class="text-sm font-medium text-gray-500">価格</dt>
            <dd class="mt-1 text-sm text-gray-900 sm:col-span-2">{{ book.price }}円</dd>
          </div>
          <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
            <dt class="text-sm font-medium text-gray-500">ISBN</dt>
            <dd class="mt-1 text-sm text-gray-900 sm:col-span-2">{{ book.isbn }}</dd>
          </div>
          <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
            <dt class="text-sm font-medium text-gray-500">NDC分類</dt>
            <dd class="mt-1 text-sm text-gray-900 sm:col-span-2">{{ book.ndc }}</dd>
          </div>
        </dl>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import axios from 'axios';

const router = useRouter();
const route = useRoute();
const book = ref(null);

const fetchBook = async () => {
  try {
    const response = await axios.get(`/api/books/${route.params.id}`);
    book.value = response.data.data;
  } catch (error) {
    console.error('Error fetching book:', error);
  }
};

const handleDelete = async () => {
  if (!confirm('この書籍を削除してもよろしいですか？')) {
    return;
  }

  try {
    await axios.delete(`/api/books/${route.params.id}`);
    router.push({ name: 'books.index' });
  } catch (error) {
    console.error('Error deleting book:', error);
  }
};

onMounted(() => {
  fetchBook();
});
</script>
