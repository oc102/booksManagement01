import './bootstrap';
import '../css/app.css';

import { createApp } from 'vue';
import { createRouter, createWebHistory } from 'vue-router';
import App from './App.vue';

// コンポーネントのインポート
import BookList from './components/books/BookList.vue';
import BookDetail from './components/books/BookDetail.vue';
import BookForm from './components/books/BookForm.vue';

// ルーターの設定
const router = createRouter({
    history: createWebHistory(),
    routes: [
        {
            path: '/',
            name: 'books.index',
            component: BookList
        },
        {
            path: '/books/create',
            name: 'books.create',
            component: BookForm
        },
        {
            path: '/books/:id',
            name: 'books.show',
            component: BookDetail,
            props: true
        },
        {
            path: '/books/:id/edit',
            name: 'books.edit',
            component: BookForm,
            props: true
        }
    ]
});

const app = createApp(App);
app.use(router);
app.mount('#app');