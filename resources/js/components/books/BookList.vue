<template>
  <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 sm:px-0 mb-4 flex justify-between items-center">
      <h1 class="text-2xl font-semibold text-gray-900">書籍一覧</h1>
      <router-link
        to="/books/create"
        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
      >
        新規登録
      </router-link>
    </div>

    <BookSearch
      :searchQuery="searchQuery"
      :ndcQuery="ndcQuery"
      @search="handleSearch"
    />

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 mt-6">
      <div
        v-for="book in books"
        :key="book.id"
        class="bg-white overflow-hidden shadow rounded-lg"
      >
        <div class="p-5">
          <div class="flex items-center justify-between">
            <div class="flex-1 truncate">
              <div class="flex items-center space-x-3">
                <h3 class="text-lg font-medium text-gray-900 truncate">
                  {{ book.title }}
                </h3>
              </div>
            </div>
          </div>
          <div class="mt-2">
            <p class="text-sm text-gray-500">{{ book.author }}</p>
            <p class="text-sm text-gray-500">{{ book.publisher }}</p>
            <p class="text-sm text-gray-500">ISBN: {{ book.isbn }}</p>
            <p class="text-sm text-gray-500">NDC: {{ book.ndc }}</p>
          </div>
        </div>
        <div class="bg-gray-50 px-5 py-3">
          <div class="text-sm">
            <router-link
              :to="{ name: 'books.show', params: { id: book.id }}"
              class="font-medium text-indigo-600 hover:text-indigo-500"
            >
              詳細を見る
            </router-link>
          </div>
        </div>
      </div>
    </div>

    <Pagination
      v-if="pagination"
      :pagination="pagination"
      @page-changed="handlePageChange"
      class="mt-6"
    />
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import Pagination from '../shared/Pagination.vue';
import BookSearch from './BookSearch.vue';

const books = ref([]);
const pagination = ref(null);
const searchQuery = ref('');
const ndcQuery = ref('');

const fetchBooks = async (page = 1) => {
  try {
    const response = await axios.get('/api/books', {
      params: {
        page,
        search: searchQuery.value,
        ndc: ndcQuery.value
      }
    });
    books.value = response.data.data;
    pagination.value = response.data.meta;
  } catch (error) {
    console.error('Error fetching books:', error);
  }
};

const handlePageChange = (page) => {
  fetchBooks(page);
};

const handleSearch = ({ search, ndc }) => {
  searchQuery.value = search;
  ndcQuery.value = ndc;
  fetchBooks(1);
};

onMounted(() => {
  fetchBooks();
});
</script>
