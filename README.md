# Conversor de Moedas PHP 🚀

![PHPUnit CI](https://github.com/psyker23k/conversor-moedas-php/actions/workflows/ci.yml/badge.svg)

Este projeto é uma demonstração prática de **Qualidade de Software** e **Automação (CI/CD)** utilizando PHP. O foco principal não é apenas a conversão de valores, mas sim a implementação de testes unitários e a garantia de entrega contínua.

> **Curiosidade:** Todo este projeto foi desenvolvido em ambiente mobile utilizando um **Xiaomi Pad 6** com **Termux** e **Acode**, provando a versatilidade do ecossistema PHP.

---

## 🛠️ Tecnologias e Ferramentas

* **PHP 8.2+** (Linguagem base)
* **Composer** (Gerenciador de dependências)
* **PHPUnit 10** (Framework de testes unitários)
* **GitHub Actions** (Esteira de CI/CD automática)

---

## ⚙️ Como o projeto funciona

O sistema possui uma classe principal `CurrencyConverter` localizada em `src/`. Ela expõe o método `convert()` que:
1.  Recebe um valor financeiro (`amount`).
2.  Recebe uma taxa de câmbio (`rate`).
3.  Valida se os dados são positivos (lança `InvalidArgumentException` caso contrário).
4.  Retorna o valor arredondado para duas casas decimais.

---

## 🧪 Rodando os Testes Localmente

Se você estiver no **Termux** ou em qualquer terminal Linux, siga os passos:

1.  **Instale as dependências:**
    ```bash
    composer install
    ```

2.  **Execute a suite de testes:**
    ```bash
    ./vendor/bin/phpunit tests
    ```

---

## 🤖 Integração Contínua (CI/CD)

O grande diferencial deste repositório está na pasta `.github/workflows/`. O arquivo `ci.yml` configura um "robô" que:
* Sempre que um novo código é enviado (`git push`), o GitHub cria um servidor virtual.
* Instala o ambiente PHP e as dependências.
* Roda os testes automaticamente.
* Garante que o código na branch `main` nunca esteja quebrado.


