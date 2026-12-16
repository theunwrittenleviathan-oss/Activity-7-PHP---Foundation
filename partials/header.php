<?php /* Danly Dela Cruz | danlydelacruz@gmail.com | Activity 7: shared header */ ?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cup of Dan: Done Quickly</title>
  <link href="https://fonts.googleapis.com/css2?family=Frank+Ruhl+Libre:wght@400;700&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <style type="text/tailwindcss">
    @theme {
      --color-night: #120d0d;
      --color-cocoa: #2a1d1e;
      --color-mocha: #382523;
      --color-roast: #6b2d0c;
      --font-serif: "Frank Ruhl Libre", Georgia, serif;
    }
  </style>
</head>
<body class="bg-night font-serif text-white">
  <header class="sticky top-0 z-10 bg-night/95">
    <nav class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-5 py-3">
      <a href="#home" class="flex items-center gap-3 text-xl font-bold">
        <img src="images/logo.png" alt="Cup of Dan logo" class="h-12 w-12 rounded-full"> Cup of Dan
      </a>
      <div class="flex gap-6"><a href="#home">Home</a><a href="#about">About</a><a href="#menu">Menu</a></div>
    </nav>
  </header>
