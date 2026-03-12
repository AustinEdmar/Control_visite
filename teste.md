name: Deploy Laravel/Vue App

on:
  push:
    branches: [ "main" ]

jobs:
  deploy:
    runs-on: ubuntu-latest

    steps:
      - name: Checkout repo
        uses: actions/checkout@v3

      - name: Deploy on server via SSH
        uses: appleboy/ssh-action@v1.0.3
        with:
          host: ${{ secrets.SSH_HOST }}
          username: ${{ secrets.SSH_USER }}
          key: ${{ secrets.SSH_KEY }}
          port: ${{ secrets.SSH_PORT }}
          script: |
            echo "==== DEPLOY SIMPLES ===="
            
            cd /var/www/ControlManager

            echo "==== Atualizando código teste ===="
            git pull origin main

            echo "==== DEPLOY FINALI ===="
