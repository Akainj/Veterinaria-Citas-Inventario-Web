import { createFetch } from '@vueuse/core'

export const api = createFetch({

  baseUrl: 'http://127.0.0.1:8000/api',

  options: {

    async beforeFetch({ options }) {

      options.headers = {
        ...options.headers,
        Accept: 'application/json',
        'Content-Type': 'application/json'
      }

      return { options }

    },

    onFetchError({ error }) {

      console.error('API Error:', error)

      return { error }

    }

  }

})