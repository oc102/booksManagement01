<template>
  <div class="bg-white shadow rounded-lg p-4">
    <div class="grid grid-cols-1 gap-y-4 sm:grid-cols-2 sm:gap-x-4">
      <div>
        <label for="search" class="block text-sm font-medium text-gray-700">キーワード検索</label>
        <div class="mt-1">
          <input
            type="text"
            id="search"
            v-model="localSearch"
            @input="handleInput"
            placeholder="タイトル、著者、出版社、ISBN..."
            class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md"
          >
        </div>
      </div>

      <div>
        <label for="ndc" class="block text-sm font-medium text-gray-700">NDC分類</label>
        <div class="mt-1">
          <input
            type="text"
            id="ndc"
            v-model="localNdc"
            @input="handleInput"
            placeholder="NDC分類番号..."
            class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md"
          >
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue';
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

const localSearch = ref(props.searchQuery);
const localNdc = ref(props.ndcQuery);

const debouncedSearch = debounce((search, ndc) => {
  emit('search', { search, ndc });
}, 300);

const handleInput = () => {
  debouncedSearch(localSearch.value, localNdc.value);
};

watch(() => props.searchQuery, (newValue) => {
  if (newValue !== localSearch.value) {
    localSearch.value = newValue;
  }
});

watch(() => props.ndcQuery, (newValue) => {
  if (newValue !== localNdc.value) {
    localNdc.value = newValue;
  }
});
</script>
