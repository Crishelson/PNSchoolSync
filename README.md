# PNSchoolSync

## 📌 Descrição

Sistema de gerenciamento acadêmico desenvolvido com Laravel e Livewire.

---

## 🧱 Stack

* Laravel
* Livewire
* TailwindCSS
* DaisyUI
* Laravel Sail (Docker)

---

## ⚠️ Escopo

Aplicação web em desenvolvimento.

---

## ⚙️ Setup

```bash id="setup_sail_1"
git clone <repo>
cd pn-school-sync

composer install

cp .env.example .env

./vendor/bin/sail up -d

./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate
```

---

## ▶️ Rodar o projeto

```bash id="run_sail_1"
./vendor/bin/sail up -d
```

A aplicação ficará disponível em:
http://localhost
