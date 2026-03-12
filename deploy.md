sudo apt-get update
sudo apt-get install git

2- add usuario nao root com previlégios sudo
3 - sudo adduser laravel e digitar senha
4 - sudo usermod -aG sudo laravel // para dar privilégios de sudo
5 - sudo apt install apt-transport-https ca-certificates curl software-properties-common 
// para adicionar o repositório do docker 

6 - baixar a chave gpg do docker
curl -fsSL https://download.docker.com/linux/ubuntu/gpg | sudo apt-key add -

7 - sudo add-apt-repository "deb [arch=amd64] https://download.docker.com/linux/ubuntu focal stable"   
 // adicionar o repositório do docker

8 - sudo apt-get update

9 - apt-cache policy docker-ce 
// para verificar a versão do docker, ja esta instalado o pacote

10 - sudo apt install docker-ce // instalar o docker

### 11 - permitiremos que o user nao root use o container sem sudo 


12. - 
sudo usermod -aG docker ${USER}
sudo usermod -aG docker docker
 
12 - su laravel, depois de entrar pra ver o estado
sudo systemctl status docker

12.1 -
Esse comando está dizendo que o usuário atual (edmar, no exemplo) pertence aos grupos:
docker → ✅ pode usar Docker sem sudo

sudo → ✅ pode executar comandos com privilégios elevados

users → grupo padrão de usuários comuns

id -nG

13 - sudo apt install docker-compose

sudo curl -L "https://github.com/docker/compose/releases/download/1.29.2/docker-compose-$(uname -s)-$(uname -m)" -o /usr/local/bin/docker-compose

ou 
sudo mkdir -p /usr/local/lib/docker/cli-plugins
sudo curl -SL https://github.com/docker/compose/releases/latest/download/docker-compose-linux-$(uname -m) \
    -o /usr/local/lib/docker/cli-plugins/docker-compose
sudo chmod +x /usr/local/lib/docker/cli-plugins/docker-compose


13.1 - 
sudo chmod +x /usr/local/bin/docker-compose

docker-compose -v

14 - docker e docker-compose instalados

15 - vamos a directory do user laravel

cd ~  //em 5min

16- criar as pastas 

mkdir site
mkdir repo/site.git

17 - cd site.git execute git init --bare // para criar um repositório bare 
:/repo/site.git$ sudo git init --bare

17.1 cd hooks

18 - criar nano post-receive
criar um script que roda mudança no repositório



-- 1. aponta aonde os arquivos do site ficarao, 
-- 2. git dir igual ao repositório inicializado com um repositório git vazio

#!/bin/sh 
git --work-tree=/home/docker/site --git-dir=/home/docker/repo/site.git checkout -f main


salva e sai rodo para tornar o script executavel

19 - docker@Ubuntu-Server0:/repo/site.git/hooks$ 

sudo chmod +x post-receive

20 - exit 2x para ir ao ambiente local ja do projecto fora do server

21 - 
git init

22 - 
git remote add origin ssh://docker@http://192.168.1.117/home/docker/repo/site.git

git add .

23 - add mysql mas ao os arquivos 

23 / git rm -r --cached mysql/* no git ignore nao pode ter a pasta se nao a versiona
git rm -r --cached mysql


24 - git add .

25 - git commit -m "initial"

26 - renomeiar o branch master para main

27 - git branch -M main
git push origin main
sudo chown -R docker:docker /home/docker/repo/site.git
sudo chmod -R 775 /home/docker/repo/site.git
sudo chown -R docker:docker /home/docker/site

ou 
Certifique-se de que o usuário laravel tem permissão total sobre a pasta:

sudo chown -R laravel:laravel /home/laravel
sudo chmod -R 700 /home/laravel

4. Corrija permissões:
sudo chown -R laravel:laravel /home/laravel/.ssh
sudo chmod 700 /home/laravel/.ssh
sudo chmod 600 /home/laravel/.ssh/authorized_keys 
 

copiar a config ssh do root para o docker
 
reverb se der erro
sudo chmod +x ./dockerfiles/reverb-entrypoint.sh


austin
28 - sudo rsync --archive --chown=docker:docker ~/.ssh /home/docker

29 agora ro de novo git push origin main

30 -entro em docker@Ubuntu-Server0:~/site$ docker-compose up -d --build app



bugs e solucoes

docker@Ubuntu-Server0:~$ export UID=$(id -u)
-bash: UID: readonly variable
Dito pelo ChatGPT:
No Bash, a variável $UID é uma variável especial e somente leitura, ou seja, você não pode sobrescrevê-la com export UID=$(id -u).

🔹 Solução
Se precisar passar o ID do usuário como argumento no Docker Compose, use outra variável, como USER_ID:


export USER_ID=$(id -u)
export GROUP_ID=$(id -g)
Depois, verifique se foram definidas corretamente:


echo $USER_ID
echo $GROUP_ID

Agora, no docker-compose.yml do server, altere para usar essas novas variáveis:


args:
  - UID=${USER_ID}
  - GID=${GROUP_ID}

2 - 

Solução 2: Corrigir permissões da pasta src
Execute o seguinte comando no seu host para garantir que as permissões estejam corretas:

sudo chown -R 1001:1001 ./src
sudo chmod -R 775 ./src

3 - 
sudo chown -R 1001:1001 ./src
sudo chmod -R 775 ./src

sudo chmod 666 ./src/composer.lock

# Tornar toda a pasta storage gravável
sudo chmod -R 777 ./src/storage

# Tornar bootstrap/cache gravável
sudo chmod -R 777 ./src/bootstrap/cache

4 - sudo docker-compose run --rm composer install

5 - sudo docker-compose run --rm npm install

5.1 sudo nano .env e copiar os dados do .env do projeto local

6 - sudo docker-compose run --rm artisan migrate



7 - sudo docker-compose run --rm npm run build

8 - bugs ao instalar api solucao 

chown -R docker:docker src
chmod -R 777 src
dá permissão total para todos os arquivos e pastas dentro da pasta src/, ou seja:

Leitura (r) ✅

Escrita (w) ✅

Execução (x) ✅

Para usuário, grupo e outros (todos) ✅

# Tornar composer.json gravável
sudo chmod 666 ./src/composer.json

# Tornar toda a pasta routes gravável
sudo chmod -R 777 ./src/routes

# Verificar novamente as permissões de storage (incluindo subdiretórios)
sudo chmod -R 777 ./src/storage


### 2. Dê permissão de execução no host
No terminal, rode:


chmod +x dockerfiles/entrypoint.sh
#### deploy em production  trocar yml prod

nginx.prod.dockerfile
php.prod.dockerfile
docker-compose.prod.yml

docker-compose -f docker-compose.prod.yml up -d --build app

9 - # Instalar dependências npm
docker-compose -f docker-compose.prod.yml run --rm npm install

# Construir assets para produção
docker-compose -f docker-compose.prod.yml run --rm npm run build

# Rodar migrações
docker-compose -f docker-compose.prod.yml run --rm artisan migrate

# Instalar dependências do Composer
docker-compose -f docker-compose.prod.yml run --rm composer install --optimize-autoloader

# Executar testes, se necessário
docker-compose -f docker-compose.prod.yml run --rm pest


reverb:
    build:
      context: ./dockerfiles
      dockerfile: reverb.dockerfile
  
    container_name: reverb
  
    ports:
      - 8080:8080
    volumes:
      - ./src:/var/www/html:delegated
    working_dir: /var/www/html
    networks:
      - 
      
### remover git remote remove origin

      origin  ssh://docker@192.168.0.121/home/docker/repo/site.git (fetch)
origin  ssh://docker@192.168.0.121/home/docker/repo/site.git (push)

### add
https://github.com/AustinEdmar/MesaxDocker.git

git remote add origin https://github.com/AustinEdmar/MesaxDocker.git

git add . 

git commit -m "add"

git push -u origin main


add reverb

Primeiro, verifique seu arquivo de entrada para o Reverb:

#!/bin/sh
set -e

#!/bin/bash

cd /var/www/html

# Ajusta as permissões para o usuário laravel
chown -R laravel:laravel /var/www/html/storage
chmod -R 775 /var/www/html/storage

# Executa o comando como usuário laravel
su laravel -c "cd /var/www/html && php artisan reverb:start --port=8081 --host=0.0.0.0 --debug"

exec "$@"


2. Modifique seu arquivo resources/js/echo.js para configurar o Echo corretamente

import Echo from 'laravel-echo';

import Pusher from 'pusher-js';
window.Pusher = Pusher;

 window.Echo = new Echo({
    broadcaster: 'reverb',
    key: import.meta.env.VITE_REVERB_APP_KEY || 'qqmsdqbnqvuhmij41258',
    wsHost: window.location.hostname || 'reverb',
    wsPort: import.meta.env.VITE_REVERB_PORT ?? 8081,
    wssPort: import.meta.env.VITE_REVERB_PORT ?? 8081,
    forceTLS: false,
   // forceTLS: (import.meta.env.VITE_REVERB_SCHEME ?? 'https') === 'https',
    enabledTransports: ['ws', 'wss'],
    cluster: 'mt1' // Adicione esta linha
}); 

3 . Corrija o arquivo .env no projeto Laravel:

BROADCAST_CONNECTION=reverb
FILESYSTEM_DISK=local
QUEUE_CONNECTION=database

CACHE_STORE=database
CACHE_PREFIX=

MEMCACHED_HOST=127.0.0.1

REDIS_CLIENT=phpredis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

PUSHER_HOST=soketi
PUSHER_APP_ID=app-id
PUSHER_APP_KEY=app-key
PUSHER_APP_SECRET=app-secret


BROADCAST_DRIVER=pusher

REVERB_APP_ID=573699
REVERB_APP_KEY=qqmsdqbnqvuhmij41258
REVERB_APP_SECRET=fgvldq8bdjsbqqjssdf4564n6
REVERB_SERVER_HOST=reverb
REVERB_SERVER_PORT=8081
REVERB_SCHEME=http


4 - Verifique se o arquivo de configuração de broadcasting está correto:

config/broadcasting.php

'reverb' => [
            'driver' => 'reverb',
            'key' => env('REVERB_APP_KEY'),
            'secret' => env('REVERB_APP_SECRET'),
            'app_id' => env('REVERB_APP_ID'),
            'options' => [
                'host' => env('REVERB_SERVER_HOST', 'reverb'),
                'port' => env('REVERB_SERVER_PORT', 8081),
                'scheme' => env('REVERB_SCHEME', 'http'),
                'encrypted' => false,
            'useTLS' => false,
            ],
],

5 - Importante: Para permitir que seu contêiner Reverb seja acessado corretamente, modifique a configuração do Nginx:

server {
    listen 8081;
    server_name _;

    location / {
        proxy_pass http://reverb:8081;
        proxy_http_version 1.1;
        proxy_set_header Upgrade $http_upgrade;
        proxy_set_header Connection 'upgrade';
        proxy_set_header Host $host;
        proxy_cache_bypass $http_upgrade;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto $scheme;
        proxy_read_timeout 86400;
    }
}

6 - Certifique-se que seu arquivo vite.config.js está configurado para expor as variáveis de ambiente do Reverb:

import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/sass/app.scss',
                'resources/js/app.js',
            ],
            refresh: [
                'resources/routes/**',
                'routes/**',
                'resources/views/**',
            ],
        }),
    ],
    server: {
        hmr: {
            host: 'localhost',
        },
    },
});


7 - Adicione esses logs de depuração que podem ajudar a identificar a causa raiz do problema:
Atualize o arquivo chaComo corrigir

Remover a chave antiga do known_hosts

Você pode remover a linha problemática manualmente ou com o comando:

ssh-keygen -R 192.168.1.117


Isso remove a entrada antiga.

Adicionar a nova chave do servidor

Na próxima vez que você fizer git push, o SSH perguntará se deseja confiar na nova chave:

The authenticity of host '192.168.1.117 (192.168.1.117)' can't be established.
ED25519 key fingerprint is SHA256:ck2HXqzxMWbbU0JDvF80T+GzcI1xB+d5dnAOGBxCWrc.
Are you sure you want to continue connecting (yes/no)?


Digite yes e a nova chave será salva no known_hosts.t.blade.php para usar o Echo corretamente:



Aplicacao de sistema de visita

1 - o operador do sistema cadastra o visitante, escolhe o funcionario a ser visitado o pvc, cadastrar os objectos em sua posse e o motivo da visita

2 - o sistema envia uma notificacao a area administrativa que ha uma visita agendada relacionada ao funcionario da area. A area administrativa aprova ou rejeita a visita mediante a disponibilidade do funcionario a ser visitado

3 - depois de aprovar a visita o operador do sistema recebe uma notificacao que a visita foi aprovada e podera permitir o que o visitante faça a visita ao edificio


4 - depois do termino da visita o operador do sistema entrega os pertences do visitante e fecha a visita





