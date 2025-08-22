import { test, expect } from '@playwright/test'

test('basic book management flow', async ({ page }) => {
  // 図書一覧ページを開く
  await page.goto('/')
  
  // 検索機能のテスト
  await page.fill('input[placeholder="書籍を検索..."]', 'PHP')
  await expect(page).toHaveURL(/.*keyword=PHP/)
  
  // 詳細検索の表示
  await page.click('button:has-text("詳細検索")')
  await expect(page.locator('select[v-model="searchParams.acceptanceType"]')).toBeVisible()
  
  // フィルター適用
  await page.selectOption('select[v-model="searchParams.acceptanceType"]', 'purchase')
  await expect(page).toHaveURL(/.*acceptance_type=purchase/)
  
  // 表示形式の切り替え
  await page.click('button[title="グリッド表示"]')
  await expect(page.locator('.grid-view')).toBeVisible()
  
  // 並び順の変更
  await page.selectOption('select[v-model="sortOrder"]', 'title_asc')
  await expect(page).toHaveURL(/.*sort=title_asc/)
})

test('book creation and editing', async ({ page }) => {
  await page.goto('/')
  
  // 新規登録
  await page.click('button:has-text("新規登録")')
  await page.fill('input[name="title"]', 'テスト書籍')
  await page.fill('input[name="author"]', 'テスト著者')
  await page.fill('input[name="publisher"]', 'テスト出版社')
  await page.fill('input[name="isbn"]', '9784123456789')
  await page.fill('input[name="ndc"]', '007')
  await page.fill('input[name="price"]', '2000')
  await page.fill('input[name="published_year"]', '2025')
  await page.fill('input[name="acceptance_date"]', '2025-08-22')
  await page.selectOption('select[name="acceptance_type"]', 'purchase')
  
  await page.click('button:has-text("保存")')
  await expect(page.locator('text=登録が完了しました')).toBeVisible()
  
  // 編集
  await page.click('text=テスト書籍')
  await page.click('button:has-text("編集")')
  await page.fill('input[name="title"]', '更新後のタイトル')
  await page.click('button:has-text("保存")')
  await expect(page.locator('text=更新が完了しました')).toBeVisible()
})
