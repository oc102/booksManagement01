<template>
  <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 sm:px-0 mb-4">
      <h1 class="text-2xl font-semibold text-gray-900">
        {{ isEdit ? '書籍編集' : '書籍登録' }}
      </h1>
    </div>

    <Alert
      v-if="alert.show"
      :type="alert.type"
      :message="alert.message"
      class="mb-4"
    />

    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
      <form @submit.prevent="handleSubmit" class="space-y-6 p-6">
        <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-2">
          <div class="sm:col-span-2">
            <label for="title" class="block text-sm font-medium text-gray-700">タイトル</label>
            <div class="mt-1">
              <input
                type="text"
                id="title"
                v-model="form.title"
                :class="{ 'border-red-300': errors.title }"
                class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md"
              >
            </div>
            <p v-if="errors.title" class="mt-2 text-sm text-red-600">{{ errors.title[0] }}</p>
          </div>

          <div class="sm:col-span-2">
            <label for="title_transcription" class="block text-sm font-medium text-gray-700">タイトルのフリガナ</label>
            <div class="mt-1">
              <input
                type="text"
                id="title_transcription"
                v-model="form.title_transcription"
                :class="{ 'border-red-300': errors.title_transcription }"
                class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md"
              >
            </div>
            <p v-if="errors.title_transcription" class="mt-2 text-sm text-red-600">{{ errors.title_transcription[0] }}</p>
          </div>

          <div>
            <label for="author" class="block text-sm font-medium text-gray-700">著者</label>
            <div class="mt-1">
              <input
                type="text"
                id="author"
                v-model="form.author"
                :class="{ 'border-red-300': errors.author }"
                class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md"
              >
            </div>
            <p v-if="errors.author" class="mt-2 text-sm text-red-600">{{ errors.author[0] }}</p>
          </div>

          <div>
            <label for="publisher" class="block text-sm font-medium text-gray-700">出版社</label>
            <div class="mt-1">
              <input
                type="text"
                id="publisher"
                v-model="form.publisher"
                :class="{ 'border-red-300': errors.publisher }"
                class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md"
              >
            </div>
            <p v-if="errors.publisher" class="mt-2 text-sm text-red-600">{{ errors.publisher[0] }}</p>
          </div>

          <div>
            <label for="published_at" class="block text-sm font-medium text-gray-700">出版日</label>
            <div class="mt-1">
              <input
                type="date"
                id="published_at"
                v-model="form.published_at"
                :class="{ 'border-red-300': errors.published_at }"
                class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md"
              >
            </div>
            <p v-if="errors.published_at" class="mt-2 text-sm text-red-600">{{ errors.published_at[0] }}</p>
          </div>

          <div>
            <label for="pages" class="block text-sm font-medium text-gray-700">ページ数</label>
            <div class="mt-1">
              <input
                type="number"
                id="pages"
                v-model="form.pages"
                :class="{ 'border-red-300': errors.pages }"
                class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md"
              >
            </div>
            <p v-if="errors.pages" class="mt-2 text-sm text-red-600">{{ errors.pages[0] }}</p>
          </div>

          <div>
            <label for="acceptance_type" class="block text-sm font-medium text-gray-700">受入種別</label>
            <div class="mt-1">
              <select
                id="acceptance_type"
                v-model="form.acceptance_type"
                :class="{ 'border-red-300': errors.acceptance_type }"
                class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md"
              >
                <option value="">選択してください</option>
                <option value="購入">購入</option>
                <option value="寄贈">寄贈</option>
                <option value="交換">交換</option>
              </select>
            </div>
            <p v-if="errors.acceptance_type" class="mt-2 text-sm text-red-600">{{ errors.acceptance_type[0] }}</p>
          </div>

          <div>
            <label for="acceptance_date" class="block text-sm font-medium text-gray-700">受入年月日</label>
            <div class="mt-1">
              <input
                type="date"
                id="acceptance_date"
                v-model="form.acceptance_date"
                :class="{ 'border-red-300': errors.acceptance_date }"
                class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md"
              >
            </div>
            <p v-if="errors.acceptance_date" class="mt-2 text-sm text-red-600">{{ errors.acceptance_date[0] }}</p>
          </div>

          <div>
            <label for="acceptance_source" class="block text-sm font-medium text-gray-700">受入元</label>
            <div class="mt-1">
              <input
                type="text"
                id="acceptance_source"
                v-model="form.acceptance_source"
                :class="{ 'border-red-300': errors.acceptance_source }"
                class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md"
              >
            </div>
            <p v-if="errors.acceptance_source" class="mt-2 text-sm text-red-600">{{ errors.acceptance_source[0] }}</p>
          </div>

          <div>
            <label for="price" class="block text-sm font-medium text-gray-700">価格</label>
            <div class="mt-1">
              <input
                type="number"
                id="price"
                v-model="form.price"
                :class="{ 'border-red-300': errors.price }"
                class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md"
              >
            </div>
            <p v-if="errors.price" class="mt-2 text-sm text-red-600">{{ errors.price[0] }}</p>
          </div>

          <div>
            <label for="isbn" class="block text-sm font-medium text-gray-700">ISBN</label>
            <div class="mt-1">
              <input
                type="text"
                id="isbn"
                v-model="form.isbn"
                :class="{ 'border-red-300': errors.isbn }"
                class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md"
                maxlength="13"
              >
            </div>
            <p v-if="errors.isbn" class="mt-2 text-sm text-red-600">{{ errors.isbn[0] }}</p>
          </div>

          <div>
            <label for="ndc" class="block text-sm font-medium text-gray-700">NDC分類</label>
            <div class="mt-1">
              <input
                type="text"
                id="ndc"
                v-model="form.ndc"
                :class="{ 'border-red-300': errors.ndc }"
                class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md"
                maxlength="10"
              >
            </div>
            <p v-if="errors.ndc" class="mt-2 text-sm text-red-600">{{ errors.ndc[0] }}</p>
          </div>
        </div>

        <div class="flex justify-end space-x-3">
          <router-link
            to="/"
            class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-gray-700 bg-gray-100 hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500"
          >
            キャンセル
          </router-link>
          <button
            type="submit"
            class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
          >
            {{ isEdit ? '更新' : '登録' }}
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import axios from 'axios';
import Alert from '../shared/Alert.vue';

const router = useRouter();
const route = useRoute();
const isEdit = computed(() => route.name === 'books.edit');

const form = ref({
  title: '',
  title_transcription: '',
  author: '',
  publisher: '',
  published_at: '',
  pages: null,
  acceptance_type: '',
  acceptance_date: '',
  acceptance_source: '',
  price: null,
  isbn: '',
  ndc: ''
});

const errors = ref({});
const alert = ref({
  show: false,
  type: 'success',
  message: ''
});

const fetchBook = async () => {
  if (!isEdit.value) return;

  try {
    const response = await axios.get(`/api/books/${route.params.id}`);
    form.value = response.data.data;
  } catch (error) {
    console.error('Error fetching book:', error);
  }
};

const handleSubmit = async () => {
  try {
    let response;
    if (isEdit.value) {
      response = await axios.put(`/api/books/${route.params.id}`, form.value);
    } else {
      response = await axios.post('/api/books', form.value);
    }

    alert.value = {
      show: true,
      type: 'success',
      message: `書籍を${isEdit.value ? '更新' : '登録'}しました。`
    };

    setTimeout(() => {
      router.push({ name: 'books.index' });
    }, 1500);
  } catch (error) {
    if (error.response?.data?.errors) {
      errors.value = error.response.data.errors;
    } else {
      alert.value = {
        show: true,
        type: 'error',
        message: `書籍の${isEdit.value ? '更新' : '登録'}に失敗しました。`
      };
    }
  }
};

onMounted(() => {
  fetchBook();
});
</script>
