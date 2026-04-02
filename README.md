<p align="center">
  <img src="https://img.shields.io/badge/Laravel-10-FF2D20?style=for-the-badge&logo=laravel" alt="Laravel 10">
  <img src="https://img.shields.io/badge/Database-MySQL-00758F?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">
  <img src="https://img.shields.io/badge/Data-Faker-blue?style=for-the-badge" alt="Faker">
</p>

<h1 align="center">🗂️ Laravel Database: Migrations & Seeders</h1>

<p align="center">
  <strong>Guia prático e exemplos de versionamento de banco de dados e automação de dados de teste no Laravel.</strong>
</p>

---

## 📝 Sobre o Projeto

Este repositório é focado em demonstrar as melhores práticas para a gestão de esquemas de banco de dados utilizando **Migrations** e a criação de dados fictícios para desenvolvimento com **Seeders** e **Factories**.

### 🌟 Por que isso é importante?
- **Migrations:** Funcionam como um "Git para o banco de dados", permitindo que toda a equipe tenha a mesma estrutura de tabelas.
- **Seeders & Factories:** Permitem popular o sistema com milhares de registros de teste em segundos, facilitando o desenvolvimento de interfaces e testes de performance.

---

## 🚀 Conceitos Implementados

### 1. Migrations (Estrutura)
Exemplos de criação de tabelas com relacionamentos (Chaves Estrangeiras), índices e diferentes tipos de colunas:
```php
Schema::create('produtos', function (Blueprint $table) {
    $table->id();
    $table->foreignId('categoria_id')->constrained()->onDelete('cascade');
    $table->string('nome');
    $table->decimal('preco', 10, 2);
    $table->timestamps();
});
