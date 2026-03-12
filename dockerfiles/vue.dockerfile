# dockerfiles/vue.dockerfile

FROM node:lts-alpine AS build-stage
WORKDIR /app

COPY vue/package*.json ./
RUN npm install

COPY vue/ .
RUN npm run build
