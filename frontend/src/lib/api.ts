import { AgedApiClient } from '@aged/shared';

const TOKEN_KEY = 'agedv2_auth_token';

const baseUrl = import.meta.env.VITE_API_URL ?? '';

export const apiClient = new AgedApiClient(baseUrl, {
  getToken: () => localStorage.getItem(TOKEN_KEY),
  setToken: (token) => {
    if (token) {
      localStorage.setItem(TOKEN_KEY, token);
    } else {
      localStorage.removeItem(TOKEN_KEY);
    }
  },
});
