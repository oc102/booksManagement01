<![CDATA[<template>
  <div class="space-y-6">
    <BookSearch
      :search-query="searchParams.keyword"
      :ndc-query="searchParams.ndc"
      @search="handleSearch"
    />

    <!-- 検索結果数とソート -->
    <div class="flex justify-between items-center">
      <p class="text-gray-600">
        検索結果: {{ totalBooks }}件
      </p>
      <div class="flex items-center space-x-4">
        <!-- ソート -->
        <div class="flex items-center space-x-2">
          <label class="text-sm text-gray-600">並び順:</label>
          <select
            v-model="sortOrder"
            class="text-sm border rounded-lg px-2 py-1 focus:outline-none focus:ring-2 focus:ring-blue-500"
          >
            <option value="title_asc">タイトル（昇順）</option>
            <option value="title_desc">タイトル（降順）</option>
            <option value="author_asc">著者（昇順）</option>
            <option value="author_desc">著者（降順）</option>
            <option value="acceptance_date_desc">受入日（新しい順）</option>
            <option value="acceptance_date_asc">受入日（古い順）</option>
            <option value="price_desc">価格（高い順）</option>
            <option value="price_asc">価格（安い順）</option>
          </select>
        </div>

        <!-- フィルター -->
        <div class="flex items-center space-x-2">
          <button
            @click="isFilterOpen = !isFilterOpen"
            class="text-sm bg-gray-100 hover:bg-gray-200 px-3 py-1 rounded-lg flex items-center space-x-1"
          >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
              <path fill-rule="evenodd" d="M3 3a1 1 0 011-1h12a1 1 0 011 1v3a1 1 0 01-.293.707L12 11.414V15a1 1 0 01-.293.707l-2 2A1 1 0 018 17v-5.586L3.293 6.707A1 1 0 013 6V3z" clip-rule="evenodd" />
            </svg>
            <span>フィルター</span>
          </button>
        </div>

        <!-- 表示形式 -->
        <div class="flex items-center space-x-2">
          <button
            @click="viewMode = 'table'"
            :class="[
              'text-sm px-3 py-1 rounded-lg',
              viewMode === 'table' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 hover:bg-gray-200'
            ]"
          >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
              <path fill-rule="evenodd" d="M5 4a3 3 0 00-3 3v6a3 3 0 003 3h10a3 3 0 003-3V7a3 3 0 00-3-3H5zm-1 9V7a1 1 0 011-1h10a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1z" clip-rule="evenodd" />
            </svg>
          </button>
          <button
            @click="viewMode = 'grid'"
            :class="[
              'text-sm px-3 py-1 rounded-lg',
              viewMode === 'grid' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 hover:bg-gray-200'
            ]"
          >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
              <path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM11 13a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
            </svg>
          </button>
        </div>
      </div>

      <!-- フィルターパネル -->
      <div v-if="isFilterOpen" class="mt-4 p-4 bg-gray-50 rounded-lg">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700">出版社</label>
            <select
              v-model="filters.publisher"
              class="mt-1 w-full text-sm border rounded-lg px-2 py-1 focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
              <option value="">すべて</option>
              <option v-for="pub in publishers" :key="pub" :value="pub">{{ pub }}</option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">出版年</label>
            <select
              v-model="filters.published_year"
              class="mt-1 w-full text-sm border rounded-lg px-2 py-1 focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
              <option value="">すべて</option>
              <option v-for="year in publishedYears" :key="year" :value="year">{{ year }}年</option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">価格範囲</label>
            <div class="flex items-center space-x-2">
              <input
                type="number"
                v-model="filters.price_min"
                placeholder="最小"
                class="mt-1 w-full text-sm border rounded-lg px-2 py-1 focus:outline-none focus:ring-2 focus:ring-blue-500"
              >
              <span class="text-gray-500">〜</span>
              <input
                type="number"
                v-model="filters.price_max"
                placeholder="最大"
                class="mt-1 w-full text-sm border rounded-lg px-2 py-1 focus:outline-none focus:ring-2 focus:ring-blue-500"
              >
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- 図書一覧 -->
    <div class="bg-white shadow rounded-lg">
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">タイトル</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">著者</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NDC</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">受入日</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">種別</th>
              <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">操作</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="book in books" :key="book.id" class="hover:bg-gray-50">
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm font-medium text-gray-900">{{ book.title }}</div>
                <div class="text-sm text-gray-500">{{ book.isbn }}</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                {{ book.author }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                {{ book.ndc }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                {{ formatDate(book.acceptance_date) }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span :class="[
                  'px-2 py-1 text-xs font-medium rounded-full',
                  book.acceptance_type === 'purchase' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800'
                ]">
                  {{ book.acceptance_type === 'purchase' ? '購入' : '寄贈' }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                <button
                  @click="viewDetails(book)"
                  class="text-blue-600 hover:text-blue-900 mr-2"
                >
                  詳細
                </button>
                <button
                  @click="editBook(book)"
                  class="text-green-600 hover:text-green-900"
                >
                  編集
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- ページネーション -->
    <div class="flex justify-center mt-4">
      <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px">
        <button
          @click="changePage(currentPage - 1)"
          :disabled="currentPage === 1"
          class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium"
          :class="currentPage === 1 ? 'text-gray-300' : 'text-gray-500 hover:bg-gray-50'"
        >
          前へ
        </button>
        <template v-for="page in totalPages" :key="page">
          <button
            v-if="shouldShowPage(page)"
            @click="changePage(page)"
            class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium"
            :class="page === currentPage ? 'z-10 bg-blue-50 border-blue-500 text-blue-600' : 'bg-white text-gray-500 hover:bg-gray-50'"
          >
            {{ page }}
          </button>
          <span
            v-else-if="isEllipsis(page)"
            class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-700"
          >
            ...
          </span>
        </template>
        <button
          @click="changePage(currentPage + 1)"
          :disabled="currentPage === totalPages"
          class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium"
          :class="currentPage === totalPages ? 'text-gray-300' : 'text-gray-500 hover:bg-gray-50'"
        >
          次へ
        </button>
      </nav>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted, watch } from 'vue';
import { format } from 'date-fns';
import { ja } from 'date-fns/locale';
import BookSearch from './BookSearch.vue';

// 状態管理
const books = ref([]);
const totalBooks = ref(0);
const currentPage = ref(1);
const totalPages = ref(1);
const sortOrder = ref('acceptance_date_desc');
const viewMode = ref('table');
const isFilterOpen = ref(false);
const publishers = ref([]);
const publishedYears = ref([]);

// フィルター状態
const filters = reactive({
  publisher: '',
  published_year: '',
  price_min: '',
  price_max: ''
});
const searchParams = reactive({
  keyword: '',
  ndc: '',
  acceptanceType: '',
  dateFrom: '',
  dateTo: '',
  page: 1,
  sort: 'acceptance_date_desc'
});

// 初期データの取得
onMounted(() => {
  fetchBooks();
});

// 検索ハンドラー
const handleSearch = (params) => {
  Object.assign(searchParams, params);
  currentPage.value = 1;
  fetchBooks();
};

// 並び順変更ハンドラー
watch(sortOrder, (newValue) => {
  searchParams.sort = newValue;
  fetchBooks();
});

// データ取得
const fetchBooks = async () => {
  try {
    const params = new URLSearchParams({
      ...searchParams,
      page: currentPage.value
    });

    const response = await fetch(`/api/books?${params.toString()}`);
    const data = await response.json();
    
    books.value = data.data;
    totalBooks.value = data.meta.total;
    totalPages.value = Math.ceil(data.meta.total / data.meta.per_page);
  } catch (error) {
    console.error('図書データの取得に失敗しました:', error);
    // TODO: エラー処理の実装
  }
};

// ページ変更
const changePage = (page) => {
  if (page >= 1 && page <= totalPages.value) {
    currentPage.value = page;
    fetchBooks();
  }
};

// ページネーションの表示制御
const shouldShowPage = (page) => {
  if (totalPages.value <= 7) return true;
  
  if (
    page === 1 ||
    page === totalPages.value ||
    (page >= currentPage.value - 1 && page <= currentPage.value + 1)
  ) {
    return true;
  }
  
  return false;
};

const isEllipsis = (page) => {
  if (totalPages.value <= 7) return false;
  
  if (
    (page === 2 && currentPage.value > 3) ||
    (page === totalPages.value - 1 && currentPage.value < totalPages.value - 2)
  ) {
    return true;
  }
  
  return false;
};

// 日付フォーマット
const formatDate = (date) => {
  return format(new Date(date), 'yyyy年M月d日', { locale: ja });
};

// 詳細表示
const viewDetails = (book) => {
  // TODO: 詳細画面への遷移を実装
  console.log('詳細表示:', book);
};

// 編集
const editBook = (book) => {
  // TODO: 編集画面への遷移を実装
  console.log('編集:', book);
};
</script>]]>
