FROM php:8.2-apache

# Instala extensões PHP e o Apache mod_rewrite
RUN docker-php-ext-install pdo pdo_mysql && a2enmod rewrite

# Configura o DocumentRoot para o diretório "public"
RUN sed -ri -e 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf

# Copia o código-fonte do projeto para o contêiner
COPY . /var/www/html

# Baixa e instala o Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Define o diretório de trabalho e instala as dependências
WORKDIR /var/www/html
RUN composer install --no-dev --optimize-autoloader

# Ajusta as permissões
RUN chown -R www-data:www-data /var/www/html