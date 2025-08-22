<![CDATA[<template>
  <div class="space-y-4">
    <div class="flex justify-between items-center mb-4">
      <button
        @click="isAdvancedSearch = !isAdvancedSearch"
        class="px-4 py-2 text-sm bg-gray-100 hover:bg-gray-200 rounded-lg"
      >
        {{ isAdvancedSearch ? '基本検索に戻る' : '詳細検索' }}
      </button>
      <div class="flex space-x-2">
        <button
          @click="isShowingSaved = !isShowingSaved"
          class="px-4 py-2 text-sm bg-blue-100 hover:bg-blue-200 rounded-lg"
        >
          保存した条件
        </button>
        <button
          @click="saveSearchCondition"
          class="px-4 py-2 text-sm bg-green-100 hover:bg-green-200 rounded-lg"
        >
          現在の条件を保存
        </button>
      </div>
    </div>

    <!-- 基本検索フォーム -->
    <div v-if="!isAdvancedSearch" class="flex space-x-4">
      <div class="flex-1">
        <input
          type="text"
          v-model="searchParams.keyword"
          placeholder="書籍を検索..."
          class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
        >
      </div>
      <div class="w-32">
        <input
          type="text"
          v-model="searchParams.ndc"
          placeholder="NDC..."
          class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
        >
      </div>
    </div>

    <!-- 詳細検索フォーム -->
    <div v-else class="space-y-4">
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700">キーワード</label>
          <input
            type="text"
            v-model="searchParams.keyword"
            placeholder="書籍を検索..."
            class="mt-1 w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
          >
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">NDC</label>
          <input
            type="text"
            v-model="searchParams.ndc"
            placeholder="NDC..."
            class="mt-1 w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
          >
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">受入種別</label>
          <select
            v-model="searchParams.acceptanceType"
            class="mt-1 w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
          >
            <option value="">すべて</option>
            <option value="purchase">購入</option>
            <option value="donation">寄贈</option>
          </select>
        </div>
        <div class="col-span-2 grid grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700">受入日（開始）</label>
            <input
              type="date"
              v-model="searchParams.dateFrom"
              class="mt-1 w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">受入日（終了）</label>
            <input
              type="date"
              v-model="searchParams.dateTo"
              class="mt-1 w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
          </div>
        </div>
      </div>
    </div>

    <!-- 保存した検索条件 -->
    <div v-if="isShowingSaved" class="mt-4 border rounded-lg p-4">
      <h3 class="text-lg font-medium mb-2">保存した検索条件</h3>
      <div v-if="savedConditions.length === 0" class="text-gray-500">
        保存された検索条件はありません
      </div>
      <ul v-else class="space-y-2">
        <li v-for="condition in savedConditions" :key="condition.id" class="flex justify-between items-center p-2 hover:bg-gray-50">
          <span>{{ condition.name }}</span>
          <div class="space-x-2">
            <button
              @click="applySavedCondition(condition)"
              class="px-3 py-1 text-sm bg-blue-100 hover:bg-blue-200 rounded"
            >
              適用
            </button>
            <button
              @click="deleteSavedCondition(condition.id)"
              class="px-3 py-1 text-sm bg-red-100 hover:bg-red-200 rounded"
            >
              削除
            </button>
          </div>
        </li>
      </ul>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, watch } from 'vue';
import debounce from 'lodash/debounce';

const props = defineProps({
  searchQuery: {
    type: String,
    default: ''
  },
  ndcQuery: {
    type: String,
    default: ''
  }
});

const emit = defineEmits(['search']);

// 状態管理
const isAdvancedSearch = ref(false);
const isShowingSaved = ref(false);
const savedConditions = ref(JSON.parse(localStorage.getItem('savedSearchConditions') || '[]'));

// 検索パラメータ
const searchParams = reactive({
  keyword: props.searchQuery,
  ndc: props.ndcQuery,
  acceptanceType: '',
  dateFrom: '',
  dateTo: ''
});

// 検索メソッド
const handleSearch = debounce(() => {
  emit('search', searchParams);
}, 300);

// 検索条件の保存
const saveSearchCondition = () => {
  const condition = {
    id: Date.now(),
    name: `検索条件 ${savedConditions.value.length + 1}`,
    params: { ...searchParams }
  };
  savedConditions.value.push(condition);
  localStorage.setItem('savedSearchConditions', JSON.stringify(savedConditions.value));
};

// 保存した検索条件の適用
const applySavedCondition = (condition) => {
  Object.assign(searchParams, condition.params);
  handleSearch();
};

// 保存した検索条件の削除
const deleteSavedCondition = (id) => {
  savedConditions.value = savedConditions.value.filter(c => c.id !== id);
  localStorage.setItem('savedSearchConditions', JSON.stringify(savedConditions.value));
};

// ウォッチャー
watch(() => searchParams, handleSearch, { deep: true });
</script>]]>
