<script setup lang="ts">
import { computed, onMounted, ref } from "vue";
import { onKeyStroke } from "@vueuse/core";
import { Megaphone, Pin, X } from "lucide-vue-next";

import { postService } from "@/entities/post/api/post-service";
import type { Post } from "@/entities/post/model/types";
import { Avatar, AvatarFallback, AvatarImage } from "@/shared/ui/avatar";
import { Button } from "@/shared/ui/button";
import { Card } from "@/shared/ui/card";

const announcements = ref<Post[]>([]);
const isLoading = ref(true);
const hasError = ref(false);
const selectedAnnouncement = ref<Post | null>(null);

const MAX_ITEMS = 4;

const visibleAnnouncements = computed(() => {
  return [...announcements.value]
    .sort((a, b) => Number(Boolean(b.isPinned)) - Number(Boolean(a.isPinned)))
    .slice(0, MAX_ITEMS);
});

const getAnnouncementTitle = (post: Post) => {
  if (post.title?.trim()) return post.title.trim();
  const firstLine = post.content.split("\n")[0]?.trim() ?? "";
  return firstLine.length > 60 ? `${firstLine.slice(0, 60)}...` : firstLine;
};

const getAnnouncementSubtitle = (post: Post) => {
  return post.createdAt || "Recente";
};

const fetchAnnouncements = async () => {
  isLoading.value = true;
  hasError.value = false;
  try {
    announcements.value = await postService.getAll("official");
  } catch (error) {
    console.error("Erro ao carregar comunicados oficiais:", error);
    hasError.value = true;
  } finally {
    isLoading.value = false;
  }
};

onKeyStroke("Escape", (e) => {
  if (!selectedAnnouncement.value) return;
  e.preventDefault();
  selectedAnnouncement.value = null;
});

onMounted(fetchAnnouncements);
</script>

<template>
  <Card class="p-4 border-border bg-card space-y-3">
    <div class="flex items-center gap-2 text-primary font-semibold text-sm">
      <Megaphone class="h-4 w-4 shrink-0" />
      <span>Comunicados Oficiais</span>
    </div>

    <!-- Carregando -->
    <div
      v-if="isLoading"
      class="space-y-3 animate-pulse"
    >
      <div
        v-for="n in 2"
        :key="n"
        class="space-y-1.5 pt-2 first:pt-0"
      >
        <div class="h-4 w-14 rounded bg-muted" />
        <div class="h-3.5 w-full rounded bg-muted" />
        <div class="h-3 w-24 rounded bg-muted/70" />
      </div>
    </div>

    <!-- Erro -->
    <p
      v-else-if="hasError"
      class="text-xs text-muted-foreground"
    >
      Não foi possível carregar os comunicados.
    </p>

    <!-- Vazio -->
    <p
      v-else-if="visibleAnnouncements.length === 0"
      class="text-xs text-muted-foreground"
    >
      Nenhum comunicado oficial no momento.
    </p>

    <!-- Lista de comunicados -->
    <div
      v-else
      class="space-y-3 text-xs divide-y divide-border/60"
    >
      <div
        v-for="item in visibleAnnouncements"
        :key="item.id"
        class="pt-2.5 first:pt-0 space-y-1"
      >
        <div class="flex items-center gap-1.5">
          <span
            class="inline-block px-2 py-0.5 rounded bg-primary/10 text-primary font-medium text-[10px]"
          >
            {{ item.department || item.author?.department || "Geral" }}
          </span>
          <Pin
            v-if="item.isPinned"
            class="h-3 w-3 text-primary shrink-0"
            title="Fixado"
          />
        </div>

        <button
          type="button"
          class="block text-left font-medium text-foreground hover:underline cursor-pointer line-clamp-2"
          @click="selectedAnnouncement = item"
        >
          {{ getAnnouncementTitle(item) }}
        </button>

        <p class="text-muted-foreground">
          {{ getAnnouncementSubtitle(item) }}
        </p>
      </div>
    </div>
  </Card>

  <!-- Modal de detalhes do comunicado -->
  <Teleport to="body">
    <Transition
      enter-active-class="transition duration-200 ease-out"
      enter-from-class="opacity-0"
      enter-to-class="opacity-100"
      leave-active-class="transition duration-150 ease-in"
      leave-from-class="opacity-100"
      leave-to-class="opacity-0"
    >
      <div
        v-if="selectedAnnouncement"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-xs p-4"
        @click.self="selectedAnnouncement = null"
      >
        <div
          role="dialog"
          aria-modal="true"
          class="w-full max-w-lg rounded-xl border border-border bg-card text-card-foreground p-5 shadow-2xl space-y-4 max-h-[85vh] flex flex-col"
          @click.stop
        >
          <div class="flex items-start justify-between gap-3">
            <div class="space-y-1.5 min-w-0">
              <div class="flex items-center gap-2">
                <span
                  class="inline-block px-2 py-0.5 rounded bg-primary/10 text-primary font-medium text-[11px]"
                >
                  {{
                    selectedAnnouncement.department ||
                    selectedAnnouncement.author?.department ||
                    "Geral"
                  }}
                </span>
                <span class="text-[11px] text-muted-foreground">
                  {{ selectedAnnouncement.createdAt }}
                </span>
              </div>

              <h3 class="text-base font-semibold text-foreground leading-snug">
                {{
                  selectedAnnouncement.title?.trim() || "Comunicado Oficial"
                }}
              </h3>
            </div>

            <Button
              type="button"
              variant="ghost"
              size="icon"
              class="h-7 w-7 rounded-full shrink-0 cursor-pointer"
              @click="selectedAnnouncement = null"
            >
              <X class="h-4 w-4" />
            </Button>
          </div>

          <div class="flex-1 overflow-y-auto space-y-3 pr-1">
            <p class="text-sm text-foreground/90 whitespace-pre-line leading-relaxed">
              {{ selectedAnnouncement.content }}
            </p>

            <div
              v-if="selectedAnnouncement.images?.length"
              class="grid gap-2"
              :class="
                selectedAnnouncement.images.length > 1
                  ? 'grid-cols-2'
                  : 'grid-cols-1'
              "
            >
              <img
                v-for="img in selectedAnnouncement.images"
                :key="img.id"
                :src="img.url"
                alt="Anexo do comunicado"
                class="w-full max-h-64 object-cover rounded-lg border border-border"
              />
            </div>
          </div>

          <div
            class="flex items-center justify-between pt-3 border-t border-border/60"
          >
            <div class="flex items-center gap-2 min-w-0">
              <Avatar class="h-6 w-6">
                <AvatarImage
                  :src="selectedAnnouncement.author?.avatar ?? ''"
                  :alt="selectedAnnouncement.author?.name"
                />
                <AvatarFallback class="text-[10px]">
                  {{
                    selectedAnnouncement.author?.name
                      ?.substring(0, 2)
                      .toUpperCase() ?? "?"
                  }}
                </AvatarFallback>
              </Avatar>
              <span class="text-xs text-muted-foreground truncate">
                Publicado por
                <strong class="text-foreground font-medium">
                  {{ selectedAnnouncement.author?.name }}
                </strong>
              </span>
            </div>

            <Button
              type="button"
              variant="secondary"
              size="sm"
              class="cursor-pointer"
              @click="selectedAnnouncement = null"
            >
              Fechar
            </Button>
          </div>
        </div>
      </div>
    </Transition>
  </Teleport>
</template>
