# todo-tasks-NativePHP

> **Daily Tasks** — a native iOS & Android to-do list and daily-habit tracker built with **Laravel + Livewire + NativePHP Mobile**. Full PHP running natively on the device, no web server.

<p align="left">
  <img alt="Laravel" src="https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white">
  <img alt="Livewire" src="https://img.shields.io/badge/Livewire-4-FB70A9?logo=livewire&logoColor=white">
  <img alt="NativePHP" src="https://img.shields.io/badge/NativePHP-Mobile%203-4E56A6">
  <img alt="Tailwind" src="https://img.shields.io/badge/Tailwind-v4-38BDF8?logo=tailwindcss&logoColor=white">
</p>

## ✨ Features

- **Tasks** — quick add, priority levels, due dates, complete/uncomplete, swipe-to-delete, filters (All / Active / Done) and an animated daily progress ring.
- **Daily habits** — streak tracking 🔥, per-habit icon & colour, scheduled times, and an inline habit creator.
- **Native touches** — haptic feedback on every action and native toast notifications (via NativePHP facades).
- **Modern UI/UX** — automatic light/dark mode, safe-area aware layout, floating blurred tab bar, smooth micro-animations.

## 🧱 Stack

| Layer | Tech |
|-------|------|
| Backend | Laravel 13 |
| UI | Livewire 4 (single-file components) + Tailwind CSS v4 |
| Native shell | NativePHP for Mobile 3 (iOS / Android) |
| Storage | SQLite (on-device) |

## 🚀 Getting started

```bash
composer install
npm install
cp .env.example .env && php artisan key:generate
php artisan migrate
npm run build

# Preview in the browser
php artisan serve

# Run natively (needs Xcode / Android Studio)
php artisan native:run android   # build & boot on an Android emulator/device
php artisan native:run ios       # or iOS simulator/device
php artisan native:jump          # or live-preview with the Jump app (scan a QR)
```

## 📱 Screens

- `/` — Tasks
- `/daily` — Daily habits
- `/about` — About the maker

## 👤 Author

**Ahmed Hany**
[linkedin.com/in/codebyoreoo](https://www.linkedin.com/in/codebyoreoo/)

---

Made with ❤️ using NativePHP.
