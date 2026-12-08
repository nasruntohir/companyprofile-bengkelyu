<template>
  <article
    class="group relative flex min-h-[240px] overflow-hidden rounded-xl p-6 transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl sm:min-h-[280px] sm:rounded-2xl sm:p-7 lg:min-h-[300px] lg:p-8"
    :class="variant.card"
  >
    <div class="relative z-10 flex w-[58%] flex-col justify-between sm:w-[56%]">
      <div>
        <h3 class="text-4xl font-extrabold uppercase leading-none tracking-tight sm:text-4xl lg:text-5xl" :class="variant.title">
          {{ service.name }}
        </h3>
        <p class="mt-3 text-sm leading-snug sm:mt-4 sm:text-base lg:text-lg" :class="variant.description">
          {{ service.description }}
        </p>
      </div>
      <button
        class="mt-5 w-fit rounded-full px-5 py-2 text-xs font-semibold transition-colors sm:mt-6 sm:px-6 sm:py-2.5 sm:text-sm"
        :class="variant.button"
      >
        Click here
      </button>
    </div>

    <img
      :src="`/${service.image}`"
      :alt="service.name"
      class="pointer-events-none absolute z-0 w-auto object-contain object-bottom transition-transform duration-500 group-hover:scale-105"
      :class="[imageSizeClass, imagePositionClass]"
    />
  </article>
</template>

<script setup lang="ts">
interface Service {
  id: number | string
  name: string
  description: string | null
  image: string | null
  slug: string
  color: string
}

const props = defineProps<{
  service: Service
}>()

type Variant = { card: string; title: string; description: string; button: string }

const variants = {
  yellow: {
    card: 'bg-yellow-400',
    title: 'text-black',
    description: 'text-black/75',
    button: 'bg-black text-white hover:bg-gray-800',
  },
  blue: {
    card: 'bg-blue-900',
    title: 'text-white',
    description: 'text-blue-100/90',
    button: 'bg-white text-black hover:bg-gray-100',
  },
  black: {
    card: 'bg-black',
    title: 'text-red-500',
    description: 'text-gray-300',
    button: 'bg-white text-black hover:bg-gray-100',
  },
} satisfies Record<string, Variant>

const imageSizes: Record<string, string> = {
  'order-now': 'h-[90%]',
  'cust': 'h-full',
  'mekanik': 'h-[120%]',
  'stock-barang': 'h-[85%]',
  'belanja': 'h-[90%]',
  'keuangan': 'h-[74%]',
}

const imagePositions: Record<string, string> = {
  'belanja': '-bottom-10 -right-9',
  'mekanik': '-bottom-15 -right-14',
  'order-now': '-bottom-1 -right-1',
}

const variant = computed<Variant>(() => variants[props.service.color as keyof typeof variants] ?? variants.blue)
const imageSizeClass = computed(() => imageSizes[props.service.slug] ?? 'h-[70%]')
const imagePositionClass = computed(() => imagePositions[props.service.slug] ?? 'bottom-0 -right-1')
</script>
