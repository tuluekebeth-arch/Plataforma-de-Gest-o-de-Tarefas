## Requisitos 

* PHP 8.2 ou superior
* Composer
* Node.js 22 ou superior

## Como rodar o projeto baixado

Duplicar o arquivo ".env.example" e renomear para ".env".<br>

Instalar as dependências do PHP
```
composer install
```
Gerar a chave
```
php artisan key:generate
```

## Sequencia para criar o projeto
Criar o projeto com Laravel
```
composer create-project Laravel/laravel .
```
Iniciar o projeto criado com laravel
```
php artisan serve
```