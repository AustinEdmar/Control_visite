const { defineConfig } = require('@vue/cli-service')
module.exports = defineConfig({
  transpileDependencies: true,
  devServer: {
    host: '0.0.0.0', // Escuta em todas as interfaces de rede
    port: 8080,      // Porta padrão do Vue CLI (altere se necessário)
    allowedHosts: 'all', // Permite conexões externas
  },
})

