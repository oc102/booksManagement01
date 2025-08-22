import { describe, it, expect, vi } from 'vitest'
import { mount } from '@vue/test-utils'
import BookSearch from '@/components/books/BookSearch.vue'

describe('BookSearch', () => {
  it('emits search event when input changes', async () => {
    const wrapper = mount(BookSearch)
    
    await wrapper.find('input[placeholder="書籍を検索..."]').setValue('PHP')
    
    expect(wrapper.emitted('search')).toBeTruthy()
    expect(wrapper.emitted('search')[0][0]).toEqual({
      keyword: 'PHP',
      ndc: '',
      acceptanceType: '',
      dateFrom: '',
      dateTo: ''
    })
  })

  it('saves search conditions to localStorage', async () => {
    const wrapper = mount(BookSearch)
    const searchParams = {
      keyword: 'Laravel',
      ndc: '007',
      acceptanceType: 'purchase',
      dateFrom: '2025-01-01',
      dateTo: '2025-12-31'
    }

    Object.keys(searchParams).forEach(key => {
      wrapper.vm.searchParams[key] = searchParams[key]
    })
    
    await wrapper.vm.saveSearchCondition()
    
    const savedConditions = JSON.parse(localStorage.getItem('savedSearchConditions') || '[]')
    expect(savedConditions).toHaveLength(1)
    expect(savedConditions[0].params).toEqual(searchParams)
  })
})
