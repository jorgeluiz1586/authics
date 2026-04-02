FROM dunglas/frankenphp:1-php8.4

# Instalar extensões necessárias do Laravel
RUN install-php-extensions \
    pdo_mysql \
    gd \
    intl \
    zip \
    opcache \
    pcntl \
    bcmath

# Configurar o FrankenPHP para rodar o Laravel a partir da pasta public
ENV SERVER_NAME=":80"

# Copiar os arquivos do projeto para o container
COPY . /app

# Instalar o Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Instalar as dependências do Laravel
RUN composer install --no-interaction --prefer-dist --optimize-autoloader

# Atribuir permissões para as pastas essenciais do Laravel
RUN chmod -R 777 /app/storage /app/bootstrap/cache
