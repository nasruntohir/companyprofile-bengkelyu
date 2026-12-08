<script setup lang="ts">
definePageMeta({
  layout: false,
})

interface Service {
  id: number
  name: string
  description: string | null
  image: string | null
  slug: string
  color: string
}

const config = useRuntimeConfig()
const { data: services, pending, error } = await useFetch<Service[]>(
  `${config.public.apiBase}/services`
)
</script>

<template>
  <div class="bg-white">
    <section class="relative min-h-screen overflow-hidden bg-black text-white">
      <img
        src="/images/main.png"
        alt=""
        class="absolute inset-0 h-full w-full object-cover"
      />
      <div
        class="absolute inset-0 bg-black/80"
        style="clip-path: polygon(0 0, 100% 0, 0 78%)"
      ></div>

      <div class="relative z-10 flex min-h-screen flex-col">
        <header class="flex items-center justify-between gap-4 px-8 py-9 sm:px-8 lg:px-12">
          <img src="/images/logo-crop.png" alt="Bengkelyu" class="h-12 w-auto sm:h-16 lg:h-20" />
          <nav class="flex gap-4 text-sm font-medium sm:gap-6 sm:text-base lg:gap-8 lg:text-lg">
            <a href="#layanan" class="hover:text-red-400">Layanan</a>
            <a href="#tentang" class="hover:text-red-400">Tentang</a>
            <a href="#kontak" class="hover:text-red-400">Kontak</a>
          </nav>
        </header>

        <div class="flex flex-1 items-center px-5 pb-12 sm:px-6 lg:px-12">
          <div class="w-full max-w-2xl lg:max-w-3xl">
            <h1 class="text-4xl font-bold leading-tight sm:text-6xl lg:text-7xl">
              Solusi Praktis untuk Kelola Bengkel Anda
            </h1>
            <p class="mt-4 max-w-xl text-lg sm:mt-6 sm:max-w-2xl sm:text-2xl lg:text-3xl">
              Data, Stok barang, dan Keuangan lebih praktis bersama Bengkelyu
            </p>
            <div class="mt-8 flex flex-col gap-3 sm:mt-10 sm:flex-row sm:flex-wrap sm:gap-4">
              <a href="#layanan" class="rounded-lg bg-brand px-6 py-3 text-center text-sm font-semibold hover:opacity-90 sm:px-8 sm:py-4 sm:text-lg">
                Lihat Layanan
              </a>
              <a href="#kontak" class="rounded-lg border border-white/70 px-6 py-3 text-center text-sm font-semibold hover:bg-white/70 sm:px-8 sm:py-4 sm:text-lg">
                Hubungi Kami
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- SECTION LAYANAN -->
    <section id="layanan" class="bg-gray-50 py-16 sm:py-20 lg:py-24">
      <div class="mx-auto max-w-7xl px-5 sm:px-6 lg:px-12">
        <h2 class="text-3xl font-bold text-gray-900 sm:text-4xl lg:text-5xl">Layanan Kami</h2>
        <p class="mt-3 text-base text-gray-600 sm:text-lg lg:text-xl">
          Modul ERP untuk mengelola keuangan, pelanggan, stok, dan operasional bengkel Anda.
        </p>

        <p v-if="pending" class="mt-10 text-base sm:mt-12 sm:text-lg">Memuat layanan...</p>
        <p v-else-if="error" class="mt-10 text-base text-red-600 sm:mt-12 sm:text-lg">Gagal memuat data layanan.</p>
        <div v-else class="mt-10 grid grid-cols-1 gap-5 sm:mt-12 sm:grid-cols-2 sm:gap-6 lg:grid-cols-3 lg:gap-8">
          <ServiceCard
            v-for="service in services"
            :key="service.id"
            :service="service"
          />
        </div>
      </div>
    </section>

    <!-- SECTION KONTAK -->
    <section id="kontak" class="bg-black py-16 text-center text-white sm:py-20 lg:py-24">
      <div class="mx-auto max-w-3xl px-5 sm:px-6">
        <h2 class="text-3xl font-bold sm:text-4xl lg:text-5xl">Hubungi Kami</h2>
        <p class="mt-3 text-base text-gray-300 sm:mt-4 sm:text-lg lg:text-xl">
          Butuh demo atau informasi lebih lanjut tentang ERP Bengkelyu? Hubungi tim kami.
        </p>
      </div>
    </section>

    <footer class="bg-white py-8 text-center text-sm text-gray-500 sm:py-10 sm:text-base">
      &copy; 2026 Bengkelyu - ERP Sistem Bengkel
    </footer>
  </div>
</template>
