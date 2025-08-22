import http from 'k6/http';
import { check, sleep } from 'k6';

export const options = {
  stages: [
    { duration: '30s', target: 20 },   // 徐々に20人まで増加
    { duration: '1m', target: 20 },    // 1分間20人を維持
    { duration: '30s', target: 0 },    // 徐々に0人まで減少
  ],
  thresholds: {
    http_req_duration: ['p(95)<500'], // 95%のリクエストが500ms以下
    http_req_failed: ['rate<0.01'],   // エラー率1%未満
  },
};

const BASE_URL = 'http://localhost:8000/api';

export default function () {
  // 図書一覧の取得
  const listResponse = http.get(`${BASE_URL}/books`);
  check(listResponse, {
    'books list status is 200': (r) => r.status === 200,
    'books list response time OK': (r) => r.timings.duration < 500,
  });

  sleep(1);

  // 検索機能のテスト
  const searchResponse = http.get(`${BASE_URL}/books?keyword=PHP`);
  check(searchResponse, {
    'search status is 200': (r) => r.status === 200,
    'search response time OK': (r) => r.timings.duration < 500,
  });

  sleep(1);

  // フィルター機能のテスト
  const filterResponse = http.get(`${BASE_URL}/books?acceptance_type=purchase`);
  check(filterResponse, {
    'filter status is 200': (r) => r.status === 200,
    'filter response time OK': (r) => r.timings.duration < 500,
  });

  sleep(1);
}
