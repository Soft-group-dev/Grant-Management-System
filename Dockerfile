FROM webdevops/php-nginx:8.3-alpine

ENV WEB_DOCUMENT_ROOT=/var/www/public \
    PHP_DISPLAY_ERRORS=1 \
    PHP_MEMORY_LIMIT=2048M \
    PHP_MAX_EXECUTION_TIME=300 \
    TZ="Asia/Tashkent"

WORKDIR /var/www/

# Composer va Node.js o'rnating
RUN apk add --no-cache composer nodejs npm

# Loyihani nusxalash
COPY . .

# Composer fayllarini nusxalash va dependencylarni o'rnatish
RUN composer install --no-dev --optimize-autoloader

# NPM dependencylarni o'rnatish va build qilish
RUN npm install && npm run build

# RUN apk upgrade \ 
#     && apk --no-cache add nodejs npm  