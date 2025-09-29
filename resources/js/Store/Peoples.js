import { defineStore } from 'pinia';
import axios from 'axios';

export const usePeoplesStore = defineStore('Peoples', {
    state: () => ({
        peoples: [],
        page: 1,
        loading: false,
        hasMore: true,
    }),
    getters: {
        getPeoples: (state) => state.peoples,
        getLoading: (state) => state.loading,
        isLoading: (state) => state.loading,
        getPage: (state) => state.page,
        hasMorePeoples: (state) => state.hasMore,
    },
    actions: {
        async  fetchPeoples() {
            if (this.loading || !this.hasMore) return;

            this.loading = true;
            try {
                const { data } = await axios.get(`/getPeoples?page=${this.page}`);
                if (data.ok && data.peoples.length > 0) {
                    this.peoples.push(...data.peoples);
                    this.page++;
                } else {
                    this.hasMore = false;
                }
            } catch (error) {
                console.error('Network error:', error);
            } finally {
                this.loading = false;
            }
        }

    },
})
