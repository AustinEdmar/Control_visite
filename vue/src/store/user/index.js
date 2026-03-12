export default {
    namespaced: true,

    state: () => ({
        user: {},
    }),

    mutations: {
        /* sate e payload */
        STORE_USER(state, user) {
            state.user = user;
        },
    },

    actions: {},
};
