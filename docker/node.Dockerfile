FROM node:20-alpine

WORKDIR /app

# Enable corepack for pnpm if needed, or just use npm
RUN npm install -g npm@latest

COPY ./frontend/package*.json ./

RUN npm install

COPY ./frontend .

EXPOSE 3000

CMD ["npm", "run", "dev"]
