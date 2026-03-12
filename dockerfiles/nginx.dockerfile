# 🔧 Etapa 1: Build do Vue
FROM node:lts-alpine AS vue-build
WORKDIR /app

COPY ./vue/package*.json ./
RUN npm install
COPY ./vue .
RUN npm run build

# 🧪 Etapa 2: Configura o NGINX para servir Vue + Laravel
FROM nginx:stable-alpine

ARG UID
ARG GID
ENV UID=${UID}
ENV GID=${GID}

RUN delgroup dialout
RUN addgroup -g ${GID} --system laravel
RUN adduser -G laravel --system -D -s /bin/sh -u ${UID} laravel
RUN sed -i "s/user  nginx/user laravel/g" /etc/nginx/nginx.conf

# Copia o config customizado
#COPY ./nginx/default.conf /etc/nginx/conf.d/
COPY ./dockerfiles/nginx/default.conf /etc/nginx/conf.d/


# 📦 Copia o build do Vue direto do estágio anterior
COPY --from=vue-build /app/dist /usr/share/nginx/html

# Garante que a pasta do Laravel exista
RUN mkdir -p /var/www/html
