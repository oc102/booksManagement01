import { describe, it, expect, vi } from 'vitest';
import { mount } from '@vue/test-utils';
import { nextTick } from 'vue';
import { createRouter, createWebHistory } from 'vue-router';
import BookList from '../BookList.vue';
import axios from 'axios';

vi.mock('axios');

describe('BookList.vue', () => {
    const setupTest = async (mockData) => {
        const router = createRouter({
            history: createWebHistory(),
            routes: [
                { path: '/', name: 'home', component: { template: '<div></div>' } },
                { path: '/books', name: 'books.index', component: BookList },
                { path: '/books/create', name: 'books.create', component: { template: '<div></div>' } },
                { path: '/books/:id', name: 'books.show', component: { template: '<div></div>' } },
                { path: '/books/:id/edit', name: 'books.edit', component: { template: '<div></div>' } }
            ]
        });

        axios.get.mockResolvedValue({
            data: mockData
        });

        const wrapper = mount(BookList, {
            global: {
                plugins: [router],
                stubs: {
                    BookSearch: true,
                    Pagination: true
                }
            }
        });

        await router.push('/books');
        await router.isReady();
        await nextTick();

        return wrapper;
    };

    it('renders book list correctly', async () => {
        const mockData = {
            data: [
                {
                    id: 1,
                    title: 'テスト書籍1',
                    author: 'テスト著者1',
                    publisher: 'テスト出版社1',
                    isbn: '9784123456789',
                    ndc: '000',
                },
                {
                    id: 2,
                    title: 'テスト書籍2',
                    author: 'テスト著者2',
                    publisher: 'テスト出版社2',
                    isbn: '9784987654321',
                    ndc: '100',
                },
            ],
            meta: {
                current_page: 1,
                last_page: 1,
                total: 2,
            },
        };

        const wrapper = await setupTest(mockData);

        // データが正しく表示されていることを確認
        const bookCards = wrapper.findAll('.grid > div');
        expect(bookCards).toHaveLength(2);

        // 1つ目のカードのデータを確認
        expect(bookCards[0].text()).toContain('テスト書籍1');
        expect(bookCards[0].text()).toContain('テスト著者1');
        expect(bookCards[0].text()).toContain('テスト出版社1');

        // 2つ目のカードのデータを確認
        expect(bookCards[1].text()).toContain('テスト書籍2');
        expect(bookCards[1].text()).toContain('テスト著者2');
        expect(bookCards[1].text()).toContain('テスト出版社2');
    });

    it('handles search correctly', async () => {
        const mockData = {
            data: [
                {
                    id: 1,
                    title: '検索テスト書籍',
                    author: '検索テスト著者',
                    publisher: 'テスト出版社',
                    isbn: '9784123456789',
                    ndc: '000',
                },
            ],
            meta: {
                current_page: 1,
                last_page: 1,
                total: 1,
            },
        };

        const wrapper = await setupTest(mockData);

        // 検索イベントをエミット
        await wrapper.findComponent({ name: 'BookSearch' }).vm.$emit('search', {
            search: '検索テスト',
            ndc: '',
        });

        expect(axios.get).toHaveBeenCalledWith('/api/books', {
            params: {
                page: 1,
                search: '検索テスト',
                ndc: '',
            },
        });
    });
});
